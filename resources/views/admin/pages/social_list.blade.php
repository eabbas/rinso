@extends('admin.app.panel')

@section('title', 'رینسو | صفحه‌های من')

@section('content')

    <div class="w-full max-w-6xl mx-auto px-3 sm:px-5 pb-8 space-y-6 pt-5">
        {{-- Header --}}

        <div class="w-full flex flex-col gap-3">

            {{-- Header --}}
            <div class="flex items-center justify-between gap-3">

                <div class="min-w-0 flex flex-col gap-1">
                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                        <span>مدیریت صفحه ها</span>
                        <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                        <span class="text-[#142033] font-semibold">
                            صفحه‌های من
                        </span>
                    </div>

                    <h2 class="text-base lg:text-lg font-black text-slate-800">
                        صفحه‌های من
                    </h2>
                </div>

                <a href="{{ route('pages.create') }}"
                    class="shrink-0 inline-flex items-center justify-center gap-2
                    bg-[#101d38] hover:bg-[#091329] text-white text-xs sm:text-sm
                    font-bold px-3 sm:px-4 py-2.5 rounded-xl transition">

                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                    </svg>

                    ایجاد صفحه جدید
                </a>

            </div>

            {{-- Statistics --}}


        </div>


        @if (count($pages))
            {{-- Pages --}}
            <form action="{{ route('pages.deleteAll') }}" method="post" id="pagesForm" class="space-y-4">

                @csrf

                {{-- Toolbar --}}
                <div
                    class="bg-white border border-gray-100 rounded-2xl py-2.5 px-4 flex flex-wrap items-center justify-between gap-3">

                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="all" onchange="checkAll()"
                            class="size-4 accent-blue-600 cursor-pointer rounded">

                        <label for="all" class="text-sm text-slate-600 cursor-pointer">
                            انتخاب همه صفحات
                        </label>
                    </div>

                    <button type="submit" id="deleteSelected"
                        onclick="return confirm('آیا از حذف صفحات انتخاب شده مطمئنی؟')"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition">

                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 448 512">
                            <path fill="currentColor"
                                d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zM317.5 25L354.2 80H424c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8v304c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128h-8C10.7 128 0 117.3 0 104s10.7-24 24-24h69.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.7 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80z" />
                        </svg>
                    </button>
                </div>




                <div class="w-full space-y-3">

                    <div class="w-full bg-white border border-slate-100 rounded-2xl overflow-hidden">

                        <div class="overflow-x-auto pb-5 [&::-webkit-scrollbar]:w-thin">

                            <table class="w-full min-w-[650px] text-right border-collapse">

                                {{-- Header --}}
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100">

                                        <th class="px-4 py-4 text-center text-xs font-black text-slate-500 w-16">
                                            ردیف
                                        </th>

                                        <th class="px-4 py-4 text-center text-xs font-black text-slate-500 w-20">
                                            تصویر
                                        </th>

                                        <th class="px-4 py-4 text-right text-xs font-black text-slate-500">
                                            عنوان
                                        </th>

                                        <th class="px-4 py-4 text-center text-xs font-black text-slate-500 w-28">
                                            وضعیت
                                        </th>

                                        <th class="px-4 py-4 text-center text-xs font-black text-slate-500 w-36">
                                            عملیات
                                        </th>

                                        <th class="px-4 py-4 text-center text-xs font-black text-slate-500 w-40">
                                            مدیریت
                                        </th>

                                    </tr>
                                </thead>


                                {{-- Body --}}
                                <tbody class="divide-y divide-slate-100">

                                    @foreach ($pages as $cover)
                                        @if ($cover)
                                            <tr class="group hover:bg-slate-50/70 transition-colors">

                                                {{-- Row Number --}}
                                                <td class="px-4 py-3.5 text-center">

                                                    <span
                                                        class="inline-flex size-7 items-center justify-center
                                                        rounded-lg bg-slate-50 border border-slate-100
                                                        text-xs font-black text-slate-500 in-fa">
                                                        {{ $loop->iteration }}
                                                    </span>

                                                </td>


                                                {{-- Image --}}
                                                <td class="px-4 py-3.5 text-center">

                                                    <a href="{{ route('client.loadPage', $cover->social_qr_codes->slug) }}"
                                                        class="inline-flex size-11 rounded-xl overflow-hidden
                                                        bg-slate-50 border border-slate-100
                                                        items-center justify-center">

                                                        @if ($cover->logo_path)
                                                            <img src="{{ asset('storage/' . $cover->logo_path) }}"
                                                                alt="{{ $cover->title }}"
                                                                class="w-full h-full object-cover">
                                                        @else
                                                            <img src="{{ asset('assets/img/user.png') }}" alt="User"
                                                                class="size-7 object-contain">
                                                        @endif

                                                    </a>

                                                </td>


                                                {{-- Title --}}
                                                <td class="px-4 py-3.5">

                                                    <a href="{{ route('client.loadPage', $cover->social_qr_codes->slug) }}"
                                                        class="block text-sm font-black text-slate-800
                                                        hover:text-blue-600 transition">
                                                        {{ $cover->title }}
                                                    </a>

                                                    <p class="text-xs text-slate-400 mt-1 hidden lg:block">
                                                        {{ $cover->subTitle ?: 'بدون توضیحات' }}
                                                    </p>

                                                </td>


                                                {{-- Status --}}
                                                <td class="px-4 py-3.5 text-center">

                                                    @if ($cover->active)
                                                        <span
                                                            class="inline-flex items-center gap-1.5
                                                            text-[10px] font-bold text-emerald-600
                                                            bg-emerald-50 border border-emerald-100
                                                            px-3 py-1.5 rounded-full whitespace-nowrap">

                                                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                                            فعال

                                                        </span>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center gap-1.5
                                                            text-[10px] font-bold text-red-500
                                                            bg-red-50 border border-red-100
                                                            px-3 py-1.5 rounded-full whitespace-nowrap">

                                                            <span class="size-1.5 rounded-full bg-red-500"></span>
                                                            غیرفعال

                                                        </span>
                                                    @endif

                                                </td>


                                                {{-- Actions --}}
                                                <td class="px-4 py-3.5">

                                                    <div class="flex items-center justify-center gap-1.5">

                                                        {{-- View --}}
                                                        <a href="{{ route('pages.single', $cover->id) }}"
                                                            title="مشاهده صفحه"
                                                            class="size-9 rounded-xl bg-slate-50
                                                            hover:bg-slate-100 text-slate-500
                                                            flex items-center justify-center transition">

                                                            <svg class="size-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-width="1.8" stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                                                <circle cx="12" cy="12" r="3"
                                                                    stroke-width="1.8" />
                                                            </svg>

                                                        </a>


                                                        {{-- Edit --}}
                                                        <a href="{{ route('pages.edit', [$cover]) }}" title="ویرایش صفحه"
                                                            class="size-9 rounded-xl bg-blue-50
                                                            hover:bg-blue-100 text-blue-600
                                                            flex items-center justify-center transition">

                                                            <svg class="size-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-width="1.8" stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15l-.8 5Z" />
                                                            </svg>

                                                        </a>


                                                        {{-- Delete --}}
                                                        <a href="{{ route('pages.delete', [$cover]) }}" title="حذف صفحه"
                                                            onclick="return confirm('آیا از حذف این صفحه مطمئنی؟')"
                                                            class="size-9 rounded-xl bg-red-50
                                                            hover:bg-red-100 text-red-500
                                                            flex items-center justify-center transition">

                                                            <svg class="size-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-width="1.8" stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                                            </svg>

                                                        </a>

                                                    </div>

                                                </td>


                                                {{-- Management --}}
                                                <td class="px-4 py-3.5 text-center">

                                                    <a href="{{ route('special-user.index', [$cover]) }}"
                                                        class="inline-flex items-center justify-center gap-2
                                                        text-xs font-bold text-slate-500
                                                        hover:text-blue-600 transition whitespace-nowrap">

                                                        <svg class="size-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-width="1.8" stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 0v6m3-3h-6" />
                                                        </svg>

                                                        باشگاه مشتریان

                                                    </a>

                                                </td>

                                            </tr>
                                        @endif
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>


                    <div class="mt-6 w-full flex flex-col items-center gap-4">

                        {{-- Pagination Info --}}
                        <div
                            class="w-full flex flex-wrap items-center justify-center gap-x-2 gap-y-1 py-3 border-y-1 border-slate-300
                            text-xs sm:text-sm text-slate-500">

                            <span>نمایش</span>

                            <span class="font-bold text-slate-800 in-fa">
                                {{ $pages->firstItem() ?? 0 }}
                            </span>

                            <span>تا</span>

                            <span class="font-bold text-slate-800 in-fa">
                                {{ $pages->lastItem() ?? 0 }}
                            </span>

                            <span>از</span>

                            <span class="font-bold text-slate-800 in-fa">
                                {{ $pages->total() }}
                            </span>

                            <span>صفحه</span>

                        </div>

                        {{-- Pagination Links --}}
                        <div class="w-full flex justify-center">
                            {{ $pages->onEachSide(1)->links() }}
                        </div>

                    </div>

                </div>



            </form>
        @else
            {{-- Empty State --}}
            <div
                class="bg-white border border-gray-100 rounded-3xl px-5 py-14 sm:py-20 flex flex-col items-center justify-center text-center">

                <div class="size-20 rounded-3xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5">
                    <svg class="size-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="4" y="4" width="16" height="16" rx="3" stroke-width="1.6" />
                        <path d="M12 8v8m-4-4h8" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </div>

                <h3 class="text-base font-black text-slate-800">
                    هنوز صفحه‌ای نساختی!
                </h3>

                <p class="text-sm text-gray-400 mt-3 max-w-sm leading-7">
                    اولین صفحه اختصاصی خودت رو بساز و تمام راه‌های ارتباطی و شبکه‌های اجتماعیت رو یکجا در اختیار دیگران قرار
                    بده.
                </p>

                <a href="{{ route('pages.create') }}"
                    class="mt-6 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-6 py-3 rounded-xl transition shadow-lg shadow-blue-600/20">

                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                    </svg>

                    ساخت اولین صفحه
                </a>

            </div>

        @endif

    </div>

    <script src="{{ asset('assets/js/checkAll.js') }}"></script>

@endsection
