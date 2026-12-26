@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portal Akademi Keperawatan')
@section('page_title', 'Dashboard Manajemen Portal')

@section('topbar_actions')
    <a href="{{ route('admin.trainings.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-teal text-white text-xs sm:text-sm font-bold hover:bg-teal-dark transition whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_circle</span>
        Tambah Pelatihan
    </a>
@endsection

@section('content')
    {{-- Statistik dari Database --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6" aria-label="Statistik portal dari database">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Total Pelatihan</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $totalTrainings }}</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-navy-soft text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Pelatihan Aktif</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $activeTrainings }}</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">event_available</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Pelatihan Selesai</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $completedTrainings }}</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">task_alt</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Total Berita</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $totalNews }}</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-teal-soft text-teal-dark flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">newspaper</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-600">Total Pengumuman</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy tabular-nums">{{ $totalAnnouncements }}</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
            </div>
        </div>
    </section>

    {{-- Tabel Pelatihan Terbaru --}}
    <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h2 class="font-heading text-lg font-bold text-navy">Daftar Pelatihan &amp; Sertifikasi Terbaru</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Data langsung dari tabel <code>trainings</code>.</p>
            </div>
            <a href="{{ route('admin.trainings.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-navy text-white text-xs sm:text-sm font-bold hover:bg-tertiary transition self-start sm:self-auto">
                Kelola Semua
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full min-w-[700px] text-left text-sm border-collapse">
                <thead class="bg-surface-low border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Judul</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Jadwal</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Kuota</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentTrainings as $t)
                        <tr class="hover:bg-surface-low transition">
                            <td class="px-4 py-3">
                                <div class="font-bold text-navy">{{ $t->title }}</div>
                                <div class="text-xs text-slate-500">{{ $t->category }} · {{ $t->location }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700 whitespace-nowrap">{{ $t->date_label }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-700 tabular-nums">{{ $t->quota ?? '-' }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$t->status" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.trainings.show', $t) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white text-navy hover:bg-slate-50" title="Detail">
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">visibility</span>
                                    </a>
                                    <a href="{{ route('admin.trainings.edit', $t) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy text-white hover:bg-tertiary" title="Edit">
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">edit</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data pelatihan. Silakan tambahkan data baru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
