@extends('layouts.admin')

@section('title', 'Detail Pelatihan — Panel Admin')
@section('page_title', 'Detail Pelatihan')

@section('topbar_actions')
    <a href="{{ route('admin.trainings.edit', $training) }}" class="px-3.5 py-2 rounded-lg bg-navy text-white text-xs sm:text-sm font-bold hover:bg-tertiary transition">Edit Pelatihan</a>
@endsection

@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm max-w-4xl space-y-5">
        <div class="flex flex-wrap items-center gap-2">
            <x-status-badge :status="$training->status" />
            <span class="px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">{{ $training->category }}</span>
            @if ($training->is_featured)
                <span class="px-2.5 py-1 rounded-md bg-navy-soft text-navy text-xs font-bold">Unggulan</span>
            @endif
        </div>

        <h2 class="font-heading text-2xl font-bold text-navy">{{ $training->title }}</h2>

        @if ($training->image)
            <div class="rounded-xl overflow-hidden border border-slate-200 aspect-[16/9] max-w-xl">
                <img src="{{ $training->image_url }}" alt="{{ $training->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <p class="text-slate-600 leading-relaxed">{{ $training->description }}</p>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="p-3.5 rounded-lg bg-surface-low border border-slate-200">
                <dt class="text-xs font-bold text-slate-500 uppercase">Jadwal</dt>
                <dd class="font-bold text-navy mt-0.5">{{ $training->date_label }}</dd>
            </div>
            <div class="p-3.5 rounded-lg bg-surface-low border border-slate-200">
                <dt class="text-xs font-bold text-slate-500 uppercase">Batas Pendaftaran</dt>
                <dd class="font-bold text-navy mt-0.5">{{ optional($training->registration_deadline)->translatedFormat('d F Y') ?? '-' }}</dd>
            </div>
            <div class="p-3.5 rounded-lg bg-surface-low border border-slate-200">
                <dt class="text-xs font-bold text-slate-500 uppercase">Lokasi</dt>
                <dd class="font-bold text-navy mt-0.5">{{ $training->location }}</dd>
            </div>
            <div class="p-3.5 rounded-lg bg-surface-low border border-slate-200">
                <dt class="text-xs font-bold text-slate-500 uppercase">Kuota</dt>
                <dd class="font-mono font-bold text-navy mt-0.5">{{ $training->quota ?? '-' }}</dd>
            </div>
            <div class="p-3.5 rounded-lg bg-surface-low border border-slate-200">
                <dt class="text-xs font-bold text-slate-500 uppercase">Instruktur</dt>
                <dd class="font-bold text-navy mt-0.5">{{ $training->instructor ?: '-' }}</dd>
            </div>
            <div class="p-3.5 rounded-lg bg-surface-low border border-slate-200">
                <dt class="text-xs font-bold text-slate-500 uppercase">Sertifikasi</dt>
                <dd class="font-bold text-navy mt-0.5">{{ $training->certification_name ?: '-' }}</dd>
            </div>
        </dl>

        <div class="pt-3 flex gap-3">
            <a href="{{ route('admin.trainings.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50">← Kembali</a>
        </div>
    </section>
@endsection
