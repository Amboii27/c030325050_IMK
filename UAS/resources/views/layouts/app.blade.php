<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Akademi Keperawatan')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi [Nama Resmi Akademi Keperawatan] — Modul Jadwal Pelatihan dan Sertifikasi.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Montserrat:wght@600;700&family=Spline+Sans+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-[#0B1C30]">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-0 focus:left-0 focus:z-50 focus:bg-navy focus:text-white focus:px-4 focus:py-2 focus:font-bold">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <x-footer />

    {{-- Toast Notification (Alpine.js) --}}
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
