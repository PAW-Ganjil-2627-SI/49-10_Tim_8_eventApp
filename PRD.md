# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## EventApp (Sementara) — Sistem Pengelolaan Event & Workshop

**STATUS: DRAFT SEMENTARA**

| | |
| --- | --- |
| **Nama Produk** | EventApp *(nama sementara)* — Sistem Pengelolaan Event & Workshop (Studi Kasus 08 — PAW Kelompok 8) |
| **Versi Dokumen** | v0.1 (Draft Sementara) |
| **Disusun oleh** | Kelompok 8 PAW — Syafiq Tristan Taruna, M. Rif'at Arrahman, Syafa Nabila, Rafael Nababan (Pengembang) |
| **Untuk** | Dosen Pengampu Mata Kuliah Pengembangan Aplikasi Website (BBK2DAB3), S1 Sistem Informasi, Telkom University (Klien / Evaluator) |
| **Tanggal** | 29 November 2026 |
| **Dokumen Terkait** | Spesifikasi Studi Kasus 08 PAW, RPS Minggu 1–16, Referensi UI Landing Page User, Referensi HTML Admin Dashboard, Repository `https://github.com/createbysyafiq/49-10_Tim_8_eventApp` |

---

# 1. Ringkasan Produk (Overview)

Pengelolaan kegiatan seminar, pelatihan teknis, dan workshop akademik sering kali masih dilakukan secara terpisah antara publikasi agenda, pendataan pembicara, pengaturan kuota dan kategori tiket, hingga rekapitulasi pendaftaran peserta. Kondisi ini menimbulkan risiko data tidak sinkron, kuota tiket sulit dipantau secara real-time, serta rentan terhadap celah kontrol akses apabila tidak ada pemisahan wewenang yang tegas antara pengelola acara dan peserta.

Sistem Pengelolaan Event & Workshop dibangun sebagai aplikasi web terintegrasi berbasis Laravel 10 (MVC) yang memisahkan pengalaman pengguna ke dalam dua antarmuka utama: **Landing Page Publik untuk Pengguna/Peserta** (untuk menjelajahi agenda event, profil pembicara, kategori tiket, FAQ, serta memulai pendaftaran) dan **Dashboard Admin & Panel Pengelolaan** (untuk memantau KPI, kalender jadwal, notifikasi, serta melakukan operasi CRUD pada 4 modul otonom: Master Event, Pembicara, Tiket & Kategori, dan Peserta & Biodata). Seluruh interaksi dilindungi oleh sistem autentikasi, middleware status akun aktif, kontrol akses berbasis peran (2 role: `admin` dan `peserta`), serta proteksi kepemilikan data (Anti-IDOR).

# 2. Tujuan & Sasaran (Goals)

- Memusatkan pengelolaan seluruh siklus event dan workshop—mulai dari publikasi agenda, penjadwalan pembicara, klasifikasi tiket, hingga pendaftaran peserta—dalam satu platform web.
- Menyediakan tampilan landing page yang informatif dan mudah diakses agar calon peserta dapat menemukan event, membandingkan kategori tiket, dan mendaftar secara mandiri dalam beberapa langkah singkat.
- Memberikan transparansi operasional bagi Administrator melalui dashboard terpadu yang menampilkan ringkasan KPI 4 modul, kalender jadwal workshop, dan status pembayaran peserta.
- Menjamin keamanan data dan pemisahan hak akses secara ketat melalui RBAC (2 peran: Admin & Peserta) serta ABAC (Peserta hanya dapat mengakses dan mengubah data pendaftarannya sendiri).
- Menyediakan fondasi arsitektur modular yang siap diekspos melalui RESTful API JSON (Sanctum) dan dideploy ke server hosting produksi sesuai tahapan RPS.

# 3. Pengguna & Peran (Users & Roles)

- **Guest (Pengunjung Belum Login) :** Mengakses Landing Page publik untuk melihat informasi agenda event & workshop, daftar pembicara, perbandingan kategori tiket, dan FAQ; serta dapat melakukan registrasi akun baru atau login ke dalam sistem.
- **Peserta (`peserta`) :** Pengguna terdaftar (role default saat registrasi) yang dapat mengakses dashboard peserta, melihat katalog event, pembicara, dan tiket, mendaftar/memesan tiket workshop, serta melihat dan memperbarui biodata pendaftarannya sendiri tanpa dapat mengakses data peserta lain atau fitur administrasi.
- **Administrator (`admin`) :** Pengelola utama sistem yang memiliki akses penuh ke Admin Dashboard (KPI, kalender workshop, notifikasi, pencarian) serta wewenang penuh Create, Read, Update, dan Delete (CRUD) pada Modul Master Event, Modul Pembicara, Modul Tiket & Kategori, dan Modul Peserta termasuk verifikasi status pembayaran.

# 4. Ruang Lingkup (Scope)

## 4.1 Termasuk (MVP)

- **Landing Page Publik (User):** Hero section, panduan 3 langkah pendaftaran, katalog agenda event dengan pencarian & filter kategori (`Teknologi`/`Bisnis`), seksi daftar pembicara/praktisi, perbandingan 3 kategori tiket (`Early Bird`, `Regular`, `VIP`), FAQ accordion, CTA banner, dan footer.
- **Autentikasi & Manajemen Akun:** Registrasi akun ringkas (Nama, Email, Role, Password — tanpa NIM dan Prodi), Login dengan pengecekan status akun aktif, Logout aman, dan halaman error `403 Forbidden`.
- **Admin Dashboard (Sesuai Referensi HTML):** App Shell dengan sidebar navigasi 4 modul + profil, top bar dengan live search & notifikasi popover, 4 kartu KPI, seksi Event & Workshop Aktif, seksi Tiket & Kategori, kalender workshop bulanan interaktif, ringkasan status pembayaran peserta & daftar pembicara, serta modal detail/aksi cepat.
- **CRUD 4 Modul Otonom:**
  - Modul A — Master Event (`/events`)
  - Modul B — Pembicara / Speaker (`/speakers`)
  - Modul C — Tiket & Kategori (`/tickets`, termasuk upload poster gambar)
  - Modul D — Peserta & Biodata (`/peserta`, termasuk relasi tiket & status pembayaran)
- **Kontrol Akses (RBAC & ABAC):** 2 Custom Middleware (`EnsureUserHasRole`, `EnsureUserIsActive`), Gates (`manage-users`, `manage-all`, `delete-record`), dan 4 Policies (`EventPolicy`, `SpeakerPolicy`, `TicketPolicy`, `PesertaPolicy` dengan proteksi Anti-IDOR).
- **Automated Feature Testing:** Pengujian PHPUnit mencakup jalur *allow* dan *deny* untuk autentikasi, role, dan kepemilikan data.

## 4.2 Di Luar Lingkup Awal / Fase Lanjutan

Fitur integrasi payment gateway otomatis, penerbitan e-ticket/sertifikat PDF otomatis via email, halaman manajemen akun user oleh Admin (aktivasi/blokir user lewat UI), RESTful API JSON lengkap berbasis Sanctum, serta live deployment hosting masuk ke tahapan lanjutan / pasca-MVP dan dirinci pada **Bab 11**.

# 5. Asumsi & Batasan (Assumptions & Constraints)

- **Stack Teknologi (Asumsi Pengembang):** Aplikasi berjalan pada **Laravel 10**, **PHP >= 8.1**, dan database **MySQL** (`db_event_workshop`). Frontend menggunakan Blade Templates dengan **Tailwind CSS** (CDN pada tahap pengembangan), font *Plus Jakarta Sans* & *Inter*, serta ikon *Lucide* sesuai referensi dashboard HTML.
- **Penyederhanaan Peran:** Sistem dibatasi hanya menggunakan **2 peran aktif** (`admin` dan `peserta`); peran `panitia` telah dihapus agar struktur otorisasi ringkas dan mudah diaudit.
- **Registrasi Tanpa NIM & Prodi:** Kolom `nim` dan `prodi` pada tabel `users` bersifat `nullable` dan tidak ditampilkan pada formulir registrasi agar terbuka bagi peserta umum maupun mahasiswa.
- **Verifikasi Pembayaran Manual (Proses Manual yang Disengaja):** Pada tahap MVP, perubahan status pembayaran peserta (`Menunggu`, `Lunas`, `Batal`) dilakukan secara manual oleh Admin tanpa integrasi payment gateway pihak ketiga.
- **Akses Publik Landing Page (Asumsi Pengembang):** Rute `/` akan dialihkan menjadi Landing Page publik (dapat diakses Guest & Peserta) sedangkan Admin/User terautentikasi mengakses `/dashboard`, sehingga perlu penyesuaian minor pada rute `/` dan test eksisting yang sebelumnya langsung me-redirect `/` ke `/login`.
- **Batasan Lingkungan Pengembangan Tim:** Proyek berjalan lokal menggunakan Laragon (`DB_PORT=3315`) atau XAMPP (`DB_PORT=3306`) dan tidak boleh diletakkan di dalam folder sinkronisasi OneDrive karena dapat mengunci direktori `bootstrap/cache`.

# 6. Kebutuhan Fungsional (Functional Requirements)

## 6.1 Guest / Peserta — Landing Page Publik

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **LAND-1** | Pengunjung dapat mengakses halaman utama (Landing Page) yang memuat navbar navigasi (Agenda Event, Pembicara, Tiket, FAQ, Login, Daftar) serta Hero Section dengan tombol CTA menuju katalog event. | **Wajib** |
| **LAND-2** | Sistem menampilkan seksi panduan 3 langkah pendaftaran (*Buat Akun Cepat*, *Pilih Kategori Tiket*, *Pantau Status Hadir*). | **Penting** |
| **LAND-3** | Pengunjung dapat mencari event berdasarkan kata kunci serta memfilter katalog Agenda Event & Workshop berdasarkan kategori (`Semua`, `Teknologi`, `Bisnis`). | **Wajib** |
| **LAND-4** | Sistem menampilkan seksi profil pembicara/praktisi yang memuat nama, institusi, bidang keahlian, topik workshop, dan tautan portofolio. | **Wajib** |
| **LAND-5** | Sistem menampilkan perbandingan kategori tiket (`Early Bird`, `Regular`, `VIP`) beserta harga, sisa kuota, daftar benefit, dan tombol CTA *Pesan Tiket* yang mengarahkan ke form pendaftaran (atau login jika belum masuk). | **Wajib** |
| **LAND-6** | Pengunjung dapat membuka dan menutup daftar pertanyaan umum pada seksi FAQ berbentuk accordion interaktif. | **Penting** |
| **LAND-7** | Sistem menampilkan banner ajakan (*CTA Banner*) dan footer berisi ringkasan platform serta tautan navigasi cepat. | **Penting** |

## 6.2 Semua Pengguna — Autentikasi & Manajemen Sesi

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **AUTH-1** | Pengguna baru dapat mendaftar akun melalui `/register` dengan mengisi Nama Lengkap, Email, Peran (`peserta` atau `admin`, default `peserta`), dan Kata Sandi (minimal 6 karakter dengan konfirmasi) tanpa field NIM dan Prodi. | **Wajib** |
| **AUTH-2** | Pengguna terdaftar dapat masuk melalui `/login` menggunakan Email dan Kata Sandi dengan regenerasi sesi untuk mencegah *session fixation*. | **Wajib** |
| **AUTH-3** | Sistem menolak login dan memaksa logout secara otomatis melalui middleware `EnsureUserIsActive` apabila akun pengguna memiliki status `is_active = false`. | **Wajib** |
| **AUTH-4** | Pengguna yang sudah login dapat keluar dari sistem melalui `/logout` dengan penghancuran sesi dan regenerasi token CSRF. | **Wajib** |
| **AUTH-5** | Sistem mengarahkan Guest yang mengakses halaman terproteksi ke `/login` (`302`) dan menampilkan halaman `403 Forbidden` yang informatif jika pengguna mengakses rute di luar hak perannya. | **Wajib** |

## 6.3 Admin & Peserta — Dashboard Utama

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **DASH-1** | Sistem menampilkan App Shell dengan sidebar navigasi (Dashboard, Master Event, Pembicara, Tiket & Kategori, Peserta, Profil Akun) yang responsif (fixed di desktop, slide-over drawer di mobile/tablet) serta badge peran aktif pengguna. | **Wajib** |
| **DASH-2** | Sistem menampilkan 4 kartu KPI statistik secara real-time: jumlah Master Event, jumlah Pembicara, jumlah Kategori Tiket, dan Total Peserta. | **Wajib** |
| **DASH-3** | Pengguna dapat memfilter kartu Event Aktif dan Kategori Tiket melalui kolom pencarian (live search) di top header bar beserta tampilan *empty state* dan tombol reset pencarian. | **Penting** |
| **DASH-4** | Sistem menampilkan kartu Event & Workshop Aktif dan kartu Tiket & Kategori yang dapat diklik untuk menampilkan detail (jadwal, lokasi, kuota, benefit, silabus) melalui modal atau halaman detail. | **Wajib** |
| **DASH-5** | Sistem menampilkan kalender bulanan interaktif yang menandai tanggal pelaksanaan event/workshop dan menampilkan ringkasan agenda ketika tanggal bertanda diklik. | **Penting** |
| **DASH-6** | Admin dapat melihat ringkasan status pembayaran peserta (`Lunas`, `Menunggu`, `Batal`), daftar pembicara unggulan, popover notifikasi pendaftaran terbaru, serta tombol aksi cepat `+ Tambah Event`, `+ Tambah Tiket`, dan `+ Speaker` yang disembunyikan bagi Peserta. | **Wajib** |

## 6.4 Admin & Peserta — Modul Master Event (Individu A)

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **EVNT-1** | Admin dan Peserta dapat melihat daftar seluruh event & workshop beserta kategori (`Teknologi`/`Bisnis`), durasi sesi, deskripsi, silabus, tanggal pelaksanaan, dan lokasi. | **Wajib** |
| **EVNT-2** | Admin dapat menambahkan data master event baru dengan validasi field wajib (`judul_event`, `deskripsi`, `kategori`, `silabus`, `durasi_sesi`) dan opsional (`tanggal_mulai`, `lokasi`). | **Wajib** |
| **EVNT-3** | Admin dapat memperbarui dan menghapus data master event; akses tambah/ubah/hapus oleh Peserta ditolak sistem (`403 Forbidden`). | **Wajib** |

## 6.5 Admin & Peserta — Modul Pembicara / Speaker (Individu B)

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **SPKR-1** | Admin dan Peserta dapat melihat daftar pembicara beserta nama, email, nomor HP, topik workshop, institusi, bidang keahlian, dan tautan portofolio. | **Wajib** |
| **SPKR-2** | Admin dapat menambahkan, mengubah, dan menghapus data pembicara; akses modifikasi oleh Peserta ditolak sistem (`403 Forbidden`). | **Wajib** |

## 6.6 Admin & Peserta — Modul Tiket & Kategori (Individu C)

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **TKT-1** | Admin dan Peserta dapat melihat daftar kategori tiket (`Early Bird`, `Regular`, `VIP`), harga, kuota kursi, benefit, dan poster/gambar tiket. | **Wajib** |
| **TKT-2** | Admin dapat menambah dan memperbarui kategori tiket beserta unggah foto/poster tiket (format gambar maks. 2 MB) dengan penghapusan file gambar lama secara otomatis saat diganti. | **Wajib** |
| **TKT-3** | Admin dapat menghapus kategori tiket beserta file poster terkait; akses tambah/ubah/hapus oleh Peserta ditolak sistem (`403 Forbidden`). | **Wajib** |
| **TKT-4** | Peserta dapat mengklik tombol *Pesan Tiket* pada salah satu kategori tiket untuk langsung menuju formulir pendaftaran peserta dengan kategori tiket terpilih otomatis. | **Wajib** |

## 6.7 Admin & Peserta — Modul Peserta & Biodata (Individu D)

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **PSRT-1** | Admin dapat melihat seluruh daftar peserta terdaftar beserta pilihan tiket dan status pembayarannya; Peserta hanya melihat data pendaftaran miliknya sendiri. | **Wajib** |
| **PSRT-2** | Admin dan Peserta dapat mendaftarkan peserta baru dengan memilih kategori tiket serta mengisi `nama_lengkap`, `email`, `no_hp`, dan `institusi` (otomatis terhubung ke `user_id` akun login). | **Wajib** |
| **PSRT-3** | Peserta hanya dapat mengedit biodata pendaftarannya sendiri dan dilarang mengakses atau mengedit data peserta lain (`403 Forbidden` via `PesertaPolicy` Anti-IDOR). | **Wajib** |
| **PSRT-4** | Hanya Admin yang dapat mengubah `status_pembayaran` (`Menunggu`, `Lunas`, `Batal`) dan menghapus data peserta (dilindungi baik di UI maupun validasi server-side controller). | **Wajib** |

## 6.8 Pengembang / Klien Eksternal — RESTful API JSON

| **ID** | **Kebutuhan Fungsional** | **Prioritas** |
| --- | --- | --- |
| **API-1** | Sistem menyediakan endpoint RESTful API JSON minimal untuk membaca data modul (seperti `GET /api/tickets`, `GET /api/events`) dengan format JSON terstandar. | **Penting** |
| **API-2** | Sistem menyediakan autentikasi API berbasis Laravel Sanctum token untuk endpoint modifikasi data (POST/PUT/DELETE) sesuai hak akses role. | **Fase 2** |

# 7. Alur Pengguna Utama (Key User Flows)

## 7.1 Alur Pendaftaran Workshop oleh Pengunjung / Peserta (Happy Path)

1. Pengunjung (Guest) membuka Landing Page publik dan menjelajahi katalog Agenda Event, Pembicara, serta membandingkan kategori tiket (`Early Bird`, `Regular`, `VIP`).
2. Pengunjung mengklik tombol *Pesan Tiket* atau *Buat Akun Sekarang* dan diarahkan ke halaman `/register` (atau `/login` jika sudah memiliki akun).
3. Pengguna mengisi Nama Lengkap, Email, dan Password, lalu menekan *Daftar & Buat Akun*; sistem membuat akun dengan role `"peserta"`, status aktif `"true"`, dan mengarahkan ke `/dashboard`.
4. Peserta membuka menu *Tiket & Kategori* atau tombol *+ Daftar Peserta*, memilih kategori tiket yang diinginkan, melengkapi No HP dan Institusi, lalu menyimpan formulir.
5. Sistem mencatat pendaftaran ke tabel `peserta` dengan relasi `user_id` dan `id_tiket` serta status awal `"Menunggu"` (atau sesuai ketentuan Admin), lalu menampilkan daftar pendaftaran milik peserta tersebut di `/peserta`.

## 7.2 Alur Pengelolaan Event, Tiket & Verifikasi Pembayaran oleh Admin

1. Admin masuk melalui `/login` menggunakan akun ber-role `"admin"` dan diarahkan ke Admin Dashboard.
2. Pada Dashboard, Admin memantau 4 kartu KPI, jadwal pada kalender workshop, serta notifikasi pendaftaran baru berstatus `"Menunggu"`.
3. Admin menambahkan atau memperbarui data Master Event (`/events`), Pembicara (`/speakers`), atau Kategori Tiket (`/tickets`) lengkap dengan poster tiket; sistem memvalidasi input dan menyimpan perubahan.
4. Admin membuka menu *Peserta* (`/peserta`), memilih pendaftar yang sudah menyelesaikan pembayaran, mengubah `status_pembayaran` dari `"Menunggu"` menjadi `"Lunas"`, lalu menyimpan.
5. Sistem memperbarui status menjadi `"Lunas"` dan angka ringkasan status pembayaran di Dashboard ikut terbarui.

## 7.3 Alur Pengecualian — Penolakan Akses Tanpa Izin & Akun Nonaktif

1. Pengguna dengan akun berstatus `is_active = false` mencoba masuk melalui `/login` (atau masih memiliki sesi aktif saat akun dinonaktifkan).
2. `AuthController` / middleware `EnsureUserIsActive` memutus sesi secara otomatis, menginvalidasi token CSRF, dan mengembalikan pengguna ke `/login` dengan pesan error penolakan akun nonaktif.
3. Pengguna ber-role `"peserta"` yang sudah login mencoba mengakses URL khusus Admin (misalnya `/tickets/create` atau `DELETE /events/{id}`) atau mencoba membuka halaman edit peserta milik pengguna lain (`/peserta/{id_orang_lain}/edit`).
4. Middleware `EnsureUserHasRole` atau `PesertaPolicy` mencegat permintaan di sisi server sebelum data diproses dan mengembalikan halaman `"403 Forbidden"` yang menampilkan informasi peran akun saat ini serta tombol kembali ke Dashboard.

# 8. Model Data (High-Level)

| **Entitas** | **Field Utama** | **Keterangan** |
| --- | --- | --- |
| **users** | `id`, `nama`, `nim`, `prodi`, `role`, `is_active`, `email`, `password`, `created_at`, `updated_at` | Menyimpan akun pengguna. `role` bertipe enum (`admin`, `peserta`); `nim` dan `prodi` bersifat `nullable`; `is_active` untuk kontrol blokir akun. |
| **events** | `id`, `judul_event`, `deskripsi`, `kategori`, `silabus`, `durasi_sesi`, `tanggal_mulai`, `lokasi`, `[banner_image]`, `created_at`, `updated_at` | Master data agenda event & workshop (Modul A). `kategori` bernilai `Teknologi` atau `Bisnis`. |
| **speakers** | `id`, `nama`, `email`, `topik`, `keahlian`, `institusi`, `portofolio`, `no_hp`, `foto`, `created_at`, `updated_at` | Data narasumber/pembicara (Modul B). |
| **tickets** | `id`, `tipe_tiket`, `harga`, `kuota`, `benefit`, `gambar`, `created_at`, `updated_at` | Kategori tiket (Modul C: Early Bird, Regular, VIP) beserta poster unggahan. |
| **peserta** | `id`, `user_id`, `id_tiket`, `nama_lengkap`, `email`, `no_hp`, `institusi`, `status_pembayaran`, `[kode_tiket]`, `[bukti_bayar]`, `created_at`, `updated_at` | Data pendaftaran peserta (Modul D). Berelasi FK ke `users.id` (`nullOnDelete`) dan `tickets.id` (`cascadeOnDelete`). `status_pembayaran` bernilai `Menunggu`, `Lunas`, atau `Batal`. |
| **personal_access_tokens** | `id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at` | Tabel bawaan Laravel Sanctum untuk autentikasi RESTful API. |

**Catatan:** field dalam [tanda kurung siku] merupakan bagian dari fitur usulan/Fase Lanjutan (Bab 11).

# 9. Kebutuhan Non-Fungsional (Non-Functional Requirements)

- **Keamanan & Hak Akses :** Seluruh kata sandi wajib di-hash dengan Bcrypt; seluruh form web wajib dilindungi token CSRF (`419 Page Expired` bila tidak valid); urutan middleware wajib menjalankan `auth` -> `active` -> `role`; validasi hak akses wajib diterapkan di sisi server (Middleware + Policy) bukan hanya menyembunyikan tombol di tampilan; `PesertaController` wajib memblokir manipulasi payload `status_pembayaran` dari non-Admin.
- **Privasi Data (Anti-IDOR) :** Peserta tidak boleh dapat membaca, memodifikasi, atau menebak URL pendaftaran milik peserta lain melalui manipulasi parameter ID di URL.
- **Responsivitas & Antarmuka :** Landing Page dan Admin Dashboard harus responsif pada layar desktop, tablet, dan mobile (sidebar berubah menjadi drawer pada layar `< 1024px`, tabel mendukung horizontal scroll, target sentuh tombol minimal `44px` pada dashboard).
- **Performa & Ketersediaan :** Query tampilan daftar peserta menggunakan *eager loading* (`Peserta::with('ticket')`) untuk menghindari masalah N+1; gambar poster tiket dibatasi maksimal 2 MB dengan validasi MIME type.
- **Portabilitas & Deployment :** Konfigurasi sensitif dipisahkan di `.env` (tidak di-commit); proyek dapat dijalankan lintas lingkungan lokal (Laragon/XAMPP) dengan `composer install` dan `php artisan migrate --seed`, serta siap dioptimasi (`config:cache`, `route:cache`, `view:cache`) untuk hosting produksi.

# 10. Integrasi Pihak Ketiga

| **Layanan** | **Fungsi** | **Catatan** |
| --- | --- | --- |
| **Tailwind CSS CDN** | Styling utilitas antarmuka Landing Page & Dashboard | Digunakan pada tahap MVP; dapat dipindah ke build Vite lokal saat produksi. |
| **Google Fonts (Plus Jakarta Sans & Inter)** | Tipografi antarmuka Dashboard & Landing Page | Dimuat melalui CDN Google Fonts. |
| **Lucide Icons (unpkg CDN)** | Ikonografi UI pada Dashboard Admin | Digunakan sesuai referensi HTML Dashboard. |
| **Laravel Sanctum** | Autentikasi token untuk RESTful API JSON | Sudah terpasang di `composer.json`; endpoint API penuh masuk Fase Lanjutan / Minggu 11–14. |
| **Payment Gateway (Midtrans / Xendit)** | Pembayaran tiket otomatis dan pembaruan status real-time | Fase Lanjutan (di luar MVP). |
| **SMTP Mail / Mailpit** | Pengiriman notifikasi email & e-ticket pendaftaran | Fase Lanjutan (di luar MVP). |

# 11. Fitur Usulan / Fase Lanjutan

- **RESTful API JSON Lengkap (Minggu 11–14).** Menyediakan endpoint JSON CRUD untuk modul Event, Speaker, Tiket, dan Peserta menggunakan Laravel API Resources serta token Sanctum agar data dapat dikonsumsi oleh aplikasi mobile atau frontend terpisah.
- **Manajemen Pengguna (User Management) oleh Admin.** Halaman khusus Admin (menggunakan Gate `manage-users`) untuk melihat daftar akun terdaftar, mengubah role, serta mengaktifkan/menonaktifkan (`is_active`) akun secara langsung dari UI tanpa mengubah database manual.
- **Pengurangan Kuota Tiket Otomatis & Kode E-Ticket.** Mengurangi `tickets.kuota` secara atomik saat pendaftaran berstatus `Lunas` dan menerbitkan `[kode_tiket]` unik (QR Code) untuk check-in kehadiran di lokasi acara.
- **Upload Bukti Pembayaran / Integrasi Payment Gateway.** Menambahkan field `[bukti_bayar]` agar peserta dapat mengunggah bukti transfer untuk diverifikasi Admin, atau mengintegrasikan payment gateway untuk mengubah status menjadi `Lunas` secara otomatis.
- **Relasi Multi-Event terhadap Tiket & Speaker.** Menghubungkan tabel `tickets` dan `speakers` dengan `event_id` agar setiap event memiliki daftar pembicara dan variasi harga tiket masing-masing.
- **Halaman Detail (`show`) Lengkap & Audit Profil.** Melengkapi view `events/show`, `speakers/show`, dan `peserta/show` serta memastikan `ProfilController` menampilkan profil `Auth::user()` (bukan `User::first()`).

# 12. Pertanyaan Terbuka / TBD

- **Nama Brand Final:** Saat ini disepakati menggunakan **EventApp** sebagai nama proyek sementara secara konsisten di Landing Page maupun Admin Dashboard (menggantikan nama *rame+* dan *Wings* pada referensi desain). Perlu konfirmasi apakah nama **EventApp** akan ditetapkan sebagai nama final atau diganti sebelum rilis.
- **Arah Visual Final vs Desain Polos Eksisting:** Sebelumnya tim menyepakati tampilan Blade polos sederhana (Tailwind standar), sementara referensi baru menghadirkan Landing Page bergaya modern playful dan Admin Dashboard bergaya Bento/SaaS (ungu `#6F26FC` + mint glow). Perlu dikonfirmasi apakah seluruh tampilan Laravel akan di-upgrade penuh mengikuti kedua referensi baru ini.
- **Status Default Pendaftaran Peserta:** Saat Peserta mendaftar sendiri melalui `/peserta/create`, apakah `status_pembayaran` default-nya harus `"Menunggu"` (menunggu verifikasi Admin) atau `"Lunas"` (seperti default kolom migrasi saat ini)?
- **Akses Publik untuk Detail Event/Tiket:** Apakah Guest pada Landing Page diperbolehkan membuka detail penuh event dan pembicara tanpa login, atau login hanya diwajibkan ketika menekan tombol *Pesan Tiket*?
- **Platform Hosting Deployment (Minggu 11–14):** Belum diputuskan penyedia hosting yang akan dipakai untuk *live deployment* (misalnya shared hosting cPanel, Railway, Render, atau VPS kampus) beserta domain/subdomain akhirnya.
- **Cakupan Endpoint RESTful API Wajib:** Perlu dipastikan apakah deliverable Minggu 11–14 cukup 1 endpoint per anggota kelompok (4 endpoint total) atau CRUD API penuh untuk semua modul.

# 13. Glosarium

- **ABAC (Attribute-Based Access Control) :** Mekanisme otorisasi yang mengevaluasi atribut pengguna dan objek data (contoh: mencocokkan `user_id` pemilik data pada `PesertaPolicy`).
- **Anti-IDOR (Insecure Direct Object Reference) :** Upaya pencegahan agar pengguna tidak dapat mengakses atau memodifikasi data milik pengguna lain hanya dengan mengganti angka ID pada URL.
- **App Shell :** Kerangka antarmuka aplikasi dashboard yang terdiri dari sidebar navigasi tetap, top header bar, dan area konten utama.
- **Gate & Policy :** Fitur otorisasi bawaan Laravel; Gate digunakan untuk izin berbasis peran/aksi umum, sedangkan Policy mengelompokkan aturan otorisasi terhadap satu model tertentu.
- **KPI (Key Performance Indicator) :** Angka metrik ringkasan pada bagian atas dashboard (total event, pembicara, kategori tiket, dan peserta).
- **Middleware :** Lapisan penyaring permintaan HTTP yang berjalan sebelum mencapai Controller (dalam proyek ini: `auth`, `guest`, `active`, dan `role`).
- **MVP (Minimum Viable Product) :** Versi awal produk yang memuat seluruh fitur inti wajib agar aplikasi dapat digunakan dan dievaluasi.
- **RBAC (Role-Based Access Control) :** Pengaturan hak akses berdasarkan peran akun pengguna (`admin` dan `peserta`).
- **Sanctum :** Paket resmi Laravel untuk autentikasi API berbasis token.

---
