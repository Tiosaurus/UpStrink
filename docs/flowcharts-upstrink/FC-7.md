# FC 7 — Katalog, Tukar Poin & Penyelesaian Pesanan (Swimlane: User ↔ Sistem ↔ Admin)

Dokumen ini memodelkan alur lengkap penukaran poin oleh **User** (`role='user'`) terhadap produk pada katalog budidaya (`produk_budidaya` dalam satuan `pcs`), pemrosesan atomik oleh **Sistem**, hingga penyelesaian atau pembatalan pesanan oleh **Admin** (`role='admin'`).

---

## 1. Metadata Flowchart

| Atribut | Keterangan |
| :--- | :--- |
| **Kode & Judul** | **FC 7** — Katalog, Tukar Poin & Penyelesaian Pesanan (Swimlane: User ↔ Sistem ↔ Admin) |
| **Aktor** | **User** (`role='user'`), **Sistem** (Laravel 12 Backend & MySQL), **Admin** (`role='admin'`) |
| **Tabel Terkait** | `produk_budidaya`, `users`, `transaksi` |
| **Koneksi Masuk** | Dari `((FC 2))` (Login & Dashboard User serta Dasbor Admin) dan `((FC 6))` (Katalog & Manajemen Produk Budidaya — stok siap jual dalam `pcs`) |
| **Koneksi Keluar** | Ke `((FC 1))` (Landing Page / Navigasi Utama) atau `(["Selesai"])` |
| **Aturan Terkait (SSOT)** | Saldo `users.poin` berasal dari setoran terverifikasi (`1 kg = 10 poin`). Penukaran poin hanya memotong `produk_budidaya.stok` (`pcs`) dan **tidak pernah** menyentuh Gudang Bahan Baku Kompos Curah (`kg`). |

---

## 2. Legenda Simbol Flowchart Standar

| Simbol Mermaid | Bentuk | Fungsi |
| :--- | :--- | :--- |
| `(["..."])` | Oval | **Mulai / Selesai** (titik awal atau terminal proses) |
| `["..."]` | Persegi panjang | **Proses sistem** (kalkulasi, transaksi DB, pembaruan state) |
| `[/"..."/]` | Jajar genjang | **Input / Output / Tampilan / Upload** (interaksi layar & form) |
| `{"..."}` | Belah ketupat | **Keputusan / Validasi** (percabangan kondisi `Ya` / `Tidak` atau aksi) |
| `[("...")]` | Silinder | **Database / Storage** (operasi baca/tulis tabel MySQL atau `storage/app/public/...`) |
| `(("..."))` | Lingkaran | **Konektor antar-FC** (penghubung lintas flowchart `FC 0` s.d. `FC 7`) |

---

## 3. Diagram Flowchart (3-Column Swimlane)

```mermaid
flowchart TB
    subgraph USER ["Kolom Kiri: User"]
        direction TB
        C_FC2(("FC 2")) --> N_START(["Mulai"])
        N_START --> P_OPEN_KAT["Buka menu 'Katalog Budidaya'"]
        P_OPEN_KAT --> IO_VIEW_KAT[/"Lihat daftar produk, stok real-time (pcs), harga_poin, dan saldo users.poin saya"/]
        DB_PROD_USERS[("DB: produk_budidaya & users")] --> IO_VIEW_KAT
        C_FC6(("FC 6")) --> DB_PROD_USERS
        IO_VIEW_KAT --> IO_PILIH_QTY[/"Pilih produk, tentukan jumlah (qty >= 1), klik 'Tukar Poin'"/]
    end

    subgraph SISTEM ["Kolom Tengah: Sistem"]
        direction TB
        P_HITUNG["Hitung total_poin = harga_poin × qty"]
        D_VALID{"Validasi server: qty > 0 AND users.poin >= total_poin AND produk_budidaya.stok >= qty?"}
        IO_ERR[/"Tampilkan error spesifik ('Poin tidak cukup' atau 'Stok tidak mencukupi')"/]
        N_END_BATAL(["Selesai (Batal Tukar)"])

        P_BEGIN_TX["Mulai DB Transaction (lockForUpdate pada users & produk_budidaya)"]
        DB_DEC_POIN[("Kurangi saldo: users.poin -= total_poin")]
        DB_DEC_STOK[("Kurangi stok: produk_budidaya.stok -= qty")]
        DB_INS_TX[("Insert DB transaksi: user_id, produk_id, qty, total_poin, status='Diproses'")]
        P_COMMIT_TX["Commit DB Transaction"]
        IO_BUKTI_USER[/"Tampilkan bukti penukaran & status 'Diproses' di Riwayat Transaksi User"/]
        C_FC1(("FC 1"))

        P_HITUNG --> D_VALID
        D_VALID -- "Tidak" --> IO_ERR
        IO_ERR --> N_END_BATAL

        D_VALID -- "Ya" --> P_BEGIN_TX
        P_BEGIN_TX --> DB_DEC_POIN
        DB_DEC_POIN --> DB_DEC_STOK
        DB_DEC_STOK --> DB_INS_TX
        DB_INS_TX --> P_COMMIT_TX
        P_COMMIT_TX --> IO_BUKTI_USER
        IO_BUKTI_USER -. "Kembali ke navigasi utama" .-> C_FC1
    end

    subgraph ADMIN ["Kolom Kanan: Admin"]
        direction TB
        P_ADM_OPEN["Buka menu 'Manajemen Pesanan'"]
        IO_ADM_LIST[/"Lihat daftar transaksi berstatus 'Diproses'"/]
        DB_TRANSAKSI[("DB: transaksi")]
        D_AKSI{"Aksi Admin pada pesanan?"}

        P_ADM_SELESAI["DB Transaction: lockForUpdate & cek status=='Diproses'"]
        DB_ADM_SELESAI[("Update DB transaksi: status='Selesai'")]
        IO_SELESAI_USER[/"Status berubah menjadi 'Selesai' di Riwayat Transaksi User"/]
        N_END_SELESAI(["Selesai"])

        P_ADM_BEGIN_TX["Mulai DB Transaction (lockForUpdate & cek status=='Diproses')"]
        DB_ADM_CANCEL[("Update DB transaksi: status='Dibatalkan'")]
        DB_ADM_REFUND[("Refund poin: users.poin += total_poin")]
        DB_ADM_RESTOCK[("Kembalikan stok: produk_budidaya.stok += qty")]
        P_ADM_COMMIT_TX["Commit DB Transaction"]
        IO_BATAL_USER[/"Status berubah 'Dibatalkan' & saldo poin kembali ke akun User"/]
        N_END_ADMIN_BATAL(["Selesai"])

        P_ADM_OPEN --> DB_TRANSAKSI
        DB_TRANSAKSI --> IO_ADM_LIST
        IO_ADM_LIST --> D_AKSI

        D_AKSI -- "Selesaikan (barang telah diambil/diterima user)" --> P_ADM_SELESAI
        P_ADM_SELESAI --> DB_ADM_SELESAI
        DB_ADM_SELESAI --> IO_SELESAI_USER
        IO_SELESAI_USER --> N_END_SELESAI

        D_AKSI -- "Batalkan (kendala operasional / stok fisik rusak)" --> P_ADM_BEGIN_TX
        P_ADM_BEGIN_TX --> DB_ADM_CANCEL
        DB_ADM_CANCEL --> DB_ADM_REFUND
        DB_ADM_REFUND --> DB_ADM_RESTOCK
        DB_ADM_RESTOCK --> P_ADM_COMMIT_TX
        P_ADM_COMMIT_TX --> IO_BATAL_USER
        IO_BATAL_USER --> N_END_ADMIN_BATAL
    end

    IO_PILIH_QTY --> P_HITUNG
    IO_BUKTI_USER --> P_ADM_OPEN
```

---

## 4. Validasi, Aturan Bisnis & Edge Cases

1. **Proteksi Race Condition (`lockForUpdate()`)**:
   - Pada saat dua atau lebih request penukaran poin masuk secara bersamaan (atau User menekan tombol submit berulang kali / *double-click* untuk produk dengan stok terbatas maupun saldo pas-pasan), Sistem wajib membungkus proses penukaran dalam `DB::transaction()` dan mengunci baris `users` serta `produk_budidaya` menggunakan `->lockForUpdate()`.
   - Pengecekan ulang `users.poin >= total_poin` dan `produk_budidaya.stok >= qty` **wajib** dilakukan di dalam transaksi setelah lock diperoleh, bukan hanya sebelum transaksi dimulai.
   - Urutan penguncian baris (`users` lalu `produk_budidaya`, atau pada pembatalan Admin: `transaksi` -> `users` -> `produk_budidaya`) dijaga konsisten untuk mencegah *deadlock*.

2. **Kalkulasi `total_poin` di Sisi Server (Anti Price Tampering)**:
   - Nilai `total_poin` tidak pernah diambil dari input *request* klien (`$request->total_poin` atau `$request->harga_poin` diabaikan total).
   - Server hanya menerima `produk_id` dan `qty` (validasi `integer|min:1`), lalu membaca `harga_poin` otoritatif langsung dari tabel `produk_budidaya` di database untuk menghitung `total_poin = produk_budidaya.harga_poin * qty`.

3. **Validasi Input & Pesan Error Spesifik**:
   - `qty <= 0` atau non-integer ditolak pada layer validasi form (`422` / *redirect back with errors*).
   - Jika `users.poin < total_poin`, Sistem mengembalikan pesan error spesifik `'Poin tidak cukup'`.
   - Jika `produk_budidaya.stok < qty`, Sistem mengembalikan pesan error spesifik `'Stok tidak mencukupi'`.

4. **Guard Anti Double-Complete & Double-Cancel (`status === 'Diproses'`)**:
   - Sebelum Admin mengubah pesanan menjadi `'Selesai'` atau `'Dibatalkan'`, Sistem wajib mengunci baris `transaksi` (`lockForUpdate()`) di dalam `DB::transaction()` dan memeriksa `if ($transaksi->status !== 'Diproses')`.
   - Jika status sudah `'Selesai'` atau `'Dibatalkan'` (misalnya akibat tab admin ganda atau klik bersamaan), aksi ditolak dengan pesan error informatif. Guard ini krusial untuk mencegah **refund poin ganda** (`users.poin += total_poin` dua kali) maupun **pengembalian stok ganda** (`produk_budidaya.stok += qty` dua kali).

5. **Atomic Rollback Jika Terjadi Kegagalan**:
   - Baik proses penukaran poin oleh User maupun pembatalan pesanan oleh Admin berjalan secara atomik di dalam `DB::transaction()`.
   - Jika salah satu langkah gagal (misalnya gagal insert ke `transaksi`, gagal update `users.poin`, atau terjadi pengecualian database), seluruh perubahan pada `users`, `produk_budidaya`, dan `transaksi` otomatis di-*rollback* sehingga tidak pernah terjadi saldo terpotong tanpa pesanan tercatat atau pesanan batal tanpa refund poin.

6. **Pemisahan Stok Katalog (`pcs`) vs Gudang Kompos Curah (`kg`)**:
   - Penukaran poin dan pembatalan transaksi hanya memengaruhi `produk_budidaya.stok` (satuan kemasan `pcs`).
   - Proses ini tidak pernah mengurangi ataupun menambah stok `Gudang Bahan Baku Kompos Curah (kg)` pada tabel `produksi_kompos` (pengemasan dari curah ke katalog dikelola terpisah pada `FC 5` / `FC 6`).

---

## 5. Catatan Implementasi Laravel 12

### A. Controller & Route Protection
- **`TukarPoinController`** (dilindungi middleware `auth` & `role:user`):
  - `index()` / halaman Katalog: menampilkan daftar `ProdukBudidaya` beserta `stok` (`pcs`) dan `harga_poin`, serta saldo `auth()->user()->poin`.
  - `store(Request $request)`: memvalidasi `produk_id` (`exists:produk_budidaya,id`) dan `qty` (`required|integer|min:1`), menjalankan `DB::transaction()`, mengunci baris `User` dan `ProdukBudidaya` dengan `lockForUpdate()`, menghitung ulang `$totalPoin = $produk->harga_poin * $qty`, mengecek kecukupan poin & stok, mengurangi `poin` dan `stok`, lalu membuat record `Transaksi` dengan `status = 'Diproses'`.
  - `riwayat()`: menampilkan daftar `transaksi` milik user yang sedang login (`auth()->user()->transaksi()->with('produk')->latest()->get()`).
- **`AdminTransaksiController`** (dilindungi middleware `auth` & `role:admin`):
  - `index()`: menampilkan daftar pesanan dari tabel `transaksi` (prioritas filter `status = 'Diproses'`, dilengkapi riwayat `'Selesai'` dan `'Dibatalkan'`).
  - `selesaikan(Transaksi $transaksi)`: di dalam `DB::transaction()`, melakukan `Transaksi::whereKey($transaksi->id)->lockForUpdate()->firstOrFail()`, memverifikasi `$locked->status === 'Diproses'`, lalu memperbarui `status = 'Selesai'`.
  - `batalkan(Transaksi $transaksi)`: di dalam `DB::transaction()`, mengunci `$locked = Transaksi::whereKey($transaksi->id)->lockForUpdate()->firstOrFail()`, memverifikasi `$locked->status === 'Diproses'`, mengunci baris `User` dan `ProdukBudidaya` terkait dengan `lockForUpdate()`, mengubah `$locked->status = 'Dibatalkan'`, menambahkan kembali `users.poin += $locked->total_poin`, dan mengembalikan `produk_budidaya.stok += $locked->qty`.

### B. Pola `DB::transaction` dengan `lockForUpdate()`
```php
DB::transaction(function () use ($userId, $produkId, $qty) {
    $user = User::whereKey($userId)->lockForUpdate()->firstOrFail();
    $produk = ProdukBudidaya::whereKey($produkId)->lockForUpdate()->firstOrFail();

    $totalPoin = $produk->harga_poin * $qty;

    if ($user->poin < $totalPoin) {
        throw ValidationException::withMessages(['poin' => 'Poin tidak cukup.']);
    }

    if ($produk->stok < $qty) {
        throw ValidationException::withMessages(['stok' => 'Stok tidak mencukupi.']);
    }

    $user->decrement('poin', $totalPoin);
    $produk->decrement('stok', $qty);

    return Transaksi::create([
        'user_id'    => $user->id,
        'produk_id'  => $produk->id,
        'qty'        => $qty,
        'total_poin' => $totalPoin,
        'status'     => 'Diproses',
    ]);
});
```

### C. Relasi Eloquent
- **`App\Models\User`**:
  ```php
  public function transaksi(): HasMany
  {
      return $this->hasMany(Transaksi::class, 'user_id');
  }
  ```
- **`App\Models\ProdukBudidaya`**:
  ```php
  public function transaksi(): HasMany
  {
      return $this->hasMany(Transaksi::class, 'produk_id');
  }
  ```
- **`App\Models\Transaksi`** *(relasi invers pendukung)*:
  ```php
  public function user(): BelongsTo
  {
      return $this->belongsTo(User::class, 'user_id');
  }

  public function produk(): BelongsTo
  {
      return $this->belongsTo(ProdukBudidaya::class, 'produk_id');
  }
  ```
