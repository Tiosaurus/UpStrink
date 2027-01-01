@extends('layouts.app')

@section('title', 'Portal User — Upstrink')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-6">
        <div class="rounded-2xl bg-gradient-to-r from-upstrink-900 to-upstrink-700 text-white p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-bold uppercase tracking-wider text-lime-300">
                        Role: {{ auth()->user()->role }}
                    </span>
                    <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold">
                        Halo, {{ auth()->user()->name }}
                    </h1>
                    <p class="mt-1 text-sm text-emerald-100">
                        Selamat datang di Portal Warga Upstrink. Kelola setoran limbah dan pantau saldo poin Anda.
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/20 px-6 py-4 shrink-0">
                    <span class="block text-xs font-semibold uppercase tracking-wider text-emerald-200">Saldo Poin Aktif</span>
                    <span class="mt-1 block text-3xl font-extrabold text-lime-300">
                        {{ number_format(auth()->user()->poin, 0, ',', '.') }}
                        <span class="text-base font-bold text-white">Poin</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-upstrink-900">Status Modul Portal User</h2>
            <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                Halaman ini adalah dasbor sementara untuk memverifikasi alur autentikasi &amp; proteksi role (<strong>FC-2</strong>).
                Fitur <strong>Setor Limbah (FC-3)</strong> serta <strong>Katalog &amp; Tukar Poin (FC-7)</strong> akan aktif otomatis setelah branch modul tersebut di-merge.
            </p>

            <div class="mt-5 flex flex-wrap gap-3">
                @if (Route::has('user.setoran.index'))
                    <a href="{{ route('user.setoran.index') }}"
                       class="px-4 py-2.5 rounded-xl bg-upstrink-700 text-white text-sm font-semibold hover:bg-upstrink-800 transition-colors">
                        Buka Setoran Limbah
                    </a>
                @endif

                @if (Route::has('user.katalog.index'))
                    <a href="{{ route('user.katalog.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-upstrink-700 text-upstrink-800 text-sm font-semibold hover:bg-upstrink-50 transition-colors">
                        Buka Katalog &amp; Tukar Poin
                    </a>
                @endif

                <a href="{{ route('home') }}"
                   class="px-4 py-2.5 rounded-xl border border-emerald-200 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors">
                    Kembali ke Landing Page
                </a>
            </div>
        </div>
    </section>
@endsection
