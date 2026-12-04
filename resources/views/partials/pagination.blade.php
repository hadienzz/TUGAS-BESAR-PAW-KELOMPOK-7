@if ($items->hasPages())
    <nav class="pagination" aria-label="Paginasi">
        @if ($items->previousPageUrl())<a class="button" href="{{ $items->previousPageUrl() }}">Sebelumnya</a>@endif
        <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
        @if ($items->nextPageUrl())<a class="button" href="{{ $items->nextPageUrl() }}">Berikutnya</a>@endif
    </nav>
@endif
