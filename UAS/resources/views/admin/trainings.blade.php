@extends('layouts.admin')

@section('title', 'Manajemen Pelatihan — Panel Admin Akademi Keperawatan')
@section('page_title', 'Manajemen Pelatihan & Sertifikasi')

@php $trainingCount = count($trainings); @endphp

@section('content')
    <div
        x-data="{
            items: @js($trainings),
            search: '',
            filterStatus: '',
            editingId: null,
            deleteModalOpen: false,
            deleteTarget: null,
            form: {
                title: '',
                category: 'Sertifikasi',
                status: 'buka',
                start_date: '',
                end_date: '',
                delivery_mode: 'Offline (Luring)',
                schedule_time: '08.00 - 16.00 WITA',
                location: '',
                quota: 30,
                fee: 0,
                instructor: '',
                certificate_name: '',
                contact_info: '',
                summary: ''
            },
            get filtered() {
                const kw = this.search.trim().toLowerCase();
                return this.items.filter(t => {
                    const mQ = !kw || t.title.toLowerCase().includes(kw) || t.id.toLowerCase().includes(kw) || t.category.toLowerCase().includes(kw);
                    const mS = !this.filterStatus || t.status === this.filterStatus;
                    return mQ && mS;
                });
            },
            badgeMeta(st) {
                const map = {
                    buka: { label: 'Pendaftaran Dibuka', cls: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
                    segera: { label: 'Segera Dibuka', cls: 'bg-navy-soft text-navy border-blue-200' },
                    tutup: { label: 'Pendaftaran Ditutup', cls: 'bg-amber-100 text-amber-800 border-amber-200' },
                    selesai: { label: 'Selesai', cls: 'bg-slate-100 text-slate-600 border-slate-300' },
                    draft: { label: 'Draft (Admin)', cls: 'bg-rose-100 text-rose-800 border-rose-200' },
                };
                return map[st] || map.draft;
            },
            formatRp(val) {
                const num = Number(val) || 0;
                return num === 0 ? 'Gratis' : 'Rp ' + num.toLocaleString('id-ID');
            },
            resetForm() {
                this.editingId = null;
                this.form = {
                    title: '',
                    category: 'Sertifikasi',
                    status: 'buka',
                    start_date: '',
                    end_date: '',
                    delivery_mode: 'Offline (Luring)',
                    schedule_time: '08.00 - 16.00 WITA',
                    location: '',
                    quota: 30,
                    fee: 0,
                    instructor: '',
                    certificate_name: '',
                    contact_info: '',
                    summary: ''
                };
            },
            editItem(t) {
                this.editingId = t.id;
                this.form = {
                    title: t.title || '',
                    category: t.category || 'Sertifikasi',
                    status: t.status || 'buka',
                    start_date: t.start_date || '',
                    end_date: t.end_date || '',
                    delivery_mode: t.delivery_mode || 'Offline (Luring)',
                    schedule_time: t.schedule_time || '',
                    location: t.location || '',
                    quota: t.quota || 30,
                    fee: t.fee || 0,
                    instructor: t.instructor || '',
                    certificate_name: t.certificate_name || '',
                    contact_info: t.contact_info || '',
                    summary: t.summary || ''
                };
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            submitForm() {
                if (!this.form.title.trim() || !this.form.start_date || !this.form.location.trim()) {
                    window.showPortalToast('Mohon lengkapi judul, tanggal mulai, dan lokasi.', 'error');
                    return;
                }
                const payload = {
                    ...this.form,
                    fee_label: this.formatRp(this.form.fee),
                    date_label: this.form.start_date,
                };
                if (this.editingId) {
                    const idx = this.items.findIndex(x => x.id === this.editingId);
                    if (idx !== -1) this.items[idx] = { ...this.items[idx], ...payload };
                    window.showPortalToast('Perubahan pelatihan diperbarui (preview lokal).', 'success');
                } else {
                    this.items.unshift({
                        id: 'TRN-' + String(this.items.length + 1).padStart(3, '0'),
                        slug: this.form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
                        registered: 0,
                        image: 'images/training-btcls.jpg',
                        ...payload
                    });
                    window.showPortalToast('Data pelatihan ditambahkan (preview lokal).', 'success');
                }
                this.resetForm();
            },
            askDelete(t) {
                this.deleteTarget = t;
                this.deleteModalOpen = true;
            },
            confirmDelete() {
                if (!this.deleteTarget) return;
                this.items = this.items.filter(x => x.id !== this.deleteTarget.id);
                if (this.editingId === this.deleteTarget.id) this.resetForm();
                this.deleteTarget = null;
                this.deleteModalOpen = false;
                window.showPortalToast('Data pelatihan dihapus (preview lokal).', 'success');
            }
        }"
        @keydown.escape.window="deleteModalOpen = false"
    >
        {{-- Form Tambah / Edit --}}
        <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-lg font-bold text-navy" x-text="editingId ? 'Edit Data Pelatihan (' + editingId + ')' : 'Tambah Data Pelatihan & Sertifikasi'"></h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Mode frontend preview — interaksi dikelola Alpine.js (belum terhubung ke database).</p>
                </div>
                <button x-show="editingId" x-cloak type="button" @click="resetForm()" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-navy text-xs font-bold hover:bg-slate-50">
                    Batal Edit
                </button>
            </div>

            <form @submit.prevent="submitForm()" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="f-title" class="block text-xs font-bold text-navy mb-1.5">Judul Pelatihan / Sertifikasi <span class="text-red-600">*</span></label>
                    <input id="f-title" type="text" x-model="form.title" required placeholder="Contoh: Basic Trauma Cardiac Life Support (BTCLS)" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>

                <div>
                    <label for="f-category" class="block text-xs font-bold text-navy mb-1.5">Kategori</label>
                    <select id="f-category" x-model="form.category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option>Sertifikasi</option>
                        <option>Pelatihan Klinis</option>
                        <option>Workshop</option>
                        <option>Seminar</option>
                    </select>
                </div>

                <div>
                    <label for="f-status" class="block text-xs font-bold text-navy mb-1.5">Status Pendaftaran</label>
                    <select id="f-status" x-model="form.status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option value="buka">Pendaftaran Dibuka</option>
                        <option value="segera">Segera Dibuka</option>
                        <option value="tutup">Pendaftaran Ditutup</option>
                        <option value="selesai">Selesai</option>
                        <option value="draft">Draft (Admin)</option>
                    </select>
                </div>

                <div>
                    <label for="f-start" class="block text-xs font-bold text-navy mb-1.5">Tanggal Mulai <span class="text-red-600">*</span></label>
                    <input id="f-start" type="date" x-model="form.start_date" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>

                <div>
                    <label for="f-end" class="block text-xs font-bold text-navy mb-1.5">Tanggal Selesai</label>
                    <input id="f-end" type="date" x-model="form.end_date" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>

                <div>
                    <label for="f-mode" class="block text-xs font-bold text-navy mb-1.5">Metode Pelaksanaan</label>
                    <select id="f-mode" x-model="form.delivery_mode" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option>Offline (Luring)</option>
                        <option>Online (Daring)</option>
                        <option>Hybrid</option>
                    </select>
                </div>

                <div>
                    <label for="f-time" class="block text-xs font-bold text-navy mb-1.5">Waktu Pelaksanaan</label>
                    <input id="f-time" type="text" x-model="form.schedule_time" placeholder="08.00 - 16.00 WITA" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>

                <div class="md:col-span-2">
                    <label for="f-loc" class="block text-xs font-bold text-navy mb-1.5">Lokasi / Media Daring <span class="text-red-600">*</span></label>
                    <input id="f-loc" type="text" x-model="form.location" required placeholder="[Gedung Laboratorium / Tautan Daring Placeholder]" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>

                <div>
                    <label for="f-quota" class="block text-xs font-bold text-navy mb-1.5">Kuota Peserta</label>
                    <input id="f-quota" type="number" min="1" x-model="form.quota" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>

                <div>
                    <label for="f-fee" class="block text-xs font-bold text-navy mb-1.5">Biaya (Rupiah, 0 = Gratis)</label>
                    <input id="f-fee" type="number" min="0" step="50000" x-model="form.fee" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>

                <div class="md:col-span-2">
                    <label for="f-summary" class="block text-xs font-bold text-navy mb-1.5">Ringkasan Pelatihan</label>
                    <textarea id="f-summary" rows="3" x-model="form.summary" placeholder="Ringkasan singkat materi dan sasaran peserta..." class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20"></textarea>
                </div>

                <div class="md:col-span-2 flex flex-wrap gap-3 pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-text="editingId ? 'save' : 'add_circle'"></span>
                        <span x-text="editingId ? 'Perbarui Pelatihan' : 'Simpan Pelatihan'"></span>
                    </button>
                    <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                        Lihat Katalog Publik
                    </a>
                </div>
            </form>
        </section>

        {{-- Tabel Data --}}
        <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-lg font-bold text-navy">Daftar Data Pelatihan dan Sertifikasi</h2>
                    <p class="font-mono text-xs text-slate-500 mt-0.5"><span x-text="filtered.length"></span> data ditampilkan</p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <input type="search" x-model="search" placeholder="Cari kode atau judul..." class="w-full sm:w-56 px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                    <select x-model="filterStatus" class="w-full sm:w-44 px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option value="">Semua Status</option>
                        <option value="buka">Dibuka</option>
                        <option value="segera">Segera</option>
                        <option value="tutup">Ditutup</option>
                        <option value="selesai">Selesai</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full min-w-[760px] text-left text-sm border-collapse">
                    <thead class="bg-surface-low border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Kode</th>
                            <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Pelatihan &amp; Biaya</th>
                            <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Jadwal &amp; Metode</th>
                            <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Kuota</th>
                            <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                            <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="t in filtered" :key="t.id">
                            <tr class="hover:bg-surface-low transition">
                                <td class="px-4 py-3 font-mono font-semibold text-navy text-xs" x-text="t.id"></td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-navy" x-text="t.title"></div>
                                    <div class="text-xs text-slate-500" x-text="t.category + ' · ' + formatRp(t.fee)"></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-slate-700" x-text="t.start_date"></div>
                                    <div class="text-xs text-slate-500" x-text="t.delivery_mode"></div>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-700 tabular-nums" x-text="(t.registered || 0) + ' / ' + t.quota"></td>
                                <td class="px-4 py-3">
                                    <span :class="badgeMeta(t.status).cls" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold leading-none border whitespace-nowrap" x-text="badgeMeta(t.status).label"></span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="editItem(t)" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-navy text-xs font-bold hover:bg-slate-50">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Edit
                                        </button>
                                        <button type="button" @click="askDelete(t)" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-red-200 bg-white text-red-700 text-xs font-bold hover:bg-red-50">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filtered.length === 0">
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data pelatihan yang sesuai dengan filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Reusable Modal Konfirmasi Hapus --}}
        <x-confirm-delete />
    </div>
@endsection
