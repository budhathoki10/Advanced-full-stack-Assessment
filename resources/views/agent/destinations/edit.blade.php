<x-layouts.agent title="Edit destination">
    <div class="max-w-2xl">
        <x-page-header eyebrow="Destinations" title="Edit {{ $destination->name }}" description="Changes apply everywhere this destination is used." />

        <x-destination.form :action="route('agent.destinations.update', $destination)" method="PUT" submit="Save changes" :destination="$destination" />
    </div>

</x-layouts.agent>
