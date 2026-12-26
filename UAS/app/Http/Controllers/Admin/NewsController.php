<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $newsList = News::query()
            ->search($request->input('q'))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('newsList'));
    }

    public function create()
    {
        return view('admin.news.create', [
            'news' => new News(),
            'categories' => News::CATEGORIES,
        ]);
    }

    public function store(NewsRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['published_at'] = $data['published_at'] ?? now()->toDateString();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = 'storage/' . $path;
        }

        News::create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', [
            'news' => $news,
            'categories' => News::CATEGORIES,
        ]);
    }

    public function update(NewsRequest $request, News $news)
    {
        $data = $request->validated();
        if ($data['title'] !== $news->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $news->id);
        }

        if ($request->hasFile('image')) {
            if ($news->image && str_starts_with($news->image, 'storage/')) {
                Storage::disk('public')->delete(Str::after($news->image, 'storage/'));
            }
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        if ($news->image && str_starts_with($news->image, 'storage/')) {
            Storage::disk('public')->delete(Str::after($news->image, 'storage/'));
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            News::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
