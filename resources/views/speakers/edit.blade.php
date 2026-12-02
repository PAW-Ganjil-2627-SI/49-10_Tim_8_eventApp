@extends('layouts.eventapp')

@section('title', 'EventApp — Edit Pembicara')
@section('page_title', 'Pembicara & Narasumber')

@section('content')
<div class="flex flex-col gap-lg max-w-3xl mx-auto w-full">

  <section aria-labelledby="edit-speaker-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-border-subtle">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <div>
        <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-sm">Edit Data Pembicara</span>
        <h2 id="edit-speaker-heading" class="font-headline text-headline-md text-ink-primary">{{ $speaker->nama }}</h2>
      </div>
      <a href="{{ route('speakers.index') }}" class="min-h-[44px] inline-flex items-center gap-xs px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-label-md hover:bg-canvas-bg transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
        <span>Kembali</span>
      </a>
    </div>

    <form action="{{ route('speakers.update', $speaker) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-base">
      @csrf
      @method('PUT')

      <div class="md:col-span-2">
        <label for="nama" class="block font-body text-label-md text-ink-primary mb-xs">Nama Lengkap &amp; Gelar *</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $speaker->nama) }}" required
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('nama') <p class="font-body text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="email" class="block font-body text-label-md text-ink-primary mb-xs">Alamat Email *</label>
        <input id="email" name="email" type="email" value="{{ old('email', $speaker->email) }}" required
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('email') <p class="font-body text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="no_hp" class="block font-body text-label-md text-ink-primary mb-xs">Nomor Kontak / WhatsApp *</label>
        <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $speaker->no_hp) }}" required
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary tabular-nums placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('no_hp') <p class="font-body text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div class="md:col-span-2">
        <label for="topik" class="block font-body text-label-md text-ink-primary mb-xs">Topik Presentasi Workshop *</label>
        <input id="topik" name="topik" type="text" value="{{ old('topik', $speaker->topik) }}" required
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('topik') <p class="font-body text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="institusi" class="block font-body text-label-md text-ink-primary mb-xs">Institusi / Perusahaan Asal *</label>
        <input id="institusi" name="institusi" type="text" value="{{ old('institusi', $speaker->institusi) }}" required
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('institusi') <p class="font-body text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="keahlian" class="block font-body text-label-md text-ink-primary mb-xs">Bidang Keahlian</label>
        <input id="keahlian" name="keahlian" type="text" value="{{ old('keahlian', $speaker->keahlian) }}"
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('keahlian') <p class="font-body text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div class="md:col-span-2">
        <label for="portofolio" class="block font-body text-label-md text-ink-primary mb-xs">Tautan Portofolio / LinkedIn (Opsional)</label>
        <input id="portofolio" name="portofolio" type="url" value="{{ old('portofolio', $speaker->portofolio) }}"
               class="w-full h-11 px-md rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus:border-primary focus:ring-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        @error('portofolio') <p class="font-body text-label-md text-red-600 mt-xs">{{ $message }}</p> @enderror
      </div>

      <div class="md:col-span-2 flex items-center justify-end gap-md pt-sm">
        <a href="{{ route('speakers.index') }}" class="min-h-[44px] inline-flex items-center px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg transition-colors">
          Batal
        </a>
        <button type="submit" class="min-h-[44px] px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          Perbarui Data Pembicara
        </button>
      </div>
    </form>
  </section>

</div>
@endsection