{{-- Empty list / no results. Says what is missing and offers the next step (the `action` slot). --}}
@props(['icon' => 'inbox', 'title', 'description' => null])

<div {{ $attributes->class(['flex flex-col items-center px-6 py-12 text-center sm:py-16']) }}>
    <div class="relative grid size-12 place-items-center rounded-xl border border-line bg-sunken text-ink-3">
        <x-icon :name="$icon" class="size-5" />
    </div>
    <h3 class="mt-4 text-base font-semibold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-sm text-sm leading-6 text-ink-2">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5 flex flex-wrap justify-center gap-2">{{ $action }}</div>
    @endisset
</div>
