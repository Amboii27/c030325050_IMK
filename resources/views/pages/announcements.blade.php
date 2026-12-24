@extends('layouts.app')

@section('title', 'Pengumuman — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        title="Pengumuman Resmi"
        subtitle="Pemberitahuan penting terkait jadwal pelatihan, praktikum laboratorium, serta layanan akademik kampus."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman'],
        ]"
    />

    <section
        class="py-12"
        x-data="{
            q: '',
            priority: '',
            selected: null,
            items: @js($announcements),
            get filtered() {
                const kw = this.q.trim().toLowerCase();
                return this.items.filter(a => {
                    const mQ = !kw || a.title.toLowerCase().includes(kw) || a.summary.toLowerCase().includes(kw);
                    const mP = !this.priority || a.priority === this.priority;
                    return mQ && mP;
                });
            }
        }"
        @keydown.escape.window="selected = null"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form @submit.prevent class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-8">
                    <label for="ann-q" class="block text-xs font-bold text-navy mb-1.5">Cari Pengumuman</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[19px]" aria-hidden="true">search</span>
                        <input id="ann-q" type="search" x-model="q" placeholder="Cari judul atau isi pengumuman..." class="w-full pl-10 pr-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label for="ann-prio" class="block text-xs font-bold text-navy mb-1.5">Prioritas</label>
                    <select id="ann-prio" x-model="priority" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option value="">Semua Prioritas</option>
                        <option value="penting">Penting</option>
                        <option value="normal">Informasi Umum</option>
                    </select>
                </div>
            </form>

            <div x-show="filtered.length > 0" class="space-y-3 mt-6">
                <template x-for="a in filtered" :key="a.id">
                    <article class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:border-teal-accent transition">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span x-show="a.priority === 'penting'" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200 text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                    Penting
                                </span>
                                <span x-show="a.priority !== 'penting'" class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-bold">Informasi</span>
                                <span class="font-mono text-xs text-slate-500" x-text="a.date"></span>
                            </div>
                            <h2 class="font-heading text-base sm:text-[17px] font-bold text-navy" x-text="a.title"></h2>
                            <p class="mt-1 text-sm text-slate-600" x-text="a.summary"></p>
                        </div>
                        <button type="button" @click="selected = a" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary transition shrink-0">
                            Baca Detail
                        </button>
                    </article>
                </template>
            </div>

            <div x-show="filtered.length === 0" x-cloak class="mt-6 text-center py-14 px-6 bg-surface-low border border-dashed border-slate-300 rounded-xl">
                <h2 class="font-heading text-lg font-bold text-navy mb-2">Pengumuman Tidak Ditemukan</h2>
                <p class="text-sm text-slate-600">Tidak ada pengumuman yang sesuai dengan pencarian Anda.</p>
            </div>
        </div>

        {{-- Modal Detail Pengumuman --}}
        <div x-show="selected" x-cloak @click.self="selected = null" class="fixed inset-0 z-50 bg-slate-900/55 flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <template x-if="selected">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200 flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span x-show="selected.priority === 'penting'" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200 text-xs font-bold">Penting</span>
                                <span x-show="selected.priority !== 'penting'" class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-bold">Informasi</span>
                                <span class="font-mono text-xs text-slate-500" x-text="selected.date"></span>
                            </div>
                            <h2 class="font-heading text-lg font-bold text-navy" x-text="selected.title"></h2>
                        </div>
                        <button type="button" @click="selected = null" class="w-9 h-9 rounded-lg border border-slate-300 inline-flex items-center justify-center text-slate-600 hover:bg-slate-50 shrink-0" aria-label="Tutup dialog">
                            <span class="material-symbols-outlined" aria-hidden="true">close</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <p class="text-slate-600 leading-relaxed text-sm sm:text-base" x-text="selected.content"></p>
                    </div>
                    <div class="px-6 py-4 bg-surface-low border-t border-slate-200 flex justify-end">
                        <button type="button" @click="selected = null" class="px-4 py-2 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Tutup</button>
                    </div>
                </div>
            </template>
        </div>
    </section>
@endsection
