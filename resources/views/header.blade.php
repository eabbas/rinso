<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    @PwaHead
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('assets/js/tailwind.js#t=0.1') }}"></script>
    <script src="{{ asset('assets/js/jquery.js#t=0.1') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css#t=0.1') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/jalaliDatePicker.css#t=0.1') }}" type="text/css">
    <link rel="shortcut icon" href="{{ asset('logo/faveIcon.png#t=0.1') }}" type="image/png">
    <script src="{{ asset('assets/js/html5-qrcode.min.js#t=0.1') }}"></script>
    <script src="{{ asset('assets/js/jalaliDatePicker.js#t=0.1') }}"></script>


    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/saeedvir/azar-datepicker@latest/datepicker.min.css"> --}}

    <title>@yield('title')</title>
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let storage = "{{ url('storage/') }}/"
        let asset = "{{ asset('/') }}/"
        let now = "{{ implode('/', explode('-', explode(' ', verta())[0])) }}"
    </script>
    <script src="{{ asset('assets/js/filters.js#t=0.1') }}"></script>
</head>
@php
$isLoggedIn = Auth::check();
$ids = $isLoggedIn
? Auth::user()->role->pluck('id')->toArray()
: [];
@endphp

<header dir="rtl"
    class="sticky top-0 z-[1000] w-full bg-white/95 backdrop-blur-xl border-b border-slate-100">

  <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10">

        <div class="min-h-[78px] flex items-center justify-between gap-4">

            {{-- سمت راست: لوگو و منو --}}
            <div class="flex items-center gap-3 lg:gap-9 shrink-0">

                {{-- همبرگر موبایل --}}
                <button type="button" onclick="hamburgerMenu('open')" id="menuBlockliet" aria-label="باز کردن منو"
                    class="lg:hidden size-10 rounded-xl flex flex-col
                           items-center justify-center gap-[5px]
                           border border-slate-200 bg-white
                           hover:border-[#FF9018] hover:bg-orange-50
                           transition-all duration-200">
                    <span
                        class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                 transition-all duration-300"></span>
                    <span
                        class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                 transition-all duration-300"></span>
                    <span
                        class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                 transition-all duration-300"></span>
                </button>

               {{-- <a href="{{ route('home') }}" class="flex lg:hidden items-center shrink-0">
                    <img src="{{ asset('logo/rinso.png') }}" alt="رینسو"
                        class="w-[105px] sm:w-[120px] max-h-[55px] object-contain">
                </a> --}}

                

                {{-- منوی دسکتاپ --}}
                <nav class="hidden lg:flex items-center gap-7">

                    <a href="{{ route('home') }}"
                        class="relative py-3 text-sm font-bold transition-colors
                        {{ Route::is('home') ? 'text-[#FF9018]' : 'text-[#142033] hover:text-[#FF9018]' }}">

                        خانه

                        @if (Route::is('home'))
                            <span
                                class="absolute -bottom-[2px] right-0
                                w-5 h-[3px] rounded-full bg-[#FF9018]"></span>
                        @endif
                    </a>

                    <a href="{{ route('aboutUs.clientList') }}"
                        class="py-3 text-sm font-medium transition-colors
                        {{ Route::is('aboutUs.clientList') ? 'text-[#FF9018]' : 'text-slate-600 hover:text-[#FF9018]' }}">
                        درباره ما
                    </a>

                    <a href="{{ route('contactUs.create') }}"
                        class="py-3 text-sm font-medium transition-colors
                        {{ Route::is('contactUs.create') ? 'text-[#FF9018]' : 'text-slate-600 hover:text-[#FF9018]' }}">
                        ارتباط با ما
                    </a>

                </nav>

            </div>

                <a href="{{ route('home') }}" class="flex lg:hidden items-center shrink-0 pr-10">
                    <img src="{{ asset('logo/rinso.png') }}" alt="رینسو"
                        class="w-[105px] sm:w-[120px] max-h-[55px] object-contain">
                </a>
            {{-- وسط: جستجوی دسکتاپ --}}
            <form action="{{ route('search.search') }}" method="GET" dir="rtl"
                class="hidden md:flex flex-1 max-w-[420px] mx-4">

                <div
                    class="group w-full h-10 flex items-center gap-3
                    px-4 rounded-2xl bg-slate-50
                    border border-slate-100
                    hover:border-slate-200
                    focus-within:bg-white
                    focus-within:border-[#FF9018]
                    focus-within:shadow-[0_0_0_4px_rgba(255,144,24,0.08)]
                    transition-all duration-200">

                    <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-slate-400 group-focus-within:text-[#FF9018]"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" />
                    </svg>

                    <input type="text" name="search" dir="rtl" value="{{ $searchTitle ?? '' }}"
                        placeholder="دنبال چه چیزی می‌گردی؟"
                        class="w-full min-w-0 bg-transparent outline-none
                            text-sm text-[#142033]
                            placeholder:text-slate-400">

                    <button type="submit"
                        class="text-xs font-bold text-[#FF9018]
                            hover:text-[#142033] transition-colors shrink-0">
                        جستجو
                    </button>

                </div>
            </form>


            {{-- سمت چپ: حساب کاربری و جستجوی موبایل --}}
            <div class="flex items-center gap-2 shrink-0">

                {{-- جستجوی موبایل --}}
                <button type="button" onclick="searchPopup('open')" aria-label="جستجو"
                    class="md:hidden size-10 rounded-xl flex items-center
                        justify-center bg-slate-50 border border-slate-100
                        hover:border-orange-200 hover:bg-orange-50
                        transition-all duration-200">

                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8"
                        stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" />
                    </svg>

                </button>


                @if ($isLoggedIn)

                    {{-- پروفایل کاربر --}}
                    <div class="relative group">

                        <button type="button"
                            class="flex items-center gap-2 p-1.5
                                rounded-xl border border-transparent
                                hover:border-slate-200 hover:bg-slate-50
                                transition-all duration-200">

                            @if (!Auth::user()->main_image)
                                <img src="{{ asset('assets/img/user.png') }}" class="size-9 rounded-xl object-cover"
                                    alt="پروفایل">
                            @else
                                <img src="{{ asset('storage/' . Auth::user()->main_image) }}"
                                    class="size-9 rounded-xl object-cover" alt="پروفایل">
                            @endif

                            <div class="hidden sm:block text-right">
                                <span class="block text-xs font-bold text-[#142033]">
                                    {{ Auth::user()->name }}
                                    {{ Auth::user()?->family }}
                                </span>
                                <span class="block text-[10px] text-slate-400 mt-1">
                                    حساب کاربری من
                                </span>
                            </div>

                            <svg viewBox="0 0 24 24"
                                class="hidden sm:block size-4 text-slate-400
                                    transition-transform duration-200
                                    group-hover:rotate-180"
                                fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m7 10 5 5 5-5" />
                            </svg>

                        </button>


                        {{-- منوی کشویی پروفایل --}}
                        <div
                            class="invisible opacity-0 translate-y-2
                            pointer-events-none
                            group-hover:visible group-hover:opacity-100
                            group-hover:translate-y-0 group-hover:pointer-events-auto
                            group-focus-within:visible
                            group-focus-within:opacity-100
                            group-focus-within:translate-y-0
                            group-focus-within:pointer-events-auto
                            transition-all duration-200
                            absolute left-0 top-full pt-3
                            w-[250px] z-50">

                            <div
                                class="bg-white rounded-2xl
                                border border-slate-100
                                shadow-[0_15px_45px_rgba(20,32,51,0.12)]
                                p-3">

                                <div class="px-3 py-3 border-b border-slate-100">
                                    <p class="text-sm font-bold text-[#142033]">
                                        {{ Auth::user()->name }}
                                        {{ Auth::user()?->family }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        خوش آمدی!
                                    </p>
                                </div>

                                <a href="{{ route('user.profile') }}"
                                    class="flex items-center gap-3 p-3 mt-2
                                    @if (Route::is('user.profile')) bg-orange-50 text-[#FF9018] @else text-slate-600 @endif
                                        rounded-xl text-sm
                                        hover:bg-orange-50 hover:text-[#FF9018]
                                        transition-colors">
                                    پروفایل من
                                </a>




                                <a href="{{ route('user.setting') }}"
                                    class="flex items-center gap-3 p-3 mt-2
                                    @if (Route::is('user.setting')) bg-orange-50 text-[#FF9018] @else text-slate-600 @endif
                                        rounded-xl text-sm
                                        hover:bg-orange-50 hover:text-[#FF9018]
                                        transition-colors">
                                    تنظیمات حساب
                                </a>

                                <div class="border-t border-slate-100 mt-2 pt-2">
                                    <a href="{{ route('user.logout') }}"
                                        class="block p-3 rounded-xl text-sm
                                            text-rose-500 hover:bg-rose-50
                                            transition-colors">
                                        خروج از حساب کاربری
                                    </a>
                                </div>

                            </div>
                        </div>

                    </div>
                @else
                    {{-- ورود و ثبت نام --}}
                     <a href="{{ route('login') }}">

                    <!-- <svg viewBox="0 0 24 24" class="size-5"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                    </svg> -->

                    <!-- <span class="text-sm font-bold">
                        ورود | ثبت نام
                    </span> -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="lg:size-7 sm:size-6 size-5 fill-[#142033] hover:fill-[#FF9018] acctive:fill-[#FF9018] transition-all duration-300">
                        <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                    </svg>

                </a>

                @endif

            </div>

        </div>
    </div>


    {{-- پاپ آپ جستجوی موبایل؛ شناسه‌ها و توابع حفظ شده‌اند --}}
    <div id="searchP"
        dir="rtl"
        onclick="if(event.target === this) searchPopup('close')"
        class="fixed inset-0 z-[99999] invisible opacity-0
            bg-[#142033]/40 backdrop-blur-sm
            transition-all duration-300">

        <div id="searchSection"
            class="w-full bg-white rounded-b-[28px]
                shadow-[0_15px_50px_rgba(20,32,51,0.15)]
                -translate-y-full
                transition-transform duration-300">

            <div class="max-w-2xl mx-auto p-5 sm:p-7">

                <div class="flex items-center justify-between mb-6">

                    <div>
                        <h3 class="text-lg font-bold text-[#142033]">
                            جستجو در رینسو
                        </h3>

                    </div>

                    <button type="button"
                        onclick="searchPopup('close')"
                        aria-label="بستن جستجو"
                        class="size-9 rounded-xl bg-slate-50
                            flex items-center justify-center
                            hover:bg-orange-50 transition-colors">

                        <svg viewBox="0 0 24 24"
                            class="size-5"
                            fill="none" stroke="#142033"
                            stroke-width="1.8">
                            <path d="m18 6-12 12M6 6l12 12" />
                        </svg>

                    </button>

                </div>

                <form action="{{ route('search.search') }}"
                    method="GET" dir="rtl">

                    <div class="flex items-center gap-3 p-2
                        rounded-2xl border border-slate-200
                        focus-within:border-[#FF9018]
                        focus-within:shadow-[0_0_0_4px_rgba(255,144,24,0.08)]
                        transition-all">

                        <input type="text"
                            name="search"
                            dir="rtl"
                            value="{{ $searchTitle ?? '' }}"
                            placeholder="عبارت مورد نظرت رو بنویس..."
                            class="w-full min-w-0 p-2 bg-transparent
                                outline-none text-sm text-[#142033]
                                placeholder:text-slate-400">

                        <button type="submit"
                            class="shrink-0 p-2 lg:p-3 bg-[#FF9018] rounded-full hover:bg-[#142033] transition-colors cursor-pointer">
                            <svg class="size-5  text-white
                                text-sm font-bold
                                " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                            </svg>

                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</header>

{{-- پس‌زمینه منو --}}
<div id="menuBlock"
    dir="rtl"
    class="fixed inset-0 z-[9998] invisible opacity-0
           bg-[#142033]/40 backdrop-blur-sm
           transition-all duration-300">

    {{-- پنل منو --}}
    <aside id="menuList"
        class="absolute top-0 right-0 h-full w-[85%] max-w-[340px]
               bg-white shadow-2xl
               translate-x-full
               transition-transform duration-300 ease-out
               flex flex-col">

        {{-- سربرگ --}}
        <div class="flex items-center justify-between px-5 py-5
                    border-b border-slate-100">

            <a href="{{ route('home') }}">
                <img src="{{ asset('logo/rinso.png') }}"
                    alt="رینسو"
                    class="w-[105px] h-11 object-contain">
            </a>

            <button type="button"
                onclick="hamburgerMenu('close')"
                class="size-10 rounded-xl flex items-center justify-center
                       bg-slate-50 hover:bg-orange-50
                       transition-colors"
                aria-label="بستن منو">

                <svg viewBox="0 0 24 24"
                    class="size-5"
                    fill="none" stroke="#142033"
                    stroke-width="1.8" stroke-linecap="round">
                    <path d="m18 6-12 12M6 6l12 12" />
                </svg>

            </button>
        </div>


        {{-- محتوای منو --}}
        <div class="flex-1 overflow-y-auto px-5 py-6">

           

            <nav class="flex flex-col gap-2">

                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('home')
                        ? 'bg-orange-50 text-[#FF9018] font-bold'
                        : 'text-[#142033] hover:bg-slate-50' }}">

                    <svg viewBox="0 0 24 24" class="size-5 shrink-0"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z" />
                    </svg>

                    <span class="text-sm">خانه</span>

                    @if(Route::is('home'))
                    <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                    @endif
                </a>

                @if(Auth::check())
                {{-- <a href="{{ route('user.profile') }}"--}}
                {{-- class="px-3 py-2.5 rounded-xl text-sm text-slate-600--}}
                {{-- hover:bg-white hover:text-[#FF9018] transition-colors">--}}
                {{-- پروفایل من--}}
                {{-- </a>--}}

                {{-- <a href="{{ route('user.setting') }}"--}}
                {{-- class="px-3 py-2.5 rounded-xl text-sm text-slate-600--}}
                {{-- hover:bg-white hover:text-[#FF9018] transition-colors">--}}
                {{-- تنظیمات حساب--}}
                {{-- </a>--}}
                <a href="{{ route('user.profile') }}"
                    class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('user.profile')
                        ? 'bg-orange-50 text-[#FF9018] font-bold'
                        : 'text-[#142033] hover:bg-slate-50' }}">

                    <svg class="size-6 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 9h3m-3 3h3m-3 3h3m-6 1c-.306-.613-.933-1-1.618-1H7.618c-.685 0-1.312.387-1.618 1M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm7 5a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                    </svg>


                    <span class="text-sm">پروفایل</span>

                    @if(Route::is('user.profile'))
                    <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                    @endif
                </a>
                <a href="{{ route('user.setting') }}"
                    class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('user.setting')
                        ? 'bg-orange-50 text-[#FF9018] font-bold'
                        : 'text-[#142033] hover:bg-slate-50' }}">

                    <svg class="size-6 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="square" stroke-linejoin="round" stroke-width="1.5" d="M10 19H5a1 1 0 0 1-1-1v-1a3 3 0 0 1 3-3h2m10 1a3 3 0 0 1-3 3m3-3a3 3 0 0 0-3-3m3 3h1m-4 3a3 3 0 0 1-3-3m3 3v1m-3-4a3 3 0 0 1 3-3m-3 3h-1m4-3v-1m-2.121 1.879-.707-.707m5.656 5.656-.707-.707m-4.242 0-.707.707m5.656-5.656-.707.707M12 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>


                    <span class="text-sm">تنظیمات حساب</span>

                    @if(Route::is('user.setting'))
                    <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                    @endif
                </a>
                @endif


                <a href="{{ route('aboutUs.clientList') }}"
                    class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('aboutUs.clientList')
                        ? 'bg-orange-50 text-[#FF9018] font-bold'
                        : 'text-[#142033] hover:bg-slate-50' }}">

                    <svg viewBox="0 0 24 24" class="size-5 shrink-0"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 11v5m0-8h.01" />
                    </svg>

                    <span class="text-sm">درباره ما</span>
                </a>


                <a href="{{ route('contactUs.create') }}"
                    class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('contactUs.create')
                        ? 'bg-orange-50 text-[#FF9018] font-bold'
                        : 'text-[#142033] hover:bg-slate-50' }}">

                    <svg viewBox="0 0 24 24" class="size-5 shrink-0"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="3" />
                        <path d="m3 7 9 6 9-6" />
                    </svg>

                    <span class="text-sm">ارتباط با ما</span>
                </a>
                <a href="{{ route('user.myUsers') }}"
                    class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('user.myUsers')
                        ? 'bg-orange-50 text-[#FF9018] font-bold'
                        : 'text-[#142033] hover:bg-slate-50' }}">
                    <svg class="w-[30px] h-[30px] shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="1.4" d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>
                    <span class="text-sm"> مشتریان من</span>
                </a>
                 <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3.5
                   rounded-xl transition-all
                   {{ Route::is('dashboard')
                       ? 'bg-[#142033] text-white shadow-lg shadow-slate-900/10'
                       : 'text-slate-600 hover:bg-white hover:text-[#142033]' }}">

                    <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="3" y="3" width="8" height="8" rx="2" />
                        <rect x="13" y="3" width="8" height="5" rx="2" />
                        <rect x="13" y="10" width="8" height="11" rx="2" />
                        <rect x="3" y="13" width="8" height="8" rx="2" />
                    </svg>
                    <span class="text-sm font-bold">
                        داشبورد
                    </span>
                    @if (Route::is('dashboard'))
                        <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                    @endif
                </a>
                @can('access', ['admin'])
                    <details class="group rounded-xl overflow-hidden" @if (Route::is('business-leads.*')) open @endif>
                        <summary
                            class="list-none cursor-pointer
                            flex items-center justify-between
                            px-4 py-3.5 rounded-xl
                            transition-all
                            {{ Route::is('business-leads.*') ? 'bg-white text-[#142033] font-bold' : 'text-slate-600 hover:bg-white' }}">
                            <div class="flex items-center gap-3">
                                <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-[#FF9018]" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path
                                        d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                </svg>
                                <span class="text-sm">
                                    فرم شناخت کسب و کار
                                </span>
                            </div>
                            <svg viewBox="0 0 24 24"
                                class="size-4 text-slate-400
                                        transition-transform
                                        group-open:rotate-180"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>
                        <div
                            class="mr-6 ml-2 mt-1 pr-4
                                    border-r-2 border-slate-200
                                    flex flex-col gap-1">
                            <a href="{{ route('business-leads.create', 'berso') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('business-leads.create')
                                   ? 'bg-orange-50 text-[#FF9018] font-bold'
                                   : 'text-slate-500 hover:bg-white' }}">
                                فرم ایجاد برسو
                            </a>
                            <a href="{{ route('business-leads.create', 'pinaweb') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('business-leads.create')
                                   ? 'bg-orange-50 text-[#FF9018] font-bold'
                                   : 'text-slate-500 hover:bg-white' }}">
                                فرم ایجاد پیناوب
                            </a>
                            <a href="{{ route('business-leads.index') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('business-leads.index')
                                   ? 'bg-orange-50 text-[#FF9018] font-bold'
                                   : 'text-slate-500 hover:bg-white' }}">
                                لیست
                            </a>
                        </div>
                    </details>
                @endcan
                {{-- Page Categories --}}
                @can('access', ['admin'])
                    <details class="group rounded-xl overflow-hidden" @if (Route::is('pageCategory.*')) open @endif>

                        <summary
                            class="list-none cursor-pointer
                            flex items-center justify-between
                            px-4 py-3.5 rounded-xl
                            transition-all
                            {{ Route::is('pageCategory.*') ? 'bg-white text-[#142033] font-bold' : 'text-slate-600 hover:bg-white' }}">

                            <div class="flex items-center gap-3">

                                <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-[#FF9018]" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path
                                        d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                </svg>

                                <span class="text-sm">
                                    دسته‌های صفحه‌ها
                                </span>

                            </div>

                            <svg viewBox="0 0 24 24"
                                class="size-4 text-slate-400
                                        transition-transform
                                        group-open:rotate-180"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </summary>

                        <div
                            class="mr-6 ml-2 mt-1 pr-4
                                    border-r-2 border-slate-200
                                    flex flex-col gap-1">

                            <a href="{{ route('pageCategory.create') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('pageCategory.create') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                ایجاد دسته
                            </a>

                            <a href="{{ route('pageCategory.list') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('pageCategory.list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                لیست دسته‌ها
                            </a>

                        </div>

                    </details>
                @endcan


                {{-- Pages --}}
                <details class="group rounded-xl overflow-hidden" @if (Route::is('pages.*') || Route::is('socialMedia.create') || Route::is('socialMedia.list')) open @endif>

                    <summary
                        class="list-none cursor-pointer
                        flex items-center justify-between
                        px-4 py-3.5 rounded-xl transition-all
                        {{ Route::is('pages.*') || Route::is('socialMedia.create') || Route::is('socialMedia.list')
                            ? 'bg-white text-[#142033] font-bold'
                            : 'text-slate-600 hover:bg-white' }}">

                        <div class="flex items-center gap-3">

                            <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-[#FF9018]" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <rect x="4" y="3" width="16" height="18" rx="2" />
                                <path d="M8 8h8M8 12h8M8 16h5" />
                            </svg>

                            <span class="text-sm">صفحه‌ها</span>

                        </div>

                        <svg viewBox="0 0 24 24"
                            class="size-4 text-slate-400
                                    transition-transform group-open:rotate-180"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>

                    </summary>

                    <div
                        class="mr-6 ml-2 mt-1 pr-4
                                border-r-2 border-slate-200
                                flex flex-col gap-1">

                        <a href="{{ route('pages.create') }}"
                            class="px-4 py-3 rounded-lg text-sm transition
                           {{ Route::is('pages.create') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                            ایجاد صفحه
                        </a>

                        <a href="{{ route('pages.social_list') }}"
                            class="px-4 py-3 rounded-lg text-sm transition
                           {{ Route::is('pages.social_list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                            لیست صفحه‌های من
                        </a>

                        @can('access', ['admin'])
                            <a href="{{ route('pages.list') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('pages.list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                لیست همه صفحه‌ها
                            </a>

                            <div class="border-t border-slate-200 my-1"></div>

                            <a href="{{ route('socialMedia.create') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('socialMedia.create') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                ایجاد شبکه اجتماعی
                            </a>

                            <a href="{{ route('socialMedia.list') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('socialMedia.list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                لیست شبکه‌های اجتماعی
                            </a>
                        @endcan

                    </div>

                </details>


                {{-- Users --}}
                @can('access', ['admin'])
                    <details class="group rounded-xl overflow-hidden" @if (Route::is('user.list') ||
                            Route::is('user.create_user') ||
                          
                            Route::is('user.requestList')) open @endif>

                        <summary
                            class="list-none cursor-pointer
                            flex items-center justify-between
                            px-4 py-3.5 rounded-xl transition-all
                            {{ Route::is('user.list') ||
                            Route::is('user.create_user') ||
                       
                            Route::is('user.requestList')
                                ? 'bg-white text-[#142033] font-bold'
                                : 'text-slate-600 hover:bg-white' }}">

                            <div class="flex items-center gap-3">

                                <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-[#FF9018]" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <circle cx="9" cy="8" r="4" />
                                    <path d="M2 21v-2a7 7 0 0 1 14 0v2" />
                                    <path d="M17 4a4 4 0 0 1 0 8m2 3a5 5 0 0 1 3 5v1" />
                                </svg>

                                <span class="text-sm">کاربران</span>

                            </div>

                            <svg viewBox="0 0 24 24"
                                class="size-4 text-slate-400
                                        transition-transform group-open:rotate-180"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </summary>

                        <div
                            class="mr-6 ml-2 mt-1 pr-4
                                    border-r-2 border-slate-200
                                    flex flex-col gap-1">

                            
                            <a href="{{ route('user.list') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('user.list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                همه کاربران
                            </a>

                            <a href="{{ route('user.create_user') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('user.create_user') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                ایجاد کاربر جدید
                            </a>

                            {{-- @if (in_array(1, $ids) || in_array(4, $ids))
                                <a href="{{ route('user.requestList') }}"
                                   class="px-4 py-3 rounded-lg text-sm transition
                                   {{ Route::is('user.requestList')
                                        ? 'bg-orange-50 text-[#FF9018] font-bold'
                                        : 'text-slate-500 hover:bg-white' }}">
                                    لیست درخواست‌ها
                                </a>
                            @endif --}}

                        </div>

                    </details>
                @endcan


                {{-- Contact Us --}}
                @can('access', ['admin'])
                    <details class="group rounded-xl overflow-hidden" @if (Route::is('contactUs.*')) open @endif>

                        <summary
                            class="list-none cursor-pointer
                            flex items-center justify-between
                            px-4 py-3.5 rounded-xl transition-all
                            {{ Route::is('contactUs.*') ? 'bg-white text-[#142033] font-bold' : 'text-slate-600 hover:bg-white' }}">

                            <div class="flex items-center gap-3">

                                <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-[#FF9018]" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="4" width="18" height="16" rx="3" />
                                    <path d="m3 7 9 6 9-6" />
                                </svg>

                                <span class="text-sm">ارتباط با ما</span>

                            </div>

                            <svg viewBox="0 0 24 24"
                                class="size-4 text-slate-400
                                        transition-transform group-open:rotate-180"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </summary>

                        <div
                            class="mr-6 ml-2 mt-1 pr-4
                                    border-r-2 border-slate-200
                                    flex flex-col gap-1">

                            <a href="{{ route('contactUs.list') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                               {{ Route::is('contactUs.list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                لیست تیکت‌ها
                            </a>

                        </div>

                    </details>
                @endcan


                {{-- About Us --}}
                @can('access', ['admin'])
                    <details class="group rounded-xl overflow-hidden" @if (Route::is('aboutUs.*')) open @endif>

                        <summary
                            class="list-none cursor-pointer
                            flex items-center justify-between
                            px-4 py-3.5 rounded-xl transition-all
                            {{ Route::is('aboutUs.*') ? 'bg-white text-[#142033] font-bold' : 'text-slate-600 hover:bg-white' }}">

                            <div class="flex items-center gap-3">

                                <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-[#FF9018]" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 11v5m0-8h.01" />
                                </svg>

                                <span class="text-sm">درباره ما</span>

                            </div>

                            <svg viewBox="0 0 24 24"
                                class="size-4 text-slate-400
                                        transition-transform group-open:rotate-180"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </summary>

                        <div
                            class="mr-6 ml-2 mt-1 pr-4
                                    border-r-2 border-slate-200
                                    flex flex-col gap-1">

                            @if (in_array(1, $ids))
                                <a href="{{ route('aboutUs.create_edit') }}"
                                    class="px-4 py-3 rounded-lg text-sm transition
                                {{ Route::is('aboutUs.create_edit') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                    ایجاد درباره ما
                                </a>
                            @endif

                            <a href="{{ route('aboutUs.list') }}"
                                class="px-4 py-3 rounded-lg text-sm transition
                            {{ Route::is('aboutUs.list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                                درباره ما
                            </a>

                        </div>

                    </details>
                @endcan

                {{-- QR Codes --}}
                <details class="group rounded-xl overflow-hidden" @if (Route::is('generalQrCodes.*')) open @endif>

                    <summary
                        class="list-none cursor-pointer
                        flex items-center justify-between
                        px-4 py-3.5 rounded-xl transition-all
                        {{ Route::is('generalQrCodes.*') ? 'bg-white text-[#142033] font-bold' : 'text-slate-600 hover:bg-white' }}">

                        <div class="flex items-center gap-3">

                            <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-[#FF9018]" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                <rect x="3" y="14" width="7" height="7" rx="1" />
                                <path d="M14 14h3v3h-3zm4 4h3v3h-3zm0-4h3m-7 4v3" />
                            </svg>

                            <span class="text-sm">کیوآر کد</span>

                        </div>

                        <svg viewBox="0 0 24 24"
                            class="size-4 text-slate-400
                                    transition-transform group-open:rotate-180"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>

                    </summary>

                    <div
                        class="mr-6 ml-2 mt-1 pr-4
                                border-r-2 border-slate-200
                                flex flex-col gap-1">

                        <a href="{{ route('generalQrCodes.create') }}"
                            class="px-4 py-3 rounded-lg text-sm transition
                           {{ Route::is('generalQrCodes.create')
                               ? 'bg-orange-50 text-[#FF9018] font-bold'
                               : 'text-slate-500 hover:bg-white' }}">
                            ایجاد کیوآر کد جدید
                        </a>

                        <a href="{{ route('generalQrCodes.list') }}"
                            class="px-4 py-3 rounded-lg text-sm transition
                           {{ Route::is('generalQrCodes.list') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-slate-500 hover:bg-white' }}">
                            لیست کیوآر کدهای من
                        </a>

                    </div>

                </details>

            </nav>


            {{-- بخش حساب کاربری --}}
            <div class="mt-9">


                @if(Auth::check())
                <div class="px-4 py-2 lg:p-4 rounded-2xl bg-[#F5F7FA]">
                    <div class="flex flex-col gap-1">
                        <a href="{{ route('user.logout') }}"
                            class="px-3 py-2.5 rounded-xl text-sm text-rose-500
                                       hover:bg-white transition-colors">
                            خروج از حساب کاربری
                        </a>
                    </div>
                </div>
                @else

                <a href="{{ route('login') }}"
                    class="flex items-center justify-center gap-2
                               w-full py-3.5 rounded-2xl
                               bg-[#142033] text-white
                               hover:bg-[#FF9018] transition-all">

                    <svg viewBox="0 0 24 24" class="size-5"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                    </svg>

                    <span class="text-sm font-bold">
                        ورود | ثبت نام
                    </span>

                </a>

                @endif

            </div>

        </div>
       
    </aside>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuBlock = document.getElementById('menuBlock');

        if (menuBlock && menuBlock.parentElement !== document.body) {
            document.body.appendChild(menuBlock);
        }
    });
</script>