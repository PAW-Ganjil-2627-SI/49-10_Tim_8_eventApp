@extends('layouts.eventapp')

@section('title', 'EventApp — Pembicara & Narasumber')
@section('page_title', 'Pembicara & Narasumber')
@section('has_search', true)
@section('search_placeholder', 'Cari nama, topik, institusi...')

@section('content')
<div class="flex flex-col gap-lg">

  <!-- Row 1: Summary KPIs -->
  <section aria-label="Ringkasan Pembicara" class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $speakers->count() }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Total Pembicara</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-amber-soft text-accent-amber flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="mic" class="w-5 h-5"></i>
      </div>
    </article>

    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $speakers->pluck('institusi')->filter()->unique()->count() }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Institusi Asal</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-blue-soft text-accent-blue flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="building-2" class="w-5 h-5"></i>
      </div>
    </article>

    <article class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $speakers->filter(fn ($s) => !empty($s->portofolio))->count() }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Memiliki Portofolio</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-mint-soft text-accent-mint flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="link" class="w-5 h-5"></i>
      </div>
    </article>
  </section>

  <!-- Row 2: Banner aksi -->
  @can('create', App\Models\Speaker::class)
  <section class="bg-surface/85 backdrop-blur-md rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-surface flex items-center justify-between gap-base flex-wrap">
    <div>
      <h2 class="font-headline text-headline-md text-ink-primary">Kelola Pembicara</h2>
      <p class="font-body text-label-md text-ink-secondary">Data speaker, bidang keahlian, topik presentasi, dan portofolio.</p>
    </div>
    <a href="{{ route('speakers.create') }}" class="min-h-[44px] inline-flex items-center px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
      + Tambah Pembicara
    </a>
  </section>
  @else
  <section class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-border-subtle flex items-center justify-between gap-base flex-wrap">
    <div class="flex items-center gap-md">
      <div class="w-11 h-11 rounded-control bg-accent-mint-soft text-accent-mint flex items-center justify-center shrink-0">
        <i data-lucide="info" class="w-5 h-5"></i>
      </div>
      <div>
        <h2 class="font-headline text-headline-sm text-ink-primary">Daftar Pembicara Workshop</h2>
        <p class="font-body text-label-md text-ink-secondary">Lihat profil, topik, dan portofolio para narasumber.</p>
      </div>
    </div>
    <span class="font-headline text-label-sm px-md py-xs rounded-full bg-accent-mint-soft text-ink-primary">Akses Baca</span>
  </section>
  @endcan

  <!-- Row 3: Tabel Pembicara -->
  <section aria-labelledby="speakers-table-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <h2 id="speakers-table-heading" class="font-headline text-headline-md text-ink-primary flex items-center gap-sm">
        <i data-lucide="list-checks" class="w-5 h-5 text-ink-secondary" aria-hidden="true"></i>
        <span>Daftar Pembicara</span>
      </h2>
      <span id="speaker-count-label" class="font-body text-label-md text-ink-secondary tabular-nums">
        Menampilkan {{ $speakers->count() }} pembicara
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[720px]">
        <thead>
          <tr class="border-b border-border-subtle text-ink-secondary font-body text-label-md">
            <th class="py-md pr-base font-medium w-12">No</th>
            <th class="py-md px-base font-medium">Nama &amp; Kontak</th>
            <th class="py-md px-base font-medium">Topik Workshop</th>
            <th class="py-md px-base font-medium">Institusi &amp; Keahlian</th>
            <th class="py-md px-base font-medium">Portofolio</th>
            <th class="py-md pl-base font-medium text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="speakers-table-body" class="divide-y divide-border-subtle font-body text-body-md">
          @forelse ($speakers as $index => $speaker)
            <tr data-speaker-row
                data-search="{{ strtolower($speaker->nama . ' ' . $speaker->email . ' ' . $speaker->topik . ' ' . $speaker->institusi . ' ' . $speaker->keahlian) }}"
                class="hover:bg-canvas-bg/60 transition-colors">
              <td class="py-base pr-base tabular-nums text-ink-secondary">{{ $index + 1 }}</td>
              <td class="py-base px-base">
                <p class="font-headline text-headline-sm text-ink-primary">{{ $speaker->nama }}</p>
                <p class="font-body text-label-md text-ink-secondary">{{ $speaker->email }}</p>
                <p class="font-body text-label-md text-ink-secondary tabular-nums">{{ $speaker->no_hp }}</p>
              </td>
              <td class="py-base px-base font-body text-body-md text-ink-primary max-w-[240px]">
                {{ $speaker->topik }}
              </td>
              <td class="py-base px-base">
                <p class="font-body text-body-md text-ink-primary">{{ $speaker->institusi }}</p>
                <p class="font-body text-label-md text-ink-secondary">Bidang: {{ $speaker->keahlian ?? '-' }}</p>
              </td>
              <td class="py-base px-base">
                @if($speaker->portofolio)
                  <a href="{{ $speaker->portofolio }}" target="_blank" rel="noopener noreferrer" class="min-h-[36px] inline-flex items-center px-sm py-xs rounded-button bg-primary-soft text-primary font-body text-label-md hover:bg-primary hover:text-on-primary transition-colors">
                    Buka Tautan
                  </a>
                @else
                  <span class="font-body text-label-md text-ink-secondary">-</span>
                @endif
              </td>
              <td class="py-base pl-base text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-xs">
                  @can('update', $speaker)
                    <a href="{{ route('speakers.edit', $speaker) }}" class="min-h-[36px] inline-flex items-center px-sm py-xs rounded-button bg-accent-blue-soft text-ink-primary font-body text-label-md hover:bg-primary hover:text-on-primary transition-colors">
                      Edit
                    </a>
                  @endcan

                  @can('delete', $speaker)
                    <button type="button"
                      data-delete-btn
                      data-nama="{{ $speaker->nama }}"
                      data-delete-url="{{ route('speakers.destroy', $speaker) }}"
                      class="min-h-[36px] px-sm py-xs rounded-button bg-accent-amber-soft text-ink-primary font-body text-label-md hover:bg-ink-primary hover:text-ink-inverse transition-colors">
                      Hapus
                    </button>
                  @endcan

                  @cannot('update', $speaker)
                    <span class="font-body text-label-md text-ink-secondary italic">Hanya Lihat</span>
                  @endcannot
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-2xl text-center text-ink-secondary italic">Belum ada data pembicara.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Empty Search State -->
    <div id="speaker-empty-state" class="hidden mt-base p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center flex-col items-center justify-center gap-md">
      <p class="font-body text-body-md text-ink-secondary">Tidak ada pembicara yang cocok dengan pencarian Anda.</p>
      <button id="reset-speaker-search-btn" type="button" class="min-h-[44px] px-base py-sm rounded-button bg-primary text-on-primary font-headline text-label-md hover:bg-primary-dark transition-colors duration-state-change">
        Reset Pencarian
      </button>
    </div>
  </section>

</div>
@endsection

@push('modals')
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
      <form id="delete-speaker-form" method="POST" class="flex items-center justify-end gap-md">
        @csrf
        @method('DELETE')
        <button type="button" data-close-modal="delete-modal" class="min-h-[44px] px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
          Batal
        </button>
        <button type="submit" class="min-h-[44px] px-xl py-sm rounded-button bg-ink-primary text-ink-inverse font-headline text-body-md hover:bg-red-600 transition-colors">
          Ya, Hapus Pembicara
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
    const speakerRows = document.querySelectorAll('[data-speaker-row]');
    const emptyState = document.getElementById('speaker-empty-state');
    const countLabel = document.getElementById('speaker-count-label');
    const resetBtn = document.getElementById('reset-speaker-search-btn');
    const totalCount = speakerRows.length;

    function filterSpeakers(query) {
      const q = query.trim().toLowerCase();
      let visible = 0;
      speakerRows.forEach((row) => {
        const match = !q || (row.dataset.search || '').includes(q);
        row.classList.toggle('hidden', !match);
        if (match) visible++;
      });
      if (countLabel) {
        countLabel.textContent = `Menampilkan ${visible} dari ${totalCount} pembicara`;
      }
      if (emptyState && totalCount > 0) {
        emptyState.classList.toggle('hidden', visible > 0);
        emptyState.classList.toggle('flex', visible === 0);
      }
    }

    searchDesktop?.addEventListener('input', (e) => {
      if (searchMobile) searchMobile.value = e.target.value;
      filterSpeakers(e.target.value);
    });
    searchMobile?.addEventListener('input', (e) => {
      if (searchDesktop) searchDesktop.value = e.target.value;
      filterSpeakers(e.target.value);
    });
    resetBtn?.addEventListener('click', () => {
      if (searchDesktop) searchDesktop.value = '';
      if (searchMobile) searchMobile.value = '';
      filterSpeakers('');
    });

    // Modal helpers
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
    const deleteModalEl = document.getElementById('delete-modal');
    deleteModalEl?.addEventListener('click', (e) => {
      if (e.target === deleteModalEl) closeModalEl('delete-modal');
    });

    // Delete modal
    const deleteTitle = document.getElementById('delete-modal-title');
    const deleteText = document.getElementById('delete-modal-text');
    const deleteForm = document.getElementById('delete-speaker-form');

    document.querySelectorAll('[data-delete-btn]').forEach((btn) => {
      btn.addEventListener('click', () => {
        deleteTitle.textContent = `Hapus ${btn.dataset.nama}?`;
        deleteText.textContent = `Data pembicara "${btn.dataset.nama}" akan dihapus permanen dan tidak dapat dikembalikan.`;
        deleteForm.action = btn.dataset.deleteUrl;
        openModalEl('delete-modal');
      });
    });
  });
</script>
@endpush