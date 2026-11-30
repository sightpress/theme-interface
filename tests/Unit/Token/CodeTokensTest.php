<?php

declare(strict_types=1);

namespace SightPress\Theme\Tests\Unit\Token;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use SightPress\Theme\Exception\InvalidValueException;
use SightPress\Theme\Internal\Guard;
use SightPress\Theme\Token\CodeTokens;
use SightPress\Theme\Token\ColorPair;
use SightPress\Theme\Token\ColorTokens;
use SightPress\Theme\Token\ColorUse;

#[CoversClass(CodeTokens::class)]
#[UsesClass(Guard::class)]
#[UsesClass(ColorPair::class)]
#[UsesClass(ColorTokens::class)]
final class CodeTokensTest extends TestCase
{
    public function testAThemeMayHaveNone(): void
    {
        self::assertFalse(CodeTokens::defined(self::colors([])));
        self::assertSame([], CodeTokens::contrastPairs(self::colors([])));
    }

    public function testEveryPieceOfCodeIsCheckedOnBothBackgrounds(): void
    {
        $pairs = CodeTokens::contrastPairs(self::colors(CodeTokens::COLORS));

        self::assertCount(2 * (count(CodeTokens::TOKENS) + 1), $pairs);
        self::assertEquals(new ColorPair('code-text', 'code-background', ColorUse::Text), $pairs[0]);
        self::assertEquals(new ColorPair('code-attribute', 'code-highlight', ColorUse::Text), $pairs[array_key_last($pairs)]);
    }

    public function testRefusesOnlySome(): void
    {
        $this->expectExceptionObject(new InvalidValueException('colors.light defines some code colours but not "code-attribute": define them all, or none to use core\'s.'));
        CodeTokens::defined(self::colors(array_values(array_diff(CodeTokens::COLORS, ['code-attribute']))));
    }

    /**
     * @param list<string> $names
     */
    private static function colors(array $names): ColorTokens
    {
        $palette = ColorTokensTest::palette() + array_fill_keys($names, '#1a1a1f');

        return new ColorTokens($palette, $palette);
    }
}
