{{--
    Fields shared by the create and edit pages. Pass `destination` (a saved Destination) to edit it,
    or leave it out to start from an empty form. Failed validation re-fills the fields from old input.
--}}
@props(['action', 'submit', 'destination' => null, 'method' => 'POST'])

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-8 space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <x-form.error-summary />

    <x-form.field name="name" label="Destination name" placeholder="e.g. Pokhara" :value="$destination?->name" />
    <x-form.field name="country" label="Country" placeholder="e.g. Nepal" :value="$destination?->country" />
    <x-form.field name="title" label="Trip title" placeholder="e.g. Pokhara Adventure" :value="$destination?->title" />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-form.field name="base_price" label="Base price per person ({{ config('tripdesk.currency.code') }})" type="number" step="0.01" min="0.01" :value="$destination?->base_price" />
        <x-form.field name="duration_days" label="Duration (days)" type="number" min="1" max="365" step="1" :value="$destination?->duration_days" />
    </div>
    <x-form.textarea name="description" label="Description" :value="$destination?->description" optional />

    @php $imageUrl = $destination?->image_path ? Storage::disk('public')->url($destination->image_path) : ''; @endphp
    <div data-image-upload data-image-current-url="{{ $imageUrl }}">
        <x-form.file name="image" label="Cover image" accept="image/jpeg,image/png,image/webp" hint="JPEG, PNG or WebP, up to 2 MB. Leave empty to keep the current image." data-image-input optional />
        <div data-image-preview class="mt-3 aspect-[16/9] w-full max-w-md overflow-hidden rounded-lg border border-line bg-sunken" @if (! $imageUrl) hidden @endif>
            {{-- Show the current image if there is one, otherwise show nothing. The JS will fill in the preview when a new file is selected. --}}
            <img data-image-preview-image @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Destination cover preview" width="640" height="360" class="size-full object-cover">
        </div>
        <p data-image-preview-status role="status" class="mt-1.5 text-[13px] text-ink-3">{{ $imageUrl ? 'Current cover image.' : '' }}</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <x-form.field name="latitude" label="Latitude" type="number" step="any" min="-90" max="90" placeholder="e.g. 28.2096" hint="A number from -90 to 90." :value="$destination?->latitude" />
        <x-form.field name="longitude" label="Longitude" type="number" step="any" min="-180" max="180" placeholder="e.g. 83.9856" hint="A number from -180 to 180." :value="$destination?->longitude" />
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
        <x-button>{{ $submit }}</x-button>
        <x-button variant="secondary" :href="route('agent.destinations.index')">Cancel</x-button>
    </div>
</form>
