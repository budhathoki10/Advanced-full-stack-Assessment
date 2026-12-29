<x-layouts.agent title="Edit destination">
    <div class="max-w-2xl">
        <x-page-header eyebrow="Destinations" title="Edit {{ $destination->name }}" description="Changes apply everywhere this destination is used." />

        <x-destination.form :action="route('agent.destinations.update', $destination)" method="PUT" submit="Save changes" :destination="$destination" />

        <x-panel title="Delete destination" class="mt-10">
            @if ($destination->packages_count > 0)
                <p class="text-sm leading-6 text-ink-2">
                    This destination is used by {{ $destination->packages_count }} {{ Str::plural('package', $destination->packages_count) }}, so it can't be deleted.
                    Remove or change {{ $destination->packages_count === 1 ? 'that package' : 'those packages' }} first.
                </p>
                <x-button variant="destructive" type="button" class="mt-4" disabled>Delete destination</x-button>
            @else
                <p class="text-sm leading-6 text-ink-2">Permanently remove this destination from your agency. This can't be undone.</p>
                <x-button variant="destructive" type="button" class="mt-4" data-drawer-open="delete-destination">Delete destination</x-button>
            @endif
        </x-panel>
    </div>

    @if ($destination->packages_count === 0)
        <x-destination.delete-dialog id="delete-destination" :destination="$destination" />
    @endif
</x-layouts.agent>
