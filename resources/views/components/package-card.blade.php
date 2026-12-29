@use('App\Support\Money')
@props(['package'])

@php
    $next = $package->departures->first(fn ($departure) => $departure->seats_available > 0);
    $seats = $next?->seats_available;
@endphp

<article {{ $attributes->class(['grid gap-4 py-5 md:grid-cols-[minmax(0,1fr)_170px_115px] md:gap-5 md:py-6']) }}>
    <div class="min-w-0">
        <p class="text-xs font-semibold uppercase tracking-wide text-brand-700">{{ collect([$package->destination?->country, $package->destination?->name])->filter()->implode(' / ') }}</p>
        <h3 class="mt-1.5 text-lg font-semibold leading-snug tracking-tight text-ink"><a href="{{ route('packages.show', $package) }}" class="underline-offset-4 hover:text-brand-700 hover:underline">{{ $package->title }}</a></h3>
        <p class="mt-1.5 flex flex-wrap gap-x-3 gap-y-1 text-sm text-ink-2">
            <span>{{ $package->duration_days }} {{ Str::plural('day', $package->duration_days) }}</span>
            <span aria-hidden="true" class="text-line-strong">/</span>
            <span>{{ $package->agency?->name }}</span>
            @if ($package->reviews_count)
                <span aria-hidden="true" class="text-line-strong">/</span>
                <span>{{ number_format((float) $package->reviews_avg_rating, 1) }} / 5 ({{ $package->reviews_count }})</span>
            @endif
        </p>
    </div>
    <div class="text-sm text-ink-2">
        @if ($next)
            <p class="font-medium text-ink">{{ $next->departs_on->format('j M Y') }}</p>
            <p class="mt-1">{{ $seats }} {{ Str::plural('seat', $seats) }} left</p>
        @else
            <p>No upcoming dates</p>
        @endif
    </div>
    <div class="md:text-right">
        <p class="tabular text-lg font-semibold text-ink">{{ Money::format($package->base_price) }}</p>
        <p class="text-xs text-ink-3">per person</p>
    </div>
</article>
