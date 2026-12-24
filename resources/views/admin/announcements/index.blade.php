@extends('layouts.admin')

@section('title', 'Kelola Pengumuman — Panel Admin')
@section('page_title', 'Manajemen Pengumuman')

@section('topbar_actions')
    <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-teal text-white text-xs sm:text-sm font-bold hover:bg-teal-dark transition whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_circle</span>
        Tambah Pengumuman
    </a>
@endsection

@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex flex-col sm:flex-row gap-3 mb-5">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi pengumuman..." class="flex-1 px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent">
            <button type="submit" class="px-4 py-2 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Cari</button>
        </form>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full min-w-[680px] text-left text-sm border-collapse">
                <thead class="bg-surface-low border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Judul Pengumuman</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Prioritas</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Tanggal Tayang</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                        <th class="px-4 py-3 font-heading text-xs font-bold uppercase tracking-wider text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($announcements as $item)
                        <tr class="hover:bg-surface-low transition">
                            <td class="px-4 py-3 font-bold text-navy">{{ $item->title }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->priority === 'penting' ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $item->priority === 'penting' ? 'Penting' : 'Umum' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ optional($item->published_at)->translatedFormat('d F Y') ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $item->status === 'published' ? 'Terpublikasi' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="px-2.5 py-1.5 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary">Edit</a>
                                    <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-700 text-xs font-bold hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $announcements->links() }}</div>
    </section>
@endsection
