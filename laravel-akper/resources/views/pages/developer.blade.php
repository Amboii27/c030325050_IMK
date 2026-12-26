@extends('layouts.app')

@section('title', 'Tentang Pengembang — Portal Akademi Keperawatan')

@section('content')
    <section class="bg-gradient-to-br from-navy to-tertiary text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-1.5 text-xs text-white/80 mb-3">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <span>/</span>
                <span class="font-bold text-white">Tentang Pengembang</span>
            </nav>
            <h1 class="font-heading text-2xl sm:text-4xl font-bold text-white">Tentang Pengembang</h1>
            <p class="mt-2 text-sm sm:text-base text-white/85">Profil mahasiswa pengembang Portal Akademi Keperawatan untuk UAS Praktik IMK 2026.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="max-w-4xl mx-auto bg-white border border-slate-200 rounded-2xl shadow-md overflow-hidden grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-4 bg-gradient-to-br from-navy to-tertiary text-white p-8 flex flex-col items-center justify-center text-center gap-4">
                    <div class="w-32 h-32 rounded-full bg-white/15 border-4 border-teal-soft/60 flex items-center justify-center text-teal-soft">
                        <span class="material-symbols-outlined text-[64px]">person</span>
                    </div>
                    <div>
                        <div class="font-heading text-lg font-bold text-white">Sultan Auliya Rahman</div>
                        <div class="font-mono text-xs text-teal-soft mt-1">NIM: C030325050</div>
                    </div>
                    <span class="px-3 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">Pengembang Website</span>
                </div>

                <div class="md:col-span-8 p-6 sm:p-8 space-y-5">
                    <div>
                        <h2 class="font-heading text-2xl font-bold text-navy">Sultan Auliya Rahman</h2>
                        <p class="mt-2 text-sm sm:text-base text-slate-600 leading-relaxed">
                            Mahasiswa Program Studi <strong class="text-navy">D3 Teknik Informatika (Kelas 3B)</strong> yang merancang antarmuka melalui Google Stitch dan membangun aplikasi web <strong class="text-navy">Portal Akademi Keperawatan — Modul Jadwal Pelatihan dan Sertifikasi</strong> (Proyek 11) menggunakan Laravel 13 dan MySQL.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">Program Studi</div>
                            <div class="mt-0.5 text-sm font-bold text-navy">Teknik Informatika</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">Kelas</div>
                            <div class="mt-0.5 text-sm font-bold text-navy">3B</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">Mata Kuliah</div>
                            <div class="mt-0.5 text-sm font-bold text-navy">Praktik IMK (WEB)</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">Nomor Proyek</div>
                            <div class="mt-0.5 text-sm font-bold text-navy font-mono">11 — Akademi Keperawatan</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50">← Kembali ke Beranda</a>
                        <a href="{{ route('trainings.index') }}" class="px-4 py-2.5 rounded-lg bg-teal text-white text-sm font-bold hover:bg-teal-dark">Lihat Katalog Pelatihan</a>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
