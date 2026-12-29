@use('App\Support\Money')
<x-layouts.public :title="$package->title">
    <div class="mx-auto max-w-[960px] px-4 py-10 sm:px-6">
        <a href="{{ route('home') }}" class="text-sm font-medium text-brand-700 hover:underline">← All trips</a>
        <p class="mt-8 text-xs font-semibold uppercase tracking-wide text-brand-700">{{ $package->destination->country }} / {{ $package->destination->name }}</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight">{{ $package->title }}</h1>
        <p class="mt-2 text-sm text-ink-2">{{ $package->duration_days }} {{ Str::plural('day', $package->duration_days) }} · By {{ $package->agency->name }} · From {{ Money::format($package->base_price) }} per person</p>
        @if ($package->summary)<p class="mt-7 text-lg leading-7">{{ $package->summary }}</p>@endif
        @if ($package->description)<p class="mt-5 whitespace-pre-line text-sm leading-7 text-ink-2">{{ $package->description }}</p>@endif

        <section class="mt-10 border-t border-line pt-8" aria-labelledby="dates-heading">
            <h2 id="dates-heading" class="text-xl font-semibold">Upcoming departures</h2>
            @forelse ($package->departures as $departure)
                <div class="mt-4 flex flex-wrap justify-between gap-3 border-b border-line pb-4 text-sm">
                    <span>{{ $departure->departs_on->format('j M Y') }} – {{ $departure->returns_on->format('j M Y') }}</span>
                    <span>{{ $departure->seats_available }} {{ Str::plural('seat', $departure->seats_available) }} available</span>
                </div>
            @empty
                <p class="mt-4 text-sm text-ink-2">The agency has not scheduled a departure yet.</p>
            @endforelse
        </section>

        @if ($package->departures->contains(fn ($departure) => $departure->seats_available > 0))
            <section class="mt-10 border-t border-line pt-8" aria-labelledby="booking-heading">
                <h2 id="booking-heading" class="text-xl font-semibold">Request a booking</h2>
                @auth
                    @if (auth()->user()->isCustomer())
                        <p class="mt-2 text-sm text-ink-2">The agency will review your request. Seats are confirmed only after approval.</p>
                        <form method="POST" action="{{ route('customer.bookings.store', $package) }}" class="mt-6 max-w-lg space-y-5">
                            @csrf
                            <x-form.error-summary />
                            <x-form.select name="departure_id" label="Departure" :options="$package->departures->filter(fn ($departure) => $departure->seats_available > 0)->mapWithKeys(fn ($departure) => [$departure->id => $departure->departs_on->format('j M Y').' ('.$departure->seats_available.' seats left)'])" placeholder="Choose a date" />
                            <x-form.field name="travellers" label="Travellers" type="number" min="1" :value="1" />
                            <x-form.textarea name="notes" label="Notes for the agency" optional />
                            <x-button>Send booking request</x-button>
                        </form>
                    @endif
                @else
                    <p class="mt-2 text-sm text-ink-2">Log in as a traveller to request this trip.</p>
                    <x-button class="mt-5" :href="route('login')">Log in to book</x-button>
                @endauth
            </section>
        @endif
    </div>
</x-layouts.public>
