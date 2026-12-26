<?php

namespace LaveroAdmin\Admin\Helpers\Scaffold;

use Illuminate\Database\Migrations\MigrationCreator as BaseMigrationCreator;
use Illuminate\Support\Arr;

class MigrationCreator extends BaseMigrationCreator
{
    /**
     * @var string
     */
    protected $bluePrint = '';

    /**
     * Create a new model.
     *
     * @param string    $name
     * @param string    $path
     * @param null      $table
     * @param bool|true $create
     *
     * @return string
     */
    public function create($name, $path, $table = null, $create = true)
    {
        $this->ensureMigrationDoesntAlreadyExist($name);

        $path = $this->getPath($name, $path);

        $stub = $this->files->get(__DIR__.'/stubs/create.stub');

        $this->files->put($path, $this->customPopulateStub($name, $stub, $table));

        $this->customFirePostCreateHooks($table, $path);

        return $path;
    }

    /**
     * Fire the registered post create hooks.
     *
     * @param string|null $table
     * @param string      $path
     *
     * @return void
     */
    protected function customFirePostCreateHooks($table, $path)
    {
        foreach ($this->postCreate as $callback) {
            $callback($table, $path);
        }
    }

    /**
     * Populate stub.
     *
     * @param string $name
     * @param string $stub
     * @param string $table
     *
     * @return mixed
     */
    protected function customPopulateStub($name, $stub, $table)
    {
        return str_replace(
            ['DummyClass', 'DummyTable', 'DummyStructure'],
            [$this->getClassName($name), $table, $this->bluePrint],
            $stub
        );
    }

    /**
     * Build the table blueprint.
     *
     * @param array      $fields
     * @param string     $keyName
     * @param bool|true  $useTimestamps
     * @param bool|false $softDeletes
     *
     * @throws \Exception
     *
     * @return $this
     */
    public function buildBluePrint($fields = [], $keyName = 'id', $useTimestamps = true, $softDeletes = false)
    {
        $fields = array_filter($fields, function ($field) {
            return isset($field['name']) && !empty($field['name']);
        });

        if (empty($fields)) {
            throw new \Exception('Table fields can\'t be empty');
        }

        if (!preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', (string) $keyName)) {
            throw new \InvalidArgumentException('Invalid primary key identifier.');
        }

        $allowedTypes = [
            'string', 'integer', 'text', 'float', 'double', 'decimal', 'boolean', 'date', 'time',
            'dateTime', 'timestamp', 'char', 'mediumText', 'longText', 'tinyInteger', 'smallInteger',
            'mediumInteger', 'bigInteger', 'unsignedTinyInteger', 'unsignedSmallInteger', 'unsignedMediumInteger',
            'unsignedInteger', 'unsignedBigInteger', 'enum', 'json', 'jsonb', 'dateTimeTz', 'timeTz',
            'timestampTz', 'nullableTimestamps', 'binary', 'ipAddress', 'macAddress',
        ];
        $allowedKeys = ['unique', 'index', 'fulltext', 'spatialIndex'];

        $rows[] = '$table->increments('.var_export($keyName, true).");\n";

        foreach ($fields as $field) {
            $fieldName = (string) ($field['name'] ?? '');
            $fieldType = (string) ($field['type'] ?? '');
            if (!preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', $fieldName)) {
                throw new \InvalidArgumentException("Invalid column name [{$fieldName}].");
            }
            if (!in_array($fieldType, $allowedTypes, true)) {
                throw new \InvalidArgumentException("Invalid column type [{$fieldType}].");
            }

            $column = "\$table->{$fieldType}(".var_export($fieldName, true).')';

            if (!empty($field['key'])) {
                $fieldKey = (string) $field['key'];
                if (!in_array($fieldKey, $allowedKeys, true)) {
                    throw new \InvalidArgumentException("Invalid index type [{$fieldKey}].");
                }
                $column .= "->{$fieldKey}()";
            }

            if (isset($field['default']) && $field['default'] !== '') {
                $column .= '->default('.var_export((string) $field['default'], true).')';
            }

            if (isset($field['comment']) && $field['comment'] !== '') {
                $column .= '->comment('.var_export((string) $field['comment'], true).')';
            }

            if (Arr::get($field, 'nullable') == 'on') {
                $column .= '->nullable()';
            }

            $rows[] = $column.";\n";
        }

        if ($useTimestamps) {
            $rows[] = "\$table->timestamps();\n";
        }

        if ($softDeletes) {
            $rows[] = "\$table->softDeletes();\n";
        }

        $this->bluePrint = trim(implode(str_repeat(' ', 12), $rows), "\n");

        return $this;
    }
}
