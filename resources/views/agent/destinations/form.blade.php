@php $editing = $destination->exists; @endphp
<x-layouts.agent :title="$editing ? 'Edit destination' : 'Add destination'">
    <div class="max-w-2xl">
        <a href="{{ route('agent.destinations.index') }}" class="text-sm font-medium text-brand-700 hover:underline">← Destinations</a>
        <h1 class="mt-5 text-2xl font-semibold">{{ $editing ? 'Edit destination' : 'Add destination' }}</h1>
        <p class="mt-1 text-sm text-ink-2">These details identify the place in your packages.</p>

        <form method="POST" action="{{ $editing ? route('agent.destinations.update', $destination) : route('agent.destinations.store') }}" class="mt-8 space-y-5">
            @csrf
            @if ($editing) @method('PUT') @endif
            <x-form.error-summary />
            <x-form.field name="name" label="Destination name" :value="$destination->name" />
            <x-form.field name="country" label="Country" :value="$destination->country" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.field name="latitude" label="Latitude" type="number" step="0.0000001" min="-90" max="90" :value="$destination->latitude" hint="Between -90 and 90" />
                <x-form.field name="longitude" label="Longitude" type="number" step="0.0000001" min="-180" max="180" :value="$destination->longitude" hint="Between -180 and 180" />
            </div>
            <x-form.textarea name="description" label="Description" :value="$destination->description" optional />
            <div class="flex gap-3"><x-button>{{ $editing ? 'Save changes' : 'Add destination' }}</x-button><x-button variant="secondary" :href="route('agent.destinations.index')">Cancel</x-button></div>
        </form>
    </div>
</x-layouts.agent>
