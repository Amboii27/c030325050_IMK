<footer class="bg-navy text-white/85 pt-12 pb-8 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-10 h-10 rounded-lg bg-teal-accent text-white flex items-center justify-center shrink-0" aria-hidden="true">
                        <span class="material-symbols-outlined">local_hospital</span>
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span class="font-heading font-bold text-sm text-white">[Nama Resmi Akademi Keperawatan]</span>
                        <span class="text-[11px] text-white/70">Modul Jadwal Pelatihan &amp; Sertifikasi</span>
                    </span>
                </div>
                <p class="text-sm leading-relaxed text-white/75">
                    Portal informasi akademik dan jadwal pelatihan keperawatan. Seluruh identitas resmi institusi menggunakan placeholder untuk keperluan UAS Praktik IMK 2026.
                </p>
            </div>

            <div>
                <h3 class="font-heading font-bold text-sm text-white mb-4">Navigasi</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white hover:underline">Beranda</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-white hover:underline">Program Studi</a></li>
                    <li><a href="{{ route('trainings.index') }}" class="hover:text-white hover:underline">Pelatihan &amp; Sertifikasi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-white hover:underline">Fasilitas</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-heading font-bold text-sm text-white mb-4">Informasi &amp; Portal</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('news.index') }}" class="hover:text-white hover:underline">Berita</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-white hover:underline">Pengumuman</a></li>
                    <li><a href="{{ route('developer') }}" class="hover:text-white hover:underline">Tentang Pengembang</a></li>
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-white hover:underline">Dashboard Admin</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-heading font-bold text-sm text-white mb-4">Kontak Kampus</h3>
                <ul class="space-y-2.5 text-sm">
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#6BD8CB] text-[18px] mt-0.5 shrink-0" aria-hidden="true">location_on</span>
                        <span>[Alamat Lengkap Kampus Placeholder]</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#6BD8CB] text-[18px] mt-0.5 shrink-0" aria-hidden="true">call</span>
                        <span>[Nomor Telepon Resmi Placeholder]</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#6BD8CB] text-[18px] mt-0.5 shrink-0" aria-hidden="true">mail</span>
                        <span>[email-resmi@placeholder.ac.id]</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#6BD8CB] text-[18px] mt-0.5 shrink-0" aria-hidden="true">schedule</span>
                        <span>[Jam Layanan Akademik Placeholder]</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-white/15 flex flex-col md:flex-row md:items-center md:justify-between gap-2 text-[13px] text-white/70">
            <span>&copy; {{ date('Y') }} [Nama Resmi Akademi Keperawatan]. Hak cipta dilindungi.</span>
            <span>Proyek UAS Praktik IMK — Sultan Auliya Rahman (C030325050)</span>
        </div>
    </div>
</footer>
