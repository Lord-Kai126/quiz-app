@if ($paginator->hasPages())
<nav class="pages">
    @if ($paginator->onFirstPage()) <span></span> @else <a href="{{ $paginator->previousPageUrl() }}">Previous</a> @endif
    <span class="muted">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages()) <a href="{{ $paginator->nextPageUrl() }}">Next</a> @else <span></span> @endif
</nav>
@endif
