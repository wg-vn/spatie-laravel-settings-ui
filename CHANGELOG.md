# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.6.0] - 2026-12-02

### Added
- `Field::keyed()`: edits an `array` property as one value per fixed key, such as a sender address for each area of an app. The keys and their labels come from `options()` (an array or an enum), and `itemType('email')` or `itemType('url')` validates each value. Each key gets its own labelled input; blank values are dropped on save, and unknown keys are rejected.

## [1.5.1] - 2026-11-20

### Fixed
- Opening a settings page through a host's Inertia login (`redirect()->intended()` after an Inertia form) showed it inside Inertia's dialog, where saving did nothing. Settings pages now answer an Inertia request with `409 X-Inertia-Location`, so Inertia loads them as a full page.

## [1.5.0] - 2026-11-09

### Added
- `Field::secretJson()`: a secret that holds JSON, such as a service account key. It shows the stored value masked on one line; the show/hide button swaps it for a box with the JSON formatted over several lines, and back. Leaving it blank clears the value, and the value must be valid JSON.

## [1.4.0] - 2026-09-25

### Added
- `Field::secret()`: shows the stored value masked, with the show/hide button. Leaving it blank clears the value.
- `sensitive_field` config option: set it to `'secret'` so generated pages use secret fields for encrypted and password-named properties. The default stays `'password'`.

### Changed
- Settings pages are sent with `Cache-Control: no-store, private`.

## [1.3.0] - 2026-09-24

### Added
- Password fields have a button to show or hide what was typed. They are masked again on save.

## [1.1.0] - 2026-09-23

### Added
- `Field::tags()`: edits an array property as removable chips, with `itemType('email')` / `itemType('url')` to validate each item.

### Changed
- Email fields reject addresses without a dotted domain, such as `user@localhost` (`email:rfc,filter` instead of `email`).

## [1.0.0] - 2026-09-23

### Added
- Initial release: a port of `filament/spatie-laravel-settings-plugin` to plain Blade views, with no Filament or Livewire dependency.
- A page at `/settings-ui` for every settings class registered with or discovered by `spatie/laravel-settings`, with fields guessed from its property types.
- `SettingsPage` base class for custom pages: `fields()`, `canAccess()`, `canEdit()`, `mutateFormDataBeforeFill()`, `mutateFormDataBeforeSave()`, before/after fill, validate and save hooks, `getSavedNotificationTitle()` and `getRedirectUrl()`.
- `Field` definitions: text, email, password, url, tel, number, textarea, toggle, select (arrays or enums), date, datetime, color and JSON.
- `make:settings-ui-page` command, with `--generate` to write the fields from the settings class.
- Authentication, a `viewSettingsUi` gate and user/role allow-lists, on by default. Outside the `local` environment the default gate denies everyone until an allow-list is set or the application defines its own gate.
- Translations for the save button and saved message in every locale the Filament plugin shipped.

[1.3.0]: https://github.com/wg-vn/spatie-laravel-settings-ui/releases/tag/v1.3.0
[1.1.0]: https://github.com/wg-vn/spatie-laravel-settings-ui/releases/tag/v1.1.0
[1.0.0]: https://github.com/wg-vn/spatie-laravel-settings-ui/releases/tag/v1.0.0
