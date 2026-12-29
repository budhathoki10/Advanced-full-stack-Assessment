{{-- Signed-in traveller area. --}}
@props(['title'])

<x-layouts.base :title="$title">
    <x-site-header />

    <main id="main" class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <x-flash class="mb-6" />
        {{ $slot }}
    </main>
</x-layouts.base>
