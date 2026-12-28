@use('App\Support\Money')

<x-layouts.customer title="My trips">
    <x-page-header eyebrow="Traveller account" title="Welcome, {{ auth()->user()->name }}" description="Your booking requests and trips, soonest first.">
        <x-slot:actions>
            <x-button variant="secondary" icon="search" :href="route('home')">Browse packages</x-button>
        </x-slot:actions>
    </x-page-header>

    <section class="mt-8" aria-labelledby="upcoming-heading">
        <h2 id="upcoming-heading" class="text-base font-semibold">Upcoming <span class="tabular font-normal text-ink-3">({{ $upcoming->count() }})</span></h2>

        @if ($upcoming->isEmpty())
            <div class="mt-3 rounded-xl border border-dashed border-line-strong bg-surface">
                <x-empty-state icon="compass" title="No upcoming trips" description="Find a package, pick a departure date and send a booking request. It will appear here while the agency confirms it.">
                    <x-slot:action><x-button :href="route('home')">Explore packages</x-button></x-slot:action>
                </x-empty-state>
            </div>
        @else
            <ul class="mt-3 grid gap-3">
                @foreach ($upcoming as $booking)
                    <li><x-booking-row :booking="$booking" /></li>
                @endforeach
            </ul>
        @endif
    </section>

    @if ($past->isNotEmpty())
        <section class="mt-10" aria-labelledby="past-heading">
            <h2 id="past-heading" class="text-base font-semibold">Past trips <span class="tabular font-normal text-ink-3">({{ $past->count() }})</span></h2>
            <ul class="mt-3 grid gap-3">
                @foreach ($past as $booking)
                    <li><x-booking-row :booking="$booking" /></li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts.customer>
