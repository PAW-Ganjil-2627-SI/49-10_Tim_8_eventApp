@extends('layouts.eventapp')

@section('title', 'EventApp — Master Event & Workshop')
@section('page_title', 'Master Event')
@section('has_search', true)
@section('search_placeholder', 'Cari judul, kategori, lokasi...')

@section('content')
<div class="flex flex-col gap-lg">

  <!-- Row 1: KPI Ringkasan Event -->
  <section aria-label="Ringkasan Event" class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $events->count() }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Total Event</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-amber-soft text-accent-amber flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="calendar-days" class="w-5 h-5"></i>
      </div>
    </article>

    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $events->where('kategori', 'Teknologi')->count() }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Kategori Teknologi</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-blue-soft text-accent-blue flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="cpu" class="w-5 h-5"></i>
      </div>
    </article>

    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $events->where('kategori', 'Bisnis')->count() }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Kategori Bisnis</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-mint-soft text-accent-mint flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="briefcase" class="w-5 h-5"></i>
      </div>
    </article>
  </section>

  <!-- Row 2: Header + tombol tambah -->
  <section class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base flex-wrap">
    <div>
      <h2 class="font-headline text-headline-md text-ink-primary">Modul Master Event &amp; Workshop</h2>
      <p id="event-count-label" class="font-body text-label-md text-ink-secondary tabular-nums mt-xs">
        Menampilkan {{ $events->count() }} event
      </p>
    </div>
    @can('create', App\Models\Event::class)
      <a href="{{ route('events.create') }}" class="min-h-[44px] inline-flex items-center px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        + Tambah Event Baru
      </a>
    @endcan
  </section>

  <!-- Row 3: Grid Card Event -->
  <section aria-label="Daftar Event" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
    @forelse ($events as $event)
      @php
        $isTech = $event->kategori === 'Teknologi';
        $searchText = strtolower($event->judul_event . ' ' . $event->kategori . ' ' . $event->lokasi . ' ' . $event->deskripsi);
      @endphp
      <article data-event-card data-search="{{ $searchText }}"
               class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex flex-col justify-between gap-base">
        <div>
          <div class="flex items-start justify-between gap-sm mb-sm">
            <span class="font-headline text-label-sm px-md py-xs rounded-full {{ $isTech ? 'bg-accent-blue-soft text-accent-blue' : 'bg-primary-soft text-primary' }}">
              {{ $event->kategori }}
            </span>
            <span class="font-body text-label-md text-ink-secondary">Durasi: {{ $event->durasi_sesi }}</span>
          </div>

          <h3 class="font-headline text-headline-sm text-ink-primary mb-xs">{{ $event->judul_event }}</h3>
          <p class="font-body text-label-md text-ink-secondary mb-md">{{ $event->deskripsi }}</p>

          <div class="bg-canvas-bg rounded-inner border border-border-subtle p-md mb-md">
            <p class="font-headline text-label-md text-ink-primary mb-xs">Silabus Materi</p>
            <div class="font-body text-label-md text-ink-secondary whitespace-pre-line">{{ $event->silabus }}</div>
          </div>

          @if ($event->lokasi || $event->tanggal_mulai)
            <div class="font-body text-label-md text-ink-secondary flex flex-col gap-xs">
              @if ($event->tanggal_mulai)
                <p class="flex items-center gap-xs">
                  <i data-lucide="calendar" class="w-4 h-4" aria-hidden="true"></i>
                  {{ $event->tanggal_mulai->format('d M Y') }}
                </p>
              @endif
              @if ($event->lokasi)
                <p class="flex items-center gap-xs">
                  <i data-lucide="map-pin" class="w-4 h-4" aria-hidden="true"></i>
                  {{ $event->lokasi }}
                </p>
              @endif
            </div>
          @endif
        </div>

        <div class="pt-md border-t border-border-subtle flex items-center justify-end gap-xs">
          @can('update', $event)
            <a href="{{ route('events.edit', $event) }}"
               class="min-h-[36px] inline-flex items-center px-sm py-xs rounded-button bg-accent-blue-soft text-ink-primary font-body text-label-md hover:bg-primary hover:text-on-primary transition-colors">
              Edit
            </a>
          @endcan

          @can('delete', $event)
            <button type="button"
                    data-delete-btn
                    data-judul="{{ $event->judul_event }}"
                    data-delete-url="{{ route('events.destroy', $event) }}"
                    class="min-h-[36px] px-sm py-xs rounded-button bg-accent-amber-soft text-ink-primary font-body text-label-md hover:bg-ink-primary hover:text-ink-inverse transition-colors">
              Hapus
            </button>
          @endcan
        </div>
      </article>
    @empty
      <div class="md:col-span-2 p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center font-body text-body-md text-ink-secondary">
        Belum ada data event terdaftar.
      </div>
    @endforelse
  </section>

  <!-- Empty Search State -->
  <div id="event-empty-state" class="hidden p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center flex-col items-center justify-center gap-md">
    <p class="font-body text-body-md text-ink-secondary">Tidak ada event yang cocok dengan pencarian Anda.</p>
    <button id="reset-event-search-btn" type="button" class="min-h-[44px] px-base py-sm rounded-button bg-primary text-on-primary font-headline text-label-md hover:bg-primary-dark transition-colors duration-state-change">
      Reset Pencarian
    </button>
  </div>

</div>
@endsection

@push('modals')
  <!-- Modal Konfirmasi Hapus -->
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
      <form id="delete-event-form" method="POST" class="flex items-center justify-end gap-md">
        @csrf
        @method('DELETE')
        <button type="button" data-close-modal="delete-modal" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
          Batal
        </button>
        <button type="submit" class="min-h-[44px] px-xl py-sm rounded-button bg-ink-primary text-ink-inverse font-headline text-body-md hover:bg-red-600 transition-colors">
          Ya, Hapus Event
        </button>
      </form>
    </div>
  </div>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const searchDesktop = document.getElementById('global-search-input');
    const searchMobile  = document.getElementById('global-search-input-mobile');
    const cards      = document.querySelectorAll('[data-event-card]');
    const emptyState = document.getElementById('event-empty-state');
    const countLabel = document.getElementById('event-count-label');
    const resetBtn   = document.getElementById('reset-event-search-btn');
    const totalCount = cards.length;

    function filterEvents(query) {
      const q = query.trim().toLowerCase();
      let visible = 0;
      cards.forEach((card) => {
        const match = !q || (card.dataset.search || '').includes(q);
        card.classList.toggle('hidden', !match);
        if (match) visible++;
      });
      if (countLabel) countLabel.textContent = `Menampilkan ${visible} dari ${totalCount} event`;
      if (emptyState && totalCount > 0) {
        emptyState.classList.toggle('hidden', visible > 0);
        emptyState.classList.toggle('flex', visible === 0);
      }
    }

    searchDesktop?.addEventListener('input', (e) => {
      if (searchMobile) searchMobile.value = e.target.value;
      filterEvents(e.target.value);
    });
    searchMobile?.addEventListener('input', (e) => {
      if (searchDesktop) searchDesktop.value = e.target.value;
      filterEvents(e.target.value);
    });
    resetBtn?.addEventListener('click', () => {
      if (searchDesktop) searchDesktop.value = '';
      if (searchMobile) searchMobile.value = '';
      filterEvents('');
    });

    // Modal helpers
    function openModalEl(id)  { const el = document.getElementById(id); el?.classList.remove('hidden'); el?.classList.add('flex'); }
    function closeModalEl(id) { const el = document.getElementById(id); el?.classList.add('hidden'); el?.classList.remove('flex'); }

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
      btn.addEventListener('click', () => closeModalEl(btn.dataset.closeModal));
    });
    const modalEl = document.getElementById('delete-modal');
    modalEl?.addEventListener('click', (e) => { if (e.target === modalEl) closeModalEl('delete-modal'); });

    // Delete modal
    const deleteTitle = document.getElementById('delete-modal-title');
    const deleteText  = document.getElementById('delete-modal-text');
    const deleteForm  = document.getElementById('delete-event-form');

    document.querySelectorAll('[data-delete-btn]').forEach((btn) => {
      btn.addEventListener('click', () => {
        deleteTitle.textContent = `Hapus ${btn.dataset.judul}?`;
        deleteText.textContent  = `Event "${btn.dataset.judul}" akan dihapus permanen beserta data yang terkait.`;
        deleteForm.action = btn.dataset.deleteUrl;
        openModalEl('delete-modal');
      });
    });
  });
</script>
@endpush