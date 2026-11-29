@extends('layouts.eventapp')

@section('title', 'EventApp — Edit Kategori Tiket')
@section('page_title', 'Edit Tiket')

@section('content')
<div class="max-w-2xl mx-auto">
  <section class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-border-subtle">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <div>
        <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-xs">Modul C • Khusus Admin</span>
        <h2 class="font-headline text-headline-md text-ink-primary">Edit Data Tiket: {{ $ticket->tipe_tiket }}</h2>
      </div>
      <a href="{{ route('tickets.index') }}" class="min-h-[40px] inline-flex items-center px-md py-xs rounded-button border border-border-subtle text-ink-secondary font-body text-label-md hover:bg-canvas-bg">
        &larr; Kembali
      </a>
    </div>

    <form action="{{ route('tickets.update', $ticket) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-base">
      @csrf
      @method('PUT')

      <div>
        <label for="tipe_tiket" class="block font-body text-label-md text-ink-primary mb-xs">Tipe Tiket *</label>
        <input id="tipe_tiket" name="tipe_tiket" type="text" list="tipe-tiket-presets" value="{{ old('tipe_tiket', $ticket->tipe_tiket) }}" required class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">
        <datalist id="tipe-tiket-presets">
          <option value="Early Bird">
          <option value="Regular">
          <option value="VIP">
        </datalist>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-base">
        <div>
          <label for="harga" class="block font-body text-label-md text-ink-primary mb-xs">Harga (Rp) *</label>
          <input id="harga" name="harga" type="number" min="0" value="{{ old('harga', $ticket->harga) }}" required class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary tabular-nums focus:border-primary focus:ring-0">
        </div>

        <div>
          <label for="kuota" class="block font-body text-label-md text-ink-primary mb-xs">Kuota Kursi *</label>
          <input id="kuota" name="kuota" type="number" min="1" value="{{ old('kuota', $ticket->kuota) }}" required class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary tabular-nums focus:border-primary focus:ring-0">
        </div>
      </div>

      <div>
        <label for="benefit" class="block font-body text-label-md text-ink-primary mb-xs">Benefit / Fasilitas *</label>
        <textarea id="benefit" name="benefit" rows="3" required class="w-full px-md py-sm rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">{{ old('benefit', $ticket->benefit) }}</textarea>
      </div>

      <div>
        <label for="gambar" class="block font-body text-label-md text-ink-primary mb-xs">Poster / Foto Tiket (Opsional)</label>
        @if ($ticket->gambar)
          <div class="mb-sm">
            <img src="{{ asset('storage/' . $ticket->gambar) }}" alt="Foto Tiket {{ $ticket->tipe_tiket }}" class="w-40 h-24 object-cover rounded-control border border-border-subtle">
          </div>
        @endif
        <input id="gambar" name="gambar" type="file" accept="image/*" class="w-full h-11 px-sm py-2 rounded-control bg-canvas-bg border border-border-subtle font-body text-label-md text-ink-secondary file:mr-sm file:py-xs file:px-sm file:rounded-button file:border-0 file:bg-primary-soft file:text-primary file:font-headline file:text-label-sm cursor-pointer">
        <p class="font-body text-label-md text-ink-secondary mt-xs">Kosongkan jika tidak ingin mengganti gambar.</p>
      </div>

      <div class="flex items-center justify-end gap-md pt-sm">
        <a href="{{ route('tickets.index') }}" class="min-h-[44px] inline-flex items-center px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
          Batal
        </a>
        <button type="submit" class="min-h-[44px] px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </section>
</div>
@endsection
