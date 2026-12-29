@use('App\Support\Money')
<x-layouts.agent title="Bookings">
    <h1 class="text-2xl font-semibold">Booking requests</h1>
    <p class="mt-1 text-sm text-ink-2">Review requests for your agency's trips.</p>

    @forelse ($bookings as $booking)
        <div class="mt-5 rounded-xl border border-line bg-surface p-5">
            <div class="flex flex-wrap justify-between gap-3">
                <div><p class="font-semibold">{{ $booking->departure->package->title }}</p><p class="mt-1 text-sm text-ink-2">{{ $booking->customer->name }} · {{ $booking->travellers }} {{ Str::plural('traveller', $booking->travellers) }} · {{ $booking->departure->departs_on->format('j M Y') }}</p></div>
                <div class="text-sm"><p class="font-medium">{{ Money::format($booking->total_price) }}</p><p class="text-ink-2">{{ $booking->status->label() }}</p></div>
            </div>
            @if ($booking->notes)<p class="mt-4 border-t border-line pt-4 text-sm text-ink-2">{{ $booking->notes }}</p>@endif
            @if ($booking->status === \App\Enums\BookingStatus::Pending)
                <div class="mt-4 flex gap-2 border-t border-line pt-4">
                    <form method="POST" action="{{ route('agent.bookings.confirm', $booking) }}">@csrf <x-button>Confirm</x-button></form>
                    <form method="POST" action="{{ route('agent.bookings.reject', $booking) }}">@csrf <x-button variant="secondary">Reject</x-button></form>
                </div>
            @endif
        </div>
    @empty
        <div class="mt-8 rounded-xl border border-line bg-surface p-8"><p class="font-medium">No booking requests yet</p><p class="mt-2 text-sm text-ink-2">Requests from travellers will appear here.</p></div>
    @endforelse
    <div class="mt-6">{{ $bookings->links() }}</div>
</x-layouts.agent>
