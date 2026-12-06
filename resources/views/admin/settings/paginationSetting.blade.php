@extends('admin.app.panel')

@section('title')
    رینسو | تنظیمات پیجینیشن
@endsection

@section('content')


<div id="successMessage"
    class="fixed inset-0 z-[9999] w-full h-dvh bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300
    @if (!session('success')) invisible opacity-0 pointer-events-none @endif">

    <div id="successMessageBox"
        class="w-full max-w-md rounded-2xl bg-white border border-slate-100 shadow-2xl p-6 sm:p-7
        transition-all duration-300
        @if (!session('success')) scale-95 translate-y-3 @else scale-100 translate-y-0 @endif">

        <div class="flex flex-col items-center text-center gap-4">

            {{-- آیکن موفقیت --}}
            <div class="size-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center">
                <svg viewBox="0 0 24 24" class="size-9 text-emerald-500"
                    fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            </div>

            {{-- متن --}}
            <div class="space-y-2">
                <h3 class="text-base font-black text-slate-800">
                    عملیات با موفقیت انجام شد
                </h3>

                <p class="text-sm leading-7 text-slate-500">
                    {{ session('success') }}
                </p>
            </div>

            {{-- دکمه بستن --}}
            <button type="button" onclick="closeSuccessMessage()"
                class="w-full h-11 mt-2 rounded-xl bg-[#101d38] hover:bg-[#091329] text-white text-sm font-bold transition active:scale-[0.98]">
                متوجه شدم
            </button>

        </div>
    </div>
</div>

<script>
    const successMessage = document.getElementById('successMessage');
    const successMessageBox = document.getElementById('successMessageBox');

    function closeSuccessMessage() {
        successMessage.classList.add('opacity-0', 'pointer-events-none');
        successMessageBox.classList.add('scale-95', 'translate-y-3');

        setTimeout(() => {
            successMessage.classList.add('invisible');
        }, 300);
    }

    if (!successMessage.classList.contains('invisible')) {
        setTimeout(closeSuccessMessage, 3000);
    }
</script>

    <div class="w-full max-w-5xl mx-auto px-3 sm:px-5 py-6 space-y-6" dir="rtl">
        {{-- تنظیمات --}}
        <div class="w-full bg-white border border-slate-100 rounded-2xl p-4 sm:p-6 shadow-sm">
            <form action="{{ route('setting.paginate.storeCount') }}" method="POST" class="space-y-5">
                @csrf

                <div class="max-w-md space-y-2">
                    <label for="pagination_count" class="block text-sm font-bold text-slate-700">
                        تعداد آیتم های پیجینیشن
                    </label>
                    <input type="hidden" name="key" value="pagination_count">
                    <input
                        type="number"
                        name="value"
                        id="pagination_count"
                        min="1"
                        step="1"
                        placeholder="مثلاً 10"
                        value="{{ old('pagination_count', $count ?? '') }}"
                        class="w-full in-fa h-12 px-4 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 font-bold outline-none transition focus:bg-white focus:border-[#ff9418] focus:ring-4 focus:ring-[#ff9418]/10 placeholder:text-slate-400"
                    >

                    @error('pagination_count')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-start">
                    <button
                        type="submit"
                        class="h-11 px-6 rounded-xl bg-[#101d38] hover:bg-[#091329] text-white text-sm font-bold transition active:scale-95"
                    >
                        ذخیره تنظیمات
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection