# Upgrading

Because there are sometimes breaking changes, an upgrade may not always be easy. There might be edge cases that this guide does not cover. Feel free to help improve this guide.

## From 4.6 to 4.7

- The package now requires `statikbe/laravel-chained-translator` `^3.1`, which sanitizes the HTML. Nothing changes in
  what is removed or kept.
- The allowed elements, attributes and links are now set in `sanitize_html` of the Laravel Chained Translator config
  (`config/laravel-chained-translator.php`). If you published this package's config and changed `allowed_elements`,
  `allowed_link_schemes` or `allow_relative_links`, those settings are still used, but they are deprecated: move them
  to the Laravel Chained Translator config. `sanitize_html.enabled` stays in this package's config.
- `php artisan filament-translation-manager:sanitize` is deprecated. Use `php artisan chainedtranslator:sanitize`.
  It now checks every locale in the custom lang directory, also the ones that are not configured in this package, and
  translations nested in arrays.

## From 4.5 to 4.6

- Unsafe HTML is now removed from translations when they are saved (see "Sanitizing HTML" in the README). Formatting
  and links are kept, and translations without HTML tags are saved unchanged. If your translations need other
  elements or attributes, add them to `sanitize_html.allowed_elements` in the config. If you published the config,
  you can copy the `sanitize_html` block from the package config; without it, the defaults are used.
- Translations that were saved before are not changed automatically. Run this once after upgrading:

  ```bash
  php artisan filament-translation-manager:sanitize --dry-run
  php artisan filament-translation-manager:sanitize
  ```

## From 4.4 to 4.5

- The package now requires `statikbe/laravel-chained-translator` `^3.0` and PHP 8.2 or higher. Check the
  [upgrade notes of the Laravel Chained Translator](https://github.com/statikbe/laravel-chained-translator/blob/3.0.0/CHANGELOG.md).
- Laravel's own translation groups (`auth`, `pagination`, `passwords` and `validation`) are now listed in the
  translation manager, even when your `lang` directory has no files for them. Add them to `ignore_groups` if you
  don't want them to be edited.

## From 4.3 to 4.4

- The package now requires `statikbe/laravel-chained-translator` `^2.7`.
- The configured `gate` is now also checked when a translation is saved, not only when the page is opened. Make sure
  that every user who should be able to edit translations passes the gate.
- We strongly recommend configuring a `gate` (see the README). Without one, every user of the panel can edit the
  translations.
- Only the configured locales and the translation groups that are not listed in `ignore_groups` can be shown or saved.

## From 3.0 to 3.1

You can perform the upgrade by renaming the configuration variables (located in config/filament-translation-manager.php):

- Change `supported_locales` to `locales`.
- Move `access.gate` to `gate`.

There have also been some translations that have been renamed:

- Change `navigation-group` to `navigation_group`.
