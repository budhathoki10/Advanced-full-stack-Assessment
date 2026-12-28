{{-- Dashboard figure. `trend` (up | down | neutral) colours the optional delta chip. --}}
@props(['label', 'value', 'icon' => null, 'delta' => null, 'trend' => 'neutral', 'caption' => null])

<div {{ $attributes->class(['rounded-xl border border-line bg-surface px-5 py-4']) }}>
    <p class="flex items-center gap-2 text-[13px] font-medium text-ink-2">
        @if ($icon)<x-icon :name="$icon" class="size-4 text-ink-3" />@endif
        {{ $label }}
    </p>
    <p class="tabular mt-2 text-[28px] leading-9 font-semibold tracking-tight text-ink">{{ $value }}</p>
    @if ($delta || $caption)
        <p class="mt-1.5 flex items-center gap-2 text-[13px] text-ink-3">
            @if ($delta)
                <span @class([
                    'rounded-md px-1.5 py-0.5 font-mono text-xs',
                    'bg-success-50 text-success-600' => $trend === 'up',
                    'bg-danger-50 text-danger-600' => $trend === 'down',
                    'bg-subtle text-ink-2' => $trend === 'neutral',
                ])>{{ $delta }}</span>
            @endif
            {{ $caption }}
        </p>
    @endif
</div>
