<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\News;
use App\Models\Training;

class HomeController extends Controller
{
    public function index()
    {
        $featuredTrainings = Training::published()
            ->where('is_featured', true)
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        if ($featuredTrainings->isEmpty()) {
            $featuredTrainings = Training::published()
                ->orderBy('start_date')
                ->limit(3)
                ->get();
        }

        $totalTrainings = Training::published()->count();
        $openTrainings = Training::where('status', 'buka')->count();

        $latestNews = News::published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $latestAnnouncements = Announcement::published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('pages.home', compact(
            'featuredTrainings',
            'totalTrainings',
            'openTrainings',
            'latestNews',
            'latestAnnouncements'
        ));
    }
}
