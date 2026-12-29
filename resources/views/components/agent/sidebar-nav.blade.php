{{--
    Agent navigation. An item appears only once its route exists, so the menu never links to
    unbuilt pages; later features light up automatically. $pendingCount comes from the view composer
    registered in AppServiceProvider.
--}}
@php
    $user = auth()->user();
    $agency = $user?->agency;
    $items = collect([
        ['Dashboard', 'agent.dashboard', 'agent.dashboard', 'dashboard', null],
        ['Bookings', 'agent.bookings.index', 'agent.bookings.*', 'ticket', $pendingCount ?? null],
        ['Packages', 'agent.packages.index', 'agent.packages.*', 'package', null],
        ['Add destination', 'agent.destinations.create', 'agent.destinations.*', 'map-pin', null],
        ['Reviews', 'agent.reviews.index', 'agent.reviews.*', 'star', null],
        ['Agency profile', 'agent.agency.edit', 'agent.agency.*', 'building', null],
    ])->filter(fn ($item) => Route::has($item[1]));
@endphp

<div {{ $attributes->class(['flex flex-col']) }}>
    @if ($agency)
        <div class="mb-4 rounded-lg border border-white/10 px-3 py-2.5">
            <p class="text-eyebrow font-semibold text-brand-300 uppercase">Agency</p>
            <p class="mt-0.5 truncate text-sm font-medium text-white">{{ $agency->name }}</p>
        </div>
    @endif

    <nav aria-label="Agent workspace">
        <ul class="space-y-0.5">
            @foreach ($items as [$label, $route, $pattern, $icon, $count])
                @php $active = request()->routeIs($pattern); @endphp
                <li>
                    <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif @class([
                        'flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-medium transition-colors focus-visible:outline-white lg:min-h-9',
                        'bg-white/10 text-white' => $active,
                        'text-brand-200 hover:bg-white/5 hover:text-white' => ! $active,
                    ])>
                        <x-icon :name="$icon" @class(['size-[18px]', 'text-white' => $active, 'text-brand-300' => ! $active]) />
                        <span class="flex-1">{{ $label }}</span>
                        @if ($count)
                            <span class="rounded-full bg-attention px-1.5 py-px font-mono text-[11px] font-medium text-ink">{{ $count }}<span class="sr-only"> waiting</span></span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="mt-auto border-t border-white/10 pt-4">
        <div class="flex items-center gap-3 px-1">
            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-800 text-xs font-semibold text-brand-100" aria-hidden="true">{{ Str::of($user->name)->explode(' ')->map(fn ($p) => Str::substr($p, 0, 1))->take(2)->implode('') }}</span>
            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-sm font-medium text-white">{{ $user->name }}</p>
                <p class="truncate text-xs text-brand-300">{{ $user->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-sm font-medium text-brand-200 hover:bg-white/5 hover:text-white focus-visible:outline-white lg:min-h-9">
                <x-icon name="log-out" class="size-[18px] text-brand-300" /> Log out
            </button>
        </form>
    </div>
</div>
