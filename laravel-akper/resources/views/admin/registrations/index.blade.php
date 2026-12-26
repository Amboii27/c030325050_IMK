@extends('layouts.admin')
@section('title', 'Pendaftaran Peserta — Panel Admin')
@section('page_title', 'Data Pendaftaran Peserta')
@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm">
        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="bg-surface-low border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Kode</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Peserta</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Pelatihan &amp; Batch</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Status</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">Sertifikasi</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase text-slate-600">No. Sertifikat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($registrations as $r)
                        <tr class="hover:bg-surface-low">
                            <td class="px-4 py-3 font-mono font-bold text-navy text-xs">{{ $r->registration_code }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-navy">{{ $r->participant?->full_name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $r->participant?->email ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-navy">{{ $r->schedule?->training?->title ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $r->schedule?->batch_name ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3"><x-status-badge :status="$r->status" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$r->certification_status" /></td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $r->certificate_number ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada pendaftaran peserta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $registrations->links() }}</div>
    </section>
@endsection
