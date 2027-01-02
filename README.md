# Helpers for LaveroAdmin

Developer utilities for LaveroAdmin providing a **Scaffold** generator, interactive **Artisan command explorer & parameter builder**, **Database terminal & schema explorer**, and **Route list** inspector.

## Requirements

- PHP >= 8.1
- Laravel: ^10.0 | ^11.0 | ^12.0 | ^13.0
- `laveroadmin/laveroadmin`: `^1.0`

## Installation

```bash
composer require laveroadmin/helpers
php artisan admin:import helpers
```

Publish views or translations safely for customization (optional):

```bash
php artisan admin:publish helpers
php artisan vendor:publish --tag=lavero-admin-helpers-views
php artisan vendor:publish --tag=lavero-admin-helpers-lang
```

## Features

- **Interactive Artisan Terminal:** Searchable, grouped command explorer with live command count, hidden command toggle, catalog refresh, favorites, execution history, and a viewport-locked workbench keeping the CLI bar and ANSI console output always visible
- **Full Artisan Parameter Builder:** Visual editors for required/optional/array arguments, boolean flags, negatable options (`--flag` / `--no-flag`), required-value and optional-value options (single and repeatable), smart autocomplete presets, and global Artisan options (`--no-interaction`, `--ansi`, `-v`/`-vv`/`-vvv`, `--quiet`, `--env`)
- **Database Terminal & Schema Explorer:** Viewport-locked SQL/Redis/MongoDB workbench with lazy-loaded table, column, index, and foreign-key inspection, non-blocking Redis `SCAN` key browser, multi-line editor with snippets and selection execution, `EXPLAIN`, Read-Only safety mode, destructive statement confirmation, sortable/filterable Table/JSON/Text views, Cell Inspector modal, CSV/JSON export, saved queries, and per-connection history
- **Scaffold Generator:** Generate migrations, models, controllers, and optional admin menu items with drag-and-drop field reordering
- **Route List Inspector:** Browse and filter registered application routes, methods, actions, and middleware
- **Full Localization:** English and Russian (`en` / `ru`)

## Configuration

Enable the extension only in local development environments and customize safety settings in `config/admin.php`:

```php
'extensions' => [
    'helpers' => [
        'enable' => env('APP_ENV') === 'local',
        'database_readonly' => false,
        'blocked_artisan_commands' => [
            'tinker',
            'db:wipe',
            'migrate:fresh',
            'migrate:reset',
            'down',
            'env:encrypt',
            'key:generate',
        ],
    ],
],
```

## Usage

After importing, the extension registers the following routes under your admin prefix:

- `/helpers/scaffold` — Scaffold generator
- `/helpers/terminal/artisan` — Interactive Artisan terminal and parameter builder
- `/helpers/terminal/artisan/commands` — JSON endpoint to refresh the Artisan command catalog
- `/helpers/terminal/database` — Interactive Database terminal
- `/helpers/terminal/database/schema` — JSON endpoint for SQL tables or Redis sample keys and stats
- `/helpers/terminal/database/table` — JSON endpoint for table columns, indexes, and foreign keys
- `/helpers/routes` — Application route inspector

## Documentation

See the full guide at [docs/extensions/helpers.md](https://github.com/LaveroAdmin/docs/blob/master/extensions/helpers.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE).
