<?php

namespace App\View;

use Illuminate\Support\ViewErrorBag;

/**
 * Shared ids, ARIA wiring and classes for the Blade form controls (field, select, textarea),
 * so every control looks and announces errors the same way.
 */
final class FormControl
{
    public static function id(string $name): string
    {
        return 'field-'.trim(str_replace(['[', ']', '.'], '-', $name), '-');
    }

    public static function error(ViewErrorBag $errors, string $name): ?string
    {
        // Dotted names (items.0.title) match how Laravel keys errors for array inputs.
        $key = str_replace(['[', ']'], ['.', ''], $name);

        return $errors->first($key) ?: null;
    }

    public static function describedBy(string $id, ?string $hint, ?string $error): ?string
    {
        $ids = array_filter([$hint ? $id.'-hint' : null, $error ? $id.'-error' : null]);

        return $ids ? implode(' ', $ids) : null;
    }

    /** @return array<int|string, string|bool> */
    public static function classes(?string $error): array
    {
        return [
            'block w-full rounded-lg border bg-surface text-base text-ink shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-ink-3 sm:text-sm',
            'focus:outline-none focus:ring-3',
            'disabled:cursor-not-allowed disabled:bg-sunken disabled:text-ink-3',
            'border-line-strong hover:border-ink-3 focus:border-brand-600 focus:ring-brand-600/15' => ! $error,
            'border-danger-600 focus:border-danger-600 focus:ring-danger-600/15' => (bool) $error,
        ];
    }
}
