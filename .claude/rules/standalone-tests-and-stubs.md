---
name: standalone-tests-and-stubs
description: How this repo's suite, stubs and static-analysis gates run without a Phlix server present
paths:
  - "tests/**"
  - "dev-stubs/**"
  - "phpstan.neon"
  - "phpcs.xml"
  - "phpunit.xml"
---

# Standalone tests and host stubs

```bash
composer install
vendor/bin/phpunit
vendor/bin/phpstan analyse -c phpstan.neon    # level 9
vendor/bin/phpcs --standard=phpcs.xml         # PSR-12
```

- `Phlix\Shared\Plugin\LifecycleInterface` ships in `detain/phlix-shared`; `Phlix\Theming\ThemeSourceInterface` ships in no Composer package at all. `dev-stubs/LifecycleInterface.php` and `dev-stubs/ThemeSourceInterface.php` stand in for them, and `tests/bootstrap.php` requires each only when `interface_exists()` is false — inside a server checkout the real contract still wins.
- Always run PHPStan as `vendor/bin/phpstan analyse -c phpstan.neon`, never `analyse src`: `scanDirectories: dev-stubs` is what *introduces* the host-only symbol (`stubFiles` would be silently useless).
- Always run PHPCS as `vendor/bin/phpcs --standard=phpcs.xml` so `tests/` and `dev-stubs/` are checked too.
- Do not re-type the host allowlist or value grammar into `tests/SampleThemePluginTest.php`. Assert properties the plugin owns: no CSS construct in any token value, the `extends` topology, the omitted aliases, and the purity of `providedThemes()`.
