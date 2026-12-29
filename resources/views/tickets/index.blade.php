@extends('layouts.eventapp')

@section('title', 'EventApp — Tiket & Kategori (CRUD)')
@section('page_title', 'Tiket & Kategori')
@section('has_search', true)
@section('search_placeholder', 'Cari tipe tiket, benefit...')

@section('content')
<div class="flex flex-col gap-lg">

  <!-- 1. Ringkasan KPI Tiket -->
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

  <!-- 2. Daftar & Tabel Kategori Tiket -->
  <section aria-labelledby="ticket-table-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <div>
        <h2 id="ticket-table-heading" class="font-headline text-headline-md text-ink-primary">Daftar Kategori Tiket</h2>
        <p class="font-body text-label-md text-ink-secondary mt-xs tabular-nums">Menampilkan {{ $tickets->count() }} kategori</p>
      </div>

      @can('create', App\Models\Ticket::class)
        <a href="{{ route('tickets.create') }}" class="min-h-[44px] inline-flex items-center gap-xs px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
          + Tambah Kategori Tiket Baru
        </a>
      @endcan
    </div>

    <!-- Area Filter (jika diperlukan, taruh form GET di sini) -->

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[720px]">
        <thead>
          <tr class="border-b border-border-subtle text-ink-secondary font-body text-label-md">
            <th class="py-md pr-base font-medium">Poster</th>
            <th class="py-md px-base font-medium">Tipe Tiket</th>
            <th class="py-md px-base font-medium">Harga</th>
            <th class="py-md px-base font-medium">Kuota &amp; Terjual</th>
            <th class="py-md px-base font-medium">Benefit</th>
            <th class="py-md pl-base text-right font-medium">Aksi</th>
          </tr>
        </thead>
        <tbody id="tickets-table-body" class="divide-y divide-border-subtle font-body text-body-md">
          @forelse ($tickets as $ticket)
            @php
              $sold = $ticket->pesertas_count ?? 0;
              $sisa = max(0, $ticket->kuota - $sold);
              $fillPercent = $ticket->kuota > 0 ? min(100, round(($sold / $ticket->kuota) * 100)) : 0;
            @endphp
            <tr data-ticket-row data-search="{{ strtolower($ticket->tipe_tiket . ' ' . $ticket->benefit) }}" class="hover:bg-canvas-bg/70 transition-colors">
              <td class="py-base pr-base">
                @if ($ticket->gambar)
                  <a href="{{ route('tickets.show', $ticket) }}" class="block w-12 h-12 rounded-control overflow-hidden border border-border-subtle">
                    <img src="{{ route('tickets.poster', $ticket) }}" alt="Poster {{ $ticket->tipe_tiket }}" class="w-full h-full object-cover">
                  </a>
                @else
                  <div class="w-12 h-12 rounded-control bg-primary-soft text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                    <i data-lucide="ticket" class="w-5 h-5"></i>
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
                  <a href="{{ route('tickets.show', $ticket) }}" class="min-h-[36px] inline-flex items-center px-sm py-xs rounded-button bg-canvas-bg text-ink-primary font-body text-label-md hover:bg-primary-soft hover:text-primary transition-colors">
                    Detail
                  </a>

                  @can('update', $ticket)
                    <a href="{{ route('tickets.edit', $ticket) }}" class="min-h-[36px] inline-flex items-center px-sm py-xs rounded-button bg-accent-blue-soft text-ink-primary font-body text-label-md hover:bg-primary hover:text-on-primary transition-colors">
                      Edit
                    </a>
                  @endcan

                  @can('delete', $ticket)
                    <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori tiket {{ addslashes($ticket->tipe_tiket) }}?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="min-h-[36px] px-sm py-xs rounded-button bg-accent-amber-soft text-ink-primary font-body text-label-md hover:bg-ink-primary hover:text-ink-inverse transition-colors">
                        Hapus
                      </button>
                    </form>
                  @endcan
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
  </section>

</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const inputs = [
      document.getElementById('global-search-input'),
      document.getElementById('global-search-input-mobile'),
    ].filter(Boolean);
    const rows = document.querySelectorAll('[data-ticket-row]');

    inputs.forEach((input) => {
      input.addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        rows.forEach((row) => {
          row.classList.toggle('hidden', q !== '' && !row.dataset.search.includes(q));
        });
      });
    });
  });
</script>
@endpush
