{{--
    Data table shell. Scrolls sideways inside its own region on narrow screens (never the page), and that
    region is focusable so keyboard users can scroll it. Put <thead>/<tbody> markup in the slot.
--}}
@props(['label'])

<div role="region" aria-label="{{ $label }}" tabindex="0" {{ $attributes->class(['overflow-x-auto focus-visible:outline-offset-[-2px]']) }}>
    <table class="w-full min-w-[640px] border-collapse text-left text-sm">
        <caption class="sr-only">{{ $label }}</caption>
        {{ $slot }}
    </table>
</div>
