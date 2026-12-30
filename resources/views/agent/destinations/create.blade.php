{{--layout and sidebar --}}
<x-layouts.agent title="Add destination">
    <div class="max-w-2xl">
        <x-page-header eyebrow="Destinations" title="Add a destination" description="Add a destination with its trip details, price per person and duration. New destinations start as drafts." />

        <x-destination.form :action="route('agent.destinations.store')" submit="Create destination" />
    </div>
</x-layouts.agent>
