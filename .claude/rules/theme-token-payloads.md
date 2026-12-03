---
name: theme-token-payloads
description: Conventions for the theme payloads returned by `providedThemes()` in the plugin entry class
paths:
  - "src/**/*.php"
---

# Theme token payloads

Applies to the entry class `src/SampleThemePlugin.php`.

- Registration is by `instanceof`: implement both `Phlix\Shared\Plugin\LifecycleInterface` and `Phlix\Theming\ThemeSourceInterface`. The `"type": "ui-theme"` key in `plugin.json` is a human/admin-UI label — the loader never reads it.
- Token **keys** must be on `Phlix\Theming\ThemeTokenAllowlist` (the 53 semantic colour tokens). Layout tokens (density, spacing, radius, shadow, motion) are not settable.
- Token **values** must be literals: a hex colour, `rgb()/rgba()/hsl()/hsla()` over numeric arguments, a bare number, `transparent`, or `currentColor`. Never `var(--x)`, `url(…)`, `;` or `}` — copying a value out of `colors.css` yields a `var()` chain the host validator rejects.
- Omit the 13 `--color-*` aliases with zero `var()` consumers in the SPA (`--color-primary`, `--color-primary-hover`, `--color-primary-active`, `--color-surface-hover`, `--color-surface-elevated`, `--color-surface-active`, `--color-text-secondary`, `--color-text-subtle`, `--color-border-subtle`, `--color-error-bg`, `--color-success-bg`, `--color-warning-bg`, `--color-info-bg`).
- Keep the nine live aliases (`--color-bg`, `--color-surface`, `--color-text`, `--color-text-muted`, `--color-border` and the four status aliases) in step with the modern token they mirror.
- Never claim a reserved built-in id: `nocturne`, `daylight`, `midnight`.
- `providedThemes()` is called synchronously on a resident worker during enable: return a literal array, do no I/O, do not sleep, do not memoise into anything that grows.
- Keep `SampleThemePlugin::SOURCE_NAME` constant across versions — the host keys its provenance map on it.
