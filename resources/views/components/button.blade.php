{{--
    Button / link-button.
    - variant: primary | secondary | ghost | destructive
    - size: md (40px) | sm (32px). md meets the 44px tap target on touch screens via min-h-11.
    - href: renders an <a> with the same look.
    - icon: leading Lucide icon name.
    - block: full width.
    - loading-text: label shown while the form submits (see resources/js/app.js).
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'submit',
    'href' => null,
    'icon' => null,
    'block' => false,
    'loadingText' => null,
])

@php
    $variants = [
        'primary' => 'bg-brand-600 text-white shadow-xs hover:bg-brand-700 active:bg-brand-800',
        'secondary' => 'border border-line-strong bg-surface text-ink shadow-xs hover:bg-sunken active:bg-subtle',
        'ghost' => 'text-ink-2 hover:bg-subtle hover:text-ink active:bg-line',
        'destructive' => 'bg-danger-600 text-white shadow-xs hover:bg-danger-700 active:bg-danger-700',
    ];
    $sizes = [
        'md' => 'min-h-11 sm:min-h-10 px-4 gap-2 text-sm',
        'sm' => 'min-h-9 sm:min-h-8 px-3 gap-1.5 text-[13px]',
    ];
    $classes = [
        'inline-flex items-center justify-center rounded-lg font-medium whitespace-nowrap transition-colors duration-150 select-none',
        'focus-visible:outline-2 focus-visible:outline-offset-2',
        $variant === 'destructive' ? 'focus-visible:outline-danger-600' : 'focus-visible:outline-brand-600',
        'disabled:pointer-events-none disabled:border-transparent disabled:bg-subtle disabled:text-ink-3 disabled:shadow-none',
        'aria-disabled:pointer-events-none aria-disabled:bg-subtle aria-disabled:text-ink-3 aria-disabled:shadow-none',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        'w-full' => $block,
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-icon :name="$icon" class="size-4" />@endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button
        type="{{ $type }}"
        @if ($loadingText) data-loading-text="{{ $loadingText }}" @endif
        {{ $attributes->class($classes) }}
    >
        @if ($icon)<x-icon :name="$icon" class="size-4" />@endif
        <span data-button-label>{{ $slot }}</span>
    </button>
@endif
