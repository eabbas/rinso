<?php

namespace App\Http\Controllers;

use App\classes\siteSetting;
use App\Models\page_category;
use App\Models\pages;
use App\Models\socialMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Log;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $keyword = $request->input('search', '');
        $count = siteSetting::paginationCount();
        $pages = pages::with('social_qr_codes')
            ->where(function ($query) use ($keyword) {
                if (!empty($keyword)) {
                    $query
                        ->where('title', 'like', '%' . $keyword . '%')
                        ->orWhere('subTitle', 'like', '%' . $keyword . '%')
                        ->orWhere('description', 'like', '%' . $keyword . '%');
                }
            })
            ->orderBy('date', 'desc')
            ->paginate($count)
            ->withQueryString();

        $datas = [
            'title' => $keyword,
            'pages' => $pages,
            'totalUserPages' => $pages->total(),
            'totalPages' => $pages->lastPage(),
        ];

        $categories = page_category::all();
        $socialMedias = socialMedia::all();

        return view('client.search.index', [
            'datas' => $datas,
            'searchTitle' => $keyword,
            'categories' => $categories,
            'socialMedias' => $socialMedias,
        ]);
    }

    public function getFilters(Request $request)
    {
        $filters = $request->input('filters', []);

        $keyword = $filters['keyword'] ?? '';
        $sortType = $filters['sortType'] ?? 'desc';
        $sortBy = $filters['sortBy'] ?? 'date';

        $fromDate = $filters['fromDate'] ?? null;
        $toDate = $filters['toDate'] ?? null;

        $categoryIds = $filters['category'] ?? [];
        $socialMediaIds = $filters['socialMedia'] ?? [];

        // جلوگیری از ورود نام ستون نامعتبر به orderBy
        $allowedSortColumns = ['id', 'date', 'created_at'];

        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'date';
        }

        $sortType = in_array($sortType, ['asc', 'desc'])
            ? $sortType
            : 'desc';

        $pages = pages::with('social_qr_codes');

        // فیلتر تاریخ
        if (!empty($fromDate) && !empty($toDate)) {
            $pages->where(function ($query) use ($fromDate, $toDate) {
                $query
                    ->whereBetween('date', [$fromDate, $toDate])
                    ->orWhereNull('date');
            });
        }

        // جستجو
        if (!empty($keyword)) {
            $pages->where(function ($query) use ($keyword) {
                $query
                    ->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('subTitle', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        // فیلتر دسته‌بندی
        if (!empty($categoryIds) && !in_array('all', $categoryIds)) {
            $pages->whereIn('category_id', $categoryIds);
        }

        // فیلتر شبکه اجتماعی
        if (!empty($socialMediaIds) && !in_array('all', $socialMediaIds)) {
            $pages->whereIn('id', function ($query) use ($socialMediaIds) {
                $query
                    ->select('page_id')
                    ->from('social_addresses')
                    ->whereIn('socialMedia_id', $socialMediaIds);
            });
        }

        $pageNumber = max(1, (int) ($filters['page'] ?? 1));
        $count = siteSetting::paginationCount();
        $pages = $pages
            ->orderBy($sortBy, $sortType)
            ->paginate($count, ['*'], 'page', $pageNumber);

        return response()->json($pages);
    }
}
