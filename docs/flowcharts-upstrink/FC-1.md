# FC 1 — Landing Page (Halaman Publik)

Dokumen ini menjelaskan alur sistem untuk **Halaman Publik (Landing Page)** pada platform **Upstrink (Bank Sampah & Kebun Digital — Ekonomi Sirkular)**. Halaman ini menjadi titik masuk utama pengunjung untuk melihat dampak ekonomi sirkular secara *read-only*, memahami alur kerja 4 langkah, meninjau pratinjau katalog budidaya, melihat daftar mitra offline dalam 4 kategori mandiri, serta menavigasi tombol aksi (CTA) sesuai status autentikasi dan peran (*role*).

---

## 1. Metadata Flowchart

| Atribut | Keterangan |
| :--- | :--- |
| **Kode & Nama** | `FC 1` — Landing Page (Halaman Publik) |
| **Aktor** | Pengunjung (Belum Login / `user` / `admin`) |
| **Tujuan** | Menyajikan informasi publik Upstrink secara *read-only* dan mengarahkan CTA ke alur autentikasi atau area peran masing-masing. |
| **Akses Database (Read-Only)** | `setoran_limbah`, `produksi_kompos`, `produk_budidaya` |
| **Sumber Data Terpusat** | `config/mitra.php` (dikelola terpusat oleh Admin Upstrink) |
| **Koneksi Masuk** | Akses langsung URL `/`, navigasi dari `((FC 0))` (Arsitektur Master), `((FC 2))` (redirect setelah Logout), `((FC 6))` (sinkronisasi katalog & mitra publik), atau `((FC 7))` (kembali ke navigasi utama) |
| **Koneksi Keluar** | `((FC 2))`, `((FC 3))`, `((FC 4))`, `((FC 5))`, `((FC 6))`, `((FC 7))` |

---

## 2. Legenda Simbol Flowchart (Standar Mermaid)

| Simbol Mermaid | Bentuk | Fungsi |
| :--- | :--- | :--- |
| `(["..."])` | Oval (Terminator) | Menandai titik **Mulai** atau **Selesai** dari alur proses. |
| `["..."]` | Persegi Panjang | Menandai **Proses Sistem** (query agregasi, pengelompokan data, atau pengalihan rute). |
| `[/"..."/]` | Jajar Genjang | Menandai **Input / Output / Tampilan / Upload** (pembukaan URL atau rendering section halaman). |
| `{"..."}` | Belah Ketupat | Menandai **Keputusan / Validasi** dengan percabangan kondisi (`Ya` / `Tidak` atau cek `role`). |
| `[("...")]` | Silinder | Menandai **Database / Storage / Konfigurasi** (`setoran_limbah`, `produksi_kompos`, `produk_budidaya`, `config/mitra.php`). |
| `(("..."))` | Lingkaran | Menandai **Konektor Antar-FC** untuk melanjutkan alur ke flowchart lain (`FC 2` s.d. `FC 7`). |

---

## 3. Diagram Alir (`FC 1`)

```mermaid
flowchart TD
    N_START(["Mulai"])
    IO_OPEN[/"Buka URL utama '/'"/]

    P_STATS["Hitung Statistik Publik: SUM(berat_asli) WHERE status='Diverifikasi' & SUM(hasil_kompos)"]
    DB_STATS[("DB: setoran_limbah & produksi_kompos")]

    P_KATALOG["Ambil Pratinjau Katalog Budidaya Read-Only (stok pcs)"]
    DB_KATALOG[("DB: produk_budidaya")]

    P_MITRA["Muat Data 'Mitra Kami' dalam 4 Kategori Mandiri"]
    CFG_MITRA[("config/mitra.php (Admin Terpusat)")]

    IO_HERO[/"1. Tampilkan Hero Upstrink, Statistik Dampak & CTA (Mulai Setor / Daftar / Login / Katalog)"/]
    IO_STEPS[/"2. Tampilkan Cara Kerja Ekonomi Sirkular (4 Langkah)"/]
    IO_KATALOG[/"3. Tampilkan Pratinjau Katalog Budidaya (Read-Only, tanpa tombol beli/tukar poin)"/]
    IO_MITRA[/"4. Tampilkan Section 'Mitra Kami': Pengumpulan, Budidaya, Benih, Lainnya (Offline tanpa login)"/]
    IO_FOOTER[/"5. Tampilkan Footer & Informasi Kontak"/]

    D_CTA{"Pengunjung klik tombol aksi (CTA)?"}
    N_END(["Selesai"])

    D_AUTH{"Sudah login (Auth::check)?"}
    C_FC2(("FC 2: Auth & Login/Register"))

    D_ROLE{"Cek role user?"}
    P_TO_USER["Arahkan ke Area User (Setor Limbah / Katalog Poin)"]
    C_USER(("FC 3 / FC 7"))

    P_TO_ADMIN["Arahkan ke Dasbor Admin (Verifikasi / Kompos / Katalog)"]
    C_ADMIN(("FC 4 / FC 5 / FC 6"))

    N_START --> IO_OPEN
    IO_OPEN --> P_STATS
    P_STATS --> DB_STATS
    DB_STATS --> P_KATALOG
    P_KATALOG --> DB_KATALOG
    DB_KATALOG --> P_MITRA
    P_MITRA --> CFG_MITRA
    CFG_MITRA --> IO_HERO

    IO_HERO --> IO_STEPS
    IO_STEPS --> IO_KATALOG
    IO_KATALOG --> IO_MITRA
    IO_MITRA --> IO_FOOTER
    IO_FOOTER --> D_CTA

    D_CTA -- "Tidak (hanya membaca)" --> N_END
    D_CTA -- "Ya" --> D_AUTH

    D_AUTH -- "Belum" --> C_FC2
    D_AUTH -- "Sudah" --> D_ROLE

    D_ROLE -- "role == 'user'" --> P_TO_USER
    P_TO_USER --> C_USER

    D_ROLE -- "role == 'admin'" --> P_TO_ADMIN
    P_TO_ADMIN --> C_ADMIN
```

### Pemetaan Navigasi CTA Keluar (`Koneksi Keluar`)

| Kondisi Pengunjung | Tombol CTA yang Diklik | Tujuan Konektor |
| :--- | :--- | :--- |
| Belum Login (`Auth::guest()`) | *Mulai Setor* / *Daftar* / *Login* / *Lihat Katalog* (aksi transaksi) | `((FC 2))` — Auth, Registrasi & Login |
| Login sebagai `user` | *Mulai Setor Limbah* / *Setor Sekarang* | `((FC 3))` — Setor Limbah (User) |
| Login sebagai `user` | *Katalog & Tukar Poin* / *Dasbor Poin* | `((FC 7))` — Katalog & Penukaran Poin (User) |
| Login sebagai `admin` | *Dasbor Admin* / *Kelola Setoran* | `((FC 4))` — Verifikasi Setoran & Poin (Admin) |
| Login sebagai `admin` | *Gudang Kompos & Olah Sampah* | `((FC 5))` — Produksi Kompos & Gudang Bahan Baku (Admin) |
| Login sebagai `admin` | *Kelola Katalog & Catatan Mitra* | `((FC 6))` — Manajemen Katalog Produk & Mitra Offline (Admin) |

---

## 4. Validasi, Aturan Bisnis & Penanganan Edge Case

1. **Penanganan Katalog Kosong & Statistik Nol (Null-Safe Aggregation)**
   - Saat tabel `setoran_limbah` belum memiliki baris berstatus `'Diverifikasi'` atau `produksi_kompos` masih kosong, fungsi `SUM(...)` pada MySQL mengembalikan `NULL`. Sistem wajib melakukan *casting* atau fallback ke `0` (misalnya `COALESCE(SUM(...), 0)` atau `(float) ...`) agar metrik Hero tampil aman sebagai `0 kg`.
   - Jika tabel `produk_budidaya` belum berisi data atau semua produk berstok `0 pcs`, section *Pratinjau Katalog Budidaya* tidak boleh gagal render; tampilkan *empty state* yang informatif (misalnya *"Katalog produk budidaya sedang disiapkan"*).
   - Jika salah satu dari 4 kategori pada `config/mitra.php` belum memiliki mitra terdaftar, section **Mitra Kami** tetap menampilkan struktur ke-4 kategori dengan keterangan bahwa kategori tersebut belum memiliki mitra aktif.

2. **Batas Akses Publik (*Read-Only Public Boundary*)**
   - Rute `/` hanya melayani permintaan baca (`GET`) dan **tidak melakukan** mutasi data apa pun ke database.
   - Halaman publik **dilarang** menampilkan data pribadi atau transaksional pengguna (`users.email`, `users.poin`, detail `setoran_limbah` milik akun tertentu, maupun data `transaksi`).
   - Section **Pratinjau Katalog Budidaya** bersifat murni informatif (*read-only*): **tidak** menyediakan tombol beli, keranjang, atau tukar poin secara langsung di halaman publik. Penukaran poin hanya dapat dilakukan di `((FC 7))` setelah login sebagai `user`.
   - Aturan konversi poin tetap **`1 kg = 10 poin`** (`poin_didapat = berat_asli × 10`), namun pada Landing Page aturan tersebut hanya disajikan sebagai informasi edukatif pada *Cara Kerja Ekonomi Sirkular (4 Langkah)*, sedangkan perhitungan aktual berjalan di `((FC 4))`.

3. **Mitra Beroperasi Offline (Tanpa Portal Login Mitra)**
   - Section **Mitra Kami** dikelompokkan tegas ke dalam **4 kategori mandiri**: **`Pengumpulan`**, **`Budidaya`**, **`Benih`**, dan **`Lainnya`**.
   - Seluruh mitra beroperasi secara **offline**: **tidak ada** fitur login Mitra, **tidak ada** role `mitra` pada tabel `users`, **tidak ada** dasbor Mitra, dan **tidak ada** tautan autentikasi Mitra di Landing Page maupun Footer.
   - Pencatatan mitra dan relasi operasional (termasuk penandaan `sumber_mitra` dan `kategori_mitra` pada produk) dikelola secara terpusat oleh Admin Upstrink melalui `config/mitra.php` dan `((FC 6))`.

4. **Pemisahan Metrik `Total Kompos Dihasilkan (kg)` vs `Stok Katalog (pcs)`**
   - Statistik di Hero menampilkan **total sampah masuk terverifikasi (`kg`)** dari `SUM(setoran_limbah.berat_asli)` (`status = 'Diverifikasi'`) serta **total kompos dihasilkan (`kg`)** dari `SUM(produksi_kompos.hasil_kompos)`. Angka tersebut merepresentasikan **output produksi curah di Gudang Bahan Baku (`kg`)**.
   - Nilai `hasil_kompos` (`kg`) **tidak pernah** ditambahkan secara otomatis ke `produk_budidaya.stok` (`pcs`).
   - Data yang ditampilkan di *Pratinjau Katalog Budidaya* adalah `produk_budidaya.stok` dalam satuan **`pcs`**, yaitu stok kemasan jadi hasil pengalokasian/pengemasan eksplisit (`jenis_aktivitas = 'kemas_katalog'`) oleh Admin di `((FC 5))`.

---

## 5. Catatan Implementasi Laravel 12

### A. Controller (`App\Http\Controllers\HomeController@index`)
- Rute publik `Route::get('/', [HomeController::class, 'index'])->name('home');`.
- Mengambil statistik agregat langsung di level SQL tanpa memuat seluruh baris model ke memori PHP:
  - `$totalSampahKg = (float) SetoranLimbah::where('status', 'Diverifikasi')->sum('berat_asli');`
  - `$totalKomposKg = (float) ProduksiKompos::sum('hasil_kompos');` *(nilai `hasil_kompos` hanya terisi saat `jenis_aktivitas = 'produksi'`, bernilai `0` untuk aktivitas lain).*
  - `$katalogPratinjau = ProdukBudidaya::select('id', 'nama_produk', 'kategori', 'deskripsi', 'harga_poin', 'stok', 'foto_produk', 'sumber_mitra', 'kategori_mitra')->latest()->take(6)->get();`
  - `$mitraCategories = config('mitra.categories', ['Pengumpulan' => [], 'Budidaya' => [], 'Benih' => [], 'Lainnya' => []]);`

### B. Struktur Section Blade View (`resources/views/landing.blade.php`)
1. **Hero Upstrink & CTA**: Menampilkan judul nilai tambah ekonomi sirkular, kartu ringkasan `totalSampahKg` (kg) & `totalKomposKg` (kg), serta tombol CTA adaptif berbasis `@guest` / `@auth` dan `auth()->user()->role`.
2. **Cara Kerja Ekonomi Sirkular (4 Langkah)**: Langkah 1 Setor Sampah (`FC 3`), Langkah 2 Verifikasi Admin & Poin `1 kg = 10 poin` (`FC 4`), Langkah 3 Pengolahan Kompos & Kebun (`FC 5`), Langkah 4 Tukar Poin Produk Budidaya (`FC 7`).
3. **Pratinjau Katalog Budidaya**: Grid kartu *read-only* menampilkan `foto_produk` (dari `storage/app/public/...`), `nama_produk`, `kategori`, `harga_poin`, `stok` (`pcs`), serta label `sumber_mitra` bila tersedia — tanpa form transaksi atau tombol tukar poin.
4. **Mitra Kami (4 Kategori Mandiri)**: Menampilkan 4 kelompok terpisah (*Pengumpulan*, *Budidaya*, *Benih*, *Lainnya*) beserta status kemitraan offline tanpa tautan login.
5. **Footer & Informasi Kontak**: Menampilkan lokasi drop point, kontak Admin Upstrink, dan tautan navigasi publik/autentikasi standar (`user` & `admin`).

### C. Optimasi Query & Performa
- **Agregasi di Database**: Gunakan `->sum(...)` di Eloquent/Query Builder, hindari `->get()->sum(...)` agar tidak terjadi pemuatan data berlebih (*over-fetching*).
- **Seleksi Kolom & Limitasi**: Batasi kolom dengan `select(...)` dan jumlah pratinjau dengan `take(6)` pada `produk_budidaya`.
- **Tanpa Eager Loading Relasi Berat**: Karena Landing Page tidak merender data pemilik setoran (`users`) maupun riwayat `transaksi`, tidak diperlukan relasi `with(...)` tambahan.
- **Caching Opsional**: Statistik publik (`totalSampahKg` & `totalKomposKg`) dapat dibungkus `Cache::remember('landing_public_stats', now()->addMinutes(5), ...)` dan di-invalidate melalui `Cache::forget('landing_public_stats')` saat Admin memverifikasi setoran (`FC 4`) atau mencatat produksi kompos (`FC 5`).
