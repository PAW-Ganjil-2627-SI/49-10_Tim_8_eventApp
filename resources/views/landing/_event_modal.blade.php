<div class="event-modal" id="event-detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-event-title" hidden>
    <div class="event-modal-card">
        <div class="event-modal-head">
            <div>
                <div class="event-badges" style="margin-top:0; margin-bottom:10px;">
                    <span class="badge-pill badge-tech" id="modal-event-category">Teknologi</span>
                    <span class="badge-pill badge-duration" id="modal-event-duration">-</span>
                </div>
                <h3 id="modal-event-title" class="section-heading" style="font-size:28px;">Judul Workshop</h3>
            </div>
            <button type="button" class="event-modal-close" data-close-event-modal aria-label="Tutup detail event">&times;</button>
        </div>

        <div class="event-meta" style="justify-content:flex-start; gap:18px; margin-bottom:14px;">
            <span id="modal-event-location">Lokasi</span>
            <span id="modal-event-date">Jadwal</span>
        </div>

        <p id="modal-event-description" style="font-size:15px; line-height:1.6; color:#4d4760;"></p>

        <div class="event-modal-syllabus">
            <h4>Silabus &amp; Materi Workshop</h4>
            <p id="modal-event-syllabus"></p>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px; flex-wrap:wrap;">
            <button type="button" class="button button-outline" data-close-event-modal>Tutup</button>
            <a href="#tiket" class="button" data-close-event-modal>
                <span>Pilih Tiket Workshop</span>
                <svg class="icon" aria-hidden="true"><use href="#icon-arrow" /></svg>
            </a>
        </div>
    </div>
</div>
