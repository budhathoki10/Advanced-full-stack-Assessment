<x-layouts.app title="My trips">
    <p class="text-sm font-medium text-brand-700">Traveller account</p>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight sm:text-3xl">Welcome, {{ auth()->user()->name }}</h1>

    <section class="mt-10 rounded-xl border border-slate-200 bg-white p-6" aria-labelledby="trips-heading">
        <h2 id="trips-heading" class="text-base font-semibold">Your bookings</h2>

        @if ($bookingCount === 0)
            <p class="mt-3 text-sm text-slate-600">You have no bookings yet. Once the package catalogue is available, trips you book will be listed here.</p>
        @else
            <p class="mt-3 text-sm text-slate-600">You have {{ $bookingCount }} {{ str('booking')->plural($bookingCount) }}. Booking details will appear here soon.</p>
        @endif
    </section>
</x-layouts.app>
