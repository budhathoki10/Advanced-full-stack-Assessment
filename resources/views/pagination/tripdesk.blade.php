{{-- Pagination: result range + previous/next on every size, page numbers from sm up. --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-4 border-t border-line pt-4">
        <p class="text-[13px] text-ink-3">
            Showing <span class="tabular font-medium text-ink">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            of <span class="tabular font-medium text-ink">{{ $paginator->total() }}</span>
        </p>

        <div class="flex items-center gap-1">
            @php $btn = 'inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg px-2 text-sm font-medium sm:min-h-9 sm:min-w-9'; @endphp

            @if ($paginator->onFirstPage())
                <span class="{{ $btn }} text-ink-3/50" aria-disabled="true"><x-icon name="chevron-left" class="size-4" label="Previous page" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $btn }} text-ink-2 hover:bg-subtle"><x-icon name="chevron-left" class="size-4" label="Previous page" /></a>
            @endif

            <div class="hidden items-center gap-1 sm:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="{{ $btn }} text-ink-3">{{ $element }}</span>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $btn }} tabular bg-ink text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $btn }} tabular text-ink-2 hover:bg-subtle" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $btn }} text-ink-2 hover:bg-subtle"><x-icon name="chevron-right" class="size-4" label="Next page" /></a>
            @else
                <span class="{{ $btn }} text-ink-3/50" aria-disabled="true"><x-icon name="chevron-right" class="size-4" label="Next page" /></span>
            @endif
        </div>
    </nav>
@endif
