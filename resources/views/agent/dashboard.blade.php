@use('App\Support\Money')

<x-layouts.agent title="Dashboard">
    <x-page-header eyebrow="{{ $agency->name }}" title="Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ Str::before(auth()->user()->name, ' ') }}" description="What needs your attention across {{ $agency->name }} today.">
    </x-page-header>

    <section aria-label="Key figures" class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat label="Pending requests" icon="inbox" :value="$stats['pending']" caption="Waiting for you to confirm or reject" />
        <x-stat label="Confirmed bookings" icon="check-circle" :value="$stats['confirmed']" caption="Upcoming, seats held" />
        <x-stat label="Payments recorded" icon="wallet" :value="Money::format($stats['collected'])" caption="All time, offline payments" />
        <x-stat label="Published destinations" icon="package" :value="$stats['published'].' / '.$stats['destinations']" caption="Visible in the catalogue" />
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <x-panel title="Needs your action" description="Oldest booking requests first" :padded="false">
            @if ($pendingBookings->isEmpty())
                <x-empty-state icon="check-circle" title="You're all caught up" description="New booking requests from travellers will appear here." />
            @else
                <x-table label="Pending booking requests">
                    <thead>
                        <tr>
                            <x-table.th>Reference</x-table.th>
                            <x-table.th>Traveller</x-table.th>
                            <x-table.th>Package</x-table.th>
                            <x-table.th>Departure</x-table.th>
                            <x-table.th align="right">Total</x-table.th>
                            <x-table.th>Status</x-table.th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingBookings as $booking)
                            <tr class="hover:bg-sunken">
                                <x-table.td class="whitespace-nowrap font-mono text-[13px] text-ink">{{ $booking->reference }}</x-table.td>
                                <x-table.td>
                                    <span class="block whitespace-nowrap font-medium text-ink">{{ $booking->customer->name }}</span>
                                    <span class="text-xs text-ink-3">{{ $booking->travellers }} {{ Str::plural('traveller', $booking->travellers) }}</span>
                                </x-table.td>
                                <x-table.td class="max-w-56 truncate">{{ $booking->departure->destination->title }}</x-table.td>
                                <x-table.td class="whitespace-nowrap">{{ $booking->departure->departs_on->format('j M Y') }}</x-table.td>
                                <x-table.td align="right" class="whitespace-nowrap font-medium text-ink">{{ Money::format($booking->total_price) }}</x-table.td>
                                <x-table.td><x-status-badge :status="$booking->status" /></x-table.td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table>
            @endif
        </x-panel>

        <x-panel title="Upcoming departures" description="Seats taken of capacity" :padded="false">
            @if ($upcomingDepartures->isEmpty())
                <x-empty-state icon="calendar" title="No departures scheduled" description="Add departure dates to a package so travellers can book it." />
            @else
                <ul class="divide-y divide-line">
                    @foreach ($upcomingDepartures as $departure)
                        @php $pct = $departure->capacity ? round($departure->seats_taken / $departure->capacity * 100) : 0; @endphp
                        <li class="px-5 py-3.5">
                            <div class="flex items-baseline justify-between gap-3">
                                <p class="truncate text-sm font-medium text-ink">{{ $departure->destination->title }}</p>
                                <p class="tabular shrink-0 font-mono text-xs text-ink-2">{{ $departure->seats_taken }}/{{ $departure->capacity }}</p>
                            </div>
                            <p class="mt-0.5 text-xs text-ink-3">{{ $departure->departs_on->format('D j M') }} – {{ $departure->returns_on->format('j M Y') }}</p>
                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-subtle" role="meter" aria-label="Seats taken" aria-valuemin="0" aria-valuemax="{{ $departure->capacity }}" aria-valuenow="{{ $departure->seats_taken }}">
                                <div @class(['h-full rounded-full', 'bg-warning-600' => $pct >= 85, 'bg-brand-600' => $pct < 85]) style="width: {{ $pct }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-panel>
    </div>

    <x-panel title="Agency profile" class="mt-6">
        <x-slot:actions><x-button variant="secondary" size="sm" :href="route('agent.agency.edit')">Edit profile</x-button></x-slot:actions>
        <dl class="grid gap-x-8 gap-y-5 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <dt class="text-ink-3">Contact email</dt>
                <dd class="mt-0.5 font-medium break-words">{{ $agency->email }}</dd>
            </div>
            <div>
                <dt class="text-ink-3">Phone</dt>
                <dd class="mt-0.5 font-medium">{{ $agency->phone ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-ink-3">Location</dt>
                <dd class="mt-0.5 font-medium">{{ collect([$agency->city, $agency->country])->filter()->implode(', ') ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-ink-3">Agency handle</dt>
                <dd class="mt-0.5 font-mono text-[13px] font-medium break-all">{{ $agency->slug }}</dd>
            </div>
        </dl>
    </x-panel>
</x-layouts.agent>
