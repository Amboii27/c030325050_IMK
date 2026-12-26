<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Instructor;
use App\Models\News;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Training;
use App\Models\TrainingSchedule;

class DashboardController extends Controller
{
    public function index()
    {
        $metrics = [
            'total_trainings' => Training::count(),
            'active_trainings' => Training::whereIn('status', ['buka', 'segera'])->count(),
            'completed_trainings' => Training::where('status', 'selesai')->count(),
            'total_schedules' => TrainingSchedule::count(),
            'total_instructors' => Instructor::count(),
            'total_participants' => Participant::count(),
            'total_registrations' => Registration::count(),
            'total_news' => News::count(),
            'total_announcements' => Announcement::count(),
        ];

        $recentTrainings = Training::withCount('schedules')
            ->latest('start_date')
            ->limit(5)
            ->get();

        $recentRegistrations = Registration::with(['participant', 'schedule.training'])
            ->latest('registered_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'metrics',
            'recentTrainings',
            'recentRegistrations'
        ));
    }
}
