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

                    <h2 class="text-[18px] sm:text-[22px] font-extrabold text-[#142033]">
                        <span class="inline-block w-1.5 h-5 rounded-full bg-[#ff9018] ml-2 align-middle"></span>
                        @if($datas['title'] != "")
                        نتایج جستجو برای ( {{ $datas['title'] }} )
                        @else 
                        جستجو
                        @endif
                    </h2>
                   
                </div>
                <div class="w-full flex justify-between items-center gap-3">

                    <div class="flex items-center gap-2.5">
                        <div class="flex items-center gap-2 bg-white border border-slate-200/80 rounded-xl px-3 py-2 shadow-sm hover:border-slate-300 transition-colors">

                            <svg class="w-4 h-4 text-slate-400 shrink-0" xmlns="http://www.w3.org/2000/svg"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M8 7h12M8 12h8M8 17h4M4 7h.01M4 12h.01M4 17h.01"/>
                            </svg>

                            <span class="text-[11px] sm:text-xs text-slate-500 shrink-0 font-medium">
                                    مرتب‌سازی
                            </span>

                            <span class="w-px h-4 bg-slate-200"></span>

                            <select id="sortType"
                                    class="bg-transparent text-[11px] sm:text-xs text-slate-700 font-semibold outline-none cursor-pointer border-none focus:ring-0 p-0 pl-1">
                                <option value="desc">جدید به قدیمی</option>
                                <option value="asc">قدیمی به جدید</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" onclick="openFilters()"
                            class="w-10 h-10 flex items-center justify-center text-slate-500 bg-white border border-slate-200 rounded-xl lg:hidden hover:text-[#ff9018] hover:border-[#ff9018]/40 active:scale-95 transition-all"
                            aria-label="باز کردن فیلترها">

                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z"/>
                        </svg>
                    </button>

                </div>
            </div>
            <div
                class="layout grid grid-cols-1 md:grid-cols-[220px_minmax(0,1fr)] lg:grid-cols-[245px_minmax(0,1fr)] gap-4 lg:gap-6 items-start">
                <div id="filterBackdrop"
                     onclick="closeFilters()"
                     class="hidden fixed inset-0 bg-slate-950/50 backdrop-blur-[2px] z-50 lg:hidden">
                </div>
                <aside id="filterSidebar"
                        class="sidebar hidden lg:block bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 order-1
                        fixed left-3 right-3 top-1/2 -translate-y-1/2 z-[60]
                        max-h-[calc(100vh-250px)] overflow-y-auto shadow-2xl
                        lg:static lg:translate-y-0 lg:h-auto lg:overflow-visible lg:shadow-none">

                    {{-- هدر فیلترها --}}
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">

                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#ff9018] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M4 5h16M7 12h10m-7 7h4"/>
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

                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m6 6 12 12M18 6 6 18"/>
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
                                <label for="fromDate"
                                       class="block text-[10px] sm:text-[11px] text-slate-500 mb-1.5">
                                    از تاریخ
                                </label>

                                <input
                                        type="text"
                                        data-jdp
                                        value="1405/01/01"
                                        id="fromDate"
                                        dir="ltr"
                                        class="w-full in-fa bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-[11px] sm:text-[12px] text-slate-700 outline-none focus:border-[#ff9018] focus:ring-2 focus:ring-orange-500/10 transition">
                            </div>

                            <div>
                                <label for="toDate"
                                       class="block text-[10px] sm:text-[11px] text-slate-500 mb-1.5">
                                    تا تاریخ
                                </label>

                                <input
                                        type="text"
                                        data-jdp
                                        id="toDate"
                                        dir="ltr"
                                        value="{{ implode('/', explode('-', explode(' ', verta())[0])) }}"
                                        class="w-full bg-slate-50 in-fa border border-slate-200 rounded-xl px-3 py-2.5 text-[11px] sm:text-[12px] text-slate-700 outline-none focus:border-[#ff9018] focus:ring-2 focus:ring-orange-500/10 transition">
                            </div>

                        </div>
                    </div>

                    {{-- شبکه‌های اجتماعی --}}
                    <div class="py-4 border-b border-slate-100">

                        <button type="button"
                                class="filter-toggle w-full flex items-center justify-between text-right"
                                aria-expanded="false">

                            <h4 class="text-[11px] sm:text-[12px] font-bold text-slate-700">
                                شبکه‌های اجتماعی
                            </h4>

                            <svg class="filter-arrow w-4 h-4 text-slate-400 transition-transform duration-300"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="filter-content hidden pt-3">

                            @foreach ($socialMedias as $socialMedia)

                                <label class="flex items-center gap-2.5 py-2 text-[12px] sm:text-[13px] text-slate-600 cursor-pointer">

                                    <input
                                            type="checkbox"
                                            value="{{ $socialMedia->title }}"
                                            class="social-filter accent-[#ff9018] w-4 h-4 socialMedias"
                                            data-social-media-id="{{ $socialMedia->id }}">

                                    {{ $socialMedia->title }}

                                </label>

                            @endforeach

                        </div>
                    </div>

                    {{-- دسته‌بندی‌ها --}}
                    <div class="py-4 border-b border-slate-100">

                        <button type="button"
                                class="filter-toggle w-full flex items-center justify-between text-right"
                                aria-expanded="false">

                            <h4 class="text-[11px] sm:text-[12px] font-bold text-slate-700">
                                دسته‌بندی‌ها
                            </h4>

                            <svg class="filter-arrow w-4 h-4 text-slate-400 transition-transform duration-300"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="filter-content hidden pt-3">

                            @foreach ($categories as $category)

                                <label
                                        class="flex items-center gap-2.5 py-2 text-[12px] sm:text-[13px] text-slate-600 cursor-pointer categories"
                                        data-category-id="{{ $category->id }}">

                                    <input
                                            type="checkbox"
                                            value="{{ $category->slug }}"
                                            class="social-filter accent-[#ff9018] w-4 h-4">

                                    {{ $category->title }}

                                </label>

                            @endforeach

                        </div>
                    </div>

                </aside>
                
                <div class="results-area min-w-0 order-2">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <strong id="resultCount" class="text-[#142033] in-fa">
                            {{ $datas['pages']->count() }}
                        </strong>
                    </div>
                    <div id="profileGrid"
                        class="profile-grid grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">

                                        
                        @foreach ($datas['pages'] as $data)

                            <a href="{{ url('/' . $data->social_qr_codes->slug) }}"
                               class="group block bg-white border border-slate-200/80 rounded-2xl overflow-hidden hover:border-[#ff9018]/60 hover:shadow-lg hover:shadow-orange-500/5 transition-all duration-300">

                                {{-- کاور صفحه --}}
                                <div class="h-20 sm:h-28 relative bg-slate-100 overflow-visible">

                                    <img
                                            src="{{ $data->cover_path ? asset('storage/' . $data->cover_path) : asset('assets/img/default-page.png') }}"
                                            onerror="this.onerror=null;this.src='{{ asset('assets/img/default-page.png') }}'"
                                            alt="کاور {{ $data->title }}"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                    >

                                    {{-- لایه ملایم روی کاور --}}
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>

                                    {{-- لوگوی صفحه --}}
                                    <div class="absolute -bottom-6 right-4 w-[58px] h-[58px] sm:w-[68px] sm:h-[68px] rounded-2xl border-[3px] border-white bg-white overflow-hidden shadow-md">

                                        <img
                                                src="{{ $data->logo_path ? asset('storage/' . $data->logo_path) : asset('assets/img/default-page.png') }}"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/img/default-page.png') }}'"
                                                alt="لوگوی {{ $data->title }}"
                                                class="w-full h-full object-cover"
                                        >

                                    </div>

                                    {{-- نشان بازدید --}}
                                    <div class="absolute top-2 left-2 w-7 h-7 rounded-lg bg-white/90 backdrop-blur-sm flex items-center justify-center text-slate-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10"/>
                                        </svg>
                                    </div>

                                </div>

                                {{-- اطلاعات صفحه --}}
                                <div class="pt-8 sm:pt-10 px-3.5 sm:px-4 pb-4">

                                    <h3 class="font-bold text-[12px] sm:text-[13px] text-[#142033] truncate group-hover:text-[#e47b0b] transition-colors">
                                        {{ $data->title }}
                                    </h3>

                                    <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1.5 truncate">
                                        {{ $data->subTitle }}
                                    </p>

                                    <p class="text-[10px] sm:text-[11px] text-slate-500 leading-5 sm:leading-6 line-clamp-2 mt-2.5">
                                        {{ $data->description }}
                                    </p>

                                </div>

                            </a>

                        @endforeach


                    </div>
                    <div id="emptyState"
                        class="hidden bg-white border border-slate-200 rounded-2xl py-12 sm:py-16 px-5 text-center">
                        <div
                            class="w-14 h-14 rounded-2xl bg-orange-50 text-[#e47b0b] grid place-items-center mx-auto mb-4">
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
                    <div class="text-center mt-6 sm:mt-7">
                        <button id="loadMore"
                            class="bg-white border border-slate-200 hover:border-[#ff9018] hover:text-[#d97706] rounded-xl px-6 py-3 text-[11px] sm:text-[12px] font-semibold text-slate-600 transition">
                            نمایش صفحه‌های بیشتر
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <section class="w-[calc(100%-24px)] sm:w-[calc(100%-40px)] xl:max-w-[1240px] mx-auto pb-8 sm:pb-12">
            <div
                class="rounded-2xl bg-[#142033] px-5 py-6 sm:px-6 sm:py-8 md:px-10 md:py-9 flex flex-col md:flex-row md:items-center justify-between gap-5 overflow-hidden relative">
                <div class="relative z-10">
                    <span class="text-[#ffb45e] text-[10px] sm:text-[11px] font-semibold">
                        نوبت توئه که دیده بشی
                    </span>
                    <h2 class="text-white text-[18px] sm:text-[20px] md:text-[23px] font-extrabold mt-2">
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
                <div
                    class="absolute -left-8 -bottom-24 w-64 h-64 rounded-full border border-white/10 pointer-events-none">
                </div>
                <div
                    class="absolute -left-1 -bottom-16 w-44 h-44 rounded-full border border-white/10 pointer-events-none">
                </div>
            </div>
        </section>
    </main>

<script>
 jalaliDatepicker.startWatch();
</script>
  
<script>
    document.querySelectorAll('.filter-toggle').forEach(button => {
        button.addEventListener('click', function () {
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
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeFilters();
        }
    });
    
</script>

    <script src="{{ asset('assets/js/search.js') }}"></script>

@endsection
