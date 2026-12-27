
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin — Portal Akademi Keperawatan Andalas')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Montserrat:wght@600;700&family=Spline+Sans+Mono:wght@500;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Lato', system-ui, sans-serif;
            color: #0B1C30;
            background: #FFFFFF;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', system-ui, sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
            font-size: 20px;
            line-height: 1;
            vertical-align: middle;
            user-select: none;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body
    class="bg-surface-low text-[#0B1C30]"
    x-data="{ sidebarOpen: false }"
    @keydown.escape.window="sidebarOpen = false"
>
    <div class="min-h-screen flex">

        <!-- Overlay Sidebar Mobile -->
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
        ></div>

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-navy text-white/85 flex flex-col shrink-0 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen"
            aria-label="Menu navigasi admin"
        >
            <!-- Logo dan Identitas -->
            <div class="p-5 border-b border-white/15 flex items-center gap-3">
                <span class="w-10 h-10 rounded-lg bg-teal-accent text-white flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">
                        local_hospital
                    </span>
                </span>

                <div class="min-w-0">
                    <div class="font-heading font-bold text-sm text-white truncate">
                        Panel Admin
                    </div>

                    <div class="text-xs text-white/70 truncate">
                        Akademi Keperawatan Andalas
                    </div>
                </div>
            </div>

            <!-- Navigasi -->
            <nav class="p-3 flex-1 overflow-y-auto space-y-1">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">
                        dashboard
                    </span>
                    Dashboard
                </a>

                <a
                    href="{{ route('admin.trainings.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.trainings.*') ? 'bg-teal text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">
                        clinical_notes
                    </span>
                    Data Pelatihan
                </a>

                <a
                    href="{{ route('admin.schedules.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.schedules.*') ? 'bg-teal text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">
                        calendar_month
                    </span>
                    Jadwal Pelatihan
                </a>

                <a
                    href="{{ route('admin.registrations.index') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.registrations.*') ? 'bg-teal text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">
                        how_to_reg
                    </span>
                    Pendaftaran Peserta
                </a>

            </nav>

            <!-- Footer Sidebar -->
            <div class="p-4 border-t border-white/15">
                <a
                    href="{{ route('home') }}"
                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold text-white/85 hover:bg-white/10 hover:text-white transition"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">
                        open_in_new
                    </span>
                    Lihat Website Publik
                </a>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 min-w-0 flex flex-col">

            <!-- Header -->
            <header class="h-[72px] bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-30">

                <div class="flex items-center gap-3 min-w-0">

                    <!-- Tombol Sidebar Mobile -->
                    <button
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-300 bg-white text-navy"
                        aria-label="Buka sidebar"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">
                            menu
                        </span>
                    </button>

                    <h1 class="text-base sm:text-lg font-bold text-navy truncate">
                        @yield('page_title', 'Dashboard Admin')
                    </h1>

                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @yield('topbar_actions')
                </div>

            </header>

            <!-- Isi Halaman -->
            <main class="p-4 sm:p-6 lg:p-8 flex-1">
                <x-flash-message />
                @yield('content')
            </main>

        </div>
    </div>
</body>
</html>