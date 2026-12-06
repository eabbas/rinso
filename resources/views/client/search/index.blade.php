@extends('client.document')
@section('title', 'رینسو | جست و جو')
@section('content')


    <main>
        <section class="w-[calc(100%-24px)] sm:w-[calc(100%-40px)] xl:max-w-[1240px] mx-auto py-8 sm:py-10 lg:py-11">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5 sm:mb-6">
                <div>
                    <div class="flex items-center gap-2 text-[10px] sm:text-[11px] text-slate-400 mb-2">
                        <span>خانه</span>
                        <span>/</span>
                        <span class="text-[#d97706]">جستجو</span>
                    </div>

                    <h2 class="text-[18px] sm:text-[22px] font-bold text-[#142033]">
                        <span class="inline-block w-1.5 h-5 rounded-full bg-[#ff9018] ml-2 align-middle"></span>
                        @if ($datas['title'] != '')
                            نتایج جستجو برای ( {{ $datas['title'] }} )
                        @else
                            جستجو
                        @endif
                    </h2>

                </div>
                <div class="w-full flex justify-between items-center gap-3">

                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex items-center gap-2 bg-white border border-slate-200/80 rounded-xl px-3 py-2 shadow-sm hover:border-slate-300 transition-colors">

                            <svg class="w-4 h-4 text-slate-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 7h12M8 12h8M8 17h4M4 7h.01M4 12h.01M4 17h.01" />
                            </svg>

                            <span class="text-[11px] sm:text-xs text-slate-500 shrink-0 font-medium">
                                مرتب‌سازی
                            </span>

                            <span class="w-px h-4 bg-slate-200"></span>

                            <select id="sortType"
                                class="bg-transparent text-[11px] sm:text-xs text-slate-700 font-bold outline-none cursor-pointer border-none focus:ring-0 p-0 pl-1">
                                <option value="desc">جدید به قدیمی</option>
                                <option value="asc">قدیمی به جدید</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" onclick="openFilters()"
                        class="w-10 h-10 flex items-center justify-center text-slate-500 bg-white border border-slate-200 rounded-xl lg:hidden hover:text-[#ff9018] hover:border-[#ff9018]/40 active:scale-95 transition-all"
                        aria-label="باز کردن فیلترها">

                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z" />
                        </svg>
                    </button>

                </div>
            </div>
            <div
                class="layout grid grid-cols-1 md:grid-cols-[220px_minmax(0,1fr)] lg:grid-cols-[245px_minmax(0,1fr)] gap-4 lg:gap-6 items-start">
                <div id="filterBackdrop" onclick="closeFilters()"
                    class="hidden fixed inset-0 bg-slate-950/50 backdrop-blur-[2px] z-50 lg:hidden">
                </div>
                <aside id="filterSidebar"
                    class="sidebar hidden lg:block bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 order-1
                        fixed left-3 right-3 top-1/2 -translate-y-1/2 z-[60]
                        max-h-[calc(100vh-250px)] lg:max-h-full overflow-y-auto shadow-2xl
                        lg:static lg:translate-y-0 lg:h-auto lg:overflow-visible lg:shadow-none">

                    {{-- هدر فیلترها --}}
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">

                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#ff9018] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M7 12h10m-7 7h4" />
                                </svg>
                            </div>

                            <h3 class="font-bold text-[13px] sm:text-[14px] text-[#142033]">
                                فیلتر نتایج
                            </h3>
                        </div>

                        <div class="flex items-center gap-3">
                            <button id="clearFilters"
                                class="text-[10px] cursor-pointer sm:text-[11px] text-[#e47b0b] hover:underline">
                                حذف فیلترها
                            </button>

                            <button type="button" onclick="closeFilters()"
                                class="lg:hidden w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">

                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- تاریخ ثبت صفحه --}}
                    <div class="py-4 border-b border-slate-100">

                        <h4 class="text-[11px] sm:text-[12px] font-bold text-slate-700 mb-3">
                            تاریخ ثبت صفحه
                        </h4>

                        <div class="space-y-3">

                            <div>
                                <label for="fromDate" class="block text-[10px] sm:text-[11px] text-slate-500 mb-1.5">
                                    از تاریخ
                                </label>

                                <input type="text" data-jdp value="1405/01/01" id="fromDate" dir="ltr"
                                    class="w-full in-fa bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-[11px] sm:text-[12px] text-slate-700 outline-none focus:border-[#ff9018] focus:ring-2 focus:ring-orange-500/10 transition">
                            </div>

                            <div>
                                <label for="toDate" class="block text-[10px] sm:text-[11px] text-slate-500 mb-1.5">
                                    تا تاریخ
                                </label>

                                <input type="text" data-jdp id="toDate" dir="ltr"
                                    value="{{ implode('/', explode('-', explode(' ', verta())[0])) }}"
                                    class="w-full bg-slate-50 in-fa border border-slate-200 rounded-xl px-3 py-2.5 text-[11px] sm:text-[12px] text-slate-700 outline-none focus:border-[#ff9018] focus:ring-2 focus:ring-orange-500/10 transition">
                            </div>

                        </div>
                    </div>

                    {{-- شبکه‌های اجتماعی --}}
                    <div class="py-4 border-b border-slate-100">

                        <button type="button" class="filter-toggle w-full flex items-center justify-between text-right"
                            aria-expanded="false">

                            <h4 class="text-[11px] sm:text-[12px] font-bold text-slate-700">
                                شبکه‌های اجتماعی
                            </h4>

                            <svg class="filter-arrow w-4 h-4 text-slate-400 transition-transform duration-300"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="filter-content hidden pt-3 max-h-60 overflow-y-auto space-y-1.5 [&::-webkit-scrollbar]:w-thin [&::-webkit-scrollbar-thumb]:bg-slate-200 [&::-webkit-scrollbar-thumb]:rounded-lg">

                            @foreach ($socialMedias as $socialMedia)
                                <label
                                    class="flex items-center gap-2.5 py-2 text-[12px] sm:text-[13px] text-slate-600 cursor-pointer">

                                    <input type="checkbox" value="{{ $socialMedia->title }}"
                                        class="social-filter accent-[#ff9018] w-4 h-4 socialMedias"
                                        data-social-media-id="{{ $socialMedia->id }}">

                                    {{ $socialMedia->title }}

                                </label>
                            @endforeach

                        </div>
                    </div>

                    {{-- دسته‌بندی‌ها --}}
                    <div class="pt-4">

                        <button type="button" class="filter-toggle w-full flex items-center justify-between text-right"
                            aria-expanded="false">

                            <h4 class="text-[11px] sm:text-[12px] font-bold text-slate-700">
                                دسته‌بندی‌ها
                            </h4>

                            <svg class="filter-arrow w-4 h-4 text-slate-400 transition-transform duration-300"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="filter-content hidden pt-3 max-h-60 overflow-y-auto space-y-1.5 [&::-webkit-scrollbar]:w-thin [&::-webkit-scrollbar-thumb]:bg-slate-200 [&::-webkit-scrollbar-thumb]:rounded-lg">

                            @foreach ($categories as $category)
                                <label
                                    class="flex items-center gap-2.5 py-2 text-[12px] sm:text-[13px] text-slate-600 cursor-pointer categories"
                                    data-category-id="{{ $category->id }}">

                                    <input type="checkbox" value="{{ $category->slug }}"
                                        class="social-filter accent-[#ff9018] w-4 h-4">

                                    {{ $category->title }}

                                </label>
                            @endforeach

                        </div>
                    </div>

                </aside>


                <div class="results-area min-w-0 order-2">

                    {{-- Result Count --}}
                    


                    {{-- Table --}}
                    <div class="w-full bg-white border border-slate-100 rounded-2xl overflow-hidden">

                        <div class="overflow-x-auto pb-5 [&::-webkit-scrollbar]:w-thin">

                            <table class="w-full min-w-[650px] text-right border-collapse">

                                {{-- Header --}}
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100">

                                        <th class="py-4 text-center text-xs font-bold text-slate-500 w-10">
                                            ردیف
                                        </th>

                                        <th class="px-4 py-4 text-center text-xs font-bold text-slate-500 w-16 lg:w-24">
                                            تصویر
                                        </th>

                                        <th class="px-4 py-4 text-right text-xs font-bold text-slate-500 w-44">
                                            عنوان
                                        </th>
{{-- 
                                        <th class="px-4 py-4 text-right text-xs font-bold text-slate-500">
                                            توضیحات
                                        </th> --}}

                                        <th class="px-4 py-4 text-center text-xs font-bold text-slate-500 w-28">
                                            مشاهده
                                        </th>

                                    </tr>
                                </thead>


                                {{-- Body --}}
                                <tbody id="profileGrid" class="divide-y divide-slate-100">

                                    @foreach ($datas['pages'] as $data)
                                        <tr class="group hover:bg-slate-50/70 transition-colors">

                                            {{-- Row Number --}}
                                            <td class="py-3.5 text-center">

                                                <span
                                                    class="inline-flex size-5 items-center justify-center
                                                    rounded-lg bg-slate-50 border border-slate-100
                                                    text-xs font-bold text-slate-500 in-fa">
                                                    {{ $loop->iteration }}
                                                </span>

                                            </td>


                                            {{-- Image --}}
                                            <td class="py-3.5 text-center">

                                                <a href="{{ url('/' . $data->social_qr_codes->slug) }}"
                                                    class="relative inline-flex size-12 rounded-xl
                                    overflow-hidden bg-slate-100 border border-slate-100
                                    items-center justify-center">

                                                    <img src="{{ $data->logo_path ? asset('storage/' . $data->logo_path) : asset('assets/img/default-page.png') }}"
                                                        onerror="this.onerror=null;this.src='{{ asset('assets/img/default-page.png') }}'"
                                                        alt="لوگوی {{ $data->title }}"
                                                        class="w-full h-full object-cover">

                                                </a>

                                            </td>


                                            {{-- Title --}}
                                            <td class="px-4 py-3.5">

                                                <a href="{{ url('/' . $data->social_qr_codes->slug) }}"
                                                    class="block text-xs lg:text-sm font-bold text-[#142033]
                                    hover:text-[#e47b0b] transition truncate">

                                                    {{ $data->title }}

                                                </a>

                                                <p class="text-xs text-slate-400 mt-1 truncate max-w-40 lg:max-w-full">
                                                    {{ $data->subTitle ?: 'بدون زیرعنوان' }}
                                                </p>

                                            </td>


                                            {{-- Description --}}
                                            {{-- <td class="px-4 py-3.5">

                                                <p class="text-xs text-slate-500 leading-6 line-clamp-2 max-w-lg">
                                                    {{ $data->description ?: 'توضیحاتی ثبت نشده است.' }}
                                                </p>

                                            </td> --}}


                                            {{-- View --}}
                                            <td class="px-4 py-3.5 text-center">

                                                <a href="{{ url('/' . $data->social_qr_codes->slug) }}"
                                                    title="مشاهده صفحه"
                                                    class="inline-flex items-center justify-center gap-2
                                    h-9 px-3 rounded-xl bg-orange-50
                                    hover:bg-orange-100 text-[#d97706]
                                    text-xs font-bold transition whitespace-nowrap">

                                                    <svg class="size-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-width="1.8" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                                        <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                                    </svg>

                                                    مشاهده

                                                </a>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>


                    {{-- Empty State --}}
                    <div id="emptyState"
                        class="hidden bg-white border border-slate-200 rounded-2xl py-12 sm:py-16 px-5 text-center mt-3">

                        <div
                            class="w-14 h-14 rounded-2xl bg-orange-50 text-[#e47b0b]
            grid place-items-center mx-auto mb-4">

                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <circle cx="10.8" cy="10.8" r="6.8" />
                                <path d="m16 16 4.5 4.5M8 10.8h5.6" />
                            </svg>

                        </div>

                        <h3 class="font-bold text-[#142033] text-[14px] sm:text-[15px]">
                            چیزی پیدا نکردیم!
                        </h3>

                        <p class="text-[11px] sm:text-[12px] text-slate-500 mt-2">
                            عبارت جست‌وجو یا فیلترها رو تغییر بده و دوباره امتحان کن.
                        </p>

                        <button id="emptyClear" class="mt-5 text-[11px] sm:text-[12px] font-bold text-[#d97706]">
                            پاک کردن جست‌وجو و فیلترها
                        </button>

                    </div>


                    {{-- Load More --}}
                    {{-- <div class="text-center mt-6 sm:mt-7">

                        <button id="loadMore"
                            class="bg-white border border-slate-200
                                hover:border-[#ff9018] hover:text-[#d97706]
                                rounded-xl px-6 py-3 text-[11px] sm:text-[12px]
                                font-bold text-slate-600 transition">

                            نمایش صفحه‌های بیشتر

                        </button>

                    </div> --}}
                    <div class="flex items-center justify-end gap-3 my-4">

                        <div
                            class="inline-flex items-center gap-2 bg-white border border-slate-100 rounded-xl px-4 py-2.5">

                            <span class="text-xs text-slate-400">
                                تعداد نتایج
                            </span>

                            <strong id="resultCount" class="text-sm font-bold text-[#142033] in-fa">
                                {{ $datas['pages']->count() }}
                            </strong>

                        </div>

                    </div>
                </div>

            </div>
        </section>
        
        <section class="w-[calc(100%-24px)] sm:w-[calc(100%-40px)] xl:max-w-[1240px] mx-auto pb-8 sm:pb-12">
            <div
                class="rounded-2xl bg-[#142033] px-5 py-6 sm:px-6 sm:py-8 md:px-10 md:py-9 flex flex-col md:flex-row md:items-center justify-between gap-5 overflow-hidden relative">
                <div class="relative z-10">
                    <span class="text-[#ffb45e] text-[10px] sm:text-[11px] font-bold">
                        نوبت توئه که دیده بشی
                    </span>
                    <h2 class="text-white text-[18px] sm:text-[20px] md:text-[23px] font-bold mt-2">
                        صفحه اختصاصی خودت رو بساز.
                    </h2>
                    <p class="text-slate-300 text-[11px] sm:text-[12px] mt-2 leading-7">
                        همه راه‌های ارتباطی و شبکه‌های اجتماعیت رو یک‌جا جمع کن.
                    </p>
                </div>
                <a href="{{ route('pages.create') }}"
                    class="relative z-10 bg-[#ff9018] hover:bg-[#f1840d] text-white rounded-xl px-5 py-3.5 text-[11px] sm:text-[12px] font-bold text-center transition shrink-0">
                    شروع رایگان
                    <span class="mr-2">←</span>
                </a>
                <div class="absolute -left-8 -bottom-24 w-64 h-64 rounded-full border border-white/10 pointer-events-none">
                </div>
                <div class="absolute -left-1 -bottom-16 w-44 h-44 rounded-full border border-white/10 pointer-events-none">
                </div>
            </div>
        </section>
    </main>

    <script>
        now = "{{ implode('/', explode('-', explode(' ', verta())[0])) }}";
        jalaliDatepicker.startWatch();
   
   
        document.querySelectorAll('.filter-toggle').forEach(button => {
            button.addEventListener('click', function() {
                let content = this.nextElementSibling;
                let arrow = this.querySelector('.filter-arrow')

                content.classList.toggle('hidden')

                let isOpen = !content.classList.contains('hidden')

                this.setAttribute('aria-expanded', isOpen)
                arrow.classList.toggle('rotate-180', isOpen)
            })
        })

        function openFilters() {
            const sidebar = document.getElementById('filterSidebar');
            const backdrop = document.getElementById('filterBackdrop');

            if (!sidebar || !backdrop) return;

            sidebar.classList.remove('hidden');
            backdrop.classList.remove('hidden');

            document.body.style.overflow = 'hidden';
        }

        function closeFilters() {
            const sidebar = document.getElementById('filterSidebar');
            const backdrop = document.getElementById('filterBackdrop');

            if (!sidebar || !backdrop) return;

            sidebar.classList.add('hidden');
            backdrop.classList.add('hidden');

            document.body.style.overflow = '';
        }

        // بستن با کلید Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFilters();
            }
        });

        
    </script>

    <script src="{{ asset('assets/js/search.js') }}"></script>

@endsection
