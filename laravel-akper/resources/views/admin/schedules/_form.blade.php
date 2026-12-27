@if (! ($hasWaveColumns ?? true))
    <div class="mb-4 p-3.5 rounded-lg border border-amber-200 bg-amber-50 text-amber-900 text-xs">
        <strong>Catatan Migrasi:</strong> Kolom <code>wave_number</code>, <code>registration_open_date</code>, dan <code>registration_close_date</code> belum diterapkan pada tabel <code>training_schedules</code>. Jalankan migrasi setelah meninjau perubahan database agar periode pendaftaran gelombang tersimpan.
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="training_id" class="block text-xs font-bold text-navy mb-1.5">Program Pelatihan <span class="text-red-600">*</span></label>
        <select id="training_id" name="training_id" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            @foreach ($trainings as $t)
                <option value="{{ $t->id }}" @selected(old('training_id', $schedule->training_id) == $t->id)>{{ $t->title }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="wave_number" class="block text-xs font-bold text-navy mb-1.5">Nomor Gelombang</label>
        <input id="wave_number" type="number" min="1" max="99" name="wave_number" value="{{ old('wave_number', $schedule->wave_number) }}" placeholder="Contoh: 1" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="batch_name" class="block text-xs font-bold text-navy mb-1.5">Label Gelombang / Batch <span class="text-red-600">*</span></label>
        <input id="batch_name" type="text" name="batch_name" value="{{ old('batch_name', $schedule->batch_name) }}" required placeholder="Gelombang 1 - 2026" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="registration_open_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Pembukaan Pendaftaran</label>
        <input id="registration_open_date" type="date" name="registration_open_date" value="{{ old('registration_open_date', optional($schedule->registration_open_date)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="registration_close_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Penutupan Pendaftaran</label>
        <input id="registration_close_date" type="date" name="registration_close_date" value="{{ old('registration_close_date', optional($schedule->registration_close_date)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="instructor_id" class="block text-xs font-bold text-navy mb-1.5">Instruktur</label>
        <select id="instructor_id" name="instructor_id" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            <option value="">-- Pilih Instruktur --</option>
            @foreach ($instructors as $inst)
                <option value="{{ $inst->id }}" @selected(old('instructor_id', $schedule->instructor_id) == $inst->id)>{{ $inst->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="quota" class="block text-xs font-bold text-navy mb-1.5">Kuota Peserta <span class="text-red-600">*</span></label>
        <input id="quota" type="number" min="1" name="quota" value="{{ old('quota', $schedule->quota ?? 30) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="start_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Mulai Pelatihan <span class="text-red-600">*</span></label>
        <input id="start_date" type="date" name="start_date" value="{{ old('start_date', optional($schedule->start_date)->format('Y-m-d')) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="end_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Selesai Pelatihan</label>
        <input id="end_date" type="date" name="end_date" value="{{ old('end_date', optional($schedule->end_date)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="schedule_time" class="block text-xs font-bold text-navy mb-1.5">Jam Pelaksanaan</label>
        <input id="schedule_time" type="text" name="schedule_time" value="{{ old('schedule_time', $schedule->schedule_time) }}" placeholder="08.00 - 16.00 WITA" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="status" class="block text-xs font-bold text-navy mb-1.5">Status Cadangan <span class="text-red-600">*</span></label>
        <select id="status" name="status" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            @foreach ($statuses as $k => $lbl)
                <option value="{{ $k }}" @selected(old('status', $schedule->status ?? 'buka') === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <p class="text-[11px] text-slate-500 mt-1">Jika tanggal buka &amp; tutup pendaftaran diisi, status tampil otomatis menyesuaikan tanggal hari ini.</p>
    </div>
    <div class="md:col-span-2">
        <label for="location" class="block text-xs font-bold text-navy mb-1.5">Lokasi <span class="text-red-600">*</span></label>
        <input id="location" type="text" name="location" value="{{ old('location', $schedule->location) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
</div>
