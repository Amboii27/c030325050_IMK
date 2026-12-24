<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin — Portal Akademi Keperawatan')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Montserrat:wght@600;700&family=Spline+Sans+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-low text-[#0B1C30]" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <div class="min-h-screen flex">

        {{-- Backdrop Mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-navy text-white/85 flex flex-col shrink-0 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen"
            aria-label="Menu navigasi admin"
        >
            <div class="p-5 border-b border-white/15 flex items-center gap-3">
                <span class="w-10 h-10 rounded-lg bg-teal-accent text-white flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="material-symbols-outlined">local_hospital</span>
                </span>
                <div class="min-w-0">
                    <div class="font-heading font-bold text-sm text-white truncate">Panel Admin</div>
                    <div class="text-xs text-white/70 truncate">[Nama Resmi Akper]</div>
                </div>
            </div>

            <nav class="p-3 flex-1 overflow-y-auto space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined" aria-hidden="true">dashboard</span>
                        Dashboard
                    </span>
                </a>

                <a href="{{ route('admin.trainings.index') }}" class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.trainings.*') ? 'bg-teal text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined" aria-hidden="true">clinical_notes</span>
                        Manajemen Pelatihan
                    </span>
                    @isset($trainingCount)
                        <span class="font-mono text-[11px] px-2 py-0.5 rounded-full bg-white/15 text-white">{{ $trainingCount }}</span>
                    @endisset
                </a>

                <a href="{{ route('news.index') }}" class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-white transition">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined" aria-hidden="true">newspaper</span>
                        Data Berita
                    </span>
                </a>

                <a href="{{ route('announcements.index') }}" class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-white transition">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
                        Data Pengumuman
                    </span>
                </a>

                <a href="{{ route('programs.index') }}" class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-white transition">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined" aria-hidden="true">school</span>
                        Program Studi
                    </span>
                </a>

                <a href="{{ route('facilities.index') }}" class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-white transition">
                    <span class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined" aria-hidden="true">domain</span>
                        Fasilitas
                    </span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/15">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold text-white/85 hover:bg-white/10 hover:text-white transition">
                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                    Lihat Website Publik
                </a>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-[72px] bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        :aria-expanded="sidebarOpen.toString()"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-300 bg-white text-navy hover:bg-slate-50"
                        aria-label="Buka sidebar admin"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-navy truncate">@yield('page_title', 'Dashboard Admin')</h1>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @yield('topbar_actions')
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div
        x-data="{ toasts: [] }"
        @portal-toast.window="const id = Date.now(); toasts.push({ id, ...$event.detail }); setTimeout(() => { toasts = toasts.filter(t => t.id !== id) }, 3200);"
        class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-[min(380px,calc(100vw-32px))]"
        aria-live="polite"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-transition
                :class="{
                    'bg-emerald-800': toast.type === 'success',
                    'bg-red-800': toast.type === 'error',
                    'bg-navy': toast.type !== 'success' && toast.type !== 'error'
                }"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white text-sm font-semibold shadow-lg"
            >
                <span class="material-symbols-outlined" aria-hidden="true" x-text="toast.type === 'success' ? 'check_circle' : (toast.type === 'error' ? 'error' : 'info')"></span>
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    @stack('scripts')
</body>
</html>
