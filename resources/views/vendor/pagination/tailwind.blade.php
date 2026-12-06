
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="صفحه‌بندی" class="w-full mb-5">
        <div class="flex flex-row-reverse flex-wrap items-center justify-center gap-2">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 text-sm rounded-lg border-1 border-slate-200 text-slate-400 bg-slate-50 cursor-not-allowed">
                    قبلی
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="px-3 py-2 text-sm rounded-lg border-1 border-slate-200 text-slate-600 bg-white hover:bg-slate-50 transition">
                    قبلی
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <span class="px-3 py-2 text-sm text-slate-400">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <span class="min-w-9 px-3 py-2 text-sm text-center rounded-lg bg-[#ff9018] text-white font-semibold">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="min-w-9 in-fa px-3 py-2 text-sm text-center rounded-lg border-1 border-slate-200 bg-white text-slate-600 hover:border-[#ff9018] hover:text-[#ff9018] transition">
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="px-3 py-2 text-sm rounded-lg border-1 border-slate-200 text-slate-600 bg-white hover:bg-slate-50 transition">
                    بعدی
                </a>
            @else
                <span class="px-3 py-2 text-sm rounded-lg border-1 border-slate-200 text-slate-400 bg-slate-50 cursor-not-allowed">
                    بعدی
                </span>
            @endif

        </div>
    </nav>
@endif
