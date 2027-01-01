@extends('layouts.admin')

@section('title', 'Dasbor Admin — Upstrink')
@section('header-title', 'Dasbor Utama Admin')

@section('content')
    <div class="space-y-6">
        <div class="rounded-2xl bg-gradient-to-r from-upstrink-900 to-upstrink-700 text-white p-6 sm:p-8 shadow-sm">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-bold uppercase tracking-wider text-lime-300">
                Role: {{ auth()->user()->role }}
            </span>
            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold">
                Selamat datang, {{ auth()->user()->name }}
            </h2>
            <p class="mt-1.5 text-sm text-emerald-100 max-w-2xl">
                Anda masuk sebagai pengelola utama Upstrink. Seluruh menu modul operasional admin akan muncul di sidebar kiri setelah branch masing-masing di-merge.
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm">
            <h3 class="text-lg font-bold text-upstrink-900">Informasi Integrasi Modul (FC-2)</h3>
            <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                Halaman ini adalah dasbor sementara untuk memverifikasi autentikasi Admin, layout sidebar responsif, serta proteksi middleware role.
                Modul <strong>Verifikasi Setoran (FC-4)</strong>, <strong>Produksi Kompos &amp; Gudang Bahan Baku (FC-5)</strong>, <strong>CRUD Katalog (FC-6)</strong>, dan <strong>Kelola Pesanan (FC-7)</strong> belum di-merge ke branch ini.
            </p>
        </div>
    </div>
@endsection
