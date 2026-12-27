@extends('layouts.admin')
@section('title', 'Jadwal Pelatihan — Panel Admin')
@section('page_title', 'Manajemen Jadwal Pelatihan')
@section('topbar_actions')
    <a href="{{ route('admin.schedules.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-teal text-white text-xs sm:text-sm font-bold hover:bg-teal-dark whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">add_circle</span>
        Tambah Jadwal
    </a>
@endsection
@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="bg-surface-low border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Pelatihan &amp; Batch</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Instruktur</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Tanggal &amp; Waktu</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Peserta / Kuota</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Status</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($schedules as $s)
                        <tr class="hover:bg-surface-low">
                            <td class="px-4 py-3">
                                <div class="font-bold text-navy">{{ $s->training?->title ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $s->wave_label }} · {{ $s->location }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $s->instructor?->name ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                <div>{{ $s->start_date->format('d M Y') }}</div>
                                <div>{{ $s->schedule_time ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $s->registrations_count }} / {{ $s->quota }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$s->effective_status" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.schedules.edit', $s) }}" class="px-2.5 py-1.5 rounded-lg bg-navy text-white text-xs font-bold">Edit</a>
                                    <form action="{{ route('admin.schedules.destroy', $s) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-700 text-xs font-bold hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada jadwal pelatihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $schedules->links() }}</div>
    </section>
@endsection
