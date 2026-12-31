# Spesifikasi Flowchart Awal — Upstrink (Bank Sampah & Kebun Digital)

Dokumen ini merupakan *Single Source of Truth* untuk merancang diagram alir (*flowchart*) proyek **Final Project Pemrograman Web Lanjut (PWL)** berbasis **Laravel 12** dengan konsep **Ekonomi Sirkular**.

---

## Aturan Terkunci (Update Tambahan)
1. **Aturan Poin:** `1 kg = 10 poin` (`poin_didapat = berat_asli × 10`).
2. **Mitra Terpisah (Offline):** Mitra dibagi menjadi 4 kategori mandiri (**Pengumpulan**, **Budidaya**, **Benih**, dan **Lainnya**). Seluruh mitra beroperasi *offline* (tanpa akun login, *role*, atau dasbor khusus Mitra). Pencatatan operasional terpusat di Admin Upstrink, dan ditampilkan per kategori di section *Mitra Kami* pada *Landing Page*.
3. **Sinkronisasi Stok Kompos (Gudang Bahan Baku):**
   * **Sampah Siap Olah (kg):** `SUM(setoran_limbah.berat_asli WHERE status='Diverifikasi') - SUM(produksi_kompos.berat_sampah_diolah)`.
   * **Stok Kompos Curah / Gudang Bahan Baku (kg):** total kompos mentah/curah hasil olahan dari tabel `produksi_kompos` yang siap dipakai (baik untuk dikemas menjadi produk `Pupuk Kompos Padat (1 kg)` di katalog maupun dipakai internal sebagai campuran `Media Tanam Organik` dan pemupukan kebun bibit/sayur).

---

## Legenda Simbol (Standar Gambar)
* **`( )` Oval:** Mulai / Selesai
* **`[ ]` Persegi Panjang:** Proses sistem / aksi
* **`[/ /]` Jajar Genjang:** Input form, unggah file, atau tampilan ke layar
* **`{ }` Belah Ketupat:** Percabangan / validasi (`Ya` / `Tidak`)
* **`[( )]` Silinder:** Baca / tulis tabel database atau `storage`
* **`((FC X))` Lingkaran Kecil:** Konektor lanjut ke flowchart lain

---

## Peta Koneksi Antar 7 Flowchart

```text
[FC 1: Landing Page]
        │
        ▼ (Klik Daftar / Login / Setor / Tukar)
[FC 2: Auth & Role Middleware]
   ├── role = user ──► [FC 3: Setor Limbah] ────────────┐
   │                   [FC 7: Katalog & Tukar Poin] ◄─┐ │
   │                                                  │ ▼
   └── role = admin ─► [FC 4: Verifikasi & Poin] ◄────┼─┘
                              │ (Sampah Siap Olah)    │
                              ▼                       │
                       [FC 5: Produksi Kompos] ───────┘ (Stok Kompos bertambah)
                       [FC 6: CRUD Katalog Produk] ───┘
```

---

## FC 1: Landing Page (Halaman Publik)
* **Aktor:** Pengunjung (belum login maupun sudah login)
* **Akses DB:** Baca `produk_budidaya`, agregasi ringkas `setoran_limbah` & `produksi_kompos`

```text
(Mulai)
  │
  ▼
[/Buka URL utama "/" /]
  │
  ▼
[Ambil statistik publik: total sampah masuk & total kompos dihasilkan]
  ◄── [(setoran_limbah, produksi_kompos)]
[Ambil cuplikan produk katalog (read-only)]
  ◄── [(produk_budidaya)]
  │
  ▼
[/Tampilkan Halaman Berurutan:
  1. Hero Upstrink + tombol CTA (Mulai Setor / Daftar)
  2. Cara Kerja Ekonomi Sirkular (4 langkah)
  3. Pratinjau Katalog Budidaya (tanpa tombol beli/tukar)
  4. Section "Mitra Kami" (kartu/logo statis, tanpa DB)
  5. Footer & informasi kontak /]
  │
  ▼
{Pengunjung klik tombol aksi
 (Setor / Tukar / Katalog Lengkap / Login / Daftar)?}
  ├── Tidak (hanya membaca) ──► (Selesai)
  └── Ya ──► {Sudah login?}
               ├── Belum ──► ((FC 2: Auth & Login/Register))
               └── Sudah ──► {Cek role user?}
                               ├── user  ──► [Arahkan ke Halaman User] ──► ((FC 3 / FC 7))
                               └── admin ──► [Arahkan ke Dasbor Admin] ──► ((FC 4 / FC 5 / FC 6))
```

---

## FC 2: Autentikasi, Otorisasi Role & Logout (Middleware)
* **Aktor:** Pengunjung, User, Admin
* **Akses DB:** `users`

```text
(Mulai)
  │
  ▼
{Pilih jalur?}
  │
  ├── [A] Register
  │     └── [/Isi nama, email, password, konfirmasi password/]
  │           └── {Valid & email belum terdaftar?}
  │                 ├── Tidak ──► [/Tampilkan error validasi/] ──► (kembali ke form Register)
  │                 └── Ya ──► [Hash password, set role='user', poin=0]
  │                              ──► [(Simpan ke users)]
  │                              ──► [Arahkan ke Login + pesan sukses] ──► (ke jalur B)
  │
  ├── [B] Login
  │     └── [/Isi email & password/]
  │           └── {Kredensial cocok di [(users)]?}
  │                 ├── Tidak ──► [/Tampilkan error "Email/password salah"/] ──► (kembali ke Login)
  │                 └── Ya ──► [Buat session login]
  │                              └── {Cek role?}
  │                                    ├── user  ──► [/Dashboard User (tampil poin & menu)/]
  │                                    └── admin ──► [/Dasbor Admin (statistik & Chart.js)/]
  │
  ├── [C] Cek Middleware (setiap akses URL /user/* atau /admin/*)
  │     └── {Sudah login?}
  │           ├── Belum ──► [Redirect ke /login] ──► (ke jalur B)
  │           └── Sudah ──► {Akses /admin/* tapi role != admin?}
  │                           ├── Ya ──► [/Tampilkan 403 Forbidden / tolak akses/] ──► (Selesai)
  │                           └── Tidak ──► [Izinkan masuk ke route tujuan] ──► (Selesai)
  │
  └── [D] Logout
        └── [Hapus session & regenerate CSRF token]
              ──► [Redirect ke Landing Page "/"] ──► ((FC 1))
```

---

## FC 3: Setor Limbah & File Upload (Sisi User)
* **Aktor:** User (sudah login)
* **Akses DB:** `setoran_limbah`, `storage/app/public/setoran`

```text
(Mulai)
  │
  ▼
[User buka menu "Setor Limbah"]
  │
  ▼
{Pilih aktivitas?}
  │
  ├── [Buat Setoran Baru]
  │     └── [/Isi jenis sampah, perkiraan berat (kg), pilih drop point statis,
  │           upload foto bukti limbah/]
  │           └── {Validasi: field terisi, berat > 0,
  │                 file JPG/PNG & ukuran <= 2 MB?}
  │                 ├── Tidak ──► [/Tampilkan pesan error spesifik/] ──► (kembali ke form)
  │                 └── Ya ──► [Simpan file foto ke storage/app/public/setoran]
  │                              ──► [(Simpan ke setoran_limbah:
  │                                    status='Menunggu', berat_asli=null, poin_didapat=0)]
  │                              ──► [/Tampilkan notifikasi "Setoran berhasil diajukan"/]
  │                              ──► ((Lanjut ke antrean Admin di FC 4))
  │
  └── [Lihat / Kelola Riwayat Setoran]
        └── [Baca data milik user_id yang login] ◄── [(setoran_limbah)]
              ──► [/Tampilkan daftar & status (Menunggu / Diverifikasi / Ditolak)/]
              ──► {User klik "Batalkan" pada data?}
                    ├── Tidak ──► (Selesai)
                    └── Ya ──► {Status masih "Menunggu"?}
                                 ├── Tidak ──► [/Tolak: setoran sudah diproses admin/] ──► (Selesai)
                                 └── Ya ──► [Hapus file foto di storage]
                                              ──► [(Hapus baris di setoran_limbah)]
                                              ──► [/Tampilkan pesan "Setoran dibatalkan"/] ──► (Selesai)
```

---

## FC 4: Verifikasi Setoran & Penambahan Poin (Swimlane: Admin ↔ Sistem)
* **Aktor:** Admin & Sistem
* **Akses DB:** `setoran_limbah`, `users`
* **Catatan desain swimlane:** Kolom kiri untuk aksi Admin, kolom kanan untuk proses otomatis Sistem.

```text
(Mulai - Admin)
  │
  ▼
[Admin buka menu "Manajemen Setoran"]
  │
  ▼
[Sistem tampilkan daftar setoran berstatus "Menunggu"] ◄── [(setoran_limbah)]
  │
  ▼
[/Admin pilih satu setoran, cek foto bukti, dan timbang sampah fisik/]
  │
  ▼
{Keputusan Admin: Setoran valid?}
  │
  ├── Tolak ──► [/Admin isi alasan penolakan (opsional)/]
  │               ──► [(Update setoran_limbah: status='Ditolak', catatan)]
  │               ──► [Poin user TIDAK berubah]
  │               ──► [/Status otomatis terlihat di Riwayat User/] ──► (Selesai)
  │
  └── Setujui ──► [/Admin input berat_asli (kg)/]
                    └── {Validasi: berat_asli > 0?}
                          ├── Tidak ──► [/Tampilkan error/] ──► (kembali input berat_asli)
                          └── Ya ──► [Mulai DB Transaction]
                                       ├── [Hitung: poin_didapat = berat_asli × 10]
                                       ├── [(Update setoran_limbah: berat_asli,
                                       │     poin_didapat, status='Diverifikasi')]
                                       └── [(Tambah saldo: users.poin += poin_didapat)]
                                       ──► [Commit Transaction]
                                       ──► [Angka "Sampah Siap Olah" otomatis naik*]
                                       ──► [/Tampilkan notifikasi sukses/]
                                       ──► ((Lanjut ke FC 5: Produksi Kompos))

*Rumus Sampah Siap Olah (dihitung live, bukan input manual):
 SUM(setoran_limbah.berat_asli WHERE status='Diverifikasi') - SUM(produksi_kompos.berat_sampah_diolah)
```

---

## FC 5: Produksi Kompos — Jembatan Hulu-ke-Hilir (Sisi Admin)
* **Aktor:** Admin
* **Akses DB:** `produksi_kompos`, `setoran_limbah`, `produk_budidaya`
* **Sinkronisasi stok:** Memisahkan *Stok Kompos Curah / Gudang Bahan Baku (kg)* dari `produk_budidaya.stok` (kemasan `pcs`).

```text
(Mulai - Admin)
  │
  ▼
[Admin buka menu "Produksi Kompos"]
  │
  ▼
[Sistem hitung "Sampah Siap Olah" & ambil riwayat produksi]
  ◄── [(setoran_limbah, produksi_kompos)]
  │
  ▼
[/Tampilkan sisa Sampah Siap Olah (kg) + form catat batch produksi/]
  │
  ▼
[/Admin input: berat_sampah_diolah (kg), hasil_kompos (kg), tanggal, catatan/]
  │
  ▼
{Validasi:
 1. 0 < berat_sampah_diolah <= Sampah Siap Olah
 2. 0 < hasil_kompos <= berat_sampah_diolah ?}
  ├── Tidak ──► [/Tampilkan error "Jumlah tidak valid / melebihi stok sampah"/]
  │               ──► (kembali ke form produksi)
  └── Ya ──► [Mulai DB Transaction]
               ├── [(Simpan batch baru ke produksi_kompos)]
               └── [Tambah Stok Kompos Curah / Gudang Bahan Baku (kg)]
               ──► [Commit Transaction]
               ──► [Statistik Dasbor Admin & grafik Chart.js otomatis ter-update:
                    - Total Kompos Dihasilkan (all-time) = SUM(hasil_kompos)
                    - Sampah Siap Olah otomatis berkurang]
               ──► [/Tampilkan pesan "Berhasil mengolah sampah menjadi kompos"/]
               ──► ((Alokasi: kemas ke FC 6/FC 7 atau pakai internal))
```

---

## FC 6: Manajemen Katalog Produk Budidaya (CRUD Admin + File Upload)
* **Aktor:** Admin
* **Akses DB:** `produk_budidaya`, `transaksi`, `storage/app/public/produk`

```text
(Mulai - Admin)
  │
  ▼
[Admin buka menu "Katalog Budidaya"]
  ──► [Tampilkan daftar seluruh produk] ◄── [(produk_budidaya)]
  │
  ▼
{Pilih aksi CRUD?}
  │
  ├── [Create / Tambah Produk]
  │     └── [/Isi nama, kategori, deskripsi, harga_poin, stok, upload foto produk/]
  │           └── {Validasi: field lengkap, harga_poin > 0, stok >= 0,
  │                 foto JPG/PNG <= 2 MB?}
  │                 ├── Tidak ──► [/Tampilkan error/] ──► (kembali ke form)
  │                 └── Ya ──► [Simpan foto ke storage/app/public/produk]
  │                              ──► [(Insert ke produk_budidaya)]
  │                              ──► [/Pesan sukses/] ──► (Selesai)
  │
  ├── [Update / Edit Produk]
  │     └── [/Ubah data produk / stok / harga_poin (+ foto baru opsional)/]
  │           └── {Validasi input valid?}
  │                 ├── Tidak ──► [/Tampilkan error/] ──► (kembali ke form edit)
  │                 └── Ya ──► {Upload foto baru?}
  │                              ├── Tidak ──► [Pertahankan path foto lama]
  │                              └── Ya ──► [Hapus foto lama di storage]
  │                                           ──► [Simpan foto baru ke storage]
  │                              ──► [(Update baris di produk_budidaya)]
  │                              ──► [/Pesan sukses/] ──► (Selesai)
  │
  └── [Delete / Hapus Produk]
        └── {Masih ada transaksi berstatus "Diproses" untuk produk ini?}
              ├── Ya ──► [/Tolak hapus: selesaikan/batalkan pesanan aktif dulu/] ──► (Selesai)
              └── Tidak ──► [/Konfirmasi hapus/]
                              ──► [Hapus file foto di storage]
                              ──► [(Hapus baris di produk_budidaya)]
                              ──► [/Pesan sukses/] ──► (Selesai)
```

---

## FC 7: Katalog, Tukar Poin & Penyelesaian Pesanan (Swimlane: User ↔ Sistem ↔ Admin)
* **Aktor:** User, Sistem, Admin
* **Akses DB:** `produk_budidaya`, `users`, `transaksi`
* **Catatan desain swimlane:** Pakai 3 kolom vertikal (kiri **User**, tengah **Sistem**, kanan **Admin**).

```text
[USER]
(Mulai)
  ──► [Buka "Katalog Budidaya"]
  ──► [/Lihat produk, stok real-time, harga poin, & saldo poin saya/]
        ◄── [(produk_budidaya, users)]
  ──► [/Pilih produk, tentukan jumlah (qty >= 1), klik "Tukar Poin"/]
  │
  ▼
[SISTEM]
[Hitung total_poin = harga_poin × qty]
  │
  ▼
{Validasi server:
 qty > 0 AND users.poin >= total_poin AND produk.stok >= qty ?}
  ├── Tidak ──► [/Tampilkan error ("Poin tidak cukup" atau "Stok tidak mencukupi")/]
  │               ──► (Selesai / batal)
  └── Ya ──► [Mulai DB Transaction]
               ├── [(Kurangi saldo: users.poin -= total_poin)]
               ├── [(Kurangi stok: produk_budidaya.stok -= qty)]
               └── [(Insert ke transaksi: user_id, produk_id, qty,
                     total_poin, status='Diproses')]
               ──► [Commit Transaction]
               ──► [/Tampilkan bukti penukaran & status "Diproses" di Riwayat Transaksi User/]
  │
  ▼
[ADMIN]
[Buka menu "Manajemen Pesanan"]
  ──► [Lihat daftar transaksi berstatus "Diproses"] ◄── [(transaksi)]
  ──► {Aksi Admin?}
        ├── [Selesaikan] (barang telah diambil/diterima user)
        │     └── [(Update transaksi: status='Selesai')]
        │           ──► [/Status berubah "Selesai" di Riwayat User/] ──► (Selesai)
        │
        └── [Batalkan] (jika terjadi kendala/stok rusak)
              └── [Mulai DB Transaction]
                    ├── [(Update transaksi: status='Dibatalkan')]
                    ├── [(Refund poin: users.poin += total_poin)]
                    └── [(Kembalikan stok: produk_budidaya.stok += qty)]
                    ──► [Commit Transaction]
                    ──► [/Status berubah "Dibatalkan" & poin kembali di akun User/] ──► (Selesai)
```