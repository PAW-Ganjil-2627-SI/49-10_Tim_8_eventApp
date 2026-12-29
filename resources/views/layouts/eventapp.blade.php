<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'EventApp — Sistem Pengelolaan Event & Workshop')</title>
  <script src="{{ asset('vendor/tailwindcss.js') }}"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary': '#6F26FC',
        'on-primary': '#FFFFFF',
        'primary-dark': '#5B1CE0',
        'primary-soft': '#F4EEFF',
        'canvas-bg': '#F8F9FB',
        'surface': '#FFFFFF',
        'on-surface': '#111322',
        'surface-muted': '#F4F5FA',
        'ink-primary': '#111322',
        'ink-secondary': '#646982',
        'ink-muted': '#9BA0B5',
        'ink-inverse': '#FFFFFF',
        'border-subtle': '#EEF0F6',
        'border-dashed': '#D8DCE8',
        'accent-blue': '#3B82F6',
        'accent-blue-soft': '#E6EEFF',
        'accent-mint': '#14B8A6',
        'accent-mint-soft': '#DCF7F3',
        'accent-amber': '#F5B82E',
        'accent-amber-soft': '#FFF6D6',
        'accent-orange': '#FFB865',
        'ambient-glow-mint': '#C4F3E8',
      },
      borderRadius: {
        'button': '10px',
        'control': '12px',
        'inner': '16px',
        'outer': '22px',
        'canvas': '24px',
        'full': '9999px',
      },
      spacing: {
        'xs': '4px',
        'sm': '8px',
        'md': '12px',
        'base': '16px',
        'lg': '20px',
        'xl': '24px',
        '2xl': '32px',
      },
      fontFamily: {
        'display': ['"Urbanist"', '"Plus Jakarta Sans"', 'sans-serif'],
        'headline': ['"Urbanist"', '"Plus Jakarta Sans"', 'sans-serif'],
        'body': ['"Roboto"', '"Inter"', 'sans-serif'],
        'label': ['"Roboto"', '"Inter"', 'sans-serif'],
      },
      fontSize: {
        'kpi-display': ['32px', { lineHeight: '37px', letterSpacing: '-0.8px', fontWeight: '700' }],
        'headline-lg': ['22px', { lineHeight: '28px', letterSpacing: '-0.44px', fontWeight: '700' }],
        'headline-md': ['17px', { lineHeight: '22px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'date-display': ['24px', { lineHeight: '26px', letterSpacing: '-0.48px', fontWeight: '500' }],
        'headline-sm': ['15px', { lineHeight: '20px', letterSpacing: '-0.15px', fontWeight: '700' }],
        'body-md': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
        'label-md': ['12px', { lineHeight: '17px', letterSpacing: '0px', fontWeight: '500' }],
        'label-sm': ['11px', { lineHeight: '12px', letterSpacing: '0.1px', fontWeight: '700' }],
      },
      transitionDuration: {
        'card-hover': '150ms',
        'state-change': '150ms',
        'surface-enter': '220ms',
      },
      transitionTimingFunction: {
        'card-hover': 'ease-out',
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <script src="{{ asset('vendor/lucide.min.js') }}"></script>
  <style>
    @font-face {
      font-family: Urbanist;
      src: url("{{ asset('assets/landing/urbanist.woff2') }}") format("woff2");
      font-weight: 100 900;
      font-display: swap;
    }
    @font-face {
      font-family: Urbanist;
      src: url("{{ asset('assets/landing/urbanist-core.woff2') }}") format("woff2");
      font-weight: 100 900;
      font-display: swap;
    }
    @font-face {
      font-family: Roboto;
      src: url("{{ asset('assets/landing/roboto.woff2') }}") format("woff2");
      font-weight: 100 900;
      font-display: swap;
    }
    @font-face {
      font-family: Roboto;
      src: url("{{ asset('assets/landing/roboto-core.woff2') }}") format("woff2");
      font-weight: 100 900;
      font-display: swap;
    }
    .tabular-nums { font-variant-numeric: tabular-nums; }
    .teardrop-badge {
      border-radius: 50% 50% 50% 6px;
      transform: rotate(-45deg);
    }
    .teardrop-badge > * {
      transform: rotate(45deg);
    }
    .mint-ambient-glow {
      background: radial-gradient(circle at 50% 50%, rgba(196, 243, 232, 0.55) 0%, rgba(196, 243, 232, 0.22) 45%, rgba(196, 243, 232, 0) 75%);
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body class="bg-surface text-ink-primary font-body antialiased selection:bg-primary-soft selection:text-primary">

  <!-- App Shell -->
  <div class="min-h-screen flex bg-surface relative">

    <!-- Mobile / Tablet Drawer Backdrop -->
    <div id="drawer-backdrop" class="fixed inset-0 bg-ink-primary/20 backdrop-blur-[1px] z-30 hidden lg:hidden transition-opacity duration-surface-enter" aria-hidden="true"></div>

    <!-- Left Sidebar (216px fixed on desktop, slide-over drawer on <1024px) -->
    <aside id="app-sidebar" aria-label="Navigasi Utama" class="fixed lg:sticky top-0 left-0 z-40 w-[216px] shrink-0 h-screen bg-surface flex flex-col py-xl px-base border-r border-border-subtle/60 lg:border-r-0 -translate-x-full lg:translate-x-0 transition-transform duration-surface-enter ease-surface-enter">
      <!-- Brand Lockup + Mobile Close -->
      <div class="flex items-center justify-between px-sm mb-2xl">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-md rounded-control focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          <div class="w-9 h-9 rounded-button bg-primary-soft flex items-center justify-center shrink-0">
            <span class="w-4 h-4 rounded-full bg-primary block"></span>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-headline-sm text-ink-primary tracking-tight">EventApp</span>
            <span class="font-body text-label-sm text-ink-secondary">Event &amp; Workshop</span>
          </div>
        </a>
        <button id="close-drawer-btn" type="button" aria-label="Tutup menu navigasi" class="lg:hidden w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <!-- Vertical Navigation List -->
      @php
        $isDashboard = request()->routeIs('dashboard');
        $isEvents    = request()->routeIs('events*');
        $isSpeakers  = request()->routeIs('speakers*');
        $isTickets   = request()->routeIs('tickets*') || request()->is('ticket*');
        $isPeserta   = request()->routeIs('peserta*');
        $isProfil    = request()->routeIs('profil');
      @endphp
      <nav class="flex flex-col gap-xs flex-1" aria-label="Menu Modul">
        <a href="{{ route('dashboard') }}" class="w-full min-h-[44px] flex items-center gap-md px-base py-md rounded-control {{ $isDashboard ? 'bg-primary-soft text-primary' : 'text-ink-secondary hover:bg-primary-soft hover:text-primary' }} font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2" @if($isDashboard) aria-current="page" @endif>
          <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          <span>Dashboard</span>
        </a>

        <a href="{{ route('events.index') }}" class="w-full min-h-[44px] flex items-center gap-md px-base py-md rounded-control {{ $isEvents ? 'bg-primary-soft text-primary' : 'text-ink-secondary hover:bg-primary-soft hover:text-primary' }} font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2" @if($isEvents) aria-current="page" @endif>
          <i data-lucide="calendar-days" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          <span>Master Event</span>
        </a>

        <a href="{{ route('speakers.index') }}" class="w-full min-h-[44px] flex items-center gap-md px-base py-md rounded-control {{ $isSpeakers ? 'bg-primary-soft text-primary' : 'text-ink-secondary hover:bg-primary-soft hover:text-primary' }} font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2" @if($isSpeakers) aria-current="page" @endif>
          <i data-lucide="mic" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          <span>Pembicara</span>
        </a>

        <a href="{{ route('tickets.index') }}" class="w-full min-h-[44px] flex items-center gap-md px-base py-md rounded-control {{ $isTickets ? 'bg-primary-soft text-primary' : 'text-ink-secondary hover:bg-primary-soft hover:text-primary' }} font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2" @if($isTickets) aria-current="page" @endif>
          <i data-lucide="ticket" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          <span>Tiket &amp; Kategori</span>
        </a>

        <a href="{{ route('peserta.index') }}" class="w-full min-h-[44px] flex items-center gap-md px-base py-md rounded-control {{ $isPeserta ? 'bg-primary-soft text-primary' : 'text-ink-secondary hover:bg-primary-soft hover:text-primary' }} font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2" @if($isPeserta) aria-current="page" @endif>
          <i data-lucide="users" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          <span>Peserta</span>
        </a>

        <a href="{{ route('profil') }}" class="w-full min-h-[44px] flex items-center gap-md px-base py-md rounded-control {{ $isProfil ? 'bg-primary-soft text-primary' : 'text-ink-secondary hover:bg-primary-soft hover:text-primary' }} font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2" @if($isProfil) aria-current="page" @endif>
          <i data-lucide="user-check" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          <span>Profil Akun</span>
        </a>

        <div class="my-xs border-t border-border-subtle" aria-hidden="true"></div>

        <a href="{{ route('landing') }}" class="w-full min-h-[44px] flex items-center gap-md px-base py-md rounded-control text-ink-secondary hover:bg-primary-soft hover:text-primary font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          <i data-lucide="home" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          <span>Landing Page</span>
        </a>
      </nav>

      <!-- Active Role Indicator & Logout Card in Sidebar Bottom -->
      <div class="mt-lg p-md rounded-inner bg-canvas-bg border border-border-subtle flex flex-col gap-sm">
        <div>
          <p class="font-body text-label-md text-ink-secondary mb-xs">Akun Aktif</p>
          <p class="font-headline text-label-md text-ink-primary truncate">{{ $user->nama ?? 'Pengguna' }}</p>
          <span class="inline-block mt-xs font-headline text-label-sm px-sm py-xs rounded-full {{ ($user && $user->isAdmin()) ? 'bg-accent-amber-soft text-ink-primary' : 'bg-accent-mint-soft text-ink-primary' }}">
            {{ ($user && $user->isAdmin()) ? 'ADMINISTRATOR' : 'PESERTA WORKSHOP' }}
          </span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="w-full min-h-[40px] px-sm py-xs rounded-button bg-surface border border-border-subtle text-red-600 hover:bg-red-50 hover:border-red-200 font-headline text-label-md flex items-center justify-center gap-xs transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            <i data-lucide="log-out" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0 bg-surface lg:pr-xl lg:pb-xl">

      <!-- Top Header Bar (76px height) -->
      <header class="sticky top-0 z-20 bg-surface/95 backdrop-blur-sm min-h-[76px] px-base sm:px-xl flex items-center justify-between gap-base">
        <!-- Left Cluster -->
        <div class="flex items-center gap-md">
          <button id="open-drawer-btn" type="button" aria-label="Buka menu navigasi" class="lg:hidden w-11 h-11 rounded-control flex items-center justify-center text-ink-primary hover:bg-primary-soft hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <div class="flex items-center gap-md flex-wrap">
            <h1 id="page-title" class="font-headline text-headline-lg text-ink-primary flex items-center gap-sm">
              <span>@yield('page_title', 'Dashboard')</span>
              @yield('page_title_icon')
            </h1>
            <span class="hidden sm:inline-flex items-center px-md py-xs rounded-full {{ ($user && $user->isAdmin()) ? 'bg-accent-amber-soft' : 'bg-accent-mint-soft' }} text-ink-primary font-headline text-label-sm">
              {{ ($user && $user->isAdmin()) ? 'ADMINISTRATOR' : 'PESERTA WORKSHOP' }}
            </span>
          </div>
        </div>

        <!-- Right Cluster -->
        <div class="flex items-center gap-md sm:gap-base">
          @hasSection('has_search')
            <form id="global-search-form" role="search" class="relative hidden sm:flex items-center w-[220px] md:w-[280px]" onsubmit="event.preventDefault()">
              <i data-lucide="search" class="w-4 h-4 text-ink-secondary absolute left-base pointer-events-none" aria-hidden="true"></i>
              <input id="global-search-input" type="search" aria-label="@yield('search_placeholder', 'Cari...')" placeholder="@yield('search_placeholder', 'Cari...')" class="w-full h-11 pl-10 pr-base rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            </form>
          @endif

          <!-- Notification Bell -->
          <div class="relative">
            <button id="notif-btn" type="button" aria-label="Notifikasi ({{ count($recentNotifications) }} terbaru)" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2 relative">
              <i data-lucide="bell" class="w-5 h-5"></i>
              @if(count($recentNotifications) > 0)
                <span class="w-2 h-2 rounded-full bg-primary ring-2 ring-surface absolute top-2.5 right-2.5" aria-hidden="true"></span>
              @endif
            </button>

            <!-- Notifications Popover -->
            <div id="notif-popover" class="hidden absolute right-0 mt-sm w-72 bg-surface rounded-inner border border-border-subtle shadow-[0_10px_30px_-10px_rgba(17,19,34,0.12)] p-base z-30" role="region" aria-label="Notifikasi terbaru">
              <div class="flex items-center justify-between mb-md">
                <span class="font-headline text-headline-sm text-ink-primary">Notifikasi Sistem</span>
                <span class="font-body text-label-md text-primary">{{ count($recentNotifications) }} terbaru</span>
              </div>
              <ul class="flex flex-col gap-sm">
                @forelse($recentNotifications as $notif)
                  <li class="p-sm rounded-control bg-canvas-bg">
                    <p class="font-body text-label-md text-ink-primary">{{ $notif['title'] }}</p>
                    <p class="font-body text-label-md text-ink-secondary tabular-nums">{{ $notif['meta'] }}</p>
                  </li>
                @empty
                  <li class="p-sm rounded-control bg-canvas-bg">
                    <p class="font-body text-label-md text-ink-secondary">Belum ada notifikasi baru.</p>
                  </li>
                @endforelse
              </ul>
            </div>
          </div>

          <!-- User Avatar -->
          <a href="{{ route('profil') }}" aria-label="Profil pengguna — {{ $user->nama ?? 'Pengguna' }}" class="w-11 h-11 rounded-full flex items-center justify-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            <span class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center ring-2 ring-border-subtle">
              <svg viewBox="0 0 40 40" class="w-full h-full" aria-hidden="true">
                <rect width="40" height="40" fill="#C9DAF8"></rect>
                <path d="M10 21C10 13.5 14.5 9 20 9C25.5 9 30 13.5 30 21V28H10V21Z" fill="#2A2342"></path>
                <path d="M8 40C8 33.5 13.2 29.5 20 29.5C26.8 29.5 32 33.5 32 40H8Z" fill="#F5B82E"></path>
                <rect x="17" y="25" width="6" height="6" rx="3" fill="#F4C7A1"></rect>
                <circle cx="20" cy="19.5" r="7" fill="#F9D5B5"></circle>
                <path d="M13 17C14 12.5 17 11 20 11C23.5 11 26.5 13 27 17.5C24.5 15.5 22 14.5 19.5 14.8C16.8 15.1 14.8 16 13 17Z" fill="#2A2342"></path>
                <circle cx="17.6" cy="19.5" r="0.9" fill="#111322"></circle>
                <circle cx="22.4" cy="19.5" r="0.9" fill="#111322"></circle>
                <path d="M17.8 22.2C18.5 23.2 21.5 23.2 22.2 22.2" stroke="#111322" stroke-width="1.2" stroke-linecap="round" fill="none"></path>
              </svg>
            </span>
          </a>
        </div>
      </header>

      @hasSection('has_search')
        <!-- Mobile Search Bar (<640px) -->
        <div class="sm:hidden px-base pb-md bg-surface">
          <form role="search" class="relative flex items-center w-full" onsubmit="event.preventDefault()">
            <i data-lucide="search" class="w-4 h-4 text-ink-secondary absolute left-base pointer-events-none" aria-hidden="true"></i>
            <input id="global-search-input-mobile" type="search" aria-label="@yield('search_placeholder', 'Cari...')" placeholder="@yield('search_placeholder', 'Cari...')" class="w-full h-11 pl-10 pr-base rounded-control bg-canvas-bg border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          </form>
        </div>
      @endif

      <!-- Main Canvas -->
      <main class="flex-1 bg-canvas-bg rounded-canvas p-base sm:p-xl relative overflow-hidden">

        <!-- Mint Radial Ambient Glow -->
        <div class="mint-ambient-glow pointer-events-none absolute -top-8 left-1/2 lg:left-[34%] -translate-x-1/2 w-[560px] h-[420px] rounded-full blur-2xl z-0" aria-hidden="true"></div>

        <!-- Flash Notifications -->
        @if (session('success'))
          <div class="relative z-10 mb-lg bg-accent-mint-soft border border-accent-mint/30 text-ink-primary px-base py-md rounded-control text-body-md">
            {{ session('success') }}
          </div>
        @endif
        @if (session('error'))
          <div class="relative z-10 mb-lg bg-red-50 border border-red-200 text-red-800 px-base py-md rounded-control text-body-md">
            {{ session('error') }}
          </div>
        @endif
        @if (isset($errors) && $errors->any())
          <div class="relative z-10 mb-lg bg-red-50 border border-red-200 text-red-800 px-base py-md rounded-control text-body-md">
            <p class="font-headline text-label-md mb-xs">Terdapat kesalahan pada input Anda:</p>
            <ul class="list-disc list-inside text-label-md space-y-0.5">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="relative z-10">
          @yield('content')
        </div>
      </main>
    </div>
  </div>

  @stack('modals')

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) {
        lucide.createIcons();
      }

      // Mobile / Tablet Sidebar Drawer
      const sidebar = document.getElementById('app-sidebar');
      const backdrop = document.getElementById('drawer-backdrop');
      const openDrawerBtn = document.getElementById('open-drawer-btn');
      const closeDrawerBtn = document.getElementById('close-drawer-btn');

      function openDrawer() {
        sidebar?.classList.remove('-translate-x-full');
        backdrop?.classList.remove('hidden');
      }
      function closeDrawer() {
        sidebar?.classList.add('-translate-x-full');
        backdrop?.classList.add('hidden');
      }
      openDrawerBtn?.addEventListener('click', openDrawer);
      closeDrawerBtn?.addEventListener('click', closeDrawer);
      backdrop?.addEventListener('click', closeDrawer);

      // Notifications Popover
      const notifBtn = document.getElementById('notif-btn');
      const notifPopover = document.getElementById('notif-popover');
      notifBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        notifPopover?.classList.toggle('hidden');
      });
      document.addEventListener('click', (e) => {
        if (notifPopover && !notifPopover.contains(e.target) && e.target !== notifBtn) {
          notifPopover.classList.add('hidden');
        }
      });
    });
  </script>

  @stack('scripts')

</body>
</html>
