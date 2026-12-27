@extends('layouts.app')

@section('title', 'Tentang Pengembang — Akademi Keperawatan Andalas')

@section('content')
    <section class="bg-gradient-to-br from-navy to-tertiary text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-1.5 text-xs text-white/80 mb-3" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="font-bold text-white">Tentang Pengembang</span>
            </nav>
            <h1 class="font-heading text-2xl sm:text-4xl font-bold text-white">Tentang Pengembang</h1>
            <p class="mt-2 text-sm sm:text-base text-white/85">Profil pengembang website Akademi Keperawatan Andalas — Proyek UAS Praktik IMK 2026.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="max-w-4xl mx-auto bg-white border border-slate-200 rounded-2xl shadow-md overflow-hidden grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-4 bg-gradient-to-br from-navy to-tertiary text-white p-8 flex flex-col items-center justify-center text-center gap-4">
                    <div class="w-36 h-36 min-w-[9rem] min-h-[9rem] aspect-square rounded-full bg-white/15 border-4 border-teal-soft/70 shadow-lg overflow-hidden flex items-center justify-center text-teal-soft shrink-0">
                        @if (file_exists(public_path('images/sultan-auliya-rahman.jpg')))
                            <img
                                src="{{ asset('images/sultan-auliya-rahman.jpg') }}"
                                alt="Foto Sultan Auliya Rahman"
                                class="w-full h-full object-cover object-top"
                            >
                        @else
                            <div class="flex flex-col items-center justify-center p-2 text-center">
                                <span class="material-symbols-outlined text-[56px]" aria-hidden="true">person</span>
                                <span class="text-[10px] text-white/80 leading-tight mt-1">Foto belum tersedia</span>
                            </div>
                        @endif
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
                            Mahasiswa Program Studi <strong class="text-navy">D3 Teknik Informatika (Kelas 3B)</strong> yang berperan sebagai <strong class="text-navy">Pengembang Website</strong> pada proyek <strong class="text-navy">Website Akademi Keperawatan Andalas — Modul Jadwal Pelatihan dan Sertifikasi</strong> (Proyek 11).
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">Peran</div>
                            <div class="mt-0.5 text-sm font-bold text-navy">Pengembang Website</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">NIM</div>
                            <div class="mt-0.5 text-sm font-bold text-navy font-mono">C030325050</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">Program Studi</div>
                            <div class="mt-0.5 text-sm font-bold text-navy">D3 Teknik Informatika (3B)</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-3.5">
                            <div class="text-[11px] font-bold uppercase text-slate-500">Proyek</div>
                            <div class="mt-0.5 text-sm font-bold text-navy">Website Akademi Keperawatan Andalas</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition">← Kembali ke Beranda</a>
                        <a href="{{ route('trainings.index') }}" class="px-4 py-2.5 rounded-lg bg-teal text-white text-sm font-bold hover:bg-teal-dark transition">Lihat Katalog Pelatihan</a>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
