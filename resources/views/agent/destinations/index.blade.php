<x-layouts.agent title="Destinations">
    <x-page-header eyebrow="Destinations" title="Your destinations" description="Your destinations with trip details, price and duration.">
        <x-slot:actions>
            <x-button :href="route('agent.destinations.create')" icon="plus">Add destination</x-button>
        </x-slot:actions>
    </x-page-header>
     {{-- get the destination objects from the aagency destinationagencyconrtroller  --}}

    @if ($destinations->total() === 0)
        <x-panel class="mt-8" :padded="false">
            <x-empty-state icon="map-pin" title="No destinations yet" description="Add your first destination with its price and duration.">
                <x-slot:action>
                    <x-button :href="route('agent.destinations.create')" icon="plus">Add destination</x-button>
                </x-slot:action>
            </x-empty-state>
        </x-panel>
    @else
        <x-panel class="mt-8" :padded="false">
            <x-table label="Destinations">
                <thead>
                    <tr>
                        <x-table.th>Name</x-table.th>
                        <x-table.th>Country</x-table.th>
                        <x-table.th>Coordinates</x-table.th>
                        <x-table.th>Trip title</x-table.th>
                        <x-table.th align="right">Price per person</x-table.th>
                        <x-table.th align="right">Days</x-table.th>
                        <x-table.th>Added</x-table.th>
                        <x-table.th align="right"><span class="sr-only">Actions</span></x-table.th>
                    </tr>
                </thead>
                <tbody>
                    {{-- print the data in table format  --}}
                    @foreach ($destinations as $destination)
                        <tr class="hover:bg-sunken">
                            <x-table.td class="max-w-64">
                                <span class="block truncate font-medium text-ink">{{ $destination->name }}</span>
                                @if ($destination->description)
                                    <span class="block truncate text-xs text-ink-3">{{ $destination->description }}</span>
                                @endif
                            </x-table.td>
                            <x-table.td class="whitespace-nowrap">{{ $destination->country }}</x-table.td>
                            <x-table.td class="whitespace-nowrap font-mono text-[13px]">{{ number_format((float) $destination->latitude, 4) }}, {{ number_format((float) $destination->longitude, 4) }}</x-table.td>
                            <x-table.td>{{ $destination->title }}</x-table.td>
                            <x-table.td align="right">{{ config('tripdesk.currency.code') }} {{ number_format((float) $destination->base_price, 2) }}</x-table.td>
                            <x-table.td align="right">{{ $destination->duration_days }}</x-table.td>
                            <x-table.td class="whitespace-nowrap">{{ $destination->created_at->format('j M Y') }}</x-table.td>
                            <x-table.td align="right" class="whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <x-button variant="ghost" size="sm" :href="route('agent.destinations.edit', $destination)">Edit<span class="sr-only"> {{ $destination->name }}</span></x-button>
                                    <x-button variant="ghost" size="sm" type="button" class="text-danger-600! hover:bg-danger-50! hover:text-danger-700!" data-drawer-open="delete-destination-{{ $destination->id }}">Delete<span class="sr-only"> {{ $destination->name }}</span></x-button>
                                </div>
                            </x-table.td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
        </x-panel>

        @foreach ($destinations as $destination)
            <x-destination.delete-dialog :id="'delete-destination-'.$destination->id" :destination="$destination" />
        @endforeach

        @if ($destinations->hasPages())
            <div class="mt-4">{{ $destinations->links() }}</div>
        @endif
    @endif
</x-layouts.agent>
