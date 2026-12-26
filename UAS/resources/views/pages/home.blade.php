@extends('layouts.app')

@section('title', 'Beranda — Portal Akademi Keperawatan')

@section('content')
    {{-- HERO --}}
    <section class="bg-gradient-to-br from-navy via-[#1B3B66] to-navy text-white py-12 lg:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-teal-soft/15 border border-[#6BD8CB]/40 text-[#B3FFF3] text-xs font-bold uppercase tracking-wider mb-4">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    Proyek 11 · Modul Jadwal Pelatihan &amp; Sertifikasi
                </div>

                <h1 class="font-heading text-3xl sm:text-4xl lg:text-[42px] font-bold leading-tight tracking-tight text-white">
                    Mencetak Tenaga Perawat Profesional, Kompeten, dan Beretika Klinis
                </h1>

                <p class="mt-4 text-base text-white/85 leading-relaxed max-w-xl">
                    Selamat datang di portal resmi <strong class="text-white">[Nama Resmi Akademi Keperawatan]</strong>. Temukan informasi jadwal pelatihan klinis, workshop, seminar, dan sertifikasi kompetensi keperawatan secara terstruktur, transparan, dan mudah diakses.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-teal text-white font-bold text-sm sm:text-base hover:bg-teal-dark transition">
                        <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
                        Lihat Jadwal Pelatihan
                    </a>
                    <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white/10 border border-white/35 text-white font-bold text-sm sm:text-base hover:bg-white/20 transition">
                        Jelajahi Program Studi
                    </a>
                </div>

                <div class="mt-8 pt-6 border-t border-white/15 grid grid-cols-3 gap-4 max-w-md">
                    <div>
                        <div class="font-mono text-2xl font-bold text-white tabular-nums">{{ $totalTrainings }}</div>
                        <div class="text-xs text-white/75">Jadwal Tersedia</div>
                    </div>
                    <div>
                        <div class="font-mono text-2xl font-bold text-white tabular-nums">{{ $openTrainings }}</div>
                        <div class="text-xs text-white/75">Pendaftaran Dibuka</div>
                    </div>
                    <div>
                        <div class="font-mono text-2xl font-bold text-white tabular-nums">3</div>
                        <div class="text-xs text-white/75">Fasilitas Utama</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden border border-white/20 shadow-2xl aspect-[4/3] bg-[#183152]">
                    <img src="{{ asset('images/hero-lab.jpg') }}" alt="Mahasiswa keperawatan melakukan praktik simulasi klinis di laboratorium" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- PELATIHAN & SERTIFIKASI TERDEKAT --}}
    <section class="py-12 lg:py-16" aria-labelledby="heading-pelatihan">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">workspace_premium</span>
                        Modul Utama
                    </span>
                    <h2 id="heading-pelatihan" class="mt-1 font-heading text-2xl sm:text-3xl font-bold text-navy">Jadwal Pelatihan &amp; Sertifikasi Terdekat</h2>
                    <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">Program peningkatan kompetensi klinis, workshop, dan sertifikasi pilihan bagi mahasiswa maupun tenaga keperawatan.</p>
                </div>
                <a href="{{ route('trainings.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition self-start md:self-auto whitespace-nowrap">
                    Semua Jadwal
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredTrainings as $training)
                    <x-training-card :training="$training" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- SAMBUTAN PIMPINAN (BAGIAN DARI BERANDA) --}}
    <section class="py-12 lg:py-16 bg-surface-low border-y border-slate-200" aria-labelledby="heading-sambutan">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-slate-200 shadow-sm aspect-[4/5] max-h-[420px] w-full bg-slate-100">
                    <img src="{{ asset('images/director-portrait.jpg') }}" alt="Foto placeholder pimpinan [Nama Resmi Akademi Keperawatan]" class="w-full h-full object-cover object-top" loading="lazy">
                </div>
            </div>
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">record_voice_over</span>
                    Sambutan Pimpinan
                </span>
                <h2 id="heading-sambutan" class="mt-2 font-heading text-2xl sm:text-3xl font-bold text-navy">Komitmen Mutu Pendidikan &amp; Kompetensi Keperawatan</h2>
                <p class="mt-4 text-slate-600 leading-relaxed">
                    “Puji syukur kami panjatkan atas terselenggaranya portal informasi digital <strong class="text-navy">[Nama Resmi Akademi Keperawatan]</strong>. Portal ini hadir untuk mempermudah akses informasi akademik, kegiatan kampus, serta layanan terpusat jadwal pelatihan dan sertifikasi bagi seluruh civitas akademika dan tenaga kesehatan.”
                </p>
                <p class="mt-3 text-slate-600 leading-relaxed">
                    “Kami berkomitmen mendukung pengembangan kompetensi berkelanjutan melalui pembelajaran teori yang kuat, simulasi klinis yang terarah, dan pelayanan informasi yang akurat serta transparan.”
                </p>
                <div class="mt-5 pt-4 border-t border-slate-200">
                    <div class="font-heading font-bold text-navy">[Nama Direktur Akademi Placeholder]</div>
                    <div class="text-sm text-slate-500">Direktur — [Nama Resmi Akademi Keperawatan]</div>
                </div>
            </div>
        </div>
    </section>

    {{-- VISI & MISI (BAGIAN DARI BERANDA) --}}
    <section class="py-12 lg:py-16" aria-labelledby="heading-vm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">flag</span>
                    Arah Institusi
                </span>
                <h2 id="heading-vm" class="mt-1 font-heading text-2xl sm:text-3xl font-bold text-navy">Visi &amp; Misi Akademi</h2>
                <p class="mt-2 text-sm text-slate-600">Teks berikut merupakan placeholder yang dapat diperbarui sesuai dokumen resmi institusi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-navy text-white rounded-xl p-6 shadow-sm">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold mb-4">Visi</span>
                    <h3 class="font-heading text-xl font-bold text-white mb-3">Menjadi Institusi Pendidikan Keperawatan yang Unggul dan Terpercaya</h3>
                    <p class="text-white/85 leading-relaxed text-sm sm:text-base">
                        “[Rumusan visi resmi Akademi Keperawatan akan ditempatkan di sini — berfokus pada penyelenggaraan pendidikan vokasi keperawatan, etika klinis, dan pengembangan kompetensi berkelanjutan.]”
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-bold mb-3">Misi</span>
                    <h3 class="font-heading text-xl font-bold text-navy mb-4">Pilar Penyelenggaraan Akademik</h3>
                    <ul class="space-y-3 text-sm sm:text-base text-slate-600">
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-teal mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span>Menyelenggarakan pendidikan keperawatan yang terstruktur sesuai standar kurikulum nasional.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-teal mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span>Menyediakan pelatihan klinis dan sertifikasi kompetensi yang relevan dengan kebutuhan pelayanan kesehatan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-teal mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span>Mendorong kegiatan pengabdian masyarakat dan kolaborasi praktik klinik berkelanjutan.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- PROGRAM STUDI RINGKAS --}}
    <section class="py-12 lg:py-16 bg-surface-low border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">school</span>
                        Akademik
                    </span>
                    <h2 class="mt-1 font-heading text-2xl sm:text-3xl font-bold text-navy">Program Studi</h2>
                </div>
                <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition self-start md:self-auto">
                    Detail Program Studi
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <div class="w-11 h-11 rounded-lg bg-teal-soft text-teal-dark flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined" aria-hidden="true">medical_services</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-navy">Diploma III (D3) Keperawatan</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">Pendidikan vokasi keperawatan selama 6 semester dengan penekanan pada teori dasar, praktikum laboratorium simulasi, dan praktik klinik terarah.</p>
                    <a href="{{ route('programs.index') }}" class="mt-4 inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 text-navy text-xs font-bold hover:bg-slate-50 transition">Pelajari Program</a>
                </article>
                <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <div class="w-11 h-11 rounded-lg bg-teal-soft text-teal-dark flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-navy">Program Sertifikasi Kompetensi Klinis</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">Pelatihan keterampilan khusus seperti BTCLS, perawatan luka modern, keperawatan kritis, dan keselamatan pasien secara terjadwal.</p>
                    <a href="{{ route('trainings.index') }}" class="mt-4 inline-flex items-center px-3.5 py-2 rounded-lg bg-teal text-white text-xs font-bold hover:bg-teal-dark transition">Lihat Jadwal Pelatihan</a>
                </article>
            </div>
        </div>
    </section>

    {{-- FASILITAS --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">domain</span>
                        Sarana &amp; Prasarana
                    </span>
                    <h2 class="mt-1 font-heading text-2xl sm:text-3xl font-bold text-navy">Fasilitas Pendidikan &amp; Praktik</h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition self-start md:self-auto">
                    Semua Fasilitas
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                        <img src="{{ asset('images/facility-lab.jpg') }}" alt="Laboratorium Keperawatan Terpadu" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <div class="p-5">
                        <h3 class="font-heading text-lg font-bold text-navy">Laboratorium Keperawatan Terpadu</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">Ruang praktikum untuk simulasi tindakan keperawatan dasar, medikal bedah, kegawatdaruratan, dan perawatan luka.</p>
                    </div>
                </article>
                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                        <img src="{{ asset('images/facility-library.jpg') }}" alt="Perpustakaan dan E-Journal" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <div class="p-5">
                        <h3 class="font-heading text-lg font-bold text-navy">Perpustakaan &amp; Akses E-Journal</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">Ruang baca tenang dengan koleksi referensi ilmu keperawatan cetak dan akses literatur digital.</p>
                    </div>
                </article>
                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                        <img src="{{ asset('images/facility-classroom.jpg') }}" alt="Ruang Kelas dan CBT Center" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <div class="p-5">
                        <h3 class="font-heading text-lg font-bold text-navy">Ruang Kelas &amp; CBT Center</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">Ruang pembelajaran kondusif serta ruang ujian berbasis komputer untuk simulasi evaluasi kompetensi.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- BERITA TERBARU --}}
    <section class="py-12 lg:py-16 bg-surface-low border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">newspaper</span>
                        Kabar Kampus
                    </span>
                    <h2 class="mt-1 font-heading text-2xl sm:text-3xl font-bold text-navy">Berita Terbaru</h2>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition self-start md:self-auto">
                    Semua Berita
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($latestNews as $news)
                    <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm flex flex-col hover:border-teal-accent hover:shadow-md transition">
                        <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-slate-100/95 text-slate-700 text-xs font-bold">{{ $news->category }}</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col gap-2">
                            <div class="font-mono text-xs text-slate-500">{{ optional($news->published_at)->translatedFormat('d F Y') ?? '-' }}</div>
                            <h3 class="font-heading text-base font-bold text-navy leading-snug">{{ $news->title }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $news->summary }}</p>
                        </div>
                        <div class="px-5 py-3.5 border-t border-slate-100 bg-surface-low flex items-center justify-between">
                            <span class="text-xs text-slate-500">Berita Akademik</span>
                            <a href="{{ route('news.index') }}" class="text-xs font-bold text-navy hover:text-teal transition">Baca Selengkapnya →</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PENGUMUMAN TERBARU --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-teal">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">campaign</span>
                        Papan Informasi
                    </span>
                    <h2 class="mt-1 font-heading text-2xl sm:text-3xl font-bold text-navy">Pengumuman Terbaru</h2>
                </div>
                <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50 transition self-start md:self-auto">
                    Semua Pengumuman
                </a>
            </div>
            <div class="space-y-3">
                @foreach ($latestAnnouncements as $ann)
                    <article class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:border-teal-accent transition">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                @if ($ann->priority === 'penting')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                        Penting
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-bold">Informasi</span>
                                @endif
                                <span class="font-mono text-xs text-slate-500">{{ optional($ann->published_at)->translatedFormat('d F Y') ?? '-' }}</span>
                            </div>
                            <h3 class="font-heading text-base font-bold text-navy">{{ $ann->title }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $ann->excerpt }}</p>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-300 text-navy text-xs font-bold hover:bg-slate-50 transition shrink-0">
                            Lihat Detail
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
