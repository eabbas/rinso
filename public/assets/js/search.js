
let sortType = document.getElementById('sortType');
let categories = document.querySelectorAll('.categories');
let socialMedias = document.querySelectorAll('.socialMedias');
let fromDate = document.getElementById('fromDate');
let toDate = document.getElementById('toDate');

let profileGrid = document.getElementById('profileGrid');
let resultCount = document.getElementById('resultCount');
let emptyState = document.getElementById('emptyState');
let pagination = document.getElementById('pagination');


// مقداردهی اولیه
filters.keyword = profileGrid.dataset.keyword || '';
filters.page = Number(profileGrid.dataset.currentPage) || 1;


// تغییر دسته‌بندی
categories.forEach(category => {
    category.addEventListener('change', () => {

        filters.category = [];

        document.querySelectorAll('.categories').forEach(cat => {
            if (cat.querySelector('input[type=checkbox]').checked) {
                filters.category.push(cat.dataset.categoryId);
            }
        });

        filters.page = 1;
        getFilters();
    });
});


// تغییر شبکه اجتماعی
socialMedias.forEach(socialMedia => {
    socialMedia.addEventListener('change', () => {

        filters.socialMedia = [];

        document.querySelectorAll('.socialMedias').forEach(media => {
            if (media.checked) {
                filters.socialMedia.push(media.dataset.socialMediaId);
            }
        });

        filters.page = 1;
        getFilters();
    });
});


// تغییر تاریخ شروع
fromDate.addEventListener('input', () => {
    filters.fromDate = fromDate.value;
    filters.page = 1;
    getFilters();
});


// تغییر تاریخ پایان
toDate.addEventListener('input', () => {
    filters.toDate = toDate.value;
    filters.page = 1;
    getFilters();
});


// تغییر مرتب‌سازی
sortType.addEventListener('change', () => {
    filters.sortType = sortType.value;
    filters.page = 1;
    getFilters();
});


// پاک کردن فیلترها
document.getElementById('clearFilters').addEventListener('click', () => {

    categories.forEach(category => {
        category.querySelector('input[type=checkbox]').checked = false;
    });

    socialMedias.forEach(socialMedia => {
        socialMedia.checked = false;
    });

    fromDate.value = '1405/01/01';
    toDate.value = now;

    sortType.value = 'desc';

    filters = {
        keyword: '',
        category: ['all'],
        socialMedia: ['all'],
        fromDate: '1405/01/01',
        toDate: now,
        sortType: 'desc',
        sortBy: 'date',
        page: 1
    };

    closeFilters();
    getFilters();
});


// دریافت اطلاعات
function getFilters() {

    $.ajax({
        url: api + 'getFilters',
        type: 'POST',
        dataType: 'json',

        data: {
            filters: filters
        },

        success: function (response) {
            loadDatas(response);
        },

        error: function (xhr) {
            console.error('Failed to load data', xhr.responseText);
        }
    });
}


// نمایش اطلاعات
function loadDatas(response) {

    let pages = response.data || [];

    profileGrid.innerHTML = '';

    // تعداد کل نتایج
    resultCount.innerText = response.total;

    // حالت بدون نتیجه
    if (pages.length === 0) {
        emptyState.classList.remove('hidden');
        pagination.innerHTML = '';
        return;
    }

    emptyState.classList.add('hidden');

    // ساخت ردیف‌ها
    pages.forEach(data => {

        let tr = document.createElement('tr');

        tr.className = 'group hover:bg-slate-50/70 transition-colors';

        let slug = data.social_qr_codes?.slug || '';

        let html = `

            <!-- Image -->
            <td class="py-3.5 text-center">

                <a href="${url + slug}"
                    class="relative inline-flex size-12 rounded-xl
                    overflow-hidden bg-slate-100 border border-slate-100
                    items-center justify-center">

                    <img
                        src="${data.logo_path ? storage + data.logo_path : url + 'assets/img/default-page.png'}"
                        onerror="this.onerror=null;this.src='${url}assets/img/default-page.png'"
                        alt="لوگوی ${data.title}"
                        class="w-full h-full object-cover">

                </a>

            </td>


            <!-- Title -->
            <td class="px-4 py-3.5">

                <a href="${url + slug}"
                    class="block text-xs lg:text-sm font-bold text-[#142033]
                    hover:text-[#e47b0b] transition truncate">

                    ${data.title}

                </a>

                <p class="text-xs text-slate-400 mt-1 truncate hidden lg:block lg:max-w-full">
                    ${data.subTitle || 'بدون زیرعنوان'}
                </p>

            </td>


            <!-- View -->
            <td class="px-4 py-3.5 text-center">

                <a href="${url + slug}"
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

                </a>

            </td>

        `;

        tr.innerHTML = html;
        profileGrid.appendChild(tr);
    });


    // به‌روزرسانی شماره صفحات
    filters.page = response.current_page;

    renderPagination(
        response.current_page,
        response.last_page
    );
}


// ساخت پیجینیشن
function renderPagination(currentPage, lastPage) {

    pagination.innerHTML = '';

    if (lastPage <= 1) return;

    let pages = [];

    // اگر تعداد صفحات کم باشد، همه نمایش داده شوند
    if (lastPage <= 7) {

        for (let i = 1; i <= lastPage; i++) {
            pages.push(i);
        }

    } else {

        pages = [
            1,
            currentPage - 1,
            currentPage,
            currentPage + 1,
            lastPage
        ];

        pages = [...new Set(pages)]
            .filter(page => page >= 1 && page <= lastPage)
            .sort((a, b) => a - b);
    }


    // دکمه قبلی
    pagination.appendChild(
        createPageButton(
            'previous',
            currentPage - 1,
            currentPage === 1
        )
    );


    // شماره صفحات
    let previousPage = null;

    pages.forEach(page => {

        // نمایش سه نقطه بین صفحات
        if (previousPage !== null && page - previousPage > 1) {

            let dots = document.createElement('span');

            dots.className = 'px-1 text-slate-400 text-sm';
            dots.innerText = '...';

            pagination.appendChild(dots);
        }

        let button = createPageButton(
            page,
            page,
            false,
            page === currentPage
        );

        pagination.appendChild(button);

        previousPage = page;
    });


    // دکمه بعدی
    pagination.appendChild(
        createPageButton(
            'next',
            currentPage + 1,
            currentPage === lastPage
        )
    );
}


// ساخت دکمه صفحه
function createPageButton(label, page, disabled = false, active = false) {

    let button = document.createElement('button');

    button.type = 'button';
    button.dataset.page = page;
    button.disabled = disabled;

    button.className = `
        pagination-btn
        min-w-9 h-9 px-2 rounded-xl border
        flex items-center justify-center
        text-xs font-bold transition
        ${active
            ? 'bg-[#ff9018] border-[#ff9018] text-white'
            : 'bg-white border-slate-200 text-slate-600 hover:border-[#ff9018] hover:text-[#d97706]'
        }
        disabled:opacity-40 disabled:cursor-not-allowed
    `;

    if (label === 'previous') {

        button.innerHTML = `
            <svg class="size-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m15 18-6-6 6-6" />
            </svg>
        `;

    } else if (label === 'next') {

        button.innerHTML = `
            <svg class="size-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m9 18 6-6-6-6" />
            </svg>
        `;

    } else {

        button.innerText = label;
    }

    if (active) {
        button.setAttribute('aria-current', 'page');
    }

    return button;
}


// کلیک روی شماره صفحات
pagination.addEventListener('click', function (e) {

    let button = e.target.closest('.pagination-btn');

    if (!button || button.disabled) return;

    let selectedPage = Number(button.dataset.page);

    if (!selectedPage || selectedPage === filters.page) return;

    filters.page = selectedPage;

    getFilters();

});
