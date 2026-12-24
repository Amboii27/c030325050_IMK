@extends('layouts.app')

@section('title', 'Berita — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        title="Berita Akademik &amp; Kegiatan"
        subtitle="Kabar kegiatan akademik, kemitraan praktik klinik, pengabdian masyarakat, serta pembaruan fasilitas kampus."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]"
    />

    <section
        class="py-12"
        x-data="{
            q: '',
            category: '',
            selected: null,
            items: @js($newsList),
            get filtered() {
                const kw = this.q.trim().toLowerCase();
                return this.items.filter(n => {
                    const mQ = !kw || n.title.toLowerCase().includes(kw) || n.summary.toLowerCase().includes(kw);
                    const mC = !this.category || n.category === this.category;
                    return mQ && mC;
                });
            }
        }"
        @keydown.escape.window="selected = null"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form @submit.prevent class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-8">
                    <label for="news-q" class="block text-xs font-bold text-navy mb-1.5">Cari Berita</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[19px]" aria-hidden="true">search</span>
                        <input id="news-q" type="search" x-model="q" placeholder="Cari judul atau ringkasan berita..." class="w-full pl-10 pr-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label for="news-cat" class="block text-xs font-bold text-navy mb-1.5">Kategori</label>
                    <select id="news-cat" x-model="category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                        <option value="">Semua Kategori</option>
                        <option value="Akademik">Akademik</option>
                        <option value="Kemitraan">Kemitraan</option>
                        <option value="Pengabdian">Pengabdian</option>
                        <option value="Fasilitas">Fasilitas</option>
                    </select>
                </div>
            </form>

            <div x-show="filtered.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                <template x-for="n in filtered" :key="n.id">
                    <article class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col hover:border-teal-accent hover:shadow-md transition">
                        <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img :src="'/' + n.image" :alt="n.title" class="w-full h-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-slate-100/95 text-slate-700 text-xs font-bold" x-text="n.category"></span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col gap-2">
                            <div class="font-mono text-xs text-slate-500" x-text="n.date"></div>
                            <h2 class="font-heading text-base font-bold text-navy leading-snug" x-text="n.title"></h2>
                            <p class="text-sm text-slate-600 leading-relaxed" x-text="n.summary"></p>
                        </div>
                        <div class="px-5 py-3.5 border-t border-slate-100 bg-surface-low flex items-center justify-between">
                            <span class="text-xs text-slate-500" x-text="'Kategori: ' + n.category"></span>
                            <button type="button" @click="selected = n" class="px-3 py-1.5 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary transition">
                                Baca Artikel
                            </button>
                        </div>
                    </article>
                </template>
            </div>

            <div x-show="filtered.length === 0" x-cloak class="mt-6 text-center py-14 px-6 bg-surface-low border border-dashed border-slate-300 rounded-xl">
                <h2 class="font-heading text-lg font-bold text-navy mb-2">Berita Tidak Ditemukan</h2>
                <p class="text-sm text-slate-600">Tidak ada artikel berita yang cocok dengan kata kunci atau kategori yang dipilih.</p>
            </div>
        </div>

        {{-- Modal Baca Artikel --}}
        <div x-show="selected" x-cloak @click.self="selected = null" class="fixed inset-0 z-50 bg-slate-900/55 flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <template x-if="selected">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                    <div class="px-6 py-4 border-b border-slate-200 flex items-start justify-between gap-4">
                        <div>
                            <div class="font-mono text-xs text-slate-500" x-text="selected.category + ' · ' + selected.date"></div>
                            <h2 class="font-heading text-lg font-bold text-navy mt-1" x-text="selected.title"></h2>
                        </div>
                        <button type="button" @click="selected = null" class="w-9 h-9 rounded-lg border border-slate-300 inline-flex items-center justify-center text-slate-600 hover:bg-slate-50 shrink-0" aria-label="Tutup dialog">
                            <span class="material-symbols-outlined" aria-hidden="true">close</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="rounded-xl overflow-hidden border border-slate-200 aspect-[16/9] mb-4 bg-slate-100">
                            <img :src="'/' + selected.image" :alt="selected.title" class="w-full h-full object-cover">
                        </div>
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
