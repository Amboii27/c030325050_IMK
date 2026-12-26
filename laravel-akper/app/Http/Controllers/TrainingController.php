<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $query = Training::published()
            ->with(['schedules.instructor'])
            ->withCount('schedules')
            ->search($request->input('q'));

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status') && array_key_exists($request->input('status'), Training::STATUSES) && $request->input('status') !== 'draft') {
            $query->where('status', $request->input('status'));
        }

        $trainings = $query
            ->orderBy('start_date')
            ->paginate(9)
            ->withQueryString();

        return view('pages.trainings.index', [
            'trainings' => $trainings,
            'categories' => Training::CATEGORIES,
            'statuses' => collect(Training::STATUSES)->except('draft')->all(),
        ]);
    }

    public function show(string $slug)
    {
        $training = Training::published()
            ->with(['schedules.instructor', 'schedules.registrations.participant'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedTrainings = Training::published()
            ->where('id', '!=', $training->id)
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        return view('pages.trainings.show', compact('training', 'relatedTrainings'));
    }
}
