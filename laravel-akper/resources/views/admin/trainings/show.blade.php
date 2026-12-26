@extends('layouts.admin')
@section('title', 'Detail Pelatihan')
@section('page_title', 'Detail Data Pelatihan')
@section('topbar_actions')
    <a href="{{ route('admin.trainings.edit', $training) }}" class="px-3.5 py-2 rounded-lg bg-navy text-white text-xs sm:text-sm font-bold">Edit Pelatihan</a>
@endsection
@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm max-w-4xl space-y-5">
        <div class="flex flex-wrap items-center gap-2">
            <x-status-badge :status="$training->status" />
            <span class="px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">{{ $training->category }}</span>
        </div>
        <h2 class="font-heading text-2xl font-bold text-navy">{{ $training->title }}</h2>
        <p class="text-slate-600 leading-relaxed">{{ $training->description }}</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div class="p-3 rounded-lg bg-surface-low border border-slate-200"><div class="text-xs font-bold text-slate-500 uppercase">Jadwal</div><div class="font-bold text-navy">{{ $training->date_label }}</div></div>
            <div class="p-3 rounded-lg bg-surface-low border border-slate-200"><div class="text-xs font-bold text-slate-500 uppercase">Lokasi</div><div class="font-bold text-navy">{{ $training->location }}</div></div>
            <div class="p-3 rounded-lg bg-surface-low border border-slate-200"><div class="text-xs font-bold text-slate-500 uppercase">Instruktur</div><div class="font-bold text-navy">{{ $training->instructor ?: '-' }}</div></div>
            <div class="p-3 rounded-lg bg-surface-low border border-slate-200"><div class="text-xs font-bold text-slate-500 uppercase">Sertifikasi</div><div class="font-bold text-navy">{{ $training->certification_name ?: '-' }}</div></div>
        </div>
        <div class="pt-2">
            <a href="{{ route('admin.trainings.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-navy text-sm font-bold">← Kembali</a>
        </div>
    </section>
@endsection
