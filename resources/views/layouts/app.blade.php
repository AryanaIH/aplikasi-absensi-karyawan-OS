<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Absen Karyawan')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100/80 pb-20 text-slate-800 antialiased transition-colors duration-200 dark:bg-slate-950 dark:text-slate-100 md:pb-0">
    {{-- Top Navigation Header --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 shadow-2xs backdrop-blur-md transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-2.5 px-4 py-3 sm:gap-3 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Logo Absen Karyawan"
                    class="h-10 w-10 shrink-0 object-contain drop-shadow-[0_1px_2px_rgba(15,23,42,0.12)] dark:drop-shadow-[0_1px_4px_rgba(255,255,255,0.14)] sm:h-11 sm:w-11">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="truncate text-sm font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-lg">
                            Absen Karyawan
                        </h1>
                        <span class="hidden rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-700 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700 sm:inline-block">
                            Surabaya &amp; Sidoarjo
                        </span>
                    </div>
                    <p class="truncate text-[11px] text-slate-500 dark:text-slate-400 sm:text-xs">
                        Kehadiran &amp; Rekap Penempatan Site
                    </p>
                </div>
            </div>

            {{-- Desktop Anchor Navigation --}}
            <nav class="segmented-group hidden md:flex" id="desktop-nav-group" aria-label="Navigasi Cepat">
                <span class="segmented-indicator bg-white shadow-xs ring-1 ring-slate-200/70 dark:bg-slate-700 dark:ring-slate-600/70" id="desktop-nav-indicator"></span>
                <a href="#panel-absensi" data-nav-target="panel-absensi"
                    class="desktop-nav-link segmented-btn rounded-lg px-3 py-1.5 text-xs font-bold text-indigo-700 dark:text-indigo-300">
                    Absen Harian
                </a>
                <a href="#riwayat-absensi" data-nav-target="riwayat-absensi"
                    class="desktop-nav-link segmented-btn rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
                    Riwayat &amp; Rekap
                </a>
                <a href="#data-karyawan" data-nav-target="data-karyawan"
                    class="desktop-nav-link segmented-btn rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
                    Data Karyawan
                </a>
            </nav>

            {{-- Theme Toggle + Live Clock --}}
            <div class="flex shrink-0 items-center gap-2">
                <button type="button" id="theme-toggle"
                    class="btn-motion flex h-10 cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 sm:px-3"
                    aria-label="Ubah tema tampilan" aria-pressed="false" title="Ganti Mode Terang / Gelap">
                    {{-- Icon Bulan (tampil saat mode terang) --}}
                    <svg id="theme-icon-moon" xmlns="http://www.w3.org/2000/svg" class="theme-icon h-4 w-4 text-slate-700 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    {{-- Icon Matahari (tampil saat mode gelap) --}}
                    <svg id="theme-icon-sun" xmlns="http://www.w3.org/2000/svg" class="theme-icon hidden h-4 w-4 text-amber-400 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span id="theme-label" class="hidden sm:inline">Gelap</span>
                </button>

                <div class="flex shrink-0 items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 dark:border-slate-700/80 dark:bg-slate-800/90 sm:gap-2.5 sm:px-3.5 sm:py-2">
                    <span class="relative flex h-2 w-2 shrink-0 sm:h-2.5 sm:w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500 sm:h-2.5 sm:w-2.5"></span>
                    </span>
                    <div class="text-right">
                        <div id="live-date" class="hidden text-[11px] font-medium text-slate-500 dark:text-slate-400 sm:block">
                            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                        </div>
                        <div class="flex items-baseline justify-end gap-1 font-mono text-xs font-bold tabular-nums text-slate-900 dark:text-slate-100 sm:text-sm">
                            <span id="live-clock">{{ \Carbon\Carbon::now()->format('H:i:s') }}</span>
                            <span class="font-sans text-[10px] font-bold text-slate-500 dark:text-slate-400 sm:text-[11px]">WIB</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-6 px-4 py-5 sm:px-6 sm:py-7 lg:px-8">
        @yield('content')
    </main>

    <footer class="mt-8 border-t border-slate-200 bg-white py-5 text-center text-xs text-slate-500 transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 sm:flex-row sm:px-6 lg:px-8">
            <span>Absen Karyawan &bull; Area Surabaya &amp; Sidoarjo</span>
            <span class="text-slate-400 dark:text-slate-500">Zona Waktu Server: Surabaya (WIB)</span>
        </div>
    </footer>

    {{-- Sticky Mobile Bottom Navigation --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 gap-1 border-t border-slate-200 bg-white/95 px-2 py-1.5 backdrop-blur-md transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900/95 md:hidden" aria-label="Navigasi Ponsel">
        <a href="#panel-absensi" class="btn-motion flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Absen</span>
        </a>
        <a href="#riwayat-absensi" class="btn-motion flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <span>Riwayat</span>
        </a>
        <a href="#data-karyawan" class="btn-motion flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Karyawan</span>
        </a>
    </nav>

    <script>
        (function () {
            const toggleBtn = document.getElementById('theme-toggle');
            const labelEl = document.getElementById('theme-label');

            function syncThemeUI() {
                const isDark = document.documentElement.classList.contains('dark');
                if (toggleBtn) toggleBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                if (labelEl) labelEl.textContent = isDark ? 'Terang' : 'Gelap';
            }

            syncThemeUI();

            toggleBtn?.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                try {
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                } catch (e) {}
                syncThemeUI();
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
