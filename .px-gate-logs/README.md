# PHP 8.5 wave gate logs — workspace mirror

The php85-upgrade wave (owner ruling 2026-12-27) left this repo's gate logs
under `/tmp/px-85-phlix-plugin-obsidian-flame-theme/` and told the review
panel to read them — but the panel's tool grant (Read/Grep/Glob + git read
commands + `ls`) is workspace-confined and cannot open files under `/tmp`, so
the 8.3-green and 8.5-green claims were unverifiable from the repo (findings
`wave-no-commit`, diff_skeptic, and the matrix_skeptic twin of spectral-dusk's
finding M1). This directory is the repo-side cure: a mirror of those logs
inside the workspace so the panel can verify both claims directly.

The mirrored `.log` files are deliberately **not committed** — the `*.log`
rule added to `.gitignore` by this cure (matching the family convention at
`phlix-plugin-spectral-dusk-theme/.gitignore:34`) keeps them out of git, so
the tree stays clean. Only this README is tracked. Canonical copies remain in
place at `/tmp/px-85-phlix-plugin-obsidian-flame-theme/` (wave run) and
`/tmp/px-85-cure-obsidian-flame-theme/` (cure re-run), per wave law 10.

## Contents

| File(s) | Provenance |
| --- | --- |
| `composer-install-8{3,5}.log`, `tests8{3,5}.log`, `phpstan8{3,5}.log`, `phpcs8{3,5}.log`, `platform-reqs-85.log` | Upgrade-lane gate run of 2026-12-27 19:47 on tip `83dac89` (the wave's original evidence, names as landed in `/tmp`). |
| `cure-*.log` | Cure-lane re-run of the full battery on both legs, 2026-12-27 19:55, at the same clean tip `83dac89` — composer install, check-platform-reqs, PHPUnit, PHPStan, PHPCS — reproduces the wave results independently. |

Both runs are green on both runtimes: PHPUnit 12.5.50 **61 tests / 1996
assertions, OK** on PHP 8.3.38 and on PHP 8.5.14; PHPStan (level per
`phpstan.neon`) `[OK] No errors` on both; PHPCS exit 0 on both (output is the
timing line only — zero violations); `composer install` from the committed
lock a no-op on both; `composer check-platform-reqs` all-success on both,
including under PHP 8.5.14.

Note on log-size asymmetry: `phpstan83.log` (490 B) is larger than
`phpstan85.log` (83 B) solely because the 8.3 log carries an
environment-only `phpstan_turbo` extension-version NOTE — the accelerator
stays inactive on that runtime and analysis is unaffected — above the same
`[OK] No errors` both legs print. Size difference is not an error difference.

## Refreshing

After any future wave/cure gate run:

    cp /tmp/px-85-phlix-plugin-obsidian-flame-theme/*.log .px-gate-logs/
    cp /tmp/px-85-cure-obsidian-flame-theme/*.log .px-gate-logs/
