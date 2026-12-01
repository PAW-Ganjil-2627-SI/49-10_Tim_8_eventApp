@extends('layouts.eventapp')

@section('title', 'EventApp — Peserta & Biodata')
@section('page_title', 'Peserta & Biodata')
@section('page_title_icon')
  <i data-lucide="users" class="w-5 h-5 text-primary" aria-hidden="true"></i>
@endsection
@section('has_search', true)
@section('search_placeholder', 'Cari nama, email, institusi...')

@section('content')
@php
  $total    = $pesertas->count();
  $lunas    = $pesertas->where('status_pembayaran', 'Lunas')->count();
  $menunggu = $pesertas->where('status_pembayaran', 'Menunggu')->count();
  $batal    = $pesertas->where('status_pembayaran', 'Batal')->count();

  $inputClass = 'w-full min-h-[44px] px-base py-sm rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2';
  $labelClass = 'block font-headline text-label-md text-ink-primary mb-xs';
@endphp

<div class="flex flex-col gap-lg">

  {{-- Flash message --}}
  @if(session('success'))
    <div role="status" class="rounded-inner bg-accent-mint-soft px-xl py-md font-body text-label-md text-ink-primary flex items-center gap-sm">
      <i data-lucide="check-circle-2" class="w-4 h-4 text-accent-mint shrink-0" aria-hidden="true"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif
  @if($errors->any())
    <div role="alert" class="rounded-inner bg-accent-amber-soft px-xl py-md font-body text-label-md text-ink-primary flex items-center gap-sm">
      <i data-lucide="alert-triangle" class="w-4 h-4 text-accent-amber shrink-0" aria-hidden="true"></i>
      <span>Pendaftaran gagal disimpan. Periksa kembali isian form di bawah.</span>
    </div>
  @endif

  {{-- Row 1: Statistik --}}
  <section aria-label="Ringkasan Statistik Peserta" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
    <div class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $total }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Total Peserta</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-blue-soft text-accent-blue flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="users" class="w-5 h-5"></i>
      </div>
    </div>

    <div class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $lunas }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Pembayaran Lunas</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-mint-soft text-accent-mint flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="badge-check" class="w-5 h-5"></i>
      </div>
    </div>

    <div class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $menunggu }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Menunggu Verifikasi</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-accent-amber-soft text-accent-amber flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="clock" class="w-5 h-5"></i>
      </div>
    </div>

    <div class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] flex items-center justify-between gap-base">
      <div>
        <p class="font-headline text-kpi-display text-ink-primary tabular-nums">{{ $batal }}</p>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Dibatalkan</p>
      </div>
      <div class="w-12 h-12 teardrop-badge bg-surface-muted text-ink-secondary flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="x-circle" class="w-5 h-5"></i>
      </div>
    </div>
  </section>

  {{-- Row 2: Form Tambah Peserta (Create) --}}
  <section aria-labelledby="create-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <h2 id="create-heading" class="font-headline text-headline-md text-ink-primary">Daftarkan Peserta Baru</h2>
    </div>

    <form action="{{ route('peserta.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-base items-end">
      @csrf

      <div>
        <label for="id_tiket" class="{{ $labelClass }}">Kategori Tiket &amp; Event *</label>
        <select name="id_tiket" id="id_tiket" required class="{{ $inputClass }}">
          <option value="">-- Pilih Tiket --</option>
          @foreach($tickets as $ticket)
            @php $sisa = max(0, $ticket->kuota - ($ticket->pesertas_count ?? 0)); @endphp
            <option value="{{ $ticket->id }}" @selected(old('id_tiket', request('id_tiket')) == $ticket->id)>
              {{ $ticket->tipe_tiket }} — Rp {{ number_format($ticket->harga, 0, ',', '.') }} ({{ $sisa }} sisa)
            </option>
          @endforeach
        </select>
        @error('id_tiket')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="nama_lengkap" class="{{ $labelClass }}">Nama Lengkap *</label>
        <input type="text" name="nama_lengkap" id="nama_lengkap" required value="{{ old('nama_lengkap') }}" placeholder="cth. Nadia Kusuma" class="{{ $inputClass }}">
        @error('nama_lengkap')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="email" class="{{ $labelClass }}">Alamat Email *</label>
        <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="nadia@institusi.ac.id" class="{{ $inputClass }}">
        @error('email')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="no_hp" class="{{ $labelClass }}">No. HP / WhatsApp *</label>
        <input type="text" name="no_hp" id="no_hp" required value="{{ old('no_hp') }}" placeholder="cth. 0812-3456-7890" class="{{ $inputClass }}">
        @error('no_hp')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div class="md:col-span-2">
        <label for="institusi" class="{{ $labelClass }}">Institusi / Perusahaan *</label>
        <input type="text" name="institusi" id="institusi" required value="{{ old('institusi') }}" placeholder="cth. Telkom University / Studio / PT" class="{{ $inputClass }}">
        @error('institusi')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="status_pembayaran" class="{{ $labelClass }}">Status Pembayaran</label>
        <select name="status_pembayaran" id="status_pembayaran" class="{{ $inputClass }}">
          @foreach(['Menunggu', 'Lunas', 'Batal'] as $st)
            <option value="{{ $st }}" @selected(old('status_pembayaran', 'Menunggu') === $st)>{{ $st }}</option>
          @endforeach
        </select>
      </div>

      <button type="submit" class="w-full min-h-[44px] px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change ease-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] flex items-center justify-center gap-xs focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        <span>+ Tambah Peserta</span>
      </button>
    </form>
  </section>

  {{-- Row 3: Daftar Peserta (Read / Update / Delete) --}}
  <section aria-labelledby="list-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <h2 id="list-heading" class="font-headline text-headline-md text-ink-primary flex items-center gap-sm">
        <i data-lucide="list-checks" class="w-5 h-5 text-ink-secondary" aria-hidden="true"></i>
        <span>Daftar Peserta Terdaftar</span>
      </h2>
      <p id="list-count" class="font-body text-label-md text-ink-secondary tabular-nums">Menampilkan {{ $total }} peserta</p>
    </div>

    {{-- Filter status --}}
    <div id="filter-tabs" class="flex flex-wrap gap-sm mb-lg" role="tablist" aria-label="Filter status pembayaran">
      @foreach(['Semua' => 'all', 'Lunas' => 'Lunas', 'Menunggu' => 'Menunggu', 'Batal' => 'Batal'] as $label => $key)
        <button type="button" role="tab" data-filter="{{ $key }}" aria-selected="{{ $key === 'all' ? 'true' : 'false' }}"
          class="filter-btn min-h-[44px] px-base py-xs rounded-button font-headline text-label-md transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2 {{ $key === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-muted text-ink-secondary hover:bg-primary-soft hover:text-primary' }}">
          {{ $label }}
        </button>
      @endforeach
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left">
        <thead>
          <tr class="border-b border-border-subtle">
            <th class="py-md pr-base font-body text-label-md text-ink-secondary font-normal">Peserta</th>
            <th class="py-md pr-base font-body text-label-md text-ink-secondary font-normal">Tiket &amp; Event</th>
            <th class="py-md pr-base font-body text-label-md text-ink-secondary font-normal">Kontak &amp; Institusi</th>
            <th class="py-md pr-base font-body text-label-md text-ink-secondary font-normal">Status</th>
            <th class="py-md font-body text-label-md text-ink-secondary font-normal text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pesertas as $peserta)
            @php
              $initials  = collect(explode(' ', trim($peserta->nama_lengkap)))->filter()->take(2)
                            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
              $detail = [
                'nama'     => $peserta->nama_lengkap,
                'email'    => $peserta->email,
                'no_hp'    => $peserta->no_hp,
                'institusi'=> $peserta->institusi,
                'tiket'    => $peserta->ticket ? $peserta->ticket->tipe_tiket . ' (Rp ' . number_format($peserta->ticket->harga, 0, ',', '.') . ')' : 'Tiket tidak ditemukan',
                'status'   => $peserta->status_pembayaran,
                'dibuat'   => optional($peserta->created_at)->format('d M Y, H:i') ?? '-',
                'id'       => $peserta->id,
                'edit_url' => route('peserta.edit', $peserta),
              ];
            @endphp
            <tr class="peserta-row border-b border-border-subtle hover:bg-canvas-bg/60 transition-colors"
                data-status="{{ $peserta->status_pembayaran }}"
                data-search="{{ strtolower($peserta->nama_lengkap . ' ' . $peserta->email . ' ' . $peserta->institusi . ' ' . $peserta->no_hp . ' ' . optional($peserta->ticket)->tipe_tiket) }}">
              <td class="py-md pr-base">
                <div class="flex items-center gap-md">
                  <span class="w-11 h-11 rounded-full bg-primary-soft text-primary font-headline text-label-md flex items-center justify-center shrink-0" aria-hidden="true">{{ $initials }}</span>
                  <div class="min-w-0">
                    <p class="font-headline text-body-md text-ink-primary truncate">{{ $peserta->nama_lengkap }}</p>
                    <p class="font-body text-label-md text-ink-secondary truncate">{{ $peserta->email }}</p>
                  </div>
                </div>
              </td>
              <td class="py-md pr-base">
                @if($peserta->ticket)
                  <p class="font-headline text-body-md text-ink-primary">
                    {{ $peserta->ticket->tipe_tiket }}
                    <span class="font-body text-primary tabular-nums">(Rp {{ number_format($peserta->ticket->harga, 0, ',', '.') }})</span>
                  </p>
                @else
                  <span class="font-body text-label-md text-ink-secondary italic">Tiket tidak ditemukan</span>
                @endif
              </td>
              <td class="py-md pr-base">
                <p class="font-headline text-body-md text-ink-primary tabular-nums">{{ $peserta->no_hp }}</p>
                <p class="font-body text-label-md text-ink-secondary">{{ $peserta->institusi }}</p>
              </td>
              <td class="py-md pr-base">
                @if($peserta->status_pembayaran === 'Lunas')
                  <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-accent-mint-soft text-ink-primary">Lunas</span>
                @elseif($peserta->status_pembayaran === 'Menunggu')
                  <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-accent-amber-soft text-ink-primary">Menunggu</span>
                @else
                  <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-surface-muted text-ink-secondary">Batal</span>
                @endif
              </td>
              <td class="py-md">
                <div class="flex items-center justify-end gap-sm whitespace-nowrap">
                  <button type="button" data-detail="{{ json_encode($detail) }}"
                    class="detail-btn min-h-[44px] px-md rounded-control bg-canvas-bg text-ink-primary font-body text-label-md hover:bg-surface-muted transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
                    Detail
                  </button>
                  @can('update', $peserta)
                    <a href="{{ route('peserta.edit', $peserta) }}"
                       class="min-h-[44px] inline-flex items-center px-md rounded-control bg-accent-blue-soft text-accent-blue font-body text-label-md hover:opacity-80 transition-opacity focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
                      Edit
                    </a>
                  @endcan
                  @can('delete', $peserta)
                    <form action="{{ route('peserta.destroy', $peserta) }}" method="POST" class="inline"
                          onsubmit="return confirm('Yakin ingin menghapus data peserta {{ addslashes($peserta->nama_lengkap) }}?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                        class="min-h-[44px] px-md rounded-control bg-accent-amber-soft text-ink-primary font-body text-label-md hover:opacity-80 transition-opacity focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
                        Hapus
                      </button>
                    </form>
                  @endcan
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- Empty state: belum ada data --}}
    @if($pesertas->isEmpty())
      <div class="p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center">
        <p class="font-body text-body-md text-ink-secondary">Belum ada data peserta terdaftar.</p>
      </div>
    @endif

    {{-- Empty state: hasil filter / pencarian kosong --}}
    <div id="search-empty-state" class="hidden mt-base p-xl rounded-inner border border-dashed border-border-dashed bg-canvas-bg text-center flex-col items-center justify-center gap-md">
      <p class="font-body text-body-md text-ink-secondary">Tidak ada peserta yang cocok dengan filter atau pencarian Anda.</p>
      <button id="reset-search-btn" type="button" class="min-h-[44px] px-base py-sm rounded-button bg-primary text-on-primary font-headline text-label-md hover:bg-primary-dark transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        Reset Pencarian
      </button>
    </div>
  </section>

</div>
@endsection

@push('modals')
  <!-- Modal Detail Peserta -->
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
          Edit Data
        </a>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // 1. Filter status + pencarian (memakai kolom pencarian di topbar)
    const rows = document.querySelectorAll('.peserta-row');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchDesktop = document.getElementById('global-search-input');
    const searchMobile = document.getElementById('global-search-input-mobile');
    const emptyState = document.getElementById('search-empty-state');
    const resetBtn = document.getElementById('reset-search-btn');
    const countEl = document.getElementById('list-count');
    let activeFilter = 'all';
    let query = '';

    function applyFilters() {
      const q = query.trim().toLowerCase();
      let visible = 0;
      rows.forEach((row) => {
        const okStatus = activeFilter === 'all' || row.dataset.status === activeFilter;
        const okSearch = !q || (row.dataset.search || '').includes(q);
        const show = okStatus && okSearch;
        row.classList.toggle('hidden', !show);
        if (show) visible++;
      });
      if (countEl) countEl.textContent = `Menampilkan ${visible} peserta`;
      if (emptyState) {
        const showEmpty = rows.length > 0 && visible === 0;
        emptyState.classList.toggle('hidden', !showEmpty);
        emptyState.classList.toggle('flex', showEmpty);
      }
    }

    filterBtns.forEach((btn) => btn.addEventListener('click', () => {
      activeFilter = btn.dataset.filter;
      filterBtns.forEach((b) => {
        const on = b === btn;
        b.setAttribute('aria-selected', on ? 'true' : 'false');
        b.classList.toggle('bg-primary', on);
        b.classList.toggle('text-on-primary', on);
        b.classList.toggle('bg-surface-muted', !on);
        b.classList.toggle('text-ink-secondary', !on);
      });
      applyFilters();
    }));

    searchDesktop?.addEventListener('input', (e) => {
      query = e.target.value;
      if (searchMobile) searchMobile.value = query;
      applyFilters();
    });
    searchMobile?.addEventListener('input', (e) => {
      query = e.target.value;
      if (searchDesktop) searchDesktop.value = query;
      applyFilters();
    });
    resetBtn?.addEventListener('click', () => {
      query = '';
      if (searchDesktop) searchDesktop.value = '';
      if (searchMobile) searchMobile.value = '';
      document.querySelector('.filter-btn[data-filter="all"]')?.click();
      applyFilters();
    });

    // 2. Modal Detail Peserta
    const modal = document.getElementById('app-modal');
    const modalEyebrow = document.getElementById('modal-eyebrow');
    const modalTitle = document.getElementById('modal-title');
    const modalBody = document.getElementById('modal-body');
    const modalPrimaryBtn = document.getElementById('modal-primary-btn');

    function openModal(d) {
      modalEyebrow.textContent = 'Modul D: Peserta & Biodata';
      modalTitle.textContent = d.nama;
      modalBody.innerHTML = '';
      [
        ['ID Registrasi:', '#' + d.id],
        ['Email:', d.email],
        ['No. HP:', d.no_hp],
        ['Institusi:', d.institusi],
        ['Tiket:', d.tiket],
        ['Status Pembayaran:', d.status],
        ['Terdaftar:', d.dibuat],
      ].forEach(([label, val]) => {
        const p = document.createElement('p');
        const strong = document.createElement('strong');
        strong.textContent = label + ' ';
        p.appendChild(strong);
        p.appendChild(document.createTextNode(val));
        modalBody.appendChild(p);
      });
      modalPrimaryBtn.href = d.edit_url;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
    function closeModal() {
      modal?.classList.add('hidden');
      modal?.classList.remove('flex');
    }

    document.querySelectorAll('.detail-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        try { openModal(JSON.parse(btn.dataset.detail)); } catch (e) { console.error(e); }
      });
    });
    document.getElementById('modal-close-btn')?.addEventListener('click', closeModal);
    document.getElementById('modal-secondary-btn')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
  });
</script>
@endpush