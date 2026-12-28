# Obsidian Flame Theme

A dark UI theme plugin for Phlix with ember orange accents against deep obsidian backgrounds.

## Overview

Obsidian Flame extends the built-in `midnight` theme, layering a rich obsidian palette over the base's semantic tokens. Of the status colors only the error ink is re-inked, because midnight's red collides with the ember accent (see Status Colors below). The theme features a deep obsidian background with warm ember orange accents that create a distinctive, atmospheric visual experience.

## Color Palette

### Accent Colors (Ember Orange)
- **Primary Accent**: `#ff6b35` — ember orange
- **Accent Hover**: `#ff8c5a`
- **Accent Active**: `#e05520` — fill-only: the shipped ui paints it nowhere
  as ink (its sole consumer is the pressed solid button's background,
  `Button.vue:147`), so the contrast twin grades it as a FILL against
  `--text-on-accent` (5.25:1) instead of carrying the old foreground
  carve-out [S-themes-008]
- **Accent Soft**: `rgba(255, 107, 53, 0.12)`
- **Accent Ring**: `rgba(255, 107, 53, 0.72)` — focus ring ≥3:1 on every ground and under every adjacency (worst 3.17:1 painted on `--bg` against adjacent `--surface-3`)
- **Accent Text**: `#ffc299` — the accent hue used *as foreground* (text and
  icons on the dark grounds; AA ≥4.5:1 there, measured 12.85:1 on `--bg`,
  tightest 10.04:1 on `--surface-3`). Not the ink on accent fills — that is
  `--text-on-accent` (the inverse roles, family-cohort confusion guard). The
  re-ink from #ffe4d6 [S-themes-008, finding themes-027]: the old tint cleared
  AA but sat 1.02:1 from `--text` with a deutan deltaE76 near 10 — one
  lightness separated only by hue, so the emphasis tier collapsed into body
  text for a deuteranopic reader. The new ember peach measures deltaE76 31.6
  raw / 24.1 under the Machado severity-1.0 deutan projection against `--text`,
  and `tests/TokenContrastTest.php` pins both numbers as law (floor 20).

### Status Colors
- **Error**: `#ef5365` — re-inked crimson: midnight's inherited red sat 13.3
  degrees from the ember accent and read as an accent chip (themes-032,
  [S-themes-23]); the pair now measures 1.215:1 at a 23.0-degree gap
- **Error Background**: `rgba(239, 83, 101, 0.16)` — chip tint, re-hued to
  follow the new ink at the base's 0.16 alpha
- **Error Alias**: `--color-error` `#ef5365` — the legacy name ships mirrored
  byte-exactly [S-themes-008, finding themes-027]: the SPA reads it
  fallback-less (ParentalControlsPage) and the host flattens payloads, so an
  omitted alias keeps midnight's #ef5e57 — the very salmon the re-ink retires
  — beside the ember accent
- The success, warning and info roles are inherited from midnight unchanged.
  All three clear the 4.5:1 AA floor on every ground and chip the ui paints
  (worst ground: success 6.95, warning 7.28, info 6.04), and `--info` sits
  174.3 degrees from the accent, so no collision is possible.
  `tests/TokenContrastTest.php` re-checks every role on every run.

### Background & Surface
- **Background**: `#08070a` — deep obsidian black
- **Surface**: `#110e12`
- **Surface 2**: `#1c171d`
- **Surface 3**: `#282127`
- **Surface Glass**: `rgba(17, 14, 18, 0.65)`
- **Surface Glass Strong**: `rgba(8, 7, 10, 0.85)`

### Text
- **Text Primary**: `#f0ebe4` — warm off-white
- **Text Muted**: `#a69e96`
- **Text Subtle**: `#978d86` — ≥4.5:1 AA on every ground
- **Text Faint**: `#8b817c` — placeholder and hint ink, ≥4.5:1 AA on every
  ground it paints (`--bg`, `--surface`, and the `--surface-2` overlay panels:
  CommandPalette, SyncPlayModal); on `--surface-3` it keeps only the ramp order
- **Text On Accent**: `#08070a`

### Borders
- **Border**: `#2a2328`
- **Border Subtle**: `#1a161a`
- **Border Strong**: `#3d353b`

### Boundary contrast posture [S-themes-22]

Measured against the seven graded surfaces
`tests/TokenContrastTest.php` grades (the elevation stack, both composited
glass layers, and the input fill), the graded boundary tiers are
`--border` `#2a2328` at 1.02..1.31:1 and `--border-strong` `#3d353b` at 1.32..1.69:1;
`--border-subtle` `#1a161a` is inner-separator decoration, pinned only by
the luminance-ramp law. These are decorative hairlines — below WCAG
1.4.11's 3:1 non-text floor on every ground — and deliberately so until
the owner rules on a boundary lift; no shipped hex moves here.

Where the host paints it: phlix-ui sets `var(--border)` panel and control
rules and `var(--border-strong)` card and menu outlines (68
`var(--border-strong)` seats across 49 files, measured at phlix-ui f07d5abb23f6, e.g. `MediaCard.vue`,
`UserMenu.vue`, `AuthCard.vue`), while its static contrast lock
`src/tokens/contrast.test.ts` designates `--border*` decorative and grades
no boundary ratio. The theme-side twin carries the duty: every sub-floor
pair is pinned as measured `BOUNDARY_DEBT`, and a `--border-strong` lift
that clears 3:1 reddens that debt law, forcing each row's retirement into
positive law. The luminance ramp subtle < border < strong stays strict
either way.

### Atmosphere
- **Grain Opacity**: `0.035`
- **Vignette**: `rgba(0, 0, 0, 0.7)`
- **Ambient Glow**: `rgba(255, 107, 53, 0.18)`

## Installation

Do **not** install this with `composer require` into the Phlix server. The
server's plugin loader scans `var/plugins/<plugin-name>/` — it never looks in
its own `vendor/`, so a composer-require'd copy sits on disk invisible to the
theme picker. (`composer require` is only meaningful for a library that embeds
this package as its own dependency, which the server deliberately is not.)

### The supported route: the plugin catalog

The Phlix server installs plugins from a **catalog** (`plugins.json`). A catalog
entry pins an exact commit (`ref`) and the sha256 of that commit's tarball
(`artifactSha256`), and the server verifies those bytes before it extracts
anything. Without a pin, `PluginLoader::install()` refuses outright — that is a
deliberate default-deny, not a bug to work around.

**Admin UI** — *Admin → Plugins* (`/app/admin/plugins`), find **Obsidian Flame
Theme**, press **Install**, then flip its switch to enable it. (The page posts
the catalog entry's `repo` URL to `POST /api/v1/admin/plugins/install`; the
server matches that URL against the catalog and supplies the pin itself.)

**CLI** — the same thing, from the server root:

```bash
php bin/phlix plugin:install https://github.com/detain/phlix-plugin-obsidian-flame-theme
php bin/phlix plugin:enable  phlix-plugin-obsidian-flame-theme
php bin/phlix plugin:list
```

Two details that are easy to get wrong:

* **Install is not enable.** A fresh install lands *disabled* — enabling is
  what registers the theme source, so until you flip the switch (or run
  `plugin:enable`) the theme picker will not show **Obsidian Flame**. That is
  by design, not a failed install.
* **Pass the repository URL, not the plugin name.** `pinFor()` will match a
  bare `phlix-plugin-obsidian-flame-theme` against the catalog and find the
  pin, but the source string itself is then handed to the installer unchanged,
  and `phlix-plugin-obsidian-flame-theme` is not something it can download. The
  **`repo` URL** is rewritten to `…/archive/<pinned-ref>.tar.gz`; the name is
  not.

### A local build, for developing your own theme

While you are iterating on a fork there is no catalog entry yet. Build a
tarball and install it over `file://`, which is exempt from the pin requirement
because the bytes are already yours:

```bash
tar --exclude=vendor --exclude=.git -czf /tmp/obsidian-flame.tar.gz phlix-plugin-obsidian-flame-theme/
php bin/phlix plugin:install file:///tmp/obsidian-flame.tar.gz
php bin/phlix plugin:enable  phlix-plugin-obsidian-flame-theme
```

A `.zip` works identically, and the archive may have a single top-level
directory (the shape `git archive` and GitHub's codeload produce) — the
installer lifts its contents up automatically.

## Requirements

- PHP 8.3+ (CI runs `8.3` and `8.4`)
- Phlix 0.44.0+

## Theme Tokens

The theme provides CSS custom properties (tokens) that can be referenced in your components:

```css
/* Usage example */
.my-component {
  background-color: var(--surface);
  color: var(--text);
  border-color: var(--border);
}

.my-button {
  background-color: var(--accent);
  color: var(--text-on-accent);
}
```

The payload also carries the live half of the legacy `--color-*` alias family
(`--color-bg`, `--color-surface`, `--color-text`, `--color-text-secondary`,
`--color-text-muted`, `--color-border`, `--color-error`), each set explicitly to
the same value
as the modern token it mirrors (`--color-text-secondary` and
`--color-text-muted` both mirror `--text-muted`): theme payloads are flattened
by the host, which loses CSS's `var()` following, so a theme that overrides one
half of a pair must set both. `--color-text-secondary` ships because the SPA
reads it with no fallback (SyncPlayPage, ParentalControlsPage, the admin
UpdateAvailableBanner); left unset it would inherit `midnight`'s value rather
than this theme's muted ink. The 12 zero-consumer aliases
(`--color-primary{,-hover,-active}`, `--color-surface-{hover,elevated,active}`,
`--color-text-subtle`, `--color-border-subtle`, `--color-{error,success,
warning,info}-bg`) are omitted on purpose — nothing in the shipped SPA reads
them. If you fork this theme, keep the habit: only add an alias you can point
at a real `var()` consumer. Of the status roles only --error needed a
re-ink [S-themes-23]; the rest stay inherited from `midnight`. The error ink
ships in both halves — `--error` and the live `--color-error` alias, mirrored
byte-exactly [S-themes-008] — because flattening loses CSS's `var()` following
and the host's wire map keeps an omitted alias at the base's literal; the
success/warning/info aliases stay inherited, and their modern tokens are not
overridden here, so nothing strands.)

## Development

```bash
composer install
```

The three code-quality checks `.github/workflows/test.yml` runs:

```bash
vendor/bin/phpunit
vendor/bin/phpstan analyse -c phpstan.neon
vendor/bin/phpcs --standard=phpcs.xml
```

Pass the config files rather than bare paths: `phpstan.neon` scans `dev-stubs/` for the host-only `Phlix\Theming\ThemeSourceInterface`, and `phpcs.xml` covers `src`, `tests`, `dev-stubs`, and `scripts`. `composer phpstan` and `composer phpcs` are shortcuts for the last two.

Both static gates cover `scripts/security-audit-check.php` as well as the PHP source: the S440 gate script is analyzed at level 9 with zero ignores and checked under PSR-12 (two sniffs are scoped off for `scripts/` only — the reasons are pinned in `phpcs.xml`; the script itself is a byte-frozen family template).

The workflow runs a fourth check, as its own job, beyond the three above: the S440 `composer-audit` leg (`php scripts/security-audit-check.php`, locked down by `tests/SecurityAuditCheckTest.php`) — the whole-lock audit that has no local shortcut, by gate design.

## License

MIT License — see [LICENSE](LICENSE) for details.
