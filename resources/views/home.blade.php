<x-layouts.public title="Travel packages from local agencies" description="Compare travel packages by destination, duration, departure and price.">
    <div class="mx-auto grid max-w-[1280px] lg:grid-cols-[300px_minmax(0,1fr)]">
        <aside class="border-b border-line bg-surface px-5 py-9 sm:px-8 lg:min-h-[calc(100vh-4rem)] lg:border-r lg:border-b-0 lg:px-8 lg:py-12">
            <p class="text-xs font-semibold uppercase tracking-[.12em] text-brand-700">TripDesk catalogue</p>
            <h1 class="mt-4 font-display text-5xl leading-none text-ink">Trips.</h1>
            <p class="mt-5 max-w-sm text-sm leading-6 text-ink-2">Compare dates, seats and starting prices from travel agencies.</p>

            <form action="{{ route('home') }}" method="GET" role="search" class="mt-8">
                <label for="catalogue-search" class="block text-sm font-medium text-ink">Destination or trip</label>
                <input id="catalogue-search" name="q" type="search" value="{{ $search }}" placeholder="Search packages" autocomplete="off" class="mt-2 min-h-11 w-full rounded-md border border-line-strong bg-white px-3 text-sm text-ink placeholder:text-ink-3 focus:border-brand-600 focus:outline-none">
                <div class="mt-3"><x-button icon="search" block>Search trips</x-button></div>
            </form>

            @if ($search !== '')
                <a href="{{ route('home') }}" class="mt-4 inline-flex min-h-11 items-center text-sm font-medium text-brand-700 underline-offset-4 hover:underline">Clear search</a>
            @endif

            <div class="mt-10 hidden border-t border-line pt-5 text-xs leading-5 text-ink-3 lg:block">
                <p>Prices are starting rates per person. Availability is based on the next departure with open seats.</p>
            </div>
        </aside>

        <section class="min-w-0 px-5 py-9 sm:px-8 lg:px-10 lg:py-12" aria-labelledby="packages-heading">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b-2 border-ink pb-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.12em] text-ink-3">Explore</p>
                    <h2 id="packages-heading" class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ $search !== '' ? 'Search results' : 'Available trips' }}</h2>
                    @if ($search !== '')
                        <p class="mt-1 text-sm text-ink-2">For “{{ $search }}”</p>
                    @endif
                </div>
                <p class="text-sm tabular text-ink-2">{{ $packages->total() }} {{ Str::plural('package', $packages->total()) }}</p>
            </div>

            @if ($packages->isEmpty())
                <div class="border-b border-line py-12">
                    @if ($search !== '')
                        <h3 class="text-lg font-semibold">No matching trips</h3>
                        <p class="mt-2 text-sm text-ink-2">Try a different destination or a shorter search term.</p>
                        <a href="{{ route('home') }}" class="mt-5 inline-flex min-h-11 items-center text-sm font-medium text-brand-700 underline-offset-4 hover:underline">Show all trips</a>
                    @else
                        <h3 class="text-lg font-semibold">No trips published yet</h3>
                        <p class="mt-2 text-sm text-ink-2">Travel agencies are setting up their packages.</p>
                        <a href="{{ route('register.agent') }}" class="mt-5 inline-flex min-h-11 items-center text-sm font-medium text-brand-700 underline-offset-4 hover:underline">Register your agency</a>
                    @endif
                </div>
            @else
                <div class="hidden grid-cols-[minmax(0,1fr)_170px_115px] gap-5 border-b border-line py-3 text-xs font-medium uppercase tracking-wide text-ink-3 md:grid">
                    <span>Trip and agency</span><span>Next departure</span><span class="text-right">From / person</span>
                </div>
                <div class="divide-y divide-line border-b border-line">
                    @foreach ($packages as $package)
                        <x-package-card :package="$package" />
                    @endforeach
                </div>
                <div class="mt-8">{{ $packages->links() }}</div>
            @endif
        </section>
    </div>
</x-layouts.public>
