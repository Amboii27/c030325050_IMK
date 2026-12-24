@extends('layouts.app')

@section('title', $training['title'] . ' — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        :title="$training['title']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pelatihan dan Sertifikasi', 'url' => route('trainings.index')],
            ['label' => $training['title']],
        ]"
    >
        <x-slot:meta>
            <x-status-badge :status="$training['status']" />
            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">{{ $training['category'] }}</span>
            <span class="font-mono text-xs text-white/85">Kode: {{ $training['id'] }}</span>
        </x-slot:meta>
    </x-page-banner>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Main Content --}}
            <div class="lg:col-span-8 space-y-6">
                <div class="rounded-xl overflow-hidden border border-slate-200 aspect-[16/9] bg-slate-100">
                    <img src="{{ asset($training['image']) }}" alt="{{ $training['title'] }}" class="w-full h-full object-cover">
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h2 class="font-heading text-lg font-bold text-navy mb-3">Deskripsi Program</h2>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">{{ $training['description'] }}</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h2 class="font-heading text-lg font-bold text-navy mb-3">Persyaratan Peserta</h2>
                    <ul class="space-y-2 text-sm text-slate-600">
                        @foreach ($training['requirements'] as $req)
                            <li class="flex items-start gap-2.5">
                                <span class="material-symbols-outlined text-teal text-[18px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                <span>{{ $req }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h2 class="font-heading text-lg font-bold text-navy mb-4">Narasumber / Instruktur &amp; Sertifikasi</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-4">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Narasumber / Lembaga</div>
                            <div class="mt-1 text-sm font-bold text-navy">{{ $training['instructor'] }}</div>
                        </div>
                        <div class="bg-surface-low border border-slate-200 rounded-lg p-4">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sertifikat yang Diperoleh</div>
                            <div class="mt-1 text-sm font-bold text-navy">{{ $training['certificate_name'] }}</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Katalog Pelatihan
                </a>
            </div>

            {{-- Sticky Summary --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2 flex-wrap mb-5">
                    <h2 class="font-heading text-lg font-bold text-navy">Ringkasan Jadwal</h2>
                    <x-status-badge :status="$training['status']" />
                </div>

                <dl class="space-y-3.5 text-sm mb-6">
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">calendar_month</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tanggal Pelaksanaan</dt>
                            <dd class="font-bold text-navy">{{ $training['date_label'] }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">schedule</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Waktu</dt>
                            <dd class="font-mono font-bold text-navy">{{ $training['schedule_time'] }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">devices</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Metode</dt>
                            <dd class="font-bold text-navy">{{ $training['delivery_mode'] }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">location_on</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Lokasi / Media</dt>
                            <dd class="font-bold text-navy">{{ $training['location'] }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">groups</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kuota Peserta</dt>
                            <dd class="font-mono font-bold text-navy tabular-nums">{{ $training['registered'] }} / {{ $training['quota'] }} Peserta</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">payments</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Biaya</dt>
                            <dd class="font-mono font-bold text-navy">{{ $training['fee_label'] }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-teal mt-0.5" aria-hidden="true">call</span>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kontak Narahubung</dt>
                            <dd class="font-bold text-navy">{{ $training['contact_info'] }}</dd>
                        </div>
                    </div>
                </dl>

                @if ($training['status'] === 'buka')
                    <button
                        type="button"
                        @click="window.showPortalToast('Silakan hubungi {{ addslashes($training['contact_info']) }} untuk pendaftaran.', 'success')"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-teal text-white font-bold text-sm hover:bg-teal-dark transition"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">how_to_reg</span>
                        Informasi Pendaftaran
                    </button>
                @else
                    <button type="button" disabled class="w-full px-5 py-3 rounded-lg bg-navy/50 text-white font-bold text-sm cursor-not-allowed">
                        {{ $training['status'] === 'segera' ? 'Pendaftaran Segera Dibuka' : ($training['status'] === 'tutup' ? 'Pendaftaran Ditutup' : 'Pelatihan Telah Selesai') }}
                    </button>
                @endif

                <p class="mt-3 text-xs text-slate-500 text-center">
                    Portal ini tidak memproses pembayaran online. Pendaftaran dilakukan melalui kontak resmi panitia.
                </p>
            </aside>
        </div>
    </section>

    {{-- Related --}}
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
@endsection
