<?php

namespace LaveroAdmin\Admin\Helpers\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Throwable;

/**
 * Introspect Artisan commands, parse/build CLI tokens, and format ANSI output.
 */
class ArtisanCatalog
{
    /**
     * Default blocked Artisan commands for safety in web requests.
     *
     * @var array<int, string>
     */
    public const DEFAULT_BLOCKED_COMMANDS = [
        'tinker',
        'db:wipe',
        'migrate:fresh',
        'migrate:reset',
        'down',
        'env:encrypt',
        'key:generate',
    ];

    /**
     * Standard global Symfony Console option names exposed in the global bar.
     *
     * @var array<int, string>
     */
    public const GLOBAL_OPTION_NAMES = [
        'help',
        'quiet',
        'verbose',
        'version',
        'ansi',
        'no-ansi',
        'no-interaction',
        'env',
    ];

    /**
     * Return the normalized list of blocked Artisan command names.
     *
     * @return array<int, string>
     */
    public function blockedCommands(): array
    {
        $configured = config('admin.extensions.helpers.blocked_artisan_commands', self::DEFAULT_BLOCKED_COMMANDS);

        if (!is_array($configured)) {
            $configured = self::DEFAULT_BLOCKED_COMMANDS;
        }

        $normalized = [];

        foreach ($configured as $name) {
            if (!is_string($name)) {
                continue;
            }

            $value = strtolower(trim($name));
            if ($value !== '') {
                $normalized[$value] = $value;
            }
        }

        return array_values($normalized);
    }

    /**
     * Determine whether the given command name or command instance is blocked.
     *
     * @param string       $commandName Command name or alias entered by the user.
     * @param Command|null $command     Resolved Symfony Console command instance, if any.
     *
     * @return bool
     */
    public function isBlocked(string $commandName, ?Command $command = null): bool
    {
        $blocked = $this->blockedCommands();

        if ($blocked === []) {
            return false;
        }

        $candidates = [strtolower(trim($commandName))];

        if ($command !== null) {
            $canonical = $command->getName();
            if ($canonical !== null && $canonical !== '') {
                $candidates[] = strtolower($canonical);
            }

            foreach ($command->getAliases() as $alias) {
                $candidates[] = strtolower($alias);
            }
        }

        foreach (array_unique($candidates) as $candidate) {
            if ($candidate !== '' && in_array($candidate, $blocked, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve an Artisan command by exact name, case-insensitive name, or alias.
     *
     * @param string $name Command name or alias.
     *
     * @return Command|null
     */
    public function resolveCommand(string $name): ?Command
    {
        $needle = trim($name);

        if ($needle === '') {
            return null;
        }

        $all = Artisan::all();

        if (isset($all[$needle])) {
            return $all[$needle];
        }

        $lower = strtolower($needle);

        foreach ($all as $key => $command) {
            if (strtolower((string) $key) === $lower) {
                return $command;
            }

            $canonical = $command->getName();
            if ($canonical !== null && strtolower($canonical) === $lower) {
                return $command;
            }

            foreach ($command->getAliases() as $alias) {
                if (strtolower($alias) === $lower) {
                    return $command;
                }
            }
        }

        return null;
    }

    /**
     * Build the full structured Artisan catalog for the interactive UI.
     *
     * @return array<string, mixed>
     */
    public function buildCatalog(): array
    {
        $all = Artisan::all();
        $aliasMap = [];
        $instances = [];

        foreach ($all as $key => $command) {
            if (!$command instanceof Command) {
                continue;
            }

            $canonical = trim((string) ($command->getName() ?: $key));
            if ($canonical === '') {
                continue;
            }

            if (!isset($instances[$canonical])) {
                $instances[$canonical] = $command;
                $aliasMap[$canonical] = [];
            }

            if ((string) $key !== $canonical) {
                $aliasMap[$canonical][(string) $key] = (string) $key;
            }

            try {
                foreach ($command->getAliases() as $alias) {
                    $alias = trim((string) $alias);
                    if ($alias !== '' && $alias !== $canonical) {
                        $aliasMap[$canonical][$alias] = $alias;
                    }
                }
            } catch (Throwable $e) {
                // Ignore alias introspection failures from third-party commands.
            }
        }

        $grouped = [];
        $total = 0;
        $visible = 0;
        $hiddenCount = 0;
        $blockedCount = 0;

        foreach ($instances as $canonical => $command) {
            $aliases = array_values($aliasMap[$canonical] ?? []);
            sort($aliases, SORT_STRING);

            $entry = $this->introspectCommand($canonical, $command, $aliases);

            $total++;
            if ($entry['hidden']) {
                $hiddenCount++;
            } else {
                $visible++;
            }
            if ($entry['blocked']) {
                $blockedCount++;
            }

            $groupName = $entry['group'];
            $grouped[$groupName][] = $entry;
        }

        $groupNames = array_keys($grouped);
        usort($groupNames, static function (string $a, string $b): int {
            if ($a === 'general' && $b !== 'general') {
                return -1;
            }
            if ($b === 'general' && $a !== 'general') {
                return 1;
            }

            return strcmp($a, $b);
        });

        $groups = [];
        foreach ($groupNames as $groupName) {
            $commands = $grouped[$groupName];
            usort($commands, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

            $groups[] = [
                'name'     => $groupName,
                'count'    => count($commands),
                'commands' => $commands,
            ];
        }

        return [
            'groups'  => $groups,
            'presets' => $this->collectPresets(),
            'meta'    => [
                'total'            => $total,
                'visible'          => $visible,
                'hidden'           => $hiddenCount,
                'blocked'          => $blockedCount,
                'groups_count'     => count($groups),
                'environment'      => $this->safeEnvironment(),
                'laravel_version'  => $this->safeLaravelVersion(),
                'php_version'      => PHP_VERSION,
                'blocked_commands' => $this->blockedCommands(),
            ],
        ];
    }

    /**
     * Tokenize a shell-like Artisan command string into argv tokens.
     *
     * @param string $commandLine Raw command line entered or pasted by the user.
     *
     * @return array<int, string>
     *
     * @throws InvalidArgumentException When the command string contains an unclosed quote.
     */
    public function tokenize(string $commandLine): array
    {
        $input = trim($commandLine);

        if ($input === '') {
            return [];
        }

        $tokens = [];
        $current = '';
        $inToken = false;
        $quote = null;
        $length = strlen($input);

        for ($i = 0; $i < $length; $i++) {
            $char = $input[$i];

            if ($quote === "'") {
                if ($char === "'") {
                    $quote = null;
                } else {
                    $current .= $char;
                }
                continue;
            }

            if ($quote === '"') {
                if ($char === '"') {
                    $quote = null;
                } elseif ($char === '\\' && $i + 1 < $length) {
                    $next = $input[$i + 1];
                    if ($next === '"' || $next === '\\' || $next === '$' || $next === '`') {
                        $current .= $next;
                        $i++;
                    } else {
                        $current .= $char;
                    }
                } else {
                    $current .= $char;
                }
                continue;
            }

            if ($char === "'" || $char === '"') {
                $quote = $char;
                $inToken = true;
                continue;
            }

            if ($char === '\\' && $i + 1 < $length) {
                $current .= $input[$i + 1];
                $inToken = true;
                $i++;
                continue;
            }

            if (ctype_space($char)) {
                if ($inToken) {
                    $tokens[] = $current;
                    $current = '';
                    $inToken = false;
                }
                continue;
            }

            $current .= $char;
            $inToken = true;
        }

        if ($quote !== null) {
            throw new InvalidArgumentException('Unterminated quote in command line.');
        }

        if ($inToken) {
            $tokens[] = $current;
        }

        if (count($tokens) >= 2 && strtolower($tokens[0]) === 'php' && strtolower($tokens[1]) === 'artisan') {
            $tokens = array_slice($tokens, 2);
        } elseif (count($tokens) >= 1 && strtolower($tokens[0]) === 'artisan') {
            $tokens = array_slice($tokens, 1);
        }

        return array_values($tokens);
    }

    /**
     * Build an argv token array (without leading "artisan") from structured builder input.
     *
     * @param array<string, mixed> $payload Structured request payload.
     * @param Command|null         $command Resolved Symfony Console command instance, if available.
     *
     * @return array<int, string>
     *
     * @throws InvalidArgumentException When command name or required arguments are missing or extra args are invalid.
     */
    public function buildTokensFromStructured(array $payload, ?Command $command = null): array
    {
        $commandName = trim((string) ($payload['command'] ?? ''));

        if ($commandName === '') {
            throw new InvalidArgumentException('Command name is required.');
        }

        $tokens = [$commandName];
        $inputArgs = is_array($payload['arguments'] ?? null) ? $payload['arguments'] : [];
        $inputOptions = is_array($payload['options'] ?? null) ? $payload['options'] : [];
        $globalOptions = is_array($payload['global_options'] ?? null) ? $payload['global_options'] : [];
        $extra = trim((string) ($payload['extra'] ?? ''));

        $positionalTokens = [];

        if ($command !== null) {
            $definition = $command->getDefinition();

            foreach ($definition->getOptions() as $option) {
                $name = $option->getName();
                if (in_array($name, self::GLOBAL_OPTION_NAMES, true)) {
                    continue;
                }

                if (!array_key_exists($name, $inputOptions)) {
                    continue;
                }

                $this->appendOptionTokens($tokens, $option, $inputOptions[$name]);
            }

            foreach ($definition->getArguments() as $argument) {
                $argName = $argument->getName();
                $rawValue = $inputArgs[$argName] ?? null;

                if ($argument->isArray()) {
                    $values = $this->normalizeListValues($rawValue);
                    if ($argument->isRequired() && $values === []) {
                        throw new InvalidArgumentException("Missing required argument [{$argName}].");
                    }
                    foreach ($values as $value) {
                        $positionalTokens[] = $value;
                    }
                } else {
                    $value = is_scalar($rawValue) ? (string) $rawValue : '';
                    if ($argument->isRequired() && $value === '') {
                        throw new InvalidArgumentException("Missing required argument [{$argName}].");
                    }
                    if ($value !== '') {
                        $positionalTokens[] = $value;
                    }
                }
            }
        } else {
            foreach ($inputOptions as $name => $rawValue) {
                $name = ltrim(trim((string) $name), '-');
                if ($name === '' || in_array($name, self::GLOBAL_OPTION_NAMES, true)) {
                    continue;
                }

                if (is_bool($rawValue)) {
                    if ($rawValue) {
                        $tokens[] = '--'.$name;
                    }
                } elseif (is_array($rawValue) && array_key_exists('enabled', $rawValue)) {
                    if (!empty($rawValue['enabled'])) {
                        $val = is_scalar($rawValue['value'] ?? null) ? (string) $rawValue['value'] : '';
                        $tokens[] = $val !== '' ? '--'.$name.'='.$val : '--'.$name;
                    }
                } elseif (is_array($rawValue)) {
                    foreach ($this->normalizeListValues($rawValue) as $val) {
                        $tokens[] = '--'.$name.'='.$val;
                    }
                } elseif (is_scalar($rawValue) && (string) $rawValue !== '') {
                    $tokens[] = '--'.$name.'='.(string) $rawValue;
                }
            }

            foreach ($inputArgs as $rawValue) {
                foreach ($this->normalizeListValues($rawValue) as $val) {
                    $positionalTokens[] = $val;
                }
            }
        }

        // Global options.
        $env = trim((string) ($globalOptions['env'] ?? ''));
        if ($env !== '') {
            $tokens[] = '--env='.$env;
        }

        $verbosity = strtolower(trim((string) ($globalOptions['verbosity'] ?? '')));
        if (in_array($verbosity, ['v', 'vv', 'vvv'], true)) {
            $tokens[] = '-'.$verbosity;
        }

        if (!empty($globalOptions['quiet'])) {
            $tokens[] = '--quiet';
        }

        if (!empty($globalOptions['no_interaction'])) {
            $tokens[] = '--no-interaction';
        }

        if (array_key_exists('ansi', $globalOptions) && $globalOptions['ansi'] !== null && $globalOptions['ansi'] !== '') {
            if ($globalOptions['ansi'] === true || $globalOptions['ansi'] === 'true' || $globalOptions['ansi'] === 1 || $globalOptions['ansi'] === '1') {
                $tokens[] = '--ansi';
            } elseif ($globalOptions['ansi'] === false || $globalOptions['ansi'] === 'false' || $globalOptions['ansi'] === 0 || $globalOptions['ansi'] === '0') {
                $tokens[] = '--no-ansi';
            }
        }

        if ($extra !== '') {
            foreach ($this->tokenize($extra) as $extraToken) {
                $tokens[] = $extraToken;
            }
        }

        if ($positionalTokens !== []) {
            $needsSeparator = false;
            foreach ($positionalTokens as $pos) {
                if (str_starts_with($pos, '-')) {
                    $needsSeparator = true;
                    break;
                }
            }

            if ($needsSeparator) {
                $tokens[] = '--';
            }

            foreach ($positionalTokens as $pos) {
                $tokens[] = $pos;
            }
        }

        return $tokens;
    }

    /**
     * Format an argv token list into a copyable `php artisan ...` command string.
     *
     * @param array<int, string> $tokens Command tokens without leading "artisan".
     *
     * @return string
     */
    public function formatCommandLine(array $tokens): string
    {
        if ($tokens === []) {
            return 'php artisan';
        }

        $parts = ['php', 'artisan'];

        foreach ($tokens as $token) {
            $parts[] = $this->formatToken((string) $token);
        }

        return implode(' ', $parts);
    }

    /**
     * Strip ANSI CSI, SGR, and OSC escape sequences from console output.
     *
     * @param string $text Raw console output.
     *
     * @return string
     */
    public function stripAnsi(string $text): string
    {
        if ($text === '') {
            return '';
        }

        // OSC sequences (e.g., hyperlinks: ESC ] 8 ; ; url BEL or ST).
        $text = preg_replace('/\x1b\][^\x07\x1b]*(?:\x07|\x1b\\\\)/', '', $text) ?? $text;
        // CSI sequences including SGR colors and cursor controls.
        $text = preg_replace('/\x1b\[[0-?]*[ -\/]*[@-~]/', '', $text) ?? $text;

        return $text;
    }

    /**
     * Safely convert ANSI SGR escape codes into XSS-safe HTML spans.
     *
     * @param string $text Raw console output potentially containing ANSI codes.
     *
     * @return string
     */
    public function ansiToHtml(string $text): string
    {
        if ($text === '') {
            return '';
        }

        // Strip OSC sequences and non-SGR CSI control codes first.
        $clean = preg_replace('/\x1b\][^\x07\x1b]*(?:\x07|\x1b\\\\)/', '', $text) ?? $text;
        $clean = preg_replace('/\x1b\[[0-?]*[ -\/]*[@-ln-~]/', '', $clean) ?? $clean;

        // Escape all HTML entities BEFORE inserting safe <span> tags.
        $escaped = htmlspecialchars($clean, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $activeClasses = [];
        $open = false;

        $result = preg_replace_callback(
            '/\x1b\[([0-9;]*)m/',
            static function (array $matches) use (&$activeClasses, &$open): string {
                $rawCodes = $matches[1] === '' ? ['0'] : explode(';', $matches[1]);
                $prefix = '';

                foreach ($rawCodes as $rawCode) {
                    $code = (int) $rawCode;

                    if ($code === 0) {
                        $activeClasses = [];
                        continue;
                    }

                    if ($code === 1) {
                        $activeClasses['bold'] = 'la-ansi-bold';
                    } elseif ($code === 2) {
                        $activeClasses['dim'] = 'la-ansi-dim';
                    } elseif ($code === 3) {
                        $activeClasses['italic'] = 'la-ansi-italic';
                    } elseif ($code === 4) {
                        $activeClasses['underline'] = 'la-ansi-underline';
                    } elseif ($code === 22) {
                        unset($activeClasses['bold'], $activeClasses['dim']);
                    } elseif ($code === 23) {
                        unset($activeClasses['italic']);
                    } elseif ($code === 24) {
                        unset($activeClasses['underline']);
                    } elseif (($code >= 30 && $code <= 37) || ($code >= 90 && $code <= 97)) {
                        $activeClasses['fg'] = 'la-ansi-fg-'.$code;
                    } elseif ($code === 39) {
                        unset($activeClasses['fg']);
                    } elseif (($code >= 40 && $code <= 47) || ($code >= 100 && $code <= 107)) {
                        $activeClasses['bg'] = 'la-ansi-bg-'.$code;
                    } elseif ($code === 49) {
                        unset($activeClasses['bg']);
                    }
                }

                if ($open) {
                    $prefix .= '</span>';
                    $open = false;
                }

                if ($activeClasses !== []) {
                    $prefix .= '<span class="'.implode(' ', array_values($activeClasses)).'">';
                    $open = true;
                }

                return $prefix;
            },
            $escaped
        );

        if ($result === null) {
            return $escaped;
        }

        if ($open) {
            $result .= '</span>';
        }

        return $result;
    }

    /**
     * Introspect a single Symfony Console command into a serializable array.
     *
     * @param string             $canonical Canonical command name.
     * @param Command            $command   Command instance.
     * @param array<int, string> $aliases   Collected aliases excluding canonical name.
     *
     * @return array<string, mixed>
     */
    protected function introspectCommand(string $canonical, Command $command, array $aliases): array
    {
        $parts = explode(':', $canonical, 2);
        $group = isset($parts[1]) && $parts[0] !== '' ? $parts[0] : 'general';

        $description = '';
        $help = '';
        $synopsis = $canonical;
        $usages = [];
        $hidden = false;
        $arguments = [];
        $options = [];

        try {
            $description = trim((string) $command->getDescription());
        } catch (Throwable $e) {
            $description = '';
        }

        try {
            $hidden = (bool) $command->isHidden();
        } catch (Throwable $e) {
            $hidden = false;
        }

        try {
            $processedHelp = trim((string) $command->getProcessedHelp());
            if ($processedHelp !== '' && $processedHelp !== $description) {
                $help = $processedHelp;
            }
        } catch (Throwable $e) {
            $help = '';
        }

        try {
            $synopsis = trim((string) $command->getSynopsis(false));
        } catch (Throwable $e) {
            $synopsis = $canonical;
        }

        try {
            if (method_exists($command, 'getUsages')) {
                foreach ($command->getUsages() as $usage) {
                    $usage = trim((string) $usage);
                    if ($usage !== '') {
                        $usages[] = $usage;
                    }
                }
            }
        } catch (Throwable $e) {
            $usages = [];
        }

        try {
            $definition = $command->getDefinition();

            foreach ($definition->getArguments() as $argument) {
                $arguments[] = [
                    'name'        => $argument->getName(),
                    'description' => trim((string) $argument->getDescription()),
                    'required'    => $argument->isRequired(),
                    'is_array'    => $argument->isArray(),
                    'default'     => $this->normalizeDefault($argument->getDefault()),
                ];
            }

            foreach ($definition->getOptions() as $option) {
                $optName = $option->getName();
                if (in_array($optName, self::GLOBAL_OPTION_NAMES, true)) {
                    continue;
                }

                $isNegatable = method_exists($option, 'isNegatable') && $option->isNegatable();
                $acceptValue = $option->acceptValue();
                $isValueRequired = $option->isValueRequired();
                $isValueOptional = $option->isValueOptional();

                if ($isNegatable) {
                    $mode = 'negatable';
                } elseif (!$acceptValue) {
                    $mode = 'flag';
                } elseif ($isValueRequired) {
                    $mode = 'value_required';
                } else {
                    $mode = 'value_optional';
                }

                $shortcut = $option->getShortcut();

                $options[] = [
                    'name'              => $optName,
                    'shortcut'          => $shortcut !== null && $shortcut !== '' ? $shortcut : null,
                    'description'       => trim((string) $option->getDescription()),
                    'mode'              => $mode,
                    'accept_value'      => $acceptValue,
                    'is_value_required' => $isValueRequired,
                    'is_value_optional' => $isValueOptional,
                    'is_array'          => $option->isArray(),
                    'is_negatable'      => $isNegatable,
                    'default'           => $this->normalizeDefault($option->getDefault()),
                ];
            }
        } catch (Throwable $e) {
            // Leave arguments and options empty if command definition fails.
        }

        return [
            'name'        => $canonical,
            'group'       => $group,
            'aliases'     => $aliases,
            'description' => $description,
            'help'        => $help,
            'synopsis'    => $synopsis,
            'usages'      => $usages,
            'hidden'      => $hidden,
            'blocked'     => $this->isBlocked($canonical, $command),
            'arguments'   => $arguments,
            'options'     => $options,
        ];
    }

    /**
     * Append CLI tokens for a single defined Symfony Console option.
     *
     * @param array<int, string> $tokens   Target token list (passed by reference).
     * @param InputOption        $option   Option definition.
     * @param mixed              $rawValue Raw structured value from the request payload.
     *
     * @return void
     */
    protected function appendOptionTokens(array &$tokens, InputOption $option, mixed $rawValue): void
    {
        $name = $option->getName();
        $isNegatable = method_exists($option, 'isNegatable') && $option->isNegatable();

        if ($isNegatable) {
            if ($rawValue === true || $rawValue === 'true' || $rawValue === 1 || $rawValue === '1') {
                $tokens[] = '--'.$name;
            } elseif ($rawValue === false || $rawValue === 'false' || $rawValue === 0 || $rawValue === '0') {
                $tokens[] = '--no-'.$name;
            }
            return;
        }

        if (!$option->acceptValue()) {
            if ($rawValue === true || $rawValue === 'true' || $rawValue === 1 || $rawValue === '1' || $rawValue === 'on') {
                $tokens[] = '--'.$name;
            }
            return;
        }

        if ($option->isValueOptional()) {
            $items = [];

            if (is_array($rawValue) && !array_key_exists('enabled', $rawValue)) {
                $items = $rawValue;
            } else {
                $items[] = $rawValue;
            }

            foreach ($items as $item) {
                if (is_array($item)) {
                    if (empty($item['enabled'])) {
                        continue;
                    }
                    $val = is_scalar($item['value'] ?? null) ? (string) $item['value'] : '';
                    $tokens[] = $val !== '' ? '--'.$name.'='.$val : '--'.$name;
                } elseif ($item === true || $item === 'true') {
                    $tokens[] = '--'.$name;
                } elseif (is_scalar($item) && (string) $item !== '') {
                    $tokens[] = '--'.$name.'='.(string) $item;
                }
            }
            return;
        }

        // value_required (scalar or array)
        foreach ($this->normalizeListValues($rawValue) as $value) {
            $tokens[] = '--'.$name.'='.$value;
        }
    }

    /**
     * Normalize a scalar or array input into a list of non-empty strings (preserving "0").
     *
     * @param mixed $rawValue Input value.
     *
     * @return array<int, string>
     */
    protected function normalizeListValues(mixed $rawValue): array
    {
        if (is_array($rawValue)) {
            $values = [];
            foreach ($rawValue as $item) {
                if (is_scalar($item)) {
                    $str = (string) $item;
                    if ($str !== '') {
                        $values[] = $str;
                    }
                }
            }

            return $values;
        }

        if (is_scalar($rawValue)) {
            $str = (string) $rawValue;
            if ($str !== '') {
                return [$str];
            }
        }

        return [];
    }

    /**
     * Collect safe autocomplete presets from application config and service providers.
     *
     * @return array<string, array<int, string>>
     */
    protected function collectPresets(): array
    {
        $databases = [];
        $cacheStores = [];
        $disks = [];
        $queueConnections = [];
        $environments = ['local', 'staging', 'production', 'testing'];
        $publishTags = [];
        $publishProviders = [];

        try {
            $databases = array_keys((array) config('database.connections', []));
            sort($databases, SORT_STRING);
        } catch (Throwable $e) {
            $databases = [];
        }

        try {
            $cacheStores = array_keys((array) config('cache.stores', []));
            sort($cacheStores, SORT_STRING);
        } catch (Throwable $e) {
            $cacheStores = [];
        }

        try {
            $disks = array_keys((array) config('filesystems.disks', []));
            sort($disks, SORT_STRING);
        } catch (Throwable $e) {
            $disks = [];
        }

        try {
            $queueConnections = array_keys((array) config('queue.connections', []));
            sort($queueConnections, SORT_STRING);
        } catch (Throwable $e) {
            $queueConnections = [];
        }

        try {
            $currentEnv = $this->safeEnvironment();
            array_unshift($environments, $currentEnv);
            $environments = array_values(array_unique(array_filter($environments, static fn ($v) => is_string($v) && $v !== '')));
        } catch (Throwable $e) {
            $environments = ['local', 'staging', 'production', 'testing'];
        }

        try {
            if (class_exists(ServiceProvider::class) && property_exists(ServiceProvider::class, 'publishGroups')) {
                $groups = ServiceProvider::$publishGroups;
                if (is_array($groups)) {
                    $publishTags = array_values(array_filter(array_keys($groups), 'is_string'));
                    sort($publishTags, SORT_STRING);
                }
            }
        } catch (Throwable $e) {
            $publishTags = [];
        }

        try {
            if (class_exists(ServiceProvider::class) && property_exists(ServiceProvider::class, 'publishes')) {
                $publishes = ServiceProvider::$publishes;
                if (is_array($publishes)) {
                    $publishProviders = array_values(array_filter(array_keys($publishes), 'is_string'));
                    sort($publishProviders, SORT_STRING);
                }
            }
        } catch (Throwable $e) {
            $publishProviders = [];
        }

        return [
            'databases'         => $databases,
            'cache_stores'      => $cacheStores,
            'disks'             => $disks,
            'queue_connections' => $queueConnections,
            'environments'      => $environments,
            'publish_tags'      => $publishTags,
            'publish_providers' => $publishProviders,
        ];
    }

    /**
     * Normalize an argument or option default value for JSON serialization.
     *
     * @param mixed $default Default value reported by Symfony Console.
     *
     * @return mixed
     */
    protected function normalizeDefault(mixed $default): mixed
    {
        if ($default === null || is_bool($default) || is_int($default) || is_float($default) || is_string($default)) {
            return $default;
        }

        if (is_array($default)) {
            $normalized = [];
            foreach ($default as $key => $value) {
                $normalized[$key] = $this->normalizeDefault($value);
            }

            return $normalized;
        }

        if (is_object($default) && method_exists($default, '__toString')) {
            return (string) $default;
        }

        return null;
    }

    /**
     * Format a single CLI token, quoting it if it contains whitespace or shell metacharacters.
     *
     * @param string $token Raw token.
     *
     * @return string
     */
    protected function formatToken(string $token): string
    {
        if ($token === '') {
            return '""';
        }

        if (!preg_match('/[\s"\'\\\\$`|&;<>(){}\[\]*?!]/', $token)) {
            return $token;
        }

        if (str_starts_with($token, '--') && str_contains($token, '=')) {
            [$opt, $val] = explode('=', $token, 2);

            return $opt.'='.$this->quoteValue($val);
        }

        return $this->quoteValue($token);
    }

    /**
     * Quote a string value for safe copy-paste display.
     *
     * @param string $value Raw value.
     *
     * @return string
     */
    protected function quoteValue(string $value): string
    {
        $escaped = str_replace(['\\', '"', '$', '`'], ['\\\\', '\\"', '\\$', '\\`'], $value);

        return '"'.$escaped.'"';
    }

    /**
     * Safely return the current Laravel environment name.
     *
     * @return string
     */
    protected function safeEnvironment(): string
    {
        try {
            if (function_exists('app') && method_exists(app(), 'environment')) {
                return (string) app()->environment();
            }
        } catch (Throwable $e) {
            // Fallback below.
        }

        return 'unknown';
    }

    /**
     * Safely return the current Laravel framework version string.
     *
     * @return string
     */
    protected function safeLaravelVersion(): string
    {
        try {
            if (function_exists('app') && method_exists(app(), 'version')) {
                return (string) app()->version();
            }
        } catch (Throwable $e) {
            // Fallback below.
        }

        return '';
    }
}
