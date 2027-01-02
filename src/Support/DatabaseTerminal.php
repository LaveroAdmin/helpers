<?php

namespace LaveroAdmin\Admin\Helpers\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;

/**
 * Inspect database/Redis connections, enforce safety guards, and execute structured queries.
 */
class DatabaseTerminal
{
    /**
     * SQL leading verbs permitted in read-only mode.
     *
     * @var array<int, string>
     */
    public const READ_ONLY_SQL_VERBS = [
        'SELECT',
        'SHOW',
        'DESCRIBE',
        'DESC',
        'EXPLAIN',
        'PRAGMA',
        'VALUES',
        'TABLE',
    ];

    /**
     * SQL DML verbs that report affected row counts.
     *
     * @var array<int, string>
     */
    public const WRITE_AFFECTING_SQL_VERBS = [
        'INSERT',
        'UPDATE',
        'DELETE',
        'REPLACE',
    ];

    /**
     * Redis commands permitted in read-only mode.
     *
     * @var array<int, string>
     */
    public const READ_ONLY_REDIS_COMMANDS = [
        'GET',
        'MGET',
        'HGET',
        'HMGET',
        'HGETALL',
        'HKEYS',
        'HVALS',
        'HLEN',
        'HEXISTS',
        'LRANGE',
        'LLEN',
        'LINDEX',
        'SMEMBERS',
        'SCARD',
        'SISMEMBER',
        'ZRANGE',
        'ZREVRANGE',
        'ZCARD',
        'ZSCORE',
        'ZCOUNT',
        'TTL',
        'PTTL',
        'TYPE',
        'EXISTS',
        'STRLEN',
        'SCAN',
        'HSCAN',
        'SSCAN',
        'ZSCAN',
        'DBSIZE',
        'INFO',
        'PING',
        'ECHO',
        'TIME',
        'CLIENT',
        'MEMORY',
    ];

    /**
     * Top-level Redis config keys that are not individual connections.
     *
     * @var array<int, string>
     */
    public const REDIS_NON_CONNECTION_KEYS = [
        'client',
        'options',
        'clusters',
    ];

    /**
     * Maximum number of rows allowed when limit is set to 0 (uncapped).
     *
     * @var int
     */
    protected const MAX_SAFETY_ROWS = 2000;

    /**
     * Maximum number of rows rendered into the ASCII table preview.
     *
     * @var int
     */
    protected const MAX_ASCII_ROWS = 200;

    /**
     * Determine whether read-only mode is enforced via configuration.
     *
     * @return bool
     */
    public function isReadOnlyEnforced(): bool
    {
        return (bool) config('admin.extensions.helpers.database_readonly', false);
    }

    /**
     * Return safe metadata for configured SQL/NoSQL and Redis connections.
     *
     * @return array{dbs: array<int, array<string, mixed>>, redis: array<int, array<string, mixed>>, default: string}
     */
    public function connections(): array
    {
        $defaultDb = (string) config('database.default', '');
        $dbs = [];
        $redis = [];

        foreach ((array) config('database.connections', []) as $name => $cfg) {
            if (!is_string($name) || !is_array($cfg)) {
                continue;
            }

            $driver = strtolower((string) ($cfg['driver'] ?? ''));
            $rawDatabase = (string) ($cfg['database'] ?? '');
            $database = $driver === 'sqlite'
                ? ($rawDatabase === ':memory:' ? ':memory:' : basename($rawDatabase))
                : $rawDatabase;

            $host = '';
            if ($driver !== 'sqlite') {
                $host = $this->sanitizeHost((string) ($cfg['host'] ?? ''));
                if ($host !== '' && !empty($cfg['port'])) {
                    $host .= ':'.$cfg['port'];
                }
            }

            $dbs[] = [
                'value'           => "db:{$name}",
                'name'            => $name,
                'option'          => $name,
                'type'            => 'db',
                'driver'          => $driver,
                'database'        => $database,
                'host'            => $host,
                'selected'        => $name === $defaultDb,
                'supports_schema' => in_array($driver, ['mysql', 'mariadb', 'pgsql', 'sqlite', 'sqlsrv'], true),
            ];
        }

        foreach ((array) config('database.redis', []) as $name => $cfg) {
            if (!is_string($name) || !is_array($cfg)) {
                continue;
            }

            if (in_array(strtolower($name), self::REDIS_NON_CONNECTION_KEYS, true)) {
                continue;
            }

            $host = $this->sanitizeHost((string) ($cfg['url'] ?? $cfg['host'] ?? ''));
            if ($host !== '' && empty($cfg['url']) && !empty($cfg['port'])) {
                $host .= ':'.$cfg['port'];
            }

            $redis[] = [
                'value'           => "redis:{$name}",
                'name'            => $name,
                'option'          => $name,
                'type'            => 'redis',
                'driver'          => 'redis',
                'database'        => (string) ($cfg['database'] ?? '0'),
                'host'            => $host,
                'selected'        => false,
                'supports_schema' => true,
            ];
        }

        $defaultValue = $defaultDb !== '' ? "db:{$defaultDb}" : ($dbs[0]['value'] ?? ($redis[0]['value'] ?? ''));

        return [
            'dbs'     => $dbs,
            'redis'   => $redis,
            'default' => $defaultValue,
        ];
    }

    /**
     * Parse a prefixed connection identifier such as `db:mysql` or `redis:default`.
     *
     * @param string|null $connection Prefixed connection identifier.
     *
     * @return array{0: string, 1: string}
     */
    public function parseConnection(?string $connection): array
    {
        $raw = trim((string) $connection);

        if ($raw === '') {
            return ['db', (string) config('database.default', 'mysql')];
        }

        if (!str_contains($raw, ':')) {
            return ['db', $raw];
        }

        [$type, $name] = explode(':', $raw, 2);
        $type = strtolower(trim($type));
        $name = trim($name);

        if ($type !== 'redis') {
            $type = 'db';
        }

        if ($name === '') {
            $name = $type === 'redis' ? 'default' : (string) config('database.default', 'mysql');
        }

        return [$type, $name];
    }

    /**
     * List tables (SQL) or sample keys and server stats (Redis) for a connection.
     *
     * @param string $connectionValue Prefixed connection value (`db:*` or `redis:*`).
     *
     * @return array<string, mixed>
     */
    public function listSchema(string $connectionValue): array
    {
        [$type, $name] = $this->parseConnection($connectionValue);

        if ($type === 'redis') {
            return $this->listRedisSchema($name);
        }

        $config = config('database.connections.'.$name);
        if (!is_array($config)) {
            throw new InvalidArgumentException("Connection [{$name}] is not configured.");
        }

        $driver = strtolower((string) ($config['driver'] ?? ''));
        $rawDatabase = (string) ($config['database'] ?? '');
        $database = $driver === 'sqlite'
            ? ($rawDatabase === ':memory:' ? ':memory:' : basename($rawDatabase))
            : $rawDatabase;

        if ($driver === 'mongodb') {
            return [
                'type'     => 'db',
                'driver'   => 'mongodb',
                'database' => $database,
                'version'  => '',
                'tables'   => [],
            ];
        }

        $tables = $this->fetchSqlTables($name, $driver, $rawDatabase);
        usort($tables, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

        return [
            'type'     => 'db',
            'driver'   => $driver,
            'database' => $database,
            'version'  => $this->fetchSqlVersion($name, $driver),
            'tables'   => $tables,
        ];
    }

    /**
     * Describe columns, indexes, foreign keys, and row count for a validated table.
     *
     * @param string $connectionValue Prefixed SQL connection value (`db:*`).
     * @param string $table           Table name to inspect.
     *
     * @return array<string, mixed>
     *
     * @throws InvalidArgumentException When the connection is invalid or the table does not exist.
     */
    public function describeTable(string $connectionValue, string $table): array
    {
        [$type, $name] = $this->parseConnection($connectionValue);

        if ($type !== 'db') {
            throw new InvalidArgumentException('Table inspection is only supported for SQL connections.');
        }

        $table = trim($table);
        if ($table === '') {
            throw new InvalidArgumentException('Table name is required.');
        }

        $schema = $this->listSchema($connectionValue);
        $validNames = array_column($schema['tables'], 'name');

        if (!in_array($table, $validNames, true)) {
            throw new InvalidArgumentException("Table [{$table}] does not exist.");
        }

        $driver = (string) ($schema['driver'] ?? '');
        $quotedTable = $this->quoteIdentifier($table, $driver);
        $columns = $this->fetchTableColumns($name, $driver, $table);
        $indexes = $this->fetchTableIndexes($name, $driver, $table);
        $foreignKeys = $this->fetchTableForeignKeys($name, $table);

        $rowCount = null;
        try {
            $countRow = DB::connection($name)->selectOne("SELECT COUNT(*) AS cnt FROM {$quotedTable}");
            $rowCount = $countRow !== null ? (int) (((array) $countRow)['cnt'] ?? 0) : null;
        } catch (Throwable $e) {
            $rowCount = null;
        }

        $selectQuery = $driver === 'sqlsrv'
            ? "SELECT TOP 50 * FROM {$quotedTable}"
            : "SELECT * FROM {$quotedTable} LIMIT 50";

        return [
            'name'         => $table,
            'driver'       => $driver,
            'quoted_table' => $quotedTable,
            'select_query' => $selectQuery,
            'row_count'    => $rowCount,
            'columns'      => $columns,
            'indexes'      => $indexes,
            'foreign_keys' => $foreignKeys,
        ];
    }

    /**
     * Strip leading whitespace and SQL comments (`--`, `#`, `/* ... *\/`).
     *
     * @param string $sql Raw SQL query.
     *
     * @return string
     */
    public function stripLeadingComments(string $sql): string
    {
        $rest = ltrim($sql);

        while ($rest !== '') {
            if (str_starts_with($rest, '--')) {
                $nl = strpos($rest, "\n");
                $rest = $nl === false ? '' : ltrim(substr($rest, $nl + 1));
                continue;
            }

            if (str_starts_with($rest, '#')) {
                $nl = strpos($rest, "\n");
                $rest = $nl === false ? '' : ltrim(substr($rest, $nl + 1));
                continue;
            }

            if (str_starts_with($rest, '/*')) {
                $end = strpos($rest, '*/');
                $rest = $end === false ? '' : ltrim(substr($rest, $end + 2));
                continue;
            }

            break;
        }

        return $rest;
    }

    /**
     * Detect the uppercase leading SQL keyword after stripping leading comments.
     *
     * @param string $sql Raw SQL query.
     *
     * @return string
     */
    public function detectSqlVerb(string $sql): string
    {
        $clean = $this->stripLeadingComments($sql);

        if (preg_match('/^([A-Za-z]+)/', $clean, $matches)) {
            return strtoupper($matches[1]);
        }

        return '';
    }

    /**
     * Determine whether an SQL query is strictly read-only.
     *
     * @param string $sql Raw SQL query.
     *
     * @return bool
     */
    public function isReadOnlySql(string $sql): bool
    {
        $verb = $this->detectSqlVerb($sql);

        if ($verb === '') {
            return false;
        }

        if (in_array($verb, self::READ_ONLY_SQL_VERBS, true)) {
            return true;
        }

        if ($verb === 'WITH') {
            $stripped = $this->stripQuotedStrings($this->stripLeadingComments($sql));

            return !preg_match('/\b(INSERT|UPDATE|DELETE|MERGE|DROP|ALTER|TRUNCATE|CREATE|REPLACE)\b/i', $stripped);
        }

        return false;
    }

    /**
     * Determine whether a tokenized Redis command is read-only.
     *
     * @param array<int, string> $tokens Tokenized Redis command arguments.
     *
     * @return bool
     */
    public function isReadOnlyRedis(array $tokens): bool
    {
        if ($tokens === []) {
            return false;
        }

        $cmd = strtoupper((string) $tokens[0]);

        if ($cmd === 'CONFIG') {
            return strtoupper((string) ($tokens[1] ?? '')) === 'GET';
        }

        return in_array($cmd, self::READ_ONLY_REDIS_COMMANDS, true);
    }

    /**
     * Detect potentially destructive SQL or Redis statements.
     *
     * @param string $query Raw query or command text.
     * @param string $type  Connection type (`db` or `redis`).
     *
     * @return bool
     */
    public function isDestructiveQuery(string $query, string $type = 'db'): bool
    {
        if ($type === 'redis') {
            $upper = strtoupper(ltrim($query));

            return (bool) preg_match('/^(FLUSHDB|FLUSHALL|SWAPDB)\b/', $upper);
        }

        $verb = $this->detectSqlVerb($query);

        if (in_array($verb, ['DROP', 'TRUNCATE'], true)) {
            return true;
        }

        if (in_array($verb, ['DELETE', 'UPDATE'], true)) {
            $stripped = $this->stripQuotedStrings($this->stripLeadingComments($query));

            return !preg_match('/\bWHERE\b/i', $stripped);
        }

        return false;
    }

    /**
     * Tokenize a Redis command string honoring single/double quotes and backslash escapes.
     *
     * @param string $command Raw Redis command line.
     *
     * @return array<int, string>
     *
     * @throws InvalidArgumentException When the command contains an unclosed quote.
     */
    public function tokenizeRedisCommand(string $command): array
    {
        $input = trim($command);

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
                    if ($next === '"' || $next === '\\') {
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
            throw new InvalidArgumentException('Unterminated quote in command.');
        }

        if ($inToken) {
            $tokens[] = $current;
        }

        return array_values($tokens);
    }

    /**
     * Remove trailing whitespace, semicolons, and `\G` terminators without mutating literals.
     *
     * @param string $sql Raw SQL query string.
     *
     * @return string
     */
    public function stripTrailingTerminators(string $sql): string
    {
        $trimmed = trim($sql);

        while ($trimmed !== '') {
            if (str_ends_with($trimmed, ';')) {
                $trimmed = rtrim(substr($trimmed, 0, -1));
                continue;
            }

            if (str_ends_with($trimmed, '\G')) {
                $trimmed = rtrim(substr($trimmed, 0, -2));
                continue;
            }

            break;
        }

        return $trimmed;
    }

    /**
     * Execute an SQL, MongoDB, or Redis query and return a normalized result payload.
     *
     * @param string               $connectionValue Prefixed connection value (`db:*` or `redis:*`).
     * @param string               $query           Raw query or command text.
     * @param array<string, mixed> $options         Execution options (`readonly`, `limit`, `explain`).
     *
     * @return array<string, mixed>
     */
    public function execute(string $connectionValue, string $query, array $options = []): array
    {
        [$type, $name] = $this->parseConnection($connectionValue);
        $rawQuery = trim($query);
        $readonly = $this->isReadOnlyEnforced() || !empty($options['readonly']);
        $limit = isset($options['limit']) ? (int) $options['limit'] : 100;
        if ($limit < 0) {
            $limit = 100;
        }
        $effectiveLimit = $limit === 0 ? self::MAX_SAFETY_ROWS : min($limit, self::MAX_SAFETY_ROWS);
        $explain = !empty($options['explain']);

        if ($rawQuery === '') {
            return $this->errorPayload($connectionValue, $type, $rawQuery, 'Query cannot be empty.');
        }

        if ($type === 'redis') {
            return $this->executeRedis($name, $connectionValue, $rawQuery, $readonly);
        }

        $config = config('database.connections.'.$name);
        if (!is_array($config)) {
            return $this->errorPayload($connectionValue, 'unknown', $rawQuery, "Connection [{$name}] is not configured.");
        }

        $driver = strtolower((string) ($config['driver'] ?? ''));

        if ($driver === 'mongodb') {
            return $this->executeMongo($config, $connectionValue, $rawQuery, $readonly);
        }

        return $this->executeSql($name, $connectionValue, $driver, $rawQuery, $readonly, $effectiveLimit, $limit > 0, $explain);
    }

    /**
     * Execute a SQL query with safety checks, row capping, and ASCII formatting.
     *
     * @param string $connName       Laravel DB connection name.
     * @param string $connectionVal  Prefixed connection identifier.
     * @param string $driver         Database driver name.
     * @param string $rawQuery       Raw SQL query string.
     * @param bool   $readonly       Whether read-only mode is active.
     * @param int    $effectiveLimit Effective maximum rows to return.
     * @param bool   $limitExplicit  Whether user requested an explicit row cap.
     * @param bool   $explain        Whether to prepend EXPLAIN to the query.
     *
     * @return array<string, mixed>
     */
    protected function executeSql(
        string $connName,
        string $connectionVal,
        string $driver,
        string $rawQuery,
        bool $readonly,
        int $effectiveLimit,
        bool $limitExplicit,
        bool $explain
    ): array {
        $sql = $this->stripTrailingTerminators($rawQuery);

        if ($sql === '') {
            return $this->errorPayload($connectionVal, $driver, $rawQuery, 'Query cannot be empty.');
        }

        $verb = $this->detectSqlVerb($sql);
        if ($explain && $verb !== 'EXPLAIN') {
            if ($driver === 'sqlite') {
                $sql = 'EXPLAIN QUERY PLAN '.$sql;
            } elseif (in_array($driver, ['mysql', 'mariadb', 'pgsql'], true)) {
                $sql = 'EXPLAIN '.$sql;
            }
            $verb = $this->detectSqlVerb($sql);
        }

        if ($readonly && !$this->isReadOnlySql($sql)) {
            return $this->errorPayload(
                $connectionVal,
                $driver,
                $sql,
                trans('lavero-admin-helpers::helpers.db_readonly_blocked'),
                true
            );
        }

        $startedAt = microtime(true);

        try {
            $connection = DB::connection($connName);

            if ($this->isReadOnlySql($sql)) {
                $result = $connection->select($sql);
                $durationMs = round((microtime(true) - $startedAt) * 1000, 1);

                $totalFetched = count($result);
                $truncated = $totalFetched > $effectiveLimit;
                $sliced = $truncated ? array_slice($result, 0, $effectiveLimit) : $result;

                $rows = [];
                $columns = [];

                foreach ($sliced as $rowObj) {
                    $rowArr = (array) $rowObj;
                    if ($columns === []) {
                        $columns = array_map('strval', array_keys($rowArr));
                    }

                    $normalizedRow = [];
                    foreach ($columns as $col) {
                        $normalizedRow[$col] = $this->normalizeValue($rowArr[$col] ?? null);
                    }
                    $rows[] = $normalizedRow;
                }

                $asciiTable = $rows !== [] ? $this->renderAsciiTable($columns, array_slice($rows, 0, self::MAX_ASCII_ROWS)) : '';
                if ($rows !== [] && count($rows) > self::MAX_ASCII_ROWS) {
                    $asciiTable .= "\n... (ASCII preview limited to ".self::MAX_ASCII_ROWS.' rows)';
                }

                return [
                    'status'        => true,
                    'connection'    => $connectionVal,
                    'driver'        => $driver,
                    'query'         => $sql,
                    'result_type'   => $rows === [] ? 'empty' : 'table',
                    'columns'       => $columns,
                    'rows'          => $rows,
                    'row_count'     => count($rows),
                    'total_fetched' => $totalFetched,
                    'truncated'     => $truncated && ($limitExplicit || $totalFetched > self::MAX_SAFETY_ROWS),
                    'affected_rows' => null,
                    'duration_ms'   => $durationMs,
                    'executed_at'   => now()->format('H:i:s'),
                    'message'       => $rows === [] ? 'Empty set' : '',
                    'ascii_table'   => $asciiTable,
                    'raw_value'     => $rows,
                ];
            }

            if (in_array($verb, self::WRITE_AFFECTING_SQL_VERBS, true)) {
                $affected = (int) $connection->affectingStatement($sql);
                $durationMs = round((microtime(true) - $startedAt) * 1000, 1);

                return [
                    'status'        => true,
                    'connection'    => $connectionVal,
                    'driver'        => $driver,
                    'query'         => $sql,
                    'result_type'   => 'affected',
                    'columns'       => [],
                    'rows'          => [],
                    'row_count'     => 0,
                    'total_fetched' => 0,
                    'truncated'     => false,
                    'affected_rows' => $affected,
                    'duration_ms'   => $durationMs,
                    'executed_at'   => now()->format('H:i:s'),
                    'message'       => "Query OK, {$affected} row(s) affected.",
                    'ascii_table'   => "Query OK, {$affected} row(s) affected.",
                    'raw_value'     => ['affected_rows' => $affected],
                ];
            }

            $connection->statement($sql);
            $durationMs = round((microtime(true) - $startedAt) * 1000, 1);

            return [
                'status'        => true,
                'connection'    => $connectionVal,
                'driver'        => $driver,
                'query'         => $sql,
                'result_type'   => 'statement',
                'columns'       => [],
                'rows'          => [],
                'row_count'     => 0,
                'total_fetched' => 0,
                'truncated'     => false,
                'affected_rows' => null,
                'duration_ms'   => $durationMs,
                'executed_at'   => now()->format('H:i:s'),
                'message'       => 'Statement executed successfully.',
                'ascii_table'   => 'Statement executed successfully.',
                'raw_value'     => ['ok' => true],
            ];
        } catch (Throwable $e) {
            return $this->errorPayload(
                $connectionVal,
                $driver,
                $sql,
                $e->getMessage(),
                false,
                round((microtime(true) - $startedAt) * 1000, 1)
            );
        }
    }

    /**
     * Execute a Redis raw command safely with read-only validation.
     *
     * @param string $connName      Redis connection name.
     * @param string $connectionVal Prefixed connection identifier.
     * @param string $rawCommand    Raw Redis command string.
     * @param bool   $readonly      Whether read-only mode is active.
     *
     * @return array<string, mixed>
     */
    protected function executeRedis(string $connName, string $connectionVal, string $rawCommand, bool $readonly): array
    {
        try {
            $tokens = $this->tokenizeRedisCommand($rawCommand);
        } catch (InvalidArgumentException $e) {
            return $this->errorPayload($connectionVal, 'redis', $rawCommand, $e->getMessage());
        }

        if ($tokens === []) {
            return $this->errorPayload($connectionVal, 'redis', $rawCommand, 'Query cannot be empty.');
        }

        if ($readonly && !$this->isReadOnlyRedis($tokens)) {
            return $this->errorPayload(
                $connectionVal,
                'redis',
                $rawCommand,
                trans('lavero-admin-helpers::helpers.db_readonly_blocked'),
                true
            );
        }

        $startedAt = microtime(true);

        try {
            $result = Redis::connection($connName)->executeRaw($tokens);
            $durationMs = round((microtime(true) - $startedAt) * 1000, 1);

            if (is_string($result) && Str::startsWith($result, ['ERR ', 'WRONGTYPE ', 'NOAUTH ', 'WRONGPASS '])) {
                return $this->errorPayload($connectionVal, 'redis', $rawCommand, $result, false, $durationMs);
            }

            $cmdUpper = strtoupper((string) $tokens[0]);
            $isPaired = in_array($cmdUpper, ['HGETALL', 'CONFIG'], true);

            $columns = [];
            $rows = [];
            $resultType = 'scalar';
            $normalized = $this->normalizeValue($result);

            if ($normalized === null) {
                $resultType = 'empty';
                $text = '(nil)';
            } elseif (is_array($normalized)) {
                if ($this->isAssoc($normalized)) {
                    $resultType = 'table';
                    $columns = ['key', 'value'];
                    foreach ($normalized as $k => $v) {
                        $rows[] = ['key' => (string) $k, 'value' => $this->normalizeValue($v)];
                    }
                    $text = $this->renderAsciiTable($columns, $rows);
                } elseif ($isPaired && count($normalized) > 0 && count($normalized) % 2 === 0) {
                    $resultType = 'table';
                    $columns = ['field', 'value'];
                    for ($i = 0; $i < count($normalized); $i += 2) {
                        $rows[] = [
                            'field' => $this->scalarToString($normalized[$i]),
                            'value' => $this->normalizeValue($normalized[$i + 1]),
                        ];
                    }
                    $text = $this->renderAsciiTable($columns, $rows);
                } else {
                    $resultType = $normalized === [] ? 'empty' : 'table';
                    $columns = ['index', 'value'];
                    foreach (array_values($normalized) as $idx => $v) {
                        $rows[] = ['index' => $idx + 1, 'value' => $this->normalizeValue($v)];
                    }
                    $text = $rows !== [] ? $this->renderAsciiTable($columns, $rows) : '(empty array)';
                }
            } else {
                $text = $this->scalarToString($normalized);
            }

            return [
                'status'        => true,
                'connection'    => $connectionVal,
                'driver'        => 'redis',
                'query'         => $rawCommand,
                'result_type'   => $resultType,
                'columns'       => $columns,
                'rows'          => $rows,
                'row_count'     => count($rows),
                'total_fetched' => count($rows),
                'truncated'     => false,
                'affected_rows' => null,
                'duration_ms'   => $durationMs,
                'executed_at'   => now()->format('H:i:s'),
                'message'       => $resultType === 'empty' ? '(nil)' : ($resultType === 'scalar' ? $text : ''),
                'ascii_table'   => $text,
                'raw_value'     => $normalized,
            ];
        } catch (Throwable $e) {
            return $this->errorPayload(
                $connectionVal,
                'redis',
                $rawCommand,
                $e->getMessage(),
                false,
                round((microtime(true) - $startedAt) * 1000, 1)
            );
        }
    }

    /**
     * Execute a MongoDB eval command if the MongoDB PHP extension is available.
     *
     * @param array<string, mixed> $config        Connection config array.
     * @param string               $connectionVal Prefixed connection identifier.
     * @param string               $rawQuery      MongoDB query text.
     * @param bool                 $readonly      Whether read-only mode is active.
     *
     * @return array<string, mixed>
     */
    protected function executeMongo(array $config, string $connectionVal, string $rawQuery, bool $readonly): array
    {
        if (!class_exists(\MongoDB\Driver\Manager::class) || !class_exists(\MongoDB\Driver\Command::class)) {
            return $this->errorPayload(
                $connectionVal,
                'mongodb',
                $rawQuery,
                trans('lavero-admin-helpers::helpers.db_mongodb_missing')
            );
        }

        if ($readonly && preg_match('/\b(insert|update|remove|delete|drop|createIndex|save)\s*\(/i', $rawQuery)) {
            return $this->errorPayload(
                $connectionVal,
                'mongodb',
                $rawQuery,
                trans('lavero-admin-helpers::helpers.db_readonly_blocked'),
                true
            );
        }

        $query = $rawQuery;
        if (Str::contains($query, '.find(') && !Str::contains($query, '.toArray(')) {
            $query .= '.toArray()';
        }

        $startedAt = microtime(true);

        try {
            $host = (string) ($config['host'] ?? '127.0.0.1');
            $port = (string) ($config['port'] ?? '27017');
            $database = (string) ($config['database'] ?? 'admin');

            $manager = new \MongoDB\Driver\Manager("mongodb://{$host}:{$port}");
            $command = new \MongoDB\Driver\Command(['eval' => $query]);
            $cursor = $manager->executeCommand($database, $command);
            $durationMs = round((microtime(true) - $startedAt) * 1000, 1);

            $result = json_decode(json_encode($cursor->toArray()[0] ?? null), true);

            if (is_array($result) && isset($result['errmsg'])) {
                return $this->errorPayload($connectionVal, 'mongodb', $rawQuery, (string) $result['errmsg'], false, $durationMs);
            }

            $retval = is_array($result) && array_key_exists('retval', $result) ? $result['retval'] : $result;
            $pretty = json_encode($retval, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?: '';

            return [
                'status'        => true,
                'connection'    => $connectionVal,
                'driver'        => 'mongodb',
                'query'         => $rawQuery,
                'result_type'   => 'json',
                'columns'       => [],
                'rows'          => [],
                'row_count'     => is_array($retval) ? count($retval) : 0,
                'total_fetched' => is_array($retval) ? count($retval) : 0,
                'truncated'     => false,
                'affected_rows' => null,
                'duration_ms'   => $durationMs,
                'executed_at'   => now()->format('H:i:s'),
                'message'       => '',
                'ascii_table'   => $pretty,
                'raw_value'     => $retval,
            ];
        } catch (Throwable $e) {
            return $this->errorPayload(
                $connectionVal,
                'mongodb',
                $rawQuery,
                $e->getMessage(),
                false,
                round((microtime(true) - $startedAt) * 1000, 1)
            );
        }
    }

    /**
     * Fetch tables list for a SQL connection using Laravel Schema API or SQL fallbacks.
     *
     * @param string $connName    Laravel DB connection name.
     * @param string $driver      Database driver name.
     * @param string $rawDatabase Database name or SQLite file path.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function fetchSqlTables(string $connName, string $driver, string $rawDatabase): array
    {
        try {
            $schemaBuilder = Schema::connection($connName);
            if (method_exists($schemaBuilder, 'getTables')) {
                $tables = [];
                foreach ($schemaBuilder->getTables() as $table) {
                    $row = is_array($table) ? $table : (array) $table;
                    $tableName = (string) ($row['name'] ?? '');
                    if ($tableName === '') {
                        continue;
                    }

                    $tables[] = [
                        'name'    => $tableName,
                        'rows'    => null,
                        'size'    => isset($row['size']) && is_numeric($row['size']) ? (int) $row['size'] : null,
                        'engine'  => (string) ($row['engine'] ?? ''),
                        'comment' => (string) ($row['comment'] ?? ''),
                    ];
                }

                return $tables;
            }
        } catch (Throwable $e) {
            // Fall through to driver-specific SQL fallback.
        }

        $tables = [];
        try {
            $conn = DB::connection($connName);

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                foreach ($conn->select('SHOW TABLE STATUS') as $row) {
                    $arr = (array) $row;
                    $tableName = (string) ($arr['Name'] ?? '');
                    if ($tableName === '') {
                        continue;
                    }
                    $size = (int) ($arr['Data_length'] ?? 0) + (int) ($arr['Index_length'] ?? 0);
                    $tables[] = [
                        'name'    => $tableName,
                        'rows'    => isset($arr['Rows']) && is_numeric($arr['Rows']) ? (int) $arr['Rows'] : null,
                        'size'    => $size,
                        'engine'  => (string) ($arr['Engine'] ?? ''),
                        'comment' => (string) ($arr['Comment'] ?? ''),
                    ];
                }
            } elseif ($driver === 'sqlite') {
                foreach ($conn->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name") as $row) {
                    $arr = (array) $row;
                    $tableName = (string) ($arr['name'] ?? '');
                    if ($tableName === '') {
                        continue;
                    }
                    $tables[] = [
                        'name'    => $tableName,
                        'rows'    => null,
                        'size'    => null,
                        'engine'  => 'sqlite',
                        'comment' => '',
                    ];
                }
            } elseif ($driver === 'pgsql') {
                foreach ($conn->select("SELECT tablename AS name FROM pg_catalog.pg_tables WHERE schemaname = current_schema() ORDER BY tablename") as $row) {
                    $arr = (array) $row;
                    $tableName = (string) ($arr['name'] ?? '');
                    if ($tableName === '') {
                        continue;
                    }
                    $tables[] = [
                        'name'    => $tableName,
                        'rows'    => null,
                        'size'    => null,
                        'engine'  => 'pgsql',
                        'comment' => '',
                    ];
                }
            } else {
                foreach ($conn->select("SELECT TABLE_NAME AS name FROM information_schema.tables WHERE TABLE_CATALOG = ? AND TABLE_TYPE = 'BASE TABLE'", [$rawDatabase]) as $row) {
                    $arr = (array) $row;
                    $tableName = (string) ($arr['name'] ?? '');
                    if ($tableName !== '') {
                        $tables[] = [
                            'name'    => $tableName,
                            'rows'    => null,
                            'size'    => null,
                            'engine'  => $driver,
                            'comment' => '',
                        ];
                    }
                }
            }
        } catch (Throwable $e) {
            // Return empty array on schema access errors.
        }

        return $tables;
    }

    /**
     * Strip a configured table prefix from a physical table name.
     *
     * Returns the unprefixed table name suitable for Laravel Schema API calls,
     * the original name when no prefix is configured, or null when the physical
     * table does not start with the configured prefix.
     *
     * @param string $table  Physical table name from the database.
     * @param string $prefix Configured Laravel connection table prefix.
     *
     * @return string|null
     */
    public function stripTablePrefix(string $table, string $prefix): ?string
    {
        if ($prefix === '') {
            return $table;
        }

        if (str_starts_with($table, $prefix)) {
            return substr($table, strlen($prefix));
        }

        return null;
    }

    /**
     * Resolve the unprefixed table name for a connection's Schema builder calls.
     *
     * @param string $connName Laravel DB connection name.
     * @param string $table    Physical table name from the database.
     *
     * @return string|null
     */
    protected function resolveUnprefixedTable(string $connName, string $table): ?string
    {
        try {
            $prefix = (string) DB::connection($connName)->getTablePrefix();
        } catch (Throwable $e) {
            return null;
        }

        return $this->stripTablePrefix($table, $prefix);
    }

    /**
     * Fetch columns metadata for a validated table.
     *
     * @param string $connName Laravel DB connection name.
     * @param string $driver   Database driver name.
     * @param string $table    Validated physical table name.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function fetchTableColumns(string $connName, string $driver, string $table): array
    {
        $primaryCols = [];
        try {
            $indexes = $this->fetchTableIndexes($connName, $driver, $table);
            foreach ($indexes as $idx) {
                if (!empty($idx['primary'])) {
                    foreach ($idx['columns'] as $col) {
                        $primaryCols[$col] = true;
                    }
                }
            }
        } catch (Throwable $e) {
            $primaryCols = [];
        }

        $unprefixed = $this->resolveUnprefixedTable($connName, $table);

        if ($unprefixed !== null) {
            try {
                $schemaBuilder = Schema::connection($connName);
                if (method_exists($schemaBuilder, 'getColumns')) {
                    $cols = [];
                    foreach ($schemaBuilder->getColumns($unprefixed) as $column) {
                        $row = is_array($column) ? $column : (array) $column;
                        $colName = (string) ($row['name'] ?? '');
                        if ($colName === '') {
                            continue;
                        }
                        $cols[] = [
                            'name'           => $colName,
                            'type'           => (string) ($row['type'] ?? $row['type_name'] ?? ''),
                            'nullable'       => (bool) ($row['nullable'] ?? false),
                            'default'        => isset($row['default']) ? (string) $row['default'] : null,
                            'primary'        => isset($primaryCols[$colName]),
                            'auto_increment' => (bool) ($row['auto_increment'] ?? false),
                            'comment'        => (string) ($row['comment'] ?? ''),
                        ];
                    }

                    if ($cols !== []) {
                        return $cols;
                    }
                }
            } catch (Throwable $e) {
                // Fall through to SQL fallback.
            }
        }

        $cols = [];
        try {
            $conn = DB::connection($connName);
            $quoted = $this->quoteIdentifier($table, $driver);

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                foreach ($conn->select("SHOW FULL COLUMNS FROM {$quoted}") as $row) {
                    $arr = (array) $row;
                    $colName = (string) ($arr['Field'] ?? '');
                    $cols[] = [
                        'name'           => $colName,
                        'type'           => (string) ($arr['Type'] ?? ''),
                        'nullable'       => strtoupper((string) ($arr['Null'] ?? 'NO')) === 'YES',
                        'default'        => array_key_exists('Default', $arr) && $arr['Default'] !== null ? (string) $arr['Default'] : null,
                        'primary'        => strtoupper((string) ($arr['Key'] ?? '')) === 'PRI',
                        'auto_increment' => str_contains(strtolower((string) ($arr['Extra'] ?? '')), 'auto_increment'),
                        'comment'        => (string) ($arr['Comment'] ?? ''),
                    ];
                }
            } elseif ($driver === 'sqlite') {
                foreach ($conn->select("PRAGMA table_info({$quoted})") as $row) {
                    $arr = (array) $row;
                    $cols[] = [
                        'name'           => (string) ($arr['name'] ?? ''),
                        'type'           => (string) ($arr['type'] ?? ''),
                        'nullable'       => ((int) ($arr['notnull'] ?? 0)) === 0,
                        'default'        => isset($arr['dflt_value']) ? (string) $arr['dflt_value'] : null,
                        'primary'        => ((int) ($arr['pk'] ?? 0)) > 0,
                        'auto_increment' => false,
                        'comment'        => '',
                    ];
                }
            } elseif ($driver === 'pgsql') {
                foreach ($conn->select(
                    'SELECT column_name, data_type, is_nullable, column_default FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = ? ORDER BY ordinal_position',
                    [$table]
                ) as $row) {
                    $arr = (array) $row;
                    $colName = (string) ($arr['column_name'] ?? '');
                    $cols[] = [
                        'name'           => $colName,
                        'type'           => (string) ($arr['data_type'] ?? ''),
                        'nullable'       => strtoupper((string) ($arr['is_nullable'] ?? 'NO')) === 'YES',
                        'default'        => isset($arr['column_default']) ? (string) $arr['column_default'] : null,
                        'primary'        => isset($primaryCols[$colName]),
                        'auto_increment' => str_contains((string) ($arr['column_default'] ?? ''), 'nextval('),
                        'comment'        => '',
                    ];
                }
            }
        } catch (Throwable $e) {
            // Return empty columns on failure.
        }

        return $cols;
    }

    /**
     * Fetch index metadata for a validated table.
     *
     * @param string $connName Laravel DB connection name.
     * @param string $driver   Database driver name.
     * @param string $table    Validated physical table name.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function fetchTableIndexes(string $connName, string $driver, string $table): array
    {
        $unprefixed = $this->resolveUnprefixedTable($connName, $table);

        if ($unprefixed !== null) {
            try {
                $schemaBuilder = Schema::connection($connName);
                if (method_exists($schemaBuilder, 'getIndexes')) {
                    $indexes = [];
                    foreach ($schemaBuilder->getIndexes($unprefixed) as $index) {
                        $row = is_array($index) ? $index : (array) $index;
                        $indexes[] = [
                            'name'    => (string) ($row['name'] ?? ''),
                            'columns' => array_values(array_map('strval', (array) ($row['columns'] ?? []))),
                            'unique'  => (bool) ($row['unique'] ?? false),
                            'primary' => (bool) ($row['primary'] ?? false),
                        ];
                    }

                    if ($indexes !== []) {
                        return $indexes;
                    }
                }
            } catch (Throwable $e) {
                // Fall through to driver-specific SQL fallback.
            }
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            try {
                $quoted = $this->quoteIdentifier($table, $driver);
                $grouped = [];
                foreach (DB::connection($connName)->select("SHOW INDEX FROM {$quoted}") as $row) {
                    $arr = (array) $row;
                    $keyName = (string) ($arr['Key_name'] ?? '');
                    if ($keyName === '') {
                        continue;
                    }
                    if (!isset($grouped[$keyName])) {
                        $grouped[$keyName] = [
                            'name'    => $keyName,
                            'columns' => [],
                            'unique'  => ((int) ($arr['Non_unique'] ?? 1)) === 0,
                            'primary' => $keyName === 'PRIMARY',
                        ];
                    }
                    $grouped[$keyName]['columns'][] = (string) ($arr['Column_name'] ?? '');
                }

                return array_values($grouped);
            } catch (Throwable $e) {
                return [];
            }
        }

        if ($driver === 'sqlite') {
            try {
                $conn = DB::connection($connName);
                $quoted = $this->quoteIdentifier($table, $driver);
                $indexes = [];

                foreach ($conn->select("PRAGMA index_list({$quoted})") as $row) {
                    $arr = (array) $row;
                    $idxName = (string) ($arr['name'] ?? '');
                    if ($idxName === '') {
                        continue;
                    }

                    $idxQuoted = $this->quoteIdentifier($idxName, $driver);
                    $cols = [];
                    foreach ($conn->select("PRAGMA index_info({$idxQuoted})") as $colRow) {
                        $colName = (string) (((array) $colRow)['name'] ?? '');
                        if ($colName !== '') {
                            $cols[] = $colName;
                        }
                    }

                    $indexes[] = [
                        'name'    => $idxName,
                        'columns' => $cols,
                        'unique'  => ((int) ($arr['unique'] ?? 0)) === 1,
                        'primary' => ((string) ($arr['origin'] ?? '')) === 'pk',
                    ];
                }

                return $indexes;
            } catch (Throwable $e) {
                return [];
            }
        }

        return [];
    }

    /**
     * Fetch foreign key metadata for a validated table.
     *
     * @param string $connName Laravel DB connection name.
     * @param string $table    Validated physical table name.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function fetchTableForeignKeys(string $connName, string $table): array
    {
        $unprefixed = $this->resolveUnprefixedTable($connName, $table);

        if ($unprefixed === null) {
            return [];
        }

        try {
            $schemaBuilder = Schema::connection($connName);
            if (method_exists($schemaBuilder, 'getForeignKeys')) {
                $fks = [];
                foreach ($schemaBuilder->getForeignKeys($unprefixed) as $fk) {
                    $row = is_array($fk) ? $fk : (array) $fk;
                    $fks[] = [
                        'name'            => (string) ($row['name'] ?? ''),
                        'columns'         => array_values(array_map('strval', (array) ($row['columns'] ?? []))),
                        'foreign_table'   => (string) ($row['foreign_table'] ?? ''),
                        'foreign_columns' => array_values(array_map('strval', (array) ($row['foreign_columns'] ?? []))),
                    ];
                }

                return $fks;
            }
        } catch (Throwable $e) {
            return [];
        }

        return [];
    }

    /**
     * List Redis database stats and up to 100 sample keys using non-blocking SCAN.
     *
     * @param string $connName Redis connection name.
     *
     * @return array<string, mixed>
     */
    protected function listRedisSchema(string $connName): array
    {
        $stats = [
            'dbsize'  => null,
            'memory'  => '',
            'version' => '',
        ];
        $keys = [];

        try {
            $redis = Redis::connection($connName);

            try {
                $stats['dbsize'] = (int) $redis->executeRaw(['DBSIZE']);
            } catch (Throwable $e) {
                $stats['dbsize'] = null;
            }

            try {
                $info = $redis->executeRaw(['INFO']);
                if (is_string($info)) {
                    if (preg_match('/^redis_version:([^\r\n]+)/m', $info, $m)) {
                        $stats['version'] = trim($m[1]);
                    }
                    if (preg_match('/^used_memory_human:([^\r\n]+)/m', $info, $m)) {
                        $stats['memory'] = trim($m[1]);
                    }
                } elseif (is_array($info)) {
                    $stats['version'] = (string) ($info['Server']['redis_version'] ?? $info['redis_version'] ?? '');
                    $stats['memory'] = (string) ($info['Memory']['used_memory_human'] ?? $info['used_memory_human'] ?? '');
                }
            } catch (Throwable $e) {
                // Ignore INFO restrictions on managed Redis.
            }

            $cursor = '0';
            $collected = [];
            $iterations = 0;

            while (count($collected) < 100 && $iterations < 5) {
                $iterations++;
                $resp = $redis->executeRaw(['SCAN', $cursor, 'COUNT', '50']);
                if (!is_array($resp) || count($resp) < 2) {
                    break;
                }

                $cursor = (string) ($resp[0] ?? '0');
                $batch = is_array($resp[1] ?? null) ? $resp[1] : [];

                foreach ($batch as $key) {
                    $keyStr = (string) $key;
                    if ($keyStr !== '' && !isset($collected[$keyStr])) {
                        $collected[$keyStr] = true;
                        if (count($collected) >= 100) {
                            break;
                        }
                    }
                }

                if ($cursor === '0') {
                    break;
                }
            }

            foreach (array_keys($collected) as $keyStr) {
                $keyType = '';
                $ttl = -1;

                try {
                    $rawType = $redis->executeRaw(['TYPE', $keyStr]);
                    $keyType = is_string($rawType) ? $rawType : (string) $rawType;
                } catch (Throwable $e) {
                    $keyType = '';
                }

                try {
                    $ttl = (int) $redis->executeRaw(['TTL', $keyStr]);
                } catch (Throwable $e) {
                    $ttl = -1;
                }

                $keys[] = [
                    'name' => $keyStr,
                    'type' => $keyType,
                    'ttl'  => $ttl,
                ];
            }

            usort($keys, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));
        } catch (Throwable $e) {
            throw new InvalidArgumentException($e->getMessage(), 0, $e);
        }

        return [
            'type'     => 'redis',
            'driver'   => 'redis',
            'database' => (string) config("database.redis.{$connName}.database", '0'),
            'version'  => $stats['version'],
            'stats'    => $stats,
            'keys'     => $keys,
        ];
    }

    /**
     * Fetch the SQL server version best-effort.
     *
     * @param string $connName Laravel DB connection name.
     * @param string $driver   Database driver name.
     *
     * @return string
     */
    protected function fetchSqlVersion(string $connName, string $driver): string
    {
        try {
            $query = match ($driver) {
                'sqlite' => 'SELECT sqlite_version() AS v',
                'sqlsrv' => 'SELECT @@VERSION AS v',
                default  => 'SELECT VERSION() AS v',
            };
            $row = DB::connection($connName)->selectOne($query);
            $val = $row ? (string) (((array) $row)['v'] ?? '') : '';
            if (strlen($val) > 48) {
                $val = substr($val, 0, 48).'...';
            }

            return trim($val);
        } catch (Throwable $e) {
            return '';
        }
    }

    /**
     * Quote a SQL identifier according to the database driver.
     *
     * @param string $identifier Table or column identifier.
     * @param string $driver     Database driver name.
     *
     * @return string
     */
    protected function quoteIdentifier(string $identifier, string $driver): string
    {
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            return '`'.str_replace('`', '``', $identifier).'`';
        }

        if ($driver === 'sqlsrv') {
            return '['.str_replace(']', ']]', $identifier).']';
        }

        return '"'.str_replace('"', '""', $identifier).'"';
    }

    /**
     * Strip single- and double-quoted string literals to inspect SQL keywords safely.
     *
     * @param string $sql SQL text without leading comments.
     *
     * @return string
     */
    protected function stripQuotedStrings(string $sql): string
    {
        $sql = preg_replace("/'(?:''|\\\\'|[^'])*'/", "''", $sql) ?? $sql;
        $sql = preg_replace('/"(?:""|\\\\"|[^"])*"/', '""', $sql) ?? $sql;

        return $sql;
    }

    /**
     * Remove embedded credentials from a host or URL string.
     *
     * @param string $value Raw host or URL from config.
     *
     * @return string
     */
    protected function sanitizeHost(string $value): string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }

        if (str_contains($trimmed, '://')) {
            $parts = parse_url($trimmed);
            if (is_array($parts) && !empty($parts['host'])) {
                return $parts['host'].(!empty($parts['port']) ? ':'.$parts['port'] : '');
            }
        }

        return (string) preg_replace('/^[^@\/\s]+@/', '', $trimmed);
    }

    /**
     * Normalize a database or Redis value into a JSON-safe scalar, array, or hex string.
     *
     * @param mixed $value Raw value returned by driver.
     *
     * @return mixed
     */
    protected function normalizeValue(mixed $value): mixed
    {
        if ($value === null || is_bool($value) || is_int($value) || is_float($value)) {
            return $value;
        }

        if (is_string($value)) {
            if (!mb_check_encoding($value, 'UTF-8')) {
                return '0x'.bin2hex($value);
            }

            return $value;
        }

        if (is_array($value)) {
            $out = [];
            foreach ($value as $k => $v) {
                $out[$k] = $this->normalizeValue($v);
            }

            return $out;
        }

        if (is_object($value)) {
            if (method_exists($value, '__toString')) {
                return $this->normalizeValue((string) $value);
            }

            return $this->normalizeValue(json_decode(json_encode($value), true));
        }

        return (string) $value;
    }

    /**
     * Convert a normalized value to a compact string for ASCII tables.
     *
     * @param mixed $value Normalized value.
     *
     * @return string
     */
    protected function scalarToString(mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?: '[]';
        }

        return (string) $value;
    }

    /**
     * Render columns and rows into a plain ASCII table using Symfony Console Table.
     *
     * @param array<int, string>             $columns Column names.
     * @param array<int, array<string, mixed>> $rows    Row arrays.
     *
     * @return string
     */
    protected function renderAsciiTable(array $columns, array $rows): string
    {
        $output = new BufferedOutput();
        $table = new Table($output);

        $tableRows = [];
        foreach ($rows as $row) {
            $line = [];
            foreach ($columns as $col) {
                $line[] = $this->scalarToString($row[$col] ?? null);
            }
            $tableRows[] = $line;
        }

        $table->setHeaders($columns)->setRows($tableRows)->setStyle('default')->render();

        return trim($output->fetch(), "\r\n");
    }

    /**
     * Determine whether an array has non-sequential string keys.
     *
     * @param array<mixed> $arr Input array.
     *
     * @return bool
     */
    protected function isAssoc(array $arr): bool
    {
        if ($arr === []) {
            return false;
        }

        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    /**
     * Build a standardized error response payload.
     *
     * @param string $connectionValue Prefixed connection value.
     * @param string $driver          Driver name.
     * @param string $query           Query string that failed.
     * @param string $message         Human-readable error message.
     * @param bool   $blocked         Whether execution was blocked by read-only mode.
     * @param float  $durationMs      Elapsed execution time in milliseconds.
     *
     * @return array<string, mixed>
     */
    protected function errorPayload(
        string $connectionValue,
        string $driver,
        string $query,
        string $message,
        bool $blocked = false,
        float $durationMs = 0.0
    ): array {
        return [
            'status'        => false,
            'blocked'       => $blocked,
            'connection'    => $connectionValue,
            'driver'        => $driver,
            'query'         => $query,
            'result_type'   => 'error',
            'columns'       => [],
            'rows'          => [],
            'row_count'     => 0,
            'total_fetched' => 0,
            'truncated'     => false,
            'affected_rows' => null,
            'duration_ms'   => $durationMs,
            'executed_at'   => now()->format('H:i:s'),
            'message'       => $message,
            'ascii_table'   => $message,
            'raw_value'     => null,
        ];
    }
}
