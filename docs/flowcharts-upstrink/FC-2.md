# FC 2 — Autentikasi, Otorisasi Role & Logout (Middleware)

## 1. Metadata Flowchart

| Atribut | Keterangan |
| :--- | :--- |
| **Kode Flowchart** | `FC 2` |
| **Judul** | Autentikasi, Otorisasi Role & Logout (Middleware) |
| **Aktor** | Pengunjung, User, Admin, Sistem / Middleware |
| **Tabel Terkait** | `users` (`id`, `name`, `email`, `password`, `role` [`'user'` \| `'admin'`], `poin`) |
| **Koneksi Masuk** | `((FC 1))` (Landing Page — klik Daftar / Masuk) serta redirect otomatis dari Middleware Guard pada route terproteksi (`FC 3`–`FC 7`) |
| **Koneksi Keluar** | `((FC 1))` (Landing Page setelah Logout), `((FC 3))` & `((FC 7))` (Area User), `((FC 4))`, `((FC 5))` & `((FC 6))` (Area Admin) |
| **Komponen Laravel 12** | `AuthController`, `RoleMiddleware` (alias `'role'`), `bootstrap/app.php`, `routes/web.php` |

---

## 2. Legenda Simbol Flowchart Standar

| Simbol Mermaid | Bentuk | Makna | Penggunaan pada FC 2 |
| :--- | :--- | :--- | :--- |
| `(["..."])` | Oval (Stadium) | Mulai / Selesai | Titik masuk alur (Register, Login, Middleware, Logout) dan terminasi request |
| `["..."]` | Persegi panjang | Proses sistem | Hashing password, regenerasi session, invalidasi session, redirect |
| `[/"..."/]` | Jajar genjang | Input / Output / Upload | Form input registrasi/login, pesan error validasi, respons `403 Forbidden` |
| `{"..."}` | Belah ketupat | Keputusan / Validasi | Validasi input, verifikasi kredensial, `Auth::check()`, pengecekan `role` |
| `[("...")]` | Silinder | Database / Storage | Operasi insert & query ke tabel `users` |
| `(("..."))` | Lingkaran | Konektor antar-FC | Navigasi keluar/masuk ke `((FC 1))`, `((FC 3))`, `((FC 4))`, `((FC 5))`, `((FC 6))`, `((FC 7))` |

---

## 3. Diagram Alur (Mermaid `flowchart TD`)

```mermaid
flowchart TD
    FC1_IN(("FC 1"))

    subgraph SG_A["[A] Register Pengunjung"]
        A_START(["Mulai: Akses /register"])
        A_FORM[/"Input: nama, email, password, konfirmasi password"/]
        A_VALID{"Validasi input & email belum terdaftar?"}
        A_ERR[/"Tampilkan error validasi spesifik"/]
        A_HASH["Proses: Hash::make(password), set role='user', poin=0"]
        A_DB[("Insert ke DB: users")]
        A_REDIR["Redirect ke /login + pesan sukses"]

        A_START --> A_FORM
        A_FORM --> A_VALID
        A_VALID -- "Tidak" --> A_ERR
        A_ERR --> A_FORM
        A_VALID -- "Ya" --> A_HASH
        A_HASH --> A_DB
        A_DB --> A_REDIR
    end

    subgraph SG_B["[B] Login User & Admin"]
        B_START(["Mulai: Akses /login"])
        B_FORM[/"Input: email & password"/]
        B_DB[("Query DB: users berdasarkan email")]
        B_AUTH{"Kredensial cocok di users?"}
        B_ERR[/"Tampilkan error: 'Email atau password salah'"/]
        B_REGEN["Regenerasi session: session()->regenerate()"]
        B_ROLE{"Cek role pengguna?"}
        B_USER_GO["Arahkan ke Dashboard User (/user/dashboard)"]
        B_ADMIN_GO["Arahkan ke Dasbor Admin (/admin/dashboard)"]
        FC3_OUT(("FC 3"))
        FC7_OUT(("FC 7"))
        FC4_OUT(("FC 4"))
        FC5_OUT(("FC 5"))
        FC6_OUT(("FC 6"))

        B_START --> B_FORM
        B_FORM --> B_DB
        B_DB --> B_AUTH
        B_AUTH -- "Tidak" --> B_ERR
        B_ERR --> B_FORM
        B_AUTH -- "Ya" --> B_REGEN
        B_REGEN --> B_ROLE
        B_ROLE -- "role == 'user'" --> B_USER_GO
        B_USER_GO --> FC3_OUT
        B_USER_GO --> FC7_OUT
        B_ROLE -- "role == 'admin'" --> B_ADMIN_GO
        B_ADMIN_GO --> FC4_OUT
        B_ADMIN_GO --> FC5_OUT
        B_ADMIN_GO --> FC6_OUT
        B_ADMIN_GO --> FC7_OUT
    end

    subgraph SG_C["[C] Middleware Guard (Request ke /user/* atau /admin/*)"]
        C_START(["Mulai: Request masuk ke /user/* atau /admin/*"])
        C_CHK{"Sudah login (Auth::check)?"}
        C_GUEST_REDIR["Redirect ke /login (jalur B)"]
        C_ADM_CHK{"Akses /admin/* tapi role != 'admin'?"}
        C_USR_CHK{"Akses /user/* tapi role != 'user'?"}
        C_403[/"Tampilkan 403 Forbidden (tolak akses)"/]
        C_ALLOW["Izinkan masuk ke route tujuan"]
        C_END_DENY(["Selesai"])
        C_END_OK(["Selesai"])

        C_START --> C_CHK
        C_CHK -- "Belum" --> C_GUEST_REDIR
        C_CHK -- "Sudah" --> C_ADM_CHK
        C_ADM_CHK -- "Ya" --> C_403
        C_ADM_CHK -- "Tidak" --> C_USR_CHK
        C_USR_CHK -- "Ya" --> C_403
        C_USR_CHK -- "Tidak" --> C_ALLOW
        C_403 --> C_END_DENY
        C_ALLOW --> C_END_OK
    end

    subgraph SG_D["[D] Logout"]
        D_START(["Mulai: Klik Logout (POST /logout)"])
        D_OUT["Proses: Auth::logout() & session()->invalidate()"]
        D_CSRF["Regenerasi CSRF: session()->regenerateToken()"]
        D_REDIR["Redirect ke Landing Page '/'"]
        FC1_OUT(("FC 1"))

        D_START --> D_OUT
        D_OUT --> D_CSRF
        D_CSRF --> D_REDIR
        D_REDIR --> FC1_OUT
    end

    FC1_IN --> A_START
    FC1_IN --> B_START
    A_REDIR --> B_FORM
    C_GUEST_REDIR --> B_FORM
```

---

## 4. Aturan Validasi, Bisnis & Edge Cases

1. **Aturan Validasi Input Register & Login:**
   - **Register:** `name` (`required|string|max:255`), `email` (`required|email|unique:users,email`), `password` (`required|string|min:8|confirmed`). Jika gagal, sistem mengembalikan error spesifik per field dan mempertahankan input selain password (`old('name')`, `old('email')`).
   - **Login:** `email` (`required|email`), `password` (`required|string`). Jika kredensial tidak cocok, tampilkan pesan generik `'Email atau password salah'` tanpa membocorkan apakah email terdaftar atau tidak (mencegah *user enumeration*).
2. **Rate Limiting / Throttling:**
   - Endpoint `POST /login` wajib dilindungi middleware `throttle:5,1` (atau `RateLimiter` berbasis kombinasi `email + IP`) untuk membatasi maksimal **5 percobaan gagal per menit**. Jika terlampaui, sistem menolak sementara dengan HTTP `429 Too Many Requests` / pesan tunggu sebelum mencoba ulang.
3. **Proteksi Session Fixation & CSRF:**
   - Saat login berhasil, sistem wajib memanggil `$request->session()->regenerate()` agar ID sesi lama diganti dengan ID baru yang terautentikasi.
   - Saat logout, sistem wajib memanggil `Auth::logout()`, `$request->session()->invalidate()`, dan `$request->session()->regenerateToken()` untuk menghapus seluruh data sesi dan merotasi token CSRF.
   - Logout harus menggunakan metode `POST /logout` dengan `@csrf`, bukan `GET`, untuk mencegah *logout CSRF*.
4. **Larangan Keras Role / Akun `'mitra'`:**
   - Sistem Upstrink **hanya mengenal 2 role**: `'user'` dan `'admin'`.
   - **Dilarang keras** membuat role `'mitra'`, endpoint login/register mitra, atau dasbor mitra. Seluruh mitra (`Pengumpulan`, `Budidaya`, `Benih`, `Lainnya`) beroperasi secara offline, pencatatannya dikelola terpusat oleh Admin, dan ditampilkan per kategori pada Landing Page (`((FC 1))`).
5. **Proteksi Mass-Assignment (`role` & `poin`):**
   - Pada proses Register, field `role` dan `poin` **tidak boleh** diambil dari `$request->all()` maupun `$request->validated()`. Server wajib menetapkan secara eksplisit `'role' => 'user'` dan `'poin' => 0` saat membuat record di tabel `users`.
   - Poin awal selalu `0` dan hanya boleh bertambah melalui verifikasi setoran sampah oleh Admin (`1 kg = 10 poin`, `poin_didapat = berat_asli * 10` pada `((FC 4))`).
6. **Isolasi Route Antar-Role & Guest Guard:**
   - Route `/login` dan `/register` dibungkus middleware `guest` agar pengguna yang sudah login otomatis diarahkan ke dashboard sesuai role-nya.
   - Route `/admin/*` menolak akses dari guest (redirect ke `/login`) maupun role `'user'` (`403 Forbidden`).
   - Route `/user/*` menolak akses dari guest (redirect ke `/login`) maupun role `'admin'` (`403 Forbidden`), menjaga pemisahan fungsi warga dan pengelola.

---

## 5. Catatan Implementasi Laravel 12

1. **`AuthController` (`app/Http/Controllers/AuthController.php`):**
   - `showRegister()` / `register(Request $request)`: validasi input, hashing password dengan `Hash::make($validated['password'])`, insert ke `users` dengan `'role' => 'user'` dan `'poin' => 0` secara eksplisit, lalu `redirect()->route('login')->with('success', 'Registrasi berhasil, silakan masuk.')`.
   - `showLogin()` / `login(Request $request)`: cek `Auth::attempt(['email' => ..., 'password' => ...])`. Jika sukses, jalankan `$request->session()->regenerate()`, lalu arahkan:
     - `role === 'admin'` -> `redirect()->intended(route('admin.dashboard'))` (`((FC 4))` / `((FC 5))` / `((FC 6))`).
     - `role === 'user'` -> `redirect()->intended(route('user.dashboard'))` (`((FC 3))` / `((FC 7))`).
   - `logout(Request $request)`: jalankan `Auth::logout()`, `$request->session()->invalidate()`, `$request->session()->regenerateToken()`, lalu `redirect('/')` (`((FC 1))`).
2. **Custom `RoleMiddleware` (`app/Http/Middleware/RoleMiddleware.php`):**
   - Signature: `public function handle(Request $request, Closure $next, string ...$roles): Response`.
   - Jika `!Auth::check()`, arahkan ke `redirect()->route('login')`.
   - Jika `!in_array($request->user()->role, $roles, true)`, hentikan dengan `abort(403, 'Anda tidak memiliki izin mengakses halaman ini.')`.
3. **Registrasi Middleware Alias di Laravel 12 (`bootstrap/app.php`):**
   - Laravel 12 tidak menggunakan `app/Http/Kernel.php`. Daftarkan alias `'role'` di `bootstrap/app.php`:
     ```php
     ->withMiddleware(function (Middleware $middleware) {
         $middleware->alias([
             'role' => \App\Http\Middleware\RoleMiddleware::class,
         ]);
     })
     ```
4. **Struktur Route Groups (`routes/web.php`):**
   - **Guest Group (`middleware('guest')`):** `GET /register`, `POST /register`, `GET /login`, `POST /login` (tambahkan `->middleware('throttle:5,1')`).
   - **Logout (`middleware('auth')`):** `POST /logout` -> `[AuthController::class, 'logout']`.
   - **User Group (`middleware(['auth', 'role:user'])->prefix('user')->name('user.')`):** dashboard user, pengajuan & riwayat setoran (`FC 3`), katalog & riwayat penukaran poin (`FC 7`).
   - **Admin Group (`middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')`):** dasbor admin, verifikasi setoran (`FC 4`), produksi & gudang kompos (`FC 5`), kelola katalog & mitra offline (`FC 6`), serta manajemen penyelesaian/pembatalan pesanan (`FC 7`).
