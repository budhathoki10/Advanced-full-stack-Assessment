{{--
    Label + hint + error wrapper shared by every form control, so they all announce errors the same way.
    The control itself is the slot; give it id="{{ $id }}" and aria-describedby from the props below.
--}}
@props(['id', 'label', 'hint' => null, 'error' => null, 'optional' => false])

<div {{ $attributes }}>
    <label for="{{ $id }}" class="flex items-baseline justify-between gap-3 text-sm font-medium text-ink">
        <span>{{ $label }}</span>
        @if ($optional)
            <span class="text-xs font-normal text-ink-3">Optional</span>
        @endif
    </label>

    <div class="mt-1.5">{{ $slot }}</div>

    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-[13px] leading-5 text-ink-3">{{ $hint }}</p>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 flex items-start gap-1.5 text-[13px] leading-5 text-danger-600">
            <x-icon name="alert" class="mt-0.5 size-3.5" />
            <span>{{ $error }}</span>
        </p>
    @endif
</div>
