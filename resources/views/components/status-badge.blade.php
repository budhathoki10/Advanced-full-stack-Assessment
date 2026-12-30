{{--
    Status pill for BookingStatus, DestinationStatus and PaymentStatus (enum or its string value).
    The label is always written out, so colour is never the only signal.
--}}
@props(['status'])

@php
    $value = $status instanceof BackedEnum ? $status->value : (string) $status;
    $label = $status instanceof BackedEnum && method_exists($status, 'label') ? $status->label() : ucfirst($value);
    $tone = match ($value) {
        'pending', 'partial' => 'warning',
        'confirmed' => 'brand',
        'completed', 'published', 'paid' => 'success',
        'rejected' => 'danger',
        'unpaid' => 'outline',
        default => 'neutral', // cancelled, draft, refunded
    };
    $tones = [
        'warning' => ['bg-warning-50 text-warning-600', 'bg-warning-600'],
        'brand' => ['bg-brand-50 text-brand-700', 'bg-brand-600'],
        'success' => ['bg-success-50 text-success-600', 'bg-success-600'],
        'danger' => ['bg-danger-50 text-danger-600', 'bg-danger-600'],
        'outline' => ['bg-surface text-ink-2 ring-1 ring-inset ring-line-strong', 'ring-1 ring-ink-3'],
        'neutral' => ['bg-subtle text-ink-2', 'bg-ink-3'],
    ];
    [$pill, $dot] = $tones[$tone];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full py-0.5 pr-2.5 pl-2 text-xs font-medium whitespace-nowrap', $pill]) }}>
    <span class="size-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ $label }}
</span>
