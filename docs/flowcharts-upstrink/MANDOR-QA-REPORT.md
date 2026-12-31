# MANDOR QA REPORT — Audit Lintas-Flowchart Upstrink (`FC 0` – `FC 7`)

**Auditor:** Bot Mandor (Orchestrator & Anti-Slop QA Lead)  
**Target Direktori:** `c:\Users\LENOVO\Music\upstrink\docs\flowcharts-upstrink\` (`FC-0.md` s.d. `FC-7.md`)  
**Kebijakan Cakupan:** Audit ketat seluruh 8 dokumen flowchart terhadap *Single Source of Truth* (SSOT), konsistensi skema 5 tabel inti + `config/mitra.php`, rumus terkunci, 4 kategori mitra offline, validitas sintaks Mermaid, konektivitas lintas-FC, dan *edge cases* Laravel 12. Direktori `./docs/referensi/` tidak disentuh.

---

## 1. Ringkasan Status Lulus per Flowchart (`FC 0` – `FC 7`)

| Kode | Nama Flowchart | Node / Edge Mermaid | Status Awal | Status Akhir (Pasca-Revisi) | Ringkasan Catatan Audit |
| :--- | :--- | :---: | :---: | :---: | :--- |
| **`FC 0`** | Peta Arsitektur Keseluruhan & Pencatatan Mitra Offline Terpusat | 40 node / 54 edge | Revisi Minor | **PASS** | Diselaraskan path `storage/app/public/setoran`, atribut nullable `sumber_mitra` / `kategori_mitra`, dan struktur `config('mitra.categories')`. |
| **`FC 1`** | Landing Page (Halaman Publik) | 22 node / 21 edge | Revisi Minor | **PASS** | Dilengkapi metadata `Koneksi Masuk` (`((FC 2))`, `((FC 6))`, `((FC 7))`) agar simetris dengan konektor keluar dari flowchart lain. |
| **`FC 2`** | Autentikasi, Otorisasi Role & Logout (Middleware) | 36 node / 39 edge | Revisi Sedang | **PASS** | Ditambahkan jalur navigasi Admin menuju `((FC 7))` (Manajemen Pesanan) dan diperbaiki atribusi modul `FC 6` vs `FC 7` di Section 5. |
| **`FC 3`** | Setor Limbah & File Upload (Sisi User) | 24 node / 26 edge | Revisi Sedang | **PASS** | Diseragamkan `config('mitra.categories.Pengumpulan', [])` dan urutan atomik `destroy()` (`DB::transaction` + `lockForUpdate` sebelum hapus file fisik). |
| **`FC 4`** | Verifikasi Setoran & Penambahan Poin (Swimlane Admin ↔ Sistem) | 27 node / 28 edge | Revisi Minor | **PASS** | Dirapikan posisi deklarasi edge konektor masuk (`C_IN2`, `C_IN3`) setelah definisi node `N_START` agar bebas *forward-reference warning*. |
| **`FC 5`** | Produksi Kompos & Gudang Bahan Baku Curah (Sisi Admin) | 30 node / 34 edge | **PASS** | **PASS** | Rumus `Sampah Siap Olah`, `Stok Kompos Curah (kg)`, pemisahan ketat dari `produk_budidaya.stok (pcs)`, dan `DB::transaction` terverifikasi bersih. |
| **`FC 6`** | Manajemen Katalog Produk Budidaya (CRUD Admin + File Upload) | 40 node / 48 edge | Revisi Sedang | **PASS** | Dihilangkan nilai `'Internal'` dari enum `kategori_mitra` (tetap murni 4 kategori baku / `NULL` untuk internal Upstrink) dan diperbaiki urutan Update foto (`simpan baru -> update DB -> hapus lama`). |
| **`FC 7`** | Katalog, Tukar Poin & Penyelesaian Pesanan (User ↔ Sistem ↔ Admin) | 33 node / 32 edge | Revisi Minor | **PASS** | Dihubungkan node `DB_TRANSAKSI` ke alur `P_ADM_OPEN --> DB_TRANSAKSI --> IO_ADM_LIST` serta dipertegas label guard `lockForUpdate & cek status=='Diproses'` pada aksi Admin. |

---

## 2. Matriks Audit Lintas-FC

### A. Rumus Poin & Metrik Gudang Terkunci
| Aturan Terkunci | Rumus / Ketentuan Baku | Cakupan Verifikasi | Status |
| :--- | :--- | :--- | :---: |
| **Konversi Poin Tunggal** | `1 kg = 10 poin` (`poin_didapat = berat_asli * 10` saat status `'Diverifikasi'`, pembulatan `PHP_ROUND_HALF_UP`) | `FC 0`, `FC 1`, `FC 2`, `FC 3`, `FC 4`, `FC 7` (nol rumus alternatif ditemukan) | **PASS** |
| **Sampah Siap Olah (`kg`)** | `SUM(setoran_limbah.berat_asli WHERE status='Diverifikasi') - SUM(produksi_kompos.berat_sampah_diolah)` | `FC 0`, `FC 4`, `FC 5` | **PASS** |
| **Stok Kompos Curah / Gudang Bahan Baku (`kg`)** | `SUM(produksi_kompos.hasil_kompos) - SUM(produksi_kompos.kompos_keluar_kg)` | `FC 0`, `FC 5` | **PASS** |
| **Pemisahan Gudang (`kg`) vs Katalog (`pcs`)** | `hasil_kompos` tidak pernah menambah `produk_budidaya.stok`; transfer hanya lewat `jenis_aktivitas = 'kemas_katalog'` di `FC 5` | `FC 0`, `FC 1`, `FC 4`, `FC 5`, `FC 6`, `FC 7` | **PASS** |

### B. Skema 5 Tabel Inti, `config/mitra.php`, Enum & 4 Kategori Mitra Offline
| Komponen | Nilai / Struktur Baku | Verifikasi Lintas-FC | Status |
| :--- | :--- | :--- | :---: |
| **5 Tabel Inti** | `users`, `setoran_limbah`, `produksi_kompos`, `produk_budidaya`, `transaksi` | Konsisten di `FC 0`–`FC 7` tanpa tabel tambahan tak resmi | **PASS** |
| **Kolom Kunci** | `berat_asli`, `poin_didapat`, `berat_sampah_diolah`, `hasil_kompos`, `kompos_keluar_kg`, `jenis_aktivitas`, `produk_id`, `drop_point`, `sumber_mitra`, `kategori_mitra`, `qty`, `total_poin` | Seluruh kolom terverifikasi persis di diagram, aturan bisnis, dan catatan Laravel | **PASS** |
| **Enum Status (Case-Sensitive)** | `Menunggu`, `Diverifikasi`, `Ditolak` (`setoran_limbah`); `Diproses`, `Selesai`, `Dibatalkan` (`transaksi`) | 0 pelanggaran huruf besar/kecil pada literal status di seluruh 8 file | **PASS** |
| **Role Autentikasi** | Hanya `'user'` dan `'admin'` (**nol** role `'mitra'`, nol login mitra, nol dashboard mitra) | Ditegakkan di `FC 0`, `FC 1`, `FC 2`, `FC 3`, `FC 4`, `FC 5`, `FC 6` | **PASS** |
| **4 Kategori Mitra Offline** | `Pengumpulan`, `Budidaya`, `Benih`, `Lainnya` via `config('mitra.categories')` | Konsisten di `FC 0`, `FC 1`, `FC 3`, `FC 4`, `FC 5`, `FC 6` | **PASS** |

### C. Konektor Antar-FC (`FC 0` – `FC 7`)
| Asal | Tujuan | Jalur / Konteks | Simetri & Bukti Node | Status |
| :--- | :--- | :--- | :--- | :---: |
| `FC 0` | `FC 1`..`FC 7` | Peta arsitektur master | `C_FC1`..`C_FC7` terpetakan utuh | **PASS** |
| `FC 1` | `FC 2`, `FC 3`/`FC 7`, `FC 4`/`FC 5`/`FC 6` | CTA Landing Page berdasarkan status auth & role | `C_FC2`, `C_USER`, `C_ADMIN` | **PASS** |
| `FC 2` | `FC 1`, `FC 3`, `FC 4`, `FC 5`, `FC 6`, `FC 7` | Logout ke `FC 1`; User ke `FC 3` & `FC 7`; Admin ke `FC 4`, `FC 5`, `FC 6`, `FC 7` | `FC1_OUT`, `FC3_OUT`–`FC7_OUT` | **PASS** |
| `FC 3` | `FC 4` | Pengajuan setoran `'Menunggu'` masuk antrean verifikasi Admin | `CONN_FC4` <-> `C_IN3` di `FC 4` | **PASS** |
| `FC 4` | `FC 5` | Setoran `'Diverifikasi'` menambah `Sampah Siap Olah (kg)` | `C_OUT5` <-> `C_FROM_FC` di `FC 5` | **PASS** |
| `FC 5` | `FC 6`, `FC 7` | Alokasi `'kemas_katalog'` menambah `produk_budidaya.stok (pcs)` | `C_TO_FC67` <-> `C_IN_FC5` di `FC 6` | **PASS** |
| `FC 6` | `FC 1`, `FC 7` | CRUD katalog tampil di pratinjau publik & siap ditukar poin | `C_OUT_FC1`, `C_OUT_FC7` <-> `C_FC6` di `FC 7` | **PASS** |
| `FC 7` | `FC 1` | Navigasi kembali dari riwayat transaksi ke Landing Page | `C_FC1` <-> `Koneksi Masuk` di `FC 1` | **PASS** |

### D. Edge Cases, Keamanan & Sintaks Mermaid
| Kriteria Audit | Bukti Verifikasi | Status |
| :--- | :--- | :---: |
| **Upload File (`JPG/PNG <= 2 MB`)** | `FC 3` (`D_VALID`, `mimes:jpg,jpeg,png`, `max:2048`) & `FC 6` (`D_VAL_CREATE`, `D_VAL_EDIT`, `mimes:jpg,jpeg,png`, `max:2048`) | **PASS** |
| **Direktori Storage Spesifik** | `storage/app/public/setoran` (`FC 0`, `FC 3`) dan `storage/app/public/produk` (`FC 6`) | **PASS** |
| **Hapus Foto Lama / Batalkan `Menunggu`** | `FC 3` (`P_TX_DEL` -> `DB_DELETE` -> `P_DEL_FILE` -> `ST_DEL`); `FC 6` (`ST_SAVE_NEW` -> `DB_UPDATE_PROD_NEW` -> `ST_DEL_OLD`; `ST_DEL_FOTO` pada delete) | **PASS** |
| **Proteksi Middleware `403 Forbidden`** | `FC 2` (`C_ADM_CHK`, `C_USR_CHK`, `C_403`, `abort(403, ...)`) & `FC 0` | **PASS** |
| **Blokir Hapus Produk `Diproses`** | `FC 6` (`D_TRX_PROSES` + `Transaksi::where(...)->where('status', 'Diproses')->exists()`) | **PASS** |
| **`DB::transaction` + `lockForUpdate()`** | `FC 4` (approve/reject), `FC 5` (produksi/alokasi), `FC 7` (redeem, selesaikan, batalkan+refund) | **PASS** |
| **Validitas Sintaks & 6 Simbol Mermaid** | Seluruh 8 blok Mermaid lolos pemeriksaan: 0 node ID `end`, 0 kutip ganda tak ter-escape, 0 `<huruf`, 0 *unclosed subgraph*, 0 *dangling arrow*, 0 non-terminal *dead-end* | **PASS** |

---

## 3. Daftar Temuan Konkret & Revisi yang Telah Dilakukan

1. **Inkonsistensi Enum `kategori_mitra` antara `FC 0` dan `FC 6`**
   - **Temuan:** `FC-0.md` (baris 152 lama) mendefinisikan `kategori_mitra` dengan 4 kategori (`Pengumpulan`, `Budidaya`, `Benih`, `Lainnya`), sedangkan `FC-6.md` (node `IO_CREATE_FORM`, Section 4.5, dan Section 5 `StoreProdukRequest`) memasukkan `'Internal'` sebagai nilai `kategori_mitra` (`required|in:Budidaya,Benih,Lainnya,Internal`) dan menghilangkan `'Pengumpulan'`.
   - **Revisi:** `FC-0.md` (baris 153) dan `FC-6.md` (baris 43, 98, 117, 133–134) diseragamkan sehingga `kategori_mitra` hanya menerima 4 kategori baku (`Pengumpulan`, `Budidaya`, `Benih`, `Lainnya`) dengan tipe `nullable` (`NULL` khusus produk olahan internal Upstrink yang memakai `sumber_mitra = 'Internal Upstrink'`).

2. **Ketidaksinkronan Kunci `config/mitra.php` di `FC 0`, `FC 1`, `FC 3`, dan `FC 6`**
   - **Temuan:** `FC-1.md` mengakses `config('mitra.categories', ...)`, sedangkan `FC-3.md` (baris 93 lama) memanggil `config('mitra.pengumpulan')` (huruf kecil, tanpa `.categories`) dan `FC-6.md` (baris 142 lama) memanggil `config('mitra')`.
   - **Revisi:** Diseragamkan di `FC-0.md` (baris 155), `FC-3.md` (baris 98: `config('mitra.categories.Pengumpulan', [])`), dan `FC-6.md` (baris 145: `config('mitra.categories')`).

3. **Jalur Admin ke `FC 7` & Atribusi Modul pada `FC 2`**
   - **Temuan:** Pada `FC-2.md` Subgraph B, `B_ADMIN_GO` hanya mengarah ke `FC4_OUT`, `FC5_OUT`, `FC6_OUT` (belum menyambung ke `FC7_OUT` untuk manajemen pesanan), serta Section 5.4 (baris 160 lama) keliru mengelompokkan manajemen *pesanan* ke `FC 6`.
   - **Revisi:** Ditambahkan edge `B_ADMIN_GO --> FC7_OUT` pada `FC-2.md` (baris 84), diperjelas `Koneksi Masuk` dari redirect Middleware Guard (`FC 3`–`FC 7`), dan dipisahkan penyebutan modul `FC 6` (katalog & mitra offline) vs `FC 7` (penyelesaian/pembatalan pesanan) di Section 5.4.

4. **Kontradiksi Urutan Hapus Foto Lama saat Update di `FC 6`**
   - **Temuan:** Diagram `FC-6.md` (baris 65–67 lama) menjalankan `ST_DEL_OLD` (*hapus foto lama*) sebelum `ST_SAVE_NEW` (*simpan foto baru*) dan `DB_UPDATE_PROD`, bertentangan dengan aturan pada Section 4.2 yang mewajibkan simpan foto baru & commit DB sukses terlebih dahulu sebelum menghapus foto lama.
   - **Revisi:** Diperbaiki di `FC-6.md` (baris 59–66 & 84–91) menjadi alur `ST_SAVE_NEW --> DB_UPDATE_PROD_NEW --> ST_DEL_OLD` agar aman terhadap kegagalan upload/DB dan terbebas dari *redefined node shape*.

5. **Potensi Race Condition Hapus Foto Sebelum Delete Row pada Pembatalan `FC 3`**
   - **Temuan:** Diagram `FC-3.md` (baris 59–61 lama) menghapus file `foto_bukti` (`P_DEL_FILE` -> `ST_DEL`) sebelum `DB_DELETE`. Jika terjadi bersamaan dengan verifikasi Admin di `FC 4`, file foto bisa terhapus meski baris batal dihapus.
   - **Revisi:** Ditambahkan langkah atomik `P_TX_DEL["DB Transaction: lockForUpdate & pastikan status == 'Menunggu'"] --> DB_DELETE` terlebih dahulu sebelum `P_DEL_FILE --> ST_DEL` (`FC-3.md` baris 61–66 dan Section 5 `destroy()`).

6. **Konektor Masuk `FC 1`, Node `DB_TRANSAKSI` Mengambang & Label Guard Admin di `FC 7`, serta Hygiene Sintaks `FC 4` & `FC 0`**
   - **Temuan:** `FC-1.md` Metadata `Koneksi Masuk` belum mencantumkan `((FC 2))`, `((FC 6))`, `((FC 7))`; di `FC-7.md`, node `DB_TRANSAKSI` berderajat masuk 0 (`in=0`) dan aksi Admin (`Selesaikan`/`Batalkan`) belum menampilkan guard `lockForUpdate & status=='Diproses'` di diagram; di `FC-4.md`, edge konektor masuk ditulis sebelum definisi `N_START`; di `FC-0.md` baris 50 lama, path storage masih ditulis umum `storage/app/public/`.
   - **Revisi:** Dilengkapi `Koneksi Masuk` di `FC-1.md` (baris 16) dan `FC-7.md` (baris 12); dihubungkan `P_ADM_OPEN --> DB_TRANSAKSI --> IO_ADM_LIST` serta ditambahkan `P_ADM_SELESAI` & label guard pada `P_ADM_BEGIN_TX` di `FC-7.md` (baris 82–105); dirapikan urutan edge `C_IN2`/`C_IN3` di `FC-4.md` (baris 38–39 & 75–76); dan dispesifikkan `storage/app/public/setoran` di `FC-0.md` (baris 56).

---

## 4. Rekomendasi Integrasi ke `index.html`

Untuk menyajikan `FC 0` s.d. `FC 7` secara interaktif dan bebas error render di `index.html` (viewer dokumentasi statis berbasis Mermaid.js):

1. **Gunakan Mermaid ESM Terbaru (v11+) dengan `securityLevel: 'strict'` & `startOnLoad: false`:**
   - Render ulang diagram secara terprogram (`mermaid.render(...)`) setiap kali tab `FC 0`–`FC 7` dipilih agar diagram dalam tab tersembunyi (*display: none*) tidak mengalami kegagalan kalkulasi dimensi SVG (`getBBox()` zero-width).
2. **Sediakan Navigasi Tab/Sidebar Urut `FC 0` → `FC 7` + Deep-Link Konektor:**
   - Petakan tombol tab ke setiap kode (`FC 0` sebagai tab default *Arsitektur Master*), sertakan badge ringkas aktor (`Publik`, `User`, `Admin`, `Swimlane`), dan sediakan tautan cepat antar-tab sesuai metadata `Koneksi Masuk` / `Koneksi Keluar`.
3. **Sertakan Panel Legenda 6 Simbol Standar & Ringkasan SSOT Global:**
   - Tampilkan legenda 6 simbol (`(["..."])`, `["..."]`, `[/"..."/]`, `{"..."}`, `[("...")]`, `(("..."))`) serta *pinned summary bar* berisi rumus poin (`1 kg = 10 poin`), 5 tabel inti, dan status 4 kategori mitra offline agar pembaca tidak perlu berpindah dokumen saat meninjau alur teknis.
4. **Dukungan Zoom/Pan & Ekspor SVG/PNG:**
   - Bungkus kontainer SVG hasil render dengan kontrol Zoom In / Zoom Out / Reset (`svg-pan-zoom` atau CSS transform wrapper), terutama untuk `FC 0`, `FC 5`, `FC 6`, dan `FC 7` yang memiliki 30–40 node agar tetap terbaca tajam di layar laptop maupun presentasi.
