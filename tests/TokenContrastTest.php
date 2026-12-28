<?php

declare(strict_types=1);

namespace Phlix\ObsidianFlame\Tests;

use Phlix\ObsidianFlame\ObsidianFlamePlugin;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Contrast contract law for the shipped token palette.
 *
 * This file is the unified family template [S-themes-08]: one canonical law
 * set instantiated identically across all eleven theme repos (with each
 * repo's own palette and review-lineage extras appended below). The former
 * "ported from the family reference" provenance cohort comments were untrue —
 * each file had in fact drifted into four faint-law generations and two ring
 * shapes — so the truth is stated instead: the templates below ARE the family
 * law, generated from the arctic-shape canonical body per the plan.
 *
 * The token contract assigns each role a WCAG floor, measured on the grounds
 * it is actually painted on:
 *
 *  - `--accent-text` is the accent color AS foreground text/icon — it must
 *    reach AA (>= 4.5:1) on every ground. The ink-on-fill role is
 *    `--text-on-accent`, pinned against `--accent`. AA alone is not enough
 *    for the emphasis tier: it must also stay separable from `--text` for a
 *    deuteranopic reader, measured as CIE76 deltaE in CIELAB under a
 *    Machado (2009) severity-1.0 deutan projection, floor 20 [S-themes-008,
 *    finding themes-027] — a near-white tint that differs from body text by
 *    hue only collapses under that projection.
 *  - `--text-subtle` carries form placeholders and hints (ui Input.vue
 *    `::placeholder`, Combobox, CommandPalette, labels/metadata) — body-text
 *    tier, so it must reach AA (>= 4.5:1) on every ground too.
 *  - `--text-faint` is the dimmest hint/placeholder tier; it is AA-bound and
 *    asserted against the full graded+composited ground set, and it must stay
 *    strictly dimmer than `--text-subtle` or the tiers collapse into one.
 *    Where this palette's faint ink does not clear AA raw on a ground in the
 *    set, the pair is listed in STATED_NOT_PINNED below. The listing is never
 *    a claim that nothing renders it: a row is either a ground the ui does
 *    not paint that ink on, or the PAINTED command-palette placeholder pair
 *    (--text-faint on --surface-2, rendered by phlix-ui
 *    src/components/CommandPalette.vue) carried knowingly sub-AA at an
 *    owner-frozen value pending the owner-side token lift. Either class pins
 *    its measured sub-floor ratio as an exclusion, so a future value lift
 *    that makes it pass REDDENS the exclusion test and forces the carve-out
 *    to be retired instead of silently kept.
 *  - The body ramp (`--text`, `--text-muted`) and the accent ramp used as
 *    foreground (`--accent`, `--accent-hover`) hold AA on every shipped
 *    ground — every ink the theme itself ships, asserted as luminance math
 *    rather than transcribed ratios. `--accent-active` is graded as a FILL
 *    instead: phlix-ui consumes it in exactly one rule,
 *    src/components/ui/Button.vue:147 `background: var(--accent-active)` —
 *    the pressed solid button, whose foreground is `--text-on-accent` — and
 *    nowhere as ink, so the pair the eye actually sees is bound there
 *    (measured 5.25:1) rather than by a foreground sweep the token never
 *    enters [S-themes-008, finding themes-037]. The retired carve-out's
 *    number is not dropped: the fill law re-pins it as a tripwire, so a
 *    palette lift that WOULD clear AA as foreground reddens that test and
 *    sends the ink back into the sweep as positive law.
 *  - `--accent-ring` is the sole desktop focus cue (the ui paints it as
 *    `box-shadow: 0 0 0 Npx var(--accent-ring)` after `outline: none`).
 *    Composited on every ground it is painted on, it must reach the 3:1 WCAG
 *    1.4.11 non-text minimum against its own ground; the full adjacency
 *    matrix below binds it against every adjacent ground.
 *
 * Boundary roles carry their own law [S-themes-22]. WCAG 1.4.11 asks 3:1
 * for UI-component boundaries, but phlix-ui src/tokens/contrast.test.ts
 * designates `--border*` decorative and grades no boundary ratio — this
 * twin carries the duty. Every sub-3:1 pair of `--border` /
 * `--border-strong` against the seven grounds is pinned MEASURED in
 * BOUNDARY_DEBT below: the hairline posture is stated debt, tripwired to
 * 0.02 like the text carve-outs above, so an owner-ruled value lift that
 * clears 3:1 REDDENS the debt law and retires the row into positive law
 * instead of letting the carve-out outlive its reason. Boundary pairs that
 * do clear 3:1 (a high-contrast variant's tiers, where the palette ships
 * one) bind as positive law through the same test. `--border-subtle` is
 * inner-separator decoration: excluded from the ratio law, pinned by the
 * luminance-ramp law (subtle < border < strong) so the tiers never
 * collapse into one another.
 *
 * The seven grounds are the raw elevation stack (--bg, --surface,
 * --surface-2, --surface-3), the two glass layers composited source-over the
 * page background (a raw token hex is not what the eye sees — the browser
 * composites `--surface-glass` and `--surface-glass-strong` over `--bg`), and
 * the input fill: `--surface` at 80% alpha composited over the page
 * background, the translucent auth/overlay control surface.
 *
 * Third authorities, named for reconciliation [S-themes-08]: the CSS-side
 * contract lives in phlix-tokens src/css/colors.css and the web-side twin of
 * these laws lives in phlix-ui src/tokens/contrast.test.ts — this file is the
 * PHP-side reconciliation twin; a law moved here should move there too.
 * The FULL cross-adjacency form of the ring law (every painted ground
 * against every adjacent ground) is asserted below [S-themes-08]: the
 * ring alpha was lifted to 0.72 under owner ruling n23
 * (phlix-themes::S-themes-004, 2026-12-28); worst 3.17:1 painted on
 * --bg against adjacent --surface-3.
 *
 * Values are parsed from providedThemes() so the law follows the palette;
 * it is not a duplicated constant table. The WCAG 1.4.3 math is recomputed
 * here from the hexes themselves — no external fixture to drift.
 */
#[CoversClass(ObsidianFlamePlugin::class)]
final class TokenContrastTest extends TestCase
{
    /** WCAG 1.4.3 AA floor for normal-size text. */
    private const AA_TEXT_RATIO = 4.5;

    /** WCAG 1.4.11 floor for the focus-indicator boundary against its ground. */
    private const NON_TEXT_RATIO = 3.0;

    /** The ui paints the translucent input at this alpha over its backdrop. */
    private const INPUT_SURFACE_ALPHA = 0.8;

    /**
     * Raw shipped token counts per theme id — the payload census.
     *
     * @var array<string, int>
     */
    private const TOKEN_COUNTS = [
        'obsidian-flame' => 32,
    ];

    /**
     * theme id => ground => ink => measured ratio. Every pair here is a
     * documented, pinned, DELIBERATE gap: the ink does not clear AA raw on
     * that ground at the shipped values. These rows are NOT all unreachable
     * pairs: the command-palette placeholder ink (--text-faint on
     * --surface-2) IS painted today by phlix-ui
     * src/components/CommandPalette.vue and is carried here KNOWINGLY
     * SUB-AA at an owner-frozen value — debt pending the owner-side token
     * lift, marked inline where a palette ships it. The remaining rows are
     * grounds the ui does not paint that ink on.
     * testStatedNotPinnedExclusionsRemainBelowTheFloor reddens the moment
     * the arithmetic changes so the carve-out must be re-decided.
     *
     * The --accent-active row that used to sit here is retired [S-themes-008,
     * finding themes-037]: the token is never painted as foreground by the
     * shipped ui, so grading it against the text floor measured a pair that
     * does not exist. testAccentActiveIsGradedAsAButtonFillWithItsForeground
     * HypotheticalPinned carries the duty now, and still pins 4.11:1.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const STATED_NOT_PINNED = [
        'obsidian-flame' => [
            '--surface-3' => ['--text-faint' => 4.14],
        ],
    ];

    /**
     * Deutan separation floor for the emphasis tier [S-themes-008, finding
     * themes-027]. The shipped --accent-text #ffe4d6 cleared AA everywhere yet
     * measured 1.02:1 from --text — a raw deltaE76 of 9.1, ~10.4 under a
     * deuteranopia projection: the peach and the warm off-white are the same
     * lightness, separated only by a hue the projection partly collapses.
     * Contrast alone cannot fix that class of gap, so the floor is a colour
     * distance in the simulated space.
     */
    private const DEUTAN_DELTA_E_FLOOR = 20.0;

    /**
     * Inks swept against every ground by the body-ink law.
     *
     * --accent-active left this list [S-themes-008, finding themes-037]: the
     * ui paints it only as a button background, so it is graded as a fill by
     * its own law below rather than carved out of a foreground sweep here.
     */
    private const BODY_AND_ACCENT_INKS = ['--text', '--text-muted', '--accent', '--accent-hover'];

    /**
     * The solid-button fills that carry --text-on-accent as their ink, in ramp
     * order (phlix-ui src/components/ui/Button.vue:142-147).
     */
    private const ACCENT_FILL_ROLES = ['--accent-active', '--accent', '--accent-hover'];

    /**
     * --accent-active's measured ratio against the tightest ground, kept as a
     * tripwire by the fill law: the value is stated-not-pinned in the sense
     * that no shipped flow paints this ink on that ground, and the pin goes
     * red if a future palette edit moves the number in either direction.
     */
    private const ACCENT_ACTIVE_FOREGROUND_PIN = 4.11;

    /**
     * Boundary roles swept against every ground by the boundary law.
     */
    private const BOUNDARY_ROLES = ['--border', '--border-strong'];

    /**
     * theme id => ground => boundary role => measured ratio. Every pair
     * here is the shipped hairline posture: a deliberate, documented gap
     * below the WCAG 1.4.11 non-text floor, pending the owner ruling on a
     * `--border-strong` lift [S-themes-22]. Rows are measured from the
     * shipped hexes and tripwired; a lift that clears 3:1 reddens the
     * boundary law and forces each row's retirement into positive law.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const BOUNDARY_DEBT = [
        'obsidian-flame' => [
            '--bg' => ['--border' => 1.31, '--border-strong' => 1.69],
            '--surface' => ['--border' => 1.25, '--border-strong' => 1.62],
            '--surface-2' => ['--border' => 1.15, '--border-strong' => 1.49],
            '--surface-3' => ['--border' => 1.02, '--border-strong' => 1.32],
            '--surface-glass on --bg' => ['--border' => 1.27, '--border-strong' => 1.64],
            '--surface-glass-strong on --bg' => ['--border' => 1.31, '--border-strong' => 1.69],
            'input fill on --bg' => ['--border' => 1.26, '--border-strong' => 1.63],
        ],
    ];

    /**
     * Status-vs-accent separation floors [S-themes-23]. Provenance: jade's
     * N1 law measured its shipped success/accent exemplar at 1.168:1 and
     * 21.3 degrees, setting the family floor at 1.15:1 pair contrast and a
     * 15-degree circular hue gap. Obsidian's themes-032 collision: the
     * inherited --error #ef5e57 sat 13.3 degrees from the ember accent
     * (#ff6b35), far enough in luminance (1.156:1) to pass contrast alone
     * — precisely the same-hue-chip failure the hue axis exists to catch.
     */
    private const STATUS_ACCENT_MIN_RATIO = 1.15;
    private const STATUS_ACCENT_MIN_HUE_DEG = 15.0;

    /** Roles the separation criteria sweep, per themes-032. */
    private const STATUS_SEPARATION_ROLES = ['--success', '--warning', '--error'];

    /** Roles the ground/chip AA sweep covers — all four status inks. */
    private const STATUS_READABILITY_ROLES = ['--success', '--warning', '--error', '--info'];

    /**
     * Midnight's status inks — the values a theme inherits when it ships no
     * override. Snapshot of phlix-tokens/src/css/colors.css, midnight block
     * (lines 201-204 as vendored 2026-12-10). Like the boundary twin's
     * STATED_NOT_PINNED carve-out this constant is stated-not-pinned: if the
     * base ever re-inks a role, this copy must be re-derived and the palette
     * re-decided — the law below fails loudly on inherited values it never
     * sanctioned, so the snapshot can never silently paper over drift.
     */
    private const INHERITED_MIDNIGHT_STATUS = [
        '--success' => '#61c073',
        '--warning' => '#e8a33d',
        '--error' => '#ef5e57',
        '--info' => '#5aa9d6',
    ];

    /** Midnight's status chip tints — same snapshot, same drift duty. */
    private const INHERITED_MIDNIGHT_STATUS_BG = [
        '--success-bg' => 'rgba(97, 192, 115, 0.16)',
        '--warning-bg' => 'rgba(232, 163, 61, 0.16)',
        '--error-bg' => 'rgba(239, 94, 87, 0.16)',
        '--info-bg' => 'rgba(90, 169, 214, 0.16)',
    ];


    #[Test]
    public function testTheShippedTokenCountsAreExactlyWhatThePayloadShips(): void
    {
        $raw = [];
        foreach ((new ObsidianFlamePlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $this->assertArrayHasKey($id, self::TOKEN_COUNTS);
            $this->assertCount(
                self::TOKEN_COUNTS[$id],
                $tokens,
                sprintf('Theme %s shipped a different raw token count', $id)
            );
            $raw[$id] = true;
        }

        $this->assertCount(count(self::TOKEN_COUNTS), $raw);
    }

    #[Test]
    public function testAccentTextMeetsAaAsForegroundOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--accent-text'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-text %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testAccentTextStaysSeparableFromBodyTextUnderDeuteranopia(): void
    {
        // themes-027 cure [S-themes-008]: AA says the emphasis tier is
        // readable; it says nothing about whether it reads as EMPHASIS. The
        // old #ffe4d6 sat 1.02:1 from --text with a deutan deltaE76 near 10,
        // so the two tiers collapsed into one light for a deuteranopic viewer.
        // The separation is asserted as CIE76 deltaE over the Machado (2009)
        // severity-1.0 deutan projection of both inks — the ground a deutan
        // reader actually sees — and the raw (unsimulated) distance must clear
        // the same floor, so the law cannot be satisfied by a pair that only
        // separates after the projection blurs everything else.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ([false, true] as $simulated) {
                $emphasis = $tokens['--accent-text'];
                $body = $tokens['--text'];
                if ($simulated) {
                    $emphasis = $this->deutanHex($emphasis);
                    $body = $this->deutanHex($body);
                }

                $distance = $this->deltaE76($this->cielab($emphasis), $this->cielab($body));
                $this->assertGreaterThan(
                    self::DEUTAN_DELTA_E_FLOOR,
                    $distance,
                    sprintf(
                        'Theme %s: --accent-text %s sits deltaE76 %.1f from --text %s%s — below the %.0f'
                            . ' separation floor, so the emphasis tier reads as body text (themes-027)',
                        $id,
                        $tokens['--accent-text'],
                        $distance,
                        $tokens['--text'],
                        $simulated ? ' under the deutan projection' : ' raw',
                        self::DEUTAN_DELTA_E_FLOOR
                    )
                );
            }
        }
    }

    #[Test]
    public function testAccentActiveIsGradedAsAButtonFillWithItsForegroundHypotheticalPinned(): void
    {
        // themes-037 cure [S-themes-008]: #e05520 measures 4.11:1 against
        // --surface-3 AS IF it were foreground ink, which is why the pair sat
        // in STATED_NOT_PINNED. It is not foreground ink anywhere: the sole
        // consumer is phlix-ui src/components/ui/Button.vue:147, the pressed
        // solid button's `background`, whose text is --text-on-accent. So the
        // real pair is graded here (AA, measured 5.25:1), the ramp keeps its
        // strict dark-to-light order so the pressed state still reads as
        // pressed, and the 4.11 hypothetical stays pinned with the same 0.02
        // tripwire the carve-outs use — the debt row cannot silently return,
        // and a lift that clears the floor reddens this test to force the ink
        // back into BODY_AND_ACCENT_INKS as positive law.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-on-accent'];
            $previous = null;
            foreach (self::ACCENT_FILL_ROLES as $fillKey) {
                $ratio = $this->contrastRatio($ink, $tokens[$fillKey]);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-on-accent %s on the %s %s fill is %.2f:1 — below the 4.5:1 AA floor'
                            . ' on the button the ui paints (Button.vue:147)',
                        $id,
                        $ink,
                        $fillKey,
                        $tokens[$fillKey],
                        $ratio
                    )
                );

                $luminance = $this->relativeLuminance($this->parseHex($tokens[$fillKey]));
                if ($previous !== null) {
                    $this->assertGreaterThan(
                        $previous,
                        $luminance,
                        sprintf(
                            'Theme %s: the accent ramp must ascend %s < %s — the pressed fill has to stay'
                                . ' darker than the resting one',
                            $id,
                            self::ACCENT_FILL_ROLES[0],
                            $fillKey
                        )
                    );
                }

                $previous = $luminance;
            }

            $worst = null;
            foreach ($this->grounds($tokens) as $ground) {
                $ratio = $this->contrastRatio($tokens['--accent-active'], $ground);
                if ($worst === null || $ratio < $worst) {
                    $worst = $ratio;
                }
            }

            $this->assertLessThan(
                self::AA_TEXT_RATIO,
                (float) $worst,
                sprintf(
                    'Theme %s: --accent-active now measures %.2f:1 on its worst ground — it clears the AA'
                        . ' foreground floor, so delete the STATED_NOT_PINNED retirement note, put the ink back'
                        . ' into BODY_AND_ACCENT_INKS and bind it as positive law',
                    $id,
                    (float) $worst
                )
            );
            $this->assertEqualsWithDelta(
                self::ACCENT_ACTIVE_FOREGROUND_PIN,
                (float) $worst,
                0.02,
                sprintf(
                    'Theme %s: the documented --accent-active foreground hypothetical drifted from %.2f',
                    $id,
                    self::ACCENT_ACTIVE_FOREGROUND_PIN
                )
            );
        }
    }

    #[Test]
    public function testTextSubtleMeetsAaAsBodyTierOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-subtle'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-subtle')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-subtle %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintMeetsAaOnEveryGradedAndCompositedGround(): void
    {
        // The unified faint law [S-themes-08]: hint/placeholder ink is
        // AA-bound against the full graded+composited ground set; skipped
        // rows sit in STATED_NOT_PINNED — never-painted grounds, or the
        // painted placeholder pair held knowingly sub-AA at frozen values.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-faint'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-faint')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-faint %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintStaysStrictlyDimmerThanSubtleOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                $faint = $this->contrastRatio($tokens['--text-faint'], $ground);
                $subtle = $this->contrastRatio($tokens['--text-subtle'], $ground);
                $this->assertLessThan(
                    $subtle,
                    $faint,
                    sprintf(
                        'Theme %s: --text-faint must stay strictly less prominent than --text-subtle on %s — the cure'
                            . ' must lift, not flatten',
                        $id,
                        $name
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextOnAccentMeetsAaAsInkOnTheAccentFill(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-on-accent'];
            $fill = $tokens['--accent'];
            $ratio = $this->contrastRatio($ink, $fill);
            $this->assertGreaterThanOrEqual(
                self::AA_TEXT_RATIO,
                $ratio,
                sprintf(
                    'Theme %s: --text-on-accent %s on --accent fill %s is %.2f:1 — below the 4.5:1 AA floor',
                    $id,
                    $ink,
                    $fill,
                    $ratio
                )
            );
        }
    }

    #[Test]
    public function testBodyAndAccentInksMeetAaOnEveryGround(): void
    {
        // Completes the contrast law beyond the role-swap trio: every ink the
        // theme itself ships must clear AA text on every ground it is painted
        // on — the whole contrast table asserted as luminance math rather
        // than transcribed ratios. --text-faint's own AA law lives in the
        // dedicated faint test above: it is hint/placeholder ink the ui
        // paints, not a decorative tier.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BODY_AND_ACCENT_INKS as $inkKey) {
                    if ($this->isStatedNotPinned($id, $name, $inkKey)) {
                        continue;
                    }

                    $ink = $tokens[$inkKey];
                    $ratio = $this->contrastRatio($ink, $ground);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                            $id,
                            $inkKey,
                            $ink,
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testStatedNotPinnedExclusionsRemainBelowTheFloor(): void
    {
        // Anti-vacuity guard [S-themes-08]: every carved-out pair must still
        // measure below the AA floor AND still match the documented ratio.
        // A value lift that would make the pair pass must go through this
        // test failing, forcing the exclusion to be deleted and the pair
        // bound as law — carve-outs cannot quietly outlive their reason.
        foreach (self::STATED_NOT_PINNED as $id => $byGround) {
            $tokens = $this->themeTokens()[$id];
            foreach ($byGround as $name => $byInk) {
                foreach ($byInk as $inkKey => $documentedRatio) {
                    $ground = $this->grounds($tokens)[$name];
                    $ratio = $this->contrastRatio($tokens[$inkKey], $ground);
                    $this->assertLessThan(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: the stated-not-pinned exclusion %s on %s now measures'
                            . ' %.2f:1 — it clears AA, so bind it as law and delete the carve-out',
                            $id,
                            $inkKey,
                            $name,
                            $ratio
                        )
                    );
                    $this->assertEqualsWithDelta(
                        $documentedRatio,
                        $ratio,
                        0.02,
                        sprintf(
                            'Theme %s: the documented ratio for %s on %s drifted from %.2f',
                            $id,
                            $inkKey,
                            $name,
                            $documentedRatio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumOnEveryPaintedGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            foreach ($this->grounds($tokens) as $name => $ground) {
                $painted = $this->toHex($this->compositeOver($ring, $this->parseHex($ground)));
                $ratio = $this->contrastRatio($painted, $ground);
                $this->assertGreaterThanOrEqual(
                    self::NON_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-ring %s painted on %s composites to %s — %.2f:1 against its ground is'
                            . ' below the 3:1 non-text floor',
                        $id,
                        $tokens['--accent-ring'],
                        $name,
                        $painted,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumUnderEveryAdjacency(): void
    {
        // The full adjacency matrix [S-themes-08]: the focus cue can be
        // painted on any ground while its neighbour is any other ground, so
        // every painted state must clear the 3:1 non-text floor against
        // every adjacent ground — composited, as painted.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            $rgb = [];
            foreach ($this->grounds($tokens) as $name => $hex) {
                $rgb[$name] = $this->parseHex($hex);
            }

            foreach ($rgb as $name => $ground) {
                $painted = $this->compositeOver($ring, $ground);
                foreach ($rgb as $adjacentName => $adjacent) {
                    $ratio = $this->contrastRatioRgb($painted, $adjacent);
                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: --accent-ring %s painted on %s is'
                            . ' %.2f:1 against adjacent %s — below the 3:1'
                            . ' non-text floor',
                            $id,
                            $tokens['--accent-ring'],
                            $name,
                            $ratio,
                            $adjacentName
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testTextRampIsStrictlyOrderedOnEveryGround(): void
    {
        $chain = ['--text', '--text-muted', '--text-subtle', '--text-faint'];

        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                $previous = null;
                foreach ($chain as $inkKey) {
                    $ratio = $this->contrastRatio($tokens[$inkKey], $ground);
                    if ($previous !== null) {
                        $this->assertGreaterThan(
                            $ratio,
                            $previous,
                            sprintf(
                                'Theme %s: the ramp must descend strictly on %s —'
                                . ' the tiers before it are not more prominent than it',
                                $id,
                                $name
                            )
                        );
                    }

                    $previous = $ratio;
                }
            }
        }
    }

    #[Test]
    public function testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt(): void
    {
        // Boundary law [S-themes-22]: the 3:1 non-text floor either holds
        // or the pair is pinned as stated hairline debt. Both branches
        // assert, so the law cannot go vacuous if a palette re-ramps.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BOUNDARY_ROLES as $role) {
                    $ratio = $this->contrastRatio($tokens[$role], $ground);
                    $documented = self::BOUNDARY_DEBT[$id][$name][$role] ?? null;
                    if ($documented !== null) {
                        $this->assertLessThan(
                            self::NON_TEXT_RATIO,
                            $ratio,
                            sprintf(
                                'Theme %s: the stated hairline debt %s on %s now measures'
                                . ' %.2f:1 — it clears the 3:1 non-text floor, so delete the'
                                . ' BOUNDARY_DEBT row and let the positive law bind',
                                $id,
                                $role,
                                $name,
                                $ratio
                            )
                        );
                        $this->assertEqualsWithDelta(
                            $documented,
                            $ratio,
                            0.02,
                            sprintf(
                                'Theme %s: the documented hairline ratio for %s on %s drifted from %.2f',
                                $id,
                                $role,
                                $name,
                                $documented
                            )
                        );

                        continue;
                    }

                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below '
                            . 'the 3:1 non-text floor and not stated as debt',
                            $id,
                            $role,
                            $tokens[$role],
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testTheBorderTiersFormAStrictLuminanceRamp(): void
    {
        // Tier-collapse guard: a re-ramp that dims --border-strong below
        // --border, or --border below --border-subtle, silences the
        // emphasis scale, so the ORDER is law even while the ratios are
        // stated debt [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $subtle = $this->relativeLuminance($this->parseHex($tokens['--border-subtle']));
            $border = $this->relativeLuminance($this->parseHex($tokens['--border']));
            $strong = $this->relativeLuminance($this->parseHex($tokens['--border-strong']));
            $this->assertLessThan(
                $border,
                $subtle,
                sprintf(
                    'Theme %s: --border-subtle %s is not dimmer than --border %s',
                    $id,
                    $tokens['--border-subtle'],
                    $tokens['--border']
                )
            );
            $this->assertLessThan(
                $strong,
                $border,
                sprintf(
                    'Theme %s: --border %s is not dimmer than --border-strong %s',
                    $id,
                    $tokens['--border'],
                    $tokens['--border-strong']
                )
            );
        }
    }

    #[Test]
    public function testColorBorderMirrorsTheBorderRole(): void
    {
        // The legacy --color-border alias must keep carrying the live
        // hairline hex, so any host still reading the old name gets the
        // exact value the boundary law grades [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $this->assertSame(
                $tokens['--border'],
                $tokens['--color-border'],
                sprintf(
                    'Theme %s: --color-border %s no longer mirrors --border %s',
                    $id,
                    $tokens['--color-border'],
                    $tokens['--border']
                )
            );
        }
    }

    /**
     * S-themes-23 (finding themes-032): the collision law jade proved for
     * --success generalized to every status ink this ember identity can
     * collide with.
     *
     * A status ink at near-equal luminance AND near-equal hue of --accent
     * reads as an accent chip, and contrast alone cannot separate two
     * same-hue lights — jade's N1 criterion (pair contrast >= 1.15 and
     * circular hue separation >= 15 degrees, exemplar 1.168:1 / 21.3°)
     * binds --success/--warning/--error, the warm/green families theme
     * accents in this line rotate through. --info is exempt from the
     * separation axes by measured construction: its 201.8° sky hue sits
     * 174.3° from even this theme's 16° ember accent, so an
     * equal-luminance/same-hue collision is impossible; it is still swept
     * for ground/chip readability like every other role.
     *
     * Roles this theme does not ship are checked against the inherited
     * midnight snapshot above, so the law binds the whole status ramp, not
     * just the overrides — which is how themes-032's un-overridden --error
     * (13.3° gap) gets caught here instead of silently inheriting.
     */
    #[Test]
    public function testStatusInksStayDistinguishableFromTheAccentAndMeetAaOnTheirGrounds(): void
    {
        foreach ($this->themeTokens() as $tokens) {
            $accent = $tokens['--accent'];
            $accentHue = $this->hue($accent);

            foreach (self::STATUS_SEPARATION_ROLES as $role) {
                $ink = $tokens[$role] ?? self::INHERITED_MIDNIGHT_STATUS[$role];

                $pairRatio = $this->contrastRatio($ink, $accent);
                $this->assertGreaterThanOrEqual(
                    self::STATUS_ACCENT_MIN_RATIO,
                    $pairRatio,
                    sprintf(
                        '%s %s vs --accent %s is %.3f:1 — status reads as an accent chip'
                        . ' below the %.2f:1 separation floor (themes-032: the un-cured'
                        . ' #ef5e57 measured 1.156:1 here)',
                        $role,
                        $ink,
                        $accent,
                        $pairRatio,
                        self::STATUS_ACCENT_MIN_RATIO
                    )
                );

                $hueGap = $this->circularHueGap($this->hue($ink), $accentHue);
                $this->assertGreaterThanOrEqual(
                    self::STATUS_ACCENT_MIN_HUE_DEG,
                    $hueGap,
                    sprintf(
                        '%s %s sits %.1f degrees from --accent %s — below the %.0f deg hue'
                        . ' separation floor; the raw-difference law would inflate'
                        . ' wrap-around pairs, the circular gap cannot',
                        $role,
                        $ink,
                        $hueGap,
                        $accent,
                        self::STATUS_ACCENT_MIN_HUE_DEG
                    )
                );
            }

            foreach (self::STATUS_READABILITY_ROLES as $role) {
                $ink = $tokens[$role] ?? self::INHERITED_MIDNIGHT_STATUS[$role];

                foreach ($this->grounds($tokens) as $name => $ground) {
                    $ratio = $this->contrastRatio($ink, $ground);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            '%s %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                            $role,
                            $ink,
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }

                $chipTint = $tokens[$role . '-bg'] ?? self::INHERITED_MIDNIGHT_STATUS_BG[$role . '-bg'];
                $chipAlpha = $this->parseRgba($chipTint);
                foreach (['--bg', '--surface'] as $under) {
                    $chip = $this->toHex($this->compositeOver($chipAlpha, $this->parseHex($tokens[$under])));
                    $ratio = $this->contrastRatio($ink, $chip);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            '%s %s on the %s chip composited over %s (%s) is %.2f:1'
                            . ' — below the 4.5:1 AA floor',
                            $role,
                            $ink,
                            $role . '-bg',
                            $under,
                            $chip,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    /**
     * Effective tokens per theme id: the raw payload with its in-payload
     * extends chain merged (later themes override their base).
     *
     * @return array<string, array<string, string>>
     */
    private function themeTokens(): array
    {
        $raw = [];
        $parents = [];
        foreach ((new ObsidianFlamePlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $clean = [];
            foreach ($tokens as $key => $value) {
                $this->assertIsString($key);
                $this->assertIsString($value);
                $clean[$key] = $value;
            }

            $raw[$id] = $clean;
            $extends = $theme['extends'] ?? null;
            if ($extends !== null) {
                $this->assertIsString($extends);
            }

            $parents[$id] = $extends;
        }

        $effective = [];
        foreach ($raw as $id => $tokens) {
            $parent = $parents[$id];
            if ($parent !== null && isset($raw[$parent])) {
                $tokens = array_merge($raw[$parent], $tokens);
            }

            $effective[$id] = $tokens;
        }

        return $effective;
    }

    /**
     * The seven grounds a token's ratio is measured against, as hex: the raw
     * elevation stack, both glass layers source-over the page background, and
     * the 80% input fill over the page background. Translucent layers are
     * composited exactly as the browser paints them.
     *
     * @param array<string, string> $tokens
     * @return array<string, string>
     */
    private function grounds(array $tokens): array
    {
        $bg = $this->parseHex($tokens['--bg']);
        $surface = $this->parseHex($tokens['--surface']);

        return [
            '--bg' => $tokens['--bg'],
            '--surface' => $tokens['--surface'],
            '--surface-2' => $tokens['--surface-2'],
            '--surface-3' => $tokens['--surface-3'],
            '--surface-glass on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass']), $bg)
            ),
            '--surface-glass-strong on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass-strong']), $bg)
            ),
            'input fill on --bg' => $this->toHex(
                $this->compositeOver([$surface[0], $surface[1], $surface[2], self::INPUT_SURFACE_ALPHA], $bg)
            ),
        ];
    }

    private function isStatedNotPinned(string $id, string $ground, string $inkKey): bool
    {
        return isset(self::STATED_NOT_PINNED[$id][$ground][$inkKey]);
    }

    /**
     * sRGB -> linear-light channels of a #rrggbb hex (the space a colour-
     * vision simulation and CIELAB both live in).
     *
     * @return array{float, float, float}
     */
    private function linearize(string $hex): array
    {
        $out = [];
        foreach ($this->parseHex($hex) as $channel) {
            $srgb = $channel / 255;
            $out[] = $srgb <= 0.04045 ? $srgb / 12.92 : (($srgb + 0.055) / 1.055) ** 2.4;
        }

        /** @var array{float, float, float} $out */
        return $out;
    }

    /**
     * Machado, Oliveira & Fernandes (2009) deuteranopia at severity 1.0,
     * applied in linear light and re-encoded to sRGB — the dichromatic ground
     * a deutan reader sees, which is where the emphasis-vs-body separation is
     * measured (themes-027).
     */
    private function deutanHex(string $hex): string
    {
        [$r, $g, $b] = $this->linearize($hex);
        $matrix = [
            [0.14190, 1.10166, -0.24357],
            [0.06831, 0.95317, -0.02149],
            [-0.01750, 0.08935, 0.92814],
        ];

        $linear = [$r, $g, $b];
        $rgb = [];
        for ($i = 0; $i < 3; $i++) {
            $channel = max(0.0, min(1.0, $matrix[$i][0] * $linear[0] + $matrix[$i][1] * $linear[1]
                + $matrix[$i][2] * $linear[2]));
            $srgb = $channel <= 0.0031308 ? $channel * 12.92 : 1.055 * ($channel ** (1 / 2.4)) - 0.055;
            $rgb[] = (int) round($srgb * 255);
        }

        /** @var array{int, int, int} $rgb */
        return $this->toHex($rgb);
    }

    /**
     * CIE L*a*b* (D65) of a #rrggbb hex. WCAG relative luminance is blind to a
     * hue difference; deltaE is not, which is what the separation law needs.
     *
     * @return array{float, float, float}
     */
    private function cielab(string $hex): array
    {
        [$r, $g, $b] = $this->linearize($hex);
        $f = static function (float $t): float {
            return $t > 0.008856451679 ? $t ** (1 / 3) : (7.787 * $t) + (16 / 116);
        };
        $fx = $f((0.4124564 * $r + 0.3575761 * $g + 0.1804375 * $b) / 0.95047);
        $fy = $f(0.2126729 * $r + 0.7151522 * $g + 0.0721750 * $b);
        $fz = $f((0.0193339 * $r + 0.1191920 * $g + 0.9503041 * $b) / 1.08883);

        return [116.0 * $fy - 16.0, 500.0 * ($fx - $fy), 200.0 * ($fy - $fz)];
    }

    /**
     * CIE76 distance between two L*a*b* triples.
     *
     * @param array{float, float, float} $first
     * @param array{float, float, float} $second
     */
    private function deltaE76(array $first, array $second): float
    {
        return sqrt(
            ($first[0] - $second[0]) ** 2
            + ($first[1] - $second[1]) ** 2
            + ($first[2] - $second[2]) ** 2
        );
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function relativeLuminance(array $rgb): float
    {
        $channels = [];
        foreach ($rgb as $channel) {
            $srgb = $channel / 255;
            $channels[] = $srgb <= 0.04045
                ? $srgb / 12.92
                : ((($srgb + 0.055) / 1.055) ** 2.4);
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    private function contrastRatio(string $hexA, string $hexB): float
    {
        return $this->contrastRatioRgb($this->parseHex($hexA), $this->parseHex($hexB));
    }

    /**
     * @param array{int, int, int} $rgbA
     * @param array{int, int, int} $rgbB
     */
    private function contrastRatioRgb(array $rgbA, array $rgbB): float
    {
        $luminanceA = $this->relativeLuminance($rgbA);
        $luminanceB = $this->relativeLuminance($rgbB);
        $brighter = max($luminanceA, $luminanceB);
        $darker = min($luminanceA, $luminanceB);

        return ($brighter + 0.05) / ($darker + 0.05);
    }

    /**
     * source-over composite of an rgba layer onto an opaque ground.
     *
     * @param array{int, int, int, float} $rgba
     * @param array{int, int, int} $ground
     * @return array{int, int, int}
     */
    private function compositeOver(array $rgba, array $ground): array
    {
        $out = [];
        for ($i = 0; $i < 3; $i++) {
            $out[] = (int) round($rgba[3] * $rgba[$i] + (1 - $rgba[3]) * $ground[$i]);
        }

        /** @var array{int, int, int} $out */
        return $out;
    }

    /**
     * @return array{int, int, int, float}
     */
    private function parseRgba(string $value): array
    {
        $matches = [];
        if (preg_match('/^rgba\((\d{1,3}), (\d{1,3}), (\d{1,3}), (0?\.\d+|1|0)\)$/', $value, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal rgba(r, g, b, a), got '$value'");
        }

        return [(int) $matches[1], (int) $matches[2], (int) $matches[3], (float) $matches[4]];
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function toHex(array $rgb): string
    {
        return sprintf('#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }

    /**
     * @return array{int, int, int}
     */
    private function parseHex(string $hex): array
    {
        $matches = [];
        if (preg_match('/^#([0-9a-fA-F]{2})([0-9a-fA-F]{2})([0-9a-fA-F]{2})$/', $hex, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal #rrggbb, got '$hex'");
        }

        return [(int) hexdec($matches[1]), (int) hexdec($matches[2]), (int) hexdec($matches[3])];
    }

    /**
     * Shortest arc between two hue angles — hues live on a circle, so a
     * 353-degree crimson and a 16-degree ember are 23 degrees apart, never
     * the 337 the raw difference reports.
     */
    private function circularHueGap(float $first, float $second): float
    {
        $raw = abs($first - $second);

        return min($raw, 360.0 - $raw);
    }

    /**
     * HSL hue in degrees of a #rrggbb hex — the perceptual partner to the
     * WCAG luminance math, used by the status separation law (contrast alone
     * cannot separate two same-hue lights of similar luminance).
     */
    private function hue(string $hex): float
    {
        [$r, $g, $b] = $this->parseHex($hex);
        $rn = $r / 255;
        $gn = $g / 255;
        $bn = $b / 255;
        $max = max($rn, $gn, $bn);
        $min = min($rn, $gn, $bn);
        $delta = $max - $min;
        if ($delta == 0.0) {
            return 0.0;
        }

        $hue = match (true) {
            $max === $rn => 60.0 * fmod((($gn - $bn) / $delta), 6.0),
            $max === $gn => 60.0 * ((($bn - $rn) / $delta) + 2.0),
            default => 60.0 * ((($rn - $gn) / $delta) + 4.0),
        };

        return $hue < 0.0 ? $hue + 360.0 : $hue;
    }
}
