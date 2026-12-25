@props([
    'paginator',
    'label' => 'proyek',
    'navigationLabel' => 'Paginasi galeri proyek',
    'id' => 'pagination-bar',
])

@if ($paginator->total() > 0)
    <nav id="{{ $id }}" aria-label="{{ $navigationLabel }}" class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-outline-subtle">
        <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $label }}
        </p>

        <div class="flex flex-wrap items-center gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center justify-center min-h-touch-min px-3 sm:px-4 py-2 rounded border border-outline-subtle bg-surface-card text-on-surface-muted opacity-60 cursor-not-allowed font-label text-label-md">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center min-h-touch-min px-3 sm:px-4 py-2 rounded border border-outline-subtle bg-surface-card text-on-surface hover:border-primary hover:text-primary font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    Sebelumnya
                </a>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="inline-flex items-center justify-center min-h-touch-min min-w-[44px] px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md tabular-nums">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="inline-flex items-center justify-center min-h-touch-min min-w-[44px] px-3 py-2 rounded border border-outline-subtle bg-surface-card text-on-surface hover:border-primary hover:text-primary font-label text-label-md tabular-nums transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center min-h-touch-min px-3 sm:px-4 py-2 rounded border border-outline-subtle bg-surface-card text-on-surface hover:border-primary hover:text-primary font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center justify-center min-h-touch-min px-3 sm:px-4 py-2 rounded border border-outline-subtle bg-surface-card text-on-surface-muted opacity-60 cursor-not-allowed font-label text-label-md">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
