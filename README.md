# Upstrink — Bank Sampah & Kebun Digital (Ekonomi Sirkular)

Proyek Final Project **Pemrograman Web Lanjut (PWL)** kelompok 5 orang berbasis **Laravel 12 + MySQL**. **Upstrink** menghubungkan pengelolaan bank sampah organik (hulu) dengan kebun digital & katalog produk budidaya (hilir) dalam satu siklus ekonomi sirkular:

1. **Setor Limbah (`FC 3`):** User menyetor limbah organik + foto bukti ke drop point mitra pengumpulan.
2. **Verifikasi & Poin (`FC 4`):** Admin menimbang berat fisik (`berat_asli`), lalu sistem otomatis memberi poin (**`1 kg = 10 poin`**).
3. **Produksi Kompos & Gudang Curah (`FC 5`):** Sampah terverifikasi diolah menjadi **Stok Kompos Curah (`kg`)** di Gudang Bahan Baku, lalu dialokasikan ke kemasan katalog (`kemas_katalog` → `pcs`) atau kebun internal (`pakai_internal`).
4. **Katalog & Tukar Poin (`FC 6` & `FC 7`):** User menukar poin dengan pupuk kompos kemasan, bibit, media tanam, atau sayur segar (satuan **`pcs`**).

> **Aturan Mitra Offline:** Seluruh mitra dalam 4 kategori (**Pengumpulan**, **Budidaya**, **Benih**, **Lainnya**) beroperasi secara *offline* dan dikelola terpusat di [`upstrink/config/mitra.php`](upstrink/config/mitra.php) tanpa akun login, role, ataupun dashboard Mitra.

---

## Struktur Direktori Repository

```text
upstrink/                      # Root repository Git
├── docs/
│   ├── database/              # Dokumentasi skema DB, ERD Draw.io & panduan belajar
│   │   ├── ANALISIS-SKEMA-DB.md
│   │   ├── PANDUAN-LARAVEL-DB.md
│   │   └── erd-upstrink.drawio
│   ├── flowcharts-upstrink/   # Spesifikasi FC 0 - FC 7 & MANDOR-QA-REPORT.md
│   └── referensi/             # Referensi awal PWL & simulasi konsep
└── upstrink/                  # Aplikasi Laravel 12 (SEMUA perintah Artisan/Composer dari sini!)
    ├── app/Models/            # 5 Model inti: User, SetoranLimbah, ProduksiKompos, ProdukBudidaya, Transaksi
    ├── config/mitra.php       # Referensi 4 kategori mitra offline terpusat
    └── database/
        ├── migrations/        # Migrasi terurut (users + 4 tabel domain)
        └── seeders/           # Seeder data demo konsisten
```

---

## Panduan Setup untuk Tim (5 Orang)

Pastikan **XAMPP (Apache + MySQL)** dan **Composer** sudah aktif, lalu buat database kosong bernama **`db_upstrink`** di phpMyAdmin (`http://localhost/phpmyadmin`).

```powershell
# 1. Clone repository
git clone https://github.com/Tiosaurus/UpStrink.git
cd UpStrink

# 2. Masuk ke subfolder aplikasi Laravel (PENTING!)
cd upstrink

# 3. Install dependensi PHP
composer install

# 4. Salin file environment dan sesuaikan ke MySQL db_upstrink
copy .env.example .env
```

Ubah bagian database pada `upstrink/.env` menjadi:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_upstrink
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan setup Laravel dari dalam folder `upstrink/`:

```powershell
# 5. Generate APP_KEY
php artisan key:generate

# 6. Buat symbolic link storage (public/storage -> storage/app/public)
php artisan storage:link

# 7. Jalankan seluruh migrasi & isi data demo (atau migrate:fresh --seed saat reset dev)
php artisan migrate --seed
```

---

## Kredensial Akun Demo (Seeder Lokal)

> [!WARNING]
> Kredensial di bawah ini **khusus untuk data demo lokal & presentasi UAS**, bukan untuk lingkungan produksi.

| Peran | Nama | Email | Password | Saldo Poin Awal (Demo) |
| :--- | :--- | :--- | :--- | :---: |
| **Admin** (`role = 'admin'`) | Admin Upstrink | `admin@upstrink.test` | `password` | `0` |
| **User** (`role = 'user'`) | Budi Santoso | `user@upstrink.test` | `password` | `90` |
| **User** (`role = 'user'`) | Siti Rahayu | `siti@upstrink.test` | `password` | `30` |

---

## Aturan Branch Git & Kolaborasi Tim

1. **Dilarang push/commit langsung ke `main`.** Branch `main` harus selalu dalam kondisi stabil dan siap demo.
2. Buat branch fitur per modul dari `main` terbaru:
   ```powershell
   git checkout main
   git pull origin main
   git checkout -b feat/nama-fitur
   ```
   Contoh penamaan: `feat/auth-middleware`, `feat/setor-limbah`, `feat/verifikasi-kompos`, `feat/katalog-tukar-poin`.
3. Ajukan **Pull Request (PR)** ke `main` dan minta minimal 1 anggota tim melakukan review sebelum merge.

### Area Rawan Konflik (Koordinasikan di Grup Tim!)
- **`upstrink/routes/web.php`:** Gunakan `Route::prefix('user')` dan `Route::prefix('admin')` terpisah atau komentari blok masing-masing agar tidak saling menimpa.
- **Layout Blade Utama (`resources/views/layouts/`):** Sepakati struktur navbar/sidebar sekali di awal sebelum mengerjakan halaman fitur masing-masing.
- **Urutan File Migration (`upstrink/database/migrations/`):** Jangan mengubah file migrasi yang sudah di-merge ke `main`. Jika perlu menambah kolom, buat file migration baru (`php artisan make:migration ...`).
- **`upstrink/database/seeders/DatabaseSeeder.php`:** Hindari memodifikasi seeder inti secara bersamaan tanpa koordinasi.

---

## Dokumentasi Database & ERD

- Kamus data, relasi, dan query audit: [`docs/database/ANALISIS-SKEMA-DB.md`](docs/database/ANALISIS-SKEMA-DB.md)
- Panduan belajar database Laravel untuk tim: [`docs/database/PANDUAN-LARAVEL-DB.md`](docs/database/PANDUAN-LARAVEL-DB.md)
- Diagram ERD (buka langsung di [app.diagrams.net](https://app.diagrams.net)): [`docs/database/erd-upstrink.drawio`](docs/database/erd-upstrink.drawio)
