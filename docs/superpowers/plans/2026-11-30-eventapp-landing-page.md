# EventApp Public Landing Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun Landing Page publik untuk **EventApp — Sistem Pengelolaan Event & Workshop** pada rute `/` dengan mengadaptasi gaya visual Neo-Editorial Pop + Soft Lavender Bento Panels dari referensi `D:\rame-event-webApp` (Rame) beserta 12 aset 3D yang diberikan, terhubung ke data live database (`events`, `speakers`, `tickets`) dan alur autentikasi otomatis (Guest menjelajah bebas di `/`, lalu diarahkan ke `/login` saat klik beli/pesan tiket dan kembali otomatis ke form pemesanan tiket setelah login).

**Architecture:** Menggunakan pendekatan native **Laravel 10 Blade** tanpa memerlukan build pipeline Next.js/React terpisah. Seluruh aset 3D (12 aset), font lokal (`Urbanist` & `Roboto`), dan stylesheet adaptasi Rame ditempatkan di `public/assets/landing/` dan `public/css/landing.css`, dilengkapi interaksi ringan vanilla JS di `public/js/landing.js`. Rute `/` dibuka untuk publik melalui `LandingController@index` (name: `landing`), sedangkan `/dashboard` tetap diproteksi middleware `['auth', 'active']` (name: `dashboard`). Tombol *Pesan Tiket* mengarah ke `route('peserta.create', ['id_tiket' => $ticket->id])` sehingga Laravel `auth` middleware otomatis mengalihkan Guest ke `/login` dan `redirect()->intended()` mengembalikannya ke form pembelian dengan tiket terpilih.

**Tech Stack:** Laravel 10 (PHP >= 8.1), Blade Templates, MySQL (`db_event_workshop`), Vanilla CSS (diadaptasi dari `D:\rame-event-webApp\src\styles\`), Vanilla JavaScript, PHPUnit Feature Tests.

**Spec:**
- `PRD.md` (Section 1, 3, 4.1, 5, dan 6.1 LAND-1 s/d LAND-7)
- `D:\rame-event-webApp\DESIGN-WORKSHOP.md` & `D:\rame-event-webApp\src\` (referensi layout, token warna `#3015FF` / `#D5FF65` / `#F1F0FF`, tipografi `Urbanist` + `Roboto`, dan struktur komponen)

## Global Constraints

- Nama brand pada seluruh Landing Page adalah **EventApp** (bukan `Rame` atau `EventHub`).
- Bahasa antarmuka, label tombol, FAQ, dan pesan flash wajib berbahasa **Indonesia**.
- Sistem tetap menggunakan tepat **2 peran aktif**: `admin` dan `peserta` (tidak menambah role baru).
- Registrasi akun tetap **tanpa field `nim` dan `prodi`** (`nullable` di tabel `users`).
- Rute `/` wajib dapat diakses oleh **Guest** maupun **User terautentikasi** (HTTP `200`), sedangkan `/dashboard`, `/peserta/create`, dan seluruh modul CRUD tetap dilindungi middleware `['auth', 'active']`.
- Seluruh **12 aset 3D** yang diunggah pengguna wajib disalin ke `public/assets/landing/` dan digunakan pada section yang sesuai tanpa ketergantungan URL eksternal.
- Tidak merusak 17 pengujian eksisting di `tests/Unit/ExampleTest.php`, `tests/Feature/ExampleTest.php`, dan `tests/Feature/RoleAccessControlTest.php`.

## Review Focus

1. **Alur Intended Redirect saat Guest klik "Pesan Tiket":** Guest yang mengklik `route('peserta.create', ['id_tiket' => $id])` harus menerima redirect `302` ke `/login`, dan tepat setelah login (atau register) berhasil, diarahkan ke `/peserta/create?id_tiket={$id}` dengan tiket tersebut otomatis terpilih — bukan tersesat ke `/dashboard`. *(Dipin oleh test di Task 1)*
2. **Database Kosong (Zero Records):** Jika tabel `events`, `speakers`, atau `tickets` belum memiliki data, `GET /` wajib tetap merender HTTP `200` dengan *empty state* yang rapi tanpa error `null` atau `Undefined property`. *(Dipin oleh test di Task 1 & 3)*
3. **Navbar & CTA Adaptif untuk User Sudah Login:** Ketika `admin` atau `peserta` yang sudah login membuka `/`, header tidak lagi hanya menampilkan tombol `Masuk`/`Daftar`, melainkan menampilkan akses cepat ke `Dashboard` (`/dashboard`) dan nama akun, serta tombol `Pesan Tiket` langsung membuka `/peserta/create?id_tiket={$id}` (`200`). *(Dipin oleh test di Task 1 & 4)*
4. **Filter Kategori & Live Search Tanpa Hasil:** Pencarian kata kunci yang tidak cocok dengan event manapun (atau kombinasi filter `Teknologi`/`Bisnis` + search) harus menampilkan empty state dan tombol `Reset Filter` yang mengembalikan seluruh daftar kartu event. *(Dipin di Task 3 & 4)*
5. **Fallback Gambar & Metadata Opsional:** Event yang tidak memiliki `tanggal_mulai` atau `lokasi`, speaker tanpa `portofolio`, serta tiket tanpa `gambar` poster harus tetap tampil rapi menggunakan teks/aset fallback lokal tanpa broken image (`404`). *(Dipin di Task 2 & 3)*

---

## Pemetaan 12 Aset 3D → Section Landing Page

| # | Nama File di `public/assets/landing/` | Sumber | Penempatan di Landing Page EventApp |
| :--- | :--- | :--- | :--- |
| 1 | `hero-star.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\hero-star*.webp` | Hero Stage kanan-atas & dekorasi Closing CTA Banner |
| 2 | `hero-ring.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\hero-ring*.webp` | Hero Stage kanan-atas (torus ungu transparan) |
| 3 | `hero-ticket.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\hero-ticket*.webp` | Hero Stage tengah-kanan (tiket 3D lime) |
| 4 | `hero-disc.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\hero-disc*.webp` | Hero Stage kiri-bawah (cakram kaca + panah coral) |
| 5 | `hero-orb.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\hero-orb*.webp` | Hero Stage bawah-tengah (bola kaca ungu) |
| 6 | `eventapp-badge.png` | `D:\rame-event-webApp\public\assets\eventapp\eventapp-badge-512.png` | Section 3 Langkah — **Langkah 1: Buat Akun Cepat** (ID badge + centang) |
| 7 | `step-ticket.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\step-ticket*.webp` | Section 3 Langkah — **Langkah 2: Pilih Kategori Tiket** & aksen Closing CTA |
| 8 | `step-plane.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\step-plane*.webp` | Section 3 Langkah — **Langkah 3: Pantau Status Hadir** |
| 9 | `step-search.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\step-search*.webp` | Section Katalog Event — ikon dekoratif header pencarian / empty state pencarian |
| 10 | `eventapp-calendar.png` | `D:\rame-event-webApp\public\assets\eventapp\eventapp-calendar-512.png` | Section Agenda Event & Live Stats — visual kalender agenda workshop |
| 11 | `faq-chat.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\faq-chat*.webp` | Section FAQ Accordion — ilustrasi kolom kiri |
| 12 | `creator-megaphone.webp` (+ responsive variants) | `D:\rame-event-webApp\public\assets\creator-megaphone*.webp` | Section Closing CTA Banner (`Siap kelola event & workshop?`) |

---

## Pemetaan File yang Dibuat / Dimodifikasi

- **Create:** `app/Http/Controllers/LandingController.php` — Mengambil data live `Event`, `Speaker`, `Ticket`, dan ringkasan statistik untuk Landing Page publik.
- **Modify:** `routes/web.php` — Menambahkan rute publik `GET /` (`landing`), memindahkan `GET /tickets/{ticket}/poster` (`tickets.poster`) ke rute publik agar poster tiket tampil untuk Guest tanpa redirect 302, dan memindahkan nama rute `dashboard` ke `GET /dashboard`.
- **Modify:** `app/Http/Controllers/AuthController.php` — Memastikan `register()` juga menggunakan `redirect()->intended(route('dashboard'))` agar konsisten dengan `login()`.
- **Create:** `public/assets/landing/*` — 12 aset 3D, font lokal (`urbanist*.woff2`, `roboto*.woff2`), dan gambar cover event fallback.
- **Create:** `public/css/landing.css` — Stylesheet adaptasi Rame Neo-Editorial Pop + Soft Lavender Bento untuk seluruh section Landing Page EventApp.
- **Create:** `public/js/landing.js` — Script vanilla JS untuk mobile menu, live search + filter kategori event, modal detail silabus event, dan FAQ accordion.
- **Create:** `resources/views/landing.blade.php` — Entry view Landing Page yang meng-include partial modular:
  - `resources/views/landing/_header.blade.php`
  - `resources/views/landing/_hero.blade.php`
  - `resources/views/landing/_steps.blade.php`
  - `resources/views/landing/_events.blade.php`
  - `resources/views/landing/_speakers.blade.php`
  - `resources/views/landing/_tickets.blade.php`
  - `resources/views/landing/_faq.blade.php`
  - `resources/views/landing/_cta_footer.blade.php`
  - `resources/views/landing/_event_modal.blade.php`
- **Modify:** `resources/views/auth/login.blade.php` & `resources/views/auth/register.blade.php` — Menambahkan tautan ringan `← Kembali ke Beranda` ke `route('landing')`.
- **Create:** `tests/Feature/LandingPageTest.php` — Feature test lengkap untuk rute publik, alur beli tiket → login → intended redirect, data live, empty state, dan tampilan adaptif auth.

---

### Task 1: Public Routing, `LandingController`, & Intended Auth Flow

**Files:**
- Create: `app/Http/Controllers/LandingController.php`
- Modify: `routes/web.php:22-46`
- Modify: `app/Http/Controllers/AuthController.php:78-84`
- Test: `tests/Feature/LandingPageTest.php`

**Interfaces:**
- Consumes: `App\Models\Event`, `App\Models\Speaker`, `App\Models\Ticket`, `App\Models\Peserta`, `route('peserta.create')`, `route('dashboard')`, `route('login')`, `route('register')`.
- Produces:
  - Route `GET /` named `landing` → `LandingController@index`
  - Route `GET /dashboard` named `dashboard` → `DashboardController@index`
  - View variables passed to `landing`: `$events` (`Collection<Event>`), `$speakers` (`Collection<Speaker>`), `$tickets` (`Collection<Ticket>` with `pesertas_count`), `$stats` (`array{events:int, speakers:int, tickets:int, pesertas:int}`), `$categories` (`array<string>` = `['Teknologi', 'Bisnis']`).

- [ ] **Step 1: Write failing feature tests in `tests/Feature/LandingPageTest.php`**

Buat test untuk memverifikasi:
1. `test_guest_can_access_public_landing_page()` — `GET /` mengembalikan `200`, menampilkan brand `EventApp`, dan tautan `Masuk` (`/login`).
2. `test_guest_clicking_buy_ticket_redirects_to_login_and_returns_to_ticket_form_after_login()` — `GET /peserta/create?id_tiket={$ticket->id}` sebagai Guest mengembalikan `302` ke `/login`; setelah `POST /login` dengan kredensial peserta valid, response redirect ke `/peserta/create?id_tiket={$ticket->id}`.
3. `test_authenticated_user_can_view_landing_page_with_dashboard_link()` — `actingAs($peserta)->get('/')` mengembalikan `200` dan menampilkan tautan `Dashboard` (`/dashboard`).
4. `test_landing_page_handles_empty_database_gracefully()` — saat query koleksi kosong, `GET /` tetap `200` tanpa exception.

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=LandingPageTest`
Expected: FAIL (saat ini `GET /` masih 302 redirect ke `/login`).

- [ ] **Step 3: Implement `LandingController::index()` and update `routes/web.php` & `AuthController.php`**

- Di `app/Http/Controllers/LandingController.php`: buat method `public function index(): \Illuminate\View\View` yang mengambil:
  - `$events = Event::orderBy('tanggal_mulai', 'asc')->latest('id')->get();`
  - `$speakers = Speaker::latest('id')->take(6)->get();`
  - `$tickets = Ticket::withCount('pesertas')->orderBy('harga', 'asc')->get();`
  - `$stats = ['events' => Event::count(), 'speakers' => Speaker::count(), 'tickets' => Ticket::count(), 'pesertas' => Peserta::count()];`
  - `$categories = ['Teknologi', 'Bisnis'];`
  - Return `view('landing', compact('events', 'speakers', 'tickets', 'stats', 'categories'))`.
- Di `routes/web.php`:
  - Tambahkan `use App\Http\Controllers\LandingController;`
  - Di atas grup `guest`, tambahkan rute publik `Route::get('/', [LandingController::class, 'index'])->name('landing');` dan pindahkan `Route::get('/tickets/{ticket}/poster', [TicketController::class, 'poster'])->name('tickets.poster')->whereNumber('ticket');` ke grup publik agar Guest dapat melihat gambar poster tiket di Landing Page.
  - Di dalam grup `['auth', 'active']`, hapus `Route::get('/', ...)` dan pasang `->name('dashboard')` pada `Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');`.
- Di `app/Http/Controllers/AuthController.php`: ubah baris 81 pada `register()` dari `redirect()->route('dashboard')` menjadi `redirect()->intended(route('dashboard'))`.
- Buat placeholder minimal `resources/views/landing.blade.php` sementara untuk memastikan route + controller hijau (akan diganti penuh di Task 3).

- [ ] **Step 4: Run tests to verify Task 1 passes without breaking existing suite**

Run: `php artisan test`
Expected: Semua test di `LandingPageTest`, `RoleAccessControlTest`, dan `ExampleTest` PASS.

- [ ] **Step 5: Commit**

```powershell
git add app/Http/Controllers/LandingController.php app/Http/Controllers/AuthController.php routes/web.php resources/views/landing.blade.php tests/Feature/LandingPageTest.php
git commit -m "feat: expose public landing route and intended ticket redirect flow"
```

---

### Task 2: Copy 12 3D Assets, Local Fonts, & Adapt Rame CSS Design System

**Files:**
- Create: `public/assets/landing/` (12 aset 3D + font `urbanist*.woff2`, `roboto*.woff2` + fallback event covers dari `D:\rame-event-webApp\public\assets\`)
- Create: `public/css/landing.css`

**Interfaces:**
- Consumes: File aset di `D:\rame-event-webApp\public\assets\` dan stylesheet referensi di `D:\rame-event-webApp\src\styles\`.
- Produces:
  - URL aset publik `/assets/landing/{hero-star,hero-ring,hero-ticket,hero-disc,hero-orb,step-search,step-ticket,step-plane,faq-chat,creator-megaphone}.webp`, `/assets/landing/eventapp-badge.png`, `/assets/landing/eventapp-calendar.png`, `/assets/landing/events/*.webp`, dan `/assets/landing/{urbanist,urbanist-core,roboto,roboto-core}.woff2`.
  - Stylesheet mandiri `/css/landing.css` dengan kelas semantik `.page`, `.header`, `.hero`, `.hero-stage`, `.ribbon`, `.panel`, `.steps`, `.events`, `.speakers`, `.tickets`, `.faq`, `.creator`, `.footer`, `.event-modal`.

- [ ] **Step 1: Copy all 12 3D assets, fonts, and fallback event cover images into `public/assets/landing/`**

Salin dari `D:\rame-event-webApp\public\assets\` ke `public/assets/landing/`:
- Seluruh `hero-*.webp`, `step-*.webp`, `faq-chat-*.webp`, `creator-megaphone-*.webp`
- `eventapp/eventapp-badge-512.png` → `public/assets/landing/eventapp-badge.png`
- `eventapp/eventapp-calendar-512.png` → `public/assets/landing/eventapp-calendar.png`
- `urbanist.woff2`, `urbanist-core.woff2`, `roboto.woff2`, `roboto-core.woff2`
- `events/*-640.webp` → `public/assets/landing/events/` (sebagai fallback visual kartu event bila event belum memiliki gambar)

- [ ] **Step 2: Verify all 12 required 3D asset files and font files exist**

Run: `Get-ChildItem -Path "public\assets\landing" | Select-Object Name`
Expected: Seluruh 12 aset 3D + 4 file `.woff2` + subfolder `events` terdaftar lengkap.

- [ ] **Step 3: Create `public/css/landing.css`**

Adaptasi token dan layout dari `D:\rame-event-webApp\src\styles\`:
- `@font-face` menunjuk ke `/assets/landing/urbanist*.woff2` dan `/assets/landing/roboto*.woff2`.
- CSS Variables: `--blue: #3015ff`, `--blue-dark: #240bd6`, `--lime: #d5ff65`, `--lavender: #f1f0ff`, `--surface: #f5f4fb`, `--ink: #0b0a12`, `--muted: #625c72`, `--border: #e6e2fa`.
- Layout & motion CSS:
  - Sticky `.header` dengan brand lockup `EventApp`, navigasi horizontal + active indicator, dan tombol aksi (`Masuk` / `Daftar` atau `Dashboard`).
  - `.hero` & `.hero-stage` dengan 3 kapsul biru `#3015FF`, white-pill headline (`Belajar. Bertemu. Naik level.`), 5 aset 3D mengambang halus (CSS float keyframe, nonaktif pada `prefers-reduced-motion: reduce`), serta CTA pill hitam.
  - `.ribbon` marquee `#D5FF65` berulang mulus (`MASTER EVENT ✷ PEMBICARA PRAKTISI ✷ EARLY BIRD · REGULAR · VIP ✷ TEKNOLOGI & BISNIS ✷ EVENTAPP`).
  - `.panel` Soft Lavender (`#F1F0FF`, radius `32px`) untuk: **3 Langkah**, **Agenda Event & Workshop** (3-col grid, search input, category pills), **Pembicara / Praktisi** (3-col card), **Kategori Tiket** (3-col pricing cards dengan tier populer highlighted `#3015FF` + tombol lime `#D5FF65`), **FAQ Accordion** (2-col split dengan `faq-chat.webp`), dan **Closing CTA Banner** (`#3015FF` dengan `creator-megaphone.webp`, `step-ticket.webp`, `hero-star.webp`).
  - `.event-modal` dialog detail event (silabus, durasi, jadwal, lokasi, dan CTA langsung pesan tiket).
  - Responsive breakpoints penuh (`<= 1024px` tablet, `<= 700px` mobile termasuk slide-down mobile menu).

- [ ] **Step 4: Commit**

```powershell
git add public/assets/landing public/css/landing.css
git commit -m "feat: add 3D landing assets, local fonts, and Rame-adapted stylesheet"
```

---

### Task 3: Build Modular EventApp Landing Page Blade Views & Auth Back-Link

**Files:**
- Modify: `resources/views/landing.blade.php`
- Create: `resources/views/landing/_header.blade.php`
- Create: `resources/views/landing/_hero.blade.php`
- Create: `resources/views/landing/_steps.blade.php`
- Create: `resources/views/landing/_events.blade.php`
- Create: `resources/views/landing/_speakers.blade.php`
- Create: `resources/views/landing/_tickets.blade.php`
- Create: `resources/views/landing/_faq.blade.php`
- Create: `resources/views/landing/_cta_footer.blade.php`
- Create: `resources/views/landing/_event_modal.blade.php`
- Modify: `resources/views/auth/login.blade.php`
- Modify: `resources/views/auth/register.blade.php`

**Interfaces:**
- Consumes: `$events`, `$speakers`, `$tickets`, `$stats`, `$categories` dari `LandingController@index`; `Auth::check()`, `Auth::user()`; asset paths `/assets/landing/*` dan `/css/landing.css`.
- Produces: Markup HTML semantik dengan `data-*` attributes yang dikonsumsi `public/js/landing.js`:
  - `#event-search`, `[data-category-filter]`, `[data-event-card]` (`data-title`, `data-category`, `data-location`, `data-date`, `data-duration`, `data-description`, `data-syllabus`), `#events-empty`, `#reset-event-filter`
  - `#event-detail-modal`, `[data-open-event-modal]`, `[data-close-event-modal]`
  - `#mobile-menu-toggle`, `#header-menu`

- [ ] **Step 1: Implement `resources/views/landing.blade.php` and all 9 section partials**

Pastikan setiap section memenuhi PRD (LAND-1 s/d LAND-7) dan menampilkan data live:
- **`_header.blade.php`**: Brand `EventApp` (logo mark + teks), menu `Cara Daftar` (`#cara-daftar`), `Agenda Event` (`#event`), `Pembicara` (`#pembicara`), `Tiket` (`#tiket`), `FAQ` (`#faq`). Jika `@guest`: tombol `Masuk` (`route('login')`) & `Daftar` (`route('register')`). Jika `@auth`: tombol `Dashboard` (`route('dashboard')`) & badge nama user (`route('profil')`).
- **`_hero.blade.php`**: 3 kapsul biru + headline `Belajar.` / `Bertemu.` / `Naik level.`, 5 aset 3D (`hero-star`, `hero-ring`, `hero-ticket`, `hero-disc`, `hero-orb`), copy ringkas `Event & workshop, satu platform.`, CTA `Jelajahi Event →` (`#event`), dilanjutkan Marquee Ribbon `#D5FF65` dan strip ringkasan statistik 4 modul (`$stats['events']`, `$stats['speakers']`, `$stats['tickets']`, `$stats['pesertas']`) dengan ikon `eventapp-calendar.png`.
- **`_steps.blade.php`**: `Tiga langkah. Langsung terdaftar.` dengan 3 aset 3D:
  1. `eventapp-badge.png` — **1. Buat Akun Cepat** (registrasi ringkas tanpa NIM/Prodi).
  2. `step-ticket.webp` — **2. Pilih Kategori Tiket** (Early Bird, Regular, VIP sesuai kebutuhan).
  3. `step-plane.webp` — **3. Pantau Status Hadir** (cek status pembayaran Menunggu/Lunas di dashboard).
- **`_events.blade.php`**: Katalog Agenda Event & Workshop dengan search box `#event-search`, filter pill `Semua`, `Teknologi`, `Bisnis`, ikon 3D `step-search.webp` untuk empty state pencarian, dan grid kartu dari `$events` (cover fallback dari `/assets/landing/events/`, badge kategori + durasi sesi, judul, deskripsi singkat, tanggal/lokasi dengan fallback `Jadwal menyusul` / `Lokasi menyusul`, tombol `Lihat Silabus` yang membuka modal detail).
- **`_speakers.blade.php`**: `Belajar langsung dari praktisi.` — grid kartu dari `$speakers` (inisial avatar atau foto, nama, institusi, badge keahlian, topik workshop, tautan portofolio jika tersedia) + empty state bila kosong.
- **`_tickets.blade.php`**: `Kategori tiket sesuai kebutuhan.` — grid kartu dari `$tickets` (highlight kartu `Regular` atau kartu tengah dengan background `#3015FF` + tombol lime `#D5FF65`), menampilkan harga format Rupiah, sisa kuota (`max(0, $ticket->kuota - $ticket->pesertas_count)`), daftar benefit (dipecah per koma/baris), gambar poster tiket via `route('tickets.poster', $ticket)` atau fallback rapi bila `gambar === null`, serta tombol **Pesan Tiket →** mengarah ke `route('peserta.create', ['id_tiket' => $ticket->id])`.
- **`_faq.blade.php`**: `Masih penasaran? Tanya di sini.` + ilustrasi 3D `faq-chat.webp` di kiri, dan 5 `<details>` accordion pertanyaan seputar EventApp (registrasi tanpa NIM/Prodi, cara beli tiket & redirect login, status pembayaran Menunggu/Lunas/Batal, keamanan data Anti-IDOR, dan peran Admin vs Peserta).
- **`_cta_footer.blade.php`**: Banner biru `#3015FF` `Siap kelola event & workshop?` dengan komposisi 3D `creator-megaphone.webp`, `step-ticket.webp`, `hero-star.webp`, CTA `Daftar Peserta Sekarang` (`route('register')`) & `Masuk Dashboard` (`route('login')` atau `route('dashboard')`), diikuti Footer bersih berlogo `EventApp` + link cepat.
- **`_event_modal.blade.php`**: Modal detail event (judul, kategori, durasi, tanggal, lokasi, deskripsi lengkap, silabus, tombol `Pilih Tiket →` scroll ke `#tiket`).

- [ ] **Step 2: Add subtle `← Kembali ke Beranda` link on `login.blade.php` and `register.blade.php`**

Tambahkan tautan kembali ke `route('landing')` di bawah card login dan register agar Guest yang masuk ke form login dari landing page bisa kembali kapan saja.

- [ ] **Step 3: Verify Blade syntax compiles cleanly**

Run: `php artisan view:clear; php artisan view:cache; php artisan view:clear`
Expected: Command exited with code `0` tanpa error kompilasi Blade.

- [ ] **Step 4: Commit**

```powershell
git add resources/views/landing.blade.php resources/views/landing resources/views/auth/login.blade.php resources/views/auth/register.blade.php
git commit -m "feat: build modular EventApp landing page Blade views"
```

---

### Task 4: Interactive Vanilla JS & Complete Feature Test Verification

**Files:**
- Create: `public/js/landing.js`
- Modify: `tests/Feature/LandingPageTest.php`

**Interfaces:**
- Consumes: DOM selectors & `data-*` attributes dari Task 3 (`#event-search`, `[data-category-filter]`, `[data-event-card]`, `#events-empty`, `#reset-event-filter`, `#event-detail-modal`, `[data-open-event-modal]`, `[data-close-event-modal]`, `#mobile-menu-toggle`, `#header-menu`).
- Produces: Interaktivitas client-side tanpa dependensi eksternal dan cakupan PHPUnit lengkap untuk semua skenario di Review Focus.

- [ ] **Step 1: Implement `public/js/landing.js`**

Tulis script vanilla JS modular (`DOMContentLoaded`) untuk:
1. Mobile menu toggle (`aria-expanded`, tutup saat klik link/Escape/luar area).
2. Live search + filter kategori event (`Semua`, `Teknologi`, `Bisnis`) secara client-side, update counter hasil, tampilkan `#events-empty` saat 0 hasil, dan tombol `#reset-event-filter`.
3. Event Detail Modal (`[data-open-event-modal]` mengisi judul, kategori, durasi, tanggal, lokasi, deskripsi, silabus; tutup via tombol close, backdrop, atau tombol `Escape`).
4. Exclusive FAQ accordion & smooth scroll anchor.

- [ ] **Step 2: Expand `tests/Feature/LandingPageTest.php` with live data & ticket CTA assertions**

Tambahkan pengujian untuk:
- `test_landing_page_renders_live_events_speakers_and_ticket_purchase_links()` — pastikan data real dari tabel `events`, `speakers`, dan `tickets` muncul di HTML `/`, serta tombol `Pesan Tiket` memuat URL `route('peserta.create', ['id_tiket' => $ticket->id])`.
- `test_authenticated_peserta_clicking_buy_ticket_goes_directly_to_create_form()` — `actingAs($peserta)->get(route('peserta.create', ['id_tiket' => $ticket->id]))` mengembalikan `200` dan menampilkan opsi tiket terpilih.
- `test_guest_registering_after_ticket_redirect_lands_on_intended_ticket_form()` — `GET /peserta/create?id_tiket={$ticket->id}` lalu `POST /register` redirect ke `/peserta/create?id_tiket={$ticket->id}`.

- [ ] **Step 3: Run full test suite and syntax checks**

Run: `php -l app/Http/Controllers/LandingController.php; php -l routes/web.php; php artisan test`
Expected: Tidak ada syntax error, dan seluruh test suite (17 test lama + seluruh test baru di `LandingPageTest`) PASS (`0 failures`).

- [ ] **Step 4: Commit**

```powershell
git add public/js/landing.js tests/Feature/LandingPageTest.php
git commit -m "feat: add landing page interactivity and complete feature tests"
```
