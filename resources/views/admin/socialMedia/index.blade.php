@extends('admin.app.panel')

@section('title', 'رینسو | همه شبکه های اجتماعی')

@section('content')
    <div class="w-full pb-6" dir="rtl">

        <form action="{{ route('socialMedia.deleteAll') }}" method="post"
            class="w-full overflow-hidden rounded-2xl border border-[#E6E9EF] bg-white shadow-sm">

            @csrf

            {{-- عنوان صفحه --}}
            <div class="flex items-center justify-between border-b border-[#E6E9EF] px-5 py-5 md:px-7">
                <div>
                    <h2 class="text-base font-bold text-[#101827] md:text-lg">
                        شبکه‌های اجتماعی
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        مدیریت و مشاهده شبکه‌های اجتماعی ثبت‌شده
                    </p>
                </div>

                <div class="flex size-10 items-center justify-center rounded-xl bg-[#FB9413]/10 text-[#FB9413]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 512 512" fill="currentColor">
                        <path
                            d="M256 0C114.6 0 0 114.6 0 256s114.6 256 256 256 256-114.6 256-256S397.4 0 256 0zm0 48c114.9 0 208 93.1 208 208s-93.1 208-208 208S48 370.9 48 256 141.1 48 256 48zm-24 88v96h-96v48h96v96h48v-96h96v-48h-96v-96h-48z" />
                    </svg>
                </div>
            </div>

            {{-- نوار انتخاب و حذف --}}
            <div
                class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E6E9EF] bg-[#F7F8FA] px-5 py-4 md:px-7">

                <label for="all" class="flex cursor-pointer items-center gap-2.5 text-sm text-[#263449]">
                    <input type="checkbox" id="all" onchange="checkAll()"
                        class="size-4 cursor-pointer rounded border-gray-300 accent-[#FB9413]">
                    <span>انتخاب همه</span>
                </label>

                <button type="submit"
                    class="flex items-center gap-2 rounded-lg bg-red-500 px-4 py-2 text-xs font-medium text-white transition hover:bg-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 448 512">
                        <path fill="currentColor"
                            d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80zm80 64V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16z" />
                    </svg>
                    حذف موارد انتخاب‌شده
                </button>
            </div>

            {{-- جدول --}}
            <div class="p-4 md:p-6">
                <div class="overflow-x-auto rounded-xl border border-[#E6E9EF]">

                    <table class="w-full min-w-[700px] border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#F7F8FA] text-xs font-semibold text-[#263449]">
                                <th class="w-12 px-3 py-4 text-center">انتخاب</th>
                                <th class="w-16 px-3 py-4 text-center">ردیف</th>
                                <th class="w-28 px-3 py-4 text-center">آیکون</th>
                                <th class="px-4 py-4 text-center">عنوان</th>
                                <th class="px-4 py-4 text-center">لینک</th>
                                <th class="w-32 px-3 py-4 text-center">عملیات</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E6E9EF] bg-white">
                            @php
                                $i = 1;
                            @endphp

                            @foreach ($socialMedias as $socialMedia)
                                <tr class="transition hover:bg-[#F9FAFB]">

                                    <td class="px-3 py-4 text-center">
                                        <input type="checkbox" class="check" name="socialMedias[]"
                                            value="{{ $socialMedia->id }}"
                                            class="size-4 cursor-pointer rounded border-gray-300 accent-[#FB9413]">
                                    </td>

                                    <td class="px-3 py-4 text-center text-xs text-gray-500">
                                        {{ $i }}
                                    </td>

                                    <td class="px-3 py-4 text-center">
                                        <div
                                            class="mx-auto flex size-12 items-center justify-center overflow-hidden rounded-xl border border-[#E6E9EF] bg-[#F7F8FA]">
                                            <img class="max-h-9 max-w-9 object-contain"
                                                src="{{ asset('storage/' . $socialMedia->icon_path) }}">
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 text-center font-medium text-[#263449]">
                                        {{ $socialMedia->title }}
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <span class="block max-w-xs truncate text-xs text-gray-500" dir="ltr">
                                            {{ $socialMedia->link }}
                                        </span>
                                    </td>

                                    <td class="px-3 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('socialMedia.edit', [$socialMedia]) }}"
                                                class="flex size-9 items-center justify-center rounded-lg bg-[#101827] text-white transition hover:bg-[#263449]"
                                                title="ویرایش">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4"
                                                    viewBox="0 0 512 512">
                                                    <path fill="currentColor"
                                                        d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25C446.8-3.1 401.2-3.1 373.1 25zM88 64C39.4 64 0 103.4 0 152V424c0 48.6 39.4 88 88 88H360c48.6 0 88-39.4 88-88V312c0-13.3-10.7-24-24-24s-24 10.7-24 24V424c0 22.1-17.9 40-40 40H88c-22.1 0-40-17.9-40-40V152c0-22.1 17.9-40 40-40H200c13.3 0 24-10.7 24-24s-10.7-24-24-24H88z" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('socialMedia.delete', [$socialMedia]) }}"
                                                class="flex size-9 items-center justify-center rounded-lg bg-red-50 text-red-500 transition hover:bg-red-500 hover:text-white"
                                                title="حذف">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4"
                                                    viewBox="0 0 448 512">
                                                    <path fill="currentColor"
                                                        d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80zm80 64V400c0 8.8-7.2 16-16-16s-16-16-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16-16s-16-16-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16-16s-16-16-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16z" />
                                                </svg>
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                                @php
                                    $i++;
                                @endphp
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </form>
    </div>

    <div class="mt-6 w-full flex flex-col items-center gap-4">

        {{-- Pagination Info --}}
        <div
            class="w-full flex flex-wrap items-center justify-center gap-x-2 gap-y-1 py-3 border-y-1 border-slate-300
                            text-xs sm:text-sm text-slate-500">

            <span>نمایش</span>

            <span class="font-bold text-slate-800 in-fa">
                {{ $socialMedias->firstItem() ?? 0 }}
            </span>

            <span>تا</span>

            <span class="font-bold text-slate-800 in-fa">
                {{ $socialMedias->lastItem() ?? 0 }}
            </span>

            <span>از</span>

            <span class="font-bold text-slate-800 in-fa">
                {{ $socialMedias->total() }}
            </span>

            <span>شبکه اجتماعی</span>

        </div>

        {{-- Pagination Links --}}
        <div class="w-full flex justify-center">
            {{ $socialMedias->onEachSide(1)->links() }}
        </div>

    </div>



    <script src="{{ asset('assets/js/checkAll.js') }}"></script>
@endsection
