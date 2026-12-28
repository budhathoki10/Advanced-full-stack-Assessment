{{-- Package image, or the generated contour plate when the agency has not uploaded one. --}}
@props(['package', 'coordinatesClass' => ''])

@php
    $destination = $package->destination;
@endphp

<div {{ $attributes->class(['relative overflow-hidden']) }}>
    @if ($package->image_path)
        <img src="{{ Storage::url($package->image_path) }}" alt="" loading="lazy" decoding="async" width="720" height="432" class="size-full object-cover">
    @else
        @php $art = App\View\ContourArt::make($destination?->name ?? $package->title); @endphp
        <svg viewBox="0 0 720 432" preserveAspectRatio="xMidYMid slice" class="size-full" aria-hidden="true" style="background: {{ $art['background'] }}">
            @foreach ($art['paths'] as $path)
                <path d="{{ $path['d'] }}" fill="none" stroke="{{ $art['line'] }}" stroke-opacity="{{ $path['index'] ? 0.95 : 0.5 }}" stroke-width="{{ $path['index'] ? 2.2 : 1.4 }}" />
            @endforeach
        </svg>
        @if ($destination?->latitude !== null)
            <p class="{{ trim('absolute bottom-3 left-3 whitespace-nowrap rounded px-1.5 py-0.5 font-mono text-[11px] '.$coordinatesClass) }}" style="color: {{ $art['ink'] }}; background: {{ $art['background'] }}d9">
                {{ number_format(abs($destination->latitude), 4) }}° {{ $destination->latitude >= 0 ? 'N' : 'S' }}
                · {{ number_format(abs($destination->longitude), 4) }}° {{ $destination->longitude >= 0 ? 'E' : 'W' }}
            </p>
        @endif
    @endif
</div>
