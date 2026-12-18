@if ($reviews->hasPages())
    <nav aria-label="Page navigation">
        <ul class="flex items-center gap-1.5">
            @if ($reviews->onFirstPage())
                <li>
                    <span class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-300 inline-flex items-center justify-center text-xs">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            @else
                <li>
                    <a class="pagination-link w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 inline-flex items-center justify-center text-xs transition"
                       href="{{ $reviews->previousPageUrl() }}{{ !empty($search) ? '&search=' . urlencode($search) : '' }}">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            @endif

            @foreach ($reviews->getUrlRange(1, $reviews->lastPage()) as $page => $url)
                @if ($page == $reviews->currentPage())
                    <li>
                        <span class="w-9 h-9 rounded-lg bg-slate-900 text-white font-bold inline-flex items-center justify-center text-xs">
                            {{ $page }}
                        </span>
                    </li>
                @else
                    <li>
                        <a class="pagination-link w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 inline-flex items-center justify-center text-xs transition"
                           href="{{ $url }}{{ !empty($search) ? '&search=' . urlencode($search) : '' }}">
                            {{ $page }}
                        </a>
                    </li>
                @endif
            @endforeach

            @if ($reviews->hasMorePages())
                <li>
                    <a class="pagination-link w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 inline-flex items-center justify-center text-xs transition"
                       href="{{ $reviews->nextPageUrl() }}{{ !empty($search) ? '&search=' . urlencode($search) : '' }}">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                <li>
                    <span class="w-9 h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-300 inline-flex items-center justify-center text-xs">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
