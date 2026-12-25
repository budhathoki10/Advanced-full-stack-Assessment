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

    <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        {{-- Brand panel: desktop only. Says what the product is for, who it serves. --}}
        <aside class="relative hidden overflow-hidden bg-brand-900 text-white lg:flex lg:flex-col lg:justify-between lg:p-12 xl:p-16">
            <a href="{{ url('/') }}" class="w-fit rounded-md" aria-label="TripDesk home">
                <x-brand-logo inverse />
            </a>

            <div class="max-w-md">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-balance xl:text-4xl">
                    Travel packages, priced and booked in one place.
                </h2>
                <dl class="mt-10 space-y-6 text-sm leading-6">
                    <div class="border-l-2 border-brand-400 pl-4">
                        <dt class="font-semibold text-white">For travel agencies</dt>
                        <dd class="mt-1 text-brand-100">Publish packages, schedule departures and handle booking requests for your own agency.</dd>
                    </div>
                    <div class="border-l-2 border-brand-400 pl-4">
                        <dt class="font-semibold text-white">For travellers</dt>
                        <dd class="mt-1 text-brand-100">Choose a departure, add the activities you want and see the full price before you book.</dd>
                    </div>
                </dl>
            </div>

            <p class="text-xs text-brand-200">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </aside>

        <main id="main" class="flex items-start justify-center px-5 py-10 sm:px-8 sm:py-14 lg:items-center">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-8 inline-block rounded-md lg:hidden" aria-label="TripDesk home">
                    <x-brand-logo />
                </a>

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
