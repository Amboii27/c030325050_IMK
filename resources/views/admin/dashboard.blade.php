@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portal Akademi Keperawatan')
@section('page_title', 'Dashboard Manajemen Portal')

@php $trainingCount = count($trainings); @endphp

@section('topbar_actions')
    <a href="{{ route('admin.trainings.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-teal text-white text-xs sm:text-sm font-bold hover:bg-teal-dark transition whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_circle</span>
        Tambah Pelatihan
    </a>
@endsection

@section('content')
    <div class="mb-6 flex items-start gap-3 p-4 rounded-lg border border-blue-200 bg-navy-soft text-navy text-sm">
        <span class="material-symbols-outlined shrink-0" aria-hidden="true">info</span>
        <span>Halaman ini adalah <strong>antarmuka frontend Blade + Tailwind + Alpine.js</strong> dengan data placeholder statis. Belum terhubung ke database MySQL/PostgreSQL maupun autentikasi.</span>
    </div>

    {{-- Statistik --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6" aria-label="Statistik ringkas portal">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Total Pelatihan</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ count($trainings) }}</div>
                <div class="mt-1 text-xs text-slate-500">Semua status jadwal</div>
            </div>
            <div class="w-11 h-11 rounded-lg bg-navy-soft text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Pendaftaran Dibuka</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $openCount }}</div>
                <div class="mt-1 text-xs text-slate-500">Aktif di katalog publik</div>
            </div>
            <div class="w-11 h-11 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Total Berita</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $newsCount }}</div>
                <div class="mt-1 text-xs text-slate-500">Artikel placeholder</div>
            </div>
            <div class="w-11 h-11 rounded-lg bg-teal-soft text-teal-dark flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">newspaper</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Pengumuman Aktif</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $announcementsCount }}</div>
                <div class="mt-1 text-xs text-slate-500">Papan informasi kampus</div>
            </div>
            <div class="w-11 h-11 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
            </div>
        </div>
    </section>

    {{-- Tabel Ringkas Pelatihan Terbaru --}}
    <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm" aria-labelledby="recent-heading">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h2 id="recent-heading" class="font-heading text-lg font-bold text-navy">Daftar Pelatihan &amp; Sertifikasi Terbaru</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Ringkasan 5 jadwal terbaru (data preview frontend).</p>
            </div>
            <a href="{{ route('admin.trainings.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-navy text-white text-xs sm:text-sm font-bold hover:bg-tertiary transition self-start sm:self-auto">
                Kelola Semua Pelatihan
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full min-w-[700px] text-left text-sm border-collapse">
                <thead class="bg-surface-low border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Kode</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Nama Pelatihan</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Tanggal</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Kuota</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recentTrainings as $t)
                        <tr class="hover:bg-surface-low transition">
                            <td class="px-4 py-3 font-mono font-semibold text-navy text-xs">{{ $t['id'] }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-navy">{{ $t['title'] }}</div>
                                <div class="text-xs text-slate-500">{{ $t['category'] }} · {{ $t['delivery_mode'] }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700 whitespace-nowrap">{{ $t['start_date'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-700 tabular-nums">{{ $t['registered'] }} / {{ $t['quota'] }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$t['status']" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('trainings.show', $t['slug']) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white text-navy hover:bg-slate-50" title="Lihat Halaman Publik">
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">visibility</span>
                                    </a>
                                    <a href="{{ route('admin.trainings.index') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy text-white hover:bg-tertiary" title="Kelola Pelatihan">
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">edit</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
