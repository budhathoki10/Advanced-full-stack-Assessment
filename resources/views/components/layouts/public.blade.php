{{-- Public catalogue pages (guests and signed-in travellers). --}}
@props(['title', 'description' => null])

<x-layouts.base :title="$title" :description="$description">
    <x-site-header />

    <main id="main">
        @if (session()->hasAny(['success', 'status', 'warning', 'error']))
            <div class="mx-auto max-w-[1200px] px-4 pt-6 sm:px-6 lg:px-8"><x-flash /></div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mt-20 border-t border-line">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-4 px-4 py-8 text-[13px] text-ink-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Packages are run and priced by the listed agencies.</p>
            <a href="{{ route('register.agent') }}" class="font-medium text-ink-2 underline-offset-4 hover:text-ink hover:underline">List your agency on TripDesk</a>
        </div>
    </footer>
</x-layouts.base>
