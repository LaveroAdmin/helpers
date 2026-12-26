<?php

namespace LaveroAdmin\Admin\Helpers\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;
use LaveroAdmin\Admin\Auth\Database\Menu;
use LaveroAdmin\Admin\Helpers\Scaffold\MigrationCreator;
use LaveroAdmin\Admin\Helpers\Scaffold\ModelCreator;
use LaveroAdmin\Admin\Layout\Content;

class ScaffoldController extends Controller
{
    public function index(Content $content)
    {
        $content->header(trans('lavero-admin-helpers::helpers.scaffold'));

        $dbTypes = [
            'string', 'integer', 'text', 'float', 'double', 'decimal', 'boolean', 'date', 'time',
            'dateTime', 'timestamp', 'char', 'mediumText', 'longText', 'tinyInteger', 'smallInteger',
            'mediumInteger', 'bigInteger', 'unsignedTinyInteger', 'unsignedSmallInteger', 'unsignedMediumInteger',
            'unsignedInteger', 'unsignedBigInteger', 'enum', 'json', 'jsonb', 'dateTimeTz', 'timeTz',
            'timestampTz', 'nullableTimestamps', 'binary', 'ipAddress', 'macAddress',
        ];

        $action = URL::current();

        $content->row(view('lavero-admin-helpers::scaffold', compact('dbTypes', 'action')));

        return $content;
    }

    public function store(Request $request)
    {
        $paths = [];
        $message = '';

        try {
            $create = (array) $request->get('create', []);
            $tableName = (string) $request->get('table_name', '');
            $modelName = (string) $request->get('model_name', '');
            $primaryKey = (string) $request->get('primary_key', 'id');

            if ($tableName !== '' && !preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', $tableName)) {
                throw new \InvalidArgumentException('Invalid table name.');
            }
            if ($modelName !== '' && !preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*(?:\\\\[a-zA-Z_][a-zA-Z0-9_]*)*\z/', $modelName)) {
                throw new \InvalidArgumentException('Invalid model class name.');
            }
            if ($primaryKey !== '' && !preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', $primaryKey)) {
                throw new \InvalidArgumentException('Invalid primary key name.');
            }

            // 1. Create model.
            if (in_array('model', $create, true)) {
                $modelCreator = new ModelCreator($tableName, $modelName);

                $paths['model'] = $modelCreator->create(
                    $primaryKey,
                    $request->get('timestamps') == 'on',
                    $request->get('soft_deletes') == 'on'
                );
            }

            // 2. Create migration.
            if (in_array('migration', $create, true)) {
                $migrationName = 'create_'.$tableName.'_table';

                $paths['migration'] = (new MigrationCreator(app('files'), '/'))->buildBluePrint(
                    (array) $request->get('fields', []),
                    $primaryKey ?: 'id',
                    $request->get('timestamps') == 'on',
                    $request->get('soft_deletes') == 'on'
                )->create($migrationName, database_path('migrations'), $tableName);
            }

            // 3. Run migrate.
            if (in_array('migrate', $create, true)) {
                Artisan::call('migrate');
                $message .= str_replace('Migrated:', '<br>Migrated:', e(Artisan::output()));
            }

            // 4. Create menu item.
            if (in_array('menu_item', $create, true)) {
                $route = $this->createMenuItem($request);
                $message .= '<br>Menu item: created, route: '.e($route);
            }

            // 5. Create controller.
            if (in_array('controller', $create, true)) {
                $controllerName = $this->getControllerName((string) $request->get('controller_name', ''));
                if (!preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', $controllerName)) {
                    throw new \InvalidArgumentException('Invalid controller name.');
                }

                Artisan::call('admin:controller', [
                    'model'  => '\\'.$modelName,
                    '--name' => $controllerName,
                ]);
                $message .= '<br>Controller:'.nl2br(e(trim(Artisan::output())));
            }
        } catch (\Exception $exception) {

            // Delete generated files if exception thrown.
            app('files')->delete($paths);

            return $this->backWithException($exception);
        }

        return $this->backWithSuccess($paths, $message);
    }

    public function getRoute($request)
    {
        return Str::plural(Str::kebab(class_basename($request->get('model_name'))));
    }

    public function createMenuItem($request)
    {
        $route = $this->getRoute($request);
        $lastOrder = Menu::max('order');
        $root = [
            'parent_id' => 0,
            'order'     => $lastOrder++,
            'title'     => ucfirst($route),
            'icon'      => 'icon-file',
            'uri'       => $route,
        ];
        $root = Menu::create($root);

        return $route;
    }

    public function getControllerName($str)
    {
        return last(explode('\\', $str));
    }

    protected function backWithException(\Exception $exception)
    {
        $error = new MessageBag([
            'title'   => 'Error',
            'message' => $exception->getMessage(),
        ]);

        return back()->withInput()->with(compact('error'));
    }

    protected function backWithSuccess($paths, $message)
    {
        $messages = [];

        foreach ($paths as $name => $path) {
            $messages[] = ucfirst($name).": $path";
        }

        $messages[] = $message;

        $success = new MessageBag([
            'title'   => 'Success',
            'message' => implode('<br />', $messages),
        ]);

        return back()->with(compact('success'));
    }
}
