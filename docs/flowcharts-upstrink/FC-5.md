# FC 5 — Produksi Kompos & Gudang Bahan Baku Curah (Sisi Admin)

## 1. Metadata Flowchart

| Atribut | Keterangan |
| :--- | :--- |
| **Kode & Nama Flowchart** | **FC 5** — Produksi Kompos & Gudang Bahan Baku Curah (Sisi Admin) |
| **Aktor** | Admin (`role = 'admin'`) |
| **Tabel Database Terkait** | `setoran_limbah`, `produksi_kompos`, `produk_budidaya` |
| **Koneksi Masuk** | Dari `((FC 2))` (Dasbor & Autentikasi Admin) dan `((FC 4))` (Setoran Limbah Terverifikasi) |
| **Koneksi Keluar** | Terhubung ke `((FC 6))` (Katalog Produk Admin) dan `((FC 7))` (Penukaran Poin / Katalog User) |
| **Tujuan Utama** | Mengelola pengolahan sampah organik terverifikasi menjadi kompos curah di Gudang Bahan Baku (`kg`), serta mendistribusikannya secara eksplisit ke kemasan katalog (`pcs`) atau pemakaian internal kebun/media tanam. |

---

## 2. Legenda Simbol Standar Flowchart

| Simbol Mermaid | Nama Simbol | Fungsi |
| :--- | :--- | :--- |
| `(["..."])` | **Oval (Terminator)** | Menandai titik **Mulai** atau **Selesai** alur proses. |
| `["..."]` | **Persegi Panjang (Process)** | Menunjukkan proses sistem, kalkulasi metrik, atau transaksi basis data. |
| `[/"..."/]` | **Jajar Genjang (Input/Output)** | Menunjukkan input form oleh Admin atau tampilan informasi/pesan error sistem. |
| `{"..."}` | **Belah Ketupat (Decision)** | Menunjukkan percabangan logika, validasi aturan bisnis, atau pilihan aktivitas (`Ya` / `Tidak`). |
| `[("...")]` | **Silinder (Database / Storage)** | Menunjukkan operasi baca/tulis pada tabel MySQL atau media penyimpanan (`storage/app/public/...`). |
| `(("..."))` | **Lingkaran (Connector)** | Menghubungkan alur antar-flowchart (`FC 0` sampai `FC 7`). |

---

## 3. Diagram Alir (Mermaid `flowchart TD`)

```mermaid
flowchart TD
    N_START(["Mulai"]) --> C_FROM_FC(("Dari FC 4 / FC 2"))
    C_FROM_FC --> P_OPEN["Admin buka menu 'Produksi Kompos'"]
    P_OPEN --> DB_READ[("DB: setoran_limbah & produksi_kompos")]
    DB_READ --> P_CALC["Hitung Live Metrik: Sampah Siap Olah (kg) = SUM(berat_asli WHERE status='Diverifikasi') - SUM(berat_sampah_diolah) | Stok Kompos Curah (kg) = SUM(hasil_kompos) - SUM(kompos_keluar_kg)"]
    P_CALC --> IO_SHOW[/"Tampilkan Sampah Siap Olah (kg), Stok Kompos Curah / Gudang Bahan Baku (kg), & riwayat batch"/]
    IO_SHOW --> D_ACT{"Pilih aktivitas Admin?"}

    %% Jalur A: Catat Batch Produksi Kompos
    D_ACT -->|"Jalur A: Catat Batch Produksi Kompos"| IO_IN_A[/"Input: berat_sampah_diolah (kg), hasil_kompos (kg), tanggal_olah, catatan"/]
    IO_IN_A --> D_VAL_A{"Validasi: 0 < berat_sampah_diolah <= Sampah Siap Olah AND 0 < hasil_kompos <= berat_sampah_diolah?"}
    D_VAL_A -->|"Tidak"| IO_ERR_A[/"Tampilkan error validasi stok sampah tidak cukup / nilai tidak valid"/]
    IO_ERR_A --> IO_IN_A
    D_VAL_A -->|"Ya"| P_TX_A["DB Transaction: Kunci data & catat batch produksi kompos curah"]
    P_TX_A --> DB_INS_A[("DB: INSERT produksi_kompos (jenis_aktivitas='produksi', berat_sampah_diolah, hasil_kompos, kompos_keluar_kg=0, tanggal_olah, catatan)")]
    DB_INS_A --> P_COMMIT_A["Commit: Tambah Stok Kompos Curah / Gudang Bahan Baku (kg) & kurangi Sampah Siap Olah (kg); produk_budidaya.stok TIDAK berubah"]
    P_COMMIT_A --> P_DASH

    %% Jalur B: Distribusi / Alokasi Stok Gudang Bahan Baku
    D_ACT -->|"Jalur B: Distribusi / Alokasi Gudang Bahan Baku"| IO_IN_B[/"Pilih jenis alokasi & input jumlah_alokasi_kg + catatan"/]
    IO_IN_B --> D_VAL_B{"Validasi: 0 < jumlah_alokasi_kg <= Stok Kompos Curah (kg)?"}
    D_VAL_B -->|"Tidak"| IO_ERR_B[/"Tampilkan error: Stok Kompos Curah di Gudang Bahan Baku tidak mencukupi"/]
    IO_ERR_B --> IO_IN_B
    D_VAL_B -->|"Ya"| D_TUJUAN{"Tujuan Alokasi?"}

    %% Jalur B(a): Kemas ke Katalog
    D_TUJUAN -->|"(a) Kemas ke Katalog (Pupuk Kompos Padat 1 kg)"| D_VAL_INT{"Validasi: jumlah_alokasi_kg bilangan bulat positif / kelipatan 1 kg?"}
    D_VAL_INT -->|"Tidak"| IO_ERR_INT[/"Tampilkan error: Jumlah kemasan katalog harus bilangan bulat (1 kg = 1 pcs)"/]
    IO_ERR_INT --> IO_IN_B
    D_VAL_INT -->|"Ya"| P_TX_B1["DB Transaction: Konversi qty_kemas = int(jumlah_alokasi_kg) & alokasikan ke katalog"]
    P_TX_B1 --> DB_INS_B1[("DB: INSERT produksi_kompos (jenis_aktivitas='kemas_katalog', kompos_keluar_kg=jumlah_alokasi_kg, produk_id, catatan)")]
    DB_INS_B1 --> DB_UPD_PROD[("DB: UPDATE produk_budidaya SET stok = stok + qty_kemas (pcs)")]
    DB_UPD_PROD --> P_COMMIT_B1["Commit: Kurangi Stok Kompos Curah (kg) & tambah stok katalog (pcs)"]
    P_COMMIT_B1 --> C_TO_FC67(("Terlihat di FC 6 & FC 7"))
    C_TO_FC67 --> P_DASH

    %% Jalur B(b): Pakai Internal
    D_TUJUAN -->|"(b) Pakai Internal (Media Tanam / Kebun)"| IO_IN_B2[/"Catat pemakaian internal (campuran Media Tanam Organik / pemupukan kebun bibit & sayur bersama mitra offline Budidaya/Benih)"/]
    IO_IN_B2 --> P_TX_B2["DB Transaction: Catat pengeluaran kompos curah untuk operasional internal"]
    P_TX_B2 --> DB_INS_B2[("DB: INSERT produksi_kompos (jenis_aktivitas='pakai_internal', kompos_keluar_kg=jumlah_alokasi_kg, produk_id=NULL, catatan)")]
    DB_INS_B2 --> P_COMMIT_B2["Commit: Kurangi Stok Kompos Curah (kg); produk_budidaya.stok tidak berubah otomatis"]
    P_COMMIT_B2 --> P_DASH

    %% Konvergensi Akhir
    P_DASH["Perbarui metrik Dasbor Admin (Total Kompos Dihasilkan = SUM(hasil_kompos), Sampah Siap Olah, Stok Kompos Curah) & data grafik Chart.js"] --> N_END(["Selesai"])
```

---

## 4. Validasi, Aturan Bisnis & Edge Cases

### A. Perbaikan Bug Arsitektur Gudang Kompos (`Screenshot 2026-12-30 212352.png`)
1. **Pemisahan Ketat Bahan Baku Curah (`kg`) vs Stok Katalog Retail (`pcs`):**
   - Pada rancangan awal yang keliru, pencatatan `hasil_kompos` (dalam satuan **kg**) langsung menambah kolom `produk_budidaya.stok` (dalam satuan **pcs**). Hal ini menimbulkan inkonsistensi bisnis karena tidak seluruh hasil kompos langsung dikemas menjadi produk jual `Pupuk Kompos Padat (1 kg)`.
   - Sebagian besar kompos curah disimpan terlebih dahulu di **Gudang Bahan Baku Curah (`kg`)** untuk kemudian dipakai sebagai bahan campuran pembuatan produk `Media Tanam Organik` atau pemupukan kebun bibit dan sayur bersama mitra offline kategori `Budidaya` / `Benih`.
   - Oleh karena itu, `hasil_kompos` pada Jalur A **WAJIB** hanya menambah **Stok Kompos Curah / Gudang Bahan Baku (kg)** dan **TIDAK PERNAH** langsung menambah `produk_budidaya.stok`.
2. **Alur Resmi Pemindahan ke Katalog (`kemas_katalog`):**
   - Penambahan `produk_budidaya.stok` (`pcs`) dari hasil kompos hanya boleh terjadi melalui alokasi eksplisit pada **Jalur B(a) (`jenis_aktivitas = 'kemas_katalog'`)**, di mana sistem mencatat pengurangan gudang (`kompos_keluar_kg`) sekaligus menambah `stok` produk target secara atomik.

### B. Formula Live Metrik Gudang & Dasbor
- **Sampah Siap Olah (kg):**
  $$\text{Sampah Siap Olah} = \sum (\text{setoran\_limbah.berat\_asli WHERE status = 'Diverifikasi'}) - \sum (\text{produksi\_kompos.berat\_sampah\_diolah})$$
- **Stok Kompos Curah / Gudang Bahan Baku (kg):**
  $$\text{Stok Kompos Curah} = \sum (\text{produksi\_kompos.hasil\_kompos}) - \sum (\text{produksi\_kompos.kompos\_keluar\_kg})$$
- **Total Kompos Dihasilkan (kg) [Metrik Dasbor Admin]:**
  $$\text{Total Kompos Dihasilkan} = \sum (\text{produksi\_kompos.hasil\_kompos})$$
  *(Metrik historis total produksi tidak berkurang meskipun kompos curah sudah dialokasikan keluar melalui `kemas_katalog` atau `pakai_internal`.)*

### C. Aturan Validasi Input
1. **Jalur A (`jenis_aktivitas = 'produksi'`):**
   - `berat_sampah_diolah`: wajib numerik, `> 0`, dan `<= Sampah Siap Olah (kg)` saat transaksi dieksekusi.
   - `hasil_kompos`: wajib numerik, `> 0`, dan `<= berat_sampah_diolah` (secara fisik proses dekomposisi mengalami penyusutan massa/kadar air sehingga hasil kompos tidak mungkin melebihi berat sampah input).
   - `tanggal_olah`: wajib format tanggal valid (`Y-m-d`) dan tidak melebihi tanggal hari ini (`before_or_equal:today`).
   - Kolom sistem: `kompos_keluar_kg = 0`, `produk_id = NULL`.
2. **Jalur B (`jenis_aktivitas = 'kemas_katalog'` atau `'pakai_internal'`):**
   - `jumlah_alokasi_kg`: wajib numerik, `> 0`, dan `<= Stok Kompos Curah (kg)`.
   - Jika `kemas_katalog`:
     - `produk_id` wajib ada dan valid di tabel `produk_budidaya` (mis. `Pupuk Kompos Padat (1 kg)`).
     - `jumlah_alokasi_kg` harus berupa bilangan bulat positif / kelipatan kemasan `1 kg` (`qty_kemas = (int) $jumlah_alokasi_kg`) agar penambahan `produk_budidaya.stok` (`pcs`) presisi tanpa pecahan.
   - Jika `pakai_internal`:
     - `produk_id` wajib `NULL`.
     - `catatan` wajib diisi (minimal 5 karakter) untuk mendokumentasikan keperluan kebun/media tanam atau kolaborasi dengan mitra offline `Budidaya` / `Benih`.
     - `produk_budidaya.stok` tidak berubah otomatis.

### D. Integritas Transaksi, Concurrency & Edge Cases
- **Atomisitas & Concurrency (`DB::transaction`):** Baik Jalur A maupun Jalur B harus dibungkus dalam `DB::transaction()`. Sebelum melakukan `INSERT` atau `UPDATE`, lakukan pembacaan ulang saldo stok di dalam transaksi (serta `lockForUpdate()` pada baris `produk_budidaya` saat `kemas_katalog` dan penguncian/serialisasi agregat stok) guna mencegah *race condition* apabila dua tab Admin melakukan submit bersamaan dan menyebabkan stok menjadi negatif.
- **Pembaruan Dataset Chart.js:** Setiap commit sukses pada Jalur A atau Jalur B langsung merefleksikan perubahan pada ringkasan metrik dan data grafik Chart.js (tren harian/bulanan `berat_sampah_diolah`, `hasil_kompos`, `kemas_katalog`, dan `pakai_internal` berdasarkan `tanggal_olah`).
- **Edge Case — Stok Nol:**
  - Jika `Sampah Siap Olah = 0 kg`, formulir Jalur A menampilkan status informatif dan menolak submit sampai ada verifikasi setoran baru di **FC 4**.
  - Jika `Stok Kompos Curah = 0 kg`, formulir Jalur B menolak submit dengan pesan bahwa Gudang Bahan Baku sedang kosong.
- **Edge Case — Produk Kemasan Belum Tersedia:** Jika `Pupuk Kompos Padat (1 kg)` belum terdaftar atau telah dihapus di `produk_budidaya`, validasi `exists:produk_budidaya,id` menghentikan proses sebelum transaksi dan mengarahkan Admin untuk menambahkannya terlebih dahulu di **FC 6**.

---

## 5. Catatan Implementasi Laravel 12

### A. Struktur Rute & Controller
Seluruh endpoint dilindungi middleware `auth` dan `role:admin`:

```php
// routes/web.php
Route::middleware(['auth', 'role:admin'])->prefix('admin/produksi-kompos')->name('admin.kompos.')->group(function () {
    Route::get('/', [ProduksiKomposController::class, 'index'])->name('index');
    Route::post('/produksi', [ProduksiKomposController::class, 'storeProduksi'])->name('storeProduksi');
    Route::post('/alokasi', [ProduksiKomposController::class, 'storeAlokasi'])->name('storeAlokasi');
    Route::get('/chart-data', [ProduksiKomposController::class, 'chartData'])->name('chartData');
});
```

### B. `ProduksiKomposController` & Kalkulasi Metrik
```php
// app/Http/Controllers/Admin/ProduksiKomposController.php
private function getMetrics(): array
{
    $totalSampahDiverifikasi = (float) SetoranLimbah::where('status', 'Diverifikasi')->sum('berat_asli');
    $totalSampahDiolah = (float) ProduksiKompos::sum('berat_sampah_diolah');
    $totalKomposDihasilkan = (float) ProduksiKompos::sum('hasil_kompos');
    $totalKomposKeluar = (float) ProduksiKompos::sum('kompos_keluar_kg');

    return [
        'sampah_siap_olah' => max(0, $totalSampahDiverifikasi - $totalSampahDiolah),
        'stok_kompos_curah' => max(0, $totalKomposDihasilkan - $totalKomposKeluar),
        'total_kompos_dihasilkan' => $totalKomposDihasilkan,
    ];
}
```

### C. Validasi Request (`AlokasiKomposRequest` & `StoreProduksiKomposRequest`)
- **`StoreProduksiKomposRequest`**:
  - `tanggal_olah`: `['required', 'date', 'before_or_equal:today']`
  - `berat_sampah_diolah`: `['required', 'numeric', 'gt:0']` (divalidasi ulang terhadap `sampah_siap_olah` di dalam transaksi)
  - `hasil_kompos`: `['required', 'numeric', 'gt:0', 'lte:berat_sampah_diolah']`
  - `catatan`: `['nullable', 'string', 'max:500']`
- **`AlokasiKomposRequest`**:
  - `jenis_aktivitas`: `['required', Rule::in(['kemas_katalog', 'pakai_internal'])]`
  - `jumlah_alokasi_kg`: `['required', 'numeric', 'gt:0']` + aturan tambahan `integer` / `fmod($val, 1) == 0` apabila `jenis_aktivitas === 'kemas_katalog'`
  - `produk_id`: `['required_if:jenis_aktivitas,kemas_katalog', 'nullable', 'exists:produk_budidaya,id']`
  - `catatan`: `['required_if:jenis_aktivitas,pakai_internal', 'nullable', 'string', 'max:500']`

### D. Eksekusi `DB::transaction` pada `storeAlokasi()`
```php
DB::transaction(function () use ($request) {
    // Pastikan pembacaan saldo stok kompos curah akurat di dalam transaksi
    $totalHasil = (float) ProduksiKompos::lockForUpdate()->sum('hasil_kompos');
    $totalKeluar = (float) ProduksiKompos::sum('kompos_keluar_kg');
    $stokCurah = $totalHasil - $totalKeluar;

    $jumlahKg = (float) $request->jumlah_alokasi_kg;
    if ($jumlahKg > $stokCurah) {
        throw ValidationException::withMessages([
            'jumlah_alokasi_kg' => 'Stok Kompos Curah di Gudang Bahan Baku tidak mencukupi.',
        ]);
    }

    if ($request->jenis_aktivitas === 'kemas_katalog') {
        $qtyKemas = (int) $jumlahKg;
        $produk = ProdukBudidaya::where('id', $request->produk_id)->lockForUpdate()->firstOrFail();

        ProduksiKompos::create([
            'tanggal_olah' => now()->toDateString(),
            'jenis_aktivitas' => 'kemas_katalog',
            'berat_sampah_diolah' => 0,
            'hasil_kompos' => 0,
            'kompos_keluar_kg' => $jumlahKg,
            'produk_id' => $produk->id,
            'catatan' => $request->catatan ?? "Pengemasan {$qtyKemas} pcs ke katalog {$produk->nama_produk}",
        ]);

        $produk->increment('stok', $qtyKemas);
    } else {
        ProduksiKompos::create([
            'tanggal_olah' => now()->toDateString(),
            'jenis_aktivitas' => 'pakai_internal',
            'berat_sampah_diolah' => 0,
            'hasil_kompos' => 0,
            'kompos_keluar_kg' => $jumlahKg,
            'produk_id' => null,
            'catatan' => $request->catatan,
        ]);
    }
});
```

### E. Chart.js JSON Feed (`chartData`)
Endpoint `/admin/produksi-kompos/chart-data` mengembalikan agregasi periodik (misalnya per bulan atau 30 hari terakhir) agar grafik Chart.js di Dasbor Admin & halaman Produksi Kompos tetap sinkron secara *real-time*:

```json
{
  "summary": {
    "sampah_siap_olah_kg": 42.5,
    "stok_kompos_curah_kg": 18.0,
    "total_kompos_dihasilkan_kg": 65.0
  },
  "chart": {
    "labels": ["2026-12-01", "2026-12-15", "2026-12-30"],
    "datasets": {
      "sampah_diolah_kg": [30.0, 45.0, 25.0],
      "hasil_kompos_kg": [18.0, 29.0, 18.0],
      "kemas_katalog_kg": [10.0, 15.0, 10.0],
      "pakai_internal_kg": [2.0, 5.0, 5.0]
    }
  }
}
```
