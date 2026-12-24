@props(['inverse' => false])

<span {{ $attributes->class(['inline-flex items-center gap-2.5 font-semibold tracking-tight', $inverse ? 'text-white' : 'text-slate-900']) }}>
    <svg class="size-8 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
        <rect width="32" height="32" rx="8" class="{{ $inverse ? 'fill-white' : 'fill-brand-600' }}" />
        <path d="M16 6.5 20.5 16 16 25.5 11.5 16 16 6.5Z" class="{{ $inverse ? 'fill-brand-700' : 'fill-white' }}" />
        <circle cx="16" cy="16" r="1.8" class="{{ $inverse ? 'fill-white' : 'fill-brand-600' }}" />
    </svg>
    <span class="text-lg">TripDesk</span>
</span>
