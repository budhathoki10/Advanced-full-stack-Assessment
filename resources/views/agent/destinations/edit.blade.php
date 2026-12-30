<x-layouts.agent title="Edit destination">
    <div class="max-w-2xl">
        <x-page-header eyebrow="Destinations" title="Edit {{ $destination->name }}" description="Update the destination, trip details, price and duration." />

        <x-destination.form :action="route('agent.destinations.update', $destination)" method="PUT" submit="Save changes" :destination="$destination" />

        <x-panel title="Delete destination" class="mt-10">
            <p class="text-sm leading-6 text-ink-2">Delete this destination and its trip details. Destinations with bookings cannot be deleted.</p>
            <x-button variant="destructive" type="button" class="mt-4" data-drawer-open="delete-destination">Delete destination</x-button>
        </x-panel>
    </div>

        <x-destination.delete-dialog id="delete-destination" :destination="$destination" />
</x-layouts.agent>
