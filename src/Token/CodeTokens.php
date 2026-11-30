<?php

declare(strict_types=1);

namespace SightPress\Theme\Token;

use SightPress\Theme\Exception\InvalidValueException;

/**
 * The colours of code (core's `code` block, since 0.4). Optional: a theme defines all the {@see COLORS} or none, and
 * core uses its own checked palette when it defines none. Core checks every {@see TOKENS} colour and the code text
 * for 4.5:1 on {@see BACKGROUND} and {@see HIGHLIGHT} in every colour mode ({@see contrastPairs()}), and never uses
 * colour alone to tell them apart.
 *
 * Code is always shown in the font of the typography token {@see FONT}, which must end with the generic `monospace`
 * family, so a missing font still falls back to one.
 */
final class CodeTokens
{
    /** The typography token with the monospace font stack (`--font-family-mono`); optional. */
    public const string FONT = 'family-mono';

    /** What code is drawn on. */
    public const string BACKGROUND = 'code-background';

    /** What highlighted lines are drawn on. */
    public const string HIGHLIGHT = 'code-highlight';

    /** Code text, and every piece of code without a colour of its own. */
    public const string TEXT = 'code-text';

    /** The pieces of code, by the kinds modules' highlighters use; the others take {@see TEXT}. */
    public const array TOKENS = ['code-keyword', 'code-type', 'code-name', 'code-string', 'code-number', 'code-comment', 'code-attribute'];

    public const array COLORS = [self::BACKGROUND, self::HIGHLIGHT, self::TEXT, ...self::TOKENS];

    /**
     * Whether the theme brings its own code colours.
     *
     * @throws InvalidValueException when it defines only some of them
     */
    public static function defined(ColorTokens $colors): bool
    {
        $missing = array_diff(self::COLORS, $colors->names());
        if ($missing !== [] && count($missing) !== count(self::COLORS)) {
            throw new InvalidValueException(sprintf(
                'colors.light defines some code colours but not "%s": define them all, or none to use core\'s.',
                implode('", "', $missing),
            ));
        }

        return $missing === [];
    }

    /**
     * The pairs core checks for code, on top of the theme's own `contrast` pairs; none without code colours.
     *
     * @return list<ColorPair>
     */
    public static function contrastPairs(ColorTokens $colors): array
    {
        $pairs = [];
        foreach (self::defined($colors) ? [self::BACKGROUND, self::HIGHLIGHT] : [] as $background) {
            foreach ([self::TEXT, ...self::TOKENS] as $text) {
                $pairs[] = new ColorPair($text, $background, ColorUse::Text);
            }
        }

        return $pairs;
    }
}
