@extends('layouts.eventapp')

@section('title', 'EventApp — Edit Peserta')
@section('page_title', 'Edit Peserta')
@section('page_title_icon')
  <i data-lucide="user-pen" class="w-5 h-5 text-primary" aria-hidden="true"></i>
@endsection

@section('content')
@php
  $inputClass = 'w-full min-h-[44px] px-base py-sm rounded-control bg-surface border border-border-subtle font-body text-body-md text-ink-primary placeholder:text-ink-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2';
  $labelClass = 'block font-headline text-label-md text-ink-primary mb-xs';
@endphp

<div class="max-w-3xl mx-auto">
  <section aria-labelledby="edit-heading" class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)]">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <div>
        <h2 id="edit-heading" class="font-headline text-headline-md text-ink-primary">Edit Biodata Peserta</h2>
        <p class="font-body text-label-md text-ink-secondary mt-xs">Perbarui data registrasi atas nama {{ $peserta->nama_lengkap }} (ID #{{ $peserta->id }}).</p>
      </div>
      <a href="{{ route('peserta.index') }}" class="min-h-[44px] inline-flex items-center gap-xs px-sm font-body text-label-md text-ink-secondary hover:text-primary transition-colors duration-state-change rounded-button focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
        <span>Kembali</span>
      </a>
    </div>

    <form action="{{ route('peserta.update', $peserta) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-base">
      @csrf
      @method('PUT')

      <div class="md:col-span-2">
        <label for="id_tiket" class="{{ $labelClass }}">Kategori Tiket &amp; Event *</label>
        <select name="id_tiket" id="id_tiket" required class="{{ $inputClass }}">
          @foreach($tickets as $ticket)
            @php $sisa = max(0, $ticket->kuota - ($ticket->pesertas_count ?? 0)); @endphp
            <option value="{{ $ticket->id }}" @selected(old('id_tiket', $peserta->id_tiket) == $ticket->id)>
              {{ $ticket->tipe_tiket }} — Rp {{ number_format($ticket->harga, 0, ',', '.') }} ({{ $sisa }} sisa)
            </option>
          @endforeach
        </select>
        @error('id_tiket')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div class="md:col-span-2">
        <label for="nama_lengkap" class="{{ $labelClass }}">Nama Lengkap *</label>
        <input type="text" name="nama_lengkap" id="nama_lengkap" required value="{{ old('nama_lengkap', $peserta->nama_lengkap) }}" class="{{ $inputClass }}">
        @error('nama_lengkap')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="email" class="{{ $labelClass }}">Alamat Email *</label>
        <input type="email" name="email" id="email" required value="{{ old('email', $peserta->email) }}" class="{{ $inputClass }}">
        @error('email')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="no_hp" class="{{ $labelClass }}">No. HP / WhatsApp *</label>
        <input type="text" name="no_hp" id="no_hp" required value="{{ old('no_hp', $peserta->no_hp) }}" class="{{ $inputClass }}">
        @error('no_hp')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="institusi" class="{{ $labelClass }}">Institusi / Perusahaan *</label>
        <input type="text" name="institusi" id="institusi" required value="{{ old('institusi', $peserta->institusi) }}" class="{{ $inputClass }}">
        @error('institusi')<p class="font-body text-label-md text-accent-amber mt-xs">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="status_pembayaran" class="{{ $labelClass }}">Status Pembayaran</label>
        <select name="status_pembayaran" id="status_pembayaran" class="{{ $inputClass }}">
          @foreach(['Menunggu', 'Lunas', 'Batal'] as $st)
            <option value="{{ $st }}" @selected(old('status_pembayaran', $peserta->status_pembayaran) === $st)>{{ $st }}</option>
          @endforeach
        </select>
      </div>

      <div class="md:col-span-2 flex items-center justify-end gap-md pt-sm">
        <a href="{{ route('peserta.index') }}" class="min-h-[44px] inline-flex items-center px-base py-sm rounded-button border border-border-subtle text-ink-secondary font-body text-body-md hover:bg-canvas-bg focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          Batal
        </a>
        <button type="submit" class="min-h-[44px] px-xl py-md rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark active:scale-[0.98] transition-colors duration-state-change ease-state-change shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary focus-visible:outline-offset-2">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </section>
</div>
@endsection
