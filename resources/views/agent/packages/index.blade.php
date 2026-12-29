<x-layouts.agent title="Packages">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div><h1 class="text-2xl font-semibold">Packages</h1><p class="mt-1 text-sm text-ink-2">Trips your agency is preparing or selling.</p></div>
        <x-button :href="route('agent.packages.create')">Add package</x-button>
    </div>

    @if ($packages->isEmpty())
        <div class="mt-8 rounded-xl border border-line bg-surface p-8">
            <h2 class="font-semibold">No packages yet</h2>
            <p class="mt-2 text-sm text-ink-2">Create a destination, then add your first package.</p>
            <x-button variant="secondary" class="mt-5" :href="route('agent.destinations.index')">Manage destinations</x-button>
        </div>
    @else
        <div class="mt-8 divide-y divide-line border-y border-line">
            @foreach ($packages as $package)
                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div><p class="font-medium">{{ $package->title }}</p><p class="text-sm text-ink-2">{{ $package->destination->name }} · {{ $package->status->label() }} · {{ $package->duration_days }} days</p></div>
                    <div class="flex gap-2"><x-button variant="secondary" size="sm" :href="route('agent.departures.index', $package)">Departures</x-button><x-button variant="secondary" size="sm" :href="route('agent.packages.edit', $package)">Edit</x-button></div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $packages->links() }}</div>
    @endif
</x-layouts.agent>
