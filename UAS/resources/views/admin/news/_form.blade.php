<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="title" class="block text-xs font-bold text-navy mb-1.5">Judul Berita <span class="text-red-600">*</span></label>
        <input id="title" type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
        @error('title') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="block text-xs font-bold text-navy mb-1.5">Kategori</label>
        <select id="category" name="category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $news->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status" class="block text-xs font-bold text-navy mb-1.5">Status Publikasi</label>
        <select id="status" name="status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
            <option value="draft" @selected(old('status', $news->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $news->status) === 'published')>Terpublikasi</option>
        </select>
    </div>

    <div>
        <label for="published_at" class="block text-xs font-bold text-navy mb-1.5">Tanggal Terbit</label>
        <input id="published_at" type="date" name="published_at" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
    </div>

    <div>
        <label for="image" class="block text-xs font-bold text-navy mb-1.5">Gambar Sampul (Opsional)</label>
        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-slate-600">
    </div>

    <div class="md:col-span-2">
        <label for="summary" class="block text-xs font-bold text-navy mb-1.5">Ringkasan <span class="text-red-600">*</span></label>
        <input id="summary" type="text" name="summary" value="{{ old('summary', $news->summary) }}" maxlength="300" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">
        @error('summary') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="content" class="block text-xs font-bold text-navy mb-1.5">Isi Berita <span class="text-red-600">*</span></label>
        <textarea id="content" name="content" rows="6" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm">{{ old('content', $news->content) }}</textarea>
        @error('content') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
    </div>
</div>
