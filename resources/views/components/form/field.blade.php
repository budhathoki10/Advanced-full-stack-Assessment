{{-- Text-like input (text, email, password, tel, number, date, search) with label, hint and error. --}}
@use('App\View\FormControl')
@props([
    'name',
    'label',
    'type' => 'text',
    'hint' => null,
    'optional' => false,
    'value' => null,
    'icon' => null,
])

@php
    $id = $attributes->get('id', FormControl::id($name));
    $error = FormControl::error($errors, $name);
    $describedBy = FormControl::describedBy($id, $hint, $error);
    // Never echo passwords back into the page.
    $shownValue = $type === 'password' ? null : old($name, $value);
@endphp

<x-form.group :id="$id" :label="$label" :hint="$hint" :error="$error" :optional="$optional">
    <div class="relative">
        @if ($icon)
            <x-icon :name="$icon" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-ink-3" />
        @endif
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($shownValue !== null) value="{{ $shownValue }}" @endif
            @unless ($optional) required @endunless
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('id')->class([...FormControl::classes($error), 'min-h-11 py-2 sm:min-h-10', $icon ? 'pl-9 pr-3' : 'px-3']) }}
        >
    </div>
</x-form.group>
