{{--
    Catalogue card. Expects the destination loaded with agency, reviews_avg_rating,
    reviews_count and upcoming departures (see HomeController).
--}}
@use('App\Support\Money')
@props(['destination'])

@php
    $next = $destination->departures->first(fn ($d) => $d->seats_available > 0);
    $seats = $next?->seats_available;
@endphp

<article {{ $attributes->class(['flex flex-col overflow-hidden rounded-xl border border-line bg-surface']) }}>
    <x-destination-cover :destination="$destination" class="aspect-[16/9]" />

    <div class="flex flex-1 flex-col px-4.5 pt-4 pb-4.5">
        <div class="flex items-center justify-between gap-3">
            <p class="truncate text-eyebrow font-semibold text-ink-3 uppercase">{{ collect([$destination?->country, $destination?->name])->filter()->implode(' · ') }}</p>
            @if ($destination->reviews_count)
                <p class="flex shrink-0 items-center gap-1 text-xs font-medium text-ink">
                    <x-icon name="star" class="size-3.5 fill-attention text-[#d9a532]" />
                    {{ number_format((float) $destination->reviews_avg_rating, 1) }}
                    <span class="text-ink-3">({{ $destination->reviews_count }})<span class="sr-only"> reviews</span></span>
                </p>
            @else
                <p class="shrink-0 text-xs text-ink-3">New</p>
            @endif
        </div>

        <h3 class="mt-1.5 text-base leading-6 font-semibold tracking-tight text-ink">{{ $destination->title }}</h3>

        <p class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-[13px] text-ink-2">
            <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-3.5 text-ink-3" />{{ $destination->duration_days }} {{ Str::plural('day', $destination->duration_days) }}</span>
            <span class="inline-flex min-w-0 items-center gap-1.5"><x-icon name="building" class="size-3.5 text-ink-3" /><span class="truncate">{{ $destination->agency?->name }}</span></span>
        </p>

        <div class="mt-auto pt-4"><div class="flex items-end justify-between gap-3 border-t border-line pt-3.5">
            <p class="leading-tight">
                <span class="block text-[13px] text-ink-3">From</span>
                <span class="tabular text-base font-semibold text-ink">{{ Money::format($destination->base_price) }}</span>
                <span class="text-[13px] text-ink-3">/ person</span>
            </p>
            <p class="text-right text-[13px] leading-tight">
                @if ($next)
                    <span class="block text-ink-2">Next: {{ $next->departs_on->format('j M') }}</span>
                    <span @class(['font-medium', 'text-warning-600' => $seats <= 6, 'text-ink-3' => $seats > 6])>{{ $seats }} {{ Str::plural('seat', $seats) }} left</span>
                @else
                    <span class="text-ink-3">No upcoming dates</span>
                @endif
            </p>
        </div></div>
    </div>
</article>
