<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Akademi Keperawatan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-low flex items-center justify-center p-4">
    <main class="w-full max-w-md bg-white border border-slate-200 rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-navy text-white p-6 text-center">
            <span class="w-12 h-12 mx-auto mb-3 rounded-xl bg-teal-accent text-white flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">admin_panel_settings</span>
            </span>
            <h1 class="font-heading text-xl font-bold text-white">Login Panel Admin</h1>
            <p class="text-xs text-white/75 mt-1">[Nama Resmi Akademi Keperawatan]</p>
        </div>

        <div class="p-6 sm:p-8">
            <x-flash-message />

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-navy mb-1.5">Email Admin</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@example.test"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20"
                    >
                    @error('email')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-navy mb-1.5">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-teal-accent focus:ring-2 focus:ring-teal-accent/20"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal focus:ring-teal-accent">
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-600 hover:text-teal transition">
                    ← Kembali ke Portal Publik
                </a>
            </div>
        </div>
    </main>
</body>
</html>
