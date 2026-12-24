@extends('layouts.admin')

@section('title', 'Kelola Pelatihan — Panel Admin')
@section('page_title', 'Manajemen Pelatihan & Sertifikasi')

@section('topbar_actions')
    <a href="{{ route('admin.trainings.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-teal text-white text-xs sm:text-sm font-bold hover:bg-teal-dark transition whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_circle</span>
        Tambah Pelatihan
    </a>
@endsection

@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.trainings.index') }}" class="flex flex-col sm:flex-row gap-3 mb-5">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, instruktur, atau kategori..." class="flex-1 px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20">
            <select name="status" class="sm:w-48 px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:border-teal-accent">
                <option value="">Semua Status</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Filter</button>
        </form>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full min-w-[780px] text-left text-sm border-collapse">
                <thead class="bg-surface-low border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Pelatihan</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Instruktur</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Jadwal</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Kuota</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($trainings as $t)
                        <tr class="hover:bg-surface-low transition">
                            <td class="px-4 py-3">
                                <div class="font-bold text-navy">{{ $t->title }}</div>
                                <div class="text-xs text-slate-500">{{ $t->category }} · {{ $t->location }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $t->instructor ?: '-' }}</td>
                            <td class="px-4 py-3 text-slate-700 whitespace-nowrap">{{ $t->date_label }}</td>
                            <td class="px-4 py-3 font-mono text-xs tabular-nums">{{ $t->quota ?? '-' }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$t->status" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.trainings.show', $t) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-navy text-xs font-bold hover:bg-slate-50">Detail</a>
                                    <a href="{{ route('admin.trainings.edit', $t) }}" class="px-2.5 py-1.5 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary">Edit</a>
                                    <form action="{{ route('admin.trainings.destroy', $t) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pelatihan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-700 text-xs font-bold hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data pelatihan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $trainings->links() }}
        </div>
    </section>
@endsection
