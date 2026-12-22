<div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-brand-border bg-white px-4 py-3 text-[13px] shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
    <p class="text-brand-navy-muted">
        @if ($paginator->total() > 0)
            Showing <span class="font-semibold text-brand-navy">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-brand-navy">{{ $paginator->lastItem() }}</span> of <span class="font-semibold text-brand-navy">{{ number_format($paginator->total()) }}</span> entries
        @else
            Showing 0 entries
        @endif
    </p>

    @if ($paginator->hasPages())
        <nav class="flex items-center gap-1" aria-label="Pagination">
            @if ($paginator->onFirstPage())
                <span class="rounded-lg border border-brand-border bg-[#f8fafb] px-3 py-1.5 text-[12.5px] font-semibold text-brand-navy-muted/50 cursor-not-allowed">&larr; Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">&larr; Prev</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span class="rounded-lg bg-brand-dark-green px-3 py-1.5 text-[12.5px] font-bold text-white">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">Next &rarr;</a>
            @else
                <span class="rounded-lg border border-brand-border bg-[#f8fafb] px-3 py-1.5 text-[12.5px] font-semibold text-brand-navy-muted/50 cursor-not-allowed">Next &rarr;</span>
            @endif
        </nav>
    @endif
</div>
