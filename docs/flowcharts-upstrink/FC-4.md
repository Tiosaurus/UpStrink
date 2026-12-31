# FC 4 — Verifikasi Setoran & Penambahan Poin (Swimlane: Admin ↔ Sistem)

> **Konteks Proyek:** Upstrink (*Bank Sampah & Kebun Digital — Ekonomi Sirkular*)  
> **Lingkup:** Proses verifikasi setoran limbah oleh Admin (setujui dengan penimbangan fisik `berat_asli` atau tolak dengan `catatan`), kalkulasi poin atomik (`1 kg = 10 poin`), serta pembaruan metrik `Sampah Siap Olah (kg)`.

---

## 1. Metadata Flowchart

| Atribut | Keterangan |
| :--- | :--- |
| **Kode Flowchart** | `FC 4` |
| **Nama Proses** | Verifikasi Setoran & Penambahan Poin |
| **Aktor** | **Admin** (`users.role = 'admin'`), **Sistem** (Aplikasi Laravel 12 + MySQL) |
| **Tabel Terkait** | `setoran_limbah` (Read/Write), `users` (Read/Write kolom `poin`), `produksi_kompos` (Read-only untuk kalkulasi live metrik `Sampah Siap Olah`) |
| **Koneksi Masuk** | Dari `((FC 2))` *(Autentikasi Admin)* & `((FC 3))` *(Pengajuan Setoran Limbah status `'Menunggu'`)* |
| **Koneksi Keluar** | Lanjut ke `((FC 5))` *(Produksi Kompos & Gudang Bahan Baku)* atau `(["Selesai"])` *(jika setoran ditolak)* |

---

## 2. Legenda Simbol Standar Flowchart

| Simbol Mermaid | Bentuk | Nama Simbol | Fungsi dalam Diagram |
| :--- | :--- | :--- | :--- |
| `(["..."])` | Oval / Kapsul | **Terminator** | Menandai titik mulai (`Mulai`) atau selesai (`Selesai`) suatu alur proses. |
| `["..."]` | Persegi Panjang | **Proses** | Menggambarkan pemrosesan logika sistem, kalkulasi, transaksi, atau aksi terstruktur. |
| `[/"..."/]` | Jajar Genjang | **Input / Output** | Menggambarkan input data dari Admin, pesan validasi, atau tampilan output ke layar. |
| `{"..."}` | Belah Ketupat | **Keputusan / Validasi** | Menggambarkan percabangan kondisi (`Ya` / `Tidak`) berdasarkan validasi atau pemeriksaan fisik. |
| `[("...")]` | Silinder | **Database / Storage** | Menggambarkan operasi baca/tulis pada tabel database MySQL (`setoran_limbah`, `users`). |
| `(("..."))` | Lingkaran | **Konektor** | Menghubungkan alur masuk/keluar antar-flowchart (`FC 2`, `FC 3`, `FC 5`). |

---

## 3. Diagram Alir (Swimlane: Admin ↔ Sistem)

```mermaid
flowchart TB
    C_IN2(("FC 2: Auth Admin"))
    C_IN3(("FC 3: Setoran 'Menunggu'"))

    subgraph ADMIN ["Kolom Kiri: Admin"]
        direction TB
        N_START(["Mulai: Masuk Panel Admin"])
        A_OPEN["Buka Menu 'Manajemen Setoran'"]
        A_INSPECT["Periksa 'foto_bukti' & Timbang Fisik Limbah"]
        D_VALID{"Setoran valid & sesuai fisik?"}
        A_INPUT_CAT[/"Input 'catatan' alasan penolakan (opsional)"/]
        A_INPUT_BERAT[/"Input 'berat_asli' (kg)"/]
        A_NOTIF[/"Terima notifikasi sukses & pantau metrik terbaru"/]
    end

    subgraph SISTEM ["Kolom Kanan: Sistem"]
        direction TB
        S_QUERY[("DB: Query setoran_limbah WHERE status='Menunggu'")]
        S_SHOW[/"Tampilkan antrean setoran beserta 'drop_point' mitra Pengumpulan"/]

        S_DB_REJECT[("DB: setoran_limbah SET status='Ditolak', catatan, berat_asli=NULL, poin_didapat=0")]
        S_NO_POIN["'users.poin' tetap tidak berubah"]
        S_HIST_USER[/"User melihat status 'Ditolak' & 'catatan' di riwayat"/]
        N_END_REJECT(["Selesai"])

        D_CHECK_REQ{"'berat_asli' > 0 AND status masih 'Menunggu'?"}
        S_ERR_VAL[/"Tampilkan error validasi input / status antrean"/]
        S_TX_START["Mulai DB::transaction + lockForUpdate() baris setoran"]
        S_CALC["Hitung 'poin_didapat = berat_asli x 10' (1 kg = 10 poin)"]
        S_DB_SETOR[("DB: setoran_limbah SET berat_asli, poin_didapat, status='Diverifikasi'")]
        S_DB_USERS[("DB: users SET poin = poin + poin_didapat")]
        D_COMMIT{"Commit DB::transaction berhasil?"}
        S_ROLLBACK["Rollback otomatis: batalkan perubahan setoran & poin"]
        S_ERR_SYS[/"Tampilkan pesan gagal sistem ke Admin"/]
        S_METRIC["Update live metrik 'Sampah Siap Olah (kg)'"]
        S_NOTIF[/"Kirim notifikasi verifikasi berhasil"/]
    end

    C_IN2 --> N_START
    C_IN3 --> N_START
    N_START --> A_OPEN
    A_OPEN --> S_QUERY
    S_QUERY --> S_SHOW
    S_SHOW --> A_INSPECT
    A_INSPECT --> D_VALID

    D_VALID -- "Tidak (Tolak)" --> A_INPUT_CAT
    A_INPUT_CAT --> S_DB_REJECT
    S_DB_REJECT --> S_NO_POIN
    S_NO_POIN --> S_HIST_USER
    S_HIST_USER --> N_END_REJECT

    D_VALID -- "Ya (Setujui)" --> A_INPUT_BERAT
    A_INPUT_BERAT --> D_CHECK_REQ
    D_CHECK_REQ -- "Tidak" --> S_ERR_VAL
    S_ERR_VAL --> A_INPUT_BERAT

    D_CHECK_REQ -- "Ya" --> S_TX_START
    S_TX_START --> S_CALC
    S_CALC --> S_DB_SETOR
    S_DB_SETOR --> S_DB_USERS
    S_DB_USERS --> D_COMMIT

    D_COMMIT -- "Tidak (Gagal)" --> S_ROLLBACK
    S_ROLLBACK --> S_ERR_SYS
    S_ERR_SYS --> A_INPUT_BERAT

    D_COMMIT -- "Ya (Sukses)" --> S_METRIC
    S_METRIC --> S_NOTIF
    S_NOTIF --> A_NOTIF
    A_NOTIF --> C_OUT5(("Lanjut ke FC 5: Produksi Kompos"))
```

---

## 4. Aturan Validasi, Logika Bisnis & Edge Cases

1. **Aturan Konversi Poin Tunggal (`1 kg = 10 poin`):**
   - Poin hanya dihitung dari hasil penimbangan fisik aktual oleh Admin:
     $$\text{poin\_didapat} = \text{berat\_asli} \times 10$$
   - `berat_perkiraan` yang diinput nasabah pada `FC 3` bersifat estimasi dan **tidak pernah** dipakai untuk menghitung poin.
2. **Aturan Casting & Pembulatan Desimal `berat_asli`:**
   - Kolom `setoran_limbah.berat_asli` bertipe desimal (mis. `DECIMAL(8,2)`), divalidasi wajib `numeric` dan `> 0` (minimal `0.01` kg).
   - Kolom `setoran_limbah.poin_didapat` dan `users.poin` bertipe bilangan bulat (`INTEGER` / `UNSIGNED BIGINT`).
   - Untuk mencegah artefak floating-point IEEE 754 (mis. `0.3 * 10 = 2.9999999999999996`), lakukan pembulatan eksplisit dengan `PHP_ROUND_HALF_UP`:
     `poin_didapat = (int) round((float) berat_asli * 10, 0, PHP_ROUND_HALF_UP)`.
3. **Pencegahan Race Condition & Double-Verification:**
   - Apabila dua tab/sesi Admin membuka antrean setoran `'Menunggu'` yang sama secara bersamaan, verifikasi kedua wajib ditolak agar nasabah tidak menerima poin ganda.
   - Solusi: bungkus seluruh proses verifikasi (baik Setujui maupun Tolak) di dalam `DB::transaction`, kunci baris target menggunakan `lockForUpdate()`, lalu validasi ulang di dalam transaksi bahwa `$setoran->status === 'Menunggu'` sebelum melakukan perubahan apa pun.
4. **Jaminan Atomicity & Rollback Otomatis:**
   - Operasi update `setoran_limbah` (`berat_asli`, `poin_didapat`, `status = 'Diverifikasi'`) dan penambahan saldo `users.poin` berada dalam satu `DB::transaction`.
   - Jika salah satu query gagal (mis. deadlock atau database error), MySQL otomatis melakukan **rollback** sehingga tidak pernah terjadi status `'Diverifikasi'` tanpa penambahan poin, maupun penambahan poin tanpa status `'Diverifikasi'`.
5. **Aturan Cabang Penolakan (`Ditolak`):**
   - Admin dapat mengisi `catatan` alasan penolakan (opsional, `nullable|string|max:500`), misalnya *"Sampah masih tercampur plastik/logam"* atau *"Foto tidak sesuai fisik"*.
   - Sistem mengubah `status = 'Ditolak'`, menjaga `berat_asli = NULL`, `poin_didapat = 0`, dan **tidak mengubah** `users.poin`.
6. **Konteks Mitra Offline *Pengumpulan* & Pemisahan Stok Gudang:**
   - Kolom `drop_point` pada antrean verifikasi merepresentasikan titik penerimaan fisik dari **mitra offline kategori *Pengumpulan*** (mitra tidak memiliki akun/login maupun dashboard terpisah; seluruh verifikasi terpusat di Admin Upstrink).
   - Verifikasi setoran **hanya** menambah metrik **`Sampah Siap Olah (kg)`**:
     $$\text{Sampah Siap Olah (kg)} = \sum(\text{setoran\_limbah.berat\_asli WHERE status='Diverifikasi'}) - \sum(\text{produksi\_kompos.berat\_sampah\_diolah})$$
   - Proses ini **tidak** menyentuh `Stok Kompos Curah / Gudang Bahan Baku (kg)` maupun `produk_budidaya.stok` (`pcs`).

---

## 5. Catatan Implementasi Laravel 12

- **Controller & Middleware:**
  - Gunakan `App\Http\Controllers\Admin\AdminSetoranController` dengan rute yang dilindungi middleware `auth` dan pemeriksaan peran admin (`role === 'admin'`).
  - Pisahkan aksi ke method `index()` (daftar antrean `'Menunggu'` beserta `drop_point` & filter), `approve(Request $request, SetoranLimbah $setoran)`, dan `reject(Request $request, SetoranLimbah $setoran)`.
- **Validasi Input:**
  - Pada `approve()`: `$validated = $request->validate(['berat_asli' => ['required', 'numeric', 'gt:0', 'max:999999.99']]);`
  - Pada `reject()`: `$validated = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);`
- **Pola `DB::transaction` + `lockForUpdate()`:**
  ```php
  DB::transaction(function () use ($setoran, $validated) {
      $lockedSetoran = SetoranLimbah::query()
          ->whereKey($setoran->id)
          ->lockForUpdate()
          ->firstOrFail();

      if ($lockedSetoran->status !== 'Menunggu') {
          throw ValidationException::withMessages([
              'status' => 'Setoran ini sudah diproses sebelumnya.',
          ]);
      }

      $beratAsli = round((float) $validated['berat_asli'], 2);
      $poinDidapat = (int) round($beratAsli * 10, 0, PHP_ROUND_HALF_UP);

      $lockedSetoran->update([
          'berat_asli'   => $beratAsli,
          'poin_didapat' => $poinDidapat,
          'status'       => 'Diverifikasi',
      ]);

      User::query()
          ->whereKey($lockedSetoran->user_id)
          ->increment('poin', $poinDidapat);
  });
  ```
- **Perhitungan Live Metrik `Sampah Siap Olah (kg)`:**
  - Setelah transaksi commit, controller/komponen dashboard menghitung:
    ```php
    $sampahSiapOlah = (float) SetoranLimbah::where('status', 'Diverifikasi')->sum('berat_asli')
        - (float) ProduksiKompos::sum('berat_sampah_diolah');
    ```
  - Nilai `$sampahSiapOlah` ini menjadi input ketersediaan bahan baku organik pada **FC 5 (Produksi Kompos)**.
