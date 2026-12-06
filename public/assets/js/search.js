let sortType = document.getElementById('sortType')
let categories = document.querySelectorAll('.categories')
let socialMedias = document.querySelectorAll('.socialMedias')
let fromDate = document.getElementById('fromDate')
let toDate = document.getElementById('toDate')
let timeout


categories.forEach(category=>{
    category.addEventListener('change', ()=>{
        filters.category = []
        document.querySelectorAll('.categories').forEach(cat=>{
            if(cat.querySelector('input[type=checkbox]').checked){
                filters.category.push(cat.dataset.categoryId)
                console.log(cat.querySelector('input[type=checkbox]').value)
            }
        })
        getFilters()
    })
})


socialMedias.forEach(socialMedia=>{
    socialMedia.addEventListener('change', ()=>{
        filters.socialMedia = []
        document.querySelectorAll('.socialMedias').forEach(media=>{
            if(media.checked){
                filters.socialMedia.push(media.dataset.socialMediaId)
            }
        })
        getFilters()
    })
})

fromDate.addEventListener('input', ()=>{
    filters.fromDate = fromDate.value
    getFilters()
})
toDate.addEventListener('input', ()=>{
    filters.toDate = toDate.value
    getFilters()
})


sortType.addEventListener('change' ,()=>{
    filters.sortType = sortType.value
    getFilters()
})


document.getElementById('clearFilters').addEventListener('click', () => {
    categories.forEach(category => {
        category.querySelector('input[type=checkbox]').checked = false
    })

    socialMedias.forEach(socialMedia => {
        socialMedia.checked = false
    })

    fromDate.value = '1405/01/01'
    toDate.value = now

    sortType.value = 'desc'

    filters = {
        keyword: '',
        category: ['all'],
        socialMedia: ['all'],
        fromDate: '1405/01/01',
        toDate: now,
        sortType: 'desc',
        sortBy: 'created_at'
    }
    closeFilters()
    getFilters()
})


function getFilters(){
    console.log('Filters sent:', filters);

    $.ajax({
        url: api+'getFilters',
        type: "POST",
        dataType: "json",
        data: {
            filters: filters
        },
        success: function(response){
            console.log('Total response:', response.length);
            console.log('Response:', response);

            loadDatas(response);
        },
        error: function(xhr){
            console.error('failed to load data', xhr.responseText);
        }
    })
}

function loadDatas(datas) {
    let pages = datas;

    let profileGrid = document.getElementById('profileGrid');
    let resultCount = document.getElementById('resultCount');
    let emptyState = document.getElementById('emptyState');
    // let loadMore = document.getElementById('loadMore');

    profileGrid.innerHTML = '';

    resultCount.innerText = pages.length;

    if (pages.length === 0) {
        emptyState.classList.remove('hidden');
        // loadMore.classList.add('hidden');
        return;
    }

    emptyState.classList.add('hidden');
    // loadMore.classList.remove('hidden');

    pages.forEach((data, index) => {
        let tr = document.createElement('tr');

        tr.className = 'group hover:bg-slate-50/70 transition-colors';

        let html = `
            <!-- Row Number -->
            <td class="px-4 py-3.5 text-center">

                <span
                    class="inline-flex size-7 items-center justify-center
                    rounded-lg bg-slate-50 border border-slate-100
                    text-xs font-black text-slate-500">
                    ${index + 1}
                </span>

            </td>


            <!-- Image -->
            <td class="px-4 py-3.5 text-center">

                <a href="${url + data.social_qr_codes.slug}"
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

                <a href="${url + data.social_qr_codes.slug}"
                    class="block text-sm font-black text-[#142033]
                    hover:text-[#e47b0b] transition truncate">

                    ${data.title}

                </a>

                <p class="text-xs text-slate-400 mt-1 truncate max-w-40 lg:max-w-full">
                    ${data.subTitle || 'بدون زیرعنوان'}
                </p>

            </td>


            <!-- Description -->
            <!-- <td class="px-4 py-3.5">

                <p class="text-xs text-slate-500 leading-6 line-clamp-2 max-w-lg">
                    ${data.description || 'توضیحاتی ثبت نشده است.'}
                </p>

            </td> -->


            <!-- View -->
            <td class="px-4 py-3.5 text-center">

                <a href="${url + data.social_qr_codes.slug}"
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
        `;

        tr.innerHTML = html;
        profileGrid.appendChild(tr);
    });
}