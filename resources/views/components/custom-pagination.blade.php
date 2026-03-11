@props(['paginator'])

@if ($paginator->hasPages())
    <div class="custom-pagination">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="pagination-item disabled">
                <span class="pagination-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Previous
                </span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination-item" rel="prev">
                <span class="pagination-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Previous
                </span>
            </a>
        @endif

        {{-- First Page --}}
        @if ($paginator->currentPage() > 3)
            <a href="{{ $paginator->url(1) }}" class="pagination-item">
                <span class="pagination-link">1</span>
            </a>
        @endif

        {{-- Three Dots --}}
        @if ($paginator->currentPage() > 4)
            <span class="pagination-item dots">
                <span class="pagination-link">...</span>
            </span>
        @endif

        {{-- Page Numbers --}}
        @for ($page = max(1, $paginator->currentPage() - 2); $page <= min($paginator->lastPage(), $paginator->currentPage() + 2); $page++)
            @if ($page == $paginator->currentPage())
                <span class="pagination-item active">
                    <span class="pagination-link">{{ $page }}</span>
                </span>
            @else
                <a href="{{ $paginator->url($page) }}" class="pagination-item">
                    <span class="pagination-link">{{ $page }}</span>
                </a>
            @endif
        @endfor

        {{-- Three Dots --}}
        @if ($paginator->currentPage() < $paginator->lastPage() - 3)
            <span class="pagination-item dots">
                <span class="pagination-link">...</span>
            </span>
        @endif

        {{-- Last Page --}}
        @if ($paginator->currentPage() < $paginator->lastPage() - 2)
            <a href="{{ $paginator->url($paginator->lastPage()) }}" class="pagination-item">
                <span class="pagination-link">{{ $paginator->lastPage() }}</span>
            </a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination-item" rel="next">
                <span class="pagination-link">
                    Next
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </span>
            </a>
        @else
            <span class="pagination-item disabled">
                <span class="pagination-link">
                    Next
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </span>
            </span>
        @endif
    </div>

    {{-- Pagination Info --}}
    <div class="pagination-info">
        <span class="pagination-text">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
        </span>
        <span class="pagination-divider">|</span>
        <span class="pagination-text">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </span>
    </div>
@endif
