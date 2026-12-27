<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Services\TrainingImageStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $query = Training::query()
            ->withCount('schedules')
            ->search($request->input('q'));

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
            'storageMode' => TrainingImageStorage::usesSupabase() ? 'Supabase Storage' : 'Lokal (storage/app/public)',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateTraining($request);
        unset($data['image_url']);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');

        try {
            if ($request->hasFile('image')) {
                $data['image'] = TrainingImageStorage::upload($request->file('image'));
            } elseif ($request->filled('image_data_url')) {
                $data['image'] = TrainingImageStorage::uploadDataUrl($request->input('image_data_url'));
            } elseif ($request->filled('image_url')) {
                $data['image'] = $request->input('image_url');
            }
        } catch (\Throwable $e) {
            return back()->withInput($request->except(['image', 'image_data_url']))->with('error', 'Upload gambar gagal: ' . $e->getMessage());
        }

        Training::create($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Data pelatihan berhasil ditambahkan.');
    }

    public function show(Training $training)
    {
        $training->load(['schedules.instructor', 'schedules.registrations.participant']);

        return view('admin.trainings.show', compact('training'));
    }

    public function edit(Training $training)
    {
        return view('admin.trainings.edit', [
            'training' => $training,
            'categories' => Training::CATEGORIES,
            'statuses' => Training::STATUSES,
            'storageMode' => TrainingImageStorage::usesSupabase() ? 'Supabase Storage' : 'Lokal (storage/app/public)',
        ]);
    }

    public function update(Request $request, Training $training)
    {
        $data = $this->validateTraining($request);
        unset($data['image'], $data['image_url']); // Jangan pernah menimpa gambar lama dengan null tanpa file baru / URL / checkbox hapus
        if ($data['title'] !== $training->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $training->id);
        }
        $data['is_featured'] = $request->boolean('is_featured');

        $oldImage = $training->image;
        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                if (! $file->isValid()) {
                    return back()->withInput($request->except(['image', 'image_data_url']))->with('error', 'File gambar tidak valid: ' . $file->getErrorMessage());
                }
                $data['image'] = TrainingImageStorage::upload($file);
                TrainingImageStorage::delete($oldImage);
            } elseif ($request->filled('image_data_url')) {
                $data['image'] = TrainingImageStorage::uploadDataUrl($request->input('image_data_url'));
                TrainingImageStorage::delete($oldImage);
            } elseif ($request->filled('image_url')) {
                $data['image'] = $request->input('image_url');
            } elseif ($request->boolean('remove_image')) {
                TrainingImageStorage::delete($oldImage);
                $data['image'] = null;
            }
        } catch (\Throwable $e) {
            return back()->withInput($request->except(['image', 'image_data_url']))->with('error', 'Upload gambar gagal: ' . $e->getMessage());
        }

        $training->update($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function destroy(Training $training)
    {
        TrainingImageStorage::delete($training->image);
        $training->delete();

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Data pelatihan berhasil dihapus.');
    }

    private function validateTraining(Request $request): array
    {
        return $request->validate(
            [
                'title'                 => ['required', 'string', 'max:200'],
                'category'              => ['required', 'string', Rule::in(Training::CATEGORIES)],
                'description'           => ['required', 'string'],
                'instructor'            => ['nullable', 'string', 'max:150'],
                'start_date'            => ['required', 'date'],
                'end_date'              => ['nullable', 'date', 'after_or_equal:start_date'],
                'location'              => ['required', 'string', 'max:200'],
                'quota'                 => ['nullable', 'integer', 'min:1', 'max:10000'],
                'certification_name'    => ['nullable', 'string', 'max:150'],
                'registration_deadline' => ['nullable', 'date', 'before_or_equal:start_date'],
                'status'                => ['required', 'string', Rule::in(array_keys(Training::STATUSES))],
                'is_featured'           => ['nullable', 'boolean'],
                'image'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'image_url'             => ['nullable', 'url', 'max:500'],
            ],
            [
                'title.required'                        => 'Judul pelatihan wajib diisi.',
                'category.required'                     => 'Kategori wajib dipilih.',
                'description.required'                  => 'Deskripsi pelatihan wajib diisi.',
                'start_date.required'                   => 'Tanggal mulai wajib diisi.',
                'end_date.after_or_equal'               => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
                'location.required'                     => 'Lokasi pelatihan wajib diisi.',
                'quota.integer'                         => 'Kuota harus berupa angka bulat.',
                'quota.min'                             => 'Kuota minimal 1 peserta.',
                'registration_deadline.before_or_equal' => 'Batas pendaftaran tidak boleh melewati tanggal mulai.',
                'status.required'                       => 'Status pelatihan wajib dipilih.',
                'image.image'                           => 'File harus berupa gambar.',
                'image.mimes'                           => 'Format gambar yang didukung: jpg, jpeg, png, webp.',
                'image.max'                             => 'Ukuran gambar maksimal 2 MB.',
            ]
        );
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
