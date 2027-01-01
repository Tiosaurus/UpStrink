<?php

namespace Database\Seeders;

use App\Models\ProdukBudidaya;
use App\Models\ProduksiKompos;
use Illuminate\Database\Seeder;

class ProduksiKomposSeeder extends Seeder
{
    /**
     * Seed batch produksi kompos dan alokasi Gudang Bahan Baku Curah (kg):
     * - Sampah diverifikasi: 25.50 kg, diolah: 20.50 kg -> Sampah Siap Olah = 5.00 kg
     * - Hasil kompos curah: 12.50 kg, keluar: 8.50 kg -> Stok Kompos Curah = 4.00 kg
     */
    public function run(): void
    {
        $pupukKompos = ProdukBudidaya::where('nama_produk', 'Pupuk Kompos Padat (1 kg)')->firstOrFail();

        $records = [
            [
                'tanggal_olah' => '2026-12-20',
                'jenis_aktivitas' => ProduksiKompos::AKTIVITAS_PRODUKSI,
                'berat_sampah_diolah' => 15.00,
                'hasil_kompos' => 9.00,
                'kompos_keluar_kg' => 0.00,
                'produk_id' => null,
                'catatan' => 'Pengolahan batch 1 limbah dapur dan daun kering.',
            ],
            [
                'tanggal_olah' => '2026-12-27',
                'jenis_aktivitas' => ProduksiKompos::AKTIVITAS_PRODUKSI,
                'berat_sampah_diolah' => 5.50,
                'hasil_kompos' => 3.50,
                'kompos_keluar_kg' => 0.00,
                'produk_id' => null,
                'catatan' => 'Pengolahan batch 2 limbah organik kantin kampus.',
            ],
            [
                'tanggal_olah' => '2026-12-28',
                'jenis_aktivitas' => ProduksiKompos::AKTIVITAS_KEMAS_KATALOG,
                'berat_sampah_diolah' => 0.00,
                'hasil_kompos' => 0.00,
                'kompos_keluar_kg' => 6.00,
                'produk_id' => $pupukKompos->id,
                'catatan' => 'Pengemasan 6 pcs Pupuk Kompos Padat (1 kg) ke katalog.',
            ],
            [
                'tanggal_olah' => '2026-12-29',
                'jenis_aktivitas' => ProduksiKompos::AKTIVITAS_PAKAI_INTERNAL,
                'berat_sampah_diolah' => 0.00,
                'hasil_kompos' => 0.00,
                'kompos_keluar_kg' => 2.50,
                'produk_id' => null,
                'catatan' => 'Pemupukan kebun sayur Kelompok Tani Kebun Asri & pembibitan Tunas Unggul Nursery.',
            ],
        ];

        foreach ($records as $data) {
            ProduksiKompos::updateOrCreate(
                [
                    'tanggal_olah' => $data['tanggal_olah'],
                    'jenis_aktivitas' => $data['jenis_aktivitas'],
                    'catatan' => $data['catatan'],
                ],
                $data
            );
        }
    }
}
