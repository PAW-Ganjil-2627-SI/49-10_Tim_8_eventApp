<section class="panel" id="tiket" aria-labelledby="tickets-title">
    <div class="section-header-split">
        <div>
            <h2 id="tickets-title" class="section-heading">
                Kategori tiket
                <span class="accent">sesuai kebutuhan.</span>
            </h2>
        </div>
        <p class="section-lead">
            Pilih kategori tiket terbaik untuk mengamankan kursi Anda. @guest Anda akan diarahkan login sebelum mengisi formulir pendaftaran. @else Langsung lanjutkan ke formulir pemesanan peserta. @endguest
        </p>
    </div>

    @if ($tickets->isEmpty())
        <div class="empty-state">
            <img src="{{ asset('assets/landing/eventapp-ticket.png') }}" alt="" loading="lazy" decoding="async">
            <h3>Kategori tiket belum tersedia</h3>
            <p>Administrator dapat menambahkan kategori tiket beserta kuota dan benefit melalui dashboard admin.</p>
        </div>
    @else
        <div class="ticket-grid">
            @foreach ($tickets as $index => $ticket)
                @php
                    $isFeatured = strcasecmp($ticket->tipe_tiket, 'Regular') === 0 || ($tickets->count() >= 3 && $index === 1);
                    $remainingQuota = max(0, (int) $ticket->kuota - (int) ($ticket->pesertas_count ?? 0));
                    $benefits = collect(preg_split('/[\r\n,]+/', (string) $ticket->benefit))
                        ->map(fn ($item) => trim($item))
                        ->filter()
                        ->values();
                @endphp
                <article class="ticket-card {{ $isFeatured ? 'is-featured' : '' }}" style="--reveal-delay: {{ ($index % 3) * 60 }}ms;">
                    @if ($ticket->gambar)
                        <div class="ticket-poster">
                            <img
                                src="{{ route('tickets.poster', $ticket) }}"
                                alt="Poster {{ $ticket->tipe_tiket }}"
                                loading="lazy"
                            >
                        </div>
                    @endif

                    <div class="ticket-top">
                        <h3 class="ticket-name">{{ $ticket->tipe_tiket }}</h3>
                        <span class="ticket-quota">Sisa {{ $remainingQuota }} / {{ $ticket->kuota }}</span>
                    </div>

                    <div>
                        <div class="ticket-price">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</div>
                        <p class="ticket-sub">Per peserta · Termasuk akses penuh sesi</p>
                    </div>

                    <ul class="ticket-benefits">
                        @forelse ($benefits as $benefit)
                            <li>
                                <span class="ticket-check" aria-hidden="true">&#10003;</span>
                                <span>{{ $benefit }}</span>
                            </li>
                        @empty
                            <li>
                                <span class="ticket-check" aria-hidden="true">&#10003;</span>
                                <span>Akses workshop &amp; e-sertifikat resmi</span>
                            </li>
                        @endforelse
                    </ul>

                    @if ($remainingQuota > 0)
                        <a
                            href="{{ route('checkout.create', ['id_tiket' => $ticket->id]) }}"
                            class="button ticket-cta"
                        >
                            <span>@guest Pesan Tiket (Login) @else Pesan Tiket @endguest</span>
                            <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
                        </a>
                    @else
                        <button type="button" disabled class="button ticket-cta" style="opacity:0.55; cursor:not-allowed;">
                            <span>Kuota Habis</span>
                        </button>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
