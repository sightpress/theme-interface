<?php

declare(strict_types=1);

namespace SightPress\Theme\Template;

/**
 * The Twig functions and filters core provides to every theme template, on top of Twig's built-ins. Core may add
 * functions in a minor release; it removes or changes one only in a major release.
 */
final class TemplateApi
{
    /**
     * @return non-empty-list<TemplateFunction>
     */
    public static function functions(): array
    {
        $function = TemplateFunctionKind::Function;
        $filter = TemplateFunctionKind::Filter;

        return [
            new TemplateFunction(
                'asset',
                $function,
                'asset(string path): string',
                'URL of a file in the theme\'s assets/ folder, with its version in the name so it can be cached. '
                . 'The generated design tokens are at asset(\'tokens.css\').',
            ),
            new TemplateFunction(
                't',
                $function,
                't(string message, array parameters = {}, string domain = \'messages\'): string',
                'The message translated to the page\'s language; write messages in British English.',
            ),
            new TemplateFunction(
                'can',
                $function,
                'can(string permission): bool',
                'Whether the person viewing the page has the permission on this site.',
            ),
            new TemplateFunction(
                'csp_nonce',
                $function,
                'csp_nonce(): string',
                'The Content Security Policy nonce for this response, for the rare inline <script> or <style>.',
            ),
            new TemplateFunction(
                'csrf_fields',
                $function,
                'csrf_fields(): string',
                'The hidden inputs that protect a POST form against cross-site request forgery (already escaped).',
            ),
            new TemplateFunction(
                'current_locale',
                $function,
                'current_locale(): string',
                'The BCP 47 tag of the language the page is shown in, for example en-GB.',
            ),
            new TemplateFunction(
                'text_direction',
                $function,
                'text_direction(string locale): string',
                'The writing direction of a language, "ltr" or "rtl", for the dir attribute.',
            ),
            new TemplateFunction(
                'user_datetime',
                $filter,
                'user_datetime(?DateTimeInterface value, string style = \'medium\'): string',
                'A date and time in the viewer\'s language and time zone; an empty string for null.',
            ),
            new TemplateFunction(
                'user_date',
                $filter,
                'user_date(?DateTimeInterface value, string style = \'long\'): string',
                'A date in the viewer\'s language and time zone; an empty string for null.',
            ),
            new TemplateFunction(
                'format_date',
                $filter,
                'format_date(?DateTimeInterface value, string style = \'long\'): string',
                'A date in the format locale (the page\'s language; the person\'s admin language on account pages) and the viewer\'s time zone; styles full, long, medium, short; an empty string for null.',
            ),
            new TemplateFunction(
                'format_time',
                $filter,
                'format_time(?DateTimeInterface value, string style = \'short\'): string',
                'A time of day in the format locale and the viewer\'s time zone (12- or 24-hour as the locale writes it); an empty string for null.',
            ),
            new TemplateFunction(
                'format_datetime',
                $filter,
                'format_datetime(?DateTimeInterface value, string dateStyle = \'medium\', string timeStyle = \'short\'): string',
                'A date and time in the format locale and the viewer\'s time zone; an empty string for null.',
            ),
            new TemplateFunction(
                'format_number',
                $filter,
                'format_number(int|float|null value, ?int fractionDigits = null): string',
                'A number with the format locale\'s separators (1,234.5 in en-GB, 1’234.5 in de-CH); an empty string for null.',
            ),
            new TemplateFunction(
                'format_percent',
                $filter,
                'format_percent(int|float|null ratio, int fractionDigits = 0): string',
                'A ratio as a percentage in the format locale (0.25 gives 25%); an empty string for null.',
            ),
            new TemplateFunction(
                'format_file_size',
                $filter,
                'format_file_size(?int bytes): string',
                'A file size in B, KB, MB or GB with the format locale\'s decimal separator; an empty string for null.',
            ),
            new TemplateFunction(
                'format_money',
                $filter,
                'format_money(?Money money): string',
                'An amount of money (SightPress\\Module\\Money\\Money) in its own currency\'s format, the same in every language: never the page\'s locale; an empty string for null.',
            ),
            new TemplateFunction(
                'month_name',
                $function,
                'month_name(int month, string width = \'wide\', bool standAlone = true): string',
                'The name of a month (1 for January) in the format locale; widths wide, abbreviated, narrow; standAlone false for the form used inside a date.',
            ),
            new TemplateFunction(
                'weekday_name',
                $function,
                'weekday_name(int isoDay, string width = \'wide\', bool standAlone = true): string',
                'The name of a weekday (1 for Monday … 7 for Sunday) in the format locale.',
            ),
            new TemplateFunction(
                'first_day_of_week',
                $function,
                'first_day_of_week(): int',
                'The day weeks start on in the format locale: 1 for Monday (en-GB) … 7 for Sunday (en-US), for calendars.',
            ),
            new TemplateFunction(
                'date_example',
                $function,
                'date_example(bool withTime = false): DateExample',
                'An example date (and time) in the reader\'s format, as a parameter of t() for the hint of a date field; the field\'s value stays ISO 8601.',
            ),
        ];
    }

    public static function function(string $name): ?TemplateFunction
    {
        foreach (self::functions() as $function) {
            if ($function->name === $name) {
                return $function;
            }
        }

        return null;
    }
}
