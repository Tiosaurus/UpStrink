<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Upstrink — Bank Sampah & Kebun Digital')</title>

    <!-- Google Fonts: Plus Jakarta Sans (dikunci sebagai font standar aplikasi) -->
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
<body class="bg-[#F7FAF7] text-slate-800 font-sans antialiased min-h-screen flex flex-col selection:bg-upstrink-200 selection:text-upstrink-900">
    <!-- Navbar Utama -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-emerald-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Logo & Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-upstrink-700 text-white shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c4.97 0 9-4.03 9-9-4.5 0-8 2-9 6-1-4-4.5-6-9-6 0 4.97 4.03 9 9 9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12V3m0 0l3 3m-3-3L9 6" />
                        </svg>
                    </span>
                    <div class="leading-tight">
                        <span class="block text-lg font-extrabold tracking-tight text-upstrink-900">Upstrink</span>
                        <span class="hidden sm:block text-[11px] font-medium text-emerald-700">Bank Sampah &amp; Kebun Digital</span>
                    </div>
                </a>

                <!-- Navigasi Desktop -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}#beranda" class="hover:text-upstrink-700 transition-colors">Beranda</a>
                    <a href="{{ route('home') }}#cara-kerja" class="hover:text-upstrink-700 transition-colors">Cara Kerja</a>
                    <a href="{{ route('home') }}#katalog-pratinjau" class="hover:text-upstrink-700 transition-colors">Katalog</a>
                    <a href="{{ route('home') }}#mitra-kami" class="hover:text-upstrink-700 transition-colors">Mitra Kami</a>
                </nav>

                <!-- Tombol Autentikasi / Navigasi Role (aman dengan Route::has sebelum feat/auth di-merge) -->
                <div class="flex items-center gap-2.5">
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold text-upstrink-800 hover:bg-upstrink-50 transition-colors">
                                Masuk
                            </a>
                        @endif

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 rounded-lg text-sm font-semibold bg-upstrink-700 text-white hover:bg-upstrink-800 shadow-sm transition-colors">
                                Daftar
                            </a>
                        @endif
                    @endguest

                    @auth
                        @if (auth()->user()->isAdmin())
                            @if (Route::has('admin.setoran.index'))
                                <a href="{{ route('admin.setoran.index') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-upstrink-700 text-white hover:bg-upstrink-800 shadow-sm transition-colors">
                                    Dasbor Admin
                                </a>
                            @elseif (Route::has('admin.dashboard'))
                                <a href="{{ route('admin.dashboard') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-upstrink-700 text-white hover:bg-upstrink-800 shadow-sm transition-colors">
                                    Dasbor Admin
                                </a>
                            @endif
                        @else
                            @if (Route::has('user.dashboard'))
                                <a href="{{ route('user.dashboard') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-upstrink-700 text-white hover:bg-upstrink-800 shadow-sm transition-colors">
                                    Portal User
                                </a>
                            @elseif (Route::has('user.setoran.index'))
                                <a href="{{ route('user.setoran.index') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-upstrink-700 text-white hover:bg-upstrink-800 shadow-sm transition-colors">
                                    Portal User
                                </a>
                            @endif
                        @endif

                        @if (Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit"
                                        class="px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition-colors">
                                    Keluar
                                </button>
                            </form>
                        @endif
                    @endauth

                    <!-- Tombol Menu Mobile -->
                    <button type="button"
                            id="mobile-menu-toggle"
                            aria-expanded="false"
                            aria-controls="mobile-nav-menu"
                            class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-upstrink-800 hover:bg-upstrink-50 transition-colors"
                            aria-label="Buka menu navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Menu Mobile Dropdown -->
            <div id="mobile-nav-menu" class="hidden md:hidden pb-4 pt-2 border-t border-emerald-100">
                <nav class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                    <a href="{{ route('home') }}#beranda" class="px-3 py-2 rounded-lg hover:bg-upstrink-50 hover:text-upstrink-800">Beranda</a>
                    <a href="{{ route('home') }}#cara-kerja" class="px-3 py-2 rounded-lg hover:bg-upstrink-50 hover:text-upstrink-800">Cara Kerja</a>
                    <a href="{{ route('home') }}#katalog-pratinjau" class="px-3 py-2 rounded-lg hover:bg-upstrink-50 hover:text-upstrink-800">Katalog</a>
                    <a href="{{ route('home') }}#mitra-kami" class="px-3 py-2 rounded-lg hover:bg-upstrink-50 hover:text-upstrink-800">Mitra Kami</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Utama -->
    <footer class="bg-upstrink-900 text-emerald-100 mt-16 border-t border-upstrink-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-upstrink-700 text-white font-bold">U</span>
                        <span class="text-lg font-extrabold text-white">Upstrink</span>
                    </div>
                    <p class="text-sm text-emerald-200/90 leading-relaxed">
                        Platform Bank Sampah &amp; Kebun Digital yang mengubah limbah organik rumah tangga menjadi kompos curah dan produk budidaya bernilai guna.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-3">Navigasi</h3>
                    <ul class="space-y-2 text-sm text-emerald-200">
                        <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-white transition-colors">Cara Kerja Ekonomi Sirkular</a></li>
                        <li><a href="{{ route('home') }}#katalog-pratinjau" class="hover:text-white transition-colors">Pratinjau Katalog Budidaya</a></li>
                        <li><a href="{{ route('home') }}#mitra-kami" class="hover:text-white transition-colors">Mitra Kami (Offline)</a></li>
                        @guest
                            @if (Route::has('login'))
                                <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Akun User / Admin</a></li>
                            @endif
                            @if (Route::has('register'))
                                <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar Nasabah Baru</a></li>
                            @endif
                        @endguest
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-3">Kontak &amp; Drop Point</h3>
                    <ul class="space-y-2 text-sm text-emerald-200/90">
                        <li>Admin Upstrink: <span class="text-white font-medium">halo@upstrink.local</span></li>
                        <li>Jam Operasional: <span class="text-white font-medium">Senin – Sabtu, 08.00 – 16.00 WIB</span></li>
                        <li>Lokasi Utama: <span class="text-white font-medium">Pos RW 03 &amp; Bank Sampah Kampus</span></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-upstrink-800/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-emerald-300">
                <p>&copy; {{ date('Y') }} Upstrink — Ekonomi Sirkular Bank Sampah &amp; Kebun Digital.</p>
                <p>Aturan konversi terverifikasi: <span class="font-semibold text-white">1 kg = 10 poin</span></p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleButton = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-nav-menu');
            if (toggleButton && mobileMenu) {
                toggleButton.addEventListener('click', function () {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    toggleButton.setAttribute('aria-expanded', String(!isHidden));
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
