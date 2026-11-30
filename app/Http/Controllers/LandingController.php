<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Peserta;
use App\Models\Speaker;
use App\Models\Ticket;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Tampilkan halaman utama (Landing Page publik) EventApp.
     */
    public function index(): View
    {
        $events = Event::orderBy('tanggal_mulai', 'asc')->latest('id')->get();
        $speakers = Speaker::latest('id')->take(6)->get();
        $tickets = Ticket::withCount([
            'pesertas' => fn ($query) => $query->where('status_pembayaran', '!=', 'Batal'),
        ])->orderBy('harga', 'asc')->get();

        $stats = [
            'events'   => Event::count(),
            'speakers' => Speaker::count(),
            'tickets'  => Ticket::count(),
            'pesertas' => Peserta::count(),
        ];

        $categories = ['Teknologi', 'Bisnis'];

        return view('landing', compact('events', 'speakers', 'tickets', 'stats', 'categories'));
    }
}
