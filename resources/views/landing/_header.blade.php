@php
    $onLanding = request()->routeIs('landing');
    $navPrefix = $onLanding ? '' : route('landing');
@endphp
<header class="header" id="site-header" data-menu-open="false">
    <a class="brand" href="{{ route('landing') }}" aria-label="EventApp — Beranda">
        <span class="brand-window">
            <span class="brand-lockup">
                <span class="brand-mark" aria-hidden="true">E+</span>
                <span class="brand-wordmark">Event<span>App</span></span>
            </span>
        </span>
    </a>

    <button
        id="mobile-menu-toggle"
        class="menu-toggle"
        type="button"
        aria-label="Buka navigasi"
        aria-expanded="false"
        aria-controls="header-menu"
    >
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
    </button>

    <div class="header-menu" id="header-menu">
        <nav class="navigation" id="main-navigation" aria-label="Navigasi utama">
            <a href="{{ $navPrefix }}#cara-daftar">Cara Daftar</a>
            <a href="{{ $navPrefix }}#event" @if($onLanding) class="active" aria-current="location" @endif>Katalog Event</a>
            <a href="{{ $navPrefix }}#pembicara">Pembicara</a>
            <a href="{{ $navPrefix }}#tiket">Tiket</a>
            <a href="{{ $navPrefix }}#faq">FAQ</a>
            <span class="nav-indicator" aria-hidden="true"></span>
        </nav>

        <div class="header-actions">
            @auth
                <a href="{{ route('profil') }}" class="header-user-pill" title="Lihat Profil Akun">
                    <span class="header-user-dot" aria-hidden="true"></span>
                    <span>{{ \Illuminate\Support\Str::limit(Auth::user()->nama, 18) }}</span>
                </a>

                @if (Auth::user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="button header-cta" aria-label="Dashboard Admin">
                        <svg class="icon" aria-hidden="true"><use href="#icon-ticket" /></svg>
                        <span class="ticket-label" aria-hidden="true">
                            @include('landing._animated_label', ['text' => 'Dashboard Admin'])
                        </span>
                    </a>
                @else
                    <a href="{{ route('tiket-saya.index') }}" class="button header-cta" aria-label="Tiket Saya">
                        <svg class="icon" aria-hidden="true"><use href="#icon-ticket" /></svg>
                        <span class="ticket-label" aria-hidden="true">
                            @include('landing._animated_label', ['text' => 'Tiket Saya'])
                        </span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="button button-outline header-login-btn">Keluar</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="button button-outline header-login-btn">Masuk</a>
                <a href="{{ route('register') }}" class="button header-cta" aria-label="Daftar Peserta">
                    <svg class="icon" aria-hidden="true"><use href="#icon-ticket" /></svg>
                    <span class="ticket-label" aria-hidden="true">
                        @include('landing._animated_label', ['text' => 'Daftar Peserta'])
                    </span>
                </a>
            @endauth
        </div>
    </div>
</header>
