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

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('news.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6">
                    <label for="news-q" class="block text-xs font-bold text-navy mb-1.5">Cari Berita</label>
                    <input id="news-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau ringkasan berita..." class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
                </div>
                <div class="md:col-span-4">
                    <label for="news-cat" class="block text-xs font-bold text-navy mb-1.5">Kategori</label>
                    <select id="news-cat" name="category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Cari</button>
                    <a href="{{ route('news.index') }}" class="px-3 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50">Reset</a>
                </div>
            </form>

            @if ($newsList->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                    @foreach ($newsList as $item)
                        <article class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                            <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover" loading="lazy">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-slate-100/95 text-slate-700 text-xs font-bold">{{ $item->category }}</span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col gap-2">
                                <div class="font-mono text-xs text-slate-500">{{ optional($item->published_at)->translatedFormat('d F Y') ?? '-' }}</div>
                                <h2 class="font-heading text-base font-bold text-navy leading-snug">{{ $item->title }}</h2>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->summary }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-8">{{ $newsList->links() }}</div>
            @else
                <div class="mt-6 text-center py-14 px-6 bg-surface-low border border-dashed border-slate-300 rounded-xl">
                    <h2 class="font-heading text-lg font-bold text-navy mb-2">Berita Tidak Ditemukan</h2>
                    <p class="text-sm text-slate-600">Belum ada berita terpublikasi yang sesuai dengan filter.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
