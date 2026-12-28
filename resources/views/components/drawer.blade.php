{{--
    Off-canvas panel built on <dialog>: focus is trapped while open, Escape closes it, focus returns to
    the trigger. Open it with any element carrying data-drawer-open="{id}" (see resources/js/app.js).
--}}
@props(['id', 'label', 'side' => 'left', 'tone' => 'light'])

<dialog
    id="{{ $id }}"
    data-drawer
    aria-label="{{ $label }}"
    @class([
        'm-0 h-dvh max-h-none w-[min(20rem,86vw)] max-w-none p-0 backdrop:bg-brand-950/45',
        'open:animate-[drawer-in-left_180ms_var(--ease-out-quart)]' => $side === 'left',
        'ml-auto open:animate-[drawer-in-right_180ms_var(--ease-out-quart)]' => $side === 'right',
        'bg-surface text-ink' => $tone === 'light',
        'bg-brand-950 text-white' => $tone === 'dark',
    ])
>
    <div class="flex h-full flex-col">
        <div @class(['flex h-16 shrink-0 items-center justify-between px-4', 'border-b border-line' => $tone === 'light', 'border-b border-white/10' => $tone === 'dark'])>
            <x-brand-logo :inverse="$tone === 'dark'" />
            <button type="button" data-drawer-close @class(['grid size-11 place-items-center rounded-lg', 'text-ink-2 hover:bg-subtle' => $tone === 'light', 'text-brand-200 hover:bg-white/10 focus-visible:outline-white' => $tone === 'dark'])>
                <x-icon name="x" label="Close menu" />
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-4">{{ $slot }}</div>
    </div>
</dialog>
