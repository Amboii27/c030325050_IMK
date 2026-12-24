@extends('layouts.app')

@section('title', 'Pelatihan dan Sertifikasi — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        title="Katalog Pelatihan dan Sertifikasi"
        subtitle="Cari dan saring jadwal pelatihan klinis, sertifikasi, workshop, serta seminar keperawatan sesuai kebutuhan Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pelatihan dan Sertifikasi'],
        ]"
    />

    <section
        class="py-12"
        x-data="{
            q: '',
            category: '',
            status: '',
            items: @js($trainings),
            get filtered() {
                const kw = this.q.trim().toLowerCase();
                return this.items.filter(t => {
                    const matchQ = !kw ||
                        t.title.toLowerCase().includes(kw) ||
                        t.summary.toLowerCase().includes(kw) ||
                        t.category.toLowerCase().includes(kw);
                    const matchCat = !this.category || t.category === this.category;
                    const matchSt = !this.status || t.status === this.status;
                    return matchQ && matchCat && matchSt;
                });
            },
            reset() { this.q = ''; this.category = ''; this.status = ''; },
            badgeMeta(st) {
                const map = {
                    buka: { label: 'Pendaftaran Dibuka', cls: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
                    segera: { label: 'Segera Dibuka', cls: 'bg-navy-soft text-navy border-blue-200' },
                    tutup: { label: 'Pendaftaran Ditutup', cls: 'bg-amber-100 text-amber-800 border-amber-200' },
                    selesai: { label: 'Selesai', cls: 'bg-slate-100 text-slate-600 border-slate-300' },
                };
                return map[st] || { label: st, cls: 'bg-slate-100 text-slate-700 border-slate-200' };
            }
        }"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Filter Bar --}}
            <form @submit.prevent class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5">
                    <label for="filter-q" class="block text-xs font-bold text-navy mb-1.5">Cari Pelatihan</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[19px]" aria-hidden="true">search</span>
                        <input
                            id="filter-q"
                            type="search"
                            x-model="q"
                            placeholder="Cari judul, materi, atau kategori..."
                            class="w-full pl-10 pr-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20"
                        >
                    </div>
                </div>
                <div class="md:col-span-3">
                    <label for="filter-cat" class="block text-xs font-bold text-navy mb-1.5">Kategori</label>
                    <select id="filter-cat" x-model="category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option value="">Semua Kategori</option>
                        <option value="Sertifikasi">Sertifikasi</option>
                        <option value="Pelatihan Klinis">Pelatihan Klinis</option>
                        <option value="Workshop">Workshop</option>
                        <option value="Seminar">Seminar</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="filter-st" class="block text-xs font-bold text-navy mb-1.5">Status</label>
                    <select id="filter-st" x-model="status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option value="">Semua Status</option>
                        <option value="buka">Dibuka</option>
                        <option value="segera">Segera</option>
                        <option value="tutup">Ditutup</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="button" @click="reset()" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                        Reset
                    </button>
                </div>
            </form>

            <div class="mt-6 mb-4 text-sm font-semibold text-slate-600" aria-live="polite">
                Menampilkan <span x-text="filtered.length"></span> dari <span x-text="items.length"></span> jadwal pelatihan &amp; sertifikasi
            </div>

            {{-- Grid --}}
            <div x-show="filtered.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="t in filtered" :key="t.id">
                    <article class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col transition hover:border-teal-accent hover:shadow-md hover:-translate-y-0.5">
                        <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img :src="'/' + t.image" :alt="t.title" class="w-full h-full object-cover" loading="lazy">
                            <div class="absolute top-3 left-3">
                                <span :class="badgeMeta(t.status).cls" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold leading-none border" x-text="badgeMeta(t.status).label"></span>
                            </div>
                        </div>

                        <div class="p-5 flex flex-col gap-3 flex-1">
                            <div>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold" x-text="t.category"></span>
                            </div>
                            <h3 class="font-heading text-[17px] font-bold text-navy leading-snug">
                                <a :href="'/pelatihan/' + encodeURIComponent(t.slug)" class="hover:text-teal transition" x-text="t.title"></a>
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed" x-text="t.summary"></p>
                            <ul class="space-y-1.5 text-[13px] text-slate-600 mt-1">
                                <li class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">calendar_today</span>
                                    <span x-text="t.date_label"></span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">location_on</span>
                                    <span class="truncate" x-text="t.delivery_mode + ' · ' + t.location"></span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">payments</span>
                                    <span class="font-mono tabular-nums" x-text="t.fee_label"></span>
                                </li>
                            </ul>
                        </div>

                        <div class="mt-auto px-5 py-3.5 border-t border-slate-100 bg-surface-low flex items-center justify-between gap-3">
                            <span class="font-mono text-xs font-medium text-slate-600 tabular-nums" x-text="t.registered + ' / ' + t.quota + ' Peserta'"></span>
                            <a :href="'/pelatihan/' + encodeURIComponent(t.slug)" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary transition">
                                Lihat Detail
                            </a>
                        </div>
                    </article>
                </template>
            </div>

            {{-- Empty State --}}
            <div x-show="filtered.length === 0" x-cloak class="text-center py-14 px-6 bg-surface-low border border-dashed border-slate-300 rounded-xl">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl" aria-hidden="true">search_off</span>
                </div>
                <h2 class="font-heading text-lg font-bold text-navy mb-2">Pelatihan Tidak Ditemukan</h2>
                <p class="text-sm text-slate-600 max-w-md mx-auto mb-5">Tidak ada jadwal pelatihan yang sesuai dengan kata kunci atau filter yang dipilih.</p>
                <button type="button" @click="reset()" class="px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">
                    Reset Filter
                </button>
            </div>
        </div>
    </section>
@endsection
