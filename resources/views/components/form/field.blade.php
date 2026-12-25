@props([
    'name',
    'label',
    'type' => 'text',
    'hint' => null,
    'optional' => false,
    'value' => null,
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $error = $errors->first($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $error ? $id.'-error' : null])->filter()->implode(' ');
    // Never echo passwords back into the page.
    $shownValue = $type === 'password' ? null : old($name, $value);
@endphp

<div>
    <label for="{{ $id }}" class="flex items-baseline justify-between text-sm font-medium text-slate-800">
        <span>{{ $label }}</span>
        @if ($optional)
            <span class="text-xs font-normal text-slate-500">Optional</span>
        @endif
    </label>

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($shownValue !== null) value="{{ $shownValue }}" @endif
        @unless ($optional) required @endunless
        @if ($error) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->class([
            'mt-1.5 block min-h-11 w-full rounded-lg border bg-white px-3.5 py-2 text-base text-slate-900 shadow-sm transition-colors placeholder:text-slate-400 sm:text-sm',
            'focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30',
            'border-slate-300 hover:border-slate-400' => ! $error,
            'border-red-500 focus:border-red-600 focus:ring-red-600/25' => $error,
        ]) }}
    >

    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-xs text-slate-600">{{ $hint }}</p>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm text-red-700">{{ $error }}</p>
    @endif
</div>
