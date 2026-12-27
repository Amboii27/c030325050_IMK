<footer class="bg-navy text-white/85 pt-12 pb-8 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-10 h-10 rounded-lg bg-teal-accent text-white flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">local_hospital</span>
                    </span>
                    <div class="leading-tight">
                        <div class="font-heading font-bold text-sm text-white">Akademi Keperawatan Andalas</div>
                        <div class="text-[11px] text-white/70">Modul Jadwal Pelatihan &amp; Sertifikasi</div>
                    </div>
                </div>
                <p class="text-sm text-white/75 leading-relaxed">Portal informasi akademik dan jadwal pelatihan keperawatan. Portal resmi informasi akademik, jadwal pelatihan klinis, dan sertifikasi kompetensi keperawatan.</p>
            </div>
            <div>
                <h3 class="font-heading font-bold text-sm text-white mb-4">Navigasi Portal</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white hover:underline">Beranda</a></li>
                    <li><a href="{{ route('trainings.index') }}" class="hover:text-white hover:underline">Pelatihan &amp; Sertifikasi</a></li>
                    <li><a href="{{ route('developer') }}" class="hover:text-white hover:underline">Tentang Pengembang</a></li>
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-white hover:underline">Dashboard Admin</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-heading font-bold text-sm text-white mb-4">Kontak Kampus</h3>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[#6BD8CB] text-[18px] mt-0.5">location_on</span><span>Jl. Andalas Sehat No. 11, Kel. Padang Baru, Kota Padang</span></li>
                    <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[#6BD8CB] text-[18px] mt-0.5">call</span><span>(0751) 555-0194</span></li>
                    <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[#6BD8CB] text-[18px] mt-0.5">mail</span><span>info@akper-andalas.example.id</span></li>
                </ul>
            </div>
        </div>
        <div class="mt-10 pt-6 border-t border-white/15 flex flex-col md:flex-row md:items-center md:justify-between gap-2 text-xs text-white/70">
            <span>&copy; {{ date('Y') }} Akademi Keperawatan Andalas.</span>
            <span>Proyek UAS Praktik IMK — Sultan Auliya Rahman (C030325050)</span>
        </div>
    </div>
</footer>
