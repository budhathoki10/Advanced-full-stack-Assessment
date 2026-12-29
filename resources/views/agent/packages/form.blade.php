@php $editing = $package->exists; @endphp
<x-layouts.agent :title="$editing ? 'Edit package' : 'Add package'">
    <div class="max-w-2xl">
        <a href="{{ route('agent.packages.index') }}" class="text-sm font-medium text-brand-700 hover:underline">← Packages</a>
        <h1 class="mt-5 text-2xl font-semibold">{{ $editing ? 'Edit package' : 'Add package' }}</h1>
        <p class="mt-1 text-sm text-ink-2">Set the trip details and choose whether it appears in the catalogue.</p>

        @if ($destinations->isEmpty())
            <div class="mt-8 rounded-xl border border-line bg-surface p-6">
                <p class="font-medium">Add a destination first</p>
                <p class="mt-1 text-sm text-ink-2">Every package needs a destination owned by your agency.</p>
                <x-button class="mt-5" :href="route('agent.destinations.create')">Add destination</x-button>
            </div>
        @else
            <form method="POST" action="{{ $editing ? route('agent.packages.update', $package) : route('agent.packages.store') }}" class="mt-8 space-y-5">
                @csrf
                @if ($editing) @method('PUT') @endif
                <x-form.error-summary />
                <x-form.select name="destination_id" label="Destination" :options="$destinations" placeholder="Choose a destination" :value="$package->destination_id" />
                <x-form.field name="title" label="Package title" :value="$package->title" />
                <x-form.textarea name="summary" label="Short summary" :value="$package->summary" optional rows="2" />
                <x-form.textarea name="description" label="Description" :value="$package->description" optional />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form.field name="base_price" label="Base price per person" type="number" step="0.01" min="0" :value="$package->base_price" />
                    <x-form.field name="duration_days" label="Duration (days)" type="number" min="1" max="365" :value="$package->duration_days" />
                </div>
                <x-form.select name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Published']" :value="$package->status?->value ?? 'draft'" hint="Published packages appear in the public catalogue." />
                <div class="flex gap-3"><x-button>{{ $editing ? 'Save changes' : 'Add package' }}</x-button><x-button variant="secondary" :href="route('agent.packages.index')">Cancel</x-button></div>
            </form>
        @endif
    </div>
</x-layouts.agent>
