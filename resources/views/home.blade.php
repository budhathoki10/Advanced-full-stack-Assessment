<x-layouts.public title="Travel packages from local agencies" description="Compare trekking, safari and city packages from travel agencies, see the full price and request a booking.">
    {{-- Hero: left-aligned copy and search; the contour plate on the right is the brand motif. --}}
    <section class="border-b border-line bg-surface">
        <div class="mx-auto grid max-w-[1200px] items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:gap-14 lg:px-8 lg:py-20">
            <div>
                <p class="text-eyebrow font-semibold text-brand-700 uppercase">Packages from verified agencies</p>
                <h1 class="mt-3 font-display text-[2.6rem] leading-[1.05] tracking-tight text-balance text-ink sm:text-display-lg">Plan the trip. We'll hold the seat.</h1>
                <p class="mt-4 max-w-xl text-base leading-7 text-ink-2">Every package lists its day-by-day itinerary, optional extras and remaining seats per departure, so you see the full price before you request a booking.</p>

                <form action="{{ route('home') }}" method="GET" role="search" class="mt-8 flex max-w-xl flex-col gap-2 rounded-xl border border-line-strong bg-surface p-2 shadow-xs sm:flex-row sm:items-center">
                    <label for="catalogue-search" class="sr-only">Search packages by name, destination or country</label>
                    <div class="relative flex-1">
                        <x-icon name="map-pin" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-ink-3" />
                        <input id="catalogue-search" name="q" type="search" value="{{ $search }}" placeholder="Where to? Try “Everest” or “Japan”" autocomplete="off"
                            class="block min-h-11 w-full rounded-lg border-0 bg-transparent pr-3 pl-9 text-base text-ink placeholder:text-ink-3 focus:ring-0 focus:outline-none sm:text-sm">
                    </div>
                    <x-button icon="search">Search</x-button>
                </form>
            </div>

            @php $art = App\View\ContourArt::make('Sagarmatha', 600, 480, 1); @endphp
            <div class="relative hidden aspect-[5/4] overflow-hidden rounded-2xl lg:block" style="background: {{ $art['background'] }}" aria-hidden="true">
                <svg viewBox="0 0 600 480" preserveAspectRatio="xMidYMid slice" class="absolute inset-0 size-full">
                    @foreach ($art['paths'] as $path)
                        <path d="{{ $path['d'] }}" fill="none" stroke="{{ $art['line'] }}" stroke-opacity="{{ $path['index'] ? 0.95 : 0.45 }}" stroke-width="{{ $path['index'] ? 1.6 : 1 }}" />
                    @endforeach
                </svg>
                <div class="absolute inset-x-6 bottom-6 flex items-end justify-between font-mono text-[11px] text-brand-200">
                    <span>27.9881° N · 86.9250° E</span>
                    <span>▲ 5,364 m</span>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1200px] px-4 pt-10 sm:px-6 lg:px-8" aria-labelledby="packages-heading">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="packages-heading" class="text-xl font-semibold tracking-tight">
                    @if ($search !== '')
                        Results for “{{ $search }}”
                    @else
                        Available packages
                    @endif
                </h2>
                <p class="mt-1 text-sm text-ink-3">{{ $destinations->total() }} {{ Str::plural('package', $destinations->total()) }}, newest first</p>
            </div>
            @if ($search !== '')
                <x-button variant="ghost" size="sm" icon="x" :href="route('home')">Clear search</x-button>
            @endif
        </div>

        @if ($destinations->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-line-strong bg-surface">
                @if ($search !== '')
                    <x-empty-state icon="search" title="No packages match “{{ $search }}”" description="Check the spelling, or search by country instead of a specific place.">
                        <x-slot:action><x-button variant="secondary" :href="route('home')">Show all packages</x-button></x-slot:action>
                    </x-empty-state>
                @else
                    <x-empty-state icon="compass" title="No packages published yet" description="Agencies are still setting up their trips. Check back soon, or list your own agency.">
                        <x-slot:action><x-button variant="secondary" :href="route('register.agent')">Register your agency</x-button></x-slot:action>
                    </x-empty-state>
                @endif
            </div>
        @else
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($destinations as $destination)
                    <x-destination-card :destination="$destination" />
                @endforeach
            </div>

            <div class="mt-8">{{ $destinations->links() }}</div>
        @endif
    </section>
</x-layouts.public>
