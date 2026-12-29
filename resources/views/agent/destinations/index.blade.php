<x-layouts.agent title="Destinations">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div><h1 class="text-2xl font-semibold">Destinations</h1><p class="mt-1 text-sm text-ink-2">Places your agency offers trips to.</p></div>
        <x-button :href="route('agent.destinations.create')">Add destination</x-button>
    </div>

    @if ($destinations->isEmpty())
        <div class="mt-8 rounded-xl border border-line bg-surface p-8">
            <h2 class="font-semibold">No destinations yet</h2>
            <p class="mt-2 text-sm text-ink-2">Add a destination before creating a package.</p>
        </div>
    @else
        <div class="mt-8 divide-y divide-line border-y border-line">
            @foreach ($destinations as $destination)
                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div><p class="font-medium">{{ $destination->name }}</p><p class="text-sm text-ink-2">{{ $destination->country }}</p></div>
                    <x-button variant="secondary" size="sm" :href="route('agent.destinations.edit', $destination)">Edit</x-button>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $destinations->links() }}</div>
    @endif
</x-layouts.agent>
