<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | EventApp</title>
    <meta name="description" content="Daftar akun EventApp untuk mengikuti event dan workshop serta memantau status tiket Anda.">
    <meta name="theme-color" content="#3015ff">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <script src="{{ asset('js/auth.js') }}" defer></script>
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-aurora" aria-label="Informasi Pendaftaran EventApp">
            <div class="auth-aurora-top">
                <a href="{{ route('landing') }}" class="auth-brand" aria-label="EventApp Beranda">
                    <span class="auth-brand-mark" aria-hidden="true">E<span>+</span></span>
                    <span class="auth-brand-name">EventApp</span>
                </a>
            </div>

            <div class="liquid-glass-lens">
                <p class="lens-kicker">Pendaftaran Akun Baru</p>
                <h2 class="lens-headline">Buat akun sekali untuk daftar workshop dan pantau tiket Anda.</h2>
                <p class="lens-note">Isi nama, email aktif, dan kata sandi untuk langsung memilih jadwal event yang tersedia.</p>
            </div>
        </section>

        <section class="auth-workspace" aria-labelledby="register-heading">
            <div class="auth-workspace-inner">
                <div class="auth-form-mark" aria-hidden="true">E<span>+</span></div>

                <header class="auth-header">
                    <h1 id="register-heading" class="auth-title">Buat Akun EventApp</h1>
                    <p class="auth-subtitle">Lengkapi data di bawah ini untuk memesan tiket dan memantau status pendaftaran Anda.</p>
                </header>

                @if ($errors->any())
                    <div class="auth-alert auth-alert--error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 8v4"></path>
                            <path d="M12 16h.01"></path>
                        </svg>
                        <div>
                            @if ($errors->count() === 1)
                                {{ $errors->first() }}
                            @else
                                <ul class="auth-alert-list">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endif

                <form action="{{ route('register.process') }}" method="POST" class="auth-form" data-auth-form novalidate>
                    @csrf

                    <div class="auth-field">
                        <label for="nama" class="auth-label">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            value="{{ old('nama') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Nama lengkap Anda"
                            class="auth-input"
                            @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror
                        >
                        @error('nama')
                            <p id="nama-error" class="auth-field-error" role="alert">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                        <p id="nama-client-error" class="auth-field-error" role="alert" hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>
                            <span></span>
                        </p>
                    </div>

                    <div class="auth-field">
                        <label for="email" class="auth-label">Email Aktif</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            inputmode="email"
                            placeholder="nama@email.com"
                            class="auth-input"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        >
                        @error('email')
                            <p id="email-error" class="auth-field-error" role="alert">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                        <p id="email-client-error" class="auth-field-error" role="alert" hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>
                            <span></span>
                        </p>
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label">Kata Sandi</label>
                        <div class="auth-input-wrap">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                minlength="6"
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                class="auth-input auth-input--password"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            >
                            <button
                                type="button"
                                class="auth-toggle-pw"
                                data-toggle-password="password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg data-icon-show viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-icon-hide viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                    <path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                    <line x1="2" y1="2" x2="22" y2="22"></line>
                                </svg>
                            </button>
                        </div>
                        <div id="password-strength-meter" class="pw-strength" aria-live="polite">
                            <div class="pw-strength-bars" aria-hidden="true">
                                <span class="pw-strength-bar"></span>
                                <span class="pw-strength-bar"></span>
                                <span class="pw-strength-bar"></span>
                                <span class="pw-strength-bar"></span>
                            </div>
                            <p id="password-strength-label" class="pw-strength-text">Minimal 6 karakter; gabungkan huruf besar dan angka agar lebih aman.</p>
                        </div>
                        @error('password')
                            <p id="password-error" class="auth-field-error" role="alert">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                        <p id="password-client-error" class="auth-field-error" role="alert" hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>
                            <span></span>
                        </p>
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation" class="auth-label">Konfirmasi Kata Sandi</label>
                        <div class="auth-input-wrap">
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                required
                                minlength="6"
                                autocomplete="new-password"
                                placeholder="Ulangi kata sandi"
                                class="auth-input auth-input--password"
                            >
                            <button
                                type="button"
                                class="auth-toggle-pw"
                                data-toggle-password="password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                aria-pressed="false"
                            >
                                <svg data-icon-show viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-icon-hide viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                    <path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                    <line x1="2" y1="2" x2="22" y2="22"></line>
                                </svg>
                            </button>
                        </div>
                        <p id="password_confirmation-client-error" class="auth-field-error" role="alert" hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>
                            <span></span>
                        </p>
                    </div>

                    <button type="submit" class="auth-submit" data-auth-submit data-loading-label="Membuat akun...">
                        <span class="auth-spinner" data-submit-spinner hidden aria-hidden="true"></span>
                        <span data-submit-label>Buat Akun EventApp</span>
                    </button>
                </form>

                <footer class="auth-footer">
                    <p class="auth-switch">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
                    </p>
                    <a href="{{ route('landing') }}" class="auth-back-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5"></path>
                            <path d="m12 19-7-7 7-7"></path>
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </footer>
            </div>
        </section>
    </main>
</body>
</html>
