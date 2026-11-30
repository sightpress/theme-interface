<?php

declare(strict_types=1);

namespace SightPress\Theme\Tests\Unit\Contract;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SightPress\Theme\Preview\PreviewPage;
use SightPress\Theme\Tests\Fake\SchemaValidator;

/**
 * Pins the sample page: it validates against its schema, opens with a hero block, shows each block type once outside
 * containers in {@see PreviewPage::BLOCK_ORDER}, names media only by role and uses only the preview variables.
 */
#[CoversClass(PreviewPage::class)]
final class PreviewPageContractTest extends TestCase
{
    private const string REMOVE = "\0remove";

    /** The fields each block type new in 0.4 stores in its sample; core's schemas must accept them. */
    private const array SHAPES = [
        'hero' => ['heading', 'lead', 'layout', 'heading_is_page_title', 'buttons'],
        'list' => ['style', 'items'],
        'quote' => ['text', 'name', 'role'],
        'callout' => ['kind', 'html'],
        'button_group' => ['buttons'],
        'divider' => [],
        'spacer' => ['size'],
        'table' => ['caption', 'row_headings', 'columns', 'rows'],
        'accordion' => ['items'],
        'faq' => ['items'],
        'code' => ['caption', 'line_numbers', 'variants'],
        'contact_details' => ['opening_hours'],
        'social_links' => ['colour', 'text'],
    ];

    public function testThePageMatchesItsSchema(): void
    {
        self::assertSame([], SchemaValidator::errors(self::json(), PreviewPage::SCHEMA_ID));
    }

    public function testEveryCoreBlockTypeIsShownOnceInOrder(): void
    {
        $types = [self::page()['hero']['type']];
        foreach (self::page()['sections'] as $section) {
            foreach ($section['blocks'] as $block) {
                $types[] = $block['type'];
            }
        }

        self::assertSame(PreviewPage::BLOCK_ORDER, $types, 'Every type with a place has its sample there.');
    }

    public function testPinsTheShapesOfTheNewBlocks(): void
    {
        $shapes = [];
        foreach ([self::page()['hero'], ...array_merge(...array_column(self::page()['sections'], 'blocks'))] as $block) {
            if (isset(self::SHAPES[$block['type']])) {
                $shapes[$block['type']] = array_keys($block['data']);
            }
        }

        self::assertEquals(self::SHAPES, $shapes);
    }

    public function testTheNavbarTargetsAreUnique(): void
    {
        $ids = array_column(self::page()['sections'], 'id');

        self::assertSame(array_values(array_unique($ids)), $ids);
        self::assertContains('contact', $ids);
    }

    public function testUsesOnlyThePreviewVariables(): void
    {
        preg_match_all('/\{\{\s*(.*?)\s*\}\}/', self::json(), $matches);
        $allowed = array_map(static fn (string $name): string => 'theme.' . $name, PreviewPage::VARIABLES);

        self::assertNotSame([], $matches[1]);
        self::assertSame([], array_diff($matches[1], $allowed));
    }

    public function testNamesMediaOnlyByRole(): void
    {
        preg_match_all('/"@([a-z_]+)"/', self::json(), $matches);

        self::assertSame([], array_diff($matches[1], PreviewPage::MEDIA));
        self::assertSame([], array_diff(PreviewPage::MEDIA, $matches[1]), 'Every sample file is used.');
    }

    /**
     * @return iterable<string, array{non-empty-list<string|int>, mixed}>
     */
    public static function brokenPages(): iterable
    {
        yield 'no hero' => [['hero'], self::REMOVE];
        yield 'hero heading not the theme name' => [['hero', 'data', 'heading'], 'Welcome'];
        yield 'hero of another type' => [['hero', 'type'], 'heading'];
        yield 'hero heading not the page title' => [['hero', 'data', 'heading_is_page_title'], false];
        yield 'button not Download' => [['hero', 'data', 'buttons', 0, 'text'], 'Get it'];
        yield 'two hero buttons' => [['hero', 'data', 'buttons'], [['text' => 'Download {{ theme.name }}'], ['text' => 'More']]];
        yield 'site without an email address' => [['site', 'email'], self::REMOVE];
        yield 'profile that is not https' => [['site', 'profiles', 0], 'http://example.org'];
        yield 'section without blocks' => [['sections', 0, 'blocks'], []];
        yield 'section id with a space' => [['sections', 0, 'id'], 'my text'];
        yield 'block without a version' => [['sections', 0, 'blocks', 0, 'version'], self::REMOVE];
        yield 'unknown key' => [['footer'], 'Mine'];
    }

    /**
     * @param non-empty-list<string|int> $path
     */
    #[DataProvider('brokenPages')]
    public function testTheSchemaRefusesABrokenPage(array $path, mixed $value): void
    {
        $page = self::with(self::page(), $path, $value);

        self::assertNotSame([], SchemaValidator::errors((string) json_encode($page), PreviewPage::SCHEMA_ID));
    }

    /**
     * @param array<mixed>               $data
     * @param non-empty-list<string|int> $path
     *
     * @return array<mixed>
     */
    private static function with(array $data, array $path, mixed $value): array
    {
        $key = array_shift($path);
        if ($path === []) {
            $data[$key] = $value;
            if ($value === self::REMOVE) {
                unset($data[$key]);
            }

            return $data;
        }
        $data[$key] = self::with(is_array($data[$key] ?? null) ? $data[$key] : [], $path, $value);

        return $data;
    }

    private static function json(): string
    {
        return (string) file_get_contents(PreviewPage::file());
    }

    /**
     * @return array{hero: array{type: string, data: array<string, mixed>}, sections: list<array{id: string, blocks: list<array{type: string, data: array<string, mixed>}>}>}&array<string, mixed>
     */
    private static function page(): array
    {
        /** @var array{hero: array{type: string, data: array<string, mixed>}, sections: list<array{id: string, blocks: list<array{type: string, data: array<string, mixed>}>}>}&array<string, mixed> */
        return json_decode(self::json(), true, 64, JSON_THROW_ON_ERROR);
    }
}
