{{-- A single error is already shown next to its field; the banner is for forms with several. --}}
@if ($errors->count() > 1)
    <div role="alert" class="mb-6 flex gap-3 rounded-lg border border-danger-600/25 bg-danger-50 px-4 py-3 text-sm text-danger-700">
        <x-icon name="alert" class="mt-0.5 size-4" />
        <p>Please fix the {{ $errors->count() }} highlighted fields and try again.</p>
    </div>
@endif
