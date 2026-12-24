<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Models\Training;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTrainings = Training::count();
        $activeTrainings = Training::whereIn('status', ['buka', 'segera'])->count();
        $completedTrainings = Training::where('status', 'selesai')->count();
        $totalNews = News::count();
        $totalAnnouncements = Announcement::count();

        $recentTrainings = Training::latest('start_date')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTrainings',
            'activeTrainings',
            'completedTrainings',
            'totalNews',
            'totalAnnouncements',
            'recentTrainings'
        ));
    }
}
