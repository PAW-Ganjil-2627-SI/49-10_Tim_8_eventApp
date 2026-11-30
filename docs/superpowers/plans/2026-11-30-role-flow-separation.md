# EventApp Role Flow & Admin-Only Dashboard Separation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Memisahkan secara tegas alur **Pengunjung/Peserta** (berbasis Landing Page publik, checkout tiket, riwayat *Tiket Saya*, dan profil peserta tanpa sidebar admin) dari alur **Administrator** (Dashboard `/dashboard` dan seluruh CRUD 4 modul `/events`, `/speakers`, `/tickets`, `/peserta` khusus role `admin`).

**Architecture:**
- **Area Publik & Peserta** menggunakan layout ringan bertema Landing Page (`resources/views/layouts/public.blade.php` yang berbagi header/footer/CSS `public/css/landing.css`) dan controller khusus `PesertaPortalController` (`/tiket-saya`, `/checkout`, `/tiket-saya/{peserta}/edit`, `/tiket-saya/{peserta}`).
- **Area Admin** (`/dashboard`, `/events*`, `/speakers*`, `/tickets*` kecuali poster publik, dan `/peserta*`) seluruhnya dipindahkan ke dalam grup middleware `['auth', 'active', 'role:admin']`.
- **Middleware `EnsureUserHasRole`** mengalihkan pengguna web non-admin ke `route('landing')` (`302`) disertai pesan flash `warning` (dan tetap merespons `403` JSON jika `$request->expectsJson()`).
- **Auth Redirect Adaptif** di `AuthController`: setelah login/register, `admin` diarahkan ke `intended(route('dashboard'))`, sedangkan `peserta` diarahkan ke `intended(route('landing'))` — sehingga jika Peserta sebelumnya mengklik **Pesan Tiket** (`/checkout?id_tiket=...`), sistem otomatis mengembalikannya ke halaman checkout dengan tiket terpilih.

**Tech Stack:** Laravel 10 (PHP >= 8.1), Blade Templates, MySQL (`db_event_workshop`), CSS adaptasi Rame (`public/css/landing.css`), PHPUnit Feature Tests (`DatabaseTransactions`).

**Spec & User Decisions:**
- User masuk ke Landing Page (`/`) -> klik *Pesan Tiket* -> diarahkan ke `/login` (atau `/register`) -> kembali otomatis ke halaman Checkout Tiket.
- Jika Peserta login/register langsung lewat navbar -> diarahkan ke Landing Page (`/`) dengan navbar adaptif (**Tiket Saya**, **Profil**, **Keluar**).
- Halaman khusus Peserta (**Checkout Tiket**, **Tiket Saya**, **Profil Peserta**) bertema Landing Page tanpa sidebar Admin.
- Halaman `/register` tetap menyediakan dropdown pilih Role (`peserta` default / `admin`) untuk kemudahan demo/testing PAW, tanpa field NIM & Prodi.
- Jika Peserta mengakses `/dashboard` atau halaman CRUD Admin langsung lewat URL -> redirect otomatis (`302`) ke Landing Page (`/`) dengan banner flash peringatan (`warning`).

## Global Constraints

- Tetap menggunakan tepat **2 peran aktif**: `admin` dan `peserta`.
- Registrasi tetap **tanpa field `nim` dan `prodi`** (`nullable` di tabel `users`).
- Proteksi **Anti-IDOR (ABAC)** tetap aktif: Peserta hanya boleh melihat & mengubah data pendaftaran tiket miliknya sendiri (`PesertaPolicy` -> `403 Forbidden` jika mencoba mengakses ID milik peserta lain).
- Peserta tidak boleh dapat mengubah `status_pembayaran` sendiri (selalu dipaksa `'Menunggu'` saat checkout, dan tidak bisa diubah saat edit biodata sendiri).
- Peserta tidak boleh dapat melakukan privilege escalation (`role`, `is_active`) lewat form profil.
- Rute publik `GET /` (`landing`) dan `GET /tickets/{ticket}/poster` (`tickets.poster`) tetap dapat diakses Guest tanpa login.
- Bahasa antarmuka, flash message, dan label seluruhnya berbahasa **Indonesia**.

## Review Focus

1. **Peserta tidak bisa masuk ke Dashboard & 4 Modul Admin:** Peserta yang mengakses `GET /dashboard`, `GET /events`, `GET /speakers`, `GET /tickets`, `GET /peserta`, atau `POST/DELETE` ke rute admin harus menerima `302` redirect ke `/` disertai session flash `warning` yang benar-benar tampil di UI Landing Page. *(Dipin di Task 1 & 4)*
2. **Alur Beli Tiket Guest → Login/Register → Checkout Pre-selected:** Guest klik `Pesan Tiket` (`/checkout?id_tiket={id}`) -> `302` ke `/login` -> login atau register sebagai `peserta` -> otomatis redirect ke `/checkout?id_tiket={id}` dengan kategori tiket tersebut terpilih, lalu submit menyimpan record di `pesertas` (`user_id = Auth::id()`, `status_pembayaran = 'Menunggu'`). *(Dipin di Task 1 & 3)*
3. **Anti-IDOR & Proteksi Status Pembayaran pada Portal Peserta:** Peserta B yang mencoba membuka `/tiket-saya/{pesertaMilikA}/edit` atau `PUT /tiket-saya/{pesertaMilikA}` harus ditolak (`403 Forbidden`), dan pengiriman field `status_pembayaran => 'Lunas'` dari form checkout/edit Peserta harus diabaikan (tetap `'Menunggu'`). *(Dipin di Task 2 & 4)*
4. **Pemisahan Profil Admin vs Peserta:** `GET /profil` sebagai `admin` merender view ber-sidebar Admin (`profil.blade.php`), sedangkan sebagai `peserta` merender view bertema Landing Page (`peserta/profil.blade.php`) tanpa tautan/sidebar Admin, dan keduanya tetap memblokir escalation `role`. *(Dipin di Task 3 & 4)*
5. **Navbar & CTA Adaptif per Role di Landing Page:** Guest melihat `Masuk` + `Daftar Peserta`; Peserta melihat `Tiket Saya` + nama profil + `Keluar` (tanpa tombol `Dashboard`); Admin melihat tombol `Dashboard Admin` (`/dashboard`) + profil. *(Dipin di Task 3 & 4)*

---

## Pemetaan File yang Dibuat / Dimodifikasi

- **Modify:** `app/Http/Middleware/EnsureUserHasRole.php` — Redirect non-admin web request ke `route('landing')` dengan flash `warning`; tetap `403` JSON untuk `$request->expectsJson()`.
- **Modify:** `app/Http/Controllers/AuthController.php` — `login()` & `register()` mengarahkan `admin` ke `intended(route('dashboard'))` dan `peserta` ke `intended(route('landing'))`; `logout()` mengarahkan ke `route('landing')` dengan pesan flash sukses.
- **Modify:** `routes/web.php` — Pindahkan `/dashboard`, `/events*`, `/speakers*`, `/tickets*` (selain `tickets.poster`), dan `/peserta*` ke dalam grup `['auth', 'active', 'role:admin']`. Tambahkan rute Portal Peserta di grup `['auth', 'active']`: `GET /checkout` (`checkout.create`), `POST /checkout` (`checkout.store`), `GET /tiket-saya` (`tiket-saya.index`), `GET /tiket-saya/{peserta}/edit` (`tiket-saya.edit`), `PUT /tiket-saya/{peserta}` (`tiket-saya.update`).
- **Create:** `app/Http/Controllers/PesertaPortalController.php` — Menangani checkout tiket peserta, daftar *Tiket Saya* (scoped ke `Auth::user()`), serta edit/update biodata milik sendiri (dengan `PesertaPolicy` Anti-IDOR dan proteksi `status_pembayaran`).
- **Modify:** `app/Http/Controllers/ProfilController.php` — Memilih view `profil` untuk Admin dan `peserta.profil` untuk Peserta agar Peserta tidak melihat sidebar Admin.
- **Create:** `resources/views/layouts/public.blade.php` — Shared layout bertema Landing Page EventApp (header adaptif, flash banner `success`/`warning`/`error`, slot konten, footer) untuk halaman khusus Peserta.
- **Create:** `resources/views/peserta/checkout.blade.php` — Halaman Checkout Tiket Peserta bertema Landing Page (ringkasan tiket + kuota + form biodata).
- **Create:** `resources/views/peserta/tiket-saya.blade.php` — Halaman Riwayat *Tiket Saya* Peserta (kartu tiket, badge status `Menunggu`/`Lunas`/`Batal`, tombol edit biodata, empty state + CTA beli tiket).
- **Create:** `resources/views/peserta/edit-biodata.blade.php` — Halaman Edit Biodata pendaftaran tiket milik Peserta sendiri bertema Landing Page.
- **Create:** `resources/views/peserta/profil.blade.php` — Halaman Profil Akun Peserta bertema Landing Page (ubah profil, ubah password, tombol logout, tanpa sidebar Admin).
- **Modify:** `resources/views/landing.blade.php`, `resources/views/landing/_header.blade.php`, `resources/views/landing/_tickets.blade.php`, `resources/views/landing/_cta_footer.blade.php`, `public/css/landing.css` — Tambahkan flash alert banner di Landing Page, perbarui navbar & footer adaptif 3 state (`@guest`, `admin`, `peserta`), dan arahkan tombol `Pesan Tiket` ke `route('checkout.create', ['id_tiket' => $ticket->id])`.
- **Modify:** `tests/Feature/RoleAccessControlTest.php` & `tests/Feature/LandingPageTest.php` — Perbarui seluruh ekspektasi RBAC Admin-only, redirect flash warning, alur checkout peserta, Anti-IDOR `/tiket-saya`, dan profil terpisah.

---

### Task 1: Middleware Role Redirect, Auth Role-Based Redirect, & Admin-Only Routing

**Files:**
- Modify: `app/Http/Middleware/EnsureUserHasRole.php:17-27`
- Modify: `app/Http/Controllers/AuthController.php:38-44, 78-96`
- Modify: `routes/web.php:20-128`
- Create: `app/Http/Controllers/PesertaPortalController.php` (skeleton / full controller)
- Test: `tests/Feature/RoleAccessControlTest.php` & `tests/Feature/LandingPageTest.php`

**Interfaces:**
- Produces:
  - Rute khusus Admin (`middleware(['auth', 'active', 'role:admin'])`): `dashboard`, `events.*`, `speakers.*`, `tickets.*` (kecuali `tickets.poster`), `peserta.*`.
  - Rute Portal Peserta (`middleware(['auth', 'active'])`): `checkout.create` (`GET /checkout`), `checkout.store` (`POST /checkout`), `tiket-saya.index` (`GET /tiket-saya`), `tiket-saya.edit` (`GET /tiket-saya/{peserta}/edit`), `tiket-saya.update` (`PUT /tiket-saya/{peserta}`), `profil`, `profil.update`, `profil.password`, `logout`.
  - `EnsureUserHasRole`: redirect `302` ke `route('landing')` + session flash `warning` untuk web, `403` JSON untuk API/JSON.

- [ ] **Step 1: Write failing tests for Admin-only routes, role-based login redirect, and checkout intended redirect**

Perbarui/tambahkan test di `tests/Feature/RoleAccessControlTest.php` & `tests/Feature/LandingPageTest.php` untuk memverifikasi:
1. Peserta mengakses `/dashboard`, `/events`, `/speakers`, `/tickets`, `/peserta` -> `302` redirect ke `route('landing')` dengan session `warning`.
2. Admin login langsung -> redirect ke `route('dashboard')`; Peserta login langsung -> redirect ke `route('landing')`.
3. Guest mengakses `route('checkout.create', ['id_tiket' => $ticket->id])` -> `302` ke `/login` -> setelah login/register sebagai `peserta`, redirect kembali ke `/checkout?id_tiket={$ticket->id}`.

- [ ] **Step 2: Run tests to verify RED**

Run: `php artisan test --filter=RoleAccessControlTest`
Expected: FAIL (saat ini `/dashboard`, `/tickets`, dll. masih bisa diakses Peserta dan `EnsureUserHasRole` masih `abort(403)`).

- [ ] **Step 3: Update `EnsureUserHasRole.php`, `AuthController.php`, `routes/web.php`, and create `PesertaPortalController.php`**

- Di `EnsureUserHasRole::handle()`: jika `! $user || ! in_array($user->role, $roles, true)`, kembalikan JSON `403` jika `$request->expectsJson()`, selain itu `return redirect()->route('landing')->with('warning', 'Akses ditolak: Halaman tersebut khusus untuk Administrator.');`.
- Di `AuthController`:
  - `login()`: tentukan `$defaultRedirect = Auth::user()->isAdmin() ? route('dashboard') : route('landing');` lalu `return redirect()->intended($defaultRedirect)->with('success', ...);`.
  - `register()`: sama, `$defaultRedirect = $user->isAdmin() ? route('dashboard') : route('landing');` lalu `return redirect()->intended($defaultRedirect)->with('success', ...);`.
  - `logout()`: `return redirect()->route('landing')->with('success', 'Anda telah berhasil keluar dari sistem.');`.
- Di `routes/web.php`:
  - Grup `['auth', 'active']`: `logout`, `profil*`, dan 5 rute `PesertaPortalController` (`checkout.create`, `checkout.store`, `tiket-saya.index`, `tiket-saya.edit`, `tiket-saya.update`).
  - Grup `['auth', 'active', 'role:admin']`: `dashboard`, seluruh `events.*`, `speakers.*`, `tickets.*` (selain `tickets.poster` publik), dan seluruh `peserta.*`.
- Implementasikan `PesertaPortalController`:
  - `create(Request $request)`: ambil semua `$tickets = Ticket::withCount('pesertas')->orderBy('harga', 'asc')->get()`, `$selectedTicketId = $request->query('id_tiket')`, `$events = Event::orderBy('tanggal_mulai', 'asc')->get()`.
  - `store(Request $request)`: validasi `id_tiket`, `nama_lengkap`, `email`, `no_hp`, `institusi`; paksa `user_id = Auth::id()` dan `status_pembayaran = 'Menunggu'` (abaikan input `status_pembayaran` dari request!); redirect ke `route('tiket-saya.index')` dengan flash `success`.
  - `index()`: ambil pendaftaran milik `Auth::user()` (`user_id = $user->id` atau `email = $user->email`) with `ticket`.
  - `edit(Peserta $peserta)`: `$this->authorize('update', $peserta);` (Anti-IDOR 403!).
  - `update(Request $request, Peserta $peserta)`: `$this->authorize('update', $peserta);`, validasi `nama_lengkap`, `email`, `no_hp`, `institusi` (tanpa mengubah `status_pembayaran` maupun `id_tiket` bila sudah lunas, atau hanya field biodata); redirect ke `route('tiket-saya.index')` dengan flash `success`.

- [ ] **Step 4: Run test suite and verify GREEN (Task 1)**

Run: `php artisan route:clear; php artisan test`
Expected: Semua test rute, middleware, dan auth redirect PASS.

- [ ] **Step 5: Commit**

```powershell
git add app/Http/Middleware/EnsureUserHasRole.php app/Http/Controllers/AuthController.php app/Http/Controllers/PesertaPortalController.php routes/web.php tests/Feature/RoleAccessControlTest.php tests/Feature/LandingPageTest.php
git commit -m "feat: restrict dashboard and CRUD modules to admin and add peserta portal routes"
```

---

### Task 2: Public Layout & Dedicated Peserta Views (Checkout, Tiket Saya, Edit Biodata, Profil Peserta)

**Files:**
- Create: `resources/views/layouts/public.blade.php`
- Create: `resources/views/peserta/checkout.blade.php`
- Create: `resources/views/peserta/tiket-saya.blade.php`
- Create: `resources/views/peserta/edit-biodata.blade.php`
- Create: `resources/views/peserta/profil.blade.php`
- Modify: `app/Http/Controllers/ProfilController.php:15-24`
- Modify: `public/css/landing.css` (tambahkan styling `.portal-*` & `.flash-banner` konsisten Neo-Editorial EventApp)

**Interfaces:**
- Consumes: `public/css/landing.css`, `landing._header`, `landing._cta_footer` (atau footer reusable), variabel dari `PesertaPortalController` & `ProfilController`.
- Produces: Antarmuka lengkap Peserta bertema Landing Page tanpa sidebar Admin + pemisahan otomatis `ProfilController::index()` (`profil` untuk Admin vs `peserta.profil` untuk Peserta).

- [ ] **Step 1: Implement `resources/views/layouts/public.blade.php` and portal styles in `public/css/landing.css`**

Buat layout publik yang menyertakan SVG sprite, `_header.blade.php`, banner flash (`success`, `warning`, `error`), `@yield('content')`, dan footer ringkas. Tambahkan style kartu portal (`.portal-wrap`, `.portal-grid`, `.portal-card`, `.status-badge`, `.flash-banner`) di `public/css/landing.css`.

- [ ] **Step 2: Build `checkout.blade.php`, `tiket-saya.blade.php`, `edit-biodata.blade.php`, and `peserta/profil.blade.php`**

- **`peserta/checkout.blade.php`**: 2 kolom (kiri: form pemesanan tiket dengan select kategori ter-preselect dari `?id_tiket`, prefill `nama_lengkap` & `email` dari `Auth::user()`; kanan: kartu ringkasan kategori tiket & benefit real-time).
- **`peserta/tiket-saya.blade.php`**: Header ringkas + tombol `+ Pesan Tiket Lain`, daftar kartu pendaftaran milik peserta dengan badge status (`Menunggu` amber, `Lunas` emerald, `Batal` rose), detail harga/institusi/kontak, tombol `Ubah Biodata`, serta empty state rapi jika belum pernah memesan tiket.
- **`peserta/edit-biodata.blade.php`**: Form ubah biodata (`nama_lengkap`, `email`, `no_hp`, `institusi`) tanpa input `status_pembayaran`.
- **`peserta/profil.blade.php`**: Form ubah profil (`nama`, `email`, `nim` opsional, `prodi` opsional), form ubah password (`PUT /profil/password`), serta tombol Keluar (`POST /logout`) — tanpa sidebar Admin.

- [ ] **Step 3: Update `ProfilController::index()` to return role-appropriate view**

Di `app/Http/Controllers/ProfilController.php`:
```php
$view = $user && $user->isAdmin() ? 'profil' : 'peserta.profil';
return view($view, compact('user'));
```

- [ ] **Step 4: Compile Blade views and verify no syntax errors**

Run: `php artisan view:clear; php artisan view:cache; php artisan view:clear`
Expected: Command exited with code `0`.

- [ ] **Step 5: Commit**

```powershell
git add resources/views/layouts/public.blade.php resources/views/peserta/checkout.blade.php resources/views/peserta/tiket-saya.blade.php resources/views/peserta/edit-biodata.blade.php resources/views/peserta/profil.blade.php app/Http/Controllers/ProfilController.php public/css/landing.css
git commit -m "feat: add landing-themed peserta portal views and split admin/peserta profile"
```

---

### Task 3: Adaptive Landing Page Navbar, Flash Warning Banner, & Checkout CTA Links

**Files:**
- Modify: `resources/views/landing.blade.php`
- Modify: `resources/views/landing/_header.blade.php`
- Modify: `resources/views/landing/_tickets.blade.php`
- Modify: `resources/views/landing/_cta_footer.blade.php`

**Interfaces:**
- Consumes: `route('checkout.create')`, `route('tiket-saya.index')`, `route('dashboard')`, `route('profil')`, `route('logout')`, session flash (`warning`, `success`).
- Produces: Navbar & footer adaptif 3 kondisi (Guest / Peserta / Admin), flash banner peringatan bila Peserta ditolak dari rute Admin, serta semua tombol *Pesan Tiket* mengarah ke `route('checkout.create', ['id_tiket' => $ticket->id])`.

- [ ] **Step 1: Update `_header.blade.php`, `_tickets.blade.php`, `_cta_footer.blade.php`, and `landing.blade.php`**

- Di `landing.blade.php`: tampilkan `.flash-banner` tepat di bawah header apabila `session('warning')` atau `session('success')` ada.
- Di `_header.blade.php`:
  - `@guest`: tombol `Masuk` (`route('login')`) + `Daftar Peserta` (`route('register')`).
  - `@auth` + `Auth::user()->isAdmin()`: pill nama profil (`route('profil')`) + tombol `Dashboard Admin` (`route('dashboard')`).
  - `@auth` + `Auth::user()->isPeserta()`: tombol `Tiket Saya` (`route('tiket-saya.index')`) + pill nama profil (`route('profil')`) + form tombol `Keluar` (`POST route('logout')`).
- Di `_tickets.blade.php`: ubah href tombol *Pesan Tiket* menjadi `route('checkout.create', ['id_tiket' => $ticket->id])`.
- Di `_cta_footer.blade.php`:
  - Pada banner CTA: Admin melihat `Buka Dashboard Admin`; Peserta melihat `Pesan Tiket Sekarang` (`route('checkout.create')`) + `Lihat Tiket Saya` (`route('tiket-saya.index')`); Guest melihat `Daftar Peserta Sekarang` + `Masuk Akun`.
  - Pada Footer kolom `Modul Sistem`: hanya tampilkan tautan modul CRUD Admin (`Master Event`, `Pembicara`, `Tiket`, `Peserta`) jika `Auth::check() && Auth::user()->isAdmin()`, sedangkan untuk Guest/Peserta tampilkan tautan navigasi publik/peserta (`Checkout Tiket`, `Tiket Saya`, `Profil Akun`).

- [ ] **Step 2: Compile views & run feature tests**

Run: `php artisan view:clear; php artisan test`
Expected: Semua test PASS.

- [ ] **Step 3: Commit**

```powershell
git add resources/views/landing.blade.php resources/views/landing/_header.blade.php resources/views/landing/_tickets.blade.php resources/views/landing/_cta_footer.blade.php
git commit -m "feat: adapt landing navbar, footer, flash banner, and ticket CTA to role flow"
```

---

### Task 4: Complete Regression Test Suite & Verification

**Files:**
- Modify: `tests/Feature/LandingPageTest.php`
- Modify: `tests/Feature/RoleAccessControlTest.php`

**Interfaces:**
- Memastikan seluruh 5 poin **Review Focus** tercakup oleh test otomatis dengan `DatabaseTransactions` (tidak mengotori database dev).

- [ ] **Step 1: Add & verify comprehensive tests in `LandingPageTest.php` and `RoleAccessControlTest.php`**

Pastikan tersedia test untuk:
1. Peserta mengakses `/dashboard`, `/events`, `/speakers`, `/tickets`, `/peserta` -> `302` ke `/` + session `warning`, dan `GET /` menampilkan teks flash peringatan tersebut.
2. Peserta mengakses `/checkout?id_tiket={id}` (`200`), submit `POST /checkout` (termasuk percobaan mengirim `status_pembayaran => 'Lunas'`) -> tersimpan di `pesertas` dengan `status_pembayaran => 'Menunggu'` dan `user_id => $peserta->id`, lalu muncul di `GET /tiket-saya`.
3. Anti-IDOR pada `/tiket-saya/{pesertaLain}/edit` dan `PUT /tiket-saya/{pesertaLain}` -> `403 Forbidden`.
4. `GET /profil` sebagai Peserta -> merender `peserta.profil` tanpa sidebar Admin; `GET /profil` sebagai Admin -> merender `profil` dengan sidebar Admin.
5. Navbar di `/` untuk Peserta menampilkan `Tiket Saya` dan tidak menampilkan `Dashboard Admin`; untuk Admin menampilkan `Dashboard Admin`.

- [ ] **Step 2: Run full syntax checks and complete PHPUnit suite**

Run: `php -l app/Http/Middleware/EnsureUserHasRole.php; php -l app/Http/Controllers/AuthController.php; php -l app/Http/Controllers/PesertaPortalController.php; php -l app/Http/Controllers/ProfilController.php; php -l routes/web.php; php artisan test`
Expected: Tidak ada syntax error, seluruh test PASS (`0 failures`).

- [ ] **Step 3: Commit**

```powershell
git add tests/Feature/LandingPageTest.php tests/Feature/RoleAccessControlTest.php
git commit -m "test: verify admin-only dashboard separation and peserta checkout portal flow"
```
