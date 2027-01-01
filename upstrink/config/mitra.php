<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Daftar Mitra Offline Terpusat Upstrink
    |--------------------------------------------------------------------------
    |
    | Seluruh mitra beroperasi secara offline (tanpa akun login, tanpa role,
    | dan tanpa dashboard khusus Mitra). Pencatatan dikelola terpusat oleh
    | Admin Upstrink dalam 4 kategori mandiri untuk Landing Page (FC 1),
    | pilihan drop_point (FC 3/FC 4), pemakaian internal kompos (FC 5),
    | serta atribusi sumber produk katalog (FC 6).
    |
    */
    'categories' => [
        'Pengumpulan' => [
            [
                'nama' => 'Pos RW 03',
                'deskripsi' => 'Titik pengumpulan sampah organik rumah tangga wilayah RW 03.',
                'lokasi' => 'Balai Warga RW 03',
                'peran' => 'Drop Point & Penimbangan Awal',
                'aktif' => true,
            ],
            [
                'nama' => 'Bank Sampah Kampus',
                'deskripsi' => 'Unit pengumpulan limbah organik kantin dan lingkungan kampus.',
                'lokasi' => 'Area Parkir Timur Kampus',
                'peran' => 'Drop Point Utama',
                'aktif' => true,
            ],
            [
                'nama' => 'Minta Jemput',
                'deskripsi' => 'Layanan penjemputan limbah organik terjadwal oleh petugas lapangan.',
                'lokasi' => 'Area Layanan Upstrink',
                'peran' => 'Penjemputan Terjadwal',
                'aktif' => true,
            ],
        ],
        'Budidaya' => [
            [
                'nama' => 'Kelompok Tani Kebun Asri',
                'deskripsi' => 'Mitra kebun sayur organik yang memanfaatkan kompos curah Upstrink.',
                'lokasi' => 'Desa Sukamaju',
                'peran' => 'Pemasok Sayur Segar & Pemakai Kompos Internal',
                'aktif' => true,
            ],
            [
                'nama' => 'Hidroponik Kampus Hijau',
                'deskripsi' => 'Kebun percontohan budidaya sayur segar bebas pestisida.',
                'lokasi' => 'Greenhouse Kampus',
                'peran' => 'Pemasok Paket Sayur Segar',
                'aktif' => true,
            ],
        ],
        'Benih' => [
            [
                'nama' => 'Sentra Pembibitan Nusantara',
                'deskripsi' => 'Mitra penyedia bibit hortikultura unggul untuk kebun pekarangan.',
                'lokasi' => 'Kecamatan Tani Makmur',
                'peran' => 'Pemasok Bibit Cabai & Tomat',
                'aktif' => true,
            ],
            [
                'nama' => 'Tunas Unggul Nursery',
                'deskripsi' => 'Mitra pembibitan tanaman sayur dan herbal yang memakai media kompos.',
                'lokasi' => 'Jl. Kebun Raya No. 12',
                'peran' => 'Pembibitan & Media Tanam',
                'aktif' => true,
            ],
        ],
        'Lainnya' => [
            [
                'nama' => 'Koperasi Kemasan Ramah Lingkungan',
                'deskripsi' => 'Penyedia karung bio, polybag daur ulang, dan kemasan pupuk 1 kg.',
                'lokasi' => 'Kawasan UMKM Mandiri',
                'peran' => 'Pengadaan Kemasan & Media Tanam',
                'aktif' => true,
            ],
            [
                'nama' => 'Kurir Sirkular Lokal',
                'deskripsi' => 'Mitra logistik pengangkutan sampah terverifikasi ke rumah kompos.',
                'lokasi' => 'Area Operasional Upstrink',
                'peran' => 'Logistik & Operasional Lapangan',
                'aktif' => true,
            ],
        ],
    ],
];
