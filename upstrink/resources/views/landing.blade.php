@extends('layouts.app')

@section('title', 'Upstrink — Bank Sampah & Kebun Digital (Ekonomi Sirkular)')

@section('content')
    {{-- 1. HERO UPSTRINK, STATISTIK DAMPAK & CTA ADAPTIF --}}
    <section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-upstrink-900 via-upstrink-800 to-emerald-700 text-white">
        <div class="absolute inset-0 opacity-15 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-emerald-300 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-lime-300 blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/20 text-xs font-semibold tracking-wide text-emerald-100">
                        <span class="w-2 h-2 rounded-full bg-lime-300"></span>
                        Ekonomi Sirkular • Hulu ke Hilir
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight">
                        Ubah Limbah Organik Menjadi
                        <span class="text-lime-300">Kompos &amp; Hasil Kebun Segar</span>
                    </h1>

                    <p class="text-base sm:text-lg text-emerald-100/95 max-w-2xl leading-relaxed">
                        Setorkan sampah organik Anda ke drop point mitra Upstrink, kumpulkan poin dari timbangan terverifikasi
                        (<strong class="text-white">1 kg = 10 poin</strong>), lalu tukarkan dengan pupuk kompos kemasan, bibit tanaman, dan sayur segar.
                    </p>

                    {{-- Tombol CTA adaptif berbasis @guest / @auth dan role, dibungkus Route::has agar aman lintas branch --}}
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @guest
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-lime-300 text-upstrink-900 font-bold text-sm sm:text-base hover:bg-lime-200 shadow-lg shadow-emerald-950/25 transition-colors">
                                    Mulai Setor &amp; Daftar
                                </a>
                            @elseif (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-lime-300 text-upstrink-900 font-bold text-sm sm:text-base hover:bg-lime-200 shadow-lg shadow-emerald-950/25 transition-colors">
                                    Mulai Setor
                                </a>
                            @else
                                <a href="#cara-kerja"
                                   class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-lime-300 text-upstrink-900 font-bold text-sm sm:text-base hover:bg-lime-200 shadow-lg shadow-emerald-950/25 transition-colors">
                                    Pelajari Cara Kerja
                                </a>
                            @endif

                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white/10 border border-white/25 text-white font-semibold text-sm sm:text-base hover:bg-white/20 transition-colors">
                                    Masuk Akun
                                </a>
                            @endif

                            <a href="#katalog-pratinjau"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-xl text-emerald-100 hover:text-white font-semibold text-sm sm:text-base underline underline-offset-4">
                                Lihat Katalog
                            </a>
                        @endguest

                        @auth
                            @if (auth()->user()->isAdmin())
                                @if (Route::has('admin.setoran.index'))
                                    <a href="{{ route('admin.setoran.index') }}"
                                       class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-lime-300 text-upstrink-900 font-bold text-sm sm:text-base hover:bg-lime-200 shadow-lg transition-colors">
                                        Kelola Setoran Masuk
                                    </a>
                                @endif
                                @if (Route::has('admin.kompos.index'))
                                    <a href="{{ route('admin.kompos.index') }}"
                                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white/10 border border-white/25 text-white font-semibold text-sm sm:text-base hover:bg-white/20 transition-colors">
                                        Gudang Kompos
                                    </a>
                                @endif
                                @if (Route::has('admin.katalog.index'))
                                    <a href="{{ route('admin.katalog.index') }}"
                                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white/10 border border-white/25 text-white font-semibold text-sm sm:text-base hover:bg-white/20 transition-colors">
                                        Kelola Katalog
                                    </a>
                                @endif
                            @else
                                @if (Route::has('user.setoran.create'))
                                    <a href="{{ route('user.setoran.create') }}"
                                       class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-lime-300 text-upstrink-900 font-bold text-sm sm:text-base hover:bg-lime-200 shadow-lg transition-colors">
                                        Setor Limbah Sekarang
                                    </a>
                                @elseif (Route::has('user.setoran.index'))
                                    <a href="{{ route('user.setoran.index') }}"
                                       class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-lime-300 text-upstrink-900 font-bold text-sm sm:text-base hover:bg-lime-200 shadow-lg transition-colors">
                                        Setor Limbah Sekarang
                                    </a>
                                @endif

                                @if (Route::has('user.katalog.index'))
                                    <a href="{{ route('user.katalog.index') }}"
                                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white/10 border border-white/25 text-white font-semibold text-sm sm:text-base hover:bg-white/20 transition-colors">
                                        Katalog &amp; Tukar Poin
                                    </a>
                                @endif
                            @endif
                        @endauth
                    </div>
                </div>

                {{-- Kartu Statistik Dampak Publik (Read-Only, satuan kg terpisah dari pcs) --}}
                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                    <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/20 p-6 shadow-xl">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200">
                                    Sampah Organik Terverifikasi
                                </p>
                                <p class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">
                                    {{ number_format($totalSampahKg, 2, ',', '.') }}
                                    <span class="text-lg font-bold text-lime-300">kg</span>
                                </p>
                                <p class="mt-1.5 text-xs text-emerald-100/85">
                                    Akumulasi berat timbangan fisik setoran berstatus Diverifikasi.
                                </p>
                            </div>
                            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-lime-300/20 text-lime-300 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 4v8m4-8v8m4-8v8M5 6l1 14h12l1-14" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/20 p-6 shadow-xl">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200">
                                    Total Kompos Curah Dihasilkan
                                </p>
                                <p class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">
                                    {{ number_format($totalKomposKg, 2, ',', '.') }}
                                    <span class="text-lg font-bold text-lime-300">kg</span>
                                </p>
                                <p class="mt-1.5 text-xs text-emerald-100/85">
                                    Output produksi curah di Gudang Bahan Baku (terpisah dari stok kemasan <strong>pcs</strong>).
                                </p>
                            </div>
                            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-lime-300/20 text-lime-300 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CARA KERJA EKONOMI SIRKULAR (4 LANGKAH) --}}
    <section id="cara-kerja" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block px-3 py-1 rounded-full bg-upstrink-100 text-upstrink-800 text-xs font-bold uppercase tracking-wider">
                Cara Kerja
            </span>
            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-upstrink-900">
                4 Langkah Ekonomi Sirkular Upstrink
            </h2>
            <p class="mt-2 text-sm sm:text-base text-slate-600">
                Dari limbah dapur rumah tangga hingga kembali ke meja makan sebagai panen sehat dan pupuk alami.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <article class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-upstrink-700 text-white font-extrabold text-sm">01</span>
                    <span class="text-xs font-semibold text-upstrink-700 bg-upstrink-50 px-2.5 py-1 rounded-lg">Hulu</span>
                </div>
                <h3 class="text-lg font-bold text-upstrink-900">Setor Limbah Organik</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Warga mengajukan setoran limbah organik beserta foto bukti dan memilih drop point mitra pengumpulan terdekat.
                </p>
            </article>

            <article class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-upstrink-700 text-white font-extrabold text-sm">02</span>
                    <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-lg">1 kg = 10 Poin</span>
                </div>
                <h3 class="text-lg font-bold text-upstrink-900">Verifikasi &amp; Dapat Poin</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Admin menimbang berat fisik aktual di lokasi. Poin masuk otomatis sebesar <strong>berat asli &times; 10 poin</strong> setelah diverifikasi.
                </p>
            </article>

            <article class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-upstrink-700 text-white font-extrabold text-sm">03</span>
                    <span class="text-xs font-semibold text-upstrink-700 bg-upstrink-50 px-2.5 py-1 rounded-lg">Gudang Curah (kg)</span>
                </div>
                <h3 class="text-lg font-bold text-upstrink-900">Produksi Kompos &amp; Kebun</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Sampah terverifikasi diolah menjadi kompos curah untuk kebun mitra serta sebagian dikemas resmi menjadi stok produk katalog.
                </p>
            </article>

            <article class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-upstrink-700 text-white font-extrabold text-sm">04</span>
                    <span class="text-xs font-semibold text-upstrink-700 bg-upstrink-50 px-2.5 py-1 rounded-lg">Hilir (pcs)</span>
                </div>
                <h3 class="text-lg font-bold text-upstrink-900">Tukar Poin Budidaya</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Setelah masuk ke akun, tukarkan poin Anda dengan kompos kemasan, bibit unggul, media tanam, atau paket sayur segar.
                </p>
            </article>
        </div>
    </section>

    {{-- 3. PRATINJAU KATALOG BUDIDAYA (READ-ONLY: TANPA TOMBOL BELI / TUKAR POIN) --}}
    <section id="katalog-pratinjau" class="bg-white border-y border-emerald-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-upstrink-100 text-upstrink-800 text-xs font-bold uppercase tracking-wider">
                        Pratinjau Katalog (Read-Only)
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-upstrink-900">
                        Produk Budidaya &amp; Kompos Kemasan
                    </h2>
                    <p class="mt-1.5 text-sm sm:text-base text-slate-600 max-w-2xl">
                        Stok di bawah ini ditampilkan dalam satuan unit kemasan (<strong>pcs</strong>). Penukaran poin tersedia setelah login sebagai User.
                    </p>
                </div>

                @auth
                    @if (!auth()->user()->isAdmin() && Route::has('user.katalog.index'))
                        <a href="{{ route('user.katalog.index') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-upstrink-700 text-white text-sm font-semibold hover:bg-upstrink-800 transition-colors shrink-0">
                            Buka Katalog Tukar Poin &rarr;
                        </a>
                    @endif
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-upstrink-700 text-upstrink-800 text-sm font-semibold hover:bg-upstrink-50 transition-colors shrink-0">
                            Masuk untuk Tukar Poin
                        </a>
                    @endif
                @endauth
            </div>

            @if ($katalogPratinjau->isEmpty())
                <div class="rounded-2xl border border-dashed border-emerald-200 bg-upstrink-50/50 p-10 text-center">
                    <div class="mx-auto w-12 h-12 rounded-2xl bg-upstrink-100 text-upstrink-700 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-upstrink-900">Katalog produk budidaya sedang disiapkan</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Admin Upstrink akan segera menampilkan stok kompos kemasan, bibit, dan hasil panen mitra di sini.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($katalogPratinjau as $produk)
                        <article class="group rounded-2xl bg-[#F7FAF7] border border-emerald-100 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
                            {{-- Foto Produk --}}
                            <div class="relative aspect-[16/10] bg-emerald-50 overflow-hidden">
                                @if ($produk->foto_produk && file_exists(public_path('storage/' . $produk->foto_produk)))
                                    <img src="{{ asset('storage/' . $produk->foto_produk) }}"
                                         alt="{{ $produk->nama_produk }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-emerald-700/70 bg-gradient-to-br from-emerald-50 to-lime-50 p-4">
                                        <svg class="w-10 h-10 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c4.97 0 9-4.03 9-9-4.5 0-8 2-9 6-1-4-4.5-6-9-6 0 4.97 4.03 9 9 9z" />
                                        </svg>
                                        <span class="text-xs font-semibold">{{ $produk->kategori }}</span>
                                    </div>
                                @endif

                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-upstrink-800 text-xs font-bold shadow-sm">
                                    {{ $produk->kategori }}
                                </span>

                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-xs font-bold shadow-sm {{ $produk->stok > 0 ? 'bg-upstrink-700 text-white' : 'bg-slate-700 text-white' }}">
                                    {{ $produk->stok > 0 ? 'Stok: ' . $produk->stok . ' pcs' : 'Habis (0 pcs)' }}
                                </span>
                            </div>

                            {{-- Detail Informasi Produk (Read-Only) --}}
                            <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-bold text-upstrink-900 leading-snug">
                                        {{ $produk->nama_produk }}
                                    </h3>
                                    <p class="mt-2 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                        {{ $produk->deskripsi }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-emerald-100 flex items-center justify-between gap-3">
                                    <div>
                                        <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nilai Tukar</span>
                                        <span class="text-base font-extrabold text-amber-600">
                                            {{ number_format($produk->harga_poin, 0, ',', '.') }} Poin
                                        </span>
                                    </div>

                                    @if ($produk->sumber_mitra)
                                        <div class="text-right">
                                            <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sumber</span>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-100/80 text-upstrink-900 text-xs font-semibold">
                                                {{ $produk->sumber_mitra }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 4. MITRA KAMI (4 KATEGORI MANDIRI OFFLINE, TANPA AKUN/LOGIN MITRA) --}}
    <section id="mitra-kami" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-3xl mb-10">
            <span class="inline-block px-3 py-1 rounded-full bg-upstrink-100 text-upstrink-800 text-xs font-bold uppercase tracking-wider">
                Jejaring Lapangan Offline
            </span>
            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-upstrink-900">
                Mitra Kami dalam 4 Kategori Mandiri
            </h2>
            <p class="mt-2 text-sm sm:text-base text-slate-600">
                Seluruh mitra beroperasi secara offline di lapangan dan dikelola terpusat oleh Admin Upstrink untuk menjamin kualitas pengumpulan, kompos, pembibitan, hingga logistik.
            </p>
        </div>

        @php
            $categoryMeta = [
                'Pengumpulan' => [
                    'badge' => 'bg-emerald-100 text-upstrink-800',
                    'subtitle' => 'Titik drop point & layanan pengumpulan limbah organik warga.',
                ],
                'Budidaya' => [
                    'badge' => 'bg-lime-100 text-lime-900',
                    'subtitle' => 'Kebun mitra pemakai kompos curah & pemasok sayur segar.',
                ],
                'Benih' => [
                    'badge' => 'bg-amber-100 text-amber-800',
                    'subtitle' => 'Sentra pembibitan tanaman unggul & media tanam organik.',
                ],
                'Lainnya' => [
                    'badge' => 'bg-slate-200 text-slate-800',
                    'subtitle' => 'Pendukung kemasan ramah lingkungan & logistik operasional.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach (['Pengumpulan', 'Budidaya', 'Benih', 'Lainnya'] as $categoryName)
                @php
                    $items = $mitraCategories[$categoryName] ?? [];
                    $meta = $categoryMeta[$categoryName];
                @endphp

                <div class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm flex flex-col">
                    <div class="flex items-start justify-between gap-3 pb-4 border-b border-emerald-100">
                        <div>
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-bold {{ $meta['badge'] }}">
                                Kategori {{ $categoryName }}
                            </span>
                            <p class="mt-2 text-sm text-slate-600">{{ $meta['subtitle'] }}</p>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 shrink-0">
                            {{ count($items) }} Mitra
                        </span>
                    </div>

                    @if (empty($items))
                        <div class="py-8 text-center text-sm text-slate-500">
                            Kategori <strong>{{ $categoryName }}</strong> belum memiliki mitra aktif.
                        </div>
                    @else
                        <ul class="divide-y divide-emerald-50 mt-2">
                            @foreach ($items as $mitra)
                                <li class="py-4 first:pt-3 last:pb-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="text-base font-bold text-upstrink-900">
                                                {{ $mitra['nama'] ?? '-' }}
                                            </h3>
                                            <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                                                {{ $mitra['deskripsi'] ?? '' }}
                                            </p>
                                        </div>
                                        @if (!empty($mitra['aktif']))
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-upstrink-50 text-upstrink-800 text-[11px] font-semibold shrink-0">
                                                <span class="w-1.5 h-1.5 rounded-full bg-upstrink-600"></span>
                                                Aktif (Offline)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold shrink-0">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-2.5 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                                        @if (!empty($mitra['lokasi']))
                                            <span><strong class="text-slate-700">Lokasi:</strong> {{ $mitra['lokasi'] }}</span>
                                        @endif
                                        @if (!empty($mitra['peran']))
                                            <span><strong class="text-slate-700">Peran:</strong> {{ $mitra['peran'] }}</span>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endsection
