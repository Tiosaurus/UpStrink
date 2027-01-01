@extends('layouts.app')

@section('title', '403 Akses Ditolak — Upstrink')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="max-w-lg mx-auto rounded-2xl bg-white border border-emerald-100 shadow-sm p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 border border-rose-100 mb-5">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zm9.303-3.376c.866 1.5-.217 3.374-1.948 3.374H4.645c-1.73 0-2.813-1.874-1.948-3.374L10.052 3.378c.866-1.5 3.032-1.5 3.898 0l7.353 12.748z" />
                </svg>
            </div>

            <span class="inline-block px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-extrabold tracking-wider uppercase">
                403 Forbidden
            </span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-upstrink-900">
                Akses Halaman Ditolak
            </h1>
            <p class="mt-2.5 text-sm sm:text-base text-slate-600 leading-relaxed">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin peran (role) yang sesuai untuk membuka halaman ini.' }}
            </p>

            {{-- Tombol kembali aman sesuai status login & role agar tidak memicu loop 403 --}}
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @auth
                    @if (auth()->user()->isAdmin() && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-5 py-2.5 rounded-xl bg-upstrink-700 hover:bg-upstrink-800 text-white text-sm font-bold shadow-sm transition-colors">
                            Kembali ke Dasbor Admin
                        </a>
                    @elseif (! auth()->user()->isAdmin() && Route::has('user.dashboard'))
                        <a href="{{ route('user.dashboard') }}"
                           class="px-5 py-2.5 rounded-xl bg-upstrink-700 hover:bg-upstrink-800 text-white text-sm font-bold shadow-sm transition-colors">
                            Kembali ke Portal User
                        </a>
                    @endif
                @endauth

                <a href="{{ route('home') }}"
                   class="px-5 py-2.5 rounded-xl border border-emerald-200 text-upstrink-800 hover:bg-upstrink-50 text-sm font-semibold transition-colors">
                    Ke Beranda Publik
                </a>
            </div>
        </div>
    </section>
@endsection
