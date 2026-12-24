@extends('layouts.app')

@section('title', 'Program Studi — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        title="Program Studi"
        subtitle="Informasi ringkas program pendidikan dan pengembangan kompetensi keperawatan di [Nama Resmi Akademi Keperawatan]."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi'],
        ]"
    />

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-start gap-3 p-4 rounded-lg border border-blue-200 bg-navy-soft text-navy text-sm">
                <span class="material-symbols-outlined shrink-0" aria-hidden="true">info</span>
                <span>Data program studi, masa tempuh, dan status akreditasi resmi masih menggunakan <strong>placeholder</strong> dan akan diperbarui oleh administrator institusi.</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($programs as $program)
                    <article class="bg-white border border-slate-200 rounded-xl shadow-sm flex flex-col overflow-hidden">
                        <div class="p-6 flex-1 space-y-4">
                            <div class="flex items-center justify-between gap-3 flex-wrap">
                                <div class="w-12 h-12 rounded-lg bg-teal-soft text-teal-dark flex items-center justify-center">
                                    <span class="material-symbols-outlined" aria-hidden="true">{{ $program['icon'] }}</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">{{ $program['level'] }}</span>
                            </div>

                            <h2 class="font-heading text-xl font-bold text-navy">{{ $program['name'] }}</h2>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $program['summary'] }}</p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="bg-surface-low border border-slate-200 rounded-lg p-3">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kode Program</div>
                                    <div class="mt-0.5 font-mono font-bold text-sm text-navy">{{ $program['code'] }}</div>
                                </div>
                                <div class="bg-surface-low border border-slate-200 rounded-lg p-3">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Durasi Studi</div>
                                    <div class="mt-0.5 font-bold text-sm text-navy">{{ $program['duration'] }}</div>
                                </div>
                            </div>

                            <div>
                                <div class="text-xs font-bold text-navy mb-2">Fokus Kompetensi:</div>
                                <ul class="space-y-1.5 text-sm text-slate-600">
                                    @foreach ($program['focus'] as $focus)
                                        <li class="flex items-start gap-2">
                                            <span class="material-symbols-outlined text-teal text-[18px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                            <span>{{ $focus }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-slate-100 bg-surface-low flex items-center justify-between gap-3">
                            <span class="text-xs text-slate-500">{{ $program['accreditation'] }}</span>
                            <a href="{{ route('trainings.index') }}" class="px-3.5 py-2 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary transition">
                                Lihat Pelatihan
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
