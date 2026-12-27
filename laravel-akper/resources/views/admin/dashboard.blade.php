@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portal Akademi Keperawatan Andalas')
@section('page_title', 'Dashboard Manajemen Portal')

@section('topbar_actions')
    <a href="{{ route('admin.trainings.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-teal text-white text-xs sm:text-sm font-bold hover:bg-teal-dark transition whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">add_circle</span>
        Tambah Pelatihan
    </a>
@endsection

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-semibold text-slate-600">Total Pelatihan</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy">{{ $metrics['total_trainings'] }}</div>
                <div class="text-xs text-slate-500 mt-1">Aktif: {{ $metrics['active_trainings'] }} · Selesai: {{ $metrics['completed_trainings'] }}</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-navy-soft text-navy flex items-center justify-center"><span class="material-symbols-outlined">workspace_premium</span></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-semibold text-slate-600">Jadwal Gelombang</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy">{{ $metrics['total_schedules'] }}</div>
                <div class="text-xs text-slate-500 mt-1">Tabel training_schedules</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-teal-soft text-teal-dark flex items-center justify-center"><span class="material-symbols-outlined">calendar_month</span></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-semibold text-slate-600">Instruktur</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy">{{ $metrics['total_instructors'] }}</div>
                <div class="text-xs text-slate-500 mt-1">Tabel instructors</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center"><span class="material-symbols-outlined">badge</span></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-semibold text-slate-600">Pendaftaran Peserta</div>
                <div class="mt-1.5 font-mono text-3xl font-bold text-navy">{{ $metrics['total_registrations'] }}</div>
                <div class="text-xs text-slate-500 mt-1">Dari {{ $metrics['total_participants'] }} peserta</div>
            </div>
            <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center"><span class="material-symbols-outlined">how_to_reg</span></div>
        </div>
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <section class="xl:col-span-7 bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="font-heading text-lg font-bold text-navy">Data Pelatihan Terbaru</h2>
                <a href="{{ route('admin.trainings.index') }}" class="text-xs font-bold text-teal hover:underline">Kelola Semua →</a>
            </div>
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full min-w-[540px] text-left text-sm">
                    <thead class="bg-surface-low border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Pelatihan</th>
                            <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Jadwal</th>
                            <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Status</th>
                            <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentTrainings as $t)
                            <tr class="hover:bg-surface-low">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-navy">{{ $t->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $t->category }} · {{ $t->schedules_count }} gelombang</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600 text-xs">{{ $t->date_label }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$t->status" /></td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.trainings.edit', $t) }}" class="text-xs font-bold text-navy hover:text-teal">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data pelatihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="xl:col-span-5 bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="font-heading text-lg font-bold text-navy">Pendaftaran Terbaru</h2>
                <a href="{{ route('admin.registrations.index') }}" class="text-xs font-bold text-teal hover:underline">Lihat Semua →</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentRegistrations as $reg)
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-surface-low">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-navy">{{ $reg->registration_code }}</span>
                            <x-status-badge :status="$reg->certification_status" />
                        </div>
                        <div class="mt-1 font-bold text-sm text-navy">{{ $reg->participant?->full_name ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $reg->schedule?->training?->title ?? '-' }} · {{ $reg->schedule?->batch_name ?? '-' }}</div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pendaftaran peserta.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
