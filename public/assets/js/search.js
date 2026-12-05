let searchInput = document.getElementById('searchInput')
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

    searchInput.value = ''
    fromDate.value = ''
    toDate.value = ''

    sortType.value = 'desc';

    filters = {
        keyword: '',
        category: ['all'],
        socialMedia: ['all'],
        fromDate: '',
        toDate: '',
        sortType: 'desc',
        sortBy: 'created_at'
    }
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

    let profileGrid = document.getElementById('profileGrid')
    let resultCount = document.getElementById('resultCount')
    let emptyState = document.getElementById('emptyState')
    let loadMore = document.getElementById('loadMore')

    profileGrid.innerHTML = '';

    resultCount.innerText = pages.length;

    if (pages.length === 0) {
        emptyState.classList.remove('hidden');
        loadMore.classList.add('hidden');
        return;
    }

    emptyState.classList.add('hidden');
    loadMore.classList.remove('hidden');

    pages.forEach(data => {
        let a = document.createElement('a');

        a.href = url + data.social_qr_codes.slug;

        a.className = `group block bg-white border border-slate-200/80 rounded-2xl overflow-hidden hover:border-[#ff9018]/60 hover:shadow-lg hover:shadow-orange-500/5 transition-all duration-300`;

        let html = `
    <div class="h-20 sm:h-28 relative bg-slate-100 overflow-visible">

        <img
            src="${data.cover_path ? storage + data.cover_path : url + 'assets/img/default-page.png'}"
            alt="کاور ${data.title}"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
        >

        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>

        <div class="absolute -bottom-6 right-4 w-[58px] h-[58px] sm:w-[68px] sm:h-[68px] rounded-2xl border-[3px] border-white bg-white overflow-hidden shadow-md">

            <img
                src="${data.logo_path ? storage + data.logo_path : url + 'assets/img/default-page.png'}"
                alt="لوگوی ${data.title}"
                class="w-full h-full object-cover"
            >

        </div>

        <div class="absolute top-2 left-2 w-7 h-7 rounded-lg bg-white/90 backdrop-blur-sm flex items-center justify-center text-slate-500 opacity-0 group-hover:opacity-100 transition-opacity">

            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M7 17 17 7M7 7h10v10"/>
            </svg>

        </div>

    </div>

    <div class="pt-8 sm:pt-10 px-3.5 sm:px-4 pb-4">

        <h3 class="font-bold text-[12px] sm:text-[13px] text-[#142033] truncate group-hover:text-[#e47b0b] transition-colors">
            ${data.title}
        </h3>

        <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1.5 truncate">
            ${data.subTitle ?? ''}
        </p>

        <p class="text-[10px] sm:text-[11px] text-slate-500 leading-5 sm:leading-6 line-clamp-2 mt-2.5">
            ${data.description ?? ''}
        </p>

    </div>
`;

        a.innerHTML = html;
       profileGrid.appendChild(a)
    })
}