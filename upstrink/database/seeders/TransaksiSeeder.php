<?php

namespace Database\Seeders;

use App\Models\ProdukBudidaya;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    /**
     * Seed riwayat transaksi tukar poin dengan 3 status baku (Diproses, Selesai, Dibatalkan).
     */
    public function run(): void
    {
        $budi = User::where('email', 'user@upstrink.test')->firstOrFail();
        $siti = User::where('email', 'siti@upstrink.test')->firstOrFail();

        $pupuk = ProdukBudidaya::where('nama_produk', 'Pupuk Kompos Padat (1 kg)')->firstOrFail();
        $bibit = ProdukBudidaya::where('nama_produk', 'Bibit Cabai Rawit')->firstOrFail();
        $media = ProdukBudidaya::where('nama_produk', 'Media Tanam Organik')->firstOrFail();
        $sayur = ProdukBudidaya::where('nama_produk', 'Paket Sayur Segar')->firstOrFail();

        $transaksiList = [
            [
                'user_id' => $budi->id,
                'produk_id' => $sayur->id,
                'qty' => 1,
                'total_poin' => 25,
                'status' => Transaksi::STATUS_SELESAI,
            ],
            [
                'user_id' => $budi->id,
                'produk_id' => $bibit->id,
                'qty' => 2,
                'total_poin' => 60,
                'status' => Transaksi::STATUS_DIPROSES,
            ],
            [
                'user_id' => $budi->id,
                'produk_id' => $media->id,
                'qty' => 1,
                'total_poin' => 40,
                'status' => Transaksi::STATUS_DIBATALKAN,
            ],
            [
                'user_id' => $siti->id,
                'produk_id' => $pupuk->id,
                'qty' => 1,
                'total_poin' => 50,
                'status' => Transaksi::STATUS_SELESAI,
            ],
        ];

        foreach ($transaksiList as $data) {
            Transaksi::firstOrCreate($data);
        }
    }
}
