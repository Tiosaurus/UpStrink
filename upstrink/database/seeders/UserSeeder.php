<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun demo Admin dan User (konsisten dengan saldo poin dari setoran & transaksi demo).
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Upstrink',
                'email' => 'admin@upstrink.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'poin' => 0,
            ],
            [
                // Riwayat demo Budi: +50 + 125 (setoran) - 25 (Selesai) - 60 (Diproses) = 90 poin
                'name' => 'Budi Santoso',
                'email' => 'user@upstrink.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'poin' => 90,
            ],
            [
                // Riwayat demo Siti: +80 (setoran) - 50 (Selesai) = 30 poin
                'name' => 'Siti Rahayu',
                'email' => 'siti@upstrink.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'poin' => 30,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
