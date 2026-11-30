<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventApp — Belajar. Bertemu. Naik Level.</title>
    <meta name="description" content="EventApp — Sistem Pengelolaan Event & Workshop. Jelajahi agenda seminar, pelatihan teknis, pembicara praktisi, dan pesan tiket workshop.">
    <meta name="theme-color" content="#3015ff">
    <script>document.documentElement.classList.add('js');</script>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <script src="{{ asset('js/landing.js') }}" defer></script>
</head>
<body>
    <!-- Inline SVG Icon Sprites -->
    <svg xmlns="http://www.w3.org/2000/svg" class="sr-only" aria-hidden="true">
        <symbol id="icon-arrow" viewBox="0 0 24 24">
            <path d="M5 12h14"></path>
            <path d="m13 6 6 6-6 6"></path>
        </symbol>
        <symbol id="icon-search" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-3.5-3.5"></path>
        </symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="3"></rect>
            <path d="M16 2v4M8 2v4M3 10h18"></path>
        </symbol>
        <symbol id="icon-pin" viewBox="0 0 24 24">
            <path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"></path>
            <circle cx="12" cy="11" r="2.2"></circle>
        </symbol>
        <symbol id="icon-clock" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 7v5l3 2"></path>
        </symbol>
        <symbol id="icon-ticket" viewBox="0 0 24 24">
            <path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V9z"></path>
            <path d="M14 7v10"></path>
        </symbol>
    </svg>

    <div class="page" id="beranda">
        @include('landing._header')

        @if (session('success') || session('warning'))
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
            </div>
        @endif

        <main>
            @include('landing._hero')

            <div class="section-shell">
                @include('landing._steps')
            </div>

            <div class="section-shell">
                @include('landing._events')
            </div>

            <div class="section-shell">
                @include('landing._speakers')
            </div>

            <div class="section-shell">
                @include('landing._tickets')
            </div>

            <div class="section-shell">
                @include('landing._faq')
            </div>

            <div class="section-shell">
                @include('landing._cta_footer')
            </div>
        </main>
    </div>

    @include('landing._event_modal')
</body>
</html>
