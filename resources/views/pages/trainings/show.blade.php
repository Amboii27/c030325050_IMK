@extends('layouts.app')

@section('title', $training->title . ' — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        :title="$training->title"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pelatihan dan Sertifikasi', 'url' => route('trainings.index')],
            ['label' => $training->title],
        ]"
    >
        <x-slot:meta>
            <x-status-badge :status="$training->status" />
            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">{{ $training->category }}</span>
        </x-slot:meta>
    </x-page-banner>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 space-y-6">
                <div class="rounded-xl overflow-hidden border border-slate-200 aspect-[16/9] bg-slate-100">
                    <img src="{{ $training->image_url }}" alt="{{ $training->title }}" class="w-full h-full object-cover">
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h2 class="font-heading text-lg font-bold text-navy mb-3">Deskripsi Program</h2>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base whitespace-pre-line">{{ $training->description }}</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h2 class="font-heading text-lg font-bold text-navy mb-4">Instruktur &amp; Sertifikasi</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-4">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Instruktur / Narasumber</div>
                            <div class="mt-1 text-sm font-bold text-navy">{{ $training->instructor ?: '-' }}</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-4">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sertifikat yang Diperoleh</div>
                            <div class="mt-1 text-sm font-bold text-navy">{{ $training->certification_name ?: '-' }}</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Katalog Pelatihan
                </a>
            </div>

            <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2 flex-wrap mb-5">
                    <h2 class="font-heading text-lg font-bold text-navy">Ringkasan Jadwal</h2>
                    <x-status-badge :status="$training->status" />
                </div>

                <dl class="space-y-3.5 text-sm mb-6">
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">calendar_month</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tanggal Pelaksanaan</dt>
                            <dd class="font-bold text-navy">{{ $training->date_label }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">event_busy</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Batas Pendaftaran</dt>
                            <dd class="font-bold text-navy">{{ optional($training->registration_deadline)->translatedFormat('d F Y') ?? '-' }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">location_on</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Lokasi / Media</dt>
                            <dd class="font-bold text-navy">{{ $training->location }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">groups</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kuota Peserta</dt>
                            <dd class="font-mono font-bold text-navy tabular-nums">{{ $training->quota ?? '-' }} Peserta</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">workspace_premium</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sertifikasi</dt>
                            <dd class="font-bold text-navy">{{ $training->certification_name ?: '-' }}</dd>
                        </div>
                    </div>
                </dl>

                @if ($training->status === 'buka')
                    <button
                        type="button"
                        @click="window.showPortalToast('Pendaftaran dilakukan melalui kontak resmi panitia pelatihan.', 'success')"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-teal text-white font-bold text-sm hover:bg-teal-dark transition"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">how_to_reg</span>
                        Informasi Pendaftaran
                    </button>
                @else
                    <button type="button" disabled class="w-full px-5 py-3 rounded-lg bg-navy/50 text-white font-bold text-sm cursor-not-allowed">
                        {{ $training->status === 'segera' ? 'Pendaftaran Segera Dibuka' : ($training->status === 'tutup' ? 'Pendaftaran Ditutup' : 'Pelatihan Telah Selesai') }}
                    </button>
                @endif
            </aside>
        </div>
    </section>

    @if ($relatedTrainings->count())
        <section class="py-12 bg-surface-low border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-heading text-2xl font-bold text-navy mb-6">Jadwal Pelatihan Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($relatedTrainings as $rel)
                        <x-training-card :training="$rel" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
