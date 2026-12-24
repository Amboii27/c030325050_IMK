<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::published()
            ->search($request->input('q'));

        if ($request->filled('priority') && in_array($request->input('priority'), ['normal', 'penting'], true)) {
            $query->where('priority', $request->input('priority'));
        }

        $announcements = $query
            ->orderByDesc('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('pages.announcements', compact('announcements'));
    }
}
