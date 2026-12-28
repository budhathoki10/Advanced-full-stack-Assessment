{{-- HTML document shared by every layout: head, skip link, fonts and assets. --}}
@props(['title', 'description' => null, 'bodyClass' => ''])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#04272a">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-canvas font-sans text-ink antialiased {{ $bodyClass }}">
    <a href="#main" class="sr-only z-50 rounded-lg bg-surface px-4 py-2 text-sm font-medium text-ink shadow-pop focus:not-sr-only focus:fixed focus:top-4 focus:left-4">Skip to content</a>

    {{ $slot }}
</body>
</html>
