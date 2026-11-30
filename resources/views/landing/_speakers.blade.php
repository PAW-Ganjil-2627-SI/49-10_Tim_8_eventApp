<section class="panel" id="pembicara" aria-labelledby="speakers-title">
    <div class="section-header-split">
        <div>
            <h2 id="speakers-title" class="section-heading">
                Belajar langsung
                <span class="accent">dari praktisi.</span>
            </h2>
        </div>
        <p class="section-lead">
            Narasumber dan mentor berpengalaman dari industri teknologi dan bisnis yang memandu sesi materi hingga studi kasus.
        </p>
    </div>

    @if ($speakers->isEmpty())
        <div class="empty-state">
            <h3>Daftar pembicara segera diperbarui</h3>
            <p>Administrator dapat menambahkan profil narasumber, keahlian, dan portofolio melalui modul Pembicara.</p>
        </div>
    @else
        <div class="speaker-grid">
            @foreach ($speakers as $index => $speaker)
                @php
                    // Buang gelar depan (Dr., Ir., Prof., H., Hj.) dan gelar belakang setelah koma sebelum ambil inisial nama
                    $cleanName = trim(explode(',', $speaker->nama)[0]);
                    $prefixes = ['dr.', 'dr', 'ir.', 'ir', 'prof.', 'prof', 'h.', 'hj.', 'drs.', 'dra.'];
                    $nameParts = collect(preg_split('/\s+/', $cleanName))
                        ->filter()
                        ->reject(fn ($part) => in_array(\Illuminate\Support\Str::lower($part), $prefixes, true))
                        ->values();
                    $initials = ($nameParts->isNotEmpty() ? $nameParts : collect(preg_split('/\s+/', $cleanName))->filter())
                        ->take(2)
                        ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                        ->implode('') ?: 'SP';
                @endphp
                <article class="speaker-card" style="--reveal-delay: {{ ($index % 3) * 60 }}ms;">
                    <div class="speaker-head">
                        <div class="speaker-avatar" aria-hidden="true">{{ $initials }}</div>
                        <div>
                            <h3 class="speaker-name">{{ $speaker->nama }}</h3>
                            <p class="speaker-inst">{{ $speaker->institusi }}</p>
                        </div>
                    </div>

                    <div class="event-badges" style="margin-top:0;">
                        <span class="badge-pill badge-tech">{{ $speaker->keahlian ?: 'Praktisi' }}</span>
                    </div>

                    <p class="speaker-topic">{{ $speaker->topik }}</p>

                    <div class="speaker-footer">
                        @if ($speaker->portofolio && \Illuminate\Support\Str::startsWith($speaker->portofolio, ['http://', 'https://']))
                            <a href="{{ $speaker->portofolio }}" target="_blank" rel="noopener noreferrer">
                                <span>Lihat Portofolio</span>
                                <svg class="icon" style="width:15px;height:15px;" aria-hidden="true"><use href="#icon-arrow" /></svg>
                            </a>
                        @else
                            <span>Praktisi Terverifikasi</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
