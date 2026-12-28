<?php

/**
 * Dev-only stub of the host server's token-name allowlist.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\Theming;

/**
 * Dev-only stub of `Phlix\Theming\ThemeTokenAllowlist`.
 *
 * The host server declares the closed set of CSS custom properties a plugin
 * theme may set at `src/Theming/ThemeTokenAllowlist.php` (phlix-server). It
 * is not in any Composer package, so a standalone plugin CI run cannot load
 * the authority its own suite checks against.
 *
 * ## Parity law (S-themes-18, closing the phlix-themes-023 transcription;
 * ## stamp-only since S-themes-002)
 *
 *  - Against the host: the code below is re-derived from the host file —
 *    namespace, class name, all eight group constants in declaration order,
 *    every token string, and the `all()` / `allows()` bodies. Comments are
 *    the host's prose (the S228 census, the deprecation rationale) and
 *    deliberately do not travel here; this stub mirrors code, not
 *    commentary.
 *  - Enforced (stamp-only): `tests/ArcticJadePluginTest.php` pins the KEY
 *    SET — sha256 of the sorted token names plus the host file's
 *    last-commit date — against a stamp recorded in that test, and (where
 *    the host is reachable: autoloadable, a sibling `phlix-server`
 *    checkout, or an installed `var/plugins/` tree) compares this stub's
 *    own names against the host's in a child process. A future host
 *    addition reddens an ordinary failing test naming the re-port duty;
 *    the former comment-stripped byte comparison was retired because it
 *    threw at load and ERRORed the whole suite before any assertion could
 *    report the drift. Where the host is NOT reachable (isolated CI) the
 *    tests fall back to this stub — which is only honest because the
 *    estate leg pins it every run.
 *  - Unlike the two contract stubs this file is NOT family-identical across
 *    theme repos: it exists solely to replace the hand-transcribed allowlist
 *    that used to sit inside `ArcticJadePluginTest.php`.
 *
 * Keep in sync with the host definition if that list ever changes — the
 * stamp law above reddens this suite at the next estate run if it is not.
 *
 * @internal Tests/analysis only — never autoloaded into production.
 */
final class ThemeTokenAllowlist
{
    /**
     * Accent ramp expressed semantically (host: six tokens a plugin uses to
     * re-hue the UI without touching the invariant `--amber-*` ramp).
     *
     * @var list<string>
     */
    public const ACCENT = [
        '--accent',
        '--accent-hover',
        '--accent-active',
        '--accent-soft',
        '--accent-ring',
        '--accent-text',
    ];

    /**
     * Page background and the elevation stack of surfaces above it,
     * including the two translucent "glass" layers.
     *
     * @var list<string>
     */
    public const SURFACE = [
        '--bg',
        '--surface',
        '--surface-2',
        '--surface-3',
        '--surface-glass',
        '--surface-glass-strong',
    ];

    /**
     * Foreground text ramp, strongest to faintest, plus the ink used on top
     * of an accent fill.
     *
     * @var list<string>
     */
    public const TEXT = [
        '--text',
        '--text-muted',
        '--text-subtle',
        '--text-faint',
        '--text-on-accent',
    ];

    /**
     * Divider / outline ramp.
     *
     * @var list<string>
     */
    public const BORDER = [
        '--border',
        '--border-subtle',
        '--border-strong',
    ];

    /**
     * Status colours and their tinted backgrounds.
     *
     * @var list<string>
     */
    public const STATUS = [
        '--error',
        '--error-bg',
        '--success',
        '--success-bg',
        '--warning',
        '--warning-bg',
        '--info',
        '--info-bg',
    ];

    /**
     * Atmosphere hooks. `--grain-opacity` is a bare number (0..1); the other
     * two are colours.
     *
     * @var list<string>
     */
    public const ATMOSPHERE = [
        '--grain-opacity',
        '--vignette',
        '--ambient',
    ];

    /**
     * Overlay scrim pair, added at tokens v0.2.4: the dim layer behind
     * modals and the light picker, and its backdrop-filter blur. Host
     * commentary there carries the per-theme rgba() values; this stub
     * mirrors code, not prose.
     *
     * @var list<string>
     */
    public const SCRIM = [
        '--scrim',
        '--scrim-blur',
    ];

    /**
     * Legacy `--color-*` aliases. The host keeps them in a measured
     * deprecation cycle (its own class docblock carries the census); the
     * reason they are still on the list is the host's decision, recorded
     * there. Removal there must be mirrored here — the parity law above
     * reddens this suite at the next estate run if it is not.
     *
     * @var list<string>
     */
    public const LEGACY_ALIAS = [
        '--color-bg',
        '--color-surface',
        '--color-surface-hover',
        '--color-surface-elevated',
        '--color-surface-active',
        '--color-text',
        '--color-text-secondary',
        '--color-text-muted',
        '--color-muted',
        '--surface-1',
        '--color-text-subtle',
        '--color-primary',
        '--color-primary-hover',
        '--color-primary-active',
        '--color-border',
        '--color-border-subtle',
        '--color-error',
        '--color-error-bg',
        '--color-success',
        '--color-success-bg',
        '--color-warning',
        '--color-warning-bg',
        '--color-info',
        '--color-info-bg',
    ];

    /**
     * Every allowed token name, in colors.css declaration order.
     *
     * @return list<string> The 57 settable semantic tokens.
     *
     * @since 0.44.0
     */
    public static function all(): array
    {
        return array_merge(
            self::ACCENT,
            self::SURFACE,
            self::TEXT,
            self::BORDER,
            self::STATUS,
            self::ATMOSPHERE,
            self::SCRIM,
            self::LEGACY_ALIAS,
        );
    }

    /**
     * Whether a token name is settable by a plugin theme.
     *
     * Exact, case-sensitive membership: CSS custom properties are
     * case-sensitive, so `--BG` is a different property from `--bg` and must
     * NOT be folded into it.
     *
     * @param string $token Candidate custom-property name, e.g. `--bg`.
     * @return bool True when the token is on the allowlist.
     *
     * @since 0.44.0
     */
    public static function allows(string $token): bool
    {
        return in_array($token, self::all(), true);
    }
}
