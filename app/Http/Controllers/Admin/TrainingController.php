<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainingRequest;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $query = Training::query()->search($request->input('q'));

        if ($request->filled('status') && array_key_exists($request->input('status'), Training::STATUSES)) {
            $query->where('status', $request->input('status'));
        }

        $trainings = $query
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.trainings.index', [
            'trainings' => $trainings,
            'statuses' => Training::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.trainings.create', [
            'training' => new Training(),
            'categories' => Training::CATEGORIES,
            'statuses' => Training::STATUSES,
        ]);
    }

    public function store(TrainingRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('trainings', 'public');
            $data['image'] = 'storage/' . $path;
        }

        Training::create($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Data pelatihan berhasil ditambahkan.');
    }

    public function show(Training $training)
    {
        return view('admin.trainings.show', compact('training'));
    }

    public function edit(Training $training)
    {
        return view('admin.trainings.edit', [
            'training' => $training,
            'categories' => Training::CATEGORIES,
            'statuses' => Training::STATUSES,
        ]);
    }

    public function update(TrainingRequest $request, Training $training)
    {
        $data = $request->validated();
        if ($data['title'] !== $training->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $training->id);
        }
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($training->image && str_starts_with($training->image, 'storage/')) {
                Storage::disk('public')->delete(Str::after($training->image, 'storage/'));
            }
            $path = $request->file('image')->store('trainings', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $training->update($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function destroy(Training $training)
    {
        if ($training->image && str_starts_with($training->image, 'storage/')) {
            Storage::disk('public')->delete(Str::after($training->image, 'storage/'));
        }

        $training->delete();

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Data pelatihan berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            Training::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
