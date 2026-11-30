<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Peserta — EventApp')</title>
    <meta name="theme-color" content="#3015ff">
    <script>document.documentElement.classList.add('js');</script>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <script src="{{ asset('js/landing.js') }}" defer></script>
</head>
<body>
    <svg xmlns="http://www.w3.org/2000/svg" class="sr-only" aria-hidden="true">
        <symbol id="icon-arrow" viewBox="0 0 24 24">
            <path d="M5 12h14"></path>
            <path d="m13 6 6 6-6 6"></path>
        </symbol>
        <symbol id="icon-ticket" viewBox="0 0 24 24">
            <path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V9z"></path>
            <path d="M14 7v10"></path>
        </symbol>
    </svg>

    <div class="page">
        @include('landing._header')

        @if (session('success') || session('warning') || $errors->any())
            <div class="flash-stack" role="status" aria-live="polite">
                @if (session('success'))
                    <div class="flash-banner is-success">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('warning'))
                    <div class="flash-banner is-warning">
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="flash-banner is-error">
                        <span>Terdapat kesalahan pada input Anda. Silakan periksa kembali formulir di bawah.</span>
                    </div>
                @endif
            </div>
        @endif

        <main class="portal-shell">
            @yield('content')
        </main>

        <div class="section-shell">
            <footer class="footer" style="margin-top:0;">
                <div class="footer-brand">
                    <a class="brand" href="{{ route('landing') }}" aria-label="EventApp">
                        <span class="brand-mark" aria-hidden="true">E+</span>
                        <span class="brand-wordmark">Event<span>App</span></span>
                    </a>
                    <p>Sistem Pengelolaan Event &amp; Workshop — Portal Resmi Peserta EventApp.</p>
                </div>
                <div class="footer-col">
                    <h3>Eksplorasi</h3>
                    <a href="{{ route('landing') }}#event">Agenda Event</a>
                    <a href="{{ route('landing') }}#pembicara">Pembicara</a>
                    <a href="{{ route('landing') }}#tiket">Kategori Tiket</a>
                </div>
                <div class="footer-col">
                    <h3>Portal Peserta</h3>
                    <a href="{{ route('checkout.create') }}">Pesan Tiket</a>
                    <a href="{{ route('tiket-saya.index') }}">Tiket Saya</a>
                    <a href="{{ route('profil') }}">Profil Akun</a>
                </div>
                <div class="footer-col">
                    <h3>Bantuan</h3>
                    <a href="{{ route('landing') }}#faq">FAQ</a>
                    <a href="{{ route('landing') }}">Kembali ke Beranda</a>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
