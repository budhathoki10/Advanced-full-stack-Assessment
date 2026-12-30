{{--
    Confirmation modal for deleting one destination. Open it with data-drawer-open="{id}" (see resources/js/app.js).
    The controller prevents deletion when the destination has bookings.
--}}
@props(['id', 'destination'])

<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-line bg-surface p-6 text-ink shadow-xl backdrop:bg-brand-950/45">
    <h2 id="{{ $id }}-title" class="text-base font-semibold">Delete {{ $destination->name }}?</h2>
    <p class="mt-2 text-sm leading-6 text-ink-2">{{ $destination->name }}, {{ $destination->country }} and its trip details will be removed permanently. Destinations with bookings cannot be deleted. This can't be undone.</p>

    <form method="POST" action="{{ route('agent.destinations.destroy', $destination) }}" class="mt-6 flex flex-wrap justify-end gap-3">
        @csrf
        @method('DELETE')
        <x-button variant="secondary" type="button" data-drawer-close>Cancel</x-button>
        <x-button variant="destructive" loading-text="Deleting…">Delete destination</x-button>
    </form>
</dialog>
