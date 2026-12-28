<?php

/**
 * Obsidian Flame — a dark ui-theme plugin for Phlix.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\ObsidianFlame;

use Phlix\Shared\Plugin\LifecycleInterface;
use Phlix\Theming\ThemeSourceInterface;
use Psr\Container\ContainerInterface;

/**
 * Obsidian Flame theme plugin.
 *
 * A dark theme with ember orange accents against deep obsidian backgrounds.
 * Extends the built-in `midnight` theme, layering the obsidian palette over
 * the base's semantic tokens; among the status colors only --error and
 * --error-bg are re-inked (the themes-032 accent collision) and both halves
 * of that pair ship, with the live --color-error alias set to the re-inked
 * crimson [S-themes-008], while the success/warning/info roles stay inherited
 * from midnight.
 *
 * @package Phlix\ObsidianFlame
 * @since 1.0.0
 */
final class ObsidianFlamePlugin implements LifecycleInterface, ThemeSourceInterface
{
    /**
     * Canonical provenance key for this source.
     */
    public const SOURCE_NAME = 'obsidian-flame';

    /**
     * Nothing to do — the host registers the themes off the `instanceof`.
     *
     * @param ContainerInterface $container The host container (unused).
     */
    public function onEnable(ContainerInterface $container): void
    {
    }

    /**
     * Nothing to do — the host deregisters this source by name on disable.
     */
    public function onDisable(): void
    {
    }

    /**
     * A theme plugin subscribes to no events.
     *
     * @return array<class-string, string|callable> Always empty.
     */
    public function subscribedEvents(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function themeSourceName(): string
    {
        return self::SOURCE_NAME;
    }

    /**
     * @inheritDoc
     *
     * @return list<array<array-key, mixed>>
     */
    public function providedThemes(): array
    {
        return [
            [
                'id' => 'obsidian-flame',
                'name' => 'Obsidian Flame',
                'dark' => true,
                'extends' => 'midnight',
                'tokens' => [
                    // Accent ramp — ember orange.
                    '--accent' => '#ff6b35',
                    '--accent-hover' => '#ff8c5a',
                    '--accent-active' => '#e05520',
                    '--accent-soft' => 'rgba(255, 107, 53, 0.12)',
                    // 0.72 clears WCAG 1.4.11's 3:1 non-text minimum across
                    // the full cross-adjacency matrix (worst 3.17:1 painted
                    // on --bg against adjacent --surface-3; same-ground
                    // tightest 3.51 on --surface-3). The 0.65 held same-
                    // ground (3.11 tightest) but dragged 2.72:1 off-
                    // diagonal; the lift is owner-ruled n23
                    // (phlix-themes::S-themes-004, 2026-12-28). The pre-0.65
                    // 0.45 sat at 2.20 — focus was barely perceivable.
                    '--accent-ring' => 'rgba(255, 107, 53, 0.72)',
                    // The accent hue used AS FOREGROUND. The old #ffe4d6
                    // cleared AA on every ground (16.57 on --bg) yet sat
                    // 1.02:1 from --text #f0ebe4 — deltaE76 9.1 raw, 10.4
                    // under the reviewer's deutan projection (5.1 under the
                    // Machado severity-1.0 matrix the twin applies: the two
                    // simulations disagree on how far the pair collapses, and
                    // both land far below the floor). One lightness with only
                    // a hue between them, so the emphasis tier stopped reading
                    // as emphasis for a deuteranopic eye [S-themes-008,
                    // finding themes-027]. #ffc299 keeps the ember peach and
                    // adds the chroma the tier needs: deltaE76 31.6 raw /
                    // 24.1 deutan against --text, and AA on every ground with
                    // its tightest pair on --surface-3 at 10.04:1 (12.85 on
                    // --bg). The twin pins both halves of that law.
                    '--accent-text' => '#ffc299',

                    // Status ink — the ember accent collides with midnight's
                    // inherited red, so --error is re-inked [S-themes-23,
                    // finding themes-032]: #ef5e57 sat 13.3 degrees from the
                    // 16-degree accent at a near-equal luminance (Y 0.2704
                    // vs 0.3203), 1.156:1 — a status that reads as an accent
                    // chip. #ef5365 travels 9.7 degrees further crimson
                    // inside the same red family (Y 0.2548, delta −0.0156)
                    // for a 1.215:1 pair and a 23.0-degree gap, clears AA on
                    // all seven grounds (tightest 4.56 on --surface-3) and on
                    // its chip (5.00 over --bg, 4.65 over --surface); the
                    // 0.16 tint follows the new ink. --success, --warning and
                    // --info stay inherited — the contrast twin re-checks
                    // every role on every run.
                    '--error' => '#ef5365',
                    '--error-bg' => 'rgba(239, 83, 101, 0.16)',

                    // Background + elevation stack.
                    '--bg' => '#08070a',
                    '--surface' => '#110e12',
                    '--surface-2' => '#1c171d',
                    '--surface-3' => '#282127',
                    '--surface-glass' => 'rgba(17, 14, 18, 0.65)',
                    '--surface-glass-strong' => 'rgba(8, 7, 10, 0.85)',

                    // Text ramp.
                    '--text' => '#f0ebe4',
                    '--text-muted' => '#a69e96',
                    // #978d86 clears WCAG 1.4.3's 4.5:1 AA body-text minimum on
                    // every ground (tightest: 4.84 on --surface-3) while staying
                    // strictly below --text-muted on all grounds; the old
                    // #6d6460 sat at 3.48 on --bg and 2.72 on --surface-3.
                    '--text-subtle' => '#978d86',
                    // Faint ink is AA-bound (>= 4.5:1) on every ground the ui
                    // paints it onto: it is CommandPalette's and SyncPlayModal's
                    // ::placeholder ink on their --surface-2 overlay panels
                    // (4.65 there; the modal's translucent input composite
                    // 4.98) and the LoginForm/SignupForm divider + hint ink on
                    // --bg (5.29) and --surface (5.05). AuthField binds
                    // --text-subtle, not this tier. The old #857b76 sat at 4.28
                    // on --surface-2. --surface-3 carries no faint text in the
                    // shipped flows, so the ramp keeps its strict ordering
                    // there (4.14 under --text-subtle's 4.84)
                    // [R-THEME-OBSIDIAN-FLAME-01].
                    '--text-faint' => '#8b817c',
                    '--text-on-accent' => '#08070a',

                    // Borders — obsidian hairlines; boundary law carried by the
                    // contrast twin tests/TokenContrastTest.php [S-themes-22].
                    // Measured on the seven graded grounds, --border sits
                    // 1.02..1.31:1 and --border-strong 1.32..1.69:1 — below WCAG 1.4.11's
                    // 3:1 non-text floor on every ground. phlix-ui paints the
                    // tiers as elevation seams (var(--border) rules,
                    // var(--border-strong) card and menu outlines) while its
                    // src/tokens/contrast.test.ts designates --border* as
                    // decoration; this palette keeps the hairline posture, the
                    // ramp stays strict (subtle < border < strong), and every
                    // sub-floor pair is stated as BOUNDARY_DEBT in the twin —
                    // an owner-gated 3:1 lift of --border-strong reddens that
                    // debt law into positive law the moment it lands.
                    '--border' => '#2a2328',
                    '--border-subtle' => '#1a161a',
                    '--border-strong' => '#3d353b',

                    // Atmosphere.
                    '--grain-opacity' => '0.035',
                    '--vignette' => 'rgba(0, 0, 0, 0.7)',
                    '--ambient' => 'rgba(255, 107, 53, 0.18)',

                    // Legacy `--color-*` aliases — ONLY the ones the shipped
                    // SPA still reads, set wherever the corresponding modern
                    // token is overridden (flattening loses CSS's var()
                    // following, so an override moves both halves explicitly).
                    // The 12 zero-consumer aliases stay omitted on purpose —
                    // see the README's alias note.
                    '--color-bg' => '#08070a',
                    '--color-surface' => '#110e12',
                    '--color-text' => '#f0ebe4',
                    '--color-text-secondary' => '#a69e96',
                    '--color-text-muted' => '#a69e96',
                    '--color-border' => '#2a2328',
                    // The seventh alias, and the half of the themes-032
                    // re-ink this payload had left behind [S-themes-008,
                    // finding themes-027]: phlix-ui reads var(--color-error)
                    // fallback-less (ParentalControlsPage.vue:968 and :1116),
                    // and the host's wire map (ThemeSourceRegistry::
                    // resolveTokens) merges literal values along the extends
                    // chain — so an alias this payload omits never follows
                    // the override above, it stays midnight's #ef5e57, the
                    // very salmon the cure exists to retire, painted beside
                    // the ember accent. Flattening loses CSS's var()
                    // following: an override moves both halves.
                    '--color-error' => '#ef5365',
                ],
            ],
        ];
    }
}
