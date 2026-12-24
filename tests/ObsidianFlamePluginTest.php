<?php

declare(strict_types=1);

namespace Phlix\ObsidianFlame\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\CoversClass;
use Phlix\ObsidianFlame\ObsidianFlamePlugin;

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

    #[Test]
    public function testAllTokensAreValidCssValues(): void
    {
        $forbidden = ['var(', 'url(', '/*', ';', '}', '{', '\\', "\n", "\t"];

        foreach ($this->tokensOfFirstPayload() as $token => $value) {
            $this->assertNotEmpty($value, "Token {$token} must not be empty");

            foreach ($forbidden as $f) {
                $this->assertStringNotContainsString(
                    $f,
                    $value,
                    "Token {$token} contains forbidden CSS construct \"{$f}\""
                );
            }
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
