<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Akademi Keperawatan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Montserrat:wght@600;700&family=Spline+Sans+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          navy: '#0F294A',
          'navy-dark': '#0A1D36',
          'navy-soft': '#EBF1FF',
          tertiary: '#30476A',
          teal: '#006A61',
          'teal-accent': '#0D9488',
          'teal-soft': '#CCFBF1',
          'teal-dark': '#005049',
          'surface-low': '#F8FAFC',
          'surface-mid': '#F1F5F9',
        },
        fontFamily: {
          heading: ['Montserrat', 'system-ui', 'sans-serif'],
          body: ['Lato', 'system-ui', 'sans-serif'],
          mono: ['"Spline Sans Mono"', 'ui-monospace', 'monospace'],
        }
      }
    }
  }
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<style>
  body { font-family: 'Lato', system-ui, sans-serif; color: #0B1C30; background: #FFFFFF; }
  h1, h2, h3, h4, h5, h6 { font-family: 'Montserrat', system-ui, sans-serif; }
  .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; font-size: 20px; line-height: 1; vertical-align: middle; user-select: none; }
  [x-cloak] { display: none !important; }
</style>
</head>
<body class="min-h-screen flex flex-col bg-white text-[#0B1C30]">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-0 focus:left-0 focus:z-50 focus:bg-navy focus:text-white focus:px-4 focus:py-2 focus:font-bold">Lewati ke konten utama</a>
    <x-navbar />
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>
    <x-footer />
</body>
</html>
