@extends('layouts.eventapp')

@section('title', 'EventApp — Tiket & Kategori (CRUD)')
@section('page_title', 'Tiket & Kategori')
@section('has_search', true)
@section('search_placeholder', 'Cari tipe tiket, benefit...')

@section('content')
<div class="flex flex-col gap-lg">

  <!-- Row 1: Summary KPIs for Modul C -->
  <section aria-label="Ringkasan Tiket" class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $ticketStats['total_tiers'] }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Kategori Tiket Aktif</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-amber-soft text-accent-amber flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="ticket" class="w-5 h-5"></i>
      </div>
    </article>

    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $ticketStats['total_quota'] }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Total Kuota Kursi</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-blue-soft text-accent-blue flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="armchair" class="w-5 h-5"></i>
      </div>
    </article>

    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $ticketStats['total_sold'] }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Tiket Terpesan</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-mint-soft text-accent-mint flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
      </div>
    </article>
  </section>

  <!-- Row 2 (Admin Only): Form Tambah Kategori Tiket -->
  @can('create', App\Models\Ticket::class)
  <section id="admin-create-ticket-panel" aria-labelledby="create-ticket-heading" class="bg-surface/85 backdrop-blur-md rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-surface">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <div>
        <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-xs">Modul C • Khusus Admin</span>
        <h2 id="create-ticket-heading" class="font-headline text-headline-md text-ink-primary">Tambah Kategori Tiket Baru</h2>
      </div>
      <span class="font-body text-label-md text-ink-secondary">Poster maks. 2 MB (JPEG, PNG, WEBP)</span>
    </div>

    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-base items-end">
      @csrf
      <div>
        <label for="input-tipe-tiket" class="block font-body text-label-md text-ink-primary mb-xs">Tipe Tiket *</label>
        <input id="input-tipe-tiket" name="tipe_tiket" type="text" list="tipe-tiket-presets" value="{{ old('tipe_tiket') }}" required placeholder="cth. Early Bird / Regular / VIP" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        <datalist id="tipe-tiket-presets">
          <option value="Early Bird">
          <option value="Regular">
          <option value="VIP">
        </datalist>
      </div>

      <div>
        <label for="input-harga" class="block font-body text-label-md text-ink-primary mb-xs">Harga (Rp) *</label>
        <input id="input-harga" name="harga" type="number" min="0" step="1000" value="{{ old('harga') }}" required placeholder="150000" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary tabular-nums placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      </div>

      <div>
        <label for="input-kuota" class="block font-body text-label-md text-ink-primary mb-xs">Kuota Kursi *</label>
        <input id="input-kuota" name="kuota" type="number" min="1" value="{{ old('kuota') }}" required placeholder="50" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary tabular-nums placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      </div>

      <div>
        <label for="input-poster" class="block font-body text-label-md text-ink-primary mb-xs">Poster / Gambar Tiket</label>
        <input id="input-poster" name="gambar" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="w-full h-11 px-sm py-2 rounded-control bg-canvas-bg border border-border-subtle font-body text-label-md text-ink-secondary file:mr-sm file:py-xs file:px-sm file:rounded-button file:border-0 file:bg-primary-soft file:text-primary file:font-headline file:text-label-sm cursor-pointer">
      </div>

      <div class="md:col-span-2 lg:col-span-3">
        <label for="input-benefit" class="block font-body text-label-md text-ink-primary mb-xs">Daftar Benefit *</label>
        <input id="input-benefit" name="benefit" type="text" value="{{ old('benefit') }}" required placeholder="cth. E-Sertifikat, Modul PDF, Snack &amp; Akses Rekaman" class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      </div>

      <div>
        <button type="submit" class="w-full min-h-[44px] px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          + Tambah Tiket
        </button>
      </div>
    </form>
  </section>
  @else
  <!-- Row 2 Alternative (Peserta Only): Info Banner -->
  <section class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-border-subtle flex items-center justify-between gap-base flex-wrap">
    <div class="flex items-center gap-md">
      <div class="w-11 h-11 rounded-control bg-accent-mint-soft text-accent-mint flex items-center justify-center shrink-0">
        <i data-lucide="info" class="w-5 h-5"></i>
      </div>
      <div>
        <h2 class="font-headline text-headline-sm text-ink-primary">Katalog Tiket Workshop Tersedia</h2>
        <p class="font-body text-label-md text-ink-secondary">Pilih kategori tiket di bawah dan klik <strong>Pesan Tiket</strong> untuk langsung mengisi formulir pendaftaran.</p>
      </div>
    </div>
    <span class="font-headline text-label-sm px-md py-xs rounded-full bg-accent-mint-soft text-ink-primary">Akses Baca &amp; Pesan</span>
  </section>
  @endcan

  <!-- Row 3: Tabel CRUD Kategori Tiket (GET /tickets) -->
  <section aria-labelledby="tickets-table-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <h2 id="tickets-table-heading" class="font-headline text-headline-md text-ink-primary flex items-center gap-sm">
        <i data-lucide="list-checks" class="w-5 h-5 text-ink-secondary" aria-hidden="true"></i>
        <span>Daftar Kategori Tiket</span>
      </h2>
      <span id="ticket-count-label" class="font-body text-label-md text-ink-secondary tabular-nums">
        Menampilkan {{ $tickets->count() }} kategori
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[720px]">
        <thead>
          <tr class="border-b border-border-subtle text-ink-secondary font-body text-label-md">
            <th class="py-md pr-base font-medium">Poster</th>
            <th class="py-md px-base font-medium">Tipe Tiket</th>
            <th class="py-md px-base font-medium">Harga</th>
            <th class="py-md px-base font-medium">Kuota &amp; Terjual</th>
            <th class="py-md px-base font-medium">Benefit</th>
            <th class="py-md pl-base font-medium text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tickets-table-body" class="divide-y divide-border-subtle font-body text-body-md">
          @forelse ($tickets as $ticket)
            @php
              $sold = $ticket->pesertas_count ?? 0;
              $sisa = max(0, $ticket->kuota - $sold);
              $fillPercent = $ticket->kuota > 0 ? min(100, round(($sold / $ticket->kuota) * 100)) : 0;
              $lowerType = strtolower($ticket->tipe_tiket);
              if (str_contains($lowerType, 'vip')) {
                  $badgeColor = '#14B8A6';
                  $badgeBg = '#DCF7F3';
              } elseif (str_contains($lowerType, 'early')) {
                  $badgeColor = '#3B82F6';
                  $badgeBg = '#E6EEFF';
              } else {
                  $badgeColor = '#6F26FC';
                  $badgeBg = '#F4EEFF';
              }
              $benefitFlat = str_replace(["\r", "\n"], ', ', trim($ticket->benefit));
            @endphp
            <tr data-ticket-row
                data-search="{{ strtolower($ticket->tipe_tiket . ' ' . $benefitFlat) }}"
                class="hover:bg-canvas-bg/60 transition-colors">
              <td class="py-base pr-base">
                @if($ticket->gambar)
                  <a href="{{ asset('storage/' . $ticket->gambar) }}" target="_blank" title="Lihat poster ukuran penuh" class="block w-12 h-12 rounded-control overflow-hidden border border-border-subtle shrink-0">
                    <img src="{{ asset('storage/' . $ticket->gambar) }}" alt="Poster {{ $ticket->tipe_tiket }}" class="w-full h-full object-cover">
                  </a>
                @else
                  <div class="w-12 h-12 rounded-control flex items-center justify-center shrink-0" style="background:{{ $badgeBg }}">
                    <svg viewBox="0 0 36 36" class="w-7 h-7" aria-hidden="true">
                      <rect x="4" y="9" width="28" height="18" rx="4" fill="{{ $badgeColor }}" />
                      <circle cx="4" cy="18" r="3" fill="{{ $badgeBg }}" />
                      <circle cx="32" cy="18" r="3" fill="{{ $badgeBg }}" />
                      <line x1="13" y1="12" x2="13" y2="24" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="2 2" />
                      <rect x="17" y="14" width="10" height="3" rx="1.5" fill="#FFFFFF" />
                      <rect x="17" y="19" width="7" height="2.5" rx="1.25" fill="#FFFFFF" opacity="0.75" />
                    </svg>
                  </div>
                @endif
              </td>
              <td class="py-base px-base">
                <p class="font-headline text-headline-sm text-ink-primary">{{ $ticket->tipe_tiket }}</p>
                <p class="font-body text-label-md text-ink-secondary tabular-nums">ID #{{ $ticket->id }}</p>
              </td>
              <td class="py-base px-base font-headline text-headline-sm text-ink-primary tabular-nums whitespace-nowrap">
                Rp {{ number_format($ticket->harga, 0, ',', '.') }}
              </td>
              <td class="py-base px-base tabular-nums">
                <p class="font-body text-body-md text-ink-primary">{{ $ticket->kuota }} Kursi</p>
                <p class="font-body text-label-md text-ink-secondary">{{ $sold }} terjual • {{ $sisa }} sisa</p>
                <div class="w-24 h-1.5 rounded-full bg-surface-muted mt-1 overflow-hidden">
                  <div class="h-full rounded-full bg-primary" style="width: {{ $fillPercent }}%"></div>
                </div>
              </td>
              <td class="py-base px-base font-body text-label-md text-ink-secondary max-w-[240px]">
                {!! nl2br(e($ticket->benefit)) !!}
              </td>
              <td class="py-base pl-base text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-xs">
                  <button type="button"
                    data-detail-btn
                    data-id="{{ $ticket->id }}"
                    data-tipe="{{ $ticket->tipe_tiket }}"
                    data-harga="Rp {{ number_format($ticket->harga, 0, ',', '.') }}"
                    data-kuota="{{ $ticket->kuota }} Kursi ({{ $sold }} terjual, {{ $sisa }} sisa)"
                    data-benefit="{{ $benefitFlat }}"
                    data-poster="{{ $ticket->gambar ? asset('storage/' . $ticket->gambar) : '' }}"
                    data-show-url="{{ route('tickets.show', $ticket) }}"
                    data-order-url="{{ route('peserta.create', ['id_tiket' => $ticket->id]) }}"
                    class="min-h-[36px] px-sm py-xs rounded-button bg-canvas-bg text-ink-primary font-body text-label-md hover:bg-primary-soft hover:text-primary transition-colors">
                    Detail
                  </button>

                  @can('update', $ticket)
                    <button type="button"
                      data-edit-btn
                      data-tipe="{{ $ticket->tipe_tiket }}"
                      data-harga="{{ $ticket->harga }}"
                      data-kuota="{{ $ticket->kuota }}"
                      data-benefit="{{ $ticket->benefit }}"
                      data-update-url="{{ route('tickets.update', $ticket) }}"
                      class="min-h-[36px] px-sm py-xs rounded-button bg-accent-blue-soft text-ink-primary font-body text-label-md hover:bg-primary hover:text-on-primary transition-colors">
                      Edit
                    </button>
                  @endcan

                  @can('delete', $ticket)
                    <button type="button"
                      data-delete-btn
                      data-tipe="{{ $ticket->tipe_tiket }}"
                      data-delete-url="{{ route('tickets.destroy', $ticket) }}"
                      class="min-h-[36px] px-sm py-xs rounded-button bg-accent-amber-soft text-ink-primary font-body text-label-md hover:bg-ink-primary hover:text-ink-inverse transition-colors">
                      Hapus
                    </button>
                  @endcan

                  @if(Auth::user()->isPeserta())
                    <a href="{{ route('peserta.create', ['id_tiket' => $ticket->id]) }}" class="min-h-[36px] inline-flex items-center px-md py-xs rounded-button bg-primary text-on-primary font-headline text-label-md hover:bg-primary-dark transition-colors">
                      Pesan Tiket
                    </a>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-2xl text-center text-ink-secondary italic">Belum ada data kategori tiket.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Empty Search State -->
    <div id="ticket-empty-state" class="hidden mt-base p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center flex-col items-center justify-center gap-md">
      <p class="font-body text-body-md text-ink-secondary">Tidak ada kategori tiket yang cocok dengan pencarian Anda.</p>
      <button id="reset-ticket-search-btn" type="button" class="min-h-[44px] px-base py-sm rounded-button bg-primary text-on-primary font-headline text-label-md hover:bg-primary-dark transition-colors duration-state-change">
        Reset Pencarian
      </button>
    </div>
  </section>

</div>
@endsection

@push('modals')
  <!-- Modal Detail Tiket -->
  <div id="detail-modal" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center p-base bg-ink-primary/30 backdrop-blur-[2px]">
    <div class="bg-surface rounded-outer p-xl max-w-lg w-full shadow-[0_20px_50px_-12px_rgba(17,19,34,0.18)] border border-border-subtle">
      <div class="flex items-start justify-between gap-base mb-base">
        <div>
          <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-sm">Detail Kategori Tiket</span>
          <h2 id="detail-modal-title" class="font-headline text-headline-md text-ink-primary"></h2>
        </div>
        <button type="button" data-close-modal="detail-modal" aria-label="Tutup modal" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <div id="detail-modal-body" class="font-body text-body-md text-ink-secondary flex flex-col gap-sm mb-xl"></div>
      <div class="flex items-center justify-end gap-md">
        <button type="button" data-close-modal="detail-modal" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
          Tutup
        </button>
        <a id="detail-modal-link" href="#" class="min-h-[44px] inline-flex items-center px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
          Buka Halaman Detail
        </a>
      </div>
    </div>
  </div>

  <!-- Modal Edit Tiket (Real Form PUT) -->
  <div id="edit-modal" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center p-base bg-ink-primary/30 backdrop-blur-[2px]">
    <div class="bg-surface rounded-outer p-xl max-w-lg w-full shadow-[0_20px_50px_-12px_rgba(17,19,34,0.18)] border border-border-subtle">
      <div class="flex items-start justify-between gap-base mb-base">
        <div>
          <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-sm">Edit Kategori Tiket (Admin)</span>
          <h2 id="edit-modal-title" class="font-headline text-headline-md text-ink-primary">Ubah Kategori Tiket</h2>
        </div>
        <button type="button" data-close-modal="edit-modal" aria-label="Tutup modal" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="edit-ticket-form" method="POST" enctype="multipart/form-data" class="flex flex-col gap-md">
        @csrf
        @method('PUT')
        <div>
          <label for="edit-tipe" class="block font-body text-label-md text-ink-primary mb-xs">Tipe Tiket *</label>
          <input id="edit-tipe" name="tipe_tiket" type="text" required class="w-full h-11 px-md rounded-control border border-border-subtle text-ink-primary focus:border-primary focus:ring-0">
        </div>
        <div class="grid grid-cols-2 gap-sm">
          <div>
            <label for="edit-harga" class="block font-body text-label-md text-ink-primary mb-xs">Harga (Rp) *</label>
            <input id="edit-harga" name="harga" type="number" min="0" required class="w-full h-11 px-md rounded-control border border-border-subtle text-ink-primary tabular-nums focus:border-primary focus:ring-0">
          </div>
          <div>
            <label for="edit-kuota" class="block font-body text-label-md text-ink-primary mb-xs">Kuota *</label>
            <input id="edit-kuota" name="kuota" type="number" min="1" required class="w-full h-11 px-md rounded-control border border-border-subtle text-ink-primary tabular-nums focus:border-primary focus:ring-0">
          </div>
        </div>
        <div>
          <label for="edit-benefit" class="block font-body text-label-md text-ink-primary mb-xs">Benefit *</label>
          <textarea id="edit-benefit" name="benefit" rows="3" required class="w-full px-md py-sm rounded-control border border-border-subtle text-ink-primary focus:border-primary focus:ring-0"></textarea>
        </div>
        <div>
          <label for="edit-gambar" class="block font-body text-label-md text-ink-primary mb-xs">Ganti Poster (Opsional)</label>
          <input id="edit-gambar" name="gambar" type="file" accept="image/*" class="w-full h-11 px-sm py-2 rounded-control bg-canvas-bg border border-border-subtle text-label-md text-ink-secondary">
        </div>
        <div class="flex items-center justify-end gap-md pt-sm">
          <button type="button" data-close-modal="edit-modal" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
            Batal
          </button>
          <button type="submit" class="min-h-[44px] px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus (Real Form DELETE) -->
  <div id="delete-modal" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center p-base bg-ink-primary/30 backdrop-blur-[2px]">
    <div class="bg-surface rounded-outer p-xl max-w-md w-full shadow-[0_20px_50px_-12px_rgba(17,19,34,0.18)] border border-border-subtle">
      <div class="flex items-start justify-between gap-base mb-base">
        <div>
          <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-accent-amber-soft text-ink-primary inline-block mb-sm">Konfirmasi Hapus (Admin)</span>
          <h2 id="delete-modal-title" class="font-headline text-headline-md text-ink-primary"></h2>
        </div>
        <button type="button" data-close-modal="delete-modal" aria-label="Tutup modal" class="w-11 h-11 rounded-control flex items-center justify-center text-ink-secondary hover:bg-primary-soft hover:text-primary">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <p id="delete-modal-text" class="font-body text-body-md text-ink-secondary mb-xl"></p>
      <form id="delete-ticket-form" method="POST" class="flex items-center justify-end gap-md">
        @csrf
        @method('DELETE')
        <button type="button" data-close-modal="delete-modal" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
          Batal
        </button>
        <button type="submit" class="min-h-[44px] px-xl py-sm rounded-button bg-ink-primary text-ink-inverse font-headline text-body-md hover:bg-red-600 transition-colors">
          Ya, Hapus Tiket
        </button>
      </form>
    </div>
  </div>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const searchDesktop = document.getElementById('global-search-input');
    const searchMobile = document.getElementById('global-search-input-mobile');
    const ticketRows = document.querySelectorAll('[data-ticket-row]');
    const emptyState = document.getElementById('ticket-empty-state');
    const countLabel = document.getElementById('ticket-count-label');
    const resetBtn = document.getElementById('reset-ticket-search-btn');
    const totalCount = ticketRows.length;

    function filterTickets(query) {
      const q = query.trim().toLowerCase();
      let visible = 0;
      ticketRows.forEach((row) => {
        const match = !q || (row.dataset.search || '').includes(q);
        row.classList.toggle('hidden', !match);
        if (match) visible++;
      });
      if (countLabel) {
        countLabel.textContent = `Menampilkan ${visible} dari ${totalCount} kategori`;
      }
      if (emptyState && totalCount > 0) {
        emptyState.classList.toggle('hidden', visible > 0);
        emptyState.classList.toggle('flex', visible === 0);
      }
    }

    searchDesktop?.addEventListener('input', (e) => {
      if (searchMobile) searchMobile.value = e.target.value;
      filterTickets(e.target.value);
    });
    searchMobile?.addEventListener('input', (e) => {
      if (searchDesktop) searchDesktop.value = e.target.value;
      filterTickets(e.target.value);
    });
    resetBtn?.addEventListener('click', () => {
      if (searchDesktop) searchDesktop.value = '';
      if (searchMobile) searchMobile.value = '';
      filterTickets('');
    });

    // Modal Helpers
    function openModalEl(id) {
      const el = document.getElementById(id);
      el?.classList.remove('hidden');
      el?.classList.add('flex');
    }
    function closeModalEl(id) {
      const el = document.getElementById(id);
      el?.classList.add('hidden');
      el?.classList.remove('flex');
    }

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
      btn.addEventListener('click', () => closeModalEl(btn.dataset.closeModal));
    });
    ['detail-modal', 'edit-modal', 'delete-modal'].forEach((id) => {
      const modalEl = document.getElementById(id);
      modalEl?.addEventListener('click', (e) => {
        if (e.target === modalEl) closeModalEl(id);
      });
    });

    // Detail Modal
    const detailTitle = document.getElementById('detail-modal-title');
    const detailBody = document.getElementById('detail-modal-body');
    const detailLink = document.getElementById('detail-modal-link');
    const isPeserta = @json(Auth::user()->isPeserta());

    document.querySelectorAll('[data-detail-btn]').forEach((btn) => {
      btn.addEventListener('click', () => {
        detailTitle.textContent = btn.dataset.tipe;
        detailBody.innerHTML = '';

        if (btn.dataset.poster) {
          const img = document.createElement('img');
          img.src = btn.dataset.poster;
          img.alt = btn.dataset.tipe;
          img.className = 'w-full max-h-48 object-cover rounded-control border border-border-subtle mb-xs';
          detailBody.appendChild(img);
        }

        [
          ['Harga:', btn.dataset.harga],
          ['Kuota:', btn.dataset.kuota],
          ['Benefit:', btn.dataset.benefit],
        ].forEach(([lbl, val]) => {
          const p = document.createElement('p');
          p.className = 'tabular-nums';
          const strong = document.createElement('strong');
          strong.textContent = lbl + ' ';
          p.appendChild(strong);
          p.appendChild(document.createTextNode(val));
          detailBody.appendChild(p);
        });

        detailLink.textContent = isPeserta ? 'Pesan Tiket Ini' : 'Buka Halaman Detail';
        detailLink.href = isPeserta ? btn.dataset.orderUrl : btn.dataset.showUrl;
        openModalEl('detail-modal');
      });
    });

    // Edit Modal
    const editTitle = document.getElementById('edit-modal-title');
    const editForm = document.getElementById('edit-ticket-form');
    const editTipe = document.getElementById('edit-tipe');
    const editHarga = document.getElementById('edit-harga');
    const editKuota = document.getElementById('edit-kuota');
    const editBenefit = document.getElementById('edit-benefit');

    document.querySelectorAll('[data-edit-btn]').forEach((btn) => {
      btn.addEventListener('click', () => {
        editTitle.textContent = `Ubah ${btn.dataset.tipe}`;
        editForm.action = btn.dataset.updateUrl;
        editTipe.value = btn.dataset.tipe;
        editHarga.value = btn.dataset.harga;
        editKuota.value = btn.dataset.kuota;
        editBenefit.value = btn.dataset.benefit;
        openModalEl('edit-modal');
      });
    });

    // Delete Modal
    const deleteTitle = document.getElementById('delete-modal-title');
    const deleteText = document.getElementById('delete-modal-text');
    const deleteForm = document.getElementById('delete-ticket-form');

    document.querySelectorAll('[data-delete-btn]').forEach((btn) => {
      btn.addEventListener('click', () => {
        deleteTitle.textContent = `Hapus ${btn.dataset.tipe}?`;
        deleteText.textContent = `Menghapus kategori "${btn.dataset.tipe}" juga akan menghapus file poster terkait dan relasi peserta terkait.`;
        deleteForm.action = btn.dataset.deleteUrl;
        openModalEl('delete-modal');
      });
    });
  });
</script>
@endpush
