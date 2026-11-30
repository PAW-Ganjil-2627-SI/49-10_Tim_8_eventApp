<section class="creator" id="kelola" aria-labelledby="creator-title">
    <div class="creator-copy">
        <h2 id="creator-title">
            <span class="creator-heading-line"><span class="creator-heading-text">Siap ikuti</span></span>
            <span class="creator-heading-line creator-heading-lime"><span class="creator-heading-text">event &amp; workshop?</span></span>
        </h2>
        <p>
            Daftar sekarang untuk memesan kursi workshop favoritmu, pantau status pembayaran tiket, dan ikuti sesi bersama para praktisi berpengalaman.
        </p>

        <div class="creator-actions">
            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="button creator-cta-primary">
                        <span class="creator-button-label">Buka Dashboard Admin</span>
                        <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
                    </a>
                    <a href="{{ route('tickets.index') }}" class="button creator-cta-secondary">
                        <span>Kelola Tiket &amp; Event</span>
                    </a>
                @else
                    <a href="{{ route('checkout.create') }}" class="button creator-cta-primary">
                        <span class="creator-button-label">Pesan Tiket Sekarang</span>
                        <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
                    </a>
                    <a href="{{ route('tiket-saya.index') }}" class="button creator-cta-secondary">
                        <span>Lihat Tiket Saya</span>
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" class="button creator-cta-primary">
                    <span class="creator-button-label">Daftar Peserta Sekarang</span>
                    <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
                </a>
                <a href="{{ route('login') }}" class="button creator-cta-secondary">
                    <span>Masuk Akun</span>
                </a>
            @endauth
        </div>
    </div>

    <div class="creator-scene" aria-hidden="true">
        <div class="creator-model creator-megaphone">
            <img
                src="{{ asset('assets/landing/creator-megaphone-960.webp') }}"
                srcset="{{ asset('assets/landing/creator-megaphone-480.webp') }} 480w, {{ asset('assets/landing/creator-megaphone-960.webp') }} 960w"
                sizes="(max-width: 760px) 75vw, 34vw"
                alt=""
                loading="lazy"
                decoding="async"
            >
        </div>
        <div class="creator-model creator-ticket">
            <img
                src="{{ asset('assets/landing/step-ticket.webp') }}"
                srcset="{{ asset('assets/landing/step-ticket-128.webp') }} 128w, {{ asset('assets/landing/step-ticket-256.webp') }} 256w, {{ asset('assets/landing/step-ticket.webp') }} 512w"
                sizes="(max-width: 760px) 24vw, 13vw"
                alt=""
                loading="lazy"
                decoding="async"
            >
        </div>
        <div class="creator-model creator-star">
            <img
                src="{{ asset('assets/landing/hero-star.webp') }}"
                srcset="{{ asset('assets/landing/hero-star-128.webp') }} 128w, {{ asset('assets/landing/hero-star-256.webp') }} 256w, {{ asset('assets/landing/hero-star.webp') }} 768w"
                sizes="(max-width: 760px) 16vw, 9vw"
                alt=""
                loading="lazy"
                decoding="async"
            >
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-brand">
        <a class="brand" href="{{ route('landing') }}" aria-label="EventApp">
            <span class="brand-mark" aria-hidden="true">E+</span>
            <span class="brand-wordmark">Event<span>App</span></span>
        </a>
        <p>
            Sistem Pengelolaan Event &amp; Workshop — Kelompok 8 PAW S1 Sistem Informasi, Telkom University.
        </p>
    </div>

    <div class="footer-col">
        <h3>Jelajahi</h3>
        <a href="#cara-daftar">Cara Daftar</a>
        <a href="#event">Agenda Event</a>
        <a href="#pembicara">Pembicara</a>
        <a href="#tiket">Kategori Tiket</a>
    </div>

    @if (Auth::check() && Auth::user()->isAdmin())
        <div class="footer-col">
            <h3>Panel Admin</h3>
            <a href="{{ route('dashboard') }}">Dashboard Admin</a>
            <a href="{{ route('events.index') }}">Master Event</a>
            <a href="{{ route('speakers.index') }}">Pembicara / Speaker</a>
            <a href="{{ route('tickets.index') }}">Tiket &amp; Kategori</a>
            <a href="{{ route('peserta.index') }}">Peserta &amp; Biodata</a>
        </div>
    @else
        <div class="footer-col">
            <h3>Portal Peserta</h3>
            <a href="{{ route('checkout.create') }}">Pesan Tiket</a>
            <a href="{{ route('tiket-saya.index') }}">Tiket Saya</a>
            <a href="{{ route('profil') }}">Profil Akun</a>
        </div>
    @endif

    <div class="footer-col">
        <h3>Akun &amp; Bantuan</h3>
        <a href="#faq">FAQ</a>
        @auth
            @if (Auth::user()->isAdmin())
                <a href="{{ route('dashboard') }}">Dashboard Admin</a>
            @endif
            <a href="{{ route('profil') }}">Profil Akun</a>
        @else
            <a href="{{ route('login') }}">Masuk Sistem</a>
            <a href="{{ route('register') }}">Daftar Akun Baru</a>
        @endauth
    </div>
</footer>
