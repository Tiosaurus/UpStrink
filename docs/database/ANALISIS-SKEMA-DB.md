# Analisis Skema Database — Upstrink (Bank Sampah & Kebun Digital)

Dokumen ini merupakan referensi teknis resmi struktur database MySQL (`db_upstrink`) untuk aplikasi **Upstrink (Laravel 12)** yang disusun berdasarkan audit lintas-dokumen `FC-0.md` s.d. `FC-7.md`, `MANDOR-QA-REPORT.md`, serta `docs/referensi/`.

---

## 1. Ringkasan Arsitektur & Keputusan Normalisasi

Skema database **Upstrink** menggunakan **tepat 5 tabel inti** ditambah 1 file konfigurasi terpusat (`config/mitra.php`):

1. **`users`** — Autentikasi (`user` / `admin`) dan saldo poin nasabah.
2. **`setoran_limbah`** — Pencatatan setoran limbah organik, upload foto bukti, penimbangan fisik (`berat_asli`), dan verifikasi poin.
3. **`produksi_kompos`** — Ledger pengolahan sampah menjadi kompos curah (`kg`) serta alokasinya ke katalog (`kemas_katalog`) atau kebun internal (`pakai_internal`).
4. **`produk_budidaya`** — Katalog produk siap tukar poin dalam satuan unit kemasan (`pcs`), lengkap dengan foto produk, atribusi mitra offline, dan `SoftDeletes`.
5. **`transaksi`** — Riwayat penukaran poin (1 transaksi = 1 produk) beserta alur penyelesaian/pembatalan oleh Admin.
6. **`upstrink/config/mitra.php`** — Daftar terpusat mitra offline dalam 4 kategori mandiri (`Pengumpulan`, `Budidaya`, `Benih`, `Lainnya`) tanpa login/role/dashboard Mitra.

### Evaluasi Kandidat Tabel Tambahan (Keputusan Tegas)

| Kandidat Tabel | Alasan Evaluasi Normalisasi & Integritas | Dampak Kompleksitas PWL | Keputusan |
| :--- | :--- | :--- | :---: |
| **`mitra`** | Pada kontrak `FC-0`–`FC-6`, snapshot historis mitra (`drop_point`, `sumber_mitra`, `kategori_mitra`) sengaja disimpan di kolom transaksi/produk agar perubahan atau penonaktifan mitra di `config/mitra.php` tidak merusak riwayat lama. | Menambah migration, model, seeder, dan modul CRUD ekstra yang di luar kontrak SSOT 5 tabel inti (`MANDOR-QA-REPORT.md`). | **Ditolak (Tidak Perlu)** |
| **`alokasi_kompos`** | Tabel `produksi_kompos` sudah berfungsi sebagai ledger curah lewat kolom `jenis_aktivitas` (`produksi`, `kemas_katalog`, `pakai_internal`), `kompos_keluar_kg`, dan `produk_id` nullable. | Memecah ledger menjadi 2 tabel menambah `JOIN`/`UNION` untuk grafik Chart.js tanpa manfaat normalisasi tambahan. | **Ditolak (Tidak Perlu)** |
| **`detail_transaksi`** | Alur `FC-7.md` secara eksplisit menetapkan **1 transaksi = 1 produk** (`qty`, `total_poin`) tanpa keranjang multi-item maupun pembatalan parsial. | Menambah keranjang belanja dan kompleksitas refund parsial yang tidak ada di spesifikasi proyek. | **Ditolak (Tidak Perlu)** |

---

## 2. Kamus Data Lengkap (5 Tabel MySQL `db_upstrink`)

### 2.1 Tabel `users` (Domain: Auth & Mitra)
Menyimpan akun pengguna (`user` dan `admin`) beserta saldo poin aktif. Diperluas dari migrasi bawaan Laravel melalui migrasi terpisah `add_role_and_poin_to_users_table`.

| Kolom | Tipe MySQL | Null | Default | Key / Index | Aturan & Alasan Desain |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Primary key standar Laravel. |
| `name` | `VARCHAR(255)` | NO | — | — | Nama lengkap pengguna/admin. |
| `email` | `VARCHAR(255)` | NO | — | `UK` | Email unik untuk login (`auth`). |
| `email_verified_at` | `TIMESTAMP` | YES | `NULL` | — | Kolom bawaan Laravel. |
| `password` | `VARCHAR(255)` | NO | — | — | Disimpan dalam bentuk hash (`bcrypt`). |
| `remember_token` | `VARCHAR(100)` | YES | `NULL` | — | Token remember-me bawaan Laravel. |
| `role` | `ENUM('user','admin')` | NO | `'user'` | `INDEX` | Ketat hanya 2 role; **dilarang** menambah role `'mitra'`. |
| `poin` | `BIGINT UNSIGNED` | NO | `0` | — | Saldo poin non-negatif (`unsigned`). Hanya bertambah saat verifikasi `FC 4` atau refund pembatalan `FC 7`. |
| `created_at` | `TIMESTAMP` | YES | `NULL` | — | Timestamp pembuatan akun. |
| `updated_at` | `TIMESTAMP` | YES | `NULL` | — | Timestamp pembaruan terakhir. |

---

### 2.2 Tabel `setoran_limbah` (Domain: Alur Limbah – Kompos)
Mencatat pengajuan setor sampah dari User (`FC 3`) hingga verifikasi fisik oleh Admin (`FC 4`).

| Kolom | Tipe MySQL | Null | Default | Key / Index | Aturan & Alasan Desain |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Primary key setoran. |
| `user_id` | `BIGINT UNSIGNED` | NO | — | `FK`, `INDEX(user_id, status)` | Referensi ke `users.id` (`ON UPDATE CASCADE`, `ON DELETE RESTRICT`). |
| `jenis_sampah` | `VARCHAR(100)` | NO | — | — | Jenis sampah organik (mis. Sisa Makanan / Sayuran). |
| `berat_perkiraan` | `DECIMAL(8,2)` | NO | — | — | Estimasi berat (`kg`) dari User saat `FC 3`; presisi desimal menghindari error `FLOAT`. |
| `berat_asli` | `DECIMAL(8,2)` | YES | `NULL` | — | Berat timbangan fisik (`kg`) oleh Admin saat `FC 4`. `NULL` saat `'Menunggu'` / `'Ditolak'`. |
| `drop_point` | `VARCHAR(150)` | NO | — | — | Snapshot nama titik kumpul dari `config/mitra.php` kategori `Pengumpulan`. |
| `foto_bukti` | `VARCHAR(255)` | NO | — | — | Path relatif pada disk `public`, mis. `setoran/abc.jpg` (JPG/PNG ≤ 2 MB). |
| `poin_didapat` | `INT UNSIGNED` | NO | `0` | — | Hasil `round(berat_asli * 10)` saat `'Diverifikasi'`, `0` saat `'Menunggu'`/`'Ditolak'`. |
| `catatan` | `TEXT` | YES | `NULL` | — | Alasan penolakan atau catatan penimbangan Admin. |
| `status` | `ENUM('Menunggu','Diverifikasi','Ditolak')` | NO | `'Menunggu'` | `INDEX` | *Title Case* sesuai kontrak `MANDOR-QA-REPORT.md`. |
| `created_at` | `TIMESTAMP` | YES | `NULL` | — | Waktu pengajuan setoran. |
| `updated_at` | `TIMESTAMP` | YES | `NULL` | — | Waktu verifikasi/update terakhir. |

---

### 2.3 Tabel `produksi_kompos` (Domain: Alur Limbah – Kompos)
Ledger pengolahan sampah terverifikasi menjadi kompos curah (`kg`) dan distribusinya (`FC 5`).

| Kolom | Tipe MySQL | Null | Default | Key / Index | Aturan & Alasan Desain |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Primary key aktivitas kompos. |
| `tanggal_olah` | `DATE` | NO | — | `INDEX` | Tanggal pencatatan batch produksi atau alokasi (dipakai grafik Chart.js). |
| `jenis_aktivitas` | `ENUM('produksi','kemas_katalog','pakai_internal')` | NO | — | `INDEX` | Membedakan batch masuk gudang curah vs pengeluaran curah. |
| `berat_sampah_diolah` | `DECIMAL(8,2)` | NO | `0.00` | — | Berat sampah (`kg`) yang diolah pada aktivitas `'produksi'`; `0.00` pada alokasi. |
| `hasil_kompos` | `DECIMAL(8,2)` | NO | `0.00` | — | Output kompos curah (`kg`) yang masuk Gudang Bahan Baku pada `'produksi'`. |
| `kompos_keluar_kg` | `DECIMAL(8,2)` | NO | `0.00` | — | Kompos curah (`kg`) yang keluar untuk `'kemas_katalog'` atau `'pakai_internal'`. |
| `produk_id` | `BIGINT UNSIGNED` | YES | `NULL` | `FK` | Referensi ke `produk_budidaya.id` (`ON UPDATE CASCADE`, `ON DELETE SET NULL`). Wajib terisi saat `'kemas_katalog'`, `NULL` saat `'produksi'` / `'pakai_internal'`. |
| `catatan` | `TEXT` | YES | `NULL` | — | Catatan batch atau keterangan mitra kebun/pembibitan pada `'pakai_internal'`. |
| `created_at` | `TIMESTAMP` | YES | `NULL` | — | Timestamp pencatatan. |
| `updated_at` | `TIMESTAMP` | YES | `NULL` | — | Timestamp pembaruan. |

---

### 2.4 Tabel `produk_budidaya` (Domain: Katalog & Transaksi)
Katalog produk budidaya & pupuk kemasan siap tukar poin dalam satuan unit (`pcs`) (`FC 6`).

| Kolom | Tipe MySQL | Null | Default | Key / Index | Aturan & Alasan Desain |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Primary key produk katalog. |
| `nama_produk` | `VARCHAR(150)` | NO | — | — | Nama produk (mis. `Pupuk Kompos Padat (1 kg)`). |
| `kategori` | `VARCHAR(100)` | NO | — | `INDEX` | Kategori katalog (mis. `Pupuk Organik`, `Bibit Tanaman`). |
| `deskripsi` | `TEXT` | NO | — | — | Deskripsi detail produk untuk User & Landing Page. |
| `harga_poin` | `INT UNSIGNED` | NO | — | — | Nilai tukar dalam poin (`> 0`). |
| `stok` | `INT UNSIGNED` | NO | `0` | — | Stok siap tukar dalam satuan **`pcs`** (terpisah tegas dari stok kompos curah `kg`). |
| `foto_produk` | `VARCHAR(255)` | YES | `NULL` | — | Path relatif pada disk `public`, mis. `produk/kompos.jpg` (JPG/PNG ≤ 2 MB). |
| `sumber_mitra` | `VARCHAR(150)` | YES | `NULL` | — | Nama mitra offline atau `'Internal Upstrink'`. |
| `kategori_mitra` | `ENUM('Pengumpulan','Budidaya','Benih','Lainnya')` | YES | `NULL` | `INDEX` | Bernilai `NULL` untuk produk `'Internal Upstrink'` (`MANDOR-QA-REPORT.md`). |
| `deleted_at` | `TIMESTAMP` | YES | `NULL` | — | Dukungan `SoftDeletes` (`FC 6`) agar histori `transaksi` tetap utuh. |
| `created_at` | `TIMESTAMP` | YES | `NULL` | — | Timestamp pembuatan produk. |
| `updated_at` | `TIMESTAMP` | YES | `NULL` | — | Timestamp pembaruan produk. |

---

### 2.5 Tabel `transaksi` (Domain: Katalog & Transaksi)
Mencatat penukaran poin oleh User (`1 transaksi = 1 produk`) serta penyelesaian/pembatalan oleh Admin (`FC 7`).

| Kolom | Tipe MySQL | Null | Default | Key / Index | Aturan & Alasan Desain |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Primary key transaksi. |
| `user_id` | `BIGINT UNSIGNED` | NO | — | `FK`, `INDEX(user_id, status)` | Referensi ke `users.id` (`ON UPDATE CASCADE`, `ON DELETE RESTRICT`). |
| `produk_id` | `BIGINT UNSIGNED` | NO | — | `FK`, `INDEX(produk_id, status)` | Referensi ke `produk_budidaya.id` (`ON UPDATE CASCADE`, `ON DELETE RESTRICT`). |
| `qty` | `INT UNSIGNED` | NO | — | — | Jumlah unit (`pcs`) yang ditukar (`>= 1`). |
| `total_poin` | `BIGINT UNSIGNED` | NO | — | — | Dihitung di server: `produk_budidaya.harga_poin * qty`. |
| `status` | `ENUM('Diproses','Selesai','Dibatalkan')` | NO | `'Diproses'` | `INDEX` | *Title Case* sesuai `FC-7.md` & `MANDOR-QA-REPORT.md`. |
| `created_at` | `TIMESTAMP` | YES | `NULL` | — | Waktu penukaran poin. |
| `updated_at` | `TIMESTAMP` | YES | `NULL` | — | Waktu penyelesaian atau pembatalan. |

---

## 3. Matriks Kardinalitas & Referential Integrity

| Parent | Child | Kardinalitas | Kolom FK | Nullability | `ON UPDATE` | `ON DELETE` | Alasan Integritas |
| :--- | :--- | :---: | :--- | :---: | :---: | :---: | :--- |
| `users` | `setoran_limbah` | `1 : 0..N` | `user_id` | `NOT NULL` | `CASCADE` | `RESTRICT` | Melindungi jejak `berat_asli` terverifikasi (dasar `Sampah Siap Olah`) dan audit `poin_didapat`. |
| `users` | `transaksi` | `1 : 0..N` | `user_id` | `NOT NULL` | `CASCADE` | `RESTRICT` | Menjaga histori penukaran & refund poin User agar tidak hilang. |
| `produk_budidaya` | `transaksi` | `1 : 0..N` | `produk_id` | `NOT NULL` | `CASCADE` | `RESTRICT` | Produk yang sudah memiliki riwayat transaksi diarsipkan via `SoftDeletes` (`deleted_at`), tidak di-*hard-delete*. |
| `produk_budidaya` | `produksi_kompos` | `0..1 : 0..N` | `produk_id` | `NULLABLE` | `CASCADE` | `SET NULL` | Jika produk pernah di-*force-delete*, log pengurangan `kompos_keluar_kg` tetap utuh untuk audit `Stok Kompos Curah (kg)`. |

---

## 4. Query SQL Verifikasi Metrik & Pemisahan Stok (`kg` vs `pcs`)

### A. Sampah Siap Olah (`kg`)
```sql
SELECT
    COALESCE((SELECT SUM(berat_asli) FROM setoran_limbah WHERE status = 'Diverifikasi'), 0)
    - COALESCE((SELECT SUM(berat_sampah_diolah) FROM produksi_kompos), 0) AS sampah_siap_olah_kg;
```

### B. Stok Kompos Curah / Gudang Bahan Baku (`kg`)
```sql
SELECT
    COALESCE(SUM(hasil_kompos), 0) AS total_kompos_dihasilkan_kg,
    COALESCE(SUM(kompos_keluar_kg), 0) AS total_kompos_keluar_kg,
    COALESCE(SUM(hasil_kompos), 0) - COALESCE(SUM(kompos_keluar_kg), 0) AS stok_kompos_curah_kg
FROM produksi_kompos;
```

### C. Stok Katalog Produk (`pcs`) — Terpisah dari Gudang Curah (`kg`)
```sql
SELECT
    id,
    nama_produk,
    stok AS stok_pcs,
    harga_poin,
    sumber_mitra,
    kategori_mitra
FROM produk_budidaya
WHERE deleted_at IS NULL
ORDER BY id ASC;
```

### D. Audit Saldo Poin per User (`1 kg = 10 poin`)
```sql
SELECT
    u.id,
    u.name,
    u.poin AS saldo_poin_aktual,
    COALESCE((SELECT SUM(s.poin_didapat) FROM setoran_limbah s WHERE s.user_id = u.id AND s.status = 'Diverifikasi'), 0) AS total_poin_masuk,
    COALESCE((SELECT SUM(t.total_poin) FROM transaksi t WHERE t.user_id = u.id AND t.status IN ('Diproses', 'Selesai')), 0) AS total_poin_terpakai
FROM users u
WHERE u.role = 'user';
```

---

## 5. Daftar Selisih Referensi Awal vs Kontrak QA Final

1. **Tipe kolom berat:** `docs/referensi/bank_sampah_kebun_digital_peta_konsep_simulasi_interaktif.html` (Tab 3) menuliskan `float`, sedangkan kontrak QA final memakai `DECIMAL(8,2)` untuk presisi penimbangan `kg`.
2. **Enum status:** Referensi HTML awal menuliskan huruf kecil (`'menunggu'`, `'diverifikasi'`, `'diproses'`, `'selesai'`), sedangkan kontrak QA final (`FC-0`–`FC-7` & `MANDOR-QA-REPORT.md`) mengunci *Title Case* lengkap dengan status penolakan/pembatalan (`'Menunggu'`, `'Diverifikasi'`, `'Ditolak'` dan `'Diproses'`, `'Selesai'`, `'Dibatalkan'`).
3. **Kolom `produksi_kompos` & `transaksi`:** Referensi HTML awal memakai `jumlah_sampah_kg`/`hasil_kompos_kg` dan `jumlah`, sedangkan kontrak QA final memakai `berat_sampah_diolah`, `hasil_kompos`, `kompos_keluar_kg`, `jenis_aktivitas`, `produk_id` (`produksi_kompos`) serta `qty` (`transaksi`).
4. **Drop Point & Mitra Offline:** `spesifikasi_flowchart_awal_upstrink_fc_1_fc_7.md` menyebut mitra & drop point statis; kontrak QA final menyentralkan daftar 4 kategori mitra offline di `config/mitra.php` (`config('mitra.categories')`).
