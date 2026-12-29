{{-- A traveller's booking: package, reference, dates and both statuses. --}}
@use('App\Support\Money')
@props(['booking'])

@php
    $departure = $booking->departure;
    $package = $departure->package;
@endphp

<article class="flex flex-col gap-4 rounded-xl border border-line bg-surface p-3 sm:flex-row sm:items-center sm:pr-5">
    <x-package-cover :package="$package" coordinates-class="sm:hidden" class="aspect-[16/9] shrink-0 rounded-lg sm:aspect-auto sm:h-20 sm:w-32" />

    <div class="min-w-0 flex-1 px-1 sm:px-0">
        <div class="flex flex-wrap items-center gap-2">
            <h3 class="text-[15px] font-semibold text-ink">{{ $package->title }}</h3>
            <x-status-badge :status="$booking->status" />
        </div>
        <p class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-[13px] text-ink-2">
            <span class="font-mono text-ink">{{ $booking->reference }}</span>
            <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-3.5 text-ink-3" />{{ $departure->departs_on->format('j M') }} – {{ $departure->returns_on->format('j M Y') }}</span>
            <span class="inline-flex items-center gap-1.5"><x-icon name="users" class="size-3.5 text-ink-3" />{{ $booking->travellers }} {{ Str::plural('traveller', $booking->travellers) }}</span>
        </p>
    </div>

    <div class="flex items-center justify-between gap-4 border-t border-line px-1 pt-3 sm:block sm:border-0 sm:p-0 sm:text-right">
        <p class="tabular text-[15px] font-semibold text-ink">{{ Money::format($booking->total_price) }}</p>
        <p class="mt-0.5 flex items-center gap-2 text-[13px] text-ink-3 sm:justify-end">
            Payment <x-status-badge :status="$booking->payment_status" />
        </p>
        @if (in_array($booking->status, [\App\Enums\BookingStatus::Pending, \App\Enums\BookingStatus::Confirmed], true))
            <details class="mt-3 text-sm sm:text-right">
                <summary class="cursor-pointer font-medium text-danger-700">Cancel booking</summary>
                <p class="mt-2 text-xs text-ink-2">Cancel {{ $booking->reference }}? Confirmed seats will be released.</p>
                <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" class="mt-2">
                    @csrf
                    <x-button variant="destructive" size="sm">Yes, cancel booking</x-button>
                </form>
            </details>
        @endif
    </div>
</article>
