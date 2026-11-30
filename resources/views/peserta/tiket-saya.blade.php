@extends('layouts.public')

@section('title', 'Tiket Saya — EventApp')

@section('content')
<section class="portal-panel">
    <a href="{{ route('landing') }}" class="portal-back">&larr; Kembali ke Beranda</a>

    <div class="portal-header">
        <div>
            <h1 class="section-heading">Tiket <span class="accent">Saya.</span></h1>
            <p class="portal-subtitle">
                Pantau riwayat pemesanan tiket workshop, status konfirmasi pembayaran, serta perbarui biodata kehadiran Anda.
            </p>
        </div>
        <a href="{{ route('checkout.create') }}" class="button">
            <span>+ Pesan Tiket Baru</span>
            <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
        </a>
    </div>

    @if ($pesertas->isEmpty())
        <div class="empty-state">
            <img src="{{ asset('assets/landing/eventapp-ticket.png') }}" alt="" loading="lazy" decoding="async">
            <h3>Belum ada tiket yang dipesan</h3>
            <p>Anda belum memiliki pendaftaran workshop aktif. Pilih kategori tiket dari katalog landing page untuk mulai mendaftar.</p>
            <a href="{{ route('landing') }}#tiket" class="button">
                <span>Jelajahi Kategori Tiket</span>
                <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
            </a>
        </div>
    @else
        <div class="portal-tickets-list">
            @foreach ($pesertas as $peserta)
                @php
                    $status = $peserta->status_pembayaran ?? 'Menunggu';
                    $statusClass = strtolower($status);
                @endphp
                <article class="portal-card">
                    <div class="ticket-top">
                        <div>
                            <span style="font-size:12px; font-weight:700; color:var(--muted);">Pendaftaran #{{ $peserta->id }}</span>
                            <h2 class="ticket-name" style="margin-top:2px;">{{ $peserta->ticket->tipe_tiket ?? 'Tiket Workshop' }}</h2>
                        </div>
                        <span class="status-badge {{ $statusClass }}">{{ $status }}</span>
                    </div>

                    <div class="ticket-price" style="font-size:28px; margin-top:10px; color:var(--blue);">
                        Rp {{ number_format($peserta->ticket->harga ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="portal-meta-list">
                        <div class="portal-meta-row">
                            <span>Nama Peserta</span>
                            <strong>{{ $peserta->nama_lengkap }}</strong>
                        </div>
                        <div class="portal-meta-row">
                            <span>Email</span>
                            <strong>{{ $peserta->email }}</strong>
                        </div>
                        <div class="portal-meta-row">
                            <span>No. HP / WhatsApp</span>
                            <strong>{{ $peserta->no_hp }}</strong>
                        </div>
                        <div class="portal-meta-row">
                            <span>Instansi / Kampus</span>
                            <strong>{{ $peserta->institusi }}</strong>
                        </div>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
                        <span style="font-size:12.5px; color:var(--muted);">
                            Dipesan {{ $peserta->created_at ? $peserta->created_at->format('d M Y') : '-' }}
                        </span>
                        <a href="{{ route('tiket-saya.edit', $peserta) }}" class="button button-outline">
                            <span>Ubah Biodata</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
