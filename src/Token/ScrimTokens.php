<?php

declare(strict_types=1);

namespace SightPress\Theme\Token;

use SightPress\Theme\Exception\InvalidValueException;

/**
 * The scrim core draws between a picture and the text on it (the `hero` block, since 0.4): the colour {@see COLOR}
 * at the opacity {@see OPACITY} (`theme.json` → `hero.scrim-opacity`, `--hero-scrim-opacity`), with text in
 * {@see TEXT}. Optional: a theme without them gets core's {@see DEFAULT_COLOR}, {@see DEFAULT_TEXT} and
 * {@see DEFAULT_OPACITY}.
 *
 * Core checks, in every colour mode, that the text has 4.5:1 on the scrim over any picture, which means over both a
 * white and a black one (WCAG 2.2, 1.4.3). Editors can't turn the scrim off.
 */
final class ScrimTokens
{
    public const string COLOR = 'scrim';

    public const string TEXT = 'on-scrim';

    public const array COLORS = [self::COLOR, self::TEXT];

    /** The token of {@see TokenGroup::Hero} with the opacity, from 0 to 1. */
    public const string OPACITY = 'scrim-opacity';

    public const string DEFAULT_COLOR = '#000000';

    public const string DEFAULT_TEXT = '#ffffff';

    public const float DEFAULT_OPACITY = 0.75;

    /**
     * @throws InvalidValueException when the theme defines only one of the colours, or an opacity that isn't one
     */
    public static function check(ColorTokens $colors, ?string $opacity): void
    {
        if ($colors->has(self::COLOR) !== $colors->has(self::TEXT)) {
            throw new InvalidValueException(sprintf('colors.light must define both "%s" and "%s", or neither.', self::COLOR, self::TEXT));
        }
        if ($opacity !== null && (!is_numeric($opacity) || (float) $opacity < 0 || (float) $opacity > 1)) {
            throw new InvalidValueException(sprintf('hero must give "%s" as a number from 0 to 1, for example 0.75.', self::OPACITY));
        }
    }
}
