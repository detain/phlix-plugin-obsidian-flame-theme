<?php

declare(strict_types=1);

namespace Phlix\ObsidianFlame\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\CoversClass;
use Phlix\ObsidianFlame\ObsidianFlamePlugin;
use Phlix\Theming\ThemeTokenAllowlist;

#[CoversClass(ObsidianFlamePlugin::class)]
final class ObsidianFlamePluginTest extends TestCase
{
    /**
     * Theme ids the host reserves for its own built-ins. A plugin claiming
     * one would silently replace a shipped theme, and the host's validator
     * rejects it — mirrored here so the mistake is caught before install.
     *
     * @var list<string>
     */
    private const RESERVED_IDS = ['nocturne', 'daylight', 'midnight'];

    /**
     * The ratified legacy alias pairs: each shipped `--color-*` alias and
     * the modern token it must mirror. Flattening loses CSS's var()
     * following (the server BuiltInThemes law), so a palette edit moves both
     * halves together — the mirror test fails the moment one half drifts.
     *
     * @var array<string, string> alias token => semantic token
     */
    private const LEGACY_ALIAS_PAIRS = [
        '--color-bg' => '--bg',
        '--color-surface' => '--surface',
        '--color-text' => '--text',
        '--color-text-secondary' => '--text-muted',
        '--color-text-muted' => '--text-muted',
        '--color-border' => '--border',
        '--color-error' => '--error',
    ];

    private ObsidianFlamePlugin $plugin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->plugin = new ObsidianFlamePlugin();
    }

    #[Test]
    public function testImplementsLifecycleInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Shared\Plugin\LifecycleInterface::class, $this->plugin);
    }

    #[Test]
    public function testImplementsThemeSourceInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Theming\ThemeSourceInterface::class, $this->plugin);
    }

    #[Test]
    public function testThemeSourceNameReturnsCorrectValue(): void
    {
        $this->assertSame('obsidian-flame', $this->plugin->themeSourceName());
    }

    /**
     * The token map of the shipped payload, narrowed at RUNTIME rather than
     * by a docblock cast — the shape claim is what this suite checks, so
     * asserting it is the point, not overhead. The narrowing also keeps the
     * file honest under phpstan level 9 (tests are in the analysed corpus).
     *
     * @return array<string, string>
     */
    private function tokensOfFirstPayload(): array
    {
        $themes = $this->plugin->providedThemes();
        $this->assertNotEmpty($themes, 'Plugin must provide at least one theme.');

        $tokens = $themes[0]['tokens'] ?? null;
        $this->assertIsArray($tokens, 'The payload must carry a tokens map.');

        $narrowed = [];
        foreach ($tokens as $key => $value) {
            $this->assertIsString($key, 'A token name must be a string.');
            $this->assertIsString($value, "Token {$key} must have a string value.");
            $narrowed[$key] = $value;
        }

        return $narrowed;
    }

    #[Test]
    public function testProvidedThemesReturnsExpectedStructure(): void
    {
        $themes = $this->plugin->providedThemes();

        $this->assertNotEmpty($themes, 'Plugin must provide at least one theme');

        $theme = $themes[0];
        $this->assertSame('obsidian-flame', $theme['id']);
        $this->assertSame('Obsidian Flame', $theme['name']);
        $this->assertTrue($theme['dark']);
        $this->assertSame('midnight', $theme['extends']);
        $this->assertArrayHasKey('tokens', $theme);
    }

    public function testAllTokensAreValidCssValues(): void
    {
        $tokens = $this->tokensOfShippedTheme();

        foreach ($tokens as $token => $value) {
            $this->assertIsString($value, "Token {$token} must have a string value");
            $this->assertNotEmpty($value, "Token {$token} must not be empty");
            // Verify NO var() references - all values must be literal CSS values
            $this->assertStringNotContainsString('var(', $value, "Token {$token} must not contain var() references");
            $this->assertStringNotContainsString('url(', $value, "Token {$token} must not contain url() references");
            // The host grammar, not a substring denylist: ThemeTokenValidator
            // fails the ENTIRE enable on any value outside these narrow
            // productions, so the palette must live inside them. The mirror
            // underneath is the CI fallback; the agreement test binds it to
            // the real validator wherever the host is reachable.
            $this->assertTrue(
                self::hostGrammarAccepts($value),
                sprintf(
                    'Token "%s" value "%s" does not match the host grammar '
                    . '(#hex, rgb()/rgba()/hsl()/hsla() comma/slash-separated numerics, '
                    . 'bare number, px scalar, transparent, currentColor; <=%d chars).',
                    (string) $token,
                    $value,
                    self::MAX_VALUE_LENGTH
                )
            );
        }
    }

    #[Test]
    public function testGrammarMirrorCarriesTeethOnTheKnownEscapeForms(): void
    {
        // Negative legs pinned against the mirror itself: if the regex is
        // ever loosened, this test reddens before the palette can ship an
        // enable-killing value green (the space-separated rgb() form is the
        // exact value class the weak substring-denylist test let through).
        foreach (self::grammarRejections() as $rejected) {
            $this->assertFalse(
                self::hostGrammarAccepts($rejected),
                sprintf('Grammar mirror must reject "%s" exactly as the host does', $rejected)
            );
        }
    }

    #[Test]
    public function testGrammarMirrorAgreesWithTheHostValidatorWhereReachable(): void
    {
        // The value grammar still lives as a local mirror because the host
        // validator is not self-contained (its parse/read paths reference
        // server value classes), so a whole-file stub could not carry the
        // family parity law. What the mirror must never do is drift SILENTLY:
        // wherever the real ThemeTokenValidator is reachable — every estate
        // run, and any server-context checkout — both verdicts are compared
        // value by value, in both directions. On drift this reddens exactly
        // like the table parity pin above.
        $isSafeValue = $this->hostValidatorIsSafeValue();

        if ($isSafeValue === null) {
            $this->markTestSkipped(
                'Host ThemeTokenValidator not reachable from this checkout (isolated CI); '
                . 'the mirror and its known-escape teeth test remain in force here, and '
                . 'estate runs execute this agreement leg every time.'
            );
        }

        $acceptedForms = [
            '#fff',
            '#08070a',
            '#ffffffff',
            'rgb(255, 255, 255)',
            'rgba(120, 190, 255, 0.95)',
            'hsl(180, 50%, 45%)',
            'hsla(180, 50%, 45%, 0.5)',
            '0.05',
            '.5',
            '-0.2',
            '4px',
            'transparent',
            'currentColor',
        ];

        $probes = self::grammarRejections();
        foreach ($this->tokensOfShippedTheme() as $value) {
            if (is_string($value)) {
                $probes[] = $value;
            }
        }
        foreach ($acceptedForms as $accepted) {
            $probes[] = $accepted;
        }

        // Grammar-boundary probes: the fixed accepted/rejected sets above
        // only convict drift that flips a value they ALREADY contain, so the
        // corpus is anchored on the grammar boundaries themselves. The two
        // length probes derive from the mirror's OWN cap constant, which puts
        // a convicting value through the comparison under cap drift in EITHER
        // direction by construction (widened: the MAX_VALUE_LENGTH repeat is
        // too long for the host; narrowed: it becomes the host's boundary the
        // mirror now refuses). The rest sit just outside each accepted window
        // (1- and 2-argument colour functions, 2/5/7-digit hex), catching a
        // loosened argument quantifier or a widened hex alternative.
        foreach (
            [
            str_repeat('0', self::MAX_VALUE_LENGTH),
            str_repeat('0', self::MAX_VALUE_LENGTH - 1),
            'rgb(1,2)',
            'rgb(1)',
            '#ff',
            '#fffff',
            '#fffffff',
            ] as $boundaryProbe
        ) {
            $probes[] = $boundaryProbe;
        }

        foreach ($probes as $probe) {
            $hostVerdict = $isSafeValue($probe);
            $this->assertSame(
                $hostVerdict,
                self::hostGrammarAccepts($probe),
                sprintf(
                    'Grammar mirror and ThemeTokenValidator::isSafeValue() disagree on "%s"',
                    $probe
                )
            );
        }
    }
    #[Test]
    public function testOnEnableDoesNotThrow(): void
    {
        $container = $this->createStub(\Psr\Container\ContainerInterface::class);

        $this->plugin->onEnable($container);
        $this->expectNotToPerformAssertions();
    }

    #[Test]
    public function testOnDisableDoesNotThrow(): void
    {
        $this->plugin->onDisable();
        $this->expectNotToPerformAssertions();
    }

    #[Test]
    public function testSubscribedEventsReturnsEmptyArray(): void
    {
        $events = $this->plugin->subscribedEvents();
        // Family standard [S-themes-19]: the empty map is pinned EXACTLY.
        $this->assertSame([], $events);
    }

    /**
     * The manifest as it ships, through PHP's own JSON parser.
     *
     * @return array<string, mixed>
     */
    private function manifest(): array
    {
        $json = file_get_contents(__DIR__ . '/../plugin.json');
        $this->assertIsString($json, 'plugin.json must be readable.');

        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($decoded);

        /** @var array<string, mixed> $decoded */
        return $decoded;
    }

    #[Test]
    public function testTheManifestDeclaresAUiThemePointingAtTheShippedClass(): void
    {
        $manifest = $this->manifest();

        $this->assertSame('phlix-plugin-obsidian-flame-theme', $manifest['name']);
        $this->assertSame('ui-theme', $manifest['type']);
        $this->assertSame(ObsidianFlamePlugin::class, $manifest['entry']);
        $this->assertSame([], $manifest['events']);
        $this->assertNull($manifest['signature']);
        // The theme-source capability arm landed in 0.44.0; declaring anything
        // lower would let the plugin install onto a server that cannot register
        // it, where it would appear enabled and contribute nothing.
        $this->assertSame('0.44.0', $manifest['phlix_min_server_version']);
    }

    #[Test]
    public function testTheManifestEntryClassActuallyExistsAndIsAutoloadable(): void
    {
        $manifest = $this->manifest();
        $this->assertIsString($manifest['entry']);
        /** @var class-string $entry */
        $entry = $manifest['entry'];

        // Resolved through the composer autoloader, i.e. exactly how the host
        // finds it after `composer install` inside var/plugins/<name>/.
        $this->assertTrue(class_exists($entry), "Manifest entry class {$entry} must be autoloadable.");
    }

    #[Test]
    public function testThemeIdsAreUniqueSlugsAndNeverClaimABuiltIn(): void
    {
        $ids = [];
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = $payload['id'] ?? null;
            $this->assertIsString($id, 'Every payload must carry a string id.');
            $ids[] = $id;
        }

        $this->assertSame($ids, array_values(array_unique($ids)));
        foreach ($ids as $id) {
            // The host validates the id with this shape and rejects the
            // built-in names outright; either mistake fails enable on the
            // host while local CI would stay green without this pin.
            $this->assertMatchesRegularExpression('/^[a-z0-9](?:[a-z0-9-]{0,62}[a-z0-9])?\z/', $id);
            $this->assertNotContains($id, self::RESERVED_IDS, "Theme id {$id} is reserved by the host.");
        }
    }

    #[Test]
    public function testEveryPayloadUsesOnlyTheFiveKeysTheHostAccepts(): void
    {
        foreach ($this->plugin->providedThemes() as $payload) {
            $this->assertSame(
                ['id', 'name', 'dark', 'extends', 'tokens'],
                array_keys($payload),
                'The host rejects an unknown payload key outright.'
            );
            $this->assertIsBool($payload['dark'], '"dark" is checked with is_bool(); 1 or "true" is refused.');
            $this->assertIsString($payload['name']);
            $this->assertIsArray($payload['tokens']);
        }
    }

    #[Test]
    public function testLegacyColorAliasesMirrorTheirSemanticCounterparts(): void
    {
        $tokens = $this->tokensOfFirstPayload();

        foreach (self::LEGACY_ALIAS_PAIRS as $alias => $semantic) {
            $this->assertArrayHasKey($alias, $tokens, "Legacy alias {$alias} must ship.");
            $this->assertArrayHasKey($semantic, $tokens, "Semantic token {$semantic} must ship.");
            $this->assertSame(
                $tokens[$semantic],
                $tokens[$alias],
                "Legacy alias {$alias} drifted from {$semantic}: flattening loses var() following, "
                    . 'so a palette edit must move both halves of the pair together.'
            );
        }
    }

    #[Test]
    public function testTheShippedAliasSetIsExactlyTheRatifiedSeven(): void
    {
        $aliases = array_values(array_filter(
            array_keys($this->tokensOfFirstPayload()),
            static fn (string $token): bool => str_starts_with($token, '--color-')
        ));

        // The 12 zero-consumer aliases stay omitted on purpose — the reviewed
        // family canon (sample DEAD_ALIASES) forbids re-inflating the payload,
        // and W-min139 -07 was DISPROVED on exactly that canon. A further
        // --color-* key is only legitimate together with a measured consumer:
        // --color-text-secondary became the sixth on exactly that licence —
        // the ui reads it fallback-less (SyncPlayPage, ParentalControlsPage,
        // UpdateAvailableBanner), and left unset it inherited midnight's
        // #a99d8c instead of this theme's muted ink. --color-error is the
        // seventh on the same licence [S-themes-008, finding themes-027]:
        // ParentalControlsPage.vue:968/:1116 read it fallback-less, and the
        // host's flattening law (phlix-server src/Theming/BuiltInThemes.php
        // :52-66) makes the midnight block's resolved literal (#ef5e57 at
        // :306) an INDEPENDENT value, not one that follows an --error override
        // — so the S-themes-23 re-ink left the live alias path painting the
        // base red beside the ember accent until now.
        $this->assertSame(array_keys(self::LEGACY_ALIAS_PAIRS), $aliases);
    }

    /** Longest accepted token value — the server's MAX_VALUE_LENGTH. */
    private const MAX_VALUE_LENGTH = 128;

    /** Bare colour keywords accepted by the host, compared lowercased. */
    private const HOST_VALUE_KEYWORDS = ['transparent', 'currentcolor'];

    /** `#rgb`, `#rgba`, `#rrggbb`, `#rrggbbaa` — the server's HEX_PATTERN. */
    private const HEX_PATTERN =
        '/^#(?:[0-9A-Fa-f]{3}|[0-9A-Fa-f]{4}|[0-9A-Fa-f]{6}|[0-9A-Fa-f]{8})\z/';

    /** A bare number (`0`, `0.05`, `.5`, `-0.2`) — the server's NUMBER_PATTERN. */
    private const NUMBER_PATTERN = '/^[+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)\z/';

    /** A px scalar (`4px`, `0px`, `.5px`) — the server's PX_PATTERN. */
    private const PX_PATTERN = '/^[+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?i:px)\z/';

    /** @var list<string>|null Memoised host-authoritative allowlist names. */
    private static ?array $tokenAllowlist = null;

    /** Which door the load came through, for the provenance pin. */
    private static string $tokenAllowlistProvenance = '';

    /**
     * Stamp of the host allowlist key set this repo's stub was ported from
     * [S-themes-002]: sha256 over the sorted token names (one per line),
     * plus the host file's last-commit date. A future host addition flips
     * the hash leg and reddens `testTheAllowlistStampPinsTheKeySet` — an
     * ordinary failing test naming the re-port duty — instead of throwing
     * at bootstrap load and ERRORing the whole suite.
     */
    private const TOKEN_STAMP_HASH =
        'd826aebf10de6e4acfb88307407a14f8a1704694aaf3baed1054626f677a3956';

    /** Host commit date (YYYY-MM-DD) of ThemeTokenAllowlist.php at that port. */
    private const TOKEN_STAMP_HOST_DATE = '2026-12-12';

    public function testEveryTokenNameIsOnTheHostAllowlist(): void
    {
        $tokens = $this->tokensOfShippedTheme();
        $allowlist = self::tokenAllowlist();

        foreach ($tokens as $token => $value) {
            $this->assertContains(
                (string) $token,
                $allowlist,
                sprintf(
                    'Token "%s" is not on the host allowlist (loaded via: %s); '
                    . 'ThemeSourceRegistry::register() matches keys against the exact, '
                    . 'case-sensitive set with in_array(..., true), so this name would '
                    . 'hard-fail the whole theme enable.',
                    (string) $token,
                    self::$tokenAllowlistProvenance
                )
            );
        }
    }

    #[Test]
    public function testTheAllowlistIsHostDerivedWithProvenance(): void
    {
        // The transcription cure is only real if the load is honest: the
        // names must come from a named authority door, and what comes out
        // the other side must still look like the host's custom-property
        // vocabulary. (Membership itself is pinned per-token above; the
        // stub-vs-host byte law is its own test now, next door —
        // S-themes-002 retired the throw-at-load pin.)
        $allowlist = self::tokenAllowlist();

        $this->assertNotEmpty(
            self::$tokenAllowlistProvenance,
            'The allowlist load must record which authority it used'
        );
        $this->assertContains(
            '--accent',
            $allowlist,
            'Sanity anchor: every host-era allowlist carries --accent; its '
            . 'absence means the resolution loaded the wrong thing entirely.'
        );

        foreach ($allowlist as $name) {
            $this->assertStringStartsWith(
                '--',
                $name,
                'Host token names are CSS custom properties; a name without '
                . 'the -- prefix means the allowlist source is corrupt'
            );
        }
    }

    public function testTheAllowlistStampPinsTheKeySet(): void
    {
        // [S-themes-002] The key-set assertion the bootstrap used to throw
        // at load is an executable test pinned by a stamp: sha256 over the
        // sorted names of whatever the ladder loaded (host names wherever
        // the host is reachable, stub names in isolated CI) plus the host
        // file's commit date. A host addition or removal flips the hash
        // leg; a moved host file flips the date leg wherever git can read
        // it. Either way this reddens as a normal failing test that names
        // the re-port duty — stub, sibling repos, and both stamp constants
        // move together.
        $names = self::tokenAllowlist();
        sort($names);

        $this->assertSame(
            self::TOKEN_STAMP_HASH,
            hash('sha256', implode("\n", $names)),
            'Dev-stub stamp drift: the token-name set no longer matches '
            . 'the host key set ported at ' . self::TOKEN_STAMP_HOST_DATE
            . '. Re-port dev-stubs/ThemeTokenAllowlist.php from the host '
            . 'tip (phlix-server src/Theming/ThemeTokenAllowlist.php), '
            . 're-sync the stub in every theme plugin repo in the family '
            . '(S-themes-13 law), and bump TOKEN_STAMP_HASH and '
            . 'TOKEN_STAMP_HOST_DATE here to the new host set.'
        );

        $hostFile = self::hostTokenAllowlistFile();
        $hostDate = $hostFile === null ? null : self::hostFileCommitDate($hostFile);

        if ($hostDate !== null) {
            $this->assertSame(
                self::TOKEN_STAMP_HOST_DATE,
                $hostDate,
                'The host ThemeTokenAllowlist.php has moved past the stamp '
                . '(file ' . $hostFile . ', commit date ' . $hostDate . '), '
                . 'while the name set still matches — re-check the port '
                . 'against the host tip, confirm the stub is still faithful '
                . '(comment-only host edits are expected and travel '
                . 'nowhere), and bump TOKEN_STAMP_HOST_DATE here.'
            );
        }
    }

    #[Test]
    public function testTheTokenStubIsCommentStrippedIdenticalToTheHost(): void
    {
        // The comparison the bootstrap used to throw at load (which ERRORed
        // every test in the suite before any assertion could name the
        // cause) is a test now. It is a pure text check, so it runs without
        // loading stub and host into one process. Where the host is not
        // reachable (isolated CI) the stamp test above still pins this
        // repo's stub key set, and this leg executes on every estate pass.
        $hostFile = self::hostTokenAllowlistFile();

        if ($hostFile === null) {
            $this->markTestSkipped(
                'Host ThemeTokenAllowlist not reachable from this checkout '
                . '(isolated CI); the stamp pin remains in force here and '
                . 'estate runs execute this parity leg every time.'
            );
        }

        $this->assertTrue(
            phlixThemeStubAssertParity(
                dirname(__DIR__) . '/dev-stubs/ThemeTokenAllowlist.php',
                $hostFile,
                'Phlix\\Theming\\ThemeTokenAllowlist'
            ),
            'Dev-stub drift: dev-stubs/ThemeTokenAllowlist.php is no longer '
            . 'byte-compatible (comments stripped) with the host contract in '
            . $hostFile . '. Re-port the stub from the host definition and '
            . 're-sync every theme plugin repo in the family '
            . '(S-themes-13 law), then bump the stamp constants.'
        );
    }

    #[Test]
    public function testBootstrapPinnedEveryReachableStubWithoutDrift(): void
    {
        // The bootstrap records (never throws) comment-stripped parity for
        // the contract stubs it could pin at load — LifecycleInterface and
        // ThemeSourceInterface. An empty record is the green state; an
        // entry names the stale stub whose re-port duty the suite must not
        // run past.
        $drift = phlixThemeStubDrift();

        $this->assertSame(
            [],
            $drift,
            'Dev-stub drift recorded at bootstrap load: '
            . implode(
                '; ',
                array_map(
                    static fn (string $fqcn, string $file): string => $fqcn
                        . ' stale at ' . $file,
                    array_keys($drift),
                    $drift
                )
            )
            . '. Re-port each stub from its host definition and re-sync '
            . 'every theme plugin repo in the family (S-themes-13 law).'
        );
    }

    /**
     * The host's `ThemeTokenAllowlist.php` as a file path, or null when the
     * host is unreachable (isolated CI) or only this repo's stub has been
     * loaded into the process.
     */
    private static function hostTokenAllowlistFile(): ?string
    {
        $stubFile = dirname(__DIR__) . '/dev-stubs/ThemeTokenAllowlist.php';

        if (class_exists('Phlix\\Theming\\ThemeTokenAllowlist')) {
            $file = (new \ReflectionClass(
                'Phlix\\Theming\\ThemeTokenAllowlist'
            ))->getFileName();

            if (
                is_string($file)
                && realpath($file) !== realpath($stubFile)
            ) {
                return $file;
            }

            return null;
        }

        return self::hostThemingFile('ThemeTokenAllowlist.php');
    }

    /**
     * Last commit date (YYYY-MM-DD) of a file in its git work tree, or null
     * when git cannot answer (no work tree, no git binary).
     */
    private static function hostFileCommitDate(string $file): ?string
    {
        $out = shell_exec(sprintf(
            'git -C %s log -1 --format=%%cs -- %s 2>/dev/null',
            escapeshellarg(dirname($file)),
            escapeshellarg(basename($file))
        ));
        $date = trim((string) $out);

        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1 ? $date : null;
    }

    /**
     * The host's token-name allowlist, resolved host-first (S-themes-18).
     *
     * Three doors, in order of authority — the same ladder
     * `tests/bootstrap.php` runs for the contract stubs:
     *
     *  1. an autoloadable `Phlix\Theming\ThemeTokenAllowlist` — a suite run
     *     inside a server checkout; the stub is parity-pinned against the
     *     reflection file name, then the host class answers;
     *  2. a `ThemeTokenAllowlist.php` reachable on disk — the estate-sibling
     *     `phlix-server` clone or this plugin installed under a server's
     *     `var/plugins/` tree. The host file is required directly (so the
     *     NAMES are the host's own) and the dev-stub's parity verdict is
     *     recorded against it — a stale stub reddens the stamp/parity
     *     tests instead of throwing here (S-themes-002);
     *  3. this repo's `dev-stubs/ThemeTokenAllowlist.php` — the isolated-CI
     *     door. Honest only because door 2 executes it into shape on every
     *     estate run, the same envelope the family's interface stubs accept.
     *
     * @return list<string>
     */
    private static function tokenAllowlist(): array
    {
        if (self::$tokenAllowlist !== null) {
            return self::$tokenAllowlist;
        }

        $stubFile = dirname(__DIR__) . '/dev-stubs/ThemeTokenAllowlist.php';
        $fqcn = 'Phlix\Theming\ThemeTokenAllowlist';

        if (class_exists($fqcn)) {
            $hostFile = (new \ReflectionClass($fqcn))->getFileName();
            if (is_string($hostFile)) {
                phlixThemeStubPin($stubFile, $hostFile, $fqcn);
            }
            $provenance = 'autoloaded host class';
        } else {
            $diskFile = self::hostThemingFile('ThemeTokenAllowlist.php');

            if ($diskFile !== null) {
                require_once $diskFile;
                phlixThemeStubPin($stubFile, $diskFile, $fqcn);
                $provenance = 'host source at ' . $diskFile;
            } else {
                require_once $stubFile;
                $provenance = 'dev-stub (host not reachable from this checkout)';
            }
        }

        $names = ThemeTokenAllowlist::all();

        self::$tokenAllowlist = $names;
        self::$tokenAllowlistProvenance = $provenance;

        return $names;
    }

    /**
     * A host Theming source file reachable from this checkout, or null.
     * Same candidate shapes as the bootstrap's stub-parity ladder.
     */
    private static function hostThemingFile(string $name): ?string
    {
        $candidates = [
            dirname(__DIR__, 2) . '/phlix-server/src/Theming/' . $name,
            dirname(__DIR__, 4) . '/src/Theming/' . $name,
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * The real `ThemeTokenValidator::isSafeValue()` as a string→bool
     * callable, or null when the host is unreachable (isolated CI).
     *
     * Reflection on a class-string keeps this honest at analysis time: the
     * validator is deliberately NOT stubbed (it is not self-contained, so a
     * code-identical stub is impossible and a subset stub could not carry
     * the family parity law), and phpstan must not be told it exists.
     */
    private function hostValidatorIsSafeValue(): ?callable
    {
        $fqcn = 'Phlix\Theming\ThemeTokenValidator';

        if (!class_exists($fqcn)) {
            $hostFile = self::hostThemingFile('ThemeTokenValidator.php');

            if ($hostFile === null) {
                return null;
            }

            // The host file's imports (InvalidThemeDefinition, TokenTheme)
            // resolve lazily — including it to reach the self-contained
            // isSafeValue() is runtime-safe without the rest of the server.
            require_once $hostFile;
        }

        $method = new \ReflectionMethod($fqcn, 'isSafeValue');

        return static function (string $value) use ($method): bool {
            $verdict = $method->invoke(null, $value);

            if (!is_bool($verdict)) {
                throw new \RuntimeException(
                    'ThemeTokenValidator::isSafeValue() returned a non-boolean verdict'
                );
            }

            return $verdict;
        };
    }

    /**
     * Value forms the host grammar refuses — each one green under the old
     * substring-only test, each one a hard enable-failure in production.
     *
     * @return list<string>
     */
    private static function grammarRejections(): array
    {
        return [
            'rgb(0 229 192 / 12%)',
            '#fff}body{background:url(evil.example)}',
            'var(--bg)',
            'url(x)',
            'calc(1px + 2em)',
            '#12345',
            'rgb(1, 2, 3, 4, 5)',
            str_repeat('0', self::MAX_VALUE_LENGTH + 1),
            'expression(alert(1))',
            'transparent; color: red',
        ];
    }

    /**
     * Whether a token VALUE satisfies the host grammar.
     *
     * Mirror of `Phlix\Theming\ThemeTokenValidator::isSafeValue()`
     * (phlix-server, src/Theming/ThemeTokenValidator.php) — same full-
     * string-anchored productions, same \z end anchor (a `$` would accept a
     * trailing newline), same literal-space-only interior whitespace, same
     * 128-char cap, same lowercased keyword set. Kept as a local copy because
     * the validator lives in the server package, not in this plugin's
     * autoload graph; the negative teeth test pins its shape and the
     * agreement test pins it to the host wherever the host is reachable
     * (S-themes-18 — the old silent-drift window is closed).
     */
    private static function hostGrammarAccepts(string $value): bool
    {
        $trimmed = trim($value);

        if ($trimmed === '' || strlen($trimmed) > self::MAX_VALUE_LENGTH) {
            return false;
        }

        if (in_array(strtolower($trimmed), self::HOST_VALUE_KEYWORDS, true)) {
            return true;
        }

        return preg_match(self::HEX_PATTERN, $trimmed) === 1
            || preg_match(self::functionPattern(), $trimmed) === 1
            || preg_match(self::NUMBER_PATTERN, $trimmed) === 1
            || preg_match(self::PX_PATTERN, $trimmed) === 1;
    }

    /**
     * The server's FUNCTION_PATTERN assembled from its ARGUMENT production.
     */
    private static function functionPattern(): string
    {
        $argument = '[+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:%|(?i:deg))?';

        return '/^(?i:rgba?|hsla?)\((?:[ ]*)'
            . $argument
            . '(?:(?:[ ]*)[,\/](?:[ ]*)' . $argument . '){2,3}(?:[ ]*)\)\z/';
    }

    /**
     * @return array<array-key, mixed>
     */
    private function tokensOfShippedTheme(): array
    {
        $themes = (new ObsidianFlamePlugin())->providedThemes();
        $theme = $themes[0];
        $tokens = $theme['tokens'];
        $this->assertIsArray($tokens, 'Theme payload must carry a tokens map');

        return $tokens;
    }

    /**
     * [S-themes-19, finding phlix-themes-025] README <-> providedThemes()
     * drift guard: the README palette is the user-facing colour contract, so
     * every colour it documents must exist in a shipped payload. Table rows
     * pairing a backticked `--token` cell with a backticked colour are bound
     * to that token (PAIR law); label-form rows bind their first lone-colour
     * cell to ANY payload value (MEMBERSHIP law); token-led bullets and
     * `--...` prose lines pair each token with its first following colour,
     * and a colour leading a token-free line is membership-checked (the rest
     * of such a line is scoping prose and never parsed). Every other column
     * is documentation prose and deliberately untouched. Each shipped theme
     * id and every `--color-*` token name must appear in the README text.
     * The count floors are the coverage measured 2026-12-10: additions to
     * the palette tables stay free, deletions go loud.
     */
    #[Test]
    public function testTheReadmePaletteMatchesTheShippedPayload(): void
    {
        $path = __DIR__ . '/../README.md';
        $this->assertFileExists($path);
        $readme = (string) file_get_contents($path);

        $tokenValues = [];
        $allValues = [];
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = self::textOf($payload['id'] ?? '?');
            $this->assertStringContainsString(
                $id,
                $readme,
                "Theme id {$id} is not named in the README."
            );
            foreach ((array) ($payload['tokens'] ?? []) as $key => $value) {
                $token = strtolower((string) $key);
                $colour = strtolower(self::textOf($value));
                $tokenValues[$token][$colour] = true;
                $allValues[$colour] = true;
            }
        }

        $colourPattern = '(?:#[0-9a-fA-F]{3,8}|rgba\([0-9.,\s]*\)'
            . '|hsla\([0-9.,%\s]*\)|[01]\.\d+)';
        $failures = [];
        $pairs = 0;
        $memberships = 0;

        $scanInline = static function (string $line) use (
            &$pairs,
            &$memberships,
            &$failures,
            $colourPattern,
            $tokenValues,
            $allValues
        ): void {
            $cellPattern = '/`(--[a-z0-9-]+)`|`(' . $colourPattern . ')`/';
            if (preg_match_all($cellPattern, $line, $cells, PREG_SET_ORDER) < 1) {
                return;
            }

            $pending = null;
            $sawToken = false;
            foreach ($cells as $cell) {
                if (($cell[1] ?? '') !== '') {
                    $pending = strtolower($cell[1]);
                    $sawToken = true;
                } elseif (($cell[2] ?? '') !== '') {
                    $value = strtolower($cell[2]);
                    if ($pending !== null) {
                        if (!isset($tokenValues[$pending][$value])) {
                            $failures[] = "line pairs {$pending} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $pending = null;
                    } elseif (!$sawToken) {
                        if (!isset($allValues[$value])) {
                            $failures[] = "line documents {$value},"
                                . ' which no shipped payload sets';
                        }
                        ++$memberships;
                        return;
                    }
                }
            }
        };

        foreach (explode("\n", $readme) as $line) {
            $trimmed = trim($line);
            if (str_starts_with($trimmed, '|')) {
                $cells = array_map('trim', explode('|', $trimmed));
                $cellCount = count($cells);
                $paired = false;
                for ($i = 0; $i + 1 < $cellCount; ++$i) {
                    $tokenPattern = '/^`--[a-z0-9-]+`$/';
                    $valuePattern = '/`(' . $colourPattern . ')`/';
                    if (
                        preg_match($tokenPattern, $cells[$i]) === 1
                        && preg_match($valuePattern, $cells[$i + 1], $hit) === 1
                    ) {
                        $token = strtolower(trim($cells[$i], '`'));
                        $value = strtolower($hit[1]);
                        if (!isset($tokenValues[$token][$value])) {
                            $failures[] = "table row pairs {$token} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $paired = true;
                        break;
                    }
                }
                if (!$paired) {
                    for ($i = 1; $i < $cellCount; ++$i) {
                        $lonePattern = '/^`(' . $colourPattern . ')`$/';
                        if (preg_match($lonePattern, $cells[$i], $hit) === 1) {
                            $value = strtolower($hit[1]);
                            if (!isset($allValues[$value])) {
                                $failures[] = "table row documents {$value},"
                                    . ' which no shipped payload sets';
                            }
                            ++$memberships;
                            break;
                        }
                    }
                }
            } elseif (
                str_starts_with($trimmed, '- ')
                || str_starts_with($trimmed, '* ')
                || str_starts_with($trimmed, '`--')
            ) {
                $scanInline($trimmed);
            }
        }

        foreach (array_keys($tokenValues) as $token) {
            if (str_starts_with($token, '--color-')) {
                $this->assertStringContainsString(
                    $token,
                    $readme,
                    "Shipped alias token {$token} is not named in the README."
                );
            }
        }

        $this->assertSame(
            [],
            $failures,
            "README palette drifted from providedThemes():\n  - "
                . implode("\n  - ", $failures)
        );

        $this->assertGreaterThanOrEqual(
            3,
            $pairs,
            'README paired-value coverage fell below the measured floor'
                . ' (3): silently dropping palette rows is what this'
                . ' guard exists to catch.'
        );
        $this->assertGreaterThanOrEqual(
            23,
            $memberships,
            'README membership coverage fell below the measured floor'
                . ' (23): silently dropping palette values is what this'
                . ' guard exists to catch.'
        );
    }

    /**
     * Renders a mixed theme-payload slot exactly as the historical
     * `(string)` cast did for every value the live payloads carry:
     * strings pass through, null renders as the empty string, and
     * int|float|bool coerce as before. Array and object slots never
     * occur in a theme payload — where the cast silently degraded
     * them ("Array" plus a warning) or threw an Error, this fails
     * loud so structural drift cannot masquerade as plain text.
     */
    private static function textOf(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        if ($value === null) {
            return '';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        throw new \InvalidArgumentException(
            'Theme payload slot must be a string or scalar; got ' . get_debug_type($value) . '.'
        );
    }
}
