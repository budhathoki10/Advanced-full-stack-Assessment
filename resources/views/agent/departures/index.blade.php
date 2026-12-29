<x-layouts.agent title="Departures">
    <div class="max-w-3xl">
        <a href="{{ route('agent.packages.index') }}" class="text-sm font-medium text-brand-700 hover:underline">← Packages</a>
        <h1 class="mt-5 text-2xl font-semibold">Departures for {{ $package->title }}</h1>
        <p class="mt-1 text-sm text-ink-2">Add dates and seats for this package.</p>

        <form method="POST" action="{{ route('agent.departures.store', $package) }}" class="mt-8 space-y-5 border-b border-line pb-8">
            @csrf
            <x-form.error-summary />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.field name="departs_on" label="Departure date" type="date" />
                <x-form.field name="returns_on" label="Return date" type="date" />
            </div>
            <x-form.field name="capacity" label="Total seats" type="number" min="1" max="65535" />
            <x-button>Add departure</x-button>
        </form>

        <h2 class="mt-8 text-lg font-semibold">Scheduled dates</h2>
        @forelse ($departures as $departure)
            <div class="flex flex-wrap justify-between gap-3 border-b border-line py-4 text-sm">
                <span>{{ $departure->departs_on->format('j M Y') }} – {{ $departure->returns_on->format('j M Y') }}</span>
                <span class="text-ink-2">{{ $departure->seats_taken }} / {{ $departure->capacity }} seats booked</span>
            </div>
        @empty
            <p class="mt-3 text-sm text-ink-2">No departures scheduled yet.</p>
        @endforelse
    </div>
</x-layouts.agent>
