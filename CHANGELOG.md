# Changelog

All notable changes to `makers` will be documented in this file.

## 1.0.0 - 2023-05-10

- Initial Release


## 1.0.1 - 2023-05-14

- Update Readme


## 1.0.2 - 2023-05-18

- Add make macros command


## 1.0.3 - 2023-06-08

- Update Readme
- Add ability to make value objects


## 1.0.4 - 2023-06-08

- Fix value object stub


## 1.0.5 - 2023-06-27

- Update make value object command


## 2.0.0 - 2024-06-18

- Remove generic factory command
- Remove state transition command
- Update command handles
- Update tests

## 2.1.0 - 2024-11-05

- Add make:mixin command

## 2.2.0 - 2025-11-27

- Add Laravel 12 support

## 2.3.0 - 2026-09-05

- Add Laravel 13 support

## 3.0.0 - 2026-12-03

- Drop Laravel 10 and 11 support; require Laravel 12 or 13
- Custom stubs are now read from the publish path (`makers.publish.path`, default `stubs/makers`) instead of `stubs/`, so stubs published with `makers:publish-stubs` are used and Laravel's own `stubs/enum.stub` no longer overrides `make:enum`
- Remove the unused `Makers` facade alias
- Add Larastan static analysis
- Run CI against Laravel 12 and 13 on PHP 8.2 to 8.5
