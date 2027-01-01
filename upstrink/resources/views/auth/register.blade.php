@extends('layouts.app')

@section('title', 'Daftar Akun Warga — Upstrink')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="max-w-md mx-auto">
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 sm:p-8">
                <div class="text-center mb-6">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-upstrink-100 text-upstrink-700 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </span>
                    <h1 class="text-2xl font-extrabold text-upstrink-900">Daftar Akun Warga</h1>
                    <p class="mt-1.5 text-sm text-slate-600">
                        Mulai setor limbah organik dan kumpulkan poin ekonomi sirkular (<strong class="text-upstrink-800">1 kg = 10 poin</strong>).
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Contoh: Budi Santoso"
                            class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-upstrink-600/30 focus:border-upstrink-700 {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/40' : 'border-emerald-200 bg-white' }}"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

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
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-upstrink-600/30 focus:border-upstrink-700 {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-emerald-200 bg-white' }}"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Konfirmasi Password
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password Anda"
                            class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-upstrink-600/30 focus:border-upstrink-700"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-upstrink-700 hover:bg-upstrink-800 text-white font-bold text-sm shadow-sm transition-colors mt-2"
                    >
                        Buat Akun User
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-emerald-100 text-center space-y-2 text-sm">
                    @if (Route::has('login'))
                        <p class="text-slate-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-bold text-upstrink-700 hover:text-upstrink-900 underline underline-offset-4">
                                Masuk di sini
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
