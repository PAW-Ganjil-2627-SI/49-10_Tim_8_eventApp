@extends('layouts.public')

@section('title', 'Pesan Tiket Workshop — EventApp')

@section('content')
<section class="portal-panel">
    <a href="{{ route('landing') }}#tiket" class="portal-back">&larr; Kembali ke Kategori Tiket</a>

    <div class="portal-header">
        <div>
            <h1 class="section-heading">Pesan Tiket <span class="accent">Workshop.</span></h1>
            <p class="portal-subtitle">
                Lengkapi biodata pendaftaran Anda di bawah ini. Status awal pesanan otomatis tercatat sebagai <strong>Menunggu</strong> hingga dikonfirmasi Administrator.
            </p>
        </div>
        <a href="{{ route('tiket-saya.index') }}" class="button button-outline">Lihat Tiket Saya</a>
    </div>

    <div class="portal-grid-2">
        <div class="portal-card">
            <form action="{{ route('checkout.store') }}" method="POST" class="portal-form">
                @csrf

                <div class="portal-field">
                    <label for="id_tiket">Kategori Tiket Workshop</label>
                    <select name="id_tiket" id="id_tiket" required class="portal-input">
                        <option value="">-- Pilih Kategori Tiket --</option>
                        @foreach ($tickets as $ticket)
                            @php
                                $remaining = max(0, (int) $ticket->kuota - (int) ($ticket->pesertas_count ?? 0));
                                $isSelected = (string) old('id_tiket', $selectedTicketId) === (string) $ticket->id;
                            @endphp
                            <option
                                value="{{ $ticket->id }}"
                                data-name="{{ $ticket->tipe_tiket }}"
                                data-price="Rp {{ number_format($ticket->harga, 0, ',', '.') }}"
                                data-quota="{{ $remaining > 0 ? "Sisa {$remaining} / {$ticket->kuota} kursi" : 'Kuota Habis' }}"
                                data-benefit="{{ $ticket->benefit }}"
                                {{ $isSelected ? 'selected' : '' }}
                                {{ $remaining <= 0 ? 'disabled' : '' }}
                            >
                                {{ $ticket->tipe_tiket }} — Rp {{ number_format($ticket->harga, 0, ',', '.') }} ({{ $remaining > 0 ? "Sisa: {$remaining}" : 'Kuota Habis' }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_tiket')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="portal-field">
                    <label for="nama_lengkap">Nama Lengkap Peserta</label>
                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap', $user->nama ?? '') }}"
                        required
                        placeholder="Contoh: Budi Santoso"
                        class="portal-input"
                    >
                    @error('nama_lengkap')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="portal-form-row">
                    <div class="portal-field">
                        <label for="email">Email Aktif</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email ?? '') }}"
                            required
                            placeholder="nama@email.com"
                            class="portal-input"
                        >
                        @error('email')
                            <span class="portal-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="portal-field">
                        <label for="no_hp">Nomor WhatsApp / HP</label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            required
                            placeholder="081234567890"
                            class="portal-input"
                        >
                        @error('no_hp')
                            <span class="portal-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="portal-field">
                    <label for="institusi">Asal Instansi / Universitas / Perusahaan</label>
                    <input
                        type="text"
                        id="institusi"
                        name="institusi"
                        value="{{ old('institusi', $user->prodi ?? '') }}"
                        required
                        placeholder="Contoh: Telkom University Bandung"
                        class="portal-input"
                    >
                    @error('institusi')
                        <span class="portal-error">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:6px; flex-wrap:wrap;">
                    <a href="{{ route('landing') }}#tiket" class="button button-outline">Batal</a>
                    <button type="submit" class="button">
                        <span>Konfirmasi Pesanan Tiket</span>
                        <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
                    </button>
                </div>
            </form>
        </div>

        <aside class="portal-card portal-card-featured" aria-label="Ringkasan Tiket Dipilih">
            <span class="badge-pill" style="background:var(--lime); color:var(--ink);">Ringkasan Pesanan</span>
            <h2 id="summary-ticket-name" style="font-family:Urbanist,sans-serif; font-size:28px; font-weight:800; margin-top:14px;">Pilih Kategori Tiket</h2>
            <div id="summary-ticket-price" style="font-family:Urbanist,sans-serif; font-size:38px; font-weight:900; margin-top:8px;">Rp -</div>
            <p id="summary-ticket-quota" style="font-size:14px; color:#dcd8ff; margin-top:6px;">Pilih tiket dari daftar di samping untuk melihat sisa kuota.</p>

            <div style="margin-top:20px; padding-top:16px; border-top:1px solid rgba(255,255,255,0.2);">
                <p style="font-size:13px; font-weight:700; color:var(--lime); margin-bottom:8px;">Benefit Kategori</p>
                <p id="summary-ticket-benefit" style="font-size:14.5px; line-height:1.55; color:#f4f2ff;">
                    Termasuk akses sesi workshop dan e-sertifikat resmi EventApp.
                </p>
            </div>
        </aside>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const select = document.getElementById("id_tiket");
    const nameEl = document.getElementById("summary-ticket-name");
    const priceEl = document.getElementById("summary-ticket-price");
    const quotaEl = document.getElementById("summary-ticket-quota");
    const benefitEl = document.getElementById("summary-ticket-benefit");

    const syncSummary = () => {
        if (!select) return;
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) {
            if (nameEl) nameEl.textContent = "Pilih Kategori Tiket";
            if (priceEl) priceEl.textContent = "Rp -";
            if (quotaEl) quotaEl.textContent = "Pilih tiket dari daftar di samping untuk melihat sisa kuota.";
            if (benefitEl) benefitEl.textContent = "Termasuk akses sesi workshop dan e-sertifikat resmi EventApp.";
            return;
        }
        if (nameEl) nameEl.textContent = opt.dataset.name || opt.textContent;
        if (priceEl) priceEl.textContent = opt.dataset.price || "Rp -";
        if (quotaEl) quotaEl.textContent = opt.dataset.quota || "";
        if (benefitEl) benefitEl.textContent = opt.dataset.benefit || "-";
    };

    if (select) {
        select.addEventListener("change", syncSummary);
        syncSummary();
    }
});
</script>
@endsection
