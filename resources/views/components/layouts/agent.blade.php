{{--
    Agent workspace: fixed deep-teal sidebar from lg up; below that a top bar whose menu button opens the
    same navigation in a drawer.
--}}
@props(['title'])

<x-layouts.base :title="$title">
    <div class="lg:grid lg:min-h-screen lg:grid-cols-[256px_minmax(0,1fr)]">
        <aside class="hidden bg-brand-950 lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col">
            <div class="flex h-16 shrink-0 items-center px-5">
                <a href="{{ route('agent.dashboard') }}" class="rounded-md focus-visible:outline-white" aria-label="TripDesk agent dashboard">
                    <x-brand-logo inverse />
                </a>
            </div>
            <x-agent.sidebar-nav class="flex-1 overflow-y-auto px-3 pb-4" />
        </aside>

        <div class="flex min-w-0 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-white/10 bg-brand-950 px-4 text-white lg:hidden">
                <button type="button" data-drawer-open="agent-menu" aria-controls="agent-menu" aria-expanded="false" class="-ml-2 grid size-11 place-items-center rounded-lg text-brand-200 hover:bg-white/10 focus-visible:outline-white">
                    <x-icon name="menu" label="Open navigation" />
                </button>
                <a href="{{ route('agent.dashboard') }}" class="rounded-md focus-visible:outline-white" aria-label="TripDesk agent dashboard">
                    <x-brand-logo inverse />
                </a>
            </header>

            <main id="main" class="mx-auto w-full max-w-[1200px] flex-1 px-4 py-10 sm:px-6 sm:py-14 lg:px-10">
                <x-flash class="mb-6" />
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-drawer id="agent-menu" label="Agent navigation" tone="dark">
        <x-agent.sidebar-nav class="-mx-1" />
    </x-drawer>
</x-layouts.base>
