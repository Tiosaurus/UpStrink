<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Upstrink — Bank Sampah & Kebun Digital')</title>

    <!-- Google Fonts: Plus Jakarta Sans (konsisten dengan layouts/app.blade.php) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN agar berjalan langsung tanpa Vite build/dev server -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        upstrink: {
                            50: '#F0FDF4',
                            100: '#DCFCE7',
                            200: '#BBF7D0',
                            500: '#22C55E',
                            600: '#16A34A',
                            700: '#15803D',
                            800: '#166534',
                            900: '#14532D',
                        },
                    },
                },
            },
        };
    </script>

    @stack('styles')
</head>
<body class="bg-[#F7FAF7] text-slate-800 font-sans antialiased min-h-screen flex flex-col lg:flex-row">
    <!-- Backdrop Drawer Mobile -->
    <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/50 lg:hidden" aria-hidden="true"></div>

    <!-- Sidebar Admin Responsif -->
    <aside id="admin-sidebar"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-upstrink-900 text-emerald-100 transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:shrink-0 transition-transform duration-200 ease-in-out flex flex-col">
        <div class="h-16 px-5 flex items-center justify-between border-b border-upstrink-800">
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : route('home') }}" class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-upstrink-700 text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c4.97 0 9-4.03 9-9-4.5 0-8 2-9 6-1-4-4.5-6-9-6 0 4.97 4.03 9 9 9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12V3m0 0l3 3m-3-3L9 6" />
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="block text-base font-extrabold text-white tracking-tight">Upstrink</span>
                    <span class="block text-[11px] font-semibold text-lime-300">Panel Admin</span>
                </div>
            </a>

            <button type="button"
                    id="admin-sidebar-close"
                    class="lg:hidden p-1.5 rounded-lg text-emerald-200 hover:bg-upstrink-800 hover:text-white"
                    aria-label="Tutup menu admin">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto text-sm font-medium">
            @if (Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-upstrink-700 text-white font-semibold shadow-sm' : 'text-emerald-100/90 hover:bg-upstrink-800 hover:text-white' }}">
                    <span>Dasbor Utama</span>
                </a>
            @endif

            {{-- Seluruh tautan modul admin Gelombang 2/3 dibungkus Route::has agar aman sebelum di-merge --}}
            @if (Route::has('admin.setoran.index'))
                <a href="{{ route('admin.setoran.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.setoran.*') ? 'bg-upstrink-700 text-white font-semibold shadow-sm' : 'text-emerald-100/90 hover:bg-upstrink-800 hover:text-white' }}">
                    <span>Verifikasi Setoran</span>
                </a>
            @endif

            @if (Route::has('admin.kompos.index'))
                <a href="{{ route('admin.kompos.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.kompos.*') ? 'bg-upstrink-700 text-white font-semibold shadow-sm' : 'text-emerald-100/90 hover:bg-upstrink-800 hover:text-white' }}">
                    <span>Gudang &amp; Kompos</span>
                </a>
            @endif

            @if (Route::has('admin.katalog.index'))
                <a href="{{ route('admin.katalog.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.katalog.*') ? 'bg-upstrink-700 text-white font-semibold shadow-sm' : 'text-emerald-100/90 hover:bg-upstrink-800 hover:text-white' }}">
                    <span>Katalog &amp; Mitra</span>
                </a>
            @endif

            @if (Route::has('admin.transaksi.index'))
                <a href="{{ route('admin.transaksi.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.transaksi.*') ? 'bg-upstrink-700 text-white font-semibold shadow-sm' : 'text-emerald-100/90 hover:bg-upstrink-800 hover:text-white' }}">
                    <span>Pesanan Tukar Poin</span>
                </a>
            @elseif (Route::has('admin.pesanan.index'))
                <a href="{{ route('admin.pesanan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.pesanan.*') ? 'bg-upstrink-700 text-white font-semibold shadow-sm' : 'text-emerald-100/90 hover:bg-upstrink-800 hover:text-white' }}">
                    <span>Pesanan Tukar Poin</span>
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-upstrink-800 space-y-2.5 text-sm">
            <a href="{{ route('home') }}"
               class="flex items-center justify-center w-full px-3.5 py-2 rounded-xl border border-upstrink-700 text-emerald-100 hover:bg-upstrink-800 hover:text-white font-semibold transition-colors">
                Lihat Landing Page
            </a>

            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full px-3.5 py-2 rounded-xl bg-white/10 hover:bg-rose-600/90 text-white font-semibold transition-colors">
                        Keluar
                    </button>
                </form>
            @endif
        </div>
    </aside>

    <!-- Area Konten Utama Admin -->
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-emerald-100 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        id="admin-sidebar-open"
                        aria-expanded="false"
                        aria-controls="admin-sidebar"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-upstrink-50 hover:text-upstrink-800"
                        aria-label="Buka menu samping admin">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold text-upstrink-900 truncate">
                    @yield('header-title', 'Dasbor Admin')
                </h1>
            </div>

            @auth
                <div class="flex items-center gap-2.5 shrink-0">
                    <span class="hidden sm:inline-block text-sm font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-upstrink-100 text-upstrink-800 text-xs font-bold uppercase">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            @endauth
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');

            function toggleSidebar(open) {
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                if (openBtn) {
                    openBtn.setAttribute('aria-expanded', String(open));
                }
            }

            if (openBtn) openBtn.addEventListener('click', function () { toggleSidebar(true); });
            if (closeBtn) closeBtn.addEventListener('click', function () { toggleSidebar(false); });
            if (backdrop) backdrop.addEventListener('click', function () { toggleSidebar(false); });
        });
    </script>

    @stack('scripts')
</body>
</html>
