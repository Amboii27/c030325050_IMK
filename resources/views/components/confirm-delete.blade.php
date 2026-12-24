@props(['id' => 'delete-modal'])

<div
    x-show="deleteModalOpen"
    x-cloak
    @click.self="deleteModalOpen = false"
    class="fixed inset-0 z-50 bg-slate-900/55 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
            <h2 id="{{ $id }}-title" class="font-heading text-lg font-bold text-navy">Konfirmasi Hapus Data</h2>
            <button
                type="button"
                @click="deleteModalOpen = false"
                class="w-9 h-9 rounded-lg border border-slate-300 inline-flex items-center justify-center text-slate-600 hover:bg-slate-50"
                aria-label="Tutup dialog"
            >
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>

        <div class="p-6 text-sm text-slate-600 leading-relaxed">
            Apakah Anda yakin ingin menghapus jadwal pelatihan
            <strong class="text-navy" x-text="deleteTarget ? deleteTarget.title : 'ini'"></strong>?
            Tindakan ini hanya berlaku pada data preview lokal di browser.
        </div>

        <div class="px-6 py-4 bg-surface-low border-t border-slate-200 flex justify-end gap-3">
            <button type="button" @click="deleteModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition">
                Batal
            </button>
            <button type="button" @click="confirmDelete()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-red-700 text-white text-sm font-bold hover:bg-red-800 transition">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                Ya, Hapus
            </button>
        </div>
    </div>
</div>
