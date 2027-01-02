# Helpers for LaveroAdmin

Developer utilities for LaveroAdmin providing a **Scaffold** generator, interactive **Artisan command explorer & parameter builder**, **Database terminal**, and **Route list** inspector.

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

- **Interactive Artisan Terminal:** Searchable, grouped command explorer with live command count, hidden command toggle, catalog refresh, favorites, and execution history (with builder state restore and one-click re-run)
- **Full Parameter Builder:** Visual editors for required/optional/array arguments, boolean flags, negatable options (`--flag` / `--no-flag`), required-value and optional-value options (single and repeatable), smart autocomplete presets (database connections, cache stores, disks, queue connections, publish tags/providers, environments), and global Artisan options (`--no-interaction`, `--ansi`, `-v`/`-vv`/`-vvv`, `--quiet`, `--env`)
- **Live CLI Sync & ANSI Output:** Real-time synchronized `php artisan ...` input bar with custom CLI editing mode, shell-style quote tokenization, safe ANSI color rendering, copy command/output actions, and line-wrap toggle
- **Scaffold Generator:** Generate migrations, models, controllers, and optional admin menu items with drag-and-drop field reordering
- **Database Terminal:** Run queries directly against configured SQL, MongoDB, and Redis connections
- **Route List Inspector:** Browse and filter registered application routes, methods, actions, and middleware
- **Full Localization:** English and Russian (`en` / `ru`)

## Configuration

Enable the extension only in local development environments and customize blocked Artisan commands in `config/admin.php`:

```php
'extensions' => [
    'helpers' => [
        'enable' => env('APP_ENV') === 'local',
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
- `/helpers/terminal/database` — Database terminal
- `/helpers/routes` — Application route inspector

## Documentation

See the full guide at [docs/extensions/helpers.md](https://github.com/LaveroAdmin/docs/blob/master/extensions/helpers.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE).
