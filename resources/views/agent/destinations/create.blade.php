<x-layouts.agent title="Add destination">
    <div class="max-w-2xl">
        <x-page-header eyebrow="Destinations" title="Add a destination" description="Add a place your agency can use when building packages." />

        <form method="POST" action="{{ route('agent.destinations.store') }}" class="mt-8 space-y-5">
            @csrf
            <x-form.error-summary />

            <x-form.field name="name" label="Destination name" placeholder="e.g. Pokhara" />
            <x-form.field name="country" label="Country" placeholder="e.g. Nepal" />
            <x-form.textarea name="description" label="Description" optional />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.field name="latitude" label="Latitude" type="number" step="any" min="-90" max="90" placeholder="e.g. 28.2096" hint="A number from -90 to 90." />
                <x-form.field name="longitude" label="Longitude" type="number" step="any" min="-180" max="180" placeholder="e.g. 83.9856" hint="A number from -180 to 180." />
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <x-button>Create destination</x-button>
                <x-button variant="secondary" :href="route('agent.destinations.index')">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layouts.agent>
