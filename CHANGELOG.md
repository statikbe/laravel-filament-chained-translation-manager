# Changelog

All notable changes to `laravel-filament-chained-translation-manager` will be documented in this file.

## v4.7.0 - 2026-12-02

### What's Changed

* Use the HTML sanitizer of the Laravel Chained Translator by @sten in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/74

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.6.1...v4.7.0

## v4.6.1 - 2026-11-25

### What's Changed

* Allow more formatting tags in sanitized translations by @sten in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/73

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.6.0...v4.6.1

## v4.6.0 - 2026-11-17

### Security

* Remove unsafe HTML (scripts, event handlers, `style` attributes, `javascript:` and `data:` links, ...) from translations when they are saved. Formatting and links are kept and can be configured in `sanitize_html`. Set `sanitize_html.enabled` to `false` to opt out.

### What's Changed

* Add the `filament-translation-manager:sanitize` command to sanitize the translations that were saved before. Run it once after upgrading.
* Show a warning notification when HTML was removed from a saved translation.
* Require `symfony/html-sanitizer`.

## v4.5.0 - 2026-11-16

### What's Changed

* Upgrade to statikbe/laravel-chained-translator v3.0.0 by @sten in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/72

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.4.0...v4.5.0

## v3.5.0 - 2026-11-16

### What's Changed

* Require `statikbe/laravel-chained-translator` `^3.0` and PHP 8.2. See the [changelog of the Laravel Chained Translator 3.0](https://github.com/statikbe/laravel-chained-translator/blob/3.0.0/CHANGELOG.md) for the changes to loading, saving and merging translations.
* Show a notification instead of an error page when a translation can't be saved, e.g. because the custom translation file is invalid.
* List Laravel's own translation groups (`auth`, `pagination`, `passwords` and `validation`). Add them to `ignore_groups` to hide them.

## v3.4.1 - 2026-11-13

### What's Changed

* Security fix: validate translation input and enforce the gate when saving ([GHSA-jhxc-c3mg-3v6p](https://github.com/statikbe/laravel-filament-chained-translation-manager/security/advisories/GHSA-jhxc-c3mg-3v6p)).
* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/48
* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/50
* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/49
* Bump actions/checkout from 4 to 5 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/51
* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/52

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v3.3.0...v3.4.1

## v4.4.0 - 2026-11-12

### Security

* Validate locales and translation groups received from the browser and enforce the gate when saving translations ([GHSA-jhxc-c3mg-3v6p](https://github.com/statikbe/laravel-filament-chained-translation-manager/security/advisories/GHSA-jhxc-c3mg-3v6p)).

### What's Changed

* Require `statikbe/laravel-chained-translator` `^2.7`.
* Add a test suite.

## v4.3.1 - 2026-07-03

### What's Changed

* Add Russian, Tajik and Uzbek translations by @komyor09 in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/70
* Bump dependabot/fetch-metadata from 2.5.0 to 3.1.0 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/68
* Bump actions/checkout from 6 to 7 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/69

### New Contributors

* @komyor09 made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/70

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.3.0...v4.3.1

## v4.3.0 - 2026-03-23

### What's Changed

* Laravel 13.x Compatibility by @laravel-shift in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/61

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.2.2...v4.3.0

## v4.2.2 - 2026-03-19

### What's Changed

* Bump actions/checkout from 5 to 6 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/57
* Bump ramsey/composer-install from 3 to 4 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/62
* Fixing translationKey name mismatch by @lexplatt in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/63
* fix(TranslationEditForm): add default values to typed properties by @vanneszias in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/64

### New Contributors

* @lexplatt made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/63
* @vanneszias made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/64

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.2.1...v4.2.2

## v4.2.1 - 2026-02-15

### What's Changed

* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot[bot] in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/59
* Support Filament v5 by @canyoningdb in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/60

### New Contributors

* @canyoningdb made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/60

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/4.2.1...v4.2.1

## Updated widget view - 2026-01-05

### What's Changed

* Remove static from $view in the widget by @drifteaur in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/58

### New Contributors

* @drifteaur made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/58

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.2.0...4.2.1

## v4.2.0 - 2025-11-19

### What's Changed

* Support for navigation group, sort and icon in the configuration.

If you are upgrading, you have to update some new fields in your previously published config file.

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v4.1.0...v4.2.0

## v4.1.0 - 2025-11-13

- support multi-line translations with toggle between text input and textarea.

## v4.0.0 - 2025-11-07

- Support for Filament v4
- UI clean up: clearer filter button + pagination buttons

## v3.3.0 - 2025-03-04

Laravel 12 support

## 3.2.6 - 2024-08-20

### What's Changed

* Bump dependabot/fetch-metadata from 2.1.0 to 2.2.0 by @dependabot in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/42
* add czech translations by @JarkaP in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/43

### New Contributors

* @JarkaP made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/43

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v3.2.5...v3.2.6

## v3.2.5 - 2024-06-21

- disable test widget by default.

## v3.2.4 - 2024-05-13

Fix Laravel 11 upgrade: increase brick/varexporter version to fix php-parser dependency incompatibility with phpunit/phpstan in laravel 11

## v3.2.3 - 2024-03-21

Fix Laravel 11 support

## v3.2.2 - 2024-03-14

- Laravel 11 support

## v3.2.1 - 2024-03-14

- Laravel 11 support

## v3.2.0 - 2024-02-06

- Upgrade chained translator lib

## V3.1.3 - 2023-12-17

### What's Changed

* Customizable icon by @ReubenSiama in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/31

### New Contributors

* @ReubenSiama made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/31

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v3.1.2...V3.1.3

## v3.1.2 - 2023-11-21

### What's Changed

- use , instead of ; in README.md by @majdghithan in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/28
- add French translations by @franz825 in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/30

### New Contributors

- @majdghithan made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/28
- @franz825 made their first contribution in https://github.com/statikbe/laravel-filament-chained-translation-manager/pull/30

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/v3.1.1...v3.1.2

## v3.1.1 - 2023-10-18

- fix gate widget config
- fix documentation filament v2 installation

Thanks to @jordinbrouwer!

## v3.1.0 - 2023-10-17

- Improve package structure for Filament v3
- Cleanup configuration, note that you best upgrade the configuration file, see UPGRADING.md

Thanks @jordinbrouwer!

## v3.0.4 - 2023-10-03

Spanish translations, thanks to @buzkall

## v3.0.3 - 2023-10-03

Fix widget removal setting.

Thanks, @buzkall!

## v3.0.2 - 2023-09-18

Fixes a bug with the opening and collapsing of the form to edit a translation

Thanks @almontasser for the fix!

## v3.0.1 - 2023-09-14

Renamed the plugin name the reflect it is the chained translation manager.
Please, update your panel providers.

Updated documentation for filament v3 installation in a panel provider.

## 3.0.0 - 2023-08-25

Support for Filament v3.

Please, use v1 for Filament 2 support.

## 1.1.0 - 2023-02-20

Updated to Laravel 10

## v1.1.0 - 2023-02-20

- Added support for Laravel 10
- Added return types

## v1.0.1 - 2022-11-27

- Arabic translations
- Filament menu ordering support

## v1.0.0 - 2022-11-14

First release on the Filament Plugins store.

## v0.0.5 - 2022-11-13

Fix dark mode bug, thanks @yob-yob!

## v0.0.4 - 2022-10-27

- Added an example image
- Search on group and translation keys
- Search filter now looks at translation key and group

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/0.0.3...0.0.4

## v0.0.3 - 2022-10-27

- Update to newest chained-translation-manager

**Full Changelog**: https://github.com/statikbe/laravel-filament-chained-translation-manager/compare/0.0.2...0.0.3

### v0.0.2 - 2022-10-24

- Bugfixes before release

### v0.0.1 - 2022-10-24

- Initial version.
