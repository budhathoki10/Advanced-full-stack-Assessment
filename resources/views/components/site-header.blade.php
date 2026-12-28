{{--
    Top bar for the public catalogue and the traveller area.
    Desktop: inline links + account menu. Mobile: menu button opening a drawer with the same links.
--}}
@php
    $user = auth()->user();
    $links = [['Explore packages', route('home'), request()->routeIs('home')]];
    if ($user?->isCustomer()) {
        $links[] = ['My trips', route('customer.dashboard'), request()->routeIs('customer.*')];
    }
    if ($user?->isAgent()) {
        $links[] = ['Agent workspace', route('agent.dashboard'), false];
    }
@endphp

<header class="sticky top-0 z-30 border-b border-line bg-surface/90 backdrop-blur supports-[backdrop-filter]:bg-surface/80">
    <div class="mx-auto flex h-16 max-w-[1200px] items-center gap-6 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="rounded-md" aria-label="TripDesk home">
            <x-brand-logo />
        </a>

        <nav aria-label="Main" class="hidden md:block">
            <ul class="flex items-center gap-1">
                @foreach ($links as [$label, $href, $active])
                    <li>
                        <a href="{{ $href }}" @if ($active) aria-current="page" @endif @class([
                            'inline-flex h-9 items-center rounded-md px-3 text-sm font-medium transition-colors',
                            'bg-subtle text-ink' => $active,
                            'text-ink-2 hover:bg-subtle hover:text-ink' => ! $active,
                        ])>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="ml-auto hidden items-center gap-2 md:flex">
            @auth
                <details class="group relative">
                    <summary class="flex h-10 cursor-pointer list-none items-center gap-2.5 rounded-lg py-1 pr-2 pl-1 hover:bg-subtle [&::-webkit-details-marker]:hidden">
                        <span class="grid size-8 place-items-center rounded-full bg-brand-50 text-xs font-semibold text-brand-700" aria-hidden="true">{{ Str::of($user->name)->explode(' ')->map(fn ($p) => Str::substr($p, 0, 1))->take(2)->implode('') }}</span>
                        <span class="max-w-40 truncate text-sm font-medium">{{ $user->name }}</span>
                        <x-icon name="chevron-down" class="size-4 text-ink-3 transition-transform group-open:rotate-180" />
                        <span class="sr-only">Account menu</span>
                    </summary>
                    <div class="absolute right-0 mt-2 w-60 rounded-xl border border-line bg-surface p-1.5 shadow-pop">
                        <p class="px-3 pt-2 pb-2.5 text-xs text-ink-3">Signed in as<br><span class="text-sm font-medium break-all text-ink">{{ $user->email }}</span></p>
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-line pt-1.5">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm text-ink-2 hover:bg-subtle hover:text-ink">
                                <x-icon name="log-out" class="size-4" /> Log out
                            </button>
                        </form>
                    </div>
                </details>
            @else
                <x-button variant="ghost" :href="route('login')">Log in</x-button>
                <x-button :href="route('register')">Create account</x-button>
            @endauth
        </div>

        <button type="button" data-drawer-open="site-menu" aria-controls="site-menu" aria-expanded="false" class="-mr-2 ml-auto grid size-11 place-items-center rounded-lg text-ink-2 hover:bg-subtle md:hidden">
            <x-icon name="menu" label="Open menu" />
        </button>
    </div>
</header>

<x-drawer id="site-menu" label="Menu" side="right">
    <nav aria-label="Main" class="flex flex-col gap-1">
        @foreach ($links as [$label, $href, $active])
            <a href="{{ $href }}" @if ($active) aria-current="page" @endif @class([
                'flex min-h-11 items-center rounded-lg px-3 text-[15px] font-medium',
                'bg-subtle text-ink' => $active,
                'text-ink-2 hover:bg-subtle' => ! $active,
            ])>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="mt-6 border-t border-line pt-6">
        @auth
            <p class="text-sm font-medium">{{ $user->name }}</p>
            <p class="text-[13px] break-all text-ink-3">{{ $user->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <x-button variant="secondary" icon="log-out" block>Log out</x-button>
            </form>
        @else
            <div class="grid gap-2">
                <x-button :href="route('register')" block>Create account</x-button>
                <x-button variant="secondary" :href="route('login')" block>Log in</x-button>
            </div>
        @endauth
    </div>
</x-drawer>
