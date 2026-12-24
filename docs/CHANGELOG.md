# Changelog

All notable changes to the `xophz-hall-of-the-gods` child theme are documented here.

## [2026-12-23]

### Added
- Activating this theme over Magic Hat copies the site's Customizer settings and custom CSS (`xophz_hog_carry_settings`), without replacing any this theme already has. Test: `tests/carry-settings.test.mjs`. (#8117)
- Animated login panel in the app bundle: motion at rest, on opening, while signing in, on success and on failure. (#8115)

## [2026-12-22]

### Added
- Initialized `xophz-hall-of-the-gods` WordPress child theme extending `xophz-magic-hat`.
- Wired `magic_hat_app_bundle`, `magic_hat_app_icons`, `magic_hat_app_webmanifest`, and `magic_hat_app_boot_data` filter hooks in `functions.php`.
- Migrated Hall of the Gods PWA icons (`assets/icons/hall-*.png`) into the child theme.
- Configured build output target for `apps/hall-of-the-gods` at `assets/app/`.
