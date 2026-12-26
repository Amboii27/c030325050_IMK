<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Training;
use App\Models\TrainingSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingScheduleController extends Controller
{
    public function index()
    {
        $schedules = TrainingSchedule::with(['training', 'instructor'])
            ->withCount('registrations')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('admin.schedules.create', [
            'schedule' => new TrainingSchedule(),
            'trainings' => Training::orderBy('title')->get(),
            'instructors' => Instructor::orderBy('name')->get(),
            'statuses' => TrainingSchedule::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateSchedule($request);
        TrainingSchedule::create($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal pelatihan berhasil ditambahkan.');
    }

    public function edit(TrainingSchedule $schedule)
    {
        return view('admin.schedules.edit', [
            'schedule' => $schedule,
            'trainings' => Training::orderBy('title')->get(),
            'instructors' => Instructor::orderBy('name')->get(),
            'statuses' => TrainingSchedule::STATUSES,
        ]);
    }

    public function update(Request $request, TrainingSchedule $schedule)
    {
        $data = $this->validateSchedule($request);
        $schedule->update($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal pelatihan berhasil diperbarui.');
    }

    public function destroy(TrainingSchedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal pelatihan berhasil dihapus.');
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate(
            [
                'training_id'   => ['required', 'exists:trainings,id'],
                'instructor_id' => ['nullable', 'exists:instructors,id'],
                'batch_name'    => ['required', 'string', 'max:100'],
                'start_date'    => ['required', 'date'],
                'end_date'      => ['nullable', 'date', 'after_or_equal:start_date'],
                'schedule_time' => ['nullable', 'string', 'max:80'],
                'location'      => ['required', 'string', 'max:200'],
                'quota'         => ['required', 'integer', 'min:1', 'max:10000'],
                'status'        => ['required', 'string', Rule::in(array_keys(TrainingSchedule::STATUSES))],
            ],
            [
                'training_id.required'    => 'Program pelatihan wajib dipilih.',
                'batch_name.required'     => 'Nama gelombang/batch wajib diisi.',
                'start_date.required'     => 'Tanggal mulai wajib diisi.',
                'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
                'location.required'       => 'Lokasi pelaksanaan wajib diisi.',
                'quota.required'          => 'Kuota wajib diisi.',
                'status.required'         => 'Status jadwal wajib dipilih.',
            ]
        );
    }
}
