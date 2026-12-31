# FC 0 — Peta Arsitektur Keseluruhan & Pencatatan Mitra Offline Terpusat

## 1. Metadata Flowchart

| Komponen | Keterangan |
| :--- | :--- |
| **ID & Nama Flowchart** | `FC 0` — Peta Arsitektur Keseluruhan & Pencatatan Mitra Offline Terpusat |
| **Sistem / Proyek** | **Upstrink** (*Bank Sampah & Kebun Digital — Ekonomi Sirkular*) |
| **Stack Teknologi** | Laravel 12 + MySQL + Blade/Tailwind + Local Storage (`storage/app/public/...`) |
| **Aktor Terlibat** | **Pengunjung** (Publik), **User** (`role='user'`), **Admin** (`role='admin'`), **Sistem** (Middleware, Kalkulasi & Transaksi DB) |
| **Mitra Eksternal** | **Mitra Offline Terpusat** (4 Kategori: `Pengumpulan`, `Budidaya`, `Benih`, `Lainnya` — **tanpa akun, tanpa login, tanpa role, tanpa dashboard**) |
| **5 Tabel Database Inti** | `users`, `setoran_limbah`, `produksi_kompos`, `produk_budidaya`, `transaksi` |
| **Konfigurasi Terpusat** | `config/mitra.php` (daftar mitra terklasifikasi per 4 kategori, ditampilkan di Landing Page *Mitra Kami* & dijadikan referensi operasional Admin) |
| **Aturan Poin Baku** | `1 kg = 10 poin` (`poin_didapat = berat_asli * 10`, hanya saat status `Diverifikasi`) |
| **Pemisahan Gudang & Katalog** | `Stok Kompos Curah / Gudang Bahan Baku (kg)` pada `produksi_kompos` terpisah ketat dari `produk_budidaya.stok (pcs)` |
| **Cakupan Konektor** | `FC 1` (Landing Page), `FC 2` (Auth & Role), `FC 3` (Setor Limbah), `FC 4` (Verifikasi Setoran), `FC 5` (Produksi Kompos & Gudang Curah), `FC 6` (CRUD Katalog), `FC 7` (Katalog & Tukar Poin) |

---

## 2. Legenda Simbol Flowchart Standar

| Simbol Mermaid | Bentuk Visual | Fungsi Standar | Contoh Penggunaan pada `FC 0` |
| :--- | :--- | :--- | :--- |
| `(["..."])` | Oval | **Mulai / Selesai** (Terminal) | `Mulai: Peta Arsitektur Upstrink`, `Selesai: Siklus Ekonomi Sirkular` |
| `["..."]` | Persegi panjang | **Proses sistem** / Aksi terotomasi | `Middleware Auth & Cek Role`, `Aktivitas 'produksi' Kompos Curah (kg)` |
| `[/"..."/]` | Jajar genjang | **Input / Output / Upload** | `Pengunjung Akses Landing Page '/'`, `Input Setoran, Drop Point & Foto Bukti` |
| `{"..."}` | Belah ketupat | **Keputusan / Validasi** (`Ya` / `Tidak`) | `Nilai users.role?`, `Setoran Disetujui?`, `Alokasi Stok Kompos Curah (kg)?` |
| `[("...")]` | Silinder | **Database / Storage** | `DB: users`, `DB: produksi_kompos`, `Config: config/mitra.php` |
| `(("..."))` | Lingkaran | **Konektor antar-FC** (`FC 0`..`FC 7`) | `((FC 1))` sampai `((FC 7))` |

---

## 3. Diagram Alir Arsitektur Keseluruhan (`FC 0`)

```mermaid
flowchart TD
    N_START(["Mulai: Peta Arsitektur Upstrink"]) --> IO_PUBLIC[/"Pengunjung Akses Landing Page '/'"/]
    IO_PUBLIC --> C_FC1(("FC 1"))
    C_FC1 --> P_LANDING["Landing Page Publik & Etalase 'Mitra Kami'"]
    P_LANDING --> D_AUTH{"Klik Login / Register?"}

    D_AUTH -->|"Tidak (Mode Publik)"| N_END_PUBLIC(["Selesai: Kunjungan Publik"])
    D_AUTH -->|"Ya"| C_FC2(("FC 2"))

    C_FC2 --> DB_USERS[("DB: users ('id', 'role', 'poin')")]
    DB_USERS --> P_AUTH["Auth & Role Middleware ('auth', 'role')"]
    P_AUTH --> D_ROLE{"Cek users.role?"}

    %% Cabang Role User
    D_ROLE -->|"role = 'user'"| P_USER_DASH["Portal User (Saldo Poin & Riwayat)"]
    P_USER_DASH --> D_USER_ACT{"Pilih Menu User?"}
    D_USER_ACT -->|"Setor Sampah"| C_FC3(("FC 3"))
    D_USER_ACT -->|"Tukar Poin / Belanja"| C_FC7(("FC 7"))

    C_FC3 --> IO_SETOR[/"Input Jenis, Berat Perkiraan, Drop Point & Foto Bukti"/]
    IO_SETOR --> DB_SETORAN[("DB: setoran_limbah & storage/app/public/setoran")]
    DB_SETORAN -->|"Antrean status = 'Menunggu'"| C_FC4(("FC 4"))

    %% Cabang Role Admin
    D_ROLE -->|"role = 'admin'"| P_ADMIN_DASH["Dashboard Admin Upstrink (Pusat Kendali)"]
    P_ADMIN_DASH --> D_ADMIN_MOD{"Pilih Modul Admin?"}
    D_ADMIN_MOD -->|"Verifikasi Setoran"| C_FC4
    D_ADMIN_MOD -->|"Produksi Kompos & Gudang Curah"| C_FC5(("FC 5"))
    D_ADMIN_MOD -->|"CRUD Katalog Produk"| C_FC6(("FC 6"))
    D_ADMIN_MOD -->|"Selesaikan / Batalkan Pesanan"| P_ORDER_ADMIN["Proses Resolusi Pesanan Poin di FC 7"]
    P_ORDER_ADMIN --> C_FC7

    %% Siklus Ekonomi Sirkular Inti: FC 4 -> FC 5 -> FC 6 -> FC 7
    C_FC4 --> P_VERIF["Input berat_asli & Hitung 'poin_didapat = berat_asli * 10'"]
    P_VERIF --> D_VERIF{"Status Verifikasi Setoran?"}
    D_VERIF -->|"Ditolak (Poin = 0)"| N_END_ADMIN(["Selesai: Sesi Operasional Admin"])
    D_VERIF -->|"Diverifikasi (+users.poin & +Sampah Siap Olah kg)"| C_FC5

    C_FC5 --> P_KOMPOS_PROD["Aktivitas 'produksi': Olah Sampah Siap Olah -> hasil_kompos (kg)"]
    P_KOMPOS_PROD --> DB_KOMPOS[("DB: produksi_kompos & Gudang Bahan Baku Curah (kg)")]
    DB_KOMPOS --> D_KOMPOS_OUT{"Alokasi Stok Kompos Curah (kg)?"}

    D_KOMPOS_OUT -->|"'pakai_internal' (Kebun & Pembibitan)"| N_END_ADMIN
    D_KOMPOS_OUT -->|"'kemas_katalog' (Kurangi kg -> Tambah pcs)"| P_KEMAS["Konversi Curah (kg) ke produk_budidaya.stok (pcs)"]
    P_KEMAS --> C_FC6

    C_FC6 --> P_KATALOG["CRUD Katalog: Sayur, Bibit, Kompos Kemasan ('pcs') + Sumber Mitra"]
    P_KATALOG --> DB_PRODUK[("DB: produk_budidaya ('stok' pcs, 'sumber_mitra', 'kategori_mitra')")]
    DB_PRODUK --> C_FC7

    C_FC7 --> P_REDEEM["Tukar Poin ('Diproses' -> Admin 'Selesai' / 'Dibatalkan')"]
    P_REDEEM --> DB_TRANSAKSI[("DB: transaksi ('qty', 'total_poin', 'status')")]
    DB_TRANSAKSI --> N_END_SIRKULAR(["Selesai: Siklus Ekonomi Sirkular"])

    %% Subgraph 4 Kategori Mitra Offline Terpusat
    subgraph SG_MITRA["Pencatatan Mitra Offline Terpusat (Tanpa Akun, Tanpa Login, Tanpa Dashboard)"]
        P_MITRA_ADMIN["Pengelolaan Terpusat oleh Admin Upstrink"] --> DB_MITRA_CFG[("Config Terpusat: config/mitra.php (4 Kategori)")]
        DB_MITRA_CFG --> P_MITRA_1["1. Kategori 'Pengumpulan' (Drop Point & Pengepul Lokal)"]
        DB_MITRA_CFG --> P_MITRA_2["2. Kategori 'Budidaya' (Kebun Sayur & Lahan Tani)"]
        DB_MITRA_CFG --> P_MITRA_3["3. Kategori 'Benih' (Mitra Pembibitan & Benih Unggul)"]
        DB_MITRA_CFG --> P_MITRA_4["4. Kategori 'Lainnya' (Kemasan, Logistik & Operasional)"]
    end

    P_ADMIN_DASH -.->|"Admin Perbarui Daftar & Relasi Mitra"| P_MITRA_ADMIN
    DB_MITRA_CFG -.->|"Tampil di Section 'Mitra Kami'"| C_FC1
    P_MITRA_1 -.->|"Drop Point pada FC 3"| C_FC3
    P_MITRA_1 -.->|"Penerimaan Fisik pada FC 4"| C_FC4
    P_MITRA_2 -.->|"Pemakaian Internal Kompos pada FC 5"| C_FC5
    P_MITRA_2 -.->|"Sumber Produk Sayur/Budidaya pada FC 6"| C_FC6
    P_MITRA_3 -.->|"Pemakaian Internal Kompos Pembibitan pada FC 5"| C_FC5
    P_MITRA_3 -.->|"Sumber Produk Bibit pada FC 6"| C_FC6
    P_MITRA_4 -.->|"Mitra Pendukung Kemasan/Logistik pada FC 1"| C_FC1
    P_MITRA_4 -.->|"Atribut Sumber Produk pada FC 6"| C_FC6
```

---

## 4. Validasi, Aturan Bisnis & Edge Cases

### A. Arsitektur Mitra Offline Terpusat (Zero Login & Zero Role)
1. **Tanpa Akun, Login, Role, maupun Dashboard Mitra**:
   - Sistem hanya mengenal **2 role autentikasi** pada tabel `users`: `'user'` dan `'admin'`.
   - Seluruh mitra bekerja secara **offline** di lapangan. Pencatatan profil mitra untuk publikasi disimpan secara terpusat di `config/mitra.php` (atau atribut referensi yang dikelola Admin Upstrink) dan ditampilkan di Landing Page (`FC 1`) pada bagian **"Mitra Kami"**.
   - **Alasan Arsitektural**: Menjaga kompleksitas sistem tetap ramping pada 5 tabel inti, menghindari akun pasif yang tidak digunakan pekerja lapangan/petani mitra, serta memusatkan kendali integritas data fisik pada Admin Upstrink.
2. **Pemetaan Tepat 4 Kategori Mitra ke Modul Sistem**:
   - **Pengumpulan**: Digunakan sebagai pilihan `drop_point` pada form setor sampah (`FC 3`) dan titik serah terima/penimbangan fisik saat verifikasi Admin (`FC 4`).
   - **Budidaya**: Digunakan sebagai tujuan pencatatan `pakai_internal` pupuk kompos curah (`FC 5`) dan nilai `sumber_mitra` / `kategori_mitra` pada produk hasil panen/sayur di katalog (`FC 6`).
   - **Benih**: Digunakan sebagai tujuan pencatatan `pakai_internal` kompos untuk media pembibitan (`FC 5`) dan `sumber_mitra` / `kategori_mitra` pada produk bibit di katalog (`FC 6`).
   - **Lainnya**: Digunakan untuk menampilkan mitra pendukung (kemasan, logistik, sarana operasional) di Landing Page (`FC 1`) serta sebagai opsi `sumber_mitra` / `kategori_mitra` pada item katalog terkait (`FC 6`).

### B. Aliran Ekonomi Sirkular & Rumus Terkunci
1. **Konversi Sampah ke Poin User (Terkunci)**:
   - `poin_didapat = berat_asli * 10` (`1 kg = 10 poin`).
   - Poin **tidak** diberikan saat User mengirim form (`FC 3`, status `'Menunggu'`), melainkan hanya saat Admin mengubah status menjadi `'Diverifikasi'` (`FC 4`) berdasarkan `berat_asli`.
2. **Rumus Saldo Sampah Siap Olah (`kg`)**:
   - $$\text{Sampah Siap Olah (kg)} = \sum(\text{setoran\_limbah.berat\_asli WHERE status='Diverifikasi'}) - \sum(\text{produksi\_kompos.berat\_sampah\_diolah})$$
   - Admin tidak dapat mencatat aktivitas `produksi` apabila `berat_sampah_diolah > Sampah Siap Olah (kg)`.
3. **Pemisahan Ketat Gudang Bahan Baku Curah (`kg`) vs Stok Katalog (`pcs`)**:
   - **Gudang Bahan Baku Curah (`kg`)** dikelola di `produksi_kompos` (`FC 5`):
     $$\text{Stok Kompos Curah (kg)} = \sum(\text{produksi\_kompos.hasil\_kompos}) - \sum(\text{produksi\_kompos.kompos\_keluar\_kg})$$
   - **Stok Katalog (`pcs`)** dikelola di `produk_budidaya.stok` (`FC 6` & `FC 7`).
   - **Larangan Mutlak**: Mencatat `hasil_kompos` (`jenis_aktivitas = 'produksi'`) **TIDAK BOLEH** menambah `produk_budidaya.stok` secara otomatis. Penambahan stok produk kompos kemasan pada `produk_budidaya.stok` hanya sah melalui aktivitas eksplisit `jenis_aktivitas = 'kemas_katalog'` yang memotong `Stok Kompos Curah (kg)` terlebih dahulu.

### C. Edge Cases & Mitigasi
- **Akses Lintas Role**: User dengan `role='user'` yang mencoba mengakses URL `/admin/*` (`FC 4`, `FC 5`, `FC 6`) harus ditolak oleh middleware (`403 Forbidden`). Sebaliknya, pengunjung belum login yang mengakses modul transaksi (`FC 3`, `FC 7` checkout) diarahkan ke `FC 2` (Login).
- **Pembatalan Pesanan (`FC 7`)**: Ketika Admin membatalkan transaksi (`status = 'Dibatalkan'`), sistem wajib mengembalikan `users.poin` dan `produk_budidaya.stok (pcs)` — bukan mengembalikan ke `Stok Kompos Curah (kg)` karena produk yang dikembalikan berbentuk kemasan/unit katalog (`pcs`).
- **Perubahan / Nonaktif Data Mitra Offline**: Karena `setoran_limbah.drop_point` dan `produk_budidaya.sumber_mitra` tersimpan sebagai nilai historis string/atribut pada transaksi/produk yang sudah berjalan, menghapus atau mengubah nama mitra di `config/mitra.php` tidak boleh merusak integritas riwayat setoran maupun katalog lama.
- **Anti-Race Condition**: Seluruh mutasi poin, stok curah, dan stok katalog wajib menggunakan database transaction agar saldo tidak pernah menjadi negatif akibat klik ganda atau request bersamaan.

---

## 5. Catatan Implementasi Laravel 12

### A. Struktur 5 Tabel Inti & Konfigurasi Terpusat
1. **`users`**: `id`, `name`, `email`, `password`, `role` (`enum: 'user', 'admin'`), `poin` (`integer/unsigned`, default `0`).
2. **`setoran_limbah`**: `id`, `user_id` (FK -> `users`), `jenis_sampah`, `berat_perkiraan`, `berat_asli` (nullable sampai verifikasi), `drop_point`, `foto_bukti`, `poin_didapat` (default `0`), `catatan`, `status` (`enum: 'Menunggu', 'Diverifikasi', 'Ditolak'`).
3. **`produksi_kompos`**: `id`, `tanggal_olah`, `jenis_aktivitas` (`enum: 'produksi', 'kemas_katalog', 'pakai_internal'`), `berat_sampah_diolah` (`decimal`), `hasil_kompos` (`decimal`), `kompos_keluar_kg` (`decimal`), `produk_id` (nullable FK -> `produk_budidaya`), `catatan`.
4. **`produk_budidaya`**: `id`, `nama_produk`, `kategori`, `deskripsi`, `harga_poin`, `stok` (satuan `pcs`), `foto_produk`, `sumber_mitra` (`nullable` string, mis. nama mitra atau `'Internal Upstrink'`), `kategori_mitra` (`nullable enum: 'Pengumpulan', 'Budidaya', 'Benih', 'Lainnya'` — bernilai `NULL` untuk produk olahan internal Upstrink).
5. **`transaksi`**: `id`, `user_id` (FK -> `users`), `produk_id` (FK -> `produk_budidaya`), `qty` (`pcs`), `total_poin`, `status` (`enum: 'Diproses', 'Selesai', 'Dibatalkan'`).
6. **`config/mitra.php`**: Mengembalikan array terstruktur `categories` dengan 4 kunci kategori baku (`Pengumpulan`, `Budidaya`, `Benih`, `Lainnya`) berisi nama mitra, deskripsi singkat, lokasi/peran, dan status aktif untuk dirender di `FC 1` via `config('mitra.categories')` dan dijadikan opsi dropdown di `FC 3` & `FC 6`.

### B. Routing & Middleware Groups (`routes/web.php`)
- **Publik (`guest` / all)**: `/` (`FC 1` Landing Page & etalase `Mitra Kami` + pratinjau katalog).
- **Auth (`guest` & `auth`)**: `/login`, `/register`, `/logout` (`FC 2`).
- **Grup User (`middleware(['auth', 'role:user'])`)**: Dashboard User, Setor Limbah (`FC 3`), Katalog & Checkout Tukar Poin serta Riwayat Pesanan (`FC 7`).
- **Grup Admin (`middleware(['auth', 'role:admin'])`)**: Dashboard Admin, Verifikasi Setoran (`FC 4`), Produksi Kompos & Gudang Bahan Baku (`FC 5`), CRUD Katalog (`FC 6`), dan Manajemen Status Pesanan (`FC 7`).

### C. Atomisitas Transaksi Database (`DB::transaction`)
- **`FC 4` (Verifikasi)**: Gunakan `DB::transaction()` + `lockForUpdate()` pada baris `setoran_limbah` dan `users` agar status `'Menunggu'` hanya dapat diverifikasi satu kali dan penambahan `users.poin += berat_asli * 10` bersifat atomik.
- **`FC 5` (Produksi & Kemas Katalog)**: Validasi saldo `Sampah Siap Olah (kg)` (untuk `'produksi'`) dan `Stok Kompos Curah (kg)` (untuk `'kemas_katalog'` & `'pakai_internal'`) di dalam `DB::transaction()`. Saat `'kemas_katalog'`, catat `kompos_keluar_kg` di `produksi_kompos` dan increment `produk_budidaya.stok` (`pcs`) dalam satu transaksi yang sama.
- **`FC 7` (Checkout & Pembatalan)**: Gunakan `DB::transaction()` + `lockForUpdate()` pada `users` dan `produk_budidaya` saat checkout (kurangi `users.poin` dan `produk_budidaya.stok`) maupun saat pembatalan oleh Admin (kembalikan `users.poin` dan `produk_budidaya.stok`).
