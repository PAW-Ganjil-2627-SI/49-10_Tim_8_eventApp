@extends('layouts.public')

@section('title', 'Profil Peserta — EventApp')

@section('content')
@php
    $initials = collect(preg_split('/\s+/', trim($user->nama)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($p, 0, 1)))
        ->implode('') ?: 'PS';
@endphp

<section class="portal-panel">
    <a href="{{ route('landing') }}" class="portal-back">&larr; Kembali ke Beranda</a>

    <div class="portal-card portal-card-featured portal-hero-profile">
        <div class="portal-profile-identity">
            <div class="portal-avatar-lg" aria-hidden="true">{{ $initials }}</div>
            <div>
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <span class="badge-pill" style="background:var(--lime); color:var(--ink);">PESERTA WORKSHOP</span>
                    <span class="badge-pill" style="background:rgba(255,255,255,0.18); color:#fff;">Akun Aktif</span>
                </div>
                <h1 style="font-family:Urbanist,sans-serif; font-size:28px; font-weight:800; margin-top:6px;">{{ $user->nama }}</h1>
                <p style="font-size:14.5px; color:#dcd8ff;">{{ $user->email }}</p>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('tiket-saya.index') }}" class="button" style="background:var(--lime); color:var(--ink);">
                <span>Tiket Saya</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="button creator-cta-secondary" style="min-height:44px; padding:10px 20px;">
                    Keluar
                </button>
            </form>
        </div>
    </div>

    <div class="portal-grid-equal">
        <div class="portal-card">
            <h2 style="font-family:Urbanist,sans-serif; font-size:22px; font-weight:800; margin-bottom:16px;">Informasi Akun</h2>
            <form action="{{ route('profil.update') }}" method="POST" class="portal-form">
                @csrf
                @method('PUT')

                <div class="portal-field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required class="portal-input">
                    @error('nama')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="portal-field">
                    <label for="email">Email Aktif</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="portal-input">
                    @error('email')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="portal-form-row">
                    <div class="portal-field">
                        <label for="nim">NIM (Opsional)</label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim', $user->nim) }}" placeholder="Opsional untuk mahasiswa" class="portal-input">
                        @error('nim')
                            <span class="portal-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="portal-field">
                        <label for="prodi">Program Studi / Instansi (Opsional)</label>
                        <input type="text" id="prodi" name="prodi" value="{{ old('prodi', $user->prodi) }}" placeholder="Contoh: S1 Sistem Informasi" class="portal-input">
                        @error('prodi')
                            <span class="portal-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="button">Simpan Profil</button>
                </div>
            </form>
        </div>

        <div class="portal-card">
            <h2 style="font-family:Urbanist,sans-serif; font-size:22px; font-weight:800; margin-bottom:16px;">Keamanan Kata Sandi</h2>
            <form action="{{ route('profil.password') }}" method="POST" class="portal-form">
                @csrf
                @method('PUT')

                <div class="portal-field">
                    <label for="current_password">Kata Sandi Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" required class="portal-input">
                    @error('current_password')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="portal-field">
                    <label for="password">Kata Sandi Baru (Min. 6 Karakter)</label>
                    <input type="password" id="password" name="password" required class="portal-input">
                    @error('password')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="portal-field">
                    <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="portal-input">
                </div>

                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="button">Perbarui Kata Sandi</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
