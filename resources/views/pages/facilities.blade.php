@extends('layouts.app')

@section('title', 'Fasilitas — Portal Akademi Keperawatan')

@section('content')
    <x-page-banner
        title="Fasilitas Pendidikan &amp; Praktik"
        subtitle="Sarana dan prasarana penunjang pembelajaran teori, praktikum laboratorium, serta pelatihan sertifikasi keperawatan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-start gap-3 p-4 rounded-lg border border-blue-200 bg-navy-soft text-navy text-sm">
                <span class="material-symbols-outlined shrink-0" aria-hidden="true">info</span>
                <span>Informasi lokasi gedung, nomor ruang, dan kapasitas resmi masih menggunakan <strong>placeholder</strong>.</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($facilities as $facility)
                    <article class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col hover:border-teal-accent hover:shadow-md transition">
                        <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="{{ asset($facility['image']) }}" alt="{{ $facility['name'] }}" class="w-full h-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold font-mono">{{ $facility['code'] }}</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col gap-3">
                            <h2 class="font-heading text-lg font-bold text-navy">{{ $facility['name'] }}</h2>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $facility['summary'] }}</p>
                            <ul class="mt-auto pt-2 space-y-1.5 text-[13px] text-slate-600">
                                <li class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">location_on</span>
                                    <span>{{ $facility['location'] }}</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">groups</span>
                                    <span>{{ $facility['capacity'] }}</span>
                                </li>
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
