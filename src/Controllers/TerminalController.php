<?php

namespace LaveroAdmin\Admin\Helpers\Controllers;

use Exception;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;
use InvalidArgumentException;
use LaveroAdmin\Admin\Helpers\Support\ArtisanCatalog;
use LaveroAdmin\Admin\Layout\Content;
use MongoDB\Driver\Command;
use MongoDB\Driver\Manager;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\ArgvInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Output\Output;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

class TerminalController extends Controller
{
    /**
     * Render the interactive Artisan command explorer and terminal screen.
     *
     * @param Content $content LaveroAdmin layout content builder.
     *
     * @return Content
     */
    public function artisan(Content $content)
    {
        $catalog = (new ArtisanCatalog())->buildCatalog();

        $content->header(trans('lavero-admin-helpers::helpers.artisan_terminal'));
        $content->row(view('lavero-admin-helpers::artisan', [
            'catalog'     => $catalog,
            'commandsUrl' => admin_url('helpers/terminal/artisan/commands'),
            'runUrl'      => admin_url('helpers/terminal/artisan'),
        ]));

        return $content;
    }

    /**
     * Return the refreshed Artisan command catalog as JSON.
     *
     * @return JsonResponse
     */
    public function artisanCommands(): JsonResponse
    {
        return response()->json([
            'status'  => true,
            'catalog' => (new ArtisanCatalog())->buildCatalog(),
        ]);
    }

    /**
     * Execute an Artisan command from either structured builder input or a raw CLI line.
     *
     * @return JsonResponse|string
     */
    public function runArtisan()
    {
        $catalog = new ArtisanCatalog();
        $wantsJson = Request::input('format') === 'json' || Request::expectsJson();
        $mode = (string) Request::input('mode', 'raw');

        try {
            if ($mode === 'structured' && Request::filled('command')) {
                $requestedCommand = trim((string) Request::input('command', ''));
                $resolved = $catalog->resolveCommand($requestedCommand);
                $tokens = $catalog->buildTokensFromStructured([
                    'command'        => $requestedCommand,
                    'arguments'      => Request::input('arguments', []),
                    'options'        => Request::input('options', []),
                    'global_options' => Request::input('global_options', []),
                    'extra'          => Request::input('extra', ''),
                ], $resolved);
            } else {
                $rawCommand = trim((string) Request::get('c', 'list'));
                $tokens = $catalog->tokenize($rawCommand);
                if ($tokens === []) {
                    $tokens = ['list'];
                }
                $resolved = $catalog->resolveCommand((string) ($tokens[0] ?? 'list'));
            }
        } catch (InvalidArgumentException $e) {
            return $this->respondArtisanError($e->getMessage(), $wantsJson, '', 1, false);
        }

        $commandName = strtolower((string) ($tokens[0] ?? 'list'));
        $displayCommand = $catalog->formatCommandLine($tokens);

        if ($catalog->isBlocked($commandName, $resolved)) {
            $message = trans('lavero-admin-helpers::helpers.command_blocked', ['command' => $commandName]);

            return $this->respondArtisanError($message, $wantsJson, $displayCommand, 1, true);
        }

        $globalOptions = Request::input('global_options', []);
        $noInteraction = (is_array($globalOptions) && !empty($globalOptions['no_interaction']))
            || in_array('-n', $tokens, true)
            || in_array('--no-interaction', $tokens, true);

        $ansiEnabled = in_array('--ansi', $tokens, true) && !in_array('--no-ansi', $tokens, true);

        $input = new ArgvInput(array_merge(['artisan'], $tokens));
        if ($noInteraction) {
            $input->setInteractive(false);
        }

        $output = new BufferedOutput(OutputInterface::VERBOSITY_NORMAL, $ansiEnabled);
        $startedAt = microtime(true);

        try {
            $exitCode = (int) Artisan::handle($input, $output);
        } catch (Throwable $e) {
            $exitCode = 1;
            $output->writeln($e->getMessage());
        }

        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);
        $rawOutput = trim($output->fetch(), "\r\n");

        if ($wantsJson) {
            return response()->json([
                'status'      => $exitCode === 0,
                'exit_code'   => $exitCode,
                'blocked'     => false,
                'command'     => $displayCommand,
                'raw_command' => implode(' ', $tokens),
                'duration_ms' => $durationMs,
                'executed_at' => now()->format('H:i:s'),
                'output_html' => $catalog->ansiToHtml($rawOutput),
                'output_text' => $catalog->stripAnsi($rawOutput),
            ]);
        }

        $plainOutput = $catalog->stripAnsi($rawOutput);

        if ($exitCode !== 0) {
            return $this->renderException(new Exception($plainOutput));
        }

        return sprintf('<pre>%s</pre>', e($plainOutput));
    }

    /**
     * Format an Artisan validation or security error as JSON or legacy HTML.
     *
     * @param string $message        Error message to display.
     * @param bool   $wantsJson      Whether the caller requested JSON.
     * @param string $displayCommand Formatted `php artisan ...` command string.
     * @param int    $exitCode       Exit code to return.
     * @param bool   $blocked        Whether execution was prevented by safety rules.
     *
     * @return JsonResponse|string
     */
    protected function respondArtisanError(
        string $message,
        bool $wantsJson,
        string $displayCommand = '',
        int $exitCode = 1,
        bool $blocked = false
    ) {
        if ($wantsJson) {
            return response()->json([
                'status'      => false,
                'exit_code'   => $exitCode,
                'blocked'     => $blocked,
                'command'     => $displayCommand,
                'raw_command' => '',
                'duration_ms' => 0,
                'executed_at' => now()->format('H:i:s'),
                'output_html' => e($message),
                'output_text' => $message,
            ]);
        }

        return $this->renderException(new Exception($message));
    }

    public function database(Content $content)
    {
        $content->header(trans('lavero-admin-helpers::helpers.database_terminal'));
        $content->row(view('lavero-admin-helpers::database', ['connections' => $this->connections()]));

        return $content;
    }

    public function runDatabase()
    {
        $query = Request::get('q');

        $connection = Request::get('c', config('database.default'));

        return $this->dispatchQuery($connection, $query);
    }

    protected function getDumpedHtml($var)
    {
        ob_start();

        dump($var);

        $content = ob_get_contents();

        ob_get_clean();

        $pos = strpos($content, '<pre ');

        return $pos !== false ? substr($content, $pos) : $content;
    }

    protected function connections()
    {
        $dbs = $redis = [];

        foreach (config('database.connections') as $name => $_) {
            $dbs[] = [
                'option'   => $name,
                'value'    => "db:$name",
                'selected' => $name == config('database.default'),
            ];
        }

        $connections = array_filter(config('database.redis'), function ($config) {
            return is_array($config);
        });

        foreach ($connections as $name => $_) {
            $redis[] = [
                'value'  => "redis:$name",
                'option' => $name,
            ];
        }

        return compact('dbs', 'redis');
    }

    protected function table(array $headers, $rows, $style = 'default')
    {
        $output = new StringOutput();

        $table = new Table($output);

        if ($rows instanceof Arrayable) {
            $rows = $rows->toArray();
        }

        $table->setHeaders($headers)->setRows($rows)->setStyle($style)->render();

        return $output->getContent();
    }

    protected function dispatchQuery($connection, $query)
    {
        list($type, $connection) = explode(':', $connection);

        if ($type == 'redis') {
            return $this->execRedisCommand($connection, $query);
        }

        $config = config('database.connections.'.$connection);

        if ($config['driver'] == 'mongodb') {
            return $this->execMongodbQuery($config, $query);
        }

        /* @var \Illuminate\Database\Connection $connection */
        $connection = DB::connection($connection);

        $connection->enableQueryLog();

        try {
            $result = $connection->select(str_replace([';', "\G"], '', $query));
        } catch (Exception $exception) {
            return $this->renderException($exception);
        }

        $log = current($connection->getQueryLog());

        if (empty($result)) {
            return sprintf("<pre>Empty set (%s sec)</pre>\r\n", number_format($log['time'] / 1000, 2));
        }

        $result = json_decode(json_encode($result), true);

        if (Str::contains($query, "\G")) {
            return $this->getDumpedHtml($result);
        }

        return sprintf(
            "<pre>%s \n%d %s in set (%s sec)</pre>\r\n",
            $this->table(array_keys(current($result)), $result),
            count($result),
            count($result) == 1 ? 'row' : 'rows',
            number_format($log['time'] / 1000, 2)
        );
    }

    protected function execMongodbQuery($config, $query)
    {
        if (Str::contains($query, '.find(') && !Str::contains($query, '.toArray(')) {
            $query .= '.toArray()';
        }

        $manager = new Manager("mongodb://{$config['host']}:{$config['port']}");
        $command = new Command(['eval' => $query]);

        try {
            $cursor = $manager->executeCommand($config['database'], $command);
        } catch (Exception $exception) {
            return $this->renderException($exception);
        }

        $result = $cursor->toArray()[0];

        $result = json_decode(json_encode($result), true);

        if (isset($result['errmsg'])) {
            return $this->renderException(new Exception($result['errmsg']));
        }

        return $this->getDumpedHtml($result['retval']);
    }

    protected function execRedisCommand($connection, $command)
    {
        $command = explode(' ', $command);

        try {
            $result = Redis::connection($connection)->executeRaw($command);
        } catch (Exception $exception) {
            return $this->renderException($exception);
        }

        if (is_string($result) && Str::startsWith($result, ['ERR ', 'WRONGTYPE '])) {
            return $this->renderException(new Exception($result));
        }

        return $this->getDumpedHtml($result);
    }

    protected function organizedCommands()
    {
        $commands = array_keys(Artisan::all());

        $groups = $others = [];

        foreach ($commands as $command) {
            $parts = explode(':', $command);

            if (isset($parts[1])) {
                $groups[$parts[0]][] = $command;
            } else {
                $others[] = $command;
            }
        }

        foreach ($groups as $key => $group) {
            if (count($group) === 1) {
                $others[] = $group[0];

                unset($groups[$key]);
            }
        }

        ksort($groups);
        sort($others);

        return compact('groups', 'others');
    }

    protected function renderException(Exception $exception)
    {
        return sprintf(
            "<div class='callout callout-warning'><i class='icon fa fa-warning'></i>&nbsp;&nbsp;&nbsp;%s</div>",
            nl2br(e($exception->getMessage()))
        );
    }
}

class StringOutput extends Output
{
    public $output = '';

    public function clear()
    {
        $this->output = '';
    }

    protected function doWrite(string $message, bool $newline) :void
    {
        $this->output .= $message.($newline ? "\n" : '');
    }

    public function getContent()
    {
        return trim($this->output);
    }
}
