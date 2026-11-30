<?php

declare(strict_types=1);

namespace SightPress\Theme\Tests\Unit\Token;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use SightPress\Theme\Exception\InvalidValueException;
use SightPress\Theme\Internal\Guard;
use SightPress\Theme\Token\ColorTokens;
use SightPress\Theme\Token\ScrimTokens;

#[CoversClass(ScrimTokens::class)]
#[UsesClass(Guard::class)]
#[UsesClass(ColorTokens::class)]
final class ScrimTokensTest extends TestCase
{
    public function testBothColoursOrNeitherWithAnyOpacity(): void
    {
        $this->expectNotToPerformAssertions();
        ScrimTokens::check(self::colors([]), null);
        ScrimTokens::check(self::colors([]), '0');
        ScrimTokens::check(self::colors(ScrimTokens::COLORS), '1');
    }

    public function testRefusesOneColour(): void
    {
        $this->expectExceptionObject(new InvalidValueException('colors.light must define both "scrim" and "on-scrim", or neither.'));
        ScrimTokens::check(self::colors(['scrim']), null);
    }

    public function testRefusesAnOpacityAboveOne(): void
    {
        $this->expectException(InvalidValueException::class);
        ScrimTokens::check(self::colors([]), '1.5');
    }

    public function testRefusesAnOpacityBelowZero(): void
    {
        $this->expectException(InvalidValueException::class);
        ScrimTokens::check(self::colors([]), '-0.1');
    }

    /**
     * @param list<string> $names
     */
    private static function colors(array $names): ColorTokens
    {
        $palette = ColorTokensTest::palette() + array_fill_keys($names, '#000000');

        return new ColorTokens($palette, $palette);
    }
}
