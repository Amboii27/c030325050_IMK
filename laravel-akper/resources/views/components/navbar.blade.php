@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'match' => 'home', 'icon' => 'home'],
        ['label' => 'Pelatihan & Sertifikasi', 'route' => 'trainings.index', 'match' => 'trainings.*', 'icon' => 'workspace_premium'],
        ['label' => 'Tentang Pengembang', 'route' => 'developer', 'match' => 'developer', 'icon' => 'person'],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
            <span class="w-10 h-10 rounded-lg bg-navy text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">local_hospital</span>
            </span>
            <span class="flex flex-col leading-tight min-w-0">
                <span class="font-heading font-bold text-sm text-navy truncate max-w-[280px]">Akademi Keperawatan Andalas</span>
                <span class="text-[11px] text-slate-500 whitespace-nowrap">Portal Pelatihan &amp; Sertifikasi</span>
            </span>
        </a>

        <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition {{ $active ? 'bg-navy-soft text-navy' : 'text-slate-600 hover:bg-slate-100 hover:text-navy' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                Dashboard Admin
            </a>
            <button type="button" @click="open = !open" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-300 bg-white text-navy" aria-label="Buka menu">
                <span class="material-symbols-outlined" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <nav x-show="open" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-5" aria-label="Navigasi mobile">
        <div class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold {{ $active ? 'bg-navy-soft text-navy' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('admin.dashboard') }}" class="mt-3 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-bold">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
            Dashboard Admin
        </a>
    </nav>
</header>
