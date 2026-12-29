<x-layouts.agent title="Add destination">
    <div class="max-w-2xl">
        <x-page-header eyebrow="Destinations" title="Add a destination" description="Add a place your agency can use when building packages." />

        <x-destination.form :action="route('agent.destinations.store')" submit="Create destination" />
    </div>
</x-layouts.agent>
