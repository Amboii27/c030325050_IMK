@extends('layouts.app')

@section('title', 'Pelatihan dan Sertifikasi — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        title="Katalog Pelatihan dan Sertifikasi"
        subtitle="Cari dan saring jadwal pelatihan klinis, sertifikasi, workshop, serta seminar keperawatan langsung dari database."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pelatihan dan Sertifikasi'],
        ]"
    />

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('trainings.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5">
                    <label for="q" class="block text-xs font-bold text-navy mb-1.5">Cari Pelatihan</label>
                    <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, deskripsi, atau instruktur..." class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
                </div>
                <div class="md:col-span-3">
                    <label for="category" class="block text-xs font-bold text-navy mb-1.5">Kategori</label>
                    <select id="category" name="category" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="status" class="block text-xs font-bold text-navy mb-1.5">Status</label>
                    <select id="status" name="status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Cari</button>
                    <a href="{{ route('trainings.index') }}" class="px-3 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition" title="Reset Filter">Reset</a>
                </div>
            </form>

            <div class="mt-6 mb-4 text-sm font-semibold text-slate-600">
                Menampilkan {{ $trainings->count() }} dari {{ $trainings->total() }} jadwal pelatihan &amp; sertifikasi
            </div>

            @if ($trainings->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($trainings as $training)
                        <x-training-card :training="$training" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $trainings->links() }}
                </div>
            @else
                <div class="text-center py-14 px-6 bg-surface-low border border-dashed border-slate-300 rounded-xl">
                    <h2 class="font-heading text-lg font-bold text-navy mb-2">Pelatihan Tidak Ditemukan</h2>
                    <p class="text-sm text-slate-600 max-w-md mx-auto mb-5">Tidak ada jadwal pelatihan yang sesuai dengan kata kunci atau filter yang dipilih.</p>
                    <a href="{{ route('trainings.index') }}" class="inline-flex px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Reset Filter</a>
                </div>
            @endif
        </div>
    </section>
@endsection
