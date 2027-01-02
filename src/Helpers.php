<?php

namespace LaveroAdmin\Admin\Helpers;

use LaveroAdmin\Admin\Admin;
use LaveroAdmin\Admin\Auth\Database\Menu;
use LaveroAdmin\Admin\Extension;

class Helpers extends Extension
{
    /**
     * Bootstrap this package.
     *
     * @return void
     */
    public static function boot()
    {
        Admin::extend('helpers', __CLASS__);

        if (static::disabled()) {
            return;
        }

        static::registerRoutes();
    }

    /**
     * Register routes for LaveroAdmin.
     *
     * @return void
     */
    public static function registerRoutes()
    {
        parent::routes(function ($router) {
            /* @var \Illuminate\Routing\Router $router */
            $router->get('helpers/terminal/database', 'LaveroAdmin\Admin\Helpers\Controllers\TerminalController@database');
            $router->get('helpers/terminal/database/schema', 'LaveroAdmin\Admin\Helpers\Controllers\TerminalController@databaseSchema')->name('helpers.database.schema');
            $router->get('helpers/terminal/database/table', 'LaveroAdmin\Admin\Helpers\Controllers\TerminalController@databaseTable')->name('helpers.database.table');
            $router->post('helpers/terminal/database', 'LaveroAdmin\Admin\Helpers\Controllers\TerminalController@runDatabase');
            $router->get('helpers/terminal/artisan', 'LaveroAdmin\Admin\Helpers\Controllers\TerminalController@artisan');
            $router->get('helpers/terminal/artisan/commands', 'LaveroAdmin\Admin\Helpers\Controllers\TerminalController@artisanCommands')->name('helpers.artisan.commands');
            $router->post('helpers/terminal/artisan', 'LaveroAdmin\Admin\Helpers\Controllers\TerminalController@runArtisan');
            $router->get('helpers/scaffold', 'LaveroAdmin\Admin\Helpers\Controllers\ScaffoldController@index');
            $router->post('helpers/scaffold', 'LaveroAdmin\Admin\Helpers\Controllers\ScaffoldController@store');
            $router->get('helpers/routes', 'LaveroAdmin\Admin\Helpers\Controllers\RouteController@index');
        });
    }

    public static function import()
    {
        $root = parent::createMenu('Helpers', '', 'icon-cogs', 0, [
            [
                'title' => 'Scaffold',
                'icon'  => 'icon-keyboard',
                'path'  => 'helpers/scaffold',
            ],
            [
                'title' => 'Database terminal',
                'icon'  => 'icon-database',
                'path'  => 'helpers/terminal/database',
            ],
            [
                'title' => 'Laravel artisan',
                'icon'  => 'icon-terminal',
                'path'  => 'helpers/terminal/artisan',
            ],
            [
                'title' => 'Routes',
                'icon'  => 'icon-list-alt',
                'path'  => 'helpers/routes',
            ],
        ]);

        unset($root);

        parent::createPermission('Admin helpers', 'ext.helpers', 'helpers/*');
    }
}
