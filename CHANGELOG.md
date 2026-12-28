# Changelog

All notable changes to `wind` will be documented in this file

## 5.2.3 - 2026-12-28

### What's Changed

* Bump shivammathur/setup-php from 2.40.0 to 2.41.0 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/140
* feat: add HasNavigationSort support by @atmonshi in https://github.com/lara-zeus/wind/pull/141

**Full Changelog**: https://github.com/lara-zeus/wind/compare/5.2.2...5.2.3

## 5.2.2 - 2026-12-26

### What's Changed

* chore: switch dependabot-auto-merge to pull_request trigger by @atmonshi in https://github.com/lara-zeus/wind/pull/138
* Bump stefanzweifel/git-auto-commit-action from 7.2.1 to 7.3.1 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/137
* Bump stefanzweifel/changelog-updater-action from 1.13.3 to 1.13.4 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/136
* feat: add Indonesian (id) locale by @atmonshi in https://github.com/lara-zeus/wind/pull/139

**Full Changelog**: https://github.com/lara-zeus/wind/compare/5.2.1...5.2.2

## 5.2.1 - 2026-12-19

Remove **PHPSTAN_RUNNING** check from web routes and read route config directly.

## 5.2.0 - 2026-12-19

### What's Changed

#### Features

- **Configuration file (`config/zeus-wind.php`)**: Added standard config support (`domain`, `headless`, `prefix`, `middleware`, `models`, `defaultDepartmentId`, `defaultStatus`) so routes can be cached and configured outside the Filament panel.
- **Filament Plugin Tools alignment**: `WindPlugin` now supports `HasModels` (`->models([...])`), `HasUploads`, `HasNavigationGroupLabel`, `HasRouteNamePrefix`, `CanHideResources` (`->hideResources([...])`), `CanDisableBadges` (`->disableBadges()`), `CanGloballySearch`, and `CanStickyActions`.
- **Install command**: Added `php artisan wind:install` to publish config, migrations, and Zeus assets.

#### Bug Fixes

- Fixed `Department::letters()` relationship pointing to the `Department` model instead of the `Letter` model.
- Fixed PHPStan type issues across models and resource pages.

#### Breaking Changes

**None.** All existing `WindPlugin` fluent methods (`->windPrefix()`, `->windMiddleware()`, `->windModels()`, `->defaultDepartmentId()`, `->defaultStatus()`, `->departmentResource()`, `->uploadDisk()`, `->uploadDirectory()`) continue to work as before and override `config/zeus-wind.php` when set on the panel.

#### Upgrade Guide (Optional)

No changes are required for existing installations.

If you want to customize Wind via the config file:

```bash
php artisan vendor:publish --tag=zeus-wind-config


```
- `->windModels([...])` is now deprecated in favor of `->models([...])` (still supported).
- `uploadDisk` and `uploadDirectory` remain configured on `WindPlugin` (`->uploadDisk()`, `->uploadDirectory()`).

## 5.1.1 - 2026-12-09

### What's Changed

* Bump stefanzweifel/changelog-updater-action from 1.12.0 to 1.13.3 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/132
* chore: remove artemis mentions and update dependencies by @atmonshi in https://github.com/lara-zeus/wind/pull/133

**Full Changelog**: https://github.com/lara-zeus/wind/compare/5.1.0...5.1.1

## 5.0.1 - 2026-05-08

### What's Changed

* chore: align docs structure and cleanup by @atmonshi in https://github.com/lara-zeus/wind/pull/119
* Translations by @atmonshi in https://github.com/lara-zeus/wind/pull/121
* Bump dependabot/fetch-metadata from 2.5.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/120
* Bump actions/checkout from 5 to 6 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/118
* Bump ramsey/composer-install from 3 to 4 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/117
* Bump stefanzweifel/git-auto-commit-action from 5 to 7 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/115

**Full Changelog**: https://github.com/lara-zeus/wind/compare/5.0.0...5.0.1

## 5.0.0 - 2026-04-16

### What's Changed

Add support for filament 5

* Bump actions/checkout from 4 to 5 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/101
* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/102
* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/104
* Bump filament/filament from 4.1.10 to 4.3.1 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/106
* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/107
* Bump symfony/process from 7.4.0 to 7.4.5 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/108
* Bump psy/psysh from 0.12.13 to 0.12.19 by @dependabot\[bot\] in https://github.com/lara-zeus/wind/pull/109

**Full Changelog**: https://github.com/lara-zeus/wind/compare/4.0.2...5.0.0

## 4.0.2 - 2025-10-21

### What's Changed

* update for filament 4 by @atmonshi in https://github.com/lara-zeus/wind/pull/100

**Full Changelog**: https://github.com/lara-zeus/wind/compare/4.0.1...4.0.2

## v3.2.4 - 2025-03-07

### What's Changed

* fix test by @atmonshi in https://github.com/lara-zeus/wind/pull/91

**Full Changelog**: https://github.com/lara-zeus/wind/compare/v3.2.3...v3.2.4

## v3.2.3 - 2025-03-03

### What's Changed

* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/lara-zeus/wind/pull/88
* Bump aglipanci/laravel-pint-action from 2.4 to 2.5 by @dependabot in https://github.com/lara-zeus/wind/pull/89
* support laravel 12 by @atmonshi in https://github.com/lara-zeus/wind/pull/90

**Full Changelog**: https://github.com/lara-zeus/wind/compare/v3.2.2...v3.2.3

## v3.2.2 - 2024-09-25

### What's Changed

* improve contact us ui by @atmonshi in https://github.com/lara-zeus/wind/pull/87

**Full Changelog**: https://github.com/lara-zeus/wind/compare/v3.2.1...v3.2.2

## v3.2.1 - 2024-08-23

### What's Changed

* Bump ramsey/composer-install from 2 to 3 by @dependabot in https://github.com/lara-zeus/wind/pull/80
* Bump dependabot/fetch-metadata from 1.6.0 to 2.0.0 by @dependabot in https://github.com/lara-zeus/wind/pull/81
* Bump aglipanci/laravel-pint-action from 2.3.1 to 2.4 by @dependabot in https://github.com/lara-zeus/wind/pull/82
* Bump dependabot/fetch-metadata from 2.0.0 to 2.1.0 by @dependabot in https://github.com/lara-zeus/wind/pull/83
* Bump dependabot/fetch-metadata from 2.1.0 to 2.2.0 by @dependabot in https://github.com/lara-zeus/wind/pull/84
* New letter by @atmonshi in https://github.com/lara-zeus/wind/pull/86

**Full Changelog**: https://github.com/lara-zeus/wind/compare/v3.2.0...v3.2.1

## v3.2.0 - 2024-01-08

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.3.0 to 2.3.1 by @dependabot in https://github.com/lara-zeus/wind/pull/77
* fix style and use filament v3.1 by @atmonshi in https://github.com/lara-zeus/wind/pull/78

**Full Changelog**: https://github.com/lara-zeus/wind/compare/v3.1.4...v3.2.0

## v3.1.4 - 2023-12-18

### What's Changed

* update textarea rows by @atmonshi in https://github.com/lara-zeus/wind/pull/76

**Full Changelog**: https://github.com/lara-zeus/wind/compare/v3.1.3...v3.1.4

## v3.1.3 - 2023-12-15

### What's Changed

* update claess by @atmonshi in https://github.com/lara-zeus/wind/pull/75

**Full Changelog**: https://github.com/lara-zeus/wind/compare/v3.1.2...v3.1.3

## 2.4.24 - 2023-07-12

### What's Changed

- update core by @atmonshi in https://github.com/lara-zeus/wind/pull/61

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.23...2.4.24

## 2.4.23 - 2023-07-04

### What's Changed

- Bump dependabot/fetch-metadata from 1.5.1 to 1.6.0 by @dependabot in https://github.com/lara-zeus/wind/pull/59
- update all dependecies by @atmonshi in https://github.com/lara-zeus/wind/pull/60

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.22...2.4.23

## 2.4.22 - 2023-07-02

### What's Changed

- fix migration by @atmonshi in https://github.com/lara-zeus/wind/pull/58

### publish the migration:

`php artisan vendor:publish --tag=zeus-wind-migrations`

and run:
`php artisan migrate`

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.21...2.4.22

## 2.4.21 - 2023-07-02

### What's Changed

- improve delete department by @atmonshi in https://github.com/lara-zeus/wind/pull/57

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.20...2.4.21

## 2.4.20 - 2023-06-30

### What's Changed

- update core by @atmonshi in https://github.com/lara-zeus/wind/pull/56

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.19...2.4.20

## 2.4.19 - 2023-06-29

### What's Changed

- change department id to accept null by @atmonshi in https://github.com/lara-zeus/wind/pull/55

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.18...2.4.19

## 2.4.18 - 2023-06-28

### What's Changed

- clean up some code and phpstan level: 6 by @atmonshi in https://github.com/lara-zeus/wind/pull/54

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.17...2.4.18

## 2.4.17 - 2023-06-24

### What's Changed

- update zeus core by @atmonshi in https://github.com/lara-zeus/wind/pull/53

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.16...2.4.17

## 2.4.16 - 2023-06-19

### What's Changed

- fix primary color 🦩 by @atmonshi in https://github.com/lara-zeus/wind/pull/52

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.15...2.4.16

## 2.4.15 - 2023-06-17

### What's Changed

- update zeus core by @atmonshi in https://github.com/lara-zeus/wind/pull/51

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.14...2.4.15

## 2.4.14 - 2023-06-16

### What's Changed

- fix in zeus core by @atmonshi in https://github.com/lara-zeus/wind/pull/50

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.13...2.4.14

## 2.4.13 - 2023-06-16

### What's Changed

- update readme and docs and composer and refactor config and route by @atmonshi in https://github.com/lara-zeus/wind/pull/49

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.12...2.4.13

## 2.4.12 - 2023-06-16

### What's Changed

- update to rain by @atmonshi in https://github.com/lara-zeus/wind/pull/48
- small update the the core CSS to include some classes for our newest package Zeus Rain

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.11...2.4.12

## 2.4.11 - 2023-06-14

### What's Changed

- fix department when its not found by @atmonshi in https://github.com/lara-zeus/wind/pull/47

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.10...2.4.11

## 2.4.10 - 2023-06-13

### What's Changed

- enable searches and filters in all resources by @atmonshi in https://github.com/lara-zeus/wind/pull/46

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.9...2.4.10

## 2.4.9 - 2023-06-12

### What's Changed

- update zeus core by @atmonshi in https://github.com/lara-zeus/wind/pull/45

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.8...2.4.9

## 2.4.8 - 2023-06-06

### What's Changed

- better actions by @atmonshi in https://github.com/lara-zeus/wind/pull/44
- update zeus core

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.7...2.4.8

## 2.4.7 - 2023-06-04

### What's Changed

- Bump dependabot/fetch-metadata from 1.5.0 to 1.5.1 by @dependabot in https://github.com/lara-zeus/wind/pull/41
- Bump aglipanci/laravel-pint-action from 2.2.0 to 2.3.0 by @dependabot in https://github.com/lara-zeus/wind/pull/42
- update core by @atmonshi in https://github.com/lara-zeus/wind/pull/43

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.6...2.4.7

## 2.4.6 - 2023-05-28

### What's Changed

- Bump dependabot/fetch-metadata from 1.4.0 to 1.5.0 by @dependabot in https://github.com/lara-zeus/wind/pull/39
- improvements and core update by @atmonshi in https://github.com/lara-zeus/wind/pull/40

🔥 Adding `Filament Plugin Purge` for better and thinner CSS file.

🚩 The component `<x-zeus::box>` is retired, and now we using `<x-filament::card>` instead.

🟢 Always add `@php artisan vendor:publish --tag=zeus-assets --ansi --force` to `post-update-cmd` in your composer file.

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.5...2.4.6

## 2.4.5 - 2023-05-13

### What's Changed

- improve the queries by @atmonshi in https://github.com/lara-zeus/wind/pull/38

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.4...2.4.5

## 2.4.4 - 2023-05-13

### What's Changed

- remove unused query by @atmonshi in https://github.com/lara-zeus/wind/pull/37

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.3...2.4.4

## 2.4.3 - 2023-05-13

### What's Changed

- allow to configure navigation group by @atmonshi in https://github.com/lara-zeus/wind/pull/36

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.2...2.4.3

## 2.4.2 - 2023-04-29

### What's Changed

- allow to config the models by @atmonshi in https://github.com/lara-zeus/wind/pull/35

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.1...2.4.2

## 2.4.1 - 2023-04-27

### What's Changed

- Bump guzzlehttp/psr7 from 2.4.4 to 2.5.0 by @dependabot in https://github.com/lara-zeus/wind/pull/32
- Bump dependabot/fetch-metadata from 1.3.6 to 1.4.0 by @dependabot in https://github.com/lara-zeus/wind/pull/33
- Fix boot by @atmonshi in https://github.com/lara-zeus/wind/pull/34

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.4.0...2.4.1

## 2.4.0 - 2023-04-10

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.5 to 1.3.6 by @dependabot in https://github.com/lara-zeus/wind/pull/29
- Bump aglipanci/laravel-pint-action from 1.0.0 to 2.2.0 by @dependabot in https://github.com/lara-zeus/wind/pull/30
- Bump ramsey/composer-install from 1 to 2 by @dependabot in https://github.com/lara-zeus/wind/pull/27
- support laravel 10 by @atmonshi in https://github.com/lara-zeus/wind/pull/31

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.3.2...2.4.0

## 2.3.2 - 2022-11-07

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.3 to 1.3.4 by @dependabot in https://github.com/lara-zeus/wind/pull/24
- Bump dependabot/fetch-metadata from 1.3.4 to 1.3.5 by @dependabot in https://github.com/lara-zeus/wind/pull/26
- Fixed "Undefined property: Closure::$name" error by @leekaimun in https://github.com/lara-zeus/wind/pull/25

### New Contributors

- @dependabot made their first contribution in https://github.com/lara-zeus/wind/pull/24
- @leekaimun made their first contribution in https://github.com/lara-zeus/wind/pull/25

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.3.1...2.3.2

## 2.3.1 - 2022-09-18

### What's Changed

- improve responsive layout by @atmonshi in https://github.com/lara-zeus/wind/pull/23

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.3.0...2.3.1

## 2.3.0 - 2022-09-17

### What's Changed

improve skeleton and add tests and dark mode
separate the CSS for frontend and filament
update .github workflows

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.2.5...2.3.0

## 2.2.5 - 2022-09-14

### What's Changed

- Apply fixes from StyleCI by @atmonshi in https://github.com/lara-zeus/wind/pull/21
- Fix new status by @atmonshi in https://github.com/lara-zeus/wind/pull/20

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.2.4...2.2.5

## 2.2.4 - 2022-09-06

### What's Changed

- update core by @atmonshi in https://github.com/lara-zeus/wind/pull/19

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.2.3...2.2.4

## 2.2.3 - 2022-09-05

### What's Changed

- Update core by @atmonshi in https://github.com/lara-zeus/wind/pull/17
- update UI by @atmonshi in https://github.com/lara-zeus/wind/pull/18

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.2.1...2.2.3

## 2.2.1 - 2022-08-24

### What's Changed

- update composer and assets by @atmonshi in https://github.com/lara-zeus/wind/pull/16

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.2.0...2.2.1

## 2.1.1 - 2022-06-21

### What's Changed

- update core version by @atmonshi in https://github.com/lara-zeus/wind/pull/14

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.1.0...2.1.1

## 2.1.0 - 2022-06-21

### What's Changed

- allow embedding the contact form in any blade template by @atmonshi in https://github.com/lara-zeus/wind/pull/12

**Full Changelog**: https://github.com/lara-zeus/wind/compare/2.0.1...2.1.0

## 2.0.0 - 2022-04-19

- remove title slot and use laravel-seo
- fix validations on all resources
- clean up some blade files
- allow configuring the default status for new messages
- hide the Departments from the admin panel when it's disabled in the config
- update the config file
- add translations

## 1.0.4 - 2022-04-10

- fix missing `departments` from Contacts Component
- add validation for ordering in `DepartmentResource`

## 1.0.3 - 2022-03-29

- add support for laravel 9
- use filament forms as the frontend
- Improve the admin and the forms

## 1.0.2 - 2022-02-10

- update assets from zeus-core

## 1.0.1 - 2022-02-10

- fix DepartmentFactory

## 1.0.0 - 2022-02-10

- refactor Categories to Departments
- change the command 'install' to 'publish'
- update readme
- update the docs

## 0.1.3 - 2022-01-19

- fix sorting in Category and Letter Resources

## 0.1.2 - 2022-01-10

- added the package `doctrine/dbal` for modifying the database

### fixes:

- set a default value if the categories are disabled
- disable category_id validation if categories are disabled

### improvements:

#### `LetterResource`:

- disable adding new Letter
- set default replay message

## 0.1.1 - 2022-01-07

small fixes and update zeus-core package.

## 0.1.0 - 2022-01-07

using [filament](https://filamentadmin.com/) as an admin panel, which give us:

- lightweight package
- fully extendable admin panel ([docs](https://filamentadmin.com/docs/2.x/admin/installation))

## 0.0.1 - 2021-12-15

- initial release
