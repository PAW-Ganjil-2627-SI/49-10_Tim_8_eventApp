@extends('layouts.public')

@section('title', 'Ubah Biodata Tiket — EventApp')

@section('content')
<section class="portal-panel" style="max-width:760px; margin:0 auto;">
    <a href="{{ route('tiket-saya.index') }}" class="portal-back">&larr; Kembali ke Tiket Saya</a>

    <div class="portal-header" style="margin-bottom:20px;">
        <div>
            <h1 class="section-heading">Ubah <span class="accent">Biodata.</span></h1>
            <p class="portal-subtitle">Perbarui informasi biodata peserta untuk pendaftaran #{{ $peserta->id }}.</p>
        </div>
        <span class="status-badge {{ strtolower($peserta->status_pembayaran ?? 'menunggu') }}">
            Status: {{ $peserta->status_pembayaran ?? 'Menunggu' }}
        </span>
    </div>

    <div class="portal-card">
        <div style="padding:14px 16px; border-radius:16px; background:var(--surface); border:1px solid var(--border); margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
            <div>
                <span style="font-size:12px; font-weight:700; color:var(--muted);">Kategori Tiket</span>
                <div style="font-family:Urbanist,sans-serif; font-size:18px; font-weight:800;">
                    {{ $peserta->ticket->tipe_tiket ?? 'Tiket Workshop' }}
                </div>
            </div>
            <strong style="font-family:Urbanist,sans-serif; font-size:18px; color:var(--blue);">
                Rp {{ number_format($peserta->ticket->harga ?? 0, 0, ',', '.') }}
            </strong>
        </div>

        <form action="{{ route('tiket-saya.update', $peserta) }}" method="POST" class="portal-form">
            @csrf
            @method('PUT')

            <div class="portal-field">
                <label for="nama_lengkap">Nama Lengkap Peserta</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $peserta->nama_lengkap) }}" required class="portal-input">
                @error('nama_lengkap')
                    <span class="portal-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="portal-form-row">
                <div class="portal-field">
                    <label for="email">Email Aktif</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $peserta->email) }}" required class="portal-input">
                    @error('email')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="portal-field">
                    <label for="no_hp">Nomor WhatsApp / HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $peserta->no_hp) }}" required class="portal-input">
                    @error('no_hp')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="portal-field">
                <label for="institusi">Asal Instansi / Universitas</label>
                <input type="text" id="institusi" name="institusi" value="{{ old('institusi', $peserta->institusi) }}" required class="portal-input">
                @error('institusi')
                    <span class="portal-error">{{ $message }}</span>
                @enderror
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:6px;">
                <a href="{{ route('tiket-saya.index') }}" class="button button-outline">Batal</a>
                <button type="submit" class="button">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</section>
@endsection
