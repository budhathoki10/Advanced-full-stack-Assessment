{{--
    Column header. Sortable when `sort` is given: renders a link that toggles ?sort=&direction= and sets
    aria-sort so screen readers announce the current order.
--}}
@props(['sort' => null, 'align' => 'left'])

@php
    $current = request('sort');
    $direction = request('direction') === 'desc' ? 'desc' : 'asc';
    $active = $sort && $current === $sort;
    $next = $active && $direction === 'asc' ? 'desc' : 'asc';
@endphp

<th
    scope="col"
    @if ($sort) aria-sort="{{ $active ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}" @endif
    {{ $attributes->class(['h-10 border-b border-line bg-sunken px-4 text-xs font-medium whitespace-nowrap text-ink-3', 'text-right' => $align === 'right']) }}
>
    @if ($sort)
        <a href="{{ request()->fullUrlWithQuery(['sort' => $sort, 'direction' => $next, 'page' => null]) }}" @class(['-mx-1 inline-flex items-center gap-1 rounded px-1 py-0.5 hover:text-ink', 'text-ink' => $active])>
            {{ $slot }}
            <x-icon :name="$active ? ($direction === 'asc' ? 'arrow-up' : 'arrow-down') : 'chevron-up-down'" class="size-3.5" />
        </a>
    @else
        {{ $slot }}
    @endif
</th>
