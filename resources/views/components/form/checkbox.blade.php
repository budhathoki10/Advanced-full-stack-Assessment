{{-- Checkbox with its label as the click target (44px row on touch screens). --}}
@props(['name', 'label', 'value' => '1', 'checked' => false, 'hint' => null])

@php
    $id = $attributes->get('id', App\View\FormControl::id($name.'-'.$value));
    $isChecked = old() ? in_array((string) $value, array_map('strval', (array) old($name)), true) : $checked;
@endphp

<label for="{{ $id }}" class="flex min-h-11 cursor-pointer items-start gap-3 py-2.5 text-sm text-ink sm:min-h-0 sm:py-1">
    <input
        id="{{ $id }}"
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked($isChecked)
        {{ $attributes->except('id')->class(['mt-0.5 size-4 shrink-0 cursor-pointer rounded border-line-strong accent-brand-600']) }}
    >
    <span>
        {{ $label }}
        @if ($hint)
            <span class="mt-0.5 block text-[13px] text-ink-3">{{ $hint }}</span>
        @endif
    </span>
</label>
