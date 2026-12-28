{{-- Native select (keyboard and screen-reader behaviour come for free). Options: [value => label]. --}}
@use('App\View\FormControl')
@props([
    'name',
    'label',
    'options' => [],
    'placeholder' => null,
    'hint' => null,
    'optional' => false,
    'value' => null,
])

@php
    $id = $attributes->get('id', FormControl::id($name));
    $error = FormControl::error($errors, $name);
    $describedBy = FormControl::describedBy($id, $hint, $error);
    $selected = (string) old($name, $value);
@endphp

<x-form.group :id="$id" :label="$label" :hint="$hint" :error="$error" :optional="$optional">
    <div class="relative">
        <select
            id="{{ $id }}"
            name="{{ $name }}"
            @unless ($optional) required @endunless
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('id')->class([...FormControl::classes($error), 'min-h-11 appearance-none py-2 pr-9 pl-3 sm:min-h-10']) }}
        >
            @if ($placeholder)
                <option value="" @selected($selected === '')>{{ $placeholder }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
        <x-icon name="chevron-down" class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-ink-3" />
    </div>
</x-form.group>
