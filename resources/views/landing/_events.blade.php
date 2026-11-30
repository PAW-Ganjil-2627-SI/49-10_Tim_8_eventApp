@php
    $fallbackCovers = [
        'assets/landing/events/creative-playground-640.webp',
        'assets/landing/events/nightfall-640.webp',
        'assets/landing/events/ruang-suara-640.webp',
        'assets/landing/events/sunset-sessions-640.webp',
        'assets/landing/events/tawa-tengah-kota-640.webp',
        'assets/landing/events/weekend-escape-640.webp',
    ];
@endphp

<section class="panel events-panel" id="event" aria-labelledby="events-title">
    <div class="event-toolbar">
        <div class="event-toolbar-title">
            <img
                class="event-toolbar-art"
                src="{{ asset('assets/landing/eventapp-calendar.png') }}"
                alt=""
                aria-hidden="true"
                loading="lazy"
                decoding="async"
            >
            <h2 id="events-title" class="section-heading">
                <span class="event-heading-line"><span class="event-heading-text">Agenda event</span></span>
                <span class="event-heading-line event-heading-blue"><span class="event-heading-text accent">dan workshop</span></span>
            </h2>
        </div>

        <div class="event-controls">
            <label class="search-row" for="event-search">
                <svg class="icon" aria-hidden="true"><use href="#icon-search" /></svg>
                <input
                    id="event-search"
                    type="search"
                    placeholder="Cari judul workshop, topik, atau lokasi..."
                    autocomplete="off"
                >
            </label>
        </div>

        <div class="filters-row">
            <div class="filters" id="event-filters" role="group" aria-label="Filter kategori event">
                <span class="filter-indicator" aria-hidden="true"></span>
                <button type="button" class="selected" data-category-filter="all" aria-pressed="true">Semua</button>
                @foreach ($categories as $category)
                    <button type="button" data-category-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                @endforeach
            </div>
            <span class="events-counter" id="events-counter">Menampilkan {{ $events->count() }} agenda</span>
        </div>
    </div>

    <div class="event-grid" id="events-grid">
        @foreach ($events as $index => $event)
            @php
                $coverPath = $fallbackCovers[$index % count($fallbackCovers)];
                $dateLabel = $event->tanggal_mulai
                    ? $event->tanggal_mulai->translatedFormat('d M Y')
                    : 'Jadwal menyusul';
                $locationLabel = $event->lokasi ?: 'Lokasi menyusul';
                $isTech = strcasecmp($event->kategori, 'Teknologi') === 0;
            @endphp
            <article
                class="event-card"
                data-event-card
                style="--event-delay: {{ ($index % 3) * 55 }}ms;"
                data-title="{{ \Illuminate\Support\Str::lower($event->judul_event . ' ' . $event->deskripsi . ' ' . $locationLabel) }}"
                data-category="{{ $event->kategori }}"
                data-modal-title="{{ $event->judul_event }}"
                data-modal-category="{{ $event->kategori }}"
                data-modal-duration="{{ $event->durasi_sesi }}"
                data-modal-date="{{ $dateLabel }}"
                data-modal-location="{{ $locationLabel }}"
                data-modal-description="{{ $event->deskripsi }}"
                data-modal-syllabus="{{ $event->silabus }}"
            >
                <div class="event-photo">
                    <img
                        src="{{ asset($coverPath) }}"
                        alt="{{ $event->judul_event }}"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

                <div class="event-badges">
                    <span class="badge-pill {{ $isTech ? 'badge-tech' : 'badge-biz' }}">{{ $event->kategori }}</span>
                    <span class="badge-pill badge-duration">
                        <svg class="icon" style="width:13px;height:13px;" aria-hidden="true"><use href="#icon-clock" /></svg>
                        {{ $event->durasi_sesi }}
                    </span>
                </div>

                <div class="event-info">
                    <h3>{{ $event->judul_event }}</h3>
                    <p class="event-desc">{{ $event->deskripsi }}</p>

                    <div class="event-meta">
                        <span>
                            <svg class="icon" style="width:14px;height:14px;" aria-hidden="true"><use href="#icon-pin" /></svg>
                            {{ \Illuminate\Support\Str::limit($locationLabel, 24) }}
                        </span>
                        <span>
                            <svg class="icon" style="width:14px;height:14px;" aria-hidden="true"><use href="#icon-calendar" /></svg>
                            {{ $dateLabel }}
                        </span>
                    </div>

                    <div class="event-footer">
                        <button type="button" class="button event-detail-btn" data-open-event-modal>
                            <span>Lihat Silabus</span>
                            <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
                        </button>
                        <a href="#tiket" class="event-link-arrow" aria-label="Pilih tiket untuk {{ $event->judul_event }}">
                            <span>Pilih Tiket</span>
                            <svg class="icon" style="width:16px;height:16px;" aria-hidden="true"><use href="#icon-arrow" /></svg>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="empty-state" id="events-empty" @if($events->isNotEmpty()) hidden @endif>
        <img
            src="{{ asset('assets/landing/step-search.webp') }}"
            srcset="{{ asset('assets/landing/step-search-128.webp') }} 128w, {{ asset('assets/landing/step-search-256.webp') }} 256w"
            sizes="88px"
            alt=""
            loading="lazy"
            decoding="async"
        >
        @if ($events->isEmpty())
            <h3>Belum ada agenda event terdaftar</h3>
            <p>Administrator dapat menambahkan master event &amp; workshop melalui dashboard pengelola.</p>
        @else
            <h3>Agenda tidak ditemukan</h3>
            <p>Tidak ada workshop yang cocok dengan kata kunci atau filter kategori yang Anda pilih.</p>
            <button type="button" class="button" id="reset-event-filter">Reset Filter</button>
        @endif
    </div>
</section>
