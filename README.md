# Custom Laravel Make Commands

[![Latest Version on Packagist](https://img.shields.io/packagist/v/erenav/makers.svg?style=flat-square)](https://packagist.org/packages/erenav/makers)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/erenav/makers/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/erenav/makers/actions?query=workflow%3Arun-tests+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/erenav/makers.svg?style=flat-square)](https://packagist.org/packages/erenav/makers)

Opinionated custom `artisan make` commands for Laravel applications.

## Requirements

| Makers    | Laravel      | PHP        |
|-----------|--------------|------------|
| 3.x       | 12.x         | 8.2 – 8.5  |
| 3.x       | 13.x         | 8.3 – 8.5  |
| 2.3       | 10.x – 13.x  | 8.2+       |
| 2.2       | 10.x – 12.x  | 8.2+       |
| 2.0 – 2.1 | 10.x – 11.x  | 8.2+       |

## Installation

Install this package via composer using the following command:

```bash
composer require erenav/makers --dev
```

## Commands

### Actions

Action classes simplify application logic by consolidating specific tasks into single classes that can be executed from
controllers, jobs, listeners etc. This approach improves code reuse and simplifies maintenance.

```bash
php artisan make:action {name}
```

### Data Transfer Objects (DTOs)

DTOs are used to contain data in a structured way, facilitating data transfer across different layers of an application
while keeping the data encapsulated and organized.

```bash
php artisan make:dto {name}
```

```bash
php artisan make:dto {name} {--readonly}
```

### Enum

Enums are useful when representing a fixed set of possible values for a variable. They also improve type safety and
readability.

```bash
php artisan make:enum {name}
```

```bash
php artisan make:enum {name} {--type=int|string}
```

### Mixin

Mixins provide a way to add custom methods to existing classes provided by the framework without modifying the
framework's source code.

```bash
php artisan make:mixin {name}
```

### Pipe

Pipes are commonly used for data transformation, validation, or any series of operations that need to be performed in
sequence on an object or value.

```bash
php artisan make:pipe {name}
```

### States

States can represent different statuses or stages of a model, making it easier to handle state transitions and enforce
business rules associated with those states.

```bash
php artisan make:states {base} {states*}
```

```bash
php artisan make:state {state} {base}
```

### Value Object

Value objects encapsulate related properties and behavior for a value into a single, immutable object. This pattern
enhances code clarity, enforce validation, and promote a more object-oriented approach to managing complex data types.

```bash
php artisan make:value {name}
```

```bash
php artisan make:value {name} {--cast}
```

The `--cast` option also creates a matching cast class.

## Note

All commands have access to the `--force` option. Including this option allows for the override of existing files.

## Customize

You can publish the stubs with:

```bash
php artisan makers:publish-stubs
```

Use the `--force` option to override previously published stubs.

Stubs are published to `stubs/makers` by default. The commands read customised stubs from the same path, which you
can change with the `publish.path` value in the config file.

You can publish the config file with:

```bash
php artisan vendor:publish --tag="makers-config"
```

## Upgrading from 2.x to 3.0

- Laravel 12 or 13 is now required.
- Customised stubs are now read from the publish path (`stubs/makers` by default), not the root `stubs/` directory.
  If you placed makers stubs directly in `stubs/`, move them to `stubs/makers` (or re-run
  `php artisan makers:publish-stubs` and re-apply your changes).

## Testing

```bash
composer test
```

```bash
composer analyse
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Credits

- [Vanere Maynard](https://github.com/vanere)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
