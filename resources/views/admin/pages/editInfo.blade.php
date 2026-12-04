
<div class="relative p-2 sm:p-3 border border-dashed border-zinc-300 rounded-2xl bg-white shadow-sm">


        <!-- دکمه ویرایش -->
        <button
                type="button"
                onclick="pup_up_edit('oppen')"
                aria-label="ویرایش اطلاعات صفحه"
                class="absolute -top-4 -right-1 sm:-right-4 z-[40] size-11 rounded-xl
                   bg-white border border-gray-200 shadow-md
                   flex items-center justify-center
                   text-[#eb3153] hover:bg-[#eb3153] hover:text-white
                   transition-all duration-300 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" onclick="pup_up_edit('oppen')"
                 class="size-5 fill-current">
                <path d="M395.8 39.6c9.4-9.4 24.6-9.4 33.9 0l42.6 42.6c9.4 9.4 9.4 24.6 0 33.9L417.6 171 341 94.4l54.8-54.8zM318.4 117L395 193.6 159.6 428.9c-7.6 7.6-16.9 13.1-27.2 16.1L39.6 472.4l27.3-92.8c3-10.3 8.6-19.6 16.1-27.2L318.4 117zM452.4 17c-21.9-21.9-57.3-21.9-79.2 0L60.4 329.7c-11.4 11.4-19.7 25.4-24.2 40.8L.7 491.5c-1.7 5.6-.1 11.7 4 15.8s10.2 5.7 15.8 4l121-35.6c15.4-4.5 29.4-12.9 40.8-24.2L495 138.8c21.9-21.9 21.9-57.3 0-79.2L452.4 17z"/>
            </svg>
        </button>

        <!-- پنجره ویرایش -->
        <div id="pup_up_edit_profile"
             class="fixed inset-0 z-[666] w-full h-dvh
                    bg-gray-950/50 backdrop-blur-sm
                    flex items-center justify-center
                    p-3 sm:p-5
                    opacity-0 invisible pointer-events-none
                    transition-all duration-300">

            <div class="w-full max-w-md max-h-[90dvh] sm:max-h-[85dvh]
                        bg-white rounded-2xl sm:rounded-3xl
                        shadow-2xl overflow-hidden
                        flex flex-col
                        scale-95 transition-transform duration-300"
                 id="pup_up_edit_profile_box">

                <!-- هدر -->
                <div class="flex items-center justify-between px-4 sm:px-6 py-4
                            border-b border-gray-100 shrink-0">

                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-gray-800">
                            ویرایش صفحه
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">
                            اطلاعات ظاهری صفحه خود را مدیریت کنید
                        </p>
                    </div>

                    <button
                            type="button"
                            onclick="pup_up_edit('close')"
                            aria-label="بستن"
                            class="size-11 rounded-xl bg-gray-50 border border-gray-100
                               flex items-center justify-center
                               text-gray-500 hover:bg-red-50 hover:text-red-500
                               transition-all active:scale-95">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 384 512"
                             class="size-4 fill-current">
                            <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                        </svg>
                    </button>
                </div>

                <!-- محتوای قابل اسکرول -->
                <div class="p-4 sm:p-6 overflow-y-auto">

                    <!-- آپلود تصاویر -->
                    <div class="mb-6">
                        <div class="mb-3">
                            <h4 class="text-sm font-bold text-gray-800">
                                تصاویر صفحه
                            </h4>
                            <p class="text-xs text-gray-400 mt-1">
                                تصاویر کاور و لوگوی کسب‌وکارت را انتخاب کن
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-3">

                            <div class="p-3 rounded-xl border border-gray-200 bg-gray-50/70">
                                <label for="cover_image"
                                       class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
                                    <span class="size-8 rounded-lg bg-pink-100 text-[#eb3153]
                                                 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 512 512"
                                             class="size-4 fill-current">
                                            <path d="M464 64H48C21.5 64 0 85.5 0 112v288c0 26.5 21.5 48 48 48h416c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48zM48 112h416v288H48V112zm64 240l80-96 64 72 48-56 96 112H80l32-32z"/>
                                        </svg>
                                    </span>
                                    عکس کاور صفحه
                                </label>

                                <input type="file" name="cover_image" id="cover_image"
                                       accept="image/*"
                                       class="w-full text-xs text-gray-600
                                              file:ml-2 file:py-2.5 file:px-3
                                              file:rounded-lg file:border-0
                                              file:bg-white file:text-gray-700
                                              file:font-medium file:shadow-sm
                                              hover:file:bg-pink-50
                                              cursor-pointer">
                            </div>

                            <div class="p-3 rounded-xl border border-gray-200 bg-gray-50/70">
                                <label for="logo_image"
                                       class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
                                    <span class="size-8 rounded-lg bg-pink-100 text-[#eb3153]
                                                 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 512 512"
                                             class="size-4 fill-current">
                                            <path d="M256 0C114.6 0 0 114.6 0 256s114.6 256 256 256 256-114.6 256-256S397.4 0 256 0zm0 96a80 80 0 1 1 0 160 80 80 0 0 1 0-160zm0 352c-70.7 0-133.3-35.5-170.7-89.6C104.4 308.6 175.2 272 256 272s151.6 36.6 170.7 86.4C389.3 412.5 326.7 448 256 448z"/>
                                        </svg>
                                    </span>
                                    لوگوی صفحه
                                </label>

                                <input type="file" name="logo_image" id="logo_image"
                                       accept="image/*"
                                       class="w-full text-xs text-gray-600
                                              file:ml-2 file:py-2.5 file:px-3
                                              file:rounded-lg file:border-0
                                              file:bg-white file:text-gray-700
                                              file:font-medium file:shadow-sm
                                              hover:file:bg-pink-50
                                              cursor-pointer">
                            </div>

                        </div>
                    </div>

                    <!-- نام صفحه -->
                    <div class="mb-5 pt-5 border-t border-gray-100">

                        <div class="flex items-center gap-2 mb-2">
                            <label for="titleInput"
                                   class="text-sm font-semibold text-gray-700">
                                نام صفحه
                            </label>

                            <div class="relative group">
                                <button type="button"
                                        aria-label="راهنمای نام صفحه"
                                        class="size-8 flex items-center justify-center rounded-full
                                               text-gray-400 hover:bg-pink-50 hover:text-[#eb3153]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24" class="size-4">
                                        <circle cx="12" cy="12" r="10"
                                                fill="none" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M12 11v5m0-8h.01"
                                              stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round"/>
                                    </svg>
                                </button>

                                <div class="absolute bottom-full right-0 mb-1 w-56 p-3
                                            bg-gray-800 text-white text-xs leading-6
                                            rounded-xl opacity-0 invisible
                                            group-hover:opacity-100 group-hover:visible
                                            transition-all duration-200 z-50 shadow-lg
                                            pointer-events-none">
                                    این نام به‌عنوان عنوان اصلی صفحه نمایش داده می‌شود.
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center px-3 py-3.5 rounded-xl
                                    bg-gray-50 border border-gray-200
                                    focus-within:bg-white focus-within:border-[#eb3153]
                                    focus-within:ring-4 focus-within:ring-pink-100
                                    transition-all">
                            <input
                                    type="text"
                                    name="title"
                                    id="titleInput"
                                    class="w-full outline-none bg-transparent text-sm text-gray-700"
                                    value="{{ $page->title }}"
                                    placeholder="مثلاً: فروشگاه شهرپشم">
                        </div>
                    </div>

                    <!-- عنوان فرعی -->
                    <div class="mb-2 pt-5 border-t border-gray-100">

                        <div class="flex items-center gap-2 mb-2">
                            <label for="subTitleInput"
                                   class="text-sm font-semibold text-gray-700">
                                عنوان فرعی صفحه
                            </label>

                            <div class="relative group">
                                <button type="button"
                                        aria-label="راهنمای عنوان فرعی"
                                        class="size-8 flex items-center justify-center rounded-full
                                               text-gray-400 hover:bg-pink-50 hover:text-[#eb3153]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24" class="size-4">
                                        <circle cx="12" cy="12" r="10"
                                                fill="none" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M12 11v5m0-8h.01"
                                              stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round"/>
                                    </svg>
                                </button>

                                <div class="absolute bottom-full right-0 mb-1 w-56 p-3
                                            bg-gray-800 text-white text-xs leading-6
                                            rounded-xl opacity-0 invisible
                                            group-hover:opacity-100 group-hover:visible
                                            transition-all duration-200 z-50 shadow-lg
                                            pointer-events-none">
                                    این متن به‌عنوان زیرعنوان اصلی صفحه نمایش داده می‌شود.
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center px-3 py-3.5 rounded-xl
                                    bg-gray-50 border border-gray-200
                                    focus-within:bg-white focus-within:border-[#eb3153]
                                    focus-within:ring-4 focus-within:ring-pink-100
                                    transition-all">
                            <input
                                    type="text"
                                    name="subTitle"
                                    id="subTitleInput"
                                    class="w-full outline-none bg-transparent text-sm text-gray-700"
                                    value="{{ $page->subTitle }}"
                                    placeholder="مثلاً: توضیح کوتاهی درباره کسب‌وکار شما...">
                        </div>
                    </div>

                    <input type="hidden" id="page_id" value="{{ $page->id }}">

                </div>

                <!-- فوتر ثابت -->
                <div class="px-4 sm:px-6 py-4 border-t border-gray-100
                            bg-white shrink-0">
                    <div class="flex gap-3">

                        <button
                                type="button"
                                onclick="pup_up_edit('close')"
                                class="flex-1 min-h-12 rounded-xl border border-gray-200
                                   text-gray-600 text-sm font-medium
                                   hover:bg-gray-50 transition-all active:scale-95">
                            انصراف
                        </button>

                        <button
                                type="button"
                                onclick="saveAllChanges()"
                                class="flex-[1.5] min-h-12 rounded-xl
                                   bg-[#eb3153] text-white text-sm font-bold
                                   shadow-lg shadow-pink-200
                                   hover:bg-[#d92347] transition-all
                                   active:scale-95">
                            ثبت تغییرات
                        </button>

                    </div>
                </div>

            </div>
        </div>



    <!-- کاور صفحه -->
    <div class="overflow-hidden rounded-xl">
        <img
                class="w-full h-[130px] sm:h-[160px] lg:h-[200px] object-cover"
                id="pageCover"
                src="{{ $page->cover_path ? asset('storage/' . $page->cover_path) : asset('assets/img/bg-page.jpg')}}"
                alt="">
    </div>

    <!-- اطلاعات صفحه -->
    <div class="flex flex-col items-center justify-end w-full h-[100px] px-3 text-center">
        <h2 class="text-base lg:text-lg font-bold text-gray-800"
            id="pageTitle">
            {{ $page->title }}
        </h2>

        <span class="block text-sm text-gray-500 mt-1"
              id="pageSubTitle">
            {{ $page->subTitle }}
        </span>
    </div>

    <!-- لوگو -->
    <img
            src="{{ $page->logo_path ? asset('storage/' . $page->logo_path) : asset('assets/img/user.png') }}"
            id="pageLogo"
            class="size-20 lg:size-30 rounded-full absolute inset-1/2
               translate-x-1/2 -translate-y-1/5 object-cover
               border-4 border-white shadow-md"
            alt="">

</div>

<script>
    let pup_up_edit_profile = document.getElementById('pup_up_edit_profile');

    function pup_up_edit(view) {
        const modalBox = document.getElementById('pup_up_edit_profile_box');

        if (view === 'oppen') {
            pup_up_edit_profile.classList.remove(
                'opacity-0',
                'invisible',
                'pointer-events-none'
            );

            modalBox.classList.remove('scale-95');
            modalBox.classList.add('scale-100');
        }

        if (view === 'close') {
            pup_up_edit_profile.classList.add(
                'opacity-0',
                'invisible',
                'pointer-events-none'
            );

            modalBox.classList.remove('scale-100');
            modalBox.classList.add('scale-95');
        }
    }

    // بستن پنجره با کلیک روی فضای بیرون
    pup_up_edit_profile.addEventListener('click', function(event) {
        if (event.target === pup_up_edit_profile) {
            pup_up_edit('close');
        }
    });

    // بستن پنجره با کلید Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            pup_up_edit('close');
        }
    });
</script>
