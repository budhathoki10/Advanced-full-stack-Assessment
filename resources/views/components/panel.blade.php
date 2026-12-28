{{-- Bordered surface with an optional header row (title, description, header actions). --}}
@props(['title' => null, 'description' => null, 'padded' => true])

@php $headingId = $title ? 'panel-'.Str::slug($title) : null; @endphp

<section @if ($headingId) aria-labelledby="{{ $headingId }}" @endif {{ $attributes->class(['overflow-hidden rounded-xl border border-line bg-surface']) }}>
    @if ($title)
        <div class="flex items-start justify-between gap-4 border-b border-line px-5 py-4">
            <div>
                <h2 id="{{ $headingId }}" class="text-[15px] font-semibold text-ink">{{ $title }}</h2>
                @if ($description)
                    <p class="mt-0.5 text-[13px] text-ink-3">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    <div @class(['p-5' => $padded])>{{ $slot }}</div>
</section>
