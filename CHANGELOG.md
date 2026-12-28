# Changelog — phlix-plugin-obsidian-flame-theme

Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow
Semantic Versioning. `plugin.json`'s `version` is the shipped marker. This file
was created on 2026-12-02 by the S-themes-12 theme-family convention step — the
sample theme is the reference holder of this history surface — so every later
change in this repo has a readable home beyond the git log.

## [Unreleased]
### obsidian85 — PHP 8.5 compatibility wave: verified, no code change needed (2026-12-27)

Owner ruling 2026-12-27 put every phlix repo through a PHP 8.5 compatibility
wave. The audit outcome for this plugin is **already compatible**:
`composer.json` declares `"php": ">=8.3"` with an open ceiling and no
`config.platform` pin, the committed lock's platform clause is `php >=8.3`
(`composer validate` passes), and `.github/workflows/test.yml` has carried the
8.5 matrix leg since before the wave (file last touched at `74b5ed1`,
2026-12-10) — so no constraint or source edit was required. But the wave owes
a record tying the green gates to a change, and the lane's original evidence
lived only under `/tmp/px-85-phlix-plugin-obsidian-flame-theme/`, unreadable
to the review panel's workspace-confined grant (findings `wave-no-commit`,
diff_skeptic, and the matrix_skeptic twin of spectral-dusk's M1: "the lane ran
green gates but left no artifact tying them to a change"). This entry plus the
tracked `.px-gate-logs/README.md` mirror are that record.

Full gate battery re-run on both runtimes at tip `83dac89` (logs under
`/tmp/px-85-cure-obsidian-flame-theme/`, mirrored untracked into
`.px-gate-logs/` under the `*.log` rule added to `.gitignore` by the same
cure, family convention): `composer install` from the committed lock a no-op
and `composer check-platform-reqs` all-success under PHP 8.5.14; PHPUnit
12.5.50 **61 tests / 1996 assertions OK** on both 8.3.38 and 8.5.14; PHPStan
`[OK] No errors` on both (the 8.3 log additionally carries an environment-only
`phpstan_turbo` extension-version NOTE — the accelerator stays inactive and
analysis is unaffected, which explains the log-size asymmetry the review
flagged); PHPCS exit 0 on both. Reproduces the wave lane's 19:47 results
independently.

### S-themes-008 — Error re-ink finished in the alias; --accent-text separated from --text; --accent-active debt retired (2026-12-24)

Findings themes-027 and themes-037 (obsidian rows). (1) The themes-032 re-ink
was half-shipped: `--error` moved to #ef5365 but the live legacy alias
`--color-error` stayed unset, and the host flattens payloads
(phlix-server `BuiltInThemes` :52-66 — `var()` following is lost; the
`ThemeSourceRegistry::resolveTokens` wire map merges literals), so
phlix-ui's fallback-less reads (ParentalControlsPage.vue:968/:1116) still
painted midnight's #ef5e57 beside the ember accent. The seventh alias now
ships mirrored byte-exactly; `LEGACY_ALIAS_PAIRS` and the exact-set law
(`testTheShippedAliasSetIsExactlyTheRatifiedSix` → `...Seven`) follow.
(2) `--accent-text` #ffe4d6 cleared AA on every ground yet sat 1.02:1 from
`--text` #f0ebe4 — deltaE76 9.1 raw, ~10.4 under a deuteranopia projection:
one lightness separated only by a hue the projection partly collapses.
Re-inked to #ffc299: deltaE76 31.6 raw / 24.1 under the Machado (2009)
severity-1.0 deutan matrix the new twin law applies (floor 20, asserted on
both the simulated and the raw pair), AA kept on every ground with its
tightest pair 10.04:1 on `--surface-3`. (3) The `--accent-active` #e05520
4.11:1 `STATED_NOT_PINNED` debt row is retired by the background-only
evidence the finding names: the token's sole consumer is
phlix-ui/src/components/ui/Button.vue:147, the pressed solid button's
`background`, so `testAccentActiveIsGradedAsAButtonFillWithItsForegroundHyp
otheticalPinned` grades the pair the eye actually sees (`--text-on-accent`
on the fill, 5.25:1), pins the ramp's strict dark-to-light order, and keeps
the 4.11 hypothetical as a 0.02 tripwire — a lift that would clear the
foreground floor reddens that test and sends the ink back into the sweep as
positive law. No silent carry-over. `TOKEN_COUNTS` re-pinned 31 → 32 from
the measured red (goldens red-first: the new laws failed before the palette
moved).

### S-themes-23 — Status-vs-accent parity law; --error re-inked off the ember collision (2026-12-10)

Owner ruling option A (cure the values). Finding themes-032 named this theme's
inherited --error #ef5e57: 13.3 degrees of hue from the ember accent #ff6b35
at 1.156:1 — inside the collision cone jade's N1 law defines (a status ink at
near-equal hue and comparable luminance of --accent reads as an accent chip).
The payload now ships --error #ef5365 and its matching 0.16 chip tint: the
crimson travel stays in the red family (9.7 degrees further from midnight's
salmon, Y 0.2704 -> 0.2548) and measures 1.215:1 / 23.0 degrees against the
floor pair 1.15:1 / 15 degrees with the margin rule (achieved >= floor +
0.10 x (achieved - collision): ratio target 1.1494, gap target 15.19 — both
cleared); AA holds on all seven grounds (tightest 4.56 on --surface-3) and on
the chip (5.00 over --bg, 4.65 over --surface). tests/TokenContrastTest.php
gains the generalized status law (pair contrast + circular hue gap on
--success/--warning/--error, effective-ink resolution against a stated-not-
pinned midnight snapshot, and the four-role ground/chip AA sweep; --info is
readability-only by measured construction — 174.3 degrees from the accent,
collision impossible), plus the hue()/circularHueGap() helpers ported from
jade's twin. TOKEN_COUNTS re-pinned 29 -> 31 from the measured red. README:
Status Colors section added; the "status tokens are inherited whole" alias
prose updated to the re-inked truth. The shipped --color-text-secondary
override [S-themes-03] is untouched.

### S-themes-19 — Dead-alias law, README palette drift guard, lifecycle standard (2026-12-10)

Family test laws ported per S-themes-19. (1) Dead colour-alias law — shipped
payloads must never set the ten alias tokens no shipped SPA rule reads (S228
origin; the S-themes-11 re-census of 2026-12-02 at phlix-ui 14eb7ca8 split the
original thirteen into ten dead and three re-livened; finding phlix-themes-024).
Repos whose suites already carry an equivalent or broader law (sample's
thirteen-name list, obsidian-flame's exact-set alias pin) keep it. (2) A
README-to-payload palette drift guard now re-checks every table and bullet hex
citation in this README against providedThemes(), with theme-id and alias arms
and an anti-vacuity floor pin (finding phlix-themes-025). (3) Lifecycle
standard — subscribedEvents() is pinned with a strict empty-array comparison,
and the remaining always-true assertion sites were replaced with real
postconditions (zero-container-interaction doubles plus state pins). Test-only;
zero token-value moves (colour values are owner-gated).


### S-themes-09 — test.yml checkout refs pinned to full SHAs (2026-12-10)

The two `actions/checkout` refs in .github/workflows/test.yml floated on the
mutable `@v7` tag; both now carry the estate canonical full-SHA pin
`3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1`, matching the six sibling
theme repos already pinned. Zero behavior change; workflow-only diff.

### S-themes-08 — obsidian-flame theme
Test-only: unified the family contrast template. tests/TokenContrastTest.php now binds the
WCAG AA laws on the seven shipped grounds (four raw surfaces + --surface-glass over --bg +
--surface-glass-strong over --bg + input fill --surface@0.8 over --bg), iterates every theme
in providedThemes() via foreach (indexing removed), pins the per-theme token census with
assertCount, and carries the stated-not-pinned carve-out table with an anti-vacuity floor pin.
Corrected the false 'family reference' provenance; added the reconciliation line naming
phlix-tokens src/css/colors.css and phlix-ui src/tokens/contrast.test.ts as co-authorities.
Zero token-value moves (colors are owner-gated; none changed).

Cross-adjacency cohort disclosure: off-diagonal ring-vs-adjacent combinations dip to 2.72:1 at shipped alphas, so the same-ground law binds; disclosed in the file header, not pinned. Carve-outs: --text-faint 4.14 and --accent-active 4.11 on --surface-3.

#### fix1 ([S-themes-08-r1] MAJOR cure — test-file docblock wording only)
Re-scoped the carve-out justification to truth: the command-palette placeholder pair
(--text-faint on --surface-2, painted today by phlix-ui src/components/CommandPalette.vue)
is recorded as a KNOWINGLY-SUB-AA painted pair at an owner-frozen value — debt pending the
owner-side token lift — not as an unreachable pair; never-painted rows (raw --surface-3,
pressed-background --accent-active, --text-subtle on --surface-3) keep their original
justification. This palette ships no s2-faint row, so no inline painted-pair mark exists here. Zero token-value moves, zero src hunks,
zero assertion churn (targeted suite counts byte-identical to carrier-era); anti-vacuity
floor pin now reddens if a future owner lift ever clears the pair, forcing the row to be
re-bound. The corrected wording is identical within the ten table-bearing
TokenContrastTest.php headers; void-bloom ships an honest no-carve-out variant.

#### fix2 ([S-themes-08-r2] MINOR-1 forward-fix — bank prose only, zero repo commits)
Bank overclaims cured per verdict prescription: (1) the inline-mark statement is now scoped
truthfully — present only in the four banks whose repos carry the s2-faint row and its inline
mark (jade 4.23, mystic-jade 4.09, phantom-violet 4.41, sample 4.17); the six mark-less
table-bearing banks state that this palette ships no s2-faint row and no inline mark.
(2) The family-wide claim now reads "identical within the ten table-bearing
TokenContrastTest.php headers; void-bloom ships an honest no-carve-out variant".
(3) void-bloom's re-bound clause replaced with "nothing to re-bind here: the palette ships
no carve-out rows at all". Repo files untouched this round: verdict PASS(a)-(f) attests the
fix1 headers honest (CommandPalette.vue :362/:383/:390-391 re-verified at phlix-ui
f07d5abb; grep 'never paints' = 0 in all 11). The fix2 brief's claimed repo-side
targets ("never bound in any ui template" clause, canvas-alias/golden figures 4.29/3.21/2.81,
census-overclaim sentence) grep 0 across all eleven fix1-tip tests/TokenContrastTest.php
files — premises absent, so no header rewrite was owed; landing state for all 11 repos
remains the fix1 shas.

### S-themes-22 — obsidian-flame theme
Boundary (non-text) contrast fold for card S-themes-22 / finding phlix-themes-031 (Low):
WCAG 1.4.11's 3:1 floor for the painted boundary roles is bound as law WITHOUT any token
value move — palette value lifts are owner-gated (themes-03 posture), so the measured hairline
posture is pinned as explicit debt with a drift tripwire. --border 1.02..1.31, --border-strong 1.32..1.69.

tests/TokenContrastTest.php (+127): header gains BOUNDARY_ROLES (--border, --border-strong)
and BOUNDARY_DEBT, the per-theme/per-ground measured hairline table (14 rows at 2dp, every
role x ground pair reproducing the template's own contrast math), plus three methods:
- testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt: each pair either meets 3:1 or its
  documented ratio holds within +/-0.02; a lift that clears a floor reddens the row and forces its
  retirement into the positive law (both branches assert, so the law is never vacuous).
- testTheBorderTiersFormAStrictLuminanceRamp: --border-subtle < --border < --border-strong strictly
  by relative luminance, per theme (the sample idiom, now family-wide).
- testColorBorderMirrorsTheBorderRole: --color-border string-equals --border for every theme id.

src/ObsidianFlamePlugin: the bare border-group comment is replaced by the hairline-posture docblock
(measured ranges, 1.4.11 pending-owner state, tripwire pointer) (+13/-1); no hex moves.

README.md (+22): new boundary-contrast posture section — border hexes, measured ranges, and the
where-the-host-paints-it pointer: phlix-ui paints var(--border-strong) at 68 seats across 49 files at phlix-ui f07d5abb23f6
(MediaCard, UserMenu, AuthCard among them) while phlix-ui src/tokens/contrast.test.ts designates
--border* decorative and untested; this theme-side law now owns that floor in the PHP twin.

Measured: TokenContrastTest OK (13 tests, 924 assertions); phpcs PSR12 0 errors on touched files; phpstan
phpstan.neon 'No errors' (rc=0); php -l clean; README border hexes set-checked against shipped
src values (all pass). Mutation probe (arctic carrier): a temporary large --border-strong lift reddened the
debt-RETIREMENT assert, and small drift beyond +/-0.02 reddens the drift tripwire (M2),
each exactly as designed, then reverted. Zero token-value moves; zero new wire
surface; owner lift path = BOUNDARY_DEBT retirement, already wired.

## [1.0.0] — 2026-08-07 (`9ee7d56`), tagged 2026-11-02

### Added
- Initial release: Obsidian Flame theme plugin (`9ee7d56`, 2026-08-07), built on the estate's
  reference `ui-theme` plugin shape (`ThemeSourceInterface`).
- The annotated `v1.0.0` tag was cut in the 2026-11-02 estate theme-tag wave,
  peeling to `86cc704` (repo tip at tag time, 2026-10-30). The phlix-plugins catalog
  release entry tracks that tag; everything between `9ee7d56` and the tag is
  recorded in the git log.
