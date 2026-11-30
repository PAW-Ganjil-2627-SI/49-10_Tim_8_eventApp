<?php

namespace Tests\Feature;

use App\Models\Peserta;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    protected User $peserta;
    protected User $inactiveUser;
    protected Ticket $ticket;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Rbac Tx',
            'nim' => null,
            'prodi' => 'S1 SI',
            'email' => 'admin_rbac_tx@event.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->peserta = User::create([
            'nama' => 'Peserta Rbac Tx',
            'nim' => null,
            'prodi' => 'S1 TI',
            'email' => 'peserta_rbac_tx@event.test',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'is_active' => true,
        ]);

        $this->inactiveUser = User::create([
            'nama' => 'Inactive Rbac Tx',
            'nim' => null,
            'prodi' => 'S1 SI',
            'email' => 'inactive_rbac_tx@event.test',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'is_active' => false,
        ]);

        $this->ticket = Ticket::create([
            'tipe_tiket' => 'VIP Rbac Tx',
            'harga' => 150000,
            'kuota' => 20,
            'benefit' => 'Akses Eksklusif Testing',
        ]);
    }

    /**
     * Rule 1 (Guest): Pengguna belum login yang membuka dashboard dialihkan ke halaman login (302).
     */
    public function test_guest_cannot_access_dashboard_and_redirects_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    /**
     * Rule 2 (Guest): Pengguna belum login dapat mengakses form login & registrasi (200).
     */
    public function test_guest_can_access_login_and_register_pages(): void
    {
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    /**
     * Rule 2b (Register): Peserta baru dapat registrasi akun tanpa NIM & Prodi dan diarahkan ke Landing Page.
     */
    public function test_user_can_register_without_nim_and_prodi_and_redirects_to_landing(): void
    {
        $response = $this->post('/register', [
            'nama' => 'User Baru Tx',
            'email' => 'userbaru_tx@event.test',
            'role' => 'peserta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('landing'));
        $this->assertDatabaseHas('users', [
            'email' => 'userbaru_tx@event.test',
            'nama' => 'User Baru Tx',
            'nim' => null,
            'prodi' => null,
            'role' => 'peserta',
        ]);
    }

    /**
     * Rule 3 (Active Account): Pengguna nonaktif diblokir saat mencoba login.
     */
    public function test_inactive_user_cannot_login(): void
    {
        $response = $this->post('/login', [
            'email' => $this->inactiveUser->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Rule 4 (Auth Role Redirect): Admin login diarahkan ke dashboard, Peserta login diarahkan ke landing page.
     */
    public function test_active_users_redirect_according_to_role_on_login(): void
    {
        $pesertaLogin = $this->post('/login', [
            'email' => $this->peserta->email,
            'password' => 'password123',
        ]);
        $pesertaLogin->assertRedirect(route('landing'));
        $this->assertAuthenticatedAs($this->peserta);

        $this->post('/logout');

        $adminLogin = $this->post('/login', [
            'email' => $this->admin->email,
            'password' => 'password123',
        ]);
        $adminLogin->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    /**
     * Rule 5 (Admin-Only Dashboard & CRUD Modules): Peserta yang mengakses halaman Admin dialihkan ke Landing Page dengan pesan peringatan.
     */
    public function test_peserta_cannot_access_admin_dashboard_or_crud_modules_and_redirects_to_landing(): void
    {
        foreach (['/dashboard', '/events', '/speakers', '/tickets', '/tickets/create', '/peserta'] as $adminRoute) {
            $response = $this->actingAs($this->peserta)->get($adminRoute);
            $response->assertStatus(302);
            $response->assertRedirect(route('landing'));
            $response->assertSessionHas('warning');
        }

        $storeDenied = $this->actingAs($this->peserta)->post('/tickets', [
            'tipe_tiket' => 'Hacker Pass',
            'harga' => 1000,
            'kuota' => 10,
            'benefit' => 'Illegal benefit',
        ]);
        $storeDenied->assertRedirect(route('landing'));
        $storeDenied->assertSessionHas('warning');

        $deleteDenied = $this->actingAs($this->peserta)->delete('/tickets/' . $this->ticket->id);
        $deleteDenied->assertRedirect(route('landing'));
        $deleteDenied->assertSessionHas('warning');

        $jsonDenied = $this->actingAs($this->peserta)->getJson('/dashboard');
        $jsonDenied->assertStatus(403);
    }

    /**
     * Rule 6 (Admin CRUD Allow): Admin diizinkan mengakses dashboard dan mengelola tiket.
     */
    public function test_admin_can_access_dashboard_and_manage_tickets(): void
    {
        $dash = $this->actingAs($this->admin)->get('/dashboard');
        $dash->assertStatus(200);
        $dash->assertSee('ADMINISTRATOR');
        $dash->assertSee('+ Tambah Event');

        $ticketsIndex = $this->actingAs($this->admin)->get('/tickets');
        $ticketsIndex->assertStatus(200);
        $ticketsIndex->assertSee('Tambah Kategori Tiket Baru');

        $storeResponse = $this->actingAs($this->admin)->post('/tickets', [
            'tipe_tiket' => 'Regular Admin Tx',
            'harga' => 90000,
            'kuota' => 25,
            'benefit' => 'Benefit Resmi Admin',
        ]);
        $storeResponse->assertRedirect(route('tickets.index'));
        $this->assertDatabaseHas('tickets', ['tipe_tiket' => 'Regular Admin Tx']);

        $created = Ticket::where('tipe_tiket', 'Regular Admin Tx')->firstOrFail();
        $deleteResponse = $this->actingAs($this->admin)->delete('/tickets/' . $created->id);
        $deleteResponse->assertRedirect(route('tickets.index'));
        $this->assertDatabaseMissing('tickets', ['id' => $created->id]);
    }

    /**
     * Rule 7 (ABAC Ownership Check pada Portal Peserta): Peserta hanya boleh mengakses & mengubah pendaftaran tiketnya sendiri (Anti-IDOR 403).
     */
    public function test_peserta_cannot_view_or_edit_other_peserta_submission_on_portal(): void
    {
        $pesertaA = Peserta::create([
            'user_id'           => $this->peserta->id,
            'id_tiket'          => $this->ticket->id,
            'nama_lengkap'      => 'Peserta A (Budi)',
            'email'             => $this->peserta->email,
            'no_hp'             => '0812345678',
            'institusi'         => 'Telkom University',
            'status_pembayaran' => 'Menunggu',
        ]);

        $userOther = User::create([
            'nama' => 'Other User Tx',
            'email' => 'other_rbac_tx@event.test',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'is_active' => true,
        ]);

        $pesertaB = Peserta::create([
            'user_id' => $userOther->id,
            'id_tiket' => $this->ticket->id,
            'nama_lengkap' => 'Peserta B (Siti)',
            'email' => $userOther->email,
            'no_hp' => '0898765432',
            'institusi' => 'ITB',
        ]);

        // Peserta A mencoba edit data milik Peserta B -> DITOLAK 403 Forbidden
        $this->actingAs($this->peserta)->get('/tiket-saya/' . $pesertaB->id . '/edit')->assertStatus(403);
        $this->actingAs($this->peserta)->put('/tiket-saya/' . $pesertaB->id, [
            'nama_lengkap' => 'Dibajak',
            'email' => 'hack@event.test',
            'no_hp' => '08111',
            'institusi' => 'Hacker',
        ])->assertStatus(403);

        // Peserta A mengakses & edit datanya sendiri -> DIIZINKAN & status_pembayaran tidak berubah
        $this->actingAs($this->peserta)->get('/tiket-saya/' . $pesertaA->id . '/edit')->assertStatus(200);
        $this->actingAs($this->peserta)->put('/tiket-saya/' . $pesertaA->id, [
            'nama_lengkap'      => 'Peserta A Updated',
            'email'             => $this->peserta->email,
            'no_hp'             => '0812345679',
            'institusi'         => 'Telkom University',
            'status_pembayaran' => 'Lunas',
        ])->assertRedirect(route('tiket-saya.index'));

        $this->assertDatabaseHas('peserta', [
            'id'                => $pesertaA->id,
            'nama_lengkap'      => 'Peserta A Updated',
            'status_pembayaran' => 'Menunggu',
        ]);
    }

    /**
     * Rule 7b (Profil View Split): Peserta memakai portal profil bertema Landing Page tanpa sidebar Admin; Admin memakai view profil Admin.
     */
    public function test_profil_renders_separate_views_for_admin_and_peserta(): void
    {
        $pesertaProfil = $this->actingAs($this->peserta)->get('/profil');
        $pesertaProfil->assertStatus(200);
        $pesertaProfil->assertViewIs('peserta.profil');
        $pesertaProfil->assertSee('PESERTA WORKSHOP');
        $pesertaProfil->assertDontSee('Master Event');

        $adminProfil = $this->actingAs($this->admin)->get('/profil');
        $adminProfil->assertStatus(200);
        $adminProfil->assertViewIs('profil');
        $adminProfil->assertSee('ADMINISTRATOR');
        $adminProfil->assertSee('Master Event');
    }

    /**
     * Rule 8 (Profil Akun): Update profil mengabaikan role escalation.
     */
    public function test_user_can_update_profile_without_role_escalation(): void
    {
        $response = $this->actingAs($this->peserta)->put('/profil', [
            'nama'  => 'Peserta Updated',
            'email' => $this->peserta->email,
            'nim'   => '',
            'prodi' => 'S1 Sistem Informasi',
            'role'  => 'admin',
        ]);

        $response->assertRedirect(route('profil'));
        $this->assertDatabaseHas('users', [
            'id'    => $this->peserta->id,
            'nama'  => 'Peserta Updated',
            'role'  => 'peserta',
            'prodi' => 'S1 Sistem Informasi',
        ]);
    }

    /**
     * Rule 9 (Intended URL & RedirectIfAuthenticated): Stale admin intended URL discarded for peserta; authenticated /login never hits 404 /home.
     */
    public function test_role_mismatched_intended_url_and_authenticated_guest_routes_redirect_safely(): void
    {
        // Guest visits /dashboard -> intended=/dashboard, then logs in as peserta -> lands on '/' without warning bounce
        $this->get('/dashboard')->assertRedirect('/login');
        $pesertaLogin = $this->post('/login', [
            'email' => $this->peserta->email,
            'password' => 'password123',
        ]);
        $pesertaLogin->assertRedirect(route('landing'));
        $pesertaLogin->assertSessionMissing('warning');

        // Authenticated peserta visiting /login & /register redirects to '/' (not 404 /home)
        $this->actingAs($this->peserta)->get('/login')->assertRedirect(route('landing'));
        $this->actingAs($this->peserta)->get('/register')->assertRedirect(route('landing'));

        $this->post('/logout');

        // Guest visits /checkout -> intended=/checkout, then logs in as admin -> lands on '/dashboard'
        $this->get(route('checkout.create'))->assertRedirect('/login');
        $adminLogin = $this->post('/login', [
            'email' => $this->admin->email,
            'password' => 'password123',
        ]);
        $adminLogin->assertRedirect(route('dashboard'));
        $this->actingAs($this->admin)->get('/login')->assertRedirect(route('dashboard'));
    }

    /**
     * Rule 10 (Strict Anti-IDOR & 403 UI): User lain tidak bisa mengakses tiket yang user_id-nya dimiliki Peserta A meski email sama, dan halaman 403 peserta tidak mengarah ke Dashboard.
     */
    public function test_email_fallback_does_not_leak_owned_peserta_and_403_page_is_role_safe(): void
    {
        $userOther = User::create([
            'nama' => 'Other User Strict',
            'email' => 'other_strict@event.test',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'is_active' => true,
        ]);

        // Dimiliki oleh $this->peserta, walau kolom email diisi email milik $userOther
        $ownedByPesertaA = Peserta::create([
            'user_id'           => $this->peserta->id,
            'id_tiket'          => $this->ticket->id,
            'nama_lengkap'      => 'Owned By A',
            'email'             => $userOther->email,
            'no_hp'             => '0811223344',
            'institusi'         => 'Telkom University',
            'status_pembayaran' => 'Menunggu',
        ]);

        // $userOther TIDAK boleh melihat di /tiket-saya maupun mengedit milik $this->peserta
        $tiketSayaOther = $this->actingAs($userOther)->get(route('tiket-saya.index'));
        $tiketSayaOther->assertStatus(200);
        $tiketSayaOther->assertDontSee('Owned By A');

        $forbiddenRes = $this->actingAs($userOther)->get('/tiket-saya/' . $ownedByPesertaA->id . '/edit');
        $forbiddenRes->assertStatus(403);
        $forbiddenRes->assertSee('Tiket Saya');
        $forbiddenRes->assertDontSee('Kembali ke Dashboard');
    }
}
