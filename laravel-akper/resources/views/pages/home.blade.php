@extends('layouts.app')

@section('title', 'Beranda — Portal Akademi Keperawatan Andalas')

@section('content')
    {{-- HERO --}}
    <section class="bg-gradient-to-br from-navy via-[#1B3B66] to-navy text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-teal-soft/15 border border-[#6BD8CB]/40 text-[#B3FFF3] text-xs font-bold uppercase tracking-wider mb-4">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    Proyek 11 · Modul Jadwal Pelatihan &amp; Sertifikasi
                </div>
                <h1 class="font-heading text-3xl sm:text-4xl lg:text-[42px] font-bold leading-tight text-white">
                    Mencetak Tenaga Perawat Profesional, Kompeten, dan Beretika Klinis
                </h1>
                <p class="mt-4 text-base text-white/85 leading-relaxed max-w-xl">
                    Portal resmi <strong class="text-white">Akademi Keperawatan Andalas</strong>. Temukan jadwal pelatihan klinis, workshop, seminar, sertifikasi, instruktur, serta informasi pendaftaran secara terstruktur langsung dari database.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-teal text-white font-bold text-sm sm:text-base hover:bg-teal-dark transition">
                        <span class="material-symbols-outlined">calendar_month</span>
                        Lihat Jadwal Pelatihan
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white/10 border border-white/35 text-white font-bold text-sm sm:text-base hover:bg-white/20 transition">
                        Dashboard Admin
                    </a>
                </div>
                <div class="mt-8 pt-6 border-t border-white/15 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-xl">
                    <div>
                        <div class="font-mono text-2xl font-bold text-white">{{ $stats['trainings'] }}</div>
                        <div class="text-xs text-white/75">Pelatihan</div>
                    </div>
                    <div>
                        <div class="font-mono text-2xl font-bold text-white">{{ $stats['schedules'] }}</div>
                        <div class="text-xs text-white/75">Jadwal Aktif</div>
                    </div>
                    <div>
                        <div class="font-mono text-2xl font-bold text-white">{{ $stats['instructors'] }}</div>
                        <div class="text-xs text-white/75">Instruktur</div>
                    </div>
                    <div>
                        <div class="font-mono text-2xl font-bold text-white">{{ $stats['registrations'] }}</div>
                        <div class="text-xs text-white/75">Pendaftaran</div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden border border-white/20 shadow-2xl aspect-[4/3] bg-[#183152]">
                    <img src="{{ asset('images/hero-lab.jpg') }}" alt="Mahasiswa Akademi Keperawatan praktik simulasi klinis" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- PELATIHAN UNGGULAN (DARI MYSQL) --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                        <span class="material-symbols-outlined text-[16px]">workspace_premium</span>
                        Modul Utama
                    </span>
                    <h2 class="mt-1 font-heading text-2xl sm:text-3xl font-bold text-navy">Jadwal Pelatihan &amp; Sertifikasi Terdekat</h2>
                    <p class="mt-2 text-sm sm:text-base text-slate-600">Daftar program pelatihan, workshop, dan sertifikasi kompetensi terbaru yang sedang maupun segera dibuka.</p>
                </div>
                <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 self-start md:self-auto">
                    Semua Pelatihan
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($featuredTrainings as $training)
                    <x-training-card :training="$training" />
                @empty
                    <div class="col-span-full text-center py-10 bg-surface-low rounded-xl border border-dashed border-slate-300 text-slate-500">
                        Belum ada data pelatihan yang tersedia di database.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- SAMBUTAN PIMPINAN --}}
    <section class="py-12 lg:py-16 bg-surface-low border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-slate-200 shadow-sm aspect-[4/5] max-h-[420px] w-full bg-slate-100">
                    <img src="{{ asset('images/director-portrait.jpg') }}" alt="Direktur Akademi Keperawatan Andalas" class="w-full h-full object-cover object-top" loading="lazy">
                </div>
            </div>
            <div class="lg:col-span-7">
                <span class="text-xs font-bold uppercase tracking-wider text-teal">Sambutan Pimpinan</span>
                <h2 class="mt-2 font-heading text-2xl sm:text-3xl font-bold text-navy">Komitmen Mutu Pendidikan &amp; Kompetensi Keperawatan</h2>
                <p class="mt-4 text-slate-600 leading-relaxed">
                    “Portal digital <strong class="text-navy">Akademi Keperawatan Andalas</strong> hadir untuk memudahkan civitas akademika dan tenaga keperawatan dalam mengakses informasi jadwal pelatihan, sertifikasi, instruktur, serta status pendaftaran secara transparan.”
                </p>
                <div class="mt-5 pt-4 border-t border-slate-200">
                    <div class="font-heading font-bold text-navy">Ns. Budi Santoso, S.Kep., M.Kep.</div>
                    <div class="text-sm text-slate-500">Direktur — Akademi Keperawatan Andalas</div>
                </div>
            </div>
        </div>
    </section>

    {{-- VISI & MISI --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-heading text-2xl sm:text-3xl font-bold text-navy mb-6">Visi &amp; Misi Akademi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-navy text-white rounded-xl p-6 shadow-sm">
                    <span class="inline-flex px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold mb-4">Visi</span>
                    <h3 class="font-heading text-xl font-bold text-white mb-2">Unggul dalam Pendidikan Vokasi &amp; Kompetensi Keperawatan</h3>
                    <p class="text-white/85 text-sm leading-relaxed">“Menjadi institusi pendidikan vokasi keperawatan yang unggul, berkarakter etis, dan berdaya saing dalam pengembangan kompetensi klinis.”</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <span class="inline-flex px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-bold mb-3">Misi</span>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined text-teal text-[18px] mt-0.5">check_circle</span><span>Menyelenggarakan pendidikan keperawatan sesuai standar nasional.</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined text-teal text-[18px] mt-0.5">check_circle</span><span>Menyediakan pelatihan klinis dan sertifikasi kompetensi terstruktur.</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined text-teal text-[18px] mt-0.5">check_circle</span><span>Mendorong pengabdian masyarakat dan kolaborasi praktik klinik.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- FASILITAS RINGKAS --}}
    <section class="py-12 lg:py-16 bg-surface-low border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-heading text-2xl sm:text-3xl font-bold text-navy mb-6">Fasilitas Pendidikan &amp; Praktik</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <img src="{{ asset('images/facility-lab.jpg') }}" alt="Laboratorium Keperawatan" class="w-full aspect-[16/10] object-cover" loading="lazy">
                    <div class="p-5">
                        <h3 class="font-heading text-lg font-bold text-navy">Laboratorium Keperawatan</h3>
                        <p class="mt-1.5 text-sm text-slate-600">Ruang simulasi klinis untuk praktik keperawatan dasar dan kegawatdaruratan.</p>
                    </div>
                </article>
                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <img src="{{ asset('images/facility-library.jpg') }}" alt="Perpustakaan dan E-Journal" class="w-full aspect-[16/10] object-cover" loading="lazy">
                    <div class="p-5">
                        <h3 class="font-heading text-lg font-bold text-navy">Perpustakaan &amp; E-Journal</h3>
                        <p class="mt-1.5 text-sm text-slate-600">Koleksi literatur cetak dan digital pendukung pembelajaran keperawatan.</p>
                    </div>
                </article>
                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <img src="{{ asset('images/facility-classroom.jpg') }}" alt="Ruang Kelas dan CBT Center" class="w-full aspect-[16/10] object-cover" loading="lazy">
                    <div class="p-5">
                        <h3 class="font-heading text-lg font-bold text-navy">Ruang Kelas &amp; CBT Center</h3>
                        <p class="mt-1.5 text-sm text-slate-600">Ruang belajar kondusif serta fasilitas simulasi ujian berbasis komputer.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
