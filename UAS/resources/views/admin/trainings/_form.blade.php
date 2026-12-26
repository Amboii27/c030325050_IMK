<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="title" class="block text-xs font-bold text-navy mb-1.5">Judul Pelatihan / Sertifikasi <span class="text-red-600">*</span></label>
        <input id="title" type="text" name="title" value="{{ old('title', $training->title) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
        @error('title') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="block text-xs font-bold text-navy mb-1.5">Kategori <span class="text-red-600">*</span></label>
        <select id="category" name="category" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent">
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $training->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="block text-xs font-bold text-navy mb-1.5">Status <span class="text-red-600">*</span></label>
        <select id="status" name="status" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent">
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $training->status ?? 'draft') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="start_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Mulai <span class="text-red-600">*</span></label>
        <input id="start_date" type="date" name="start_date" value="{{ old('start_date', optional($training->start_date)->format('Y-m-d')) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('start_date') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="end_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Selesai</label>
        <input id="end_date" type="date" name="end_date" value="{{ old('end_date', optional($training->end_date)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('end_date') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="registration_deadline" class="block text-xs font-bold text-navy mb-1.5">Batas Pendaftaran</label>
        <input id="registration_deadline" type="date" name="registration_deadline" value="{{ old('registration_deadline', optional($training->registration_deadline)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('registration_deadline') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="quota" class="block text-xs font-bold text-navy mb-1.5">Kuota Peserta</label>
        <input id="quota" type="number" min="1" name="quota" value="{{ old('quota', $training->quota) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('quota') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="location" class="block text-xs font-bold text-navy mb-1.5">Lokasi / Media <span class="text-red-600">*</span></label>
        <input id="location" type="text" name="location" value="{{ old('location', $training->location) }}" required placeholder="[Gedung Laboratorium / Tautan Daring Placeholder]" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('location') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="instructor" class="block text-xs font-bold text-navy mb-1.5">Instruktur / Narasumber</label>
        <input id="instructor" type="text" name="instructor" value="{{ old('instructor', $training->instructor) }}" placeholder="[Nama Instruktur Placeholder]" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('instructor') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="certification_name" class="block text-xs font-bold text-navy mb-1.5">Nama Sertifikasi</label>
        <input id="certification_name" type="text" name="certification_name" value="{{ old('certification_name', $training->certification_name) }}" placeholder="[Nama Sertifikat Placeholder]" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('certification_name') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-xs font-bold text-navy mb-1.5">Deskripsi Lengkap <span class="text-red-600">*</span></label>
        <textarea id="description" name="description" rows="4" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">{{ old('description', $training->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="block text-xs font-bold text-navy mb-1.5">Gambar Poster (Opsional, maks. 2 MB)</label>
        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-slate-600">
        @error('image') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center pt-5">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-navy cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $training->is_featured)) class="rounded border-slate-300 text-teal focus:ring-teal-accent">
            Tampilkan sebagai unggulan di Beranda
        </label>
    </div>
</div>
