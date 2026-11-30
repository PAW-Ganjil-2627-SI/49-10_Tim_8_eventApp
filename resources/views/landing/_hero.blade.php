<section class="hero" id="hero-section" data-art-ready="false" aria-labelledby="hero-title">
    <div class="hero-stage">
        <!-- Desktop 3 Blue Capsules with Rame sweep delays -->
        @foreach ([
            ['x' => 103, 'y' => 14, 'width' => 451, 'height' => 102, 'rx' => 51, 'delay' => '0s'],
            ['x' => 95, 'y' => 113, 'width' => 424, 'height' => 103, 'rx' => 51, 'delay' => '0.16s'],
            ['x' => 139, 'y' => 169, 'width' => 375, 'height' => 171, 'rx' => 80, 'delay' => '0.3s'],
        ] as $rect)
            @php
                $ox = ($rect['x'] / 899) * 100;
                $oy = (($rect['y'] + $rect['height'] / 2) / 365) * 100;
            @endphp
            <svg
                class="hero-shape"
                viewBox="0 0 899 365"
                preserveAspectRatio="none"
                aria-hidden="true"
                style="--sweep-delay: {{ $rect['delay'] }}; transform-origin: {{ $ox }}% {{ $oy }}%;"
            >
                <rect x="{{ $rect['x'] }}" y="{{ $rect['y'] }}" width="{{ $rect['width'] }}" height="{{ $rect['height'] }}" rx="{{ $rect['rx'] }}" />
            </svg>
        @endforeach

        <!-- Mobile 3 Blue Capsules with Rame sweep delays -->
        @foreach ([
            ['x' => 20, 'y' => 20, 'width' => 335, 'height' => 80, 'rx' => 40, 'delay' => '0s'],
            ['x' => 12, 'y' => 99, 'width' => 338, 'height' => 88, 'rx' => 44, 'delay' => '0.16s'],
            ['x' => 45, 'y' => 153, 'width' => 280, 'height' => 111, 'rx' => 45, 'delay' => '0.3s'],
        ] as $rect)
            @php
                $ox = ($rect['x'] / 400) * 100;
                $oy = (($rect['y'] + $rect['height'] / 2) / 270) * 100;
            @endphp
            <svg
                class="hero-shape-mobile"
                viewBox="0 0 400 270"
                preserveAspectRatio="none"
                aria-hidden="true"
                style="--sweep-delay: {{ $rect['delay'] }}; transform-origin: {{ $ox }}% {{ $oy }}%;"
            >
                <rect x="{{ $rect['x'] }}" y="{{ $rect['y'] }}" width="{{ $rect['width'] }}" height="{{ $rect['height'] }}" rx="{{ $rect['rx'] }}" />
            </svg>
        @endforeach

        <h1 id="hero-title">
            <span class="hero-line line-one"><span class="hero-word">Belajar.</span></span>
            <span class="hero-line line-two"><span class="hero-word">Bertemu.</span></span>
            <span class="hero-line line-three"><span class="hero-word">Naik level.</span></span>
        </h1>

        <div class="hero-art" aria-hidden="true">
            <svg class="hero-curve" viewBox="0 0 210 80">
                <path d="M12 13h145c72 0 50 62 12 62" />
            </svg>
            <img
                class="hero-star"
                src="{{ asset('assets/landing/hero-star.webp') }}"
                srcset="{{ asset('assets/landing/hero-star-128.webp') }} 128w, {{ asset('assets/landing/hero-star-256.webp') }} 256w, {{ asset('assets/landing/hero-star-512.webp') }} 512w, {{ asset('assets/landing/hero-star.webp') }} 768w"
                sizes="(max-width: 760px) 22vw, 16vw"
                alt=""
                decoding="async"
            >
            <img
                class="hero-ring"
                src="{{ asset('assets/landing/hero-ring.webp') }}"
                srcset="{{ asset('assets/landing/hero-ring-128.webp') }} 128w, {{ asset('assets/landing/hero-ring-256.webp') }} 256w, {{ asset('assets/landing/hero-ring-512.webp') }} 512w, {{ asset('assets/landing/hero-ring.webp') }} 768w"
                sizes="(max-width: 760px) 22vw, 17vw"
                alt=""
                decoding="async"
            >
            <img
                class="hero-ticket"
                src="{{ asset('assets/landing/hero-ticket.webp') }}"
                srcset="{{ asset('assets/landing/hero-ticket-128.webp') }} 128w, {{ asset('assets/landing/hero-ticket-256.webp') }} 256w, {{ asset('assets/landing/hero-ticket-512.webp') }} 512w, {{ asset('assets/landing/hero-ticket.webp') }} 1200w"
                sizes="(max-width: 760px) 32vw, 25vw"
                alt=""
                decoding="async"
            >
            <img
                class="hero-disc"
                src="{{ asset('assets/landing/hero-disc.webp') }}"
                srcset="{{ asset('assets/landing/hero-disc-128.webp') }} 128w, {{ asset('assets/landing/hero-disc-256.webp') }} 256w, {{ asset('assets/landing/hero-disc-512.webp') }} 512w, {{ asset('assets/landing/hero-disc.webp') }} 900w"
                sizes="(max-width: 760px) 26vw, 20vw"
                alt=""
                decoding="async"
            >
            <img
                class="hero-orb"
                src="{{ asset('assets/landing/hero-orb.webp') }}"
                srcset="{{ asset('assets/landing/hero-orb-128.webp') }} 128w, {{ asset('assets/landing/hero-orb-256.webp') }} 256w, {{ asset('assets/landing/hero-orb.webp') }} 384w"
                sizes="(max-width: 760px) 12vw, 9vw"
                alt=""
                decoding="async"
            >
            <span class="dot dot-peach"></span>
            <span class="dot dot-coral"></span>
            <span class="dot dot-blue"></span>
            <span class="dot dot-lime"></span>
            <span class="dot dot-small-blue"></span>
            <span class="dot dot-purple"></span>
        </div>

        <div class="hero-cta">
            <p>Event &amp; workshop,<br>satu platform.</p>
            <a class="button" href="#event" aria-label="Jelajahi Event">
                <span class="cta-label" aria-hidden="true">
                    <span>@include('landing._animated_label', ['text' => 'Cari'])</span>
                    <span>@include('landing._animated_label', ['text' => 'Event', 'offset' => 4])</span>
                </span>
                <span class="cta-arrow" aria-hidden="true">
                    <svg class="icon"><use href="#icon-arrow" /></svg>
                    <svg class="icon"><use href="#icon-arrow" /></svg>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- Lime Marquee Ribbon -->
<div class="ribbon" aria-hidden="true">
    <div class="ribbon-track">
        @for ($i = 0; $i < 4; $i++)
            <div class="ribbon-group">
                <span>MASTER EVENT</span>
                <span class="starburst">&#10040;</span>
                <span>PEMBICARA PRAKTISI</span>
                <span class="starburst">&#10040;</span>
                <span>EARLY BIRD · REGULAR · VIP</span>
                <span class="starburst">&#10040;</span>
                <span>TEKNOLOGI &amp; BISNIS</span>
                <span class="starburst">&#10040;</span>
            </div>
        @endfor
    </div>
</div>

<!-- Live 4-Module Stats Strip -->
<div class="section-shell">
    <section class="stats-strip" aria-label="Statistik Platform EventApp">
        <div class="stat-card">
            <div class="stat-meta">
                <span class="stat-label">Agenda Event &amp; Workshop</span>
                <strong class="stat-value">{{ $stats['events'] }}</strong>
            </div>
            <span class="stat-pill blue">Master Event</span>
        </div>
        <div class="stat-card">
            <div class="stat-meta">
                <span class="stat-label">Praktisi &amp; Narasumber</span>
                <strong class="stat-value">{{ $stats['speakers'] }}</strong>
            </div>
            <span class="stat-pill indigo">Pembicara</span>
        </div>
        <div class="stat-card">
            <div class="stat-meta">
                <span class="stat-label">Kategori Tiket Tersedia</span>
                <strong class="stat-value">{{ $stats['tickets'] }}</strong>
            </div>
            <span class="stat-pill amber">Tiket</span>
        </div>
        <div class="stat-card">
            <div class="stat-meta">
                <span class="stat-label">Total Peserta Terdaftar</span>
                <strong class="stat-value">{{ $stats['pesertas'] }}</strong>
            </div>
            <span class="stat-pill emerald">Peserta</span>
        </div>
    </section>
</div>
