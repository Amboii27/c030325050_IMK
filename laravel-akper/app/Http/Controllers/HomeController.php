<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Instructor;
use App\Models\News;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Training;
use App\Models\TrainingSchedule;

class HomeController extends Controller
{
    public function index()
    {
        $featuredTrainings = Training::published()
            ->with(['schedules.instructor'])
            ->where('is_featured', true)
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        if ($featuredTrainings->isEmpty()) {
            $featuredTrainings = Training::published()
                ->with(['schedules.instructor'])
                ->orderBy('start_date')
                ->limit(3)
                ->get();
        }

        $stats = [
            'trainings' => Training::published()->count(),
            'open_trainings' => Training::where('status', 'buka')->count(),
            'schedules' => TrainingSchedule::count(),
            'instructors' => Instructor::count(),
            'participants' => Participant::count(),
            'registrations' => Registration::count(),
        ];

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
            'stats',
            'latestNews',
            'latestAnnouncements'
        ));
    }
}
