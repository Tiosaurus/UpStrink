<?php

namespace Database\Seeders;

use App\Models\SetoranLimbah;
use App\Models\User;
use Illuminate\Database\Seeder;

class SetoranLimbahSeeder extends Seeder
{
    /**
     * Seed riwayat setoran limbah (1 kg = 10 poin saat status 'Diverifikasi').
     */
    public function run(): void
    {
        $budi = User::where('email', 'user@upstrink.test')->firstOrFail();
        $siti = User::where('email', 'siti@upstrink.test')->firstOrFail();

        $dropPoints = collect(config('mitra.categories.Pengumpulan', []))
            ->pluck('nama')
            ->all();

        $posRw03 = $dropPoints[0] ?? 'Pos RW 03';
        $bankKampus = $dropPoints[1] ?? 'Bank Sampah Kampus';
        $mintaJemput = $dropPoints[2] ?? 'Minta Jemput';

        $setoranList = [
            [
                'user_id' => $budi->id,
                'jenis_sampah' => 'Sisa Makanan / Sayuran',
                'berat_perkiraan' => 5.50,
                'berat_asli' => 5.00,
                'drop_point' => $bankKampus,
                'foto_bukti' => 'setoran/demo-budi-sayur.jpg',
                'poin_didapat' => 50,
                'catatan' => 'Timbangan bersih 5.00 kg.',
                'status' => SetoranLimbah::STATUS_DIVERIFIKASI,
            ],
            [
                'user_id' => $budi->id,
                'jenis_sampah' => 'Daun Kering & Ranting',
                'berat_perkiraan' => 12.00,
                'berat_asli' => 12.50,
                'drop_point' => $posRw03,
                'foto_bukti' => 'setoran/demo-budi-daun.jpg',
                'poin_didapat' => 125,
                'catatan' => 'Kondisi kering, siap cacah kompos.',
                'status' => SetoranLimbah::STATUS_DIVERIFIKASI,
            ],
            [
                'user_id' => $siti->id,
                'jenis_sampah' => 'Kulit Buah & Ampas Kopi',
                'berat_perkiraan' => 8.00,
                'berat_asli' => 8.00,
                'drop_point' => $bankKampus,
                'foto_bukti' => 'setoran/demo-siti-buah.jpg',
                'poin_didapat' => 80,
                'catatan' => 'Sudah dipilah dari plastik.',
                'status' => SetoranLimbah::STATUS_DIVERIFIKASI,
            ],
            [
                'user_id' => $budi->id,
                'jenis_sampah' => 'Sisa Makanan / Sayuran',
                'berat_perkiraan' => 3.00,
                'berat_asli' => null,
                'drop_point' => $mintaJemput,
                'foto_bukti' => 'setoran/demo-budi-menunggu.jpg',
                'poin_didapat' => 0,
                'catatan' => null,
                'status' => SetoranLimbah::STATUS_MENUNGGU,
            ],
            [
                'user_id' => $budi->id,
                'jenis_sampah' => 'Sisa Makanan / Sayuran',
                'berat_perkiraan' => 2.00,
                'berat_asli' => null,
                'drop_point' => $posRw03,
                'foto_bukti' => 'setoran/demo-budi-ditolak.jpg',
                'poin_didapat' => 0,
                'catatan' => 'Sampah masih tercampur kemasan plastik dan logam.',
                'status' => SetoranLimbah::STATUS_DITOLAK,
            ],
        ];

        foreach ($setoranList as $data) {
            SetoranLimbah::updateOrCreate(
                ['foto_bukti' => $data['foto_bukti']],
                $data
            );
        }
    }
}
