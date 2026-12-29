{{-- A single, focused layout for login and registration forms. --}}
@props(['title'])

<x-layouts.base :title="$title">
    <div class="min-h-screen">
        <header class="border-b border-line bg-surface">
            <div class="mx-auto flex h-16 max-w-[1200px] items-center px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="rounded-md" aria-label="TripDesk home"><x-brand-logo /></a>
            </div>
        </header>

        <main id="main" class="mx-auto w-full max-w-xl px-4 py-10 sm:px-6 sm:py-16">
            <a href="{{ route('home') }}" class="text-sm font-medium text-brand-700 hover:underline">← Back to packages</a>
            <div class="mt-8 border-t border-line pt-8">
                <x-flash class="mb-6" />
                {{ $slot }}
            </div>
        </main>
    </div>
</x-layouts.base>
