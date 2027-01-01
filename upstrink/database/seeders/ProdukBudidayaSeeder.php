<?php

namespace Database\Seeders;

use App\Models\ProdukBudidaya;
use Illuminate\Database\Seeder;

class ProdukBudidayaSeeder extends Seeder
{
    /**
     * Seed katalog produk budidaya (satuan stok: pcs) beserta atribusi mitra offline.
     */
    public function run(): void
    {
        $produkList = [
            [
                'nama_produk' => 'Pupuk Kompos Padat (1 kg)',
                'kategori' => 'Pupuk Organik',
                'deskripsi' => 'Pupuk kompos organik siap pakai hasil pengolahan limbah dapur dan dedaunan, dikemas 1 kg per unit.',
                'harga_poin' => 50,
                'stok' => 5, // 6 pcs dikemas dari FC 5 - 1 pcs ditukar Siti = 5 pcs
                'foto_produk' => 'produk/pupuk-kompos-padat.jpg',
                'sumber_mitra' => 'Internal Upstrink',
                'kategori_mitra' => null,
            ],
            [
                'nama_produk' => 'Bibit Cabai Rawit',
                'kategori' => 'Bibit Tanaman',
                'deskripsi' => 'Bibit cabai rawit unggul siap tanam di polybag atau lahan pekarangan.',
                'harga_poin' => 30,
                'stok' => 10, // 12 pcs awal - 2 pcs dipesan Budi (Diproses) = 10 pcs
                'foto_produk' => 'produk/bibit-cabai-rawit.jpg',
                'sumber_mitra' => 'Sentra Pembibitan Nusantara',
                'kategori_mitra' => ProdukBudidaya::KATEGORI_MITRA_BENIH,
            ],
            [
                'nama_produk' => 'Media Tanam Organik',
                'kategori' => 'Media Tanam',
                'deskripsi' => 'Campuran tanah subur, sekam bakar, dan kompos matang dalam kemasan polybag siap pakai.',
                'harga_poin' => 40,
                'stok' => 6, // 6 pcs awal - 1 pcs + 1 pcs refund (Dibatalkan) = 6 pcs
                'foto_produk' => 'produk/media-tanam-organik.jpg',
                'sumber_mitra' => 'Koperasi Kemasan Ramah Lingkungan',
                'kategori_mitra' => ProdukBudidaya::KATEGORI_MITRA_LAINNYA,
            ],
            [
                'nama_produk' => 'Paket Sayur Segar',
                'kategori' => 'Sayur Segar',
                'deskripsi' => 'Paket panen bayam, kangkung, dan sawi hijau segar bebas pestisida kimia.',
                'harga_poin' => 25,
                'stok' => 5, // 6 pcs awal - 1 pcs ditukar Budi (Selesai) = 5 pcs
                'foto_produk' => 'produk/paket-sayur-segar.jpg',
                'sumber_mitra' => 'Kelompok Tani Kebun Asri',
                'kategori_mitra' => ProdukBudidaya::KATEGORI_MITRA_BUDIDAYA,
            ],
        ];

        foreach ($produkList as $data) {
            ProdukBudidaya::updateOrCreate(
                ['nama_produk' => $data['nama_produk']],
                $data
            );
        }
    }
}
