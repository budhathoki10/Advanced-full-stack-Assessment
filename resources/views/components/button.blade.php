@props([
    'variant' => 'primary',
    'type' => 'submit',
    'loadingText' => null,
])

@php
    $styles = [
        'primary' => 'bg-brand-600 text-white shadow-sm hover:bg-brand-700 active:bg-brand-800',
        'secondary' => 'border border-slate-300 bg-white text-slate-800 hover:bg-slate-50 active:bg-slate-100',
    ][$variant] ?? '';
@endphp

<button
    type="{{ $type }}"
    @if ($loadingText) data-loading-text="{{ $loadingText }}" @endif
    {{ $attributes->class([
        'inline-flex min-h-11 w-full items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors',
        'disabled:cursor-not-allowed disabled:opacity-60',
        $styles,
    ]) }}
>
    {{ $slot }}
</button>
