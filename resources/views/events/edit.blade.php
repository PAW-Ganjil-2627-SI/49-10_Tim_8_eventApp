@extends('layouts.eventapp')

@section('title', 'EventApp — Edit Data Event')
@section('page_title', 'Edit Event')

@section('content')
<div class="max-w-3xl w-full mx-auto">
  <section class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-surface">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <h2 class="font-headline text-headline-md text-ink-primary">Edit Data Event</h2>
      <a href="{{ route('events.index') }}" class="font-body text-label-md text-ink-secondary hover:text-primary">&larr; Kembali</a>
    </div>

    <form action="{{ route('events.update', $event) }}" method="POST" class="flex flex-col gap-base">
      @csrf
      @method('PUT')

      <div>
        <label for="judul_event" class="block font-body text-label-md text-ink-primary mb-xs">Judul Event / Workshop *</label>
        <input type="text" name="judul_event" id="judul_event" value="{{ old('judul_event', $event->judul_event) }}" required
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('judul_event') <p class="text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-base">
        <div>
          <label for="kategori" class="block font-body text-label-md text-ink-primary mb-xs">Kategori *</label>
          <select name="kategori" id="kategori" required
                  class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">
            <option value="Teknologi" {{ old('kategori', $event->kategori) == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
            <option value="Bisnis" {{ old('kategori', $event->kategori) == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
          </select>
        </div>
        <div>
          <label for="durasi_sesi" class="block font-body text-label-md text-ink-primary mb-xs">Durasi Sesi *</label>
          <input type="text" name="durasi_sesi" id="durasi_sesi" value="{{ old('durasi_sesi', $event->durasi_sesi) }}" required
                 class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">
        </div>
      </div>

      <div>
        <label for="deskripsi" class="block font-body text-label-md text-ink-primary mb-xs">Deskripsi Event *</label>
        <textarea name="deskripsi" id="deskripsi" rows="3" required
                  class="w-full px-md py-sm rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">{{ old('deskripsi', $event->deskripsi) }}</textarea>
      </div>

      <div>
        <label for="silabus" class="block font-body text-label-md text-ink-primary mb-xs">Silabus Materi *</label>
        <textarea name="silabus" id="silabus" rows="3" required
                  class="w-full px-md py-sm rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">{{ old('silabus', $event->silabus) }}</textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-base">
        <div>
          <label for="tanggal_mulai" class="block font-body text-label-md text-ink-primary mb-xs">Tanggal Pelaksanaan</label>
          <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                 value="{{ old('tanggal_mulai', $event->tanggal_mulai ? $event->tanggal_mulai->format('Y-m-d') : '') }}"
                 class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">
        </div>
        <div>
          <label for="lokasi" class="block font-body text-label-md text-ink-primary mb-xs">Lokasi Kegiatan</label>
          <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $event->lokasi) }}"
                 class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary focus:border-primary focus:ring-0">
        </div>
      </div>

      <div class="flex items-center justify-end gap-md pt-sm">
        <a href="{{ route('events.index') }}" class="min-h-[44px] inline-flex items-center px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg">
          Batal
        </a>
        <button type="submit" class="min-h-[44px] px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
          Perbarui Data Event
        </button>
      </div>
    </form>
  </section>
</div>
@endsection