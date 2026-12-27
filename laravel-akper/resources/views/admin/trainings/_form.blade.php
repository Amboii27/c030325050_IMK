<div
    class="grid grid-cols-1 md:grid-cols-2 gap-4"
    x-data="{
        previewUrl: @js($training->image_url ?? ''),
        dataUrl: '',
        fileName: '',
        handleFile(event) {
            const file = event.target.files[0];
            if (!file) { this.fileName = ''; this.dataUrl = ''; return; }
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                event.target.value = '';
                this.fileName = '';
                this.dataUrl = '';
                return;
            }
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewUrl = e.target.result;
                this.dataUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }"
>
    <div class="md:col-span-2">
        <label for="title" class="block text-xs font-bold text-navy mb-1.5">Judul Pelatihan <span class="text-red-600">*</span></label>
        <input id="title" type="text" name="title" value="{{ old('title', $training->title) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
    </div>
    <div>
        <label for="category" class="block text-xs font-bold text-navy mb-1.5">Kategori <span class="text-red-600">*</span></label>
        <select id="category" name="category" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $training->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="status" class="block text-xs font-bold text-navy mb-1.5">Status <span class="text-red-600">*</span></label>
        <select id="status" name="status" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            @foreach ($statuses as $k => $lbl)
                <option value="{{ $k }}" @selected(old('status', $training->status ?? 'buka') === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="start_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Mulai <span class="text-red-600">*</span></label>
        <input id="start_date" type="date" name="start_date" value="{{ old('start_date', optional($training->start_date)->format('Y-m-d')) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="end_date" class="block text-xs font-bold text-navy mb-1.5">Tanggal Selesai</label>
        <input id="end_date" type="date" name="end_date" value="{{ old('end_date', optional($training->end_date)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="registration_deadline" class="block text-xs font-bold text-navy mb-1.5">Batas Pendaftaran</label>
        <input id="registration_deadline" type="date" name="registration_deadline" value="{{ old('registration_deadline', optional($training->registration_deadline)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="quota" class="block text-xs font-bold text-navy mb-1.5">Kuota Peserta</label>
        <input id="quota" type="number" min="1" name="quota" value="{{ old('quota', $training->quota) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="location" class="block text-xs font-bold text-navy mb-1.5">Lokasi <span class="text-red-600">*</span></label>
        <input id="location" type="text" name="location" value="{{ old('location', $training->location) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="instructor" class="block text-xs font-bold text-navy mb-1.5">Instruktur</label>
        <input id="instructor" type="text" name="instructor" value="{{ old('instructor', $training->instructor) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div>
        <label for="certification_name" class="block text-xs font-bold text-navy mb-1.5">Nama Sertifikasi</label>
        <input id="certification_name" type="text" name="certification_name" value="{{ old('certification_name', $training->certification_name) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block text-xs font-bold text-navy mb-1.5">Deskripsi <span class="text-red-600">*</span></label>
        <textarea id="description" name="description" rows="4" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">{{ old('description', $training->description) }}</textarea>
    </div>

    {{-- Upload & Live Preview Gambar (layout grid rapi, tidak keluar kotak) --}}
    <div class="md:col-span-2 p-4 rounded-xl border border-slate-200 bg-surface-low space-y-3 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="image" class="block text-xs font-bold text-navy">Gambar Poster Pelatihan (JPG, PNG, WEBP — maks. 2 MB)</label>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-navy-soft text-navy">
                Penyimpanan: {{ $storageMode ?? 'Lokal (storage/app/public)' }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[200px_1fr] gap-4 items-start">
            <div class="w-full h-[125px] rounded-lg border border-slate-300 bg-white overflow-hidden flex items-center justify-center">
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Preview poster pelatihan" class="w-full h-full object-cover">
                </template>
                <template x-if="!previewUrl">
                    <div class="flex flex-col items-center justify-center text-slate-400 p-3 text-center">
                        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">image</span>
                        <span class="text-[11px] mt-1">Belum ada gambar</span>
                    </div>
                </template>
            </div>

            <div class="space-y-2 min-w-0">
                <input
                    id="image"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    @change="handleFile($event)"
                    class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-navy file:text-white hover:file:bg-tertiary cursor-pointer"
                >
                {{-- Cadangan base64 jika runtime serverless Vercel tidak meneruskan multipart $_FILES --}}
                <input type="hidden" name="image_data_url" :value="dataUrl">

                <div>
                    <label for="image_url" class="block text-[11px] font-bold text-slate-600 mb-1">Atau tempel URL gambar langsung (opsional):</label>
                    <input
                        id="image_url"
                        type="url"
                        name="image_url"
                        value="{{ old('image_url') }}"
                        @input="if ($event.target.value) { previewUrl = $event.target.value; dataUrl = ''; fileName = ''; }"
                        placeholder="https://...supabase.co/storage/v1/object/public/..."
                        class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:border-teal-accent"
                    >
                </div>

                <p x-show="fileName" x-cloak class="text-xs font-semibold text-teal break-all">File dipilih: <span x-text="fileName"></span></p>
                <p class="text-xs text-slate-500">Pilih gambar baru untuk mengganti poster lama. Gambar lama akan dibersihkan otomatis saat data diperbarui.</p>

                @if ($training->exists)
                    <p class="text-[11px] font-mono text-slate-500 break-all">
                        Path tersimpan: <span class="text-navy font-semibold">{{ $training->image ?: '(kosong)' }}</span>
                    </p>
                @endif

                @if ($training->exists && $training->image)
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-700 cursor-pointer pt-1">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-rose-300">
                        Hapus gambar saat ini
                    </label>
                @endif
            </div>
        </div>
    </div>

    <div class="md:col-span-2 flex items-center pt-1">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-navy cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $training->is_featured)) class="rounded border-slate-300">
            Tampilkan sebagai pelatihan unggulan di Beranda
        </label>
    </div>
</div>
