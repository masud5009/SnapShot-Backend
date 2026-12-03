@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div style="font-size:13px;color:var(--muted);">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </div>

        <ul style="display:flex;align-items:center;gap:6px;list-style:none;margin:0;padding:0;flex-wrap:wrap;">
            @if ($paginator->onFirstPage())
                <li><span class="btn btn-sm" style="opacity:0.45;cursor:default;">Previous</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-sm">Previous</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="btn btn-sm" style="opacity:0.6;cursor:default;">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="btn btn-sm btn-primary" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="btn btn-sm">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-sm">Next</a></li>
            @else
                <li><span class="btn btn-sm" style="opacity:0.45;cursor:default;">Next</span></li>
            @endif
        </ul>
    </nav>
@endif
