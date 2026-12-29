{{-- Sign-in and registration: form on the right, brand panel on the left (desktop only). --}}
@props(['title'])

<x-layouts.base :title="$title">
    <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        <aside class="bg-contours relative hidden overflow-hidden bg-brand-950 text-white lg:flex lg:flex-col lg:justify-between lg:p-12 xl:p-16">
            <a href="{{ route('home') }}" class="w-fit rounded-md focus-visible:outline-white" aria-label="TripDesk home">
                <x-brand-logo inverse />
            </a>

            <div class="max-w-md">
                <h2 class="font-display text-4xl leading-[1.1] text-balance xl:text-5xl">Travel packages, priced and booked in one place.</h2>
                <dl class="mt-10 space-y-6 text-sm leading-6">
                    <div class="border-l-2 border-brand-400 pl-4">
                        <dt class="font-semibold text-white">For travel agencies</dt>
                        <dd class="mt-1 text-brand-200">Publish packages, schedule departures and handle booking requests for your own agency.</dd>
                    </div>
                    <div class="border-l-2 border-brand-400 pl-4">
                        <dt class="font-semibold text-white">For travellers</dt>
                        <dd class="mt-1 text-brand-200">Choose a departure, add the activities you want and see the full price before you book.</dd>
                    </div>
                </dl>
            </div>

            <p class="font-mono text-xs text-brand-300">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </aside>

        <main id="main" class="flex items-start justify-center px-5 py-10 sm:px-8 sm:py-14 lg:items-center">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-block rounded-md lg:hidden" aria-label="TripDesk home">
                    <x-brand-logo />
                </a>

                <x-flash class="mb-6" />

                {{ $slot }}
            </div>
        </main>
    </div>
</x-layouts.base>
