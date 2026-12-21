@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        {{-- Summary info --}}
        <p class="text-center text-xs font-bold text-slate-500 sm:text-left">
            Menampilkan
            @if ($paginator->firstItem())
                <span class="font-extrabold text-slate-800">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            @else
                <span class="font-extrabold text-slate-800">{{ $paginator->count() }}</span>
            @endif
            dari
            <span class="font-extrabold text-emerald-700">{{ $paginator->total() }}</span>
            data
        </p>

        {{-- Page buttons --}}
        <div class="flex flex-wrap items-center justify-center gap-1.5">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-9 items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-extrabold text-slate-300 cursor-not-allowed">
                    <i class="ph-bold ph-caret-left"></i>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex h-9 items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 text-xs font-extrabold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <i class="ph-bold ph-caret-left"></i>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-9 w-8 items-center justify-center text-xs font-extrabold text-slate-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 px-2.5 font-display text-xs font-bold text-white shadow-sm shadow-emerald-600/30">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                                class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-xl border border-slate-200 bg-white px-2.5 font-display text-xs font-bold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex h-9 items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 text-xs font-extrabold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <i class="ph-bold ph-caret-right"></i>
                </a>
            @else
                <span class="inline-flex h-9 items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-extrabold text-slate-300 cursor-not-allowed">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <i class="ph-bold ph-caret-right"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
