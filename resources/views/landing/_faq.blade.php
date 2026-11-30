<section class="faq panel" id="faq" aria-labelledby="faq-title">
    <div class="faq-copy">
        <h2 id="faq-title" class="section-heading">
            <span class="faq-heading-line"><span class="faq-heading-text">Masih penasaran?</span></span>
            <span class="faq-heading-line faq-heading-blue"><span class="faq-heading-text">Tanya di sini.</span></span>
        </h2>
        <p>Beberapa jawaban cepat sebelum kamu memesan tiket atau mengelola agenda workshop.</p>
        <div class="faq-art" aria-hidden="true">
            <img
                src="{{ asset('assets/landing/faq-chat-840.webp') }}"
                srcset="{{ asset('assets/landing/faq-chat-420.webp') }} 420w, {{ asset('assets/landing/faq-chat-840.webp') }} 840w"
                sizes="(max-width: 760px) 160px, 280px"
                alt=""
                loading="lazy"
                decoding="async"
            >
        </div>
    </div>

    <div class="faq-list" aria-label="Pertanyaan yang sering ditanyakan">
        <details name="eventapp-faq" open>
            <summary>
                <span>Bagaimana alur pembelian tiket workshop?</span>
                <span class="faq-toggle" aria-hidden="true"></span>
            </summary>
            <div class="faq-answer">
                <p>
                    Kamu bisa menjelajahi seluruh agenda event dan kategori tiket di halaman ini tanpa login terlebih dahulu. Saat mengklik <strong>Pesan Tiket</strong>, sistem akan mengarahkan ke halaman login lalu otomatis membuka formulir pendaftaran dengan tiket pilihanmu.
                </p>
            </div>
        </details>

        <details name="eventapp-faq">
            <summary>
                <span>Apakah pendaftaran akun wajib mengisi NIM atau Prodi?</span>
                <span class="faq-toggle" aria-hidden="true"></span>
            </summary>
            <div class="faq-answer">
                <p>
                    Tidak. Form registrasi EventApp hanya meminta Nama Lengkap, Email, Peran (default Peserta), dan Kata Sandi agar peserta umum maupun mahasiswa dapat langsung mendaftar. NIM/Prodi opsional bisa dilengkapi di halaman Profil Akun.
                </p>
            </div>
        </details>

        <details name="eventapp-faq">
            <summary>
                <span>Bagaimana cara memantau status pembayaran tiket?</span>
                <span class="faq-toggle" aria-hidden="true"></span>
            </summary>
            <div class="faq-answer">
                <p>
                    Setelah mengirim formulir pendaftaran peserta, masuk ke Dashboard atau menu Peserta untuk melihat status transaksi (<strong>Menunggu</strong>, <strong>Lunas</strong>, atau <strong>Batal</strong>) secara langsung.
                </p>
            </div>
        </details>

        <details name="eventapp-faq">
            <summary>
                <span>Apakah biodata pendaftaran saya aman dari peserta lain?</span>
                <span class="faq-toggle" aria-hidden="true"></span>
            </summary>
            <div class="faq-answer">
                <p>
                    Ya. Sistem dilengkapi proteksi <strong>RBAC &amp; Anti-IDOR</strong> sehingga peserta hanya bisa melihat dan mengubah data pendaftaran miliknya sendiri, sementara Administrator mengelola penuh seluruh modul event, pembicara, dan tiket.
                </p>
            </div>
        </details>
    </div>
</section>
