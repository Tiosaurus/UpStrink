<?php

namespace App\Http\Controllers;

use App\Models\ProdukBudidaya;
use App\Models\ProduksiKompos;
use App\Models\SetoranLimbah;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman publik Landing Page Upstrink secara read-only (FC 1).
     */
    public function index(): View
    {
        // Fallback (float) mencegah nilai NULL dari SUM() MySQL saat tabel masih kosong
        $totalSampahKg = (float) SetoranLimbah::where('status', SetoranLimbah::STATUS_DIVERIFIKASI)
            ->sum('berat_asli');

        // Total output kompos curah di Gudang Bahan Baku (kg), terpisah dari stok katalog (pcs)
        $totalKomposKg = (float) ProduksiKompos::sum('hasil_kompos');

        // Batasi kolom & jumlah pratinjau katalog read-only agar query landing tetap ringan
        $katalogPratinjau = ProdukBudidaya::select(
            'id',
            'nama_produk',
            'kategori',
            'deskripsi',
            'harga_poin',
            'stok',
            'foto_produk',
            'sumber_mitra',
            'kategori_mitra'
        )
            ->latest()
            ->take(6)
            ->get();

        // Daftar mitra offline terpusat dalam 4 kategori mandiri tanpa akun/login Mitra
        $mitraCategories = config('mitra.categories', [
            'Pengumpulan' => [],
            'Budidaya' => [],
            'Benih' => [],
            'Lainnya' => [],
        ]);

        return view('landing', compact(
            'totalSampahKg',
            'totalKomposKg',
            'katalogPratinjau',
            'mitraCategories'
        ));
    }
}
