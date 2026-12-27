@extends('layouts.app')

@section('title', $training->title . ' — Portal Akademi Keperawatan Andalas')

@section('content')
    <section class="bg-gradient-to-br from-navy to-tertiary text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-1.5 text-xs text-white/80 mb-3">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <span>/</span>
                <a href="{{ route('trainings.index') }}" class="hover:underline">Pelatihan &amp; Sertifikasi</a>
                <span>/</span>
                <span class="font-bold text-white">{{ $training->title }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <x-status-badge :status="$training->status" />
                <span class="px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">{{ $training->category }}</span>
            </div>
            <h1 class="font-heading text-2xl sm:text-4xl font-bold text-white">{{ $training->title }}</h1>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 space-y-6">
                <div class="rounded-xl overflow-hidden border border-slate-200 aspect-[16/9] bg-slate-100">
                    @if ($training->image_url)
                        <img src="{{ $training->image_url }}" alt="{{ $training->title }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"><div class="hidden w-full h-full flex-col items-center justify-center text-slate-400"><span class="material-symbols-outlined text-[48px]" aria-hidden="true">medical_services</span><span class="text-sm mt-1">Poster pelatihan belum tersedia</span></div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                            <span class="material-symbols-outlined text-[48px]" aria-hidden="true">medical_services</span>
                            <span class="text-sm mt-1">Poster pelatihan belum tersedia</span>
                        </div>
                    @endif
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h2 class="font-heading text-lg font-bold text-navy mb-3">Deskripsi Program</h2>
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $training->description }}</p>
                </div>

                {{-- JADWAL & INSTRUKTUR (RELASI training_schedules -> instructors) --}}
                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h2 class="font-heading text-lg font-bold text-navy mb-4">Jadwal Pelaksanaan &amp; Instruktur</h2>
                    @forelse ($training->schedules as $schedule)
                        <div class="p-4 rounded-xl border border-slate-200 bg-surface-low mb-4 last:mb-0">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <h3 class="font-heading font-bold text-navy">{{ $schedule->wave_label }}</h3>
                                <x-status-badge :status="$schedule->effective_status" />
                            </div>
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-slate-600">
                                <div><strong class="text-navy">Tanggal:</strong> {{ $schedule->start_date->format('d M Y') }} @if($schedule->end_date) – {{ $schedule->end_date->format('d M Y') }} @endif</div>
                                <div><strong class="text-navy">Waktu:</strong> {{ $schedule->schedule_time ?: '-' }}</div>
                                <div><strong class="text-navy">Lokasi:</strong> {{ $schedule->location }}</div>
                                <div><strong class="text-navy">Kuota:</strong> <span class="font-mono">{{ $schedule->registrations->count() }} / {{ $schedule->quota }} Peserta</span></div>
                                <div class="sm:col-span-2">
                                    <strong class="text-navy">Instruktur:</strong>
                                    {{ $schedule->instructor?->name ?? ($training->instructor ?: '-') }}
                                    @if ($schedule->instructor?->specialization)
                                        <span class="text-xs text-teal font-semibold">({{ $schedule->instructor->specialization }})</span>
                                    @endif
                                </div>
                            </dl>

                            @if ($schedule->registrations->count())
                                <div class="mt-4 pt-3 border-t border-slate-200">
                                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Peserta Terdaftar ({{ $schedule->registrations->count() }})</div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-xs text-left">
                                            <thead class="text-slate-500">
                                                <tr>
                                                    <th class="py-1 pr-3">Kode</th>
                                                    <th class="py-1 pr-3">Nama Peserta</th>
                                                    <th class="py-1 pr-3">Status</th>
                                                    <th class="py-1">Sertifikasi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-200">
                                                @foreach ($schedule->registrations as $reg)
                                                    <tr>
                                                        <td class="py-1.5 pr-3 font-mono font-semibold text-navy">{{ $reg->registration_code }}</td>
                                                        <td class="py-1.5 pr-3">{{ $reg->participant?->full_name ?? '-' }}</td>
                                                        <td class="py-1.5 pr-3"><x-status-badge :status="$reg->status" /></td>
                                                        <td class="py-1.5"><x-status-badge :status="$reg->certification_status" /></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada jadwal gelombang untuk pelatihan ini.</p>
                    @endforelse
                </div>

                <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50">
                    ← Kembali ke Katalog Pelatihan
                </a>
            </div>

            <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-heading text-lg font-bold text-navy">Ringkasan</h2>
                    <x-status-badge :status="$training->status" />
                </div>
                <dl class="space-y-3 text-sm">
                    <div class="pb-2.5 border-b border-slate-100">
                        <dt class="text-[11px] font-bold uppercase text-slate-500">Tanggal Utama</dt>
                        <dd class="font-bold text-navy">{{ $training->date_label }}</dd>
                    </div>
                    <div class="pb-2.5 border-b border-slate-100">
                        <dt class="text-[11px] font-bold uppercase text-slate-500">Lokasi</dt>
                        <dd class="font-bold text-navy">{{ $training->location }}</dd>
                    </div>
                    <div class="pb-2.5 border-b border-slate-100">
                        <dt class="text-[11px] font-bold uppercase text-slate-500">Kuota</dt>
                        <dd class="font-mono font-bold text-navy">{{ $training->quota ?? '-' }} Peserta</dd>
                    </div>
                    <div class="pb-2.5 border-b border-slate-100">
                        <dt class="text-[11px] font-bold uppercase text-slate-500">Sertifikasi</dt>
                        <dd class="font-bold text-navy">{{ $training->certification_name ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-bold uppercase text-slate-500">Batas Pendaftaran</dt>
                        <dd class="font-bold text-navy">{{ optional($training->registration_deadline)->format('d M Y') ?? '-' }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </section>

    @if ($relatedTrainings->count())
        <section class="py-12 bg-surface-low border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-heading text-2xl font-bold text-navy mb-6">Pelatihan Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($relatedTrainings as $rel)
                        <x-training-card :training="$rel" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
