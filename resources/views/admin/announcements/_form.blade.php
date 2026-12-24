<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="title" class="block text-xs font-bold text-navy mb-1.5">Judul Pengumuman <span class="text-red-600">*</span></label>
        <input id="title" type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('title') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="priority" class="block text-xs font-bold text-navy mb-1.5">Prioritas</label>
        <select id="priority" name="priority" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            @foreach ($priorities as $key => $label)
                <option value="{{ $key }}" @selected(old('priority', $announcement->priority ?? 'normal') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status" class="block text-xs font-bold text-navy mb-1.5">Status Publikasi</label>
        <select id="status" name="status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            <option value="draft" @selected(old('status', $announcement->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $announcement->status) === 'published')>Terpublikasi</option>
        </select>
    </div>

    <div>
        <label for="published_at" class="block text-xs font-bold text-navy mb-1.5">Tanggal Tayang</label>
        <input id="published_at" type="date" name="published_at" value="{{ old('published_at', optional($announcement->published_at)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>

    <div class="md:col-span-2">
        <label for="summary" class="block text-xs font-bold text-navy mb-1.5">Ringkasan (Opsional)</label>
        <input id="summary" type="text" name="summary" value="{{ old('summary', $announcement->summary) }}" maxlength="300" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>

    <div class="md:col-span-2">
        <label for="content" class="block text-xs font-bold text-navy mb-1.5">Isi Pengumuman <span class="text-red-600">*</span></label>
        <textarea id="content" name="content" rows="5" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">{{ old('content', $announcement->content) }}</textarea>
        @error('content') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>
</div>
