<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::published()
            ->search($request->input('q'));

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $newsList = $query
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.news', [
            'newsList' => $newsList,
            'categories' => News::CATEGORIES,
        ]);
    }
}
