@extends('layouts.eventapp')

@section('title', 'EventApp — Detail Tiket ' . $ticket->tipe_tiket)
@section('page_title', 'Detail Tiket')

@section('content')
<div class="max-w-2xl mx-auto">
  <section class="bg-surface rounded-outer p-xl shadow-[0_10px_30px_-10px_rgba(17,19,34,0.05)] border border-border-subtle">
    <div class="flex items-center justify-between gap-base mb-lg flex-wrap">
      <div>
        <span class="font-headline text-label-sm px-sm py-xs rounded-full bg-primary-soft text-primary inline-block mb-xs">Modul C • Tiket &amp; Kategori</span>
        <h2 class="font-headline text-headline-md text-ink-primary">{{ $ticket->tipe_tiket }}</h2>
      </div>
      <a href="{{ route('tickets.index') }}" class="min-h-[40px] inline-flex items-center px-md py-xs rounded-button border border-border-subtle text-ink-secondary font-body text-label-md hover:bg-canvas-bg">
        &larr; Kembali
      </a>
    </div>

    @if ($ticket->gambar)
      <div class="mb-lg rounded-inner overflow-hidden border border-border-subtle">
        <img src="{{ asset('storage/' . $ticket->gambar) }}" alt="{{ $ticket->tipe_tiket }}" class="w-full max-h-64 object-cover">
      </div>
    @endif

    <div class="flex flex-col divide-y divide-border-subtle text-body-md">
      <div class="py-md flex justify-between gap-base">
        <span class="text-ink-secondary">Tipe Tiket</span>
        <span class="font-headline text-ink-primary">{{ $ticket->tipe_tiket }}</span>
      </div>
      <div class="py-md flex justify-between gap-base">
        <span class="text-ink-secondary">Harga</span>
        <span class="font-headline text-primary tabular-nums">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</span>
      </div>
      <div class="py-md flex justify-between gap-base">
        <span class="text-ink-secondary">Kuota Kursi</span>
        <span class="font-headline text-ink-primary tabular-nums">{{ $ticket->kuota }} Kursi</span>
      </div>
      <div class="py-md">
        <span class="text-ink-secondary block mb-xs">Benefit / Fasilitas</span>
        <p class="text-ink-primary whitespace-pre-line">{{ $ticket->benefit }}</p>
      </div>
    </div>

    <div class="mt-xl flex items-center justify-end gap-md">
      @can('update', $ticket)
        <a href="{{ route('tickets.edit', $ticket) }}" class="min-h-[44px] inline-flex items-center px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
          Edit Tiket
        </a>
      @endcan
      @if(Auth::user()->isPeserta())
        <a href="{{ route('peserta.create', ['id_tiket' => $ticket->id]) }}" class="min-h-[44px] inline-flex items-center px-xl py-sm rounded-button bg-primary text-on-primary font-headline text-body-md hover:bg-primary-dark transition-colors shadow-[0_10px_22px_-6px_rgba(111,38,252,0.38)]">
          Pesan Tiket Ini
        </a>
      @endif
    </div>
  </section>
</div>
@endsection
