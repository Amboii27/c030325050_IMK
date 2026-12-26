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

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('announcements.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6">
                    <label for="ann-q" class="block text-xs font-bold text-navy mb-1.5">Cari Pengumuman</label>
                    <input id="ann-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi pengumuman..." class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
                </div>
                <div class="md:col-span-4">
                    <label for="ann-prio" class="block text-xs font-bold text-navy mb-1.5">Prioritas</label>
                    <select id="ann-prio" name="priority" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white">
                        <option value="">Semua Prioritas</option>
                        <option value="penting" @selected(request('priority') === 'penting')>Penting</option>
                        <option value="normal" @selected(request('priority') === 'normal')>Informasi Umum</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Cari</button>
                    <a href="{{ route('announcements.index') }}" class="px-3 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50">Reset</a>
                </div>
            </form>

            @if ($announcements->count())
                <div class="space-y-3 mt-6">
                    @foreach ($announcements as $ann)
                        <article class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                @if ($ann->priority === 'penting')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200 text-xs font-bold">Penting</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-bold">Informasi</span>
                                @endif
                                <span class="font-mono text-xs text-slate-500">{{ optional($ann->published_at)->translatedFormat('d F Y') ?? '-' }}</span>
                            </div>
                            <h2 class="font-heading text-base sm:text-[17px] font-bold text-navy">{{ $ann->title }}</h2>
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $ann->content }}</p>
                        </article>
                    @endforeach
                </div>
                <div class="mt-8">{{ $announcements->links() }}</div>
            @else
                <div class="mt-6 text-center py-14 px-6 bg-surface-low border border-dashed border-slate-300 rounded-xl">
                    <h2 class="font-heading text-lg font-bold text-navy mb-2">Pengumuman Tidak Ditemukan</h2>
                    <p class="text-sm text-slate-600">Belum ada pengumuman terpublikasi yang sesuai dengan pencarian.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
