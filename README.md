# Helpers for LaveroAdmin

Development and scaffolding helpers for LaveroAdmin.

Repository: [https://github.com/LaveroAdmin/helpers](https://github.com/LaveroAdmin/helpers)

## Installation

```bash
composer require laveroadmin/helpers
```

Import menu items:
```bash
php artisan admin:import helpers
```

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish helpers
php artisan vendor:publish --tag=lavero-admin-helpers-views
php artisan vendor:publish --tag=lavero-admin-helpers-lang
```

## License

Licensed under [The MIT License (MIT)](LICENSE).

## Thanks

- Ported from [laravel-admin-ext/helpers](https://github.com/laravel-admin-extensions/helpers)
- Special thanks to [open-admin](https://github.com/open-admin-org/open-admin) for open-admin development.
- Special thanks to [z-song](https://github.com/z-song) for original development.
