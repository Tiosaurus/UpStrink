# FC 6 — Manajemen Katalog Produk Budidaya (CRUD Admin + File Upload)

## 1. Metadata Flowchart

| Atribut | Keterangan |
| :--- | :--- |
| **Kode & Nama** | `FC 6` — Manajemen Katalog Produk Budidaya (CRUD Admin + File Upload) |
| **Aktor** | Admin (`users.role = 'admin'`) |
| **Tabel Database** | `produk_budidaya`, `transaksi` |
| **Konfigurasi & Storage** | `config/mitra.php`, `storage/app/public/produk` |
| **Koneksi Masuk** | Dari `((FC 2))` (Login & Routing Dashboard Admin) dan `((FC 5))` (Alokasi/Pengemasan Kompos ke Katalog) |
| **Koneksi Keluar** | Lanjut ke `((FC 7))` (Penukaran Poin / Katalog Produk User) dan `((FC 1))` (Landing Page Publik — Katalog & Mitra Kami) |

---

## 2. Legenda Simbol Flowchart (Standar)

| Simbol Mermaid | Bentuk | Fungsi |
| :--- | :--- | :--- |
| `(["..."])` | Oval / Kapsul | Titik mulai (`Mulai`) dan selesai (`Selesai`) alur |
| `["..."]` | Persegi Panjang | Proses sistem internal, manipulasi file, atau navigasi halaman |
| `[/"..."/]` | Jajar Genjang | Input pengguna, upload file, dan output tampilan / pesan sistem |
| `{"..."}` | Belah Ketupat | Keputusan, pemilihan aksi, atau validasi (`Ya` / `Tidak`) |
| `[("...")]` | Silinder | Operasi baca/tulis Database (`MySQL`) dan Storage (`storage/app/public/...`) |
| `(("..."))` | Lingkaran | Konektor antar-flowchart (`FC 0` .. `FC 7`) |

---

## 3. Diagram Alir (Flowchart)

```mermaid
flowchart TD
    N_START(["Mulai"]) --> P_MENU["Admin buka menu 'Katalog Budidaya'"]
    C_IN_FC2(("FC 2")) --> P_MENU
    C_IN_FC5(("FC 5")) --> P_INFO_FC5["Info: Stok 'Pupuk Kompos Padat (1 kg)' berasal dari alokasi 'kemas_katalog' FC 5 (satuan pcs, bukan curah kg)"]
    P_INFO_FC5 --> P_MENU

    P_MENU --> DB_READ_PROD[("Baca DB: produk_budidaya")]
    DB_READ_PROD --> IO_LIST[/"Tampilkan daftar produk: nama, kategori, sumber & kategori mitra offline, harga_poin, stok pcs, foto"/]
    IO_LIST --> D_AKSI{"Pilih aksi CRUD?"}

    %% ===================== CREATE =====================
    D_AKSI -->|"Tambah Produk (Create)"| IO_CREATE_FORM[/"Isi nama_produk, kategori, deskripsi, harga_poin, stok pcs, pilih sumber_mitra & kategori_mitra (Budidaya/Benih/Lainnya, atau kosong jika internal Upstrink), upload foto_produk"/]
    IO_CREATE_FORM --> P_NOTE_KOMPOS["Catatan: Stok 'Pupuk Kompos Padat (1 kg)' wajib berasal dari alokasi pengemasan FC 5, bukan input langsung kompos curah"]
    P_NOTE_KOMPOS --> D_VAL_CREATE{"Validasi: field wajib terisi, harga_poin > 0, stok >= 0, foto JPG/PNG <= 2 MB?"}
    D_VAL_CREATE -->|"Tidak"| IO_ERR_CREATE[/"Tampilkan pesan error validasi"/]
    IO_ERR_CREATE --> IO_CREATE_FORM
    D_VAL_CREATE -->|"Ya"| ST_SAVE_CREATE[("Simpan foto ke Storage: storage/app/public/produk")]
    ST_SAVE_CREATE --> DB_INSERT_PROD[("Insert ke DB: produk_budidaya")]
    DB_INSERT_PROD --> IO_SUKSES_C[/"Tampilkan pesan sukses tambah produk"/]
    IO_SUKSES_C --> N_END_C(["Selesai"])

    %% ===================== UPDATE =====================
    D_AKSI -->|"Edit Produk (Update)"| IO_EDIT_FORM[/"Ubah data produk, harga_poin, stok pcs, sumber & kategori mitra offline (+ foto_produk baru opsional)"/]
    IO_EDIT_FORM --> D_VAL_EDIT{"Validasi: input valid (harga_poin > 0, stok >= 0, jika ada foto baru: JPG/PNG <= 2 MB)?"}
    D_VAL_EDIT -->|"Tidak"| IO_ERR_EDIT[/"Tampilkan pesan error validasi"/]
    IO_ERR_EDIT --> IO_EDIT_FORM
    D_VAL_EDIT -->|"Ya"| D_ADA_FOTO{"Ada upload foto baru?"}
    D_ADA_FOTO -->|"Tidak"| P_KEEP_FOTO["Pertahankan path foto_produk lama"]
    P_KEEP_FOTO --> DB_UPDATE_PROD[("Update baris di DB: produk_budidaya")]
    DB_UPDATE_PROD --> IO_SUKSES_U[/"Tampilkan pesan sukses perbarui produk"/]
    D_ADA_FOTO -->|"Ya"| ST_SAVE_NEW[("Simpan foto baru ke Storage: storage/app/public/produk")]
    ST_SAVE_NEW --> DB_UPDATE_PROD_NEW[("Update baris di DB: produk_budidaya (path foto baru)")]
    DB_UPDATE_PROD_NEW --> ST_DEL_OLD[("Hapus foto lama di Storage: storage/app/public/produk")]
    ST_DEL_OLD --> IO_SUKSES_U
    IO_SUKSES_U --> N_END_U(["Selesai"])

    %% ===================== DELETE =====================
    D_AKSI -->|"Hapus Produk (Delete)"| DB_CEK_TRX[("Baca DB: transaksi berdasarkan produk_id")]
    DB_CEK_TRX --> D_TRX_PROSES{"Masih ada transaksi status='Diproses' untuk produk_id ini?"}
    D_TRX_PROSES -->|"Ya"| IO_TOLAK_DEL[/"Tolak hapus: selesaikan atau batalkan pesanan aktif ('Diproses') terlebih dahulu"/]
    IO_TOLAK_DEL --> N_END_D1(["Selesai"])
    D_TRX_PROSES -->|"Tidak"| IO_KONFIRM_DEL[/"Tampilkan konfirmasi hapus produk"/]
    IO_KONFIRM_DEL --> D_KONFIRM_DEL{"Admin konfirmasi Ya?"}
    D_KONFIRM_DEL -->|"Tidak"| N_END_D2(["Selesai"])
    D_KONFIRM_DEL -->|"Ya"| ST_DEL_FOTO[("Hapus file foto_produk di Storage: storage/app/public/produk")]
    ST_DEL_FOTO --> DB_DELETE_PROD[("Delete baris di DB: produk_budidaya")]
    DB_DELETE_PROD --> IO_SUKSES_D[/"Tampilkan pesan sukses hapus produk"/]
    IO_SUKSES_D --> N_END_D3(["Selesai"])

    %% ===================== KONEKTOR KELUAR =====================
    DB_INSERT_PROD -.->|"Katalog tampil di publik"| C_OUT_FC1(("FC 1"))
    DB_UPDATE_PROD -.->|"Katalog tampil di publik"| C_OUT_FC1
    DB_UPDATE_PROD_NEW -.->|"Katalog tampil di publik"| C_OUT_FC1
    DB_DELETE_PROD -.->|"Katalog tampil di publik"| C_OUT_FC1

    DB_INSERT_PROD -.->|"Produk siap ditukar poin"| C_OUT_FC7(("FC 7"))
    DB_UPDATE_PROD -.->|"Stok & harga poin terbarui"| C_OUT_FC7
    DB_UPDATE_PROD_NEW -.->|"Stok & harga poin terbarui"| C_OUT_FC7
    DB_DELETE_PROD -.->|"Produk dihapus dari penukaran"| C_OUT_FC7
```

---

## 4. Aturan Validasi, Aturan Bisnis & Edge Cases

1. **Validasi Input & Upload File (`foto_produk`)**:
   - Atribut wajib: `nama_produk`, `kategori`, `deskripsi`, `harga_poin` (integer `> 0`), dan `stok` (integer `>= 0`). Atribut `sumber_mitra` dan `kategori_mitra` (`Pengumpulan`, `Budidaya`, `Benih`, `Lainnya`) wajib diisi untuk produk dari mitra offline, sedangkan produk olahan internal Upstrink memakai `sumber_mitra = 'Internal Upstrink'` dengan `kategori_mitra = NULL`.
   - File `foto_produk` wajib diunggah saat **Create**, dan bersifat opsional saat **Update**. Format file dibatasi pada `JPG`, `JPEG`, atau `PNG` dengan ukuran maksimal `2 MB` (`2048 KB`).
   - Jika validasi gagal, sistem mengembalikan Admin ke form terkait beserta pesan error spesifik tanpa mengubah database atau menyimpan file ke storage.

2. **Pencegahan File Yatim (*Orphan Files*) di Storage**:
   - Saat **Update** dengan foto baru: pastikan foto baru berhasil disimpan dan transaksi database sukses sebelum menghapus file foto lama, atau jalankan mekanisme pembersihan jika query `UPDATE` gagal agar tidak ada file tak bertuan di `storage/app/public/produk`.
   - Saat **Delete** produk: cek keberadaan path `foto_produk` di disk `public`; jika ada, hapus file fisik dari `storage/app/public/produk` agar kapasitas penyimpanan tetap bersih.

3. **Integritas Data Historis `transaksi`**:
   - **Pesanan Aktif (`status = 'Diproses'`)**: Produk **tidak boleh dihapus** selama masih ada transaksi berstatus `'Diproses'`. Admin wajib memproses hingga `'Selesai'` atau `'Dibatalkan'` terlebih dahulu di modul transaksi (`FC 7`).
   - **Pesanan Historis (`status = 'Selesai'` atau `'Dibatalkan'`)**: Karena tabel `transaksi` mereferensikan `produk_id`, penghapusan permanen (*hard delete*) pada produk yang sudah memiliki riwayat transaksi akan melanggar *foreign key constraint* (atau merusak riwayat penukaran poin User). Untuk menjaga integritas historis, terapkan `SoftDeletes` (`deleted_at`) pada model `ProdukBudidaya` (dengan mempertahankan file foto untuk histori, atau menghapus aset hanya saat *force delete* pada produk yang belum pernah ditransaksikan) atau nonaktifkan produk dengan mengosongkan `stok = 0`.

4. **Pemisahan Ketat Stok Katalog (`pcs`) vs Gudang Kompos Curah (`kg`) di `FC 5`**:
   - Kolom `produk_budidaya.stok` selalu merepresentasikan jumlah unit/kemasan siap tukar dalam satuan **`pcs`**, bukan kilogram kompos curah.
   - Stok untuk produk `Pupuk Kompos Padat (1 kg)` **tidak boleh** diambil langsung dari angka `produksi_kompos.hasil_kompos`. Penambahan stok kompos kemasan harus berasal dari aktivitas `kemas_katalog` di `((FC 5))` yang memotong `Stok Kompos Curah / Gudang Bahan Baku (kg)` via `kompos_keluar_kg` dan mengonversinya menjadi penambahan `produk_budidaya.stok` (`pcs`).
   - Input atau edit kolom `stok` di `FC 6` ditujukan untuk produk hasil mitra budidaya/benih atau penyesuaian fisik (*stock opname*) unit kemasan yang sudah tersedia.

5. **Atribusi Mitra Offline Tanpa Akun/Login Mitra**:
   - Seluruh mitra bekerja secara **offline** (tidak ada login mitra, tidak ada role `mitra`, dan tidak ada dashboard mitra).
   - Atribusi asal produk dicatat oleh Admin melalui `sumber_mitra` (nama mitra atau `'Internal Upstrink'` untuk produk olahan internal seperti kompos) dan `kategori_mitra` (memakai salah satu dari 4 kategori baku: `Pengumpulan`, `Budidaya`, `Benih`, `Lainnya` — atau `NULL` jika produk internal Upstrink) berdasarkan daftar mitra terkurasi di `config/mitra.php`.
   - Data atribusi ini otomatis ditampilkan di katalog penukaran User (`((FC 7))`) dan section **Mitra Kami / Katalog** di Landing Page (`((FC 1))`).

---

## 5. Catatan Implementasi Laravel 12

- **Controller & Routing**:
  - Gunakan resource controller `App\Http\Controllers\Admin\AdminProdukController` (`index`, `create`, `store`, `edit`, `update`, `destroy`) di bawah route group `prefix('admin')` dengan middleware `['auth', 'role:admin']`.
- **Form Request Validation**:
  - `StoreProdukRequest`:
    - `nama_produk`: `required|string|max:150`
    - `kategori`: `required|string|max:100`
    - `deskripsi`: `required|string`
    - `harga_poin`: `required|integer|min:1`
    - `stok`: `required|integer|min:0`
    - `sumber_mitra`: `nullable|string|max:150` (default `'Internal Upstrink'` jika bukan dari mitra eksternal)
    - `kategori_mitra`: `nullable|in:Pengumpulan,Budidaya,Benih,Lainnya` (wajib diisi jika produk bersumber dari mitra offline; `null` jika produk olahan internal Upstrink)
    - `foto_produk`: `required|image|mimes:jpg,jpeg,png|max:2048`
  - `UpdateProdukRequest`: aturan identik dengan `foto_produk` diubah menjadi `nullable|image|mimes:jpg,jpeg,png|max:2048`.
- **Manajemen File (`Storage::disk('public')`)**:
  - Simpan upload foto menggunakan `$path = $request->file('foto_produk')->store('produk', 'public');` sehingga file tersimpan di `storage/app/public/produk/...`.
  - Hapus file lama saat update/delete menggunakan `Storage::disk('public')->delete($produk->foto_produk)` jika `Storage::disk('public')->exists($produk->foto_produk)` bernilai `true`.
  - Pastikan symbolic link `php artisan storage:link` telah dijalankan agar URL gambar dapat dirender melalui `asset('storage/' . $produk->foto_produk)`.
- **Pengecekan Transaksi & Integrasi Config**:
  - Sebelum menghapus produk di `destroy()`, jalankan validasi:
    `Transaksi::where('produk_id', $produk->id)->where('status', 'Diproses')->exists()`
    dan kembalikan redirect error jika bernilai `true`.
  - Ambil referensi daftar mitra offline (`Pengumpulan`, `Budidaya`, `Benih`, `Lainnya`) dari `config('mitra.categories')` (`config/mitra.php`) agar pilihan `sumber_mitra` dan `kategori_mitra` konsisten dengan tampilan Landing Page (`FC 1`).
