<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Speaker;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    protected User $peserta;
    protected Ticket $ticket;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Tx',
            'email' => 'admin_landing_tx@event.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->peserta = User::create([
            'nama' => 'Peserta Tx',
            'email' => 'peserta_landing_tx@event.test',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'is_active' => true,
        ]);

        $this->ticket = Ticket::create([
            'tipe_tiket' => 'Regular Landing Tx',
            'harga' => 150000,
            'kuota' => 30,
            'benefit' => 'E-Certificate, Workshop Kit',
        ]);
    }

    public function test_guest_can_access_public_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('landing');
        $response->assertSee('EventApp');
        $response->assertSee(route('login'), false);
    }

    public function test_guest_clicking_buy_ticket_redirects_to_login_and_returns_to_checkout_after_login(): void
    {
        $targetUrl = route('checkout.create', ['id_tiket' => $this->ticket->id]);

        $redirectResponse = $this->get($targetUrl);
        $redirectResponse->assertStatus(302);
        $redirectResponse->assertRedirect(route('login'));

        $loginResponse = $this->post('/login', [
            'email' => $this->peserta->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect($targetUrl);
    }

    public function test_guest_registering_after_ticket_redirect_lands_on_intended_checkout(): void
    {
        $targetUrl = route('checkout.create', ['id_tiket' => $this->ticket->id]);

        $this->get($targetUrl)->assertRedirect(route('login'));

        $registerResponse = $this->post('/register', [
            'nama' => 'Peserta Daftar Baru',
            'email' => 'register_landing_tx@event.test',
            'role' => 'peserta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertRedirect($targetUrl);
    }

    public function test_authenticated_peserta_and_admin_see_role_specific_navbar_on_landing_page(): void
    {
        $pesertaRes = $this->actingAs($this->peserta)->get('/');
        $pesertaRes->assertStatus(200);
        $pesertaRes->assertViewIs('landing');
        $pesertaRes->assertSee('Tiket Saya');
        $pesertaRes->assertSee(route('tiket-saya.index'), false);
        $pesertaRes->assertDontSee('Dashboard Admin');
        $pesertaRes->assertSee($this->peserta->nama);

        $adminRes = $this->actingAs($this->admin)->get('/');
        $adminRes->assertStatus(200);
        $adminRes->assertViewIs('landing');
        $adminRes->assertSee('Dashboard Admin');
        $adminRes->assertSee(route('dashboard'), false);
        $adminRes->assertSee($this->admin->nama);
    }

    public function test_landing_page_handles_empty_database_gracefully(): void
    {
        $view = $this->view('landing', [
            'events' => collect(),
            'speakers' => collect(),
            'tickets' => collect(),
            'stats' => ['events' => 0, 'speakers' => 0, 'tickets' => 0, 'pesertas' => 0],
            'categories' => ['Teknologi', 'Bisnis'],
        ]);

        $view->assertSee('EventApp');
        $view->assertSee('Belum ada agenda event terdaftar');
        $view->assertSee('Kategori tiket belum tersedia');
    }

    public function test_landing_page_renders_live_events_speakers_and_ticket_purchase_links(): void
    {
        $event = Event::create([
            'judul_event' => 'Workshop Landing Integration Tx',
            'deskripsi' => 'Integrasi Laravel Blade dengan Landing Page EventApp',
            'kategori' => 'Teknologi',
            'silabus' => 'Sesi 1: Routing Publik; Sesi 2: Auth Flow',
            'durasi_sesi' => '3 Jam',
            'lokasi' => 'Auditorium Telkom University',
        ]);

        $speaker = Speaker::create([
            'nama' => 'Dr. Landing Praktisi Tx',
            'email' => 'speaker_landing_tx@event.test',
            'topik' => 'Arsitektur Web Modern',
            'keahlian' => 'Laravel & DevOps',
            'institusi' => 'Telkom University',
            'no_hp' => '081234567890',
            'portofolio' => 'https://example.test/portfolio',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee($event->judul_event);
        $response->assertSee($speaker->nama);
        $response->assertSee('https://example.test/portfolio');
        $response->assertSee($this->ticket->tipe_tiket);
        $response->assertSee(route('checkout.create', ['id_tiket' => $this->ticket->id]), false);
        $this->assertFileExists(public_path('js/landing.js'));
        $this->assertFileExists(public_path('css/landing.css'));
    }

    public function test_guest_can_view_public_ticket_poster_image(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('poster.jpg')->store('tickets', 'public');

        $this->ticket->update(['gambar' => $path]);

        $response = $this->get(route('tickets.poster', $this->ticket));

        $response->assertStatus(200);
    }

    public function test_landing_page_sanitizes_speaker_portofolio_and_handles_null_keahlian(): void
    {
        Speaker::create([
            'nama' => 'Dr. Ir. Syafiq Ahmad',
            'email' => 'unsafe_speaker_tx@event.test',
            'topik' => 'Keamanan Aplikasi Web',
            'keahlian' => null,
            'institusi' => 'Komunitas Security',
            'no_hp' => '081234567899',
            'portofolio' => 'javascript:alert(1)',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dr. Ir. Syafiq Ahmad');
        $response->assertSee('<div class="speaker-avatar" aria-hidden="true">SA</div>', false);
        $response->assertDontSee('href="javascript:alert(1)"', false);
        $response->assertSee('Praktisi');
    }

    public function test_authenticated_peserta_can_checkout_ticket_and_status_stays_menunggu(): void
    {
        $response = $this->actingAs($this->peserta)
            ->get(route('checkout.create', ['id_tiket' => $this->ticket->id]));

        $response->assertStatus(200);
        $response->assertSee($this->ticket->tipe_tiket);

        $storeResponse = $this->actingAs($this->peserta)->post(route('checkout.store'), [
            'id_tiket'          => $this->ticket->id,
            'nama_lengkap'      => 'Peserta Checkout Tx',
            'email'             => $this->peserta->email,
            'no_hp'             => '081234567890',
            'institusi'         => 'Telkom University',
            'status_pembayaran' => 'Lunas', // Harus diabaikan untuk peserta
        ]);

        $storeResponse->assertRedirect(route('tiket-saya.index'));
        $this->assertDatabaseHas('peserta', [
            'user_id'           => $this->peserta->id,
            'id_tiket'          => $this->ticket->id,
            'nama_lengkap'      => 'Peserta Checkout Tx',
            'status_pembayaran' => 'Menunggu',
        ]);

        $tiketSaya = $this->actingAs($this->peserta)->get(route('tiket-saya.index'));
        $tiketSaya->assertStatus(200);
        $tiketSaya->assertSee('Peserta Checkout Tx');
        $tiketSaya->assertSee($this->ticket->tipe_tiket);
    }

    public function test_peserta_redirected_from_admin_route_sees_warning_banner_on_landing_page(): void
    {
        $response = $this->actingAs($this->peserta)
            ->followingRedirects()
            ->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('landing');
        $response->assertSee('Akses ditolak: Halaman dashboard dan pengelolaan modul khusus untuk Administrator.');
    }

    public function test_peserta_cannot_checkout_sold_out_ticket_and_batal_releases_seat(): void
    {
        $limitedTicket = Ticket::create([
            'tipe_tiket' => 'Limited Tx',
            'harga' => 100000,
            'kuota' => 1,
            'benefit' => 'Limited Seat',
        ]);

        \App\Models\Peserta::create([
            'user_id'           => $this->admin->id,
            'id_tiket'          => $limitedTicket->id,
            'nama_lengkap'      => 'First Buyer',
            'email'             => 'first@event.test',
            'no_hp'             => '0811111111',
            'institusi'         => 'Telkom',
            'status_pembayaran' => 'Menunggu',
        ]);

        // Landing page displays sold-out label
        $landingRes = $this->get('/');
        $landingRes->assertSee('Kuota Habis');

        // Checkout attempt rejected
        $failRes = $this->actingAs($this->peserta)->post(route('checkout.store'), [
            'id_tiket'     => $limitedTicket->id,
            'nama_lengkap' => 'Second Buyer',
            'email'        => 'second@event.test',
            'no_hp'        => '0822222222',
            'institusi'    => 'Telkom',
        ]);
        $failRes->assertSessionHasErrors('id_tiket');

        // Mark first order as Batal -> seat becomes available again
        \App\Models\Peserta::where('id_tiket', $limitedTicket->id)->update(['status_pembayaran' => 'Batal']);

        $okRes = $this->actingAs($this->peserta)->post(route('checkout.store'), [
            'id_tiket'     => $limitedTicket->id,
            'nama_lengkap' => 'Third Buyer',
            'email'        => 'third@event.test',
            'no_hp'        => '0833333333',
            'institusi'    => 'Telkom',
        ]);
        $okRes->assertRedirect(route('tiket-saya.index'));
    }

    public function test_landing_css_uses_tablet_drawer_breakpoint_and_readable_hero_cta(): void
    {
        $css = file_get_contents(public_path('css/landing.css'));

        $this->assertStringContainsString('@media (max-width: 1024px)', $css);
        $this->assertStringContainsString('min-height: max(44px, 4.5cqw);', $css);
    }
}
