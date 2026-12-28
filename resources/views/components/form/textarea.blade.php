@use('App\View\FormControl')
@props([
    'name',
    'label',
    'hint' => null,
    'optional' => false,
    'value' => null,
    'rows' => 4,
])

@php
    $id = $attributes->get('id', FormControl::id($name));
    $error = FormControl::error($errors, $name);
    $describedBy = FormControl::describedBy($id, $hint, $error);
@endphp

<x-form.group :id="$id" :label="$label" :hint="$hint" :error="$error" :optional="$optional">
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @unless ($optional) required @endunless
        @if ($error) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->except('id')->class([...FormControl::classes($error), 'px-3 py-2.5 leading-6']) }}
    >{{ old($name, $value) }}</textarea>
</x-form.group>
