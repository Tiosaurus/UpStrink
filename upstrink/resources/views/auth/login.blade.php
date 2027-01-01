@extends('layouts.app')

@section('title', 'Masuk — Upstrink')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="max-w-md mx-auto">
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 sm:p-8">
                <div class="text-center mb-6">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-upstrink-100 text-upstrink-700 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </span>
                    <h1 class="text-2xl font-extrabold text-upstrink-900">Masuk ke Upstrink</h1>
                    <p class="mt-1.5 text-sm text-slate-600">
                        Masuk sebagai User untuk setor limbah &amp; tukar poin, atau Admin pengelola.
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-upstrink-50 border border-upstrink-200 px-4 py-3 text-sm text-upstrink-800 font-medium" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@contoh.test"
                            class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-upstrink-600/30 focus:border-upstrink-700 {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-emerald-200 bg-white' }}"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password Anda"
                            class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-upstrink-600/30 focus:border-upstrink-700 {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-emerald-200 bg-white' }}"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-upstrink-700 hover:bg-upstrink-800 text-white font-bold text-sm shadow-sm transition-colors"
                    >
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-emerald-100 text-center space-y-2 text-sm">
                    @if (Route::has('register'))
                        <p class="text-slate-600">
                            Belum punya akun warga?
                            <a href="{{ route('register') }}" class="font-bold text-upstrink-700 hover:text-upstrink-900 underline underline-offset-4">
                                Daftar di sini
                            </a>
                        </p>
                    @endif
                    <p>
                        <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-upstrink-700">
                            &larr; Kembali ke Beranda
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
