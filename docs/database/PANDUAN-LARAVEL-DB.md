# Panduan Belajar Database Laravel 12 — Proyek Upstrink

Panduan ini disusun khusus agar seluruh anggota tim **Upstrink** memahami cara kerja database di Laravel 12 — mulai dari membaca kotak ERD, menjalankan *Migration & Seeder*, hingga menulis relasi **Eloquent ORM** dan transaksi atomik `DB::transaction()`.

---

## 1. Kenapa Pakai Migrations & Seeders (Bukan Buat Tabel Manual di phpMyAdmin)?

| Aspek | Buat Tabel Manual di phpMyAdmin | Migrations & Seeders di Laravel |
| :--- | :--- | :--- |
| **Kerja Tim 5 Orang** | Anggota lain harus export/import file `.sql` bolak-balik setiap ada kolom baru; rawan beda versi kolom. | Cukup `git pull` lalu `php artisan migrate`; struktur tabel semua anggota 100% identik. |
| **Riwayat Perubahan** | Tidak ada catatan kapan dan siapa yang mengubah tipe kolom. | Setiap perubahan tersimpan berurutan di `upstrink/database/migrations/` dan bisa di-rollback (`migrate:rollback`). |
| **Data Dummy Siap Demo** | Harus isi manual lewat form atau copy-paste SQL setiap reset DB. | Cukup `php artisan db:seed` (atau `migrate:fresh --seed`) untuk mengisi Admin, User, produk, dan riwayat transaksi demo dalam 1 detik. |

---

## 2. Peta Langsung: Kotak ERD → Migration → Model Eloquent

Setiap kotak pada [erd-upstrink.drawio](./erd-upstrink.drawio) memiliki pasangan langsung di folder `upstrink/database/migrations/` dan `upstrink/app/Models/`:

| Tabel di ERD | File Migration | Model Eloquent | Relasi Utama |
| :--- | :--- | :--- | :--- |
| `users` | `0001_01_01_000000_create_users_table.php` + `2027_01_01_000001_add_role_and_poin_to_users_table.php` | `App\Models\User` | `hasMany` ke `SetoranLimbah` & `Transaksi` |
| `setoran_limbah` | `2027_01_01_000002_create_setoran_limbah_table.php` | `App\Models\SetoranLimbah` | `belongsTo` ke `User` |
| `produk_budidaya` | `2027_01_01_000003_create_produk_budidaya_table.php` | `App\Models\ProdukBudidaya` | `hasMany` ke `Transaksi` & `ProduksiKompos` |
| `produksi_kompos` | `2027_01_01_000004_create_produksi_kompos_table.php` | `App\Models\ProduksiKompos` | `belongsTo` (nullable) ke `ProdukBudidaya` |
| `transaksi` | `2027_01_01_000005_create_transaksi_table.php` | `App\Models\Transaksi` | `belongsTo` ke `User` & `ProdukBudidaya` |

### Contoh Relasi Eloquent di Upstrink

```php
// 1. Ambil seluruh riwayat setoran milik User yang sedang login (FC 3)
$riwayatSetoran = auth()->user()
    ->setoranLimbah()
    ->latest()
    ->get();

// 2. Ambil riwayat transaksi beserta nama produknya — termasuk yang di-soft-delete (FC 7)
$riwayatTukar = auth()->user()
    ->transaksi()
    ->with('produk') // menggunakan ->withTrashed() pada relasi Transaksi::produk()
    ->latest()
    ->get();

// 3. Cek apakah produk masih punya pesanan aktif 'Diproses' sebelum dihapus (FC 6)
$masihDiproses = $produk->transaksi()
    ->where('status', \App\Models\Transaksi::STATUS_DIPROSES)
    ->exists();
```

---

## 3. Kenapa Urutan Timestamp Migration & Pemilihan Tipe Data Itu Kritis?

### A. Urutan Timestamp Migration (`000001` → `000005`)
MySQL menolak pembuatan *Foreign Key* apabila tabel induk yang dirujuk belum ada di database. Oleh karena itu:
1. `users` diperbarui lebih dulu (`..._000001`), baru `setoran_limbah` (`..._000002`) yang merujuk `users.id`.
2. `produk_budidaya` dibuat lebih dulu (`..._000003`) sebelum `produksi_kompos` (`..._000004`) dan `transaksi` (`..._000005`) yang merujuk `produk_budidaya.id`.

### B. Kenapa `DECIMAL(8,2)` untuk `kg`, sedangkan `INTEGER UNSIGNED` untuk `poin` & `pcs`?
- **Berat (`berat_perkiraan`, `berat_asli`, `berat_sampah_diolah`, `hasil_kompos`, `kompos_keluar_kg`)** menggunakan `DECIMAL(8,2)`: mampu menyimpan angka hingga `999999.99 kg` secara presisi tanpa galat pembulatan biner `FLOAT`/`DOUBLE`.
- **Poin & Stok Kemasan (`poin`, `poin_didapat`, `harga_poin`, `stok`, `qty`, `total_poin`)** menggunakan `UNSIGNED INTEGER` / `UNSIGNED BIGINT`: nilainya selalu bilangan bulat cacah (`0, 1, 2, ...`) dan dijamin oleh MySQL tidak pernah bernilai negatif.
- **Pemisahan Satuan:** `produksi_kompos` menyimpan kompos curah dalam **`kg`**, sedangkan `produk_budidaya.stok` menyimpan produk kemasan dalam **`pcs`**. Jangan pernah menjumlahkan `hasil_kompos` langsung ke `produk_budidaya.stok`!

---

## 4. Cara Kerja `DB::transaction()` + `lockForUpdate()` pada 3 Alur Kritis

Tanpa transaksi database, dua klik bersamaan (*race condition*) dapat membuat saldo poin atau stok minus. `DB::transaction()` memastikan seluruh query di dalamnya **berhasil semua** atau **batal semua (*rollback*)** secara otomatis.

### 1. Verifikasi Setoran & Tambah Poin (`FC 4`)
```php
DB::transaction(function () use ($setoran, $beratAsliInput) {
    $locked = SetoranLimbah::whereKey($setoran->id)->lockForUpdate()->firstOrFail();

    if ($locked->status !== SetoranLimbah::STATUS_MENUNGGU) {
        abort(422, 'Setoran sudah diverifikasi atau ditolak sebelumnya.');
    }

    $beratAsli = round((float) $beratAsliInput, 2);
    $poinDidapat = (int) round($beratAsli * SetoranLimbah::POIN_PER_KG, 0, PHP_ROUND_HALF_UP);

    $locked->update([
        'berat_asli' => $beratAsli,
        'poin_didapat' => $poinDidapat,
        'status' => SetoranLimbah::STATUS_DIVERIFIKASI,
    ]);

    User::whereKey($locked->user_id)->increment('poin', $poinDidapat);
});
```

### 2. Pengemasan Kompos Curah (`kg`) ke Katalog (`pcs`) (`FC 5`)
```php
DB::transaction(function () use ($produkId, $jumlahKg) {
    $stokCurah = (float) ProduksiKompos::lockForUpdate()->sum('hasil_kompos')
        - (float) ProduksiKompos::sum('kompos_keluar_kg');

    if ($jumlahKg > $stokCurah) {
        abort(422, 'Stok Kompos Curah di Gudang Bahan Baku tidak mencukupi.');
    }

    $qtyKemas = (int) $jumlahKg; // 1 kg = 1 pcs Pupuk Kompos Padat (1 kg)
    $produk = ProdukBudidaya::whereKey($produkId)->lockForUpdate()->firstOrFail();

    ProduksiKompos::create([
        'tanggal_olah' => now()->toDateString(),
        'jenis_aktivitas' => ProduksiKompos::AKTIVITAS_KEMAS_KATALOG,
        'kompos_keluar_kg' => $jumlahKg,
        'produk_id' => $produk->id,
        'catatan' => "Pengemasan {$qtyKemas} pcs ke katalog.",
    ]);

    $produk->increment('stok', $qtyKemas);
});
```

### 3. Tukar Poin & Refund Pembatalan (`FC 7`)
```php
// Saat User menukar poin:
DB::transaction(function () use ($userId, $produkId, $qty) {
    $user = User::whereKey($userId)->lockForUpdate()->firstOrFail();
    $produk = ProdukBudidaya::whereKey($produkId)->lockForUpdate()->firstOrFail();
    $totalPoin = $produk->harga_poin * $qty;

    if ($user->poin < $totalPoin || $produk->stok < $qty) {
        abort(422, 'Poin atau stok produk tidak mencukupi.');
    }

    $user->decrement('poin', $totalPoin);
    $produk->decrement('stok', $qty);

    Transaksi::create([
        'user_id' => $user->id,
        'produk_id' => $produk->id,
        'qty' => $qty,
        'total_poin' => $totalPoin,
        'status' => Transaksi::STATUS_DIPROSES,
    ]);
});
```

---

## 5. Daftar Perintah Artisan Inti (WAJIB dari Folder `upstrink/`)

> [!IMPORTANT]
> Proyek ini memakai struktur folder bersarang (`docs/` dan `upstrink/`). Selalu masuk ke folder aplikasi dengan `cd upstrink` sebelum menjalankan `php artisan`.

```powershell
cd upstrink

# 1. Cek status migrasi mana yang sudah dan belum jalan
php artisan migrate:status

# 2. Jalankan migrasi baru tanpa menghapus data lama
php artisan migrate

# 3. Isi data dummy (Admin, User, Produk, Setoran, Kompos, Transaksi)
php artisan db:seed

# 4. Batalkan N batch/file migrasi terakhir (untuk menguji method down())
php artisan migrate:rollback --step=5

# 5. Reset total seluruh tabel dan isi ulang seeder (HANYA untuk DB lokal dev!)
php artisan migrate:fresh --seed

# 6. Buat symlink agar file upload di storage/app/public bisa diakses browser
php artisan storage:link
```

### Cara Mengecek Relasi & Data di phpMyAdmin
1. Buka `http://localhost/phpmyadmin` dan pilih database **`db_upstrink`**.
2. Klik tab **More → Designer** untuk melihat diagram relasi FK langsung dari MySQL (memastikan garis relasi `user_id` dan `produk_id` sudah aktif).
3. Klik tab **SQL** lalu jalankan query audit dari [ANALISIS-SKEMA-DB.md](./ANALISIS-SKEMA-DB.md) untuk memverifikasi saldo `Sampah Siap Olah (kg)` (`5.00 kg`), `Stok Kompos Curah (kg)` (`4.00 kg`), dan `produk_budidaya.stok (pcs)`.
