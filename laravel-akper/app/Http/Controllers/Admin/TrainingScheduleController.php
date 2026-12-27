<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Training;
use App\Models\TrainingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class TrainingScheduleController extends Controller
{
    public function index()
    {
        $schedules = TrainingSchedule::with(['training', 'instructor'])
            ->withCount('registrations')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'hasWaveColumns' => Schema::hasColumn('training_schedules', 'wave_number'),
        ]);
    }

    public function create()
    {
        return view('admin.schedules.create', [
            'schedule' => new TrainingSchedule(),
            'trainings' => Training::orderBy('title')->get(),
            'instructors' => Instructor::orderBy('name')->get(),
            'statuses' => TrainingSchedule::STATUSES,
            'hasWaveColumns' => Schema::hasColumn('training_schedules', 'wave_number'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateSchedule($request);
        $data = $this->filterAvailableColumns($data);
        TrainingSchedule::create($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal / gelombang pelatihan berhasil ditambahkan.');
    }

    public function edit(TrainingSchedule $schedule)
    {
        return view('admin.schedules.edit', [
            'schedule' => $schedule,
            'trainings' => Training::orderBy('title')->get(),
            'instructors' => Instructor::orderBy('name')->get(),
            'statuses' => TrainingSchedule::STATUSES,
            'hasWaveColumns' => Schema::hasColumn('training_schedules', 'wave_number'),
        ]);
    }

    public function update(Request $request, TrainingSchedule $schedule)
    {
        $data = $this->validateSchedule($request);
        $data = $this->filterAvailableColumns($data);
        $schedule->update($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal / gelombang pelatihan berhasil diperbarui.');
    }

    public function destroy(TrainingSchedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal / gelombang pelatihan berhasil dihapus.');
    }

    private function filterAvailableColumns(array $data): array
    {
        foreach (['wave_number', 'registration_open_date', 'registration_close_date'] as $col) {
            if (! Schema::hasColumn('training_schedules', $col)) {
                unset($data[$col]);
            }
        }

        return $data;
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate(
            [
                'training_id'             => ['required', 'exists:trainings,id'],
                'instructor_id'           => ['nullable', 'exists:instructors,id'],
                'wave_number'             => ['nullable', 'integer', 'min:1', 'max:99'],
                'batch_name'              => ['required', 'string', 'max:100'],
                'registration_open_date'  => ['nullable', 'date'],
                'registration_close_date' => ['nullable', 'date', 'after_or_equal:registration_open_date'],
                'start_date'              => ['required', 'date'],
                'end_date'                => ['nullable', 'date', 'after_or_equal:start_date'],
                'schedule_time'           => ['nullable', 'string', 'max:80'],
                'location'                => ['required', 'string', 'max:200'],
                'quota'                   => ['required', 'integer', 'min:1', 'max:10000'],
                'status'                  => ['required', 'string', Rule::in(array_keys(TrainingSchedule::STATUSES))],
            ],
            [
                'training_id.required'                   => 'Program pelatihan wajib dipilih.',
                'wave_number.integer'                    => 'Nomor gelombang harus berupa angka bulat.',
                'batch_name.required'                    => 'Nama gelombang/batch wajib diisi.',
                'registration_close_date.after_or_equal' => 'Tanggal penutupan pendaftaran tidak boleh sebelum tanggal pembukaan.',
                'start_date.required'                    => 'Tanggal mulai wajib diisi.',
                'end_date.after_or_equal'                => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
                'location.required'                      => 'Lokasi pelaksanaan wajib diisi.',
                'quota.required'                         => 'Kuota wajib diisi.',
                'status.required'                        => 'Status jadwal wajib dipilih.',
            ]
        );
    }
}
