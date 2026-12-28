{{--
    Session flash messages. Controllers use: ->with('success'|'error'|'warning'|'status', 'Message').
    Success/info are polite announcements; errors interrupt (role="alert").
--}}
@php
    $types = [
        'success' => ['check-circle', 'border-success-600/25 bg-success-50 text-success-600', 'status'],
        'status' => ['info', 'border-brand-600/20 bg-brand-50 text-brand-800', 'status'],
        'warning' => ['alert-triangle', 'border-warning-600/25 bg-warning-50 text-warning-600', 'status'],
        'error' => ['alert', 'border-danger-600/25 bg-danger-50 text-danger-700', 'alert'],
    ];
@endphp

@foreach ($types as $key => [$icon, $classes, $role])
    @if (session()->has($key))
        <div data-flash role="{{ $role }}" {{ $attributes->class(['flex items-start gap-3 rounded-lg border px-4 py-3 text-sm', $classes]) }}>
            <x-icon :name="$icon" class="mt-0.5 size-4" />
            <p class="flex-1 text-ink">{{ session($key) }}</p>
            <button type="button" data-flash-dismiss class="-m-1.5 grid size-8 shrink-0 place-items-center rounded-md text-ink-3 hover:bg-black/5 hover:text-ink">
                <x-icon name="x" class="size-4" label="Dismiss message" />
            </button>
        </div>
    @endif
@endforeach
