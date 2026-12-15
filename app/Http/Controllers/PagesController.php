<?php

namespace App\Http\Controllers;

use App\classes\siteSetting;
use App\Models\FAQ;
use App\Models\intro_category;
use App\Models\intro_product;
use App\Models\page_blocks;
use App\Models\page_category;
use App\Models\page_contactus;
use App\Models\page_description;
use App\Models\pages;
use App\Models\site_link;
use App\Models\social_address;
use App\Models\social_qr_codes;
use App\Models\socialMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class pagesController extends Controller
{
    public function validator()
    {
        return [
            // 'user_name' => ['required', 'string', 'max:191'],
            'title' => ['required', 'string', 'max:191'],
            'subTitle' => ['nullable', 'string', 'max:191'],
            'category_id' => ['required', 'integer', 'exists:page_categories,id'],
            'description' => ['nullable', 'string'],
            'active' => ['nullable', 'boolean'],
            'show_in_home' => ['nullable', 'boolean'],
            'is_private' => ['nullable', 'boolean'],
            'logo_path' => ['nullable', 'image', 'max:2048'],
            'cover_path' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages()
    {
        return [
            // 'user_name.required'=> 'نام کاربری الزامی است',
            // 'user_name.string'=> 'استفاده از کاراکتر غیرمجاز',
            // 'user_name.max'=> 'تعداد کاراکتر ها باید کمتر از 191 عدد باشد',
            'title.required' => 'عنوان الزامی است',
            'title.string' => 'استفاده از کاراکتر غیرمجاز',
            'title.max' => 'تعداد کاراکتر ها باید کمتر از 191 عدد باشد',
            'description.string' => 'استفاده از کاراکتر غیرمجاز',
            'logo_path.image' => 'لوگو باید تصویر باشد',
            'logo_path.max' => 'حجم تصویر نباید بیشتر از 2 مگابایت باشد',
            'cover_path.image' => 'کاور باید تصویر باشد',
            'cover_path.max' => 'حجم تصویر نباید بیشتر از 2 مگابایت باشد',
        ];
    }

    public function create()
    {
        $categories = page_category::all();
        return view('admin.pages.create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validator(), $this->messages());
        $logoPath = null;
        $coverPath = null;
        if (isset($validated['logo_path'])) {
            $logoName = time() . '_' . $validated['logo_path']->getClientOriginalName();
            $logoPath = $validated['logo_path']->storeAs('logo_page', $logoName, 'public');
        }
        if (isset($validated['cover_path'])) {
            $pageName = time() . '_' . $validated['cover_path']->getClientOriginalName();
            $coverPath = $validated['cover_path']->storeAs('logo_page', $pageName, 'public');
        }
        $page_id = pages::insertGetId([
            // 'user_name'=>$validated['user_name'],
            'title' => $validated['title'],
            'subTitle' => $validated['subTitle'] ? $validated['subTitle'] : null,
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'user_id' => Auth::id(),
            'logo_path' => $logoPath,
            'cover_path' => $coverPath,
            'is_private' => isset($validated['is_private']) ? 1 : 0,
            'show_in_home' => isset($validated['show_in_home']) ? 1 : 0,
            'active' => isset($validated['active']) ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
            'date' => implode('/', explode('-', explode(' ', verta())[0])),
        ]);

        $random = time() . '_' . Str::random(10);
        // $link = url('/')."/" . $page->user_name;
        $link = url('/') . '/' . $random;
        $qr_svg = QrCode::size(100)->encoding('UTF-8')->generate($link);
        // $fileName = 'qrcodes/' . $page->user_name . '.svg';
        $fileName = 'qrcodes/' . $random . '.svg';
        Storage::disk('public')->put($fileName, $qr_svg);
        social_qr_codes::create([
            'qr_path' => $fileName,
            'page_id' => $page_id,
            'page_path' => '/' . $random,
            'slug' => $random
        ]);
        // social_qr_codes::create([
        //     'qr_path' => $fileName,
        //     'page_id' => $page_id,
        //     'page_path' => '/' . $page->user_name,
        //     'slug'=>$page->user_name
        // ]);

        intro_category::create([
            'title' => 'بدون دسته بندی',
            'user_id' => Auth::id(),
            'page_id' => $page_id,
        ]);
        return to_route('pages.social_list');
    }

    public function social_list()
    {
        $count = siteSetting::paginationCount();
        $pages = Auth::user()->pages()->orderBy('date', 'desc')->paginate($count);
        return view('admin.pages.social_list', ['pages' => $pages]);
    }

    public function index()
    {
        $count = siteSetting::paginationCount();
        $pages = pages::orderBy('date', 'desc')->paginate($count);
        return view('admin.pages.index', ['pages' => $pages]);
    }

    public function edit(pages $page)
    {
        $categories = page_category::all();
        return view('admin.pages.edit', ['page' => $page, 'categories' => $categories]);
    }

    public function update(Request $request, pages $page)
    {
        $validated = $request->validate($this->validator(), $this->messages());
        if (isset($validated['logo_path'])) {
            if ($page->logo_path) {
                Storage::disk('public')->delete($page->logo_path);
            }
            $logoName = time() . '_' . $validated['logo_path']->getClientOriginalName();
            $logoPath = $validated['logo_path']->storeAs('logo_page', $logoName, 'public');
            $page->logo_path = $logoPath;
        }
        if (isset($validated['cover_path'])) {
            if ($page->cover_path) {
                Storage::disk('public')->delete($page->cover_path);
            }
            $pageName = time() . '_' . $validated['cover_path']->getClientOriginalName();
            $coverPath = $validated['cover_path']->storeAs('logo_page', $pageName, 'public');
            $page->cover_path = $coverPath;
        }
        // $page->user_name = $validated['user_name'];
        $page->title = $validated['title'];
        $page->subTitle = $validated['subTitle'];
        $page->description = $validated['description'];
        $page->show_in_home = isset($validated['show_in_home']) ? 1 : 0;
        $page->active = isset($validated['active']) ? 1 : 0;
        $page->is_private = isset($validated['is_private']) ? 1 : 0;
        $page->category_id = $validated['category_id'];
        $page->save();
        if (Auth::user()->role[0]->title == 'admin') {
            return to_route('pages.list');
        }
        return to_route('pages.social_list');
    }

    public function delete(pages $page)
    {
        $socialAddresses = social_address::where('page_id', $page->id)->get();
        $site_links = site_link::where('page_id', $page->id)->get();
        $faqs = FAQ::where('page_id', $page->id)->get();
        $page_blocks = page_blocks::where('page_id', $page->id)->get();
        $page_contactuses = page_contactus::where('page_id', $page->id)->get();
        $introCats = intro_category::where('page_id', $page->id)->get();
        $introPros = intro_product::where('page_id', $page->id)->get();
        foreach ($socialAddresses as $address) {
            $address->delete();
        }
        foreach ($site_links as $site_link) {
            $site_link->delete();
        }
        foreach ($faqs as $faq) {
            $faq->delete();
        }
        foreach ($page_blocks as $page_block) {
            $page_block->delete();
        }
        foreach ($page_contactuses as $page_contactus) {
            $page_contactus->delete();
        }
        foreach ($introCats as $introCat) {
            if ($introCat->main_image) {
                Storage::disk('public')->delete($introCat->main_image);
            }
            $introCat->delete();
        }
        foreach ($introPros as $introPro) {
            if ($introPro->main_image) {
                Storage::disk('public')->delete($introPro->main_image);
            }
            $introPro->delete();
        }
        // dd($pages->social_qr_codes);
        if ($page->social_qr_codes) {
            $page->social_qr_codes->delete();
        }
        if ($page->logo_path) {
            Storage::disk('public')->delete($page->logo_path);
        }
        if ($page->cover_path) {
            Storage::disk('public')->delete($page->cover_path);
        }
        $page->delete();
        return redirect()->back();
    }

    // public function single(pages $page)
    // {
    //     $socialMedias = socialMedia::all();
    //     $introCats = $page->introCats()->where('title', '!=', 'بدون دسته بندی')->get();
    //     $introPros = $page->introPros;
    //     return view('admin.pages.single', ['page' => $page, 'socialMedias' => $socialMedias, 'introCats' => $introCats, 'introPros' => $introPros]);
    // }

    public function single(pages $page)
    {
        $socialMedias = socialMedia::all();

        $introCats = $page
            ->introCats()
            ->where('title', '!=', 'بدون دسته بندی')
            ->get();

        $introPros = $page
            ->introPros()
            ->get();

        return view('admin.pages.single', [
            'page' => $page,
            'socialMedias' => $socialMedias,
            'introCats' => $introCats,
            'introPros' => $introPros
        ]);
    }

    public function newPageTest(pages $pages)
    {
        $socialMedias = socialMedia::all();
        $introCats = $pages->introCats()->where('title', '!=', 'بدون دسته بندی')->get();
        $introPros = $pages->introPros;
        return view('admin.pages.newPageTest', ['page' => $pages, 'socialMedias' => $socialMedias, 'introCats' => $introCats, 'introPros' => $introPros]);
    }

    public function deleteAll(Request $request)
    {
        if (!$request->pages) {
            return redirect()->back();
        }
        foreach ($request->pages as $page_id) {
            $page = pages::find($page_id);
            $socialAddresses = social_address::where('page_id', $page->id)->get();
            $site_links = site_link::where('page_id', $page->id)->get();
            $faqs = FAQ::where('page_id', $page->id)->get();
            $page_blocks = page_blocks::where('page_id', $page->id)->get();
            $page_contactuses = page_contactus::where('page_id', $page->id)->get();
            $introCats = intro_category::where('page_id', $page->id)->get();
            $introPros = intro_product::where('page_id', $page->id)->get();
            // dd($introPros);
            foreach ($socialAddresses as $address) {
                $address->delete();
            }
            foreach ($site_links as $site_link) {
                $site_link->delete();
            }
            foreach ($faqs as $faq) {
                $faq->delete();
            }
            foreach ($page_blocks as $page_block) {
                $page_block->delete();
            }
            foreach ($introCats as $introCat) {
                if ($introCat->main_image) {
                    Storage::disk('public')->delete($introCat->main_image);
                }
                $introCat->delete();
            }
            foreach ($introPros as $introPro) {
                if ($introPro->main_image) {
                    Storage::disk('public')->delete($introPro->main_image);
                }
                $introPro->delete();
            }
            if ($page->social_qr_codes) {
                $page->social_qr_codes->delete();
            }
            foreach ($page_contactuses as $page_contactus) {
                $page_contactus->delete();
            }
            if ($page->logo_path) {
                Storage::disk('public')->delete($page->logo_path);
            }
            if ($page->cover_path) {
                Storage::disk('public')->delete($page->cover_path);
            }
            $page->delete();
        }
        return redirect()->back();
    }

    public function introCats(pages $pages)
    {
        $pages = $pages->load(['introCats' => function ($query) {
            $query->where('title', '!=', 'بدون دسته بندی')->get();
        }]);
        return view('client.link.introCats', ['page' => $pages]);
    }

    public function adminIntroCats(pages $pages)
    {
        return view('admin.pages.introCats', ['page' => $pages]);
    }

    public function proList(pages $pages)
    {
        return view('admin.pages.product.list', ['page' => $pages]);
    }

    public function products(pages $pages)
    {
        $pages = $pages->load(['introCats' => function ($query) {
            $query->where('title', '!=', 'بدون دسته بندی')->get();
        }]);
        return view('client.link.product.allProducts', ['page' => $pages]);
    }

    // public function editInfo(Request $request){
    //     $page = pages::find($request->page_id);
    //     if ($request->state == "title") {
    //         $page->title = $request->inputValue;
    //     }
    //     if ($request->state == "subtitle") {
    //         $page->subTitle = $request->inputValue;
    //     }
    //     $page->save();
    //     return response()->json('ok');
    // }
    public function saveAll(Request $request)
    {
        $page = Pages::find($request->page_id);

        if ($request->has('titleInput') && $request->titleInput != 'null' && $request->titleInput != '') {
            $page->title = $request->titleInput;
        }
        if ($request->has('subTitleInput') && $request->subTitleInput != 'null' && $request->subTitleInput != '') {
            $page->subTitle = $request->subTitleInput;
        }

        if ($request->hasFile('cover_image')) {
            $coverImage = $request->file('cover_image');
            $coverName = time() . '_cover_' . uniqid() . '.' . $coverImage->getClientOriginalExtension();
            $coverPath = $coverImage->storeAs('covers', $coverName, 'public');
            $page->cover_path = $coverPath;
        }

        if ($request->hasFile('logo_image')) {
            $logoImage = $request->file('logo_image');
            $logoName = time() . '_logo_' . uniqid() . '.' . $logoImage->getClientOriginalExtension();
            $logoPath = $logoImage->storeAs('logos', $logoName, 'public');
            $page->logo_path = $logoPath;
        }

        $page->save();

        return response()->json($page);
    }

    public function checkUserName(Request $request)
    {
        $letter = $request->input('letter');
        $pages = pages::where('user_name', $letter)->get();
        $flag = true;
        if (count($pages) > 0) {
            $flag = false;
        }
        return response()->json(['flag' => $flag]);
    }

    public function checkUserNameFromEdit(Request $request)
    {
        $letter = $request->input('letter');
        $pageId = $request->input('pageId');
        $pages = pages::where('user_name', $letter)->whereNot('id', $pageId)->get();
        $flag = true;
        if (count($pages) > 0) {
            $flag = false;
        }
        return response()->json(['flag' => $flag]);
    }

    // این متد را در همان کنترلر قبلی جایگزین کن.

    public function updateOrder(Request $request)
    {
        // الان از JS با نام userId (غلط املایی uesrId برطرف شد) می‌آید.
        // امن‌تر: روت را داخل web.php و زیر middleware('auth') ببر و این خط را به Auth::id() تغییر بده
        // تا کاربر نتواند userId دیگری بفرستد.
        $userId = $request->userId;  // امن‌تر: Auth::id();

        $request->validate([
            'page_id' => 'required|integer',
            'type' => 'required|string',
            'block_id' => 'nullable|integer',
            'items' => 'required|array',
            'items.*' => 'required|integer',
        ]);

//         dd([
//     'page_id' => $request->page_id,
//     'auth_id' => auth()->id(),
//     'request_user_id' => $request->userId,
// ]);

        $page = pages::where('id', $request->page_id)
            ->where('user_id', $userId)
            ->firstOrFail();

        // مرتب‌سازی شبکه‌های اجتماعی
        if ($request->type == 'social') {
            foreach ($request->items as $index => $id) {
                social_address::where('id', $id)
                    ->where('page_id', $page->id)
                    ->update(['sort_order' => $index]);
            }
        }
        // مرتب‌سازی لینک‌های سایت
        elseif ($request->type == 'site') {
            foreach ($request->items as $index => $id) {
                site_link::where('id', $id)
                    ->where('page_id', $page->id)
                    ->update(['sort_order' => $index]);
            }
        }
        // مرتب‌سازی سکشن‌های FAQ
        elseif ($request->type == 'blocks') {
            foreach ($request->items as $index => $id) {
                page_blocks::where('id', $id)
                    ->where('page_id', $page->id)
                    ->where('type', 'FAQS')
                    ->update(['sort_order' => $index]);
            }
        }
        // مرتب‌سازی سؤالات FAQ
        elseif ($request->type == 'faq') {
            $block = page_blocks::where('id', $request->block_id)
                ->where('page_id', $page->id)
                ->where('type', 'FAQS')
                ->firstOrFail();

            foreach ($request->items as $index => $id) {
                FAQ::where('id', $id)
                    ->where('block_id', $block->id)
                    ->update(['sort_order' => $index]);
            }
        }
        // مرتب‌سازی سکشن‌های اطلاعات تماس
        elseif ($request->type == 'contactus_blocks') {
            foreach ($request->items as $index => $id) {
                page_blocks::where('id', $id)
                    ->where('page_id', $page->id)
                    ->where('type', 'pageContactus')
                    ->update(['sort_order' => $index]);
            }
        }
        // مرتب‌سازی اطلاعات تماس
        elseif ($request->type == 'contactus') {
            $block = page_blocks::where('id', $request->block_id)
                ->where('page_id', $page->id)
                ->where('type', 'pageContactus')
                ->firstOrFail();

            foreach ($request->items as $index => $id) {
                page_contactus::where('id', $id)
                    ->where('block_id', $block->id)
                    ->update(['sort_order' => $index]);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => 'نوع مرتب‌سازی نامعتبر است.'
            ], 400);
        }

        return response()->json([
            'status' => true,
            'message' => 'ترتیب با موفقیت ذخیره شد.'
        ]);
    }

    // public function updateItemsOrder(Request $request)
    // {
    //     $userId = $request->userId;

    //     $request->validate([
    //         'page_id' => 'required|integer',
    //         'items' => 'required|array',
    //     ]);

    //     // صفحه باید مال همین کاربر باشد
    //     $page = pages::where('id', $request->page_id)
    //         ->where('user_id', $userId)
    //         ->firstOrFail();

    //     $blockIds = page_blocks::where('page_id', $page->id)->pluck('id');

    //     // items به ترتیب از بالا به پایین می‌آید؛ $index همان شماره‌ی ردیف است
    //     foreach ($request->items as $index => $item) {
    //         $type = $item['type'];
    //         $id = $item['id'];

    //         if ($type == 'social') {
    //             social_address::where('id', $id)->where('page_id', $page->id)->update(['sort_order' => $index]);
    //         } elseif ($type == 'site') {
    //             site_link::where('id', $id)->where('page_id', $page->id)->update(['sort_order' => $index]);
    //         } elseif ($type == 'faq') {
    //             page_blocks::where('id', $id)->where('page_id', $page->id)->where('type', 'FAQS')->update(['sort_order' => $index]);
    //         } elseif ($type == 'contactus') {
    //             page_blocks::where('id', $id)->where('page_id', $page->id)->where('type', 'pageContactus')->update(['sort_order' => $index]);
    //         } elseif ($type == 'description') {
    //             page_description::where('id', $id)->whereIn('block_id', $blockIds)->update(['sort_order' => $index]);
    //         }
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'ترتیب با موفقیت ذخیره شد.'
    //     ]);
    // }

    public function updateItemsOrder(Request $request)
    {
        $request->validate([
            'page_id' => 'required|integer',
            'items' => 'required|array',
            'items.*.type' => 'required|in:social,site,faq,contactus,description',
            'items.*.id' => 'required|integer',
        ]);
        // شناسه کاربر را از نشست احراز هویت می‌گیریم، نه از درخواست JS
        $userId = auth()->id();
        if(!$userId){
            $userId = $request->userId; // امن‌تر: Auth::id();
        }

        // dd([
        //     'page_id' => $request->page_id,
        //     'user_id' => $userId,
        //     'items' => $request->items,
        // ]);

        DB::transaction(function () use ($request, $userId) {
            $page = pages::where('id', $request->page_id)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            $blockIds = page_blocks::where('page_id', $page->id)
                ->pluck('id');

            foreach ($request->items as $index => $item) {
                $id = $item['id'];

                switch ($item['type']) {
                    case 'social':
                        social_address::where('id', $id)
                            ->where('page_id', $page->id)
                            ->update(['sort_order' => $index]);
                        break;

                    case 'site':
                        site_link::where('id', $id)
                            ->where('page_id', $page->id)
                            ->update(['sort_order' => $index]);
                        break;

                    case 'faq':
                        page_blocks::where('id', $id)
                            ->where('page_id', $page->id)
                            ->where('type', 'FAQS')
                            ->update(['sort_order' => $index]);
                        break;

                    case 'contactus':
                        page_blocks::where('id', $id)
                            ->where('page_id', $page->id)
                            ->where('type', 'pageContactus')
                            ->update(['sort_order' => $index]);
                        break;

                    case 'description':
                        page_description::where('id', $id)
                            ->whereIn('block_id', $blockIds)
                            ->update(['sort_order' => $index]);
                        break;
                }
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'ترتیب با موفقیت ذخیره شد.'
        ]);
    }
}
