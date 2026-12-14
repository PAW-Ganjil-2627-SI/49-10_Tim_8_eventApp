<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PesertaPortalController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Pengelolaan Event & Workshop
|--------------------------------------------------------------------------
|
| Rute publik Landing Page dapat diakses Guest/Peserta.
| Portal Peserta (/checkout, /tiket-saya, /profil) dapat diakses user terautentikasi.
| Dashboard & seluruh CRUD 4 modul hanya dapat diakses Administrator (role:admin).
|
*/

// ==========================================
// 0. PUBLIC LANDING PAGE & ASSET ROUTES
// ==========================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/tickets/{ticket}/poster', [TicketController::class, 'poster'])->name('tickets.poster')->whereNumber('ticket');

// ==========================================
// 1. GUEST ROUTES (Belum Login)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

// ==========================================
// 2. AUTHENTICATED & ACTIVE ROUTES (Peserta & Admin)
// ==========================================
Route::middleware(['auth', 'active'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Portal Khusus Peserta (Checkout, Tiket Saya, Edit Biodata)
    Route::get('/checkout', [PesertaPortalController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [PesertaPortalController::class, 'store'])->name('checkout.store');
    Route::get('/tiket-saya', [PesertaPortalController::class, 'index'])->name('tiket-saya.index');
    Route::get('/tiket-saya/{peserta}/edit', [PesertaPortalController::class, 'edit'])->name('tiket-saya.edit')->whereNumber('peserta');
    Route::put('/tiket-saya/{peserta}', [PesertaPortalController::class, 'update'])->name('tiket-saya.update')->whereNumber('peserta');

    // Profil Akun (View menyesuaikan role: admin vs peserta)
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

// ==========================================
// 3. ADMIN-ONLY DASHBOARD & 4 MODUL CRUD
// ==========================================
Route::middleware(['auth', 'active', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul A: Master Event
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show')->whereNumber('event');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit')->whereNumber('event');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update')->whereNumber('event');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy')->whereNumber('event');

    // Modul B: Pembicara / Speaker
    Route::get('/speakers', [SpeakerController::class, 'index'])->name('speakers.index');
    Route::get('/speakers/create', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/speakers', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/speakers/{speaker}', [SpeakerController::class, 'show'])->name('speakers.show')->whereNumber('speaker');
    Route::get('/speakers/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit')->whereNumber('speaker');
    Route::put('/speakers/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update')->whereNumber('speaker');
    Route::delete('/speakers/{speaker}', [SpeakerController::class, 'destroy'])->name('speakers.destroy')->whereNumber('speaker');

    // Modul C: Tiket & Kategori
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show')->whereNumber('ticket');
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit')->whereNumber('ticket');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update')->whereNumber('ticket');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy')->whereNumber('ticket');

    Route::get('/ticket', function () {
        return redirect()->route('tickets.index');
    });

    // Modul D: Peserta & Biodata (Admin CRUD & Verifikasi Pembayaran)
    Route::get('/peserta', [PesertaController::class, 'index'])->name('peserta.index');
    Route::get('/peserta/create', [PesertaController::class, 'create'])->name('peserta.create');
    Route::post('/peserta', [PesertaController::class, 'store'])->name('peserta.store');
    Route::get('/peserta/{peserta}', [PesertaController::class, 'show'])->name('peserta.show')->whereNumber('peserta');
    Route::get('/peserta/{peserta}/edit', [PesertaController::class, 'edit'])->name('peserta.edit')->whereNumber('peserta');
    Route::put('/peserta/{peserta}', [PesertaController::class, 'update'])->name('peserta.update')->whereNumber('peserta');
    Route::delete('/peserta/{peserta}', [PesertaController::class, 'destroy'])->name('peserta.destroy')->whereNumber('peserta');
});

Route::get('/api/speakers', function () {
    return \App\Models\Speaker::all();
});

Route::get('/api/tickets', function () {
    return \App\Models\Ticket::all();
});

Route::get('/api/peserta', function () {
    return \App\Models\Peserta::all();
});

Route::get('/api/events', function () {
    return \App\Models\Event::all();
});
