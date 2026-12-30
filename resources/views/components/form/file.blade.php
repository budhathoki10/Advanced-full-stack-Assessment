@use('App\View\FormControl')
@props(['name', 'label', 'hint' => null, 'optional' => false])

@php
    $id = $attributes->get('id', FormControl::id($name));
    $error = FormControl::error($errors, $name);
    $describedBy = FormControl::describedBy($id, $hint, $error);
@endphp

<x-form.group :id="$id" :label="$label" :hint="$hint" :error="$error" :optional="$optional">
    {{-- Browsers require users to select files again after validation errors. --}}
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="file"
        @unless ($optional) required @endunless
        @if ($error) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->except('id')->class([...FormControl::classes($error), 'min-h-11 px-3 py-2 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1 file:text-sm file:font-medium file:text-brand-800']) }}
    >
</x-form.group>
