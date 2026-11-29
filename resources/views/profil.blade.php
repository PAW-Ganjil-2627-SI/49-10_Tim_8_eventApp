@extends('layouts.eventapp')

@section('title', 'EventApp — Profil Akun')
@section('page_title', 'Profil Akun')

@section('content')
@php
  $isAdmin = $user && $user->isAdmin();
  $roleLabel = $isAdmin ? 'ADMINISTRATOR' : 'PESERTA WORKSHOP';
@endphp
<div class="flex flex-col gap-lg">

  <!-- Row 1: Identity Hero Card (Auth::user()) -->
  <section aria-label="Identitas Akun Pengguna" class="bg-surface/85 backdrop-blur-md rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-surface flex flex-col md:flex-row md:items-center justify-between gap-lg">
    <div class="flex items-center gap-lg">
      <div class="w-16 h-16 rounded-full overflow-hidden ring-4 ring-primary-soft shrink-0">
        <svg viewBox="0 0 64 64" class="w-full h-full" aria-hidden="true">
          <rect width="64" height="64" fill="#C9DAF8"></rect>
          <path d="M16 33C16 21.5 23.2 14 32 14C40.8 14 48 21.5 48 33V45H16V33Z" fill="#2A2342"></path>
          <path d="M12 64C12 53.5 20.5 47 32 47C43.5 47 52 53.5 52 64H12Z" fill="#F5B82E"></path>
          <rect x="27" y="40" width="10" height="10" rx="5" fill="#F4C7A1"></rect>
          <circle cx="32" cy="31" r="11" fill="#F9D5B5"></circle>
          <path d="M21 27C22.5 20 27 17.5 32 17.5C37.5 17.5 42 20.5 43 28C39 24.5 35 23 31 23.5C26.5 24 23.5 25.5 21 27Z" fill="#2A2342"></path>
          <circle cx="28" cy="31" r="1.4" fill="#111322"></circle>
          <circle cx="36" cy="31" r="1.4" fill="#111322"></circle>
          <path d="M28.5 35.5C29.8 37.2 34.2 37.2 35.5 35.5" stroke="#111322" stroke-width="1.8" stroke-linecap="round" fill="none"></path>
        </svg>
      </div>
      <div class="min-w-0">
        <div class="flex items-center gap-sm flex-wrap">
          <h2 class="font-headline text-headline-lg text-ink-primary">{{ $user->nama ?? 'Pengguna' }}</h2>
          <span class="font-headline text-label-sm px-md py-xs rounded-full {{ $isAdmin ? 'bg-accent-amber-soft' : 'bg-accent-mint-soft' }} text-ink-primary">
            {{ $roleLabel }}
          </span>
        </div>
        <p class="font-body text-body-md text-ink-secondary mt-xs">{{ $user->email ?? '-' }}</p>
        <div class="flex items-center gap-md flex-wrap mt-sm">
          <span class="inline-flex items-center gap-xs font-body text-label-md text-ink-primary bg-accent-mint-soft px-sm py-xs rounded-full">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-accent-mint" aria-hidden="true"></i>
            <span>{{ ($user && $user->is_active) ? 'Akun Aktif' : 'Akun Nonaktif' }}</span>
          </span>
          <span class="font-body text-label-md text-ink-secondary tabular-nums">
            {{ $user->prodi ? $user->prodi . ' • ' : '' }}EventApp
          </span>
        </div>
      </div>
    </div>

    <div class="flex items-center gap-sm shrink-0">
      <button id="logout-modal-btn" type="button" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle bg-surface text-ink-primary font-headline text-label-md hover:bg-accent-amber-soft transition-colors duration-state-change flex items-center gap-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
        <span>Keluar (Logout)</span>
      </button>
    </div>
  </section>

  <!-- Row 2: 2-Column Bento (Left 2 cols: Edit Profil; Right 1 col: Keamanan & Sesi) -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg items-start">

    <!-- Left 2 Columns: Edit Informasi Profil (users table) -->
    <section aria-labelledby="edit-profile-heading" class="lg:col-span-2 bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
      <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
        <div>
          <h2 id="edit-profile-heading" class="font-headline text-headline-md text-ink-primary">Informasi Akun &amp; Biodata</h2>
        </div>
      </div>

      <form action="{{ route('profil.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-base">
        @csrf
        @method('PUT')

        <div>
          <label for="input-nama" class="block font-body text-label-md text-ink-primary mb-xs">Nama Lengkap *</label>
          <input id="input-nama" name="nama" type="text" required maxlength="100" value="{{ old('nama', $user->nama ?? '') }}" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        </div>

        <div>
          <label for="input-email" class="block font-body text-label-md text-ink-primary mb-xs">Alamat Email *</label>
          <input id="input-email" name="email" type="email" required maxlength="100" value="{{ old('email', $user->email ?? '') }}" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        </div>

        <div>
          <label for="input-nim" class="block font-body text-label-md text-ink-primary mb-xs">NIM <span class="text-ink-secondary">(Opsional)</span></label>
          <input id="input-nim" name="nim" type="text" maxlength="30" placeholder="Kosongkan jika peserta umum" value="{{ old('nim', $user->nim ?? '') }}" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary tabular-nums placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        </div>

        <div>
          <label for="input-prodi" class="block font-body text-label-md text-ink-primary mb-xs">Program Studi <span class="text-ink-secondary">(Opsional)</span></label>
          <input id="input-prodi" name="prodi" type="text" maxlength="100" placeholder="cth. S1 Sistem Informasi" value="{{ old('prodi', $user->prodi ?? '') }}" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        </div>

        <div class="md:col-span-2 pt-sm flex items-center justify-between gap-base flex-wrap">
          <button type="submit" class="min-h-[44px] px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            Simpan Perubahan Profil
          </button>
        </div>
      </form>
    </section>

    <!-- Right 1 Column: Keamanan Kata Sandi (ProfilController@updatePassword) -->
    <section aria-labelledby="security-heading" class="lg:col-span-1 bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex flex-col gap-base">
      <div>
        <h2 id="security-heading" class="font-headline text-headline-md text-ink-primary">Keamanan &amp; Kata Sandi</h2>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Enkripsi Bcrypt &amp; regenerasi sesi aktif.</p>
      </div>

      <form action="{{ route('profil.password') }}" method="POST" class="flex flex-col gap-md">
        @csrf
        @method('PUT')
        <div>
          <label for="input-pass-current" class="block font-body text-label-md text-ink-primary mb-xs">Kata Sandi Saat Ini</label>
          <input id="input-pass-current" name="current_password" type="password" required placeholder="••••••••" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        </div>
        <div>
          <label for="input-pass-new" class="block font-body text-label-md text-ink-primary mb-xs">Kata Sandi Baru (min. 6 karakter)</label>
          <input id="input-pass-new" name="password" type="password" minlength="6" required placeholder="Minimal 6 karakter" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        </div>
        <div>
          <label for="input-pass-confirm" class="block font-body text-label-md text-ink-primary mb-xs">Konfirmasi Kata Sandi Baru</label>
          <input id="input-pass-confirm" name="password_confirmation" type="password" minlength="6" required placeholder="Ulangi kata sandi baru" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        </div>
        <button type="submit" class="w-full min-h-[44px] px-base py-md rounded-button bg-primary-soft text-primary font-headline text-body-md hover:bg-primary hover:text-on-primary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          Perbarui Kata Sandi
        </button>
      </form>
    </section>

  </div>

  <!-- Row 3: Hak Akses RBAC Akun Aktif -->
  <section aria-labelledby="rbac-summary-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <h2 id="rbac-summary-heading" class="font-headline text-headline-md text-ink-primary flex items-center gap-sm">
        <i data-lucide="lock" class="w-5 h-5 text-ink-secondary" aria-hidden="true"></i>
        <span>Matriks Hak Akses Akun (RBAC &amp; Anti-IDOR)</span>
      </h2>
      <span class="font-body text-label-md text-ink-secondary">Dilindungi Middleware &amp; Policy</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-base">
      <div class="p-base rounded-inner bg-canvas-bg border border-border-subtle">
        <p class="font-headline text-headline-sm text-ink-primary mb-xs">Modul A • Event</p>
        <p class="font-body text-label-md text-ink-secondary">
          {{ $isAdmin ? 'CRUD Penuh (Create, Read, Update, Delete)' : 'Hanya Baca Katalog Event (403 jika Create/Edit)' }}
        </p>
      </div>
      <div class="p-base rounded-inner bg-canvas-bg border border-border-subtle">
        <p class="font-headline text-headline-sm text-ink-primary mb-xs">Modul B • Pembicara</p>
        <p class="font-body text-label-md text-ink-secondary">
          {{ $isAdmin ? 'CRUD Penuh (Kelola Narasumber & Portofolio)' : 'Hanya Baca Daftar Pembicara' }}
        </p>
      </div>
      <div class="p-base rounded-inner bg-canvas-bg border border-border-subtle">
        <p class="font-headline text-headline-sm text-ink-primary mb-xs">Modul C • Tiket</p>
        <p class="font-body text-label-md text-ink-secondary">
          {{ $isAdmin ? 'CRUD Penuh (Harga, Kuota & Poster 2MB)' : 'Lihat Katalog & Klik Pesan Tiket' }}
        </p>
      </div>
      <div class="p-base rounded-inner bg-canvas-bg border border-border-subtle">
        <p class="font-headline text-headline-sm text-ink-primary mb-xs">Modul D • Peserta</p>
        <p class="font-body text-label-md text-ink-secondary">
          {{ $isAdmin ? 'Lihat Semua & Verifikasi Status Pembayaran' : 'Hanya Data Sendiri (Anti-IDOR Aktif)' }}
        </p>
      </div>
    </div>
  </section>

</div>
@endsection

@push('modals')
  <!-- Modal Konfirmasi Logout (Real POST /logout) -->
  <div id="logout-modal" role="dialog" aria-modal="true" aria-labelledby="logout-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center p-base bg-ink-primary/30 backdrop-blur-[2px]">
    <div class="bg-surface rounded-outer p-xl max-w-md w-full shadow-[0_20px_50px_-12px_rgba(17,19,34,0.18)] border border-border-subtle">
      <div class="flex items-start justify-between gap-base mb-base">
        <div>
          <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-sm">AuthController • POST /logout</span>
          <h2 id="logout-modal-title" class="font-headline text-headline-md text-ink-primary">Keluar dari EventApp?</h2>
        </div>
        <button id="logout-modal-close" type="button" aria-label="Tutup modal" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <p class="font-body text-body-md text-ink-secondary mb-xl">Sesi Anda akan diinvalidasi dan token CSRF diperbarui sebelum kembali ke halaman <code class="text-primary">/login</code>.</p>
      <form action="{{ route('logout') }}" method="POST" class="flex items-center justify-end gap-md">
        @csrf
        <button id="logout-modal-cancel" type="button" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
          Batal
        </button>
        <button type="submit" class="min-h-[44px] px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
          Ya, Keluar
        </button>
      </form>
    </div>
  </div>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const logoutModal = document.getElementById('logout-modal');
    function openLogoutModal() {
      logoutModal?.classList.remove('hidden');
      logoutModal?.classList.add('flex');
    }
    function closeLogoutModal() {
      logoutModal?.classList.add('hidden');
      logoutModal?.classList.remove('flex');
    }

    document.getElementById('logout-modal-btn')?.addEventListener('click', openLogoutModal);
    document.getElementById('logout-modal-close')?.addEventListener('click', closeLogoutModal);
    document.getElementById('logout-modal-cancel')?.addEventListener('click', closeLogoutModal);
    logoutModal?.addEventListener('click', (e) => {
      if (e.target === logoutModal) closeLogoutModal();
    });
  });
</script>
@endpush
