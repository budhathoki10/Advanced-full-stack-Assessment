@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-900 antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:shadow-lg">Skip to content</a>

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="{{ auth()->user()->dashboardUrl() }}" class="rounded-md" aria-label="TripDesk dashboard">
                <x-brand-logo />
            </a>

            <div class="flex items-center gap-3 sm:gap-4">
                <div class="hidden text-right leading-tight sm:block">
                    <p class="max-w-48 truncate text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-600">{{ auth()->user()->role->label() }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button variant="secondary" class="w-auto!">Log out</x-button>
                </form>
            </div>
        </div>
    </header>

    <main id="main" class="mx-auto max-w-5xl px-5 py-10 sm:px-8 sm:py-14">
        {{ $slot }}
    </main>
</body>
</html>
