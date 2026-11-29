@extends('layouts.eventapp')

@section('title', 'EventApp — Dashboard Sistem Event & Workshop')
@section('page_title', 'Dashboard')
@section('page_title_icon')
  <i data-lucide="sparkles" class="w-5 h-5 text-primary" aria-hidden="true"></i>
@endsection
@section('has_search', true)
@section('search_placeholder', 'Cari event, lokasi, tiket...')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-lg items-start">

  <!-- Row 1: 4 Statistik Modul Utama (Event, Pembicara, Kategori Tiket, Peserta) -->
  <section aria-label="Ringkasan Statistik Modul" class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
    <a href="{{ route('events.index') }}" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base hover:-translate-y-0.5 transition-transform duration-card-hover ease-card-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $stats['events'] }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Master Event</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-blue-soft text-accent-blue flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="calendar" class="w-5 h-5"></i>
      </div>
    </a>

    <a href="{{ route('speakers.index') }}" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base hover:-translate-y-0.5 transition-transform duration-card-hover ease-card-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $stats['speakers'] }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Pembicara</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-primary-soft text-primary flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="mic" class="w-5 h-5"></i>
      </div>
    </a>

    <a href="{{ route('tickets.index') }}" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base hover:-translate-y-0.5 transition-transform duration-card-hover ease-card-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $stats['tickets'] }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Kategori Tiket</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-amber-soft text-accent-amber flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="ticket" class="w-5 h-5"></i>
      </div>
    </a>

    <a href="{{ route('peserta.index') }}" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base hover:-translate-y-0.5 transition-transform duration-card-hover ease-card-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $stats['peserta'] }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Total Peserta</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-mint-soft text-accent-mint flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="users" class="w-5 h-5"></i>
      </div>
    </a>
  </section>

  <!-- Row 2 & 3 Left Column (2 columns): Modul A (Master Event) & Modul C (Tiket & Kategori) -->
  <div class="lg:col-span-2 flex flex-col gap-lg min-w-0">

    <!-- Modul A: Event & Workshop Aktif -->
    <section aria-labelledby="ongoing-heading" class="bg-surface/80 backdrop-blur-md rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-surface">
      <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
        <h2 id="ongoing-heading" class="font-headline text-headline-md text-ink-primary flex items-center gap-sm">
          <i data-lucide="timer" class="w-5 h-5 text-ink-secondary" aria-hidden="true"></i>
          <span>Event &amp; Workshop Aktif</span>
        </h2>
        <div class="flex items-center gap-sm">
          @if($user && $user->isAdmin())
            <a href="{{ route('events.create') }}" class="min-h-[44px] inline-flex items-center px-md py-xs rounded-button bg-primary-soft text-primary font-headline text-label-md hover:bg-primary hover:text-on-primary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
              + Tambah Event
            </a>
          @endif
          <a href="{{ route('events.index') }}" class="min-h-[44px] inline-flex items-center px-sm font-body text-label-md text-ink-secondary hover:text-primary transition-colors duration-state-change rounded-button focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            Lihat Semua
          </a>
        </div>
      </div>

      <!-- 2 Side-by-Side Workshop Feature Cards -->
      <div id="ongoing-grid" class="grid grid-cols-1 md:grid-cols-2 gap-lg items-stretch">
        @forelse($featuredEvents as $idx => $event)
          @php
            $isBisnis = $event->kategori === 'Bisnis';
            $scheduleText = ($event->tanggal_mulai ? $event->tanggal_mulai->format('d M, Y') : 'Jadwal menyusul') . ' • ' . $event->durasi_sesi;
            $syllabusFlat = str_replace(["\r", "\n"], ' ', $event->silabus);
          @endphp
          <article role="button" tabindex="0"
            data-event-card
            data-event-title="{{ $event->judul_event }}"
            data-event-time="{{ $scheduleText }}"
            data-event-location="{{ $event->lokasi ?? 'Telkom University' }}"
            data-event-members="Kategori: {{ $event->kategori }}"
            data-event-type="Modul A: Master Event"
            data-event-syllabus="{{ $syllabusFlat }}"
            data-action-url="{{ ($user && $user->isAdmin()) ? route('events.edit', $event) : route('events.index') }}"
            data-action-label="{{ ($user && $user->isAdmin()) ? 'Edit Event' : 'Lihat Daftar Event' }}"
            class="bg-surface/90 backdrop-blur-sm rounded-inner p-md border border-border-subtle shadow-[0_4px_16px_-4px_rgba(17,19,34,0.04)] hover:-translate-y-0.5 transition-transform duration-card-hover ease-card-hover cursor-pointer flex flex-col focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">

            @if(!$isBisnis && $idx % 2 === 0)
              <div class="w-full h-36 rounded-control bg-primary overflow-hidden relative flex items-center justify-center mb-base">
                <svg viewBox="0 0 280 140" class="w-full h-full" aria-hidden="true">
                  <circle cx="42" cy="30" r="18" fill="#5B1CE0" opacity="0.55"></circle>
                  <circle cx="242" cy="112" r="24" fill="#5B1CE0" opacity="0.55"></circle>
                  <g transform="translate(88, 22) rotate(-10)">
                    <rect x="0" y="8" width="96" height="84" rx="10" fill="#FFFFFF"></rect>
                    <path d="M0 18C0 12.477 4.477 8 10 8H86C91.523 8 96 12.477 96 18V28H0V18Z" fill="#DCF7F3"></path>
                    <rect x="18" y="0" width="8" height="16" rx="4" fill="#14B8A6"></rect>
                    <rect x="70" y="0" width="8" height="16" rx="4" fill="#14B8A6"></rect>
                    <rect x="14" y="38" width="16" height="12" rx="3" fill="#EEF0F6"></rect>
                    <rect x="38" y="38" width="16" height="12" rx="3" fill="#F4EEFF"></rect>
                    <rect x="62" y="38" width="16" height="12" rx="3" fill="#EEF0F6"></rect>
                    <rect x="14" y="58" width="16" height="12" rx="3" fill="#EEF0F6"></rect>
                    <rect x="38" y="58" width="16" height="12" rx="3" fill="#EEF0F6"></rect>
                    <rect x="62" y="58" width="16" height="12" rx="3" fill="#FFB865"></rect>
                  </g>
                  <g transform="translate(186, 56) rotate(8)">
                    <rect width="38" height="38" rx="6" fill="#FFF6D6"></rect>
                    <path d="M26 38L38 26V32C38 35.314 35.314 38 32 38H26Z" fill="#F5B82E"></path>
                    <rect x="7" y="10" width="22" height="3" rx="1.5" fill="#F5B82E"></rect>
                    <rect x="7" y="18" width="16" height="3" rx="1.5" fill="#F5B82E" opacity="0.7"></rect>
                  </g>
                  <g transform="translate(52, 68) rotate(-32)">
                    <rect x="0" y="0" width="10" height="44" rx="2" fill="#FFB865"></rect>
                    <polygon points="0,44 10,44 5,54" fill="#FFF6D6"></polygon>
                    <polygon points="3.5,51 6.5,51 5,54" fill="#111322"></polygon>
                    <rect x="0" y="-6" width="10" height="7" rx="2" fill="#E6EEFF"></rect>
                  </g>
                </svg>
              </div>
            @else
              <div class="w-full h-36 rounded-control bg-accent-orange overflow-hidden relative flex items-center justify-center mb-base">
                <svg viewBox="0 0 280 140" class="w-full h-full" aria-hidden="true">
                  <circle cx="58" cy="36" r="15" fill="#FFFFFF"></circle>
                  <circle cx="58" cy="36" r="12" fill="none" stroke="#EEF0F6" stroke-width="2"></circle>
                  <path d="M58 29V36L63 39" stroke="#111322" stroke-width="2" stroke-linecap="round" fill="none"></path>
                  <g transform="translate(30, 82)">
                    <path d="M8 24H24L22 44H10L8 24Z" fill="#FFFFFF"></path>
                    <path d="M16 24C12 16 6 12 4 4C10 6 15 12 16 24Z" fill="#14B8A6"></path>
                    <path d="M16 24C20 14 26 10 29 4C23 8 18 14 16 24Z" fill="#0D9488"></path>
                  </g>
                  <g transform="translate(216, 86)">
                    <path d="M6 20H22L20 40H8L6 20Z" fill="#FFFFFF"></path>
                    <ellipse cx="14" cy="12" rx="7" ry="11" fill="#14B8A6"></ellipse>
                  </g>
                  <g transform="translate(96, 36)">
                    <rect x="8" y="34" width="76" height="50" rx="18" fill="#14B8A6"></rect>
                    <circle cx="48" cy="22" r="11" fill="#F9D5B5"></circle>
                    <path d="M37 22C37 14 42 9 49 9C56 9 60 15 59 23C56 17 51 15 45 16C41 17 38 19 37 22Z" fill="#2A2342"></path>
                    <path d="M33 52C33 40 40 34 48 34C56 34 63 40 63 52H33Z" fill="#6F26FC"></path>
                    <rect x="2" y="54" width="18" height="32" rx="9" fill="#0D9488"></rect>
                    <rect x="72" y="54" width="18" height="32" rx="9" fill="#0D9488"></rect>
                    <rect x="14" y="68" width="64" height="18" rx="8" fill="#0F766E"></rect>
                    <polygon points="36,52 64,52 68,68 32,68" fill="#FFFFFF"></polygon>
                    <rect x="30" y="68" width="40" height="4" rx="2" fill="#E6EEFF"></rect>
                  </g>
                </svg>
              </div>
            @endif

            <div class="px-xs pb-xs flex flex-col gap-xs flex-1">
              <div class="flex items-center justify-between gap-sm">
                <span class="font-headline text-label-sm px-sm py-xs rounded-full {{ $isBisnis ? 'bg-accent-amber-soft' : 'bg-accent-blue-soft' }} text-ink-primary">{{ $event->kategori }}</span>
                <span class="font-body text-label-md text-ink-secondary tabular-nums">{{ $event->durasi_sesi }}</span>
              </div>
              <h3 class="font-headline text-headline-sm text-ink-primary mt-xs">{{ $event->judul_event }}</h3>
              <p class="font-body text-label-md text-ink-secondary tabular-nums">{{ $scheduleText }}</p>
              <span class="font-body text-label-md text-primary mt-xs inline-block truncate">{{ $event->lokasi ?? 'Lokasi akan diumumkan' }}</span>
            </div>
          </article>
        @empty
          <div class="md:col-span-2 p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center">
            <p class="font-body text-body-md text-ink-secondary">Belum ada data Master Event terdaftar.</p>
          </div>
        @endforelse
      </div>
    </section>

    <!-- Modul C: Katalog Tiket & Kategori (Early Bird, Regular, VIP) -->
    <section aria-labelledby="tickets-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
      <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
        <h2 id="tickets-heading" class="font-headline text-headline-md text-ink-primary flex items-center gap-sm">
          <i data-lucide="ticket" class="w-5 h-5 text-ink-secondary" aria-hidden="true"></i>
          <span>Tiket &amp; Kategori</span>
        </h2>
        <div class="flex items-center gap-sm">
          @if($user && $user->isAdmin())
            <a href="{{ route('tickets.create') }}" class="min-h-[44px] inline-flex items-center px-md py-xs rounded-button bg-primary-soft text-primary font-headline text-label-md hover:bg-primary hover:text-on-primary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
              + Tambah Tiket
            </a>
          @endif
          <a href="{{ route('tickets.index') }}" class="min-h-[44px] inline-flex items-center px-sm font-body text-label-md text-ink-secondary hover:text-primary transition-colors duration-state-change rounded-button focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            Kelola Semua
          </a>
        </div>
      </div>

      <!-- 3 Equal White Ticket Sub-Cards -->
      <div id="upcoming-grid" class="grid grid-cols-1 md:grid-cols-3 gap-base items-stretch">
        @forelse($tickets as $ticket)
          @php
            $hargaShort = $ticket->harga >= 1000
              ? 'Rp ' . rtrim(rtrim(number_format($ticket->harga / 1000, 1, '.', ''), '0'), '.') . 'k'
              : 'Rp ' . number_format($ticket->harga, 0, ',', '.');
            $benefitFirst = trim(explode("\n", str_replace("\r", '', $ticket->benefit))[0] ?? 'Benefit Workshop');
            $benefitFlat = str_replace(["\r", "\n"], ', ', trim($ticket->benefit));
            $soldCount = $ticket->pesertas_count ?? 0;
            $sisaKuota = max(0, $ticket->kuota - $soldCount);
          @endphp
          <article role="button" tabindex="0"
            data-event-card
            data-event-title="Tiket {{ $ticket->tipe_tiket }}"
            data-event-time="Rp {{ number_format($ticket->harga, 0, ',', '.') }} • Kuota: {{ $ticket->kuota }} Kursi"
            data-event-location="Benefit: {{ $benefitFlat }}"
            data-event-members="{{ $soldCount }} Terjual ({{ $sisaKuota }} sisa)"
            data-event-type="Modul C: Tiket &amp; Kategori"
            data-action-url="{{ ($user && $user->isAdmin()) ? route('tickets.index') : route('peserta.create', ['id_tiket' => $ticket->id]) }}"
            data-action-label="{{ ($user && $user->isAdmin()) ? 'Kelola di Modul Tiket' : 'Pesan Tiket Ini' }}"
            class="bg-surface rounded-inner p-md border border-border-subtle shadow-[0_4px_16px_-4px_rgba(17,19,34,0.04)] hover:-translate-y-0.5 transition-transform duration-card-hover ease-card-hover cursor-pointer flex flex-col justify-between gap-base focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            <div>
              <div class="flex items-baseline gap-xs mb-md">
                <span class="font-headline text-date-display text-ink-primary tabular-nums">{{ $hargaShort }}</span>
              </div>
              <h3 class="font-headline text-headline-sm text-ink-primary mb-sm truncate">{{ $ticket->tipe_tiket }}</h3>
              <div class="flex flex-col gap-xs">
                <p class="flex items-center gap-sm font-body text-label-md text-ink-secondary tabular-nums">
                  <i data-lucide="users" class="w-3.5 h-3.5 text-ink-secondary shrink-0" aria-hidden="true"></i>
                  <span>Kuota: {{ $ticket->kuota }} Kursi</span>
                </p>
                <p class="flex items-center gap-sm font-body text-label-md text-ink-secondary">
                  <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-ink-secondary shrink-0" aria-hidden="true"></i>
                  <span class="truncate">{{ $benefitFirst }}</span>
                </p>
              </div>
            </div>
            <div class="flex items-center justify-between gap-xs pt-xs">
              <div class="flex items-center -space-x-2" aria-label="{{ $soldCount }} pendaftar">
                <span class="w-7 h-7 rounded-full ring-2 ring-surface overflow-hidden shrink-0"><svg viewBox="0 0 28 28" aria-hidden="true"><rect width="28" height="28" fill="#E6EEFF"></rect><circle cx="14" cy="11" r="5" fill="#F4C7A1"></circle><path d="M5 28C5 22 9 19 14 19C19 19 23 22 23 28Z" fill="#3B82F6"></path></svg></span>
                <span class="w-7 h-7 rounded-full ring-2 ring-surface overflow-hidden shrink-0"><svg viewBox="0 0 28 28" aria-hidden="true"><rect width="28" height="28" fill="#DCF7F3"></rect><circle cx="14" cy="11" r="5" fill="#D99B78"></circle><path d="M5 28C5 22 9 19 14 19C19 19 23 22 23 28Z" fill="#14B8A6"></path></svg></span>
                <span class="h-7 px-sm rounded-full ring-2 ring-surface bg-primary text-on-primary font-headline text-label-sm flex items-center justify-center tabular-nums">+{{ $soldCount }}</span>
              </div>
              <span class="font-body text-label-md text-primary">{{ ($user && $user->isAdmin()) ? 'Kelola' : 'Pesan' }}</span>
            </div>
          </article>
        @empty
          <div class="md:col-span-3 p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center">
            <p class="font-body text-body-md text-ink-secondary">Belum ada kategori tiket tersedia.</p>
          </div>
        @endforelse
      </div>

      <!-- Empty Search State -->
      <div id="search-empty-state" class="hidden mt-base p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center flex-col items-center justify-center gap-md">
        <p class="font-body text-body-md text-ink-secondary">Tidak ada event atau tiket yang cocok dengan pencarian Anda.</p>
        <button id="reset-search-btn" type="button" class="min-h-[44px] px-base py-sm rounded-button bg-primary text-on-primary font-headline text-label-md hover:bg-primary-dark transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          Reset Pencarian
        </button>
      </div>
    </section>

  </div>

  <!-- Row 2 & 3 Right Column: Kalender Workshop & Aksi Cepat Modul B/D -->
  <div class="lg:col-span-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-lg items-start">

    <!-- Interactive Monthly Calendar Card -->
    <section aria-labelledby="calendar-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
      <div class="flex items-center justify-between gap-sm mb-lg">
        <h2 id="calendar-heading" class="font-headline text-headline-md text-ink-primary tabular-nums">November, 2026</h2>
        <div class="flex items-center gap-xs">
          <button id="prev-month-btn" type="button" aria-label="Bulan sebelumnya" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
          </button>
          <button id="next-month-btn" type="button" aria-label="Bulan berikutnya" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
          </button>
        </div>
      </div>

      <!-- Weekday Headers -->
      <div class="grid grid-cols-7 text-center mb-sm">
        <span class="font-body text-label-md text-ink-secondary py-xs">Sn</span>
        <span class="font-body text-label-md text-ink-secondary py-xs">Sl</span>
        <span class="font-body text-label-md text-ink-secondary py-xs">Rb</span>
        <span class="font-body text-label-md text-ink-secondary py-xs">Km</span>
        <span class="font-body text-label-md text-ink-secondary py-xs">Jm</span>
        <span class="font-body text-label-md text-ink-secondary py-xs">Sb</span>
        <span class="font-body text-label-md text-ink-secondary py-xs">Mg</span>
      </div>

      <!-- Calendar Days Grid -->
      <div id="calendar-days-grid" class="grid grid-cols-7 gap-y-xs text-center tabular-nums"></div>

      <!-- Selected Dotted Date Event Indicator -->
      <div id="calendar-event-indicator" class="hidden mt-base pt-md border-t border-border-subtle flex items-center justify-between gap-sm">
        <a id="calendar-event-label" href="{{ route('events.index') }}" class="font-body text-label-md text-ink-primary hover:text-primary transition-colors"></a>
        <span id="calendar-event-badge" class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary shrink-0"></span>
      </div>
    </section>

    <!-- Modul B & D Card: Pembicara & Pendaftaran Peserta -->
    <section aria-label="Ringkasan Pembicara dan Pendaftaran Peserta" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex flex-col gap-base">
      <div class="flex items-center justify-between gap-sm">
        <h2 class="font-headline text-headline-md text-ink-primary">Peserta &amp; Speaker</h2>
        @if($user && $user->isAdmin())
          <a href="{{ route('speakers.create') }}" class="font-body text-label-md text-primary hover:text-primary-dark shrink-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
            + Speaker
          </a>
        @endif
      </div>

      <!-- Status Pembayaran Summary -->
      <a href="{{ route('peserta.index') }}" class="grid grid-cols-3 gap-sm text-center group">
        <div class="p-sm rounded-control bg-accent-mint-soft group-hover:opacity-90 transition-opacity">
          <p class="font-headline text-headline-sm text-ink-primary tabular-nums">{{ $paymentStats['lunas'] }}</p>
          <p class="font-body text-label-md text-ink-secondary">Lunas</p>
        </div>
        <div class="p-sm rounded-control bg-accent-amber-soft group-hover:opacity-90 transition-opacity">
          <p class="font-headline text-headline-sm text-ink-primary tabular-nums">{{ $paymentStats['menunggu'] }}</p>
          <p class="font-body text-label-md text-ink-secondary">Menunggu</p>
        </div>
        <div class="p-sm rounded-control bg-surface-muted group-hover:opacity-90 transition-opacity">
          <p class="font-headline text-headline-sm text-ink-primary tabular-nums">{{ $paymentStats['batal'] }}</p>
          <p class="font-body text-label-md text-ink-secondary">Batal</p>
        </div>
      </a>

      <!-- Featured Speakers (Modul B) -->
      <div class="flex flex-col gap-sm">
        @forelse($speakers as $speaker)
          <a href="{{ route('speakers.index') }}" class="p-sm rounded-control bg-canvas-bg hover:bg-primary-soft/60 flex items-center justify-between gap-sm transition-colors">
            <div class="min-w-0">
              <p class="font-headline text-label-md text-ink-primary truncate">{{ $speaker->nama }}</p>
              <p class="font-body text-label-md text-ink-secondary truncate">{{ $speaker->keahlian ?? $speaker->topik }} • {{ $speaker->institusi }}</p>
            </div>
            <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary shrink-0">Speaker</span>
          </a>
        @empty
          <p class="font-body text-label-md text-ink-secondary text-center py-sm">Belum ada pembicara.</p>
        @endforelse
      </div>

      <!-- CTA + Daftar Peserta (tampil untuk admin & peserta) -->
      <a href="{{ route('peserta.create') }}" class="w-full min-h-[44px] px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change ease-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] flex items-center justify-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        <span>+ Daftar Peserta Workshop</span>
      </a>
    </section>

  </div>

</div>
@endsection

@push('modals')
  <!-- Contextual Modal (Detail Event / Tiket) -->
  <div id="app-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" class="fixed inset-0 z-50 hidden items-center justify-center p-base bg-ink-primary/30 backdrop-blur-[2px]">
    <div class="bg-surface rounded-outer p-xl max-w-md w-full shadow-[0_20px_50px_-12px_rgba(17,19,34,0.18)] border border-border-subtle">
      <div class="flex items-start justify-between gap-base mb-base">
        <div>
          <span id="modal-eyebrow" class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-sm"></span>
          <h2 id="modal-title" class="font-headline text-headline-md text-ink-primary"></h2>
        </div>
        <button id="modal-close-btn" type="button" aria-label="Tutup modal" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <div id="modal-body" class="font-body text-body-md text-ink-secondary flex flex-col gap-sm mb-xl"></div>
      <div class="flex items-center justify-end gap-md">
        <button id="modal-secondary-btn" type="button" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          Tutup
        </button>
        <a id="modal-primary-btn" href="#" class="min-h-[44px] inline-flex items-center px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          Lihat Detail
        </a>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // 1. Live Search Filter across Event & Tiket Cards
    const searchInputDesktop = document.getElementById('global-search-input');
    const searchInputMobile = document.getElementById('global-search-input-mobile');
    const eventCards = document.querySelectorAll('[data-event-card]');
    const emptyState = document.getElementById('search-empty-state');
    const resetSearchBtn = document.getElementById('reset-search-btn');

    function filterEvents(query) {
      const q = query.trim().toLowerCase();
      let visibleCount = 0;
      eventCards.forEach((card) => {
        const text = (
          (card.dataset.eventTitle || '') + ' ' +
          (card.dataset.eventLocation || '') + ' ' +
          (card.dataset.eventTime || '') + ' ' +
          (card.dataset.eventType || '')
        ).toLowerCase();
        const match = !q || text.includes(q);
        card.classList.toggle('hidden', !match);
        if (match) visibleCount++;
      });
      if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0);
        emptyState.classList.toggle('flex', visibleCount === 0);
      }
    }

    searchInputDesktop?.addEventListener('input', (e) => {
      if (searchInputMobile) searchInputMobile.value = e.target.value;
      filterEvents(e.target.value);
    });
    searchInputMobile?.addEventListener('input', (e) => {
      if (searchInputDesktop) searchInputDesktop.value = e.target.value;
      filterEvents(e.target.value);
    });
    resetSearchBtn?.addEventListener('click', () => {
      if (searchInputDesktop) searchInputDesktop.value = '';
      if (searchInputMobile) searchInputMobile.value = '';
      filterEvents('');
    });

    // 2. Interactive Monthly Calendar (terhubung dengan tanggal_mulai Event dari database)
    const calendarHeading = document.getElementById('calendar-heading');
    const calendarGrid = document.getElementById('calendar-days-grid');
    const prevMonthBtn = document.getElementById('prev-month-btn');
    const nextMonthBtn = document.getElementById('next-month-btn');
    const eventIndicator = document.getElementById('calendar-event-indicator');
    const eventLabel = document.getElementById('calendar-event-label');
    const eventBadge = document.getElementById('calendar-event-badge');

    const dbCalendarEvents = @json($calendarEvents);
    const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    const initialDate = dbCalendarEvents.length > 0
      ? new Date(dbCalendarEvents[0].year, dbCalendarEvents[0].month - 1, 1)
      : new Date();
    let viewYear = initialDate.getFullYear();
    let viewMonth = initialDate.getMonth();
    let selectedDay = dbCalendarEvents.length > 0 ? dbCalendarEvents[0].day : initialDate.getDate();

    function renderCalendar() {
      calendarHeading.textContent = `${monthNames[viewMonth]}, ${viewYear}`;
      calendarGrid.innerHTML = '';

      const firstDay = new Date(viewYear, viewMonth, 1).getDay();
      const startOffset = (firstDay + 6) % 7;
      const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
      const prevMonthDays = new Date(viewYear, viewMonth, 0).getDate();

      const dots = {};
      dbCalendarEvents.forEach((ev) => {
        if (ev.year === viewYear && ev.month === viewMonth + 1) {
          dots[ev.day] = ev;
        }
      });

      for (let i = startOffset - 1; i >= 0; i--) {
        const span = document.createElement('span');
        span.className = 'min-h-[44px] flex items-center justify-center font-body text-label-md text-ink-secondary font-normal';
        span.textContent = prevMonthDays - i;
        calendarGrid.appendChild(span);
      }

      for (let d = 1; d <= daysInMonth; d++) {
        const btn = document.createElement('button');
        btn.type = 'button';
        const isSelected = d === selectedDay;
        const dot = dots[d];

        btn.className = 'min-h-[44px] flex flex-col items-center justify-center rounded-control focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2 transition-colors duration-state-change';

        const num = document.createElement('span');
        num.textContent = d;
        num.className = isSelected
          ? 'w-8 h-8 rounded-full bg-primary text-on-primary font-headline text-label-md flex items-center justify-center shadow-[0_6px_14px_-2px_rgba(111,38,252,0.42)]'
          : 'w-8 h-8 rounded-full font-headline text-label-md text-ink-primary hover:bg-primary-soft hover:text-primary flex items-center justify-center transition-colors duration-state-change';
        btn.appendChild(num);

        const dotEl = document.createElement('span');
        dotEl.className = dot ? `w-1.5 h-1.5 rounded-full ${dot.color} mt-0.5` : 'w-1.5 h-1.5 mt-0.5 opacity-0';
        btn.appendChild(dotEl);

        btn.addEventListener('click', () => {
          selectedDay = d;
          renderCalendar();
        });

        calendarGrid.appendChild(btn);
      }

      const totalCells = startOffset + daysInMonth;
      const remainder = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
      for (let t = 1; t <= remainder; t++) {
        const span = document.createElement('span');
        span.className = 'min-h-[44px] flex items-center justify-center font-body text-label-md text-ink-secondary font-normal';
        span.textContent = t;
        calendarGrid.appendChild(span);
      }

      if (selectedDay && dots[selectedDay]) {
        eventLabel.textContent = `${selectedDay} ${monthNames[viewMonth]}: ${dots[selectedDay].label}`;
        eventLabel.href = dots[selectedDay].url || '#';
        eventBadge.textContent = dots[selectedDay].tag;
        eventIndicator.classList.remove('hidden');
      } else {
        eventIndicator.classList.add('hidden');
      }
    }

    prevMonthBtn?.addEventListener('click', () => {
      viewMonth--;
      if (viewMonth < 0) { viewMonth = 11; viewYear--; }
      selectedDay = null;
      renderCalendar();
    });
    nextMonthBtn?.addEventListener('click', () => {
      viewMonth++;
      if (viewMonth > 11) { viewMonth = 0; viewYear++; }
      selectedDay = null;
      renderCalendar();
    });
    renderCalendar();

    // 3. Contextual Modal (Detail Event / Tiket)
    const modal = document.getElementById('app-modal');
    const modalEyebrow = document.getElementById('modal-eyebrow');
    const modalTitle = document.getElementById('modal-title');
    const modalBody = document.getElementById('modal-body');
    const modalPrimaryBtn = document.getElementById('modal-primary-btn');
    const modalSecondaryBtn = document.getElementById('modal-secondary-btn');
    const modalCloseBtn = document.getElementById('modal-close-btn');

    function openModal({ eyebrow, title, rows, primaryLabel, primaryUrl }) {
      modalEyebrow.textContent = eyebrow;
      modalTitle.textContent = title;
      modalBody.innerHTML = '';
      rows.forEach(([label, val]) => {
        const p = document.createElement('p');
        p.className = 'tabular-nums';
        const strong = document.createElement('strong');
        strong.textContent = label + ' ';
        p.appendChild(strong);
        p.appendChild(document.createTextNode(val));
        modalBody.appendChild(p);
      });
      modalPrimaryBtn.textContent = primaryLabel || 'Lihat Detail';
      modalPrimaryBtn.href = primaryUrl || '#';
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
    function closeModal() {
      modal?.classList.add('hidden');
      modal?.classList.remove('flex');
    }
    modalCloseBtn?.addEventListener('click', closeModal);
    modalSecondaryBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });

    eventCards.forEach((card) => {
      const trigger = () => {
        const rows = [
          ['Jadwal / Harga:', card.dataset.eventTime || '-'],
          ['Lokasi / Benefit:', card.dataset.eventLocation || '-'],
          ['Keterangan:', card.dataset.eventMembers || '-'],
        ];
        if (card.dataset.eventSyllabus) {
          rows.push(['Silabus:', card.dataset.eventSyllabus]);
        }
        openModal({
          eyebrow: card.dataset.eventType || 'Detail',
          title: card.dataset.eventTitle || 'Detail',
          rows,
          primaryLabel: card.dataset.actionLabel || 'Lihat Detail',
          primaryUrl: card.dataset.actionUrl || '#',
        });
      };
      card.addEventListener('click', trigger);
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          trigger();
        }
      });
    });
  });
</script>
@endpush
