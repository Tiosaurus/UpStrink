# FC 3 — Setor Limbah & File Upload (Sisi User)

## 1. Metadata

| Atribut | Detail |
| :--- | :--- |
| **Kode Flowchart** | `FC 3` |
| **Nama Proses** | Setor Limbah & File Upload (Sisi User) |
| **Aktor** | User (`role = 'user'`) |
| **Tabel & Storage** | `setoran_limbah`, `config/mitra.php` (kategori `Pengumpulan`), `storage/app/public/setoran` |
| **Koneksi Masuk** | Dari `((FC 2))` — Autentikasi / User Login |
| **Koneksi Keluar** | Ke `((FC 4))` — Antrean Verifikasi Setoran & Pengolahan Kompos (Sisi Admin) |
| **Aturan Poin (SSOT)** | `1 kg = 10 poin` (`poin_didapat = berat_asli × 10`). Saat pengajuan awal oleh User: `berat_asli = null`, `poin_didapat = 0`, `status = 'Menunggu'`. |

---

## 2. Legenda Simbol Flowchart Standar

| Simbol Mermaid | Bentuk | Fungsi |
| :--- | :--- | :--- |
| `(["..."])` | Oval (Terminator) | Menandai titik **Mulai** atau **Selesai** alur proses |
| `["..."]` | Persegi Panjang (Process) | Aktivitas pemrosesan internal oleh sistem atau aksi terstruktur |
| `[/"..."/]` | Jajar Genjang (Input/Output) | Input data dari User, upload file, atau output/notifikasi ke layar |
| `{"..."}` | Belah Ketupat (Decision) | Percabangan logika, validasi input, atau pengecekan kondisi (`Ya` / `Tidak`) |
| `[("...")]` | Silinder (Database / Storage) | Operasi baca/tulis tabel database MySQL atau file storage (`storage/app/public/...`) |
| `(("..."))` | Lingkaran (Connector) | Konektor penghubung alur antar-flowchart (`FC 0` s.d. `FC 7`) |

---

## 3. Diagram Alir (`flowchart TD`)

```mermaid
flowchart TD
    N_START(["Mulai"]) --> CONN_FC2(("Dari FC 2: User Login"))
    CONN_FC2 --> P_OPEN_MENU["User buka menu 'Setor Limbah'"]
    P_OPEN_MENU --> D_ACTIVITY{"Pilih aktivitas?"}

    %% Jalur 1: Buat Setoran Baru
    D_ACTIVITY -->|"Buat Setoran Baru"| IO_FORM[/"Input jenis_sampah, berat_perkiraan (kg), pilih drop_point (mitra kategori Pengumpulan), upload foto_bukti"/]
    IO_FORM --> D_VALID{"Validasi: semua field wajib terisi, berat_perkiraan > 0, foto JPG/PNG dan ukuran <= 2 MB?"}
    D_VALID -->|"Tidak"| IO_ERR_VAL[/"Tampilkan pesan error validasi spesifik"/]
    IO_ERR_VAL --> IO_FORM

    D_VALID -->|"Ya"| P_SAVE_FILE["Simpan foto ke storage/app/public/setoran (nama unik)"]
    P_SAVE_FILE --> ST_SETORAN[("Storage: storage/app/public/setoran")]
    ST_SETORAN --> DB_INSERT[("Insert ke DB setoran_limbah: user_id, jenis_sampah, berat_perkiraan, drop_point, foto_bukti, status='Menunggu', berat_asli=null, poin_didapat=0")]
    DB_INSERT --> IO_SUCCESS[/"Tampilkan notifikasi 'Setoran berhasil diajukan'"/]
    IO_SUCCESS --> CONN_FC4(("Lanjut ke antrean Admin di FC 4"))

    %% Jalur 2: Lihat & Kelola Riwayat Setoran
    D_ACTIVITY -->|"Lihat & Kelola Riwayat Setoran"| P_QUERY["Query setoran_limbah WHERE user_id = Auth::id()"]
    P_QUERY --> DB_READ[("DB: setoran_limbah")]
    DB_READ --> IO_LIST[/"Tampilkan daftar riwayat & status (Menunggu / Diverifikasi / Ditolak) + catatan jika ditolak"/]
    IO_LIST --> D_CANCEL{"User klik tombol 'Batalkan' pada salah satu setoran?"}

    D_CANCEL -->|"Tidak"| N_END(["Selesai"])
    D_CANCEL -->|"Ya"| D_OWNER{"Verifikasi kepemilikan user_id & status == 'Menunggu'?"}
    D_OWNER -->|"Tidak (sudah Diverifikasi/Ditolak atau bukan milik user)"| IO_DENIED[/"Tolak aksi: setoran sudah diproses admin / tidak sah"/]
    IO_DENIED --> N_END

    D_OWNER -->|"Ya"| P_TX_DEL["DB Transaction: lockForUpdate & pastikan status == 'Menunggu'"]
    P_TX_DEL --> DB_DELETE[("Delete baris dari DB: setoran_limbah")]
    DB_DELETE --> P_DEL_FILE["Hapus file foto_bukti dari storage/app/public/setoran"]
    P_DEL_FILE --> ST_DEL[("Storage: hapus file foto_bukti")]
    ST_DEL --> IO_CANCELLED[/"Tampilkan pesan 'Setoran berhasil dibatalkan'"/]
    IO_CANCELLED --> N_END
```

---

## 4. Validasi, Aturan Bisnis & Edge Cases

1. **Validasi File Upload (`foto_bukti`)**
   - Wajib berupa file gambar valid dengan MIME type / ekstensi `jpg`, `jpeg`, atau `png` (`mimes:jpg,jpeg,png`).
   - Ukuran maksimal file adalah **2 MB (`max:2048` KB)**.
   - File disimpan menggunakan nama hash unik agar tidak menimpa file milik user lain maupun membuka celah eksekusi nama file berbahaya.
2. **Validasi Berat & Field Wajib**
   - `jenis_sampah`, `berat_perkiraan`, `drop_point`, dan `foto_bukti` wajib diisi.
   - `berat_perkiraan` harus bernilai numerik positif lebih dari nol (`berat_perkiraan > 0`).
3. **Pembatasan `drop_point` dari Mitra Offline Kategori *Pengumpulan***
   - Pilihan `drop_point` divalidasi secara ketat menggunakan `Rule::in(...)` terhadap daftar mitra berkategori **`Pengumpulan`** pada `config/mitra.php`.
   - Seluruh mitra bekerja secara **offline** (tidak memiliki akun login, role, ataupun dashboard khusus). Pencatatan dan relasi operasional sepenuhnya dikelola Admin Upstrink.
4. **Status Awal & Aturan Poin (SSOT)**
   - Saat User mengajukan setoran baru, sistem selalu menetapkan `status = 'Menunggu'`, `berat_asli = null`, dan `poin_didapat = 0`.
   - Perhitungan poin (`1 kg = 10 poin`, yakni `poin_didapat = berat_asli × 10`) hanya dilakukan setelah Admin menimbang dan memverifikasi setoran pada **FC 4**.
5. **Pencegahan IDOR (*Insecure Direct Object Reference*) pada Pembatalan**
   - Sebelum menghapus data/file, server wajib memverifikasi dua syarat sekaligus: `setoran->user_id === Auth::id()` **dan** `setoran->status === 'Menunggu'`.
   - Jika setoran milik user lain, sistem menolak aksi (HTTP `403 Forbidden`). Jika status sudah `'Diverifikasi'` atau `'Ditolak'`, sistem menolak pembatalan agar histori poin dan catatan verifikasi tetap utuh.
6. **Orphan File Cleanup (Jika Insert DB Gagal)**
   - Karena penyimpanan file ke disk terjadi sebelum `INSERT` ke tabel `setoran_limbah`, kegagalan query database (misalnya constraint/connection error) dapat meninggalkan file yatim (*orphan file*) di `storage/app/public/setoran`.
   - Proses `store` wajib membungkus `INSERT` dalam `try ... catch`: jika terjadi exception setelah file tersimpan, blok `catch` segera memanggil `Storage::disk('public')->delete($path)` sebelum meneruskan error.

---

## 5. Catatan Implementasi Laravel 12

- **Controller (`App\Http\Controllers\User\SetoranController`)**:
  - `index()`: Mengambil riwayat setoran user aktif via `SetoranLimbah::where('user_id', Auth::id())->latest()->get()` dan memuat opsi `drop_point` kategori `Pengumpulan` dari `config('mitra.categories.Pengumpulan', [])`.
  - `store(StoreSetoranRequest $request)`:
    ```php
    $path = Storage::disk('public')->putFile('setoran', $request->file('foto_bukti'));

    try {
        SetoranLimbah::create([
            'user_id'         => Auth::id(),
            'jenis_sampah'    => $request->validated('jenis_sampah'),
            'berat_perkiraan' => $request->validated('berat_perkiraan'),
            'drop_point'      => $request->validated('drop_point'),
            'foto_bukti'      => $path,
            'berat_asli'      => null,
            'poin_didapat'    => 0,
            'status'          => 'Menunggu',
        ]);
    } catch (\Throwable $e) {
        Storage::disk('public')->delete($path);
        throw $e;
    }
    ```
  - `destroy(SetoranLimbah $setoran)`:
    - Verifikasi `if ($setoran->user_id !== Auth::id()) abort(403);`, lalu bungkus dalam `DB::transaction()` + `lockForUpdate()` untuk memastikan `$setoran->status === 'Menunggu'` sebelum menghapus record dengan `$setoran->delete()`.
    - Setelah transaksi delete DB berhasil commit, hapus file fisik melalui `Storage::disk('public')->delete($fotoPath)` agar tidak menghapus file apabila setoran ternyata baru saja diverifikasi Admin secara bersamaan.
- **Form Request (`App\Http\Requests\StoreSetoranRequest`)**:
  - `authorize()`: Memastikan `Auth::check() && Auth::user()->role === 'user'`.
  - `rules()`:
    - `'jenis_sampah' => ['required', 'string', 'max:100']`
    - `'berat_perkiraan' => ['required', 'numeric', 'gt:0']`
    - `'drop_point' => ['required', 'string', Rule::in($mitraPengumpulan)]`
    - `'foto_bukti' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048']`
- **Storage Symlink**:
  - Pastikan `php artisan storage:link` telah dijalankan agar berkas di `storage/app/public/setoran` dapat diakses melalui `asset('storage/' . $setoran->foto_bukti)`.
