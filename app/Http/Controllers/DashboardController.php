<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Peserta;
use App\Models\Speaker;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'events'   => Event::count(),
            'speakers' => Speaker::count(),
            'tickets'  => Ticket::count(),
            'peserta'  => Peserta::count(),
        ];

        $events = Event::latest()->get();
        $featuredEvents = $events->take(2);
        $tickets = Ticket::withCount('pesertas')->orderBy('harga')->take(3)->get();
        $speakers = Speaker::latest()->take(2)->get();

        $paymentStats = [
            'lunas'    => Peserta::where('status_pembayaran', 'Lunas')->count(),
            'menunggu' => Peserta::where('status_pembayaran', 'Menunggu')->count(),
            'batal'    => Peserta::where('status_pembayaran', 'Batal')->count(),
        ];

        // Data kalender berdasarkan tanggal_mulai event di database
        $calendarEvents = $events->filter(fn ($e) => $e->tanggal_mulai !== null)
            ->map(function ($e, $idx) {
                $colors = ['bg-primary', 'bg-accent-orange', 'bg-accent-blue', 'bg-accent-mint'];
                return [
                    'year'  => (int) $e->tanggal_mulai->format('Y'),
                    'month' => (int) $e->tanggal_mulai->format('n'),
                    'day'   => (int) $e->tanggal_mulai->format('j'),
                    'label' => $e->judul_event,
                    'tag'   => $e->durasi_sesi,
                    'color' => $colors[$idx % count($colors)],
                    'url'   => route('events.index'),
                ];
            })->values();

        return view('dashboard', compact(
            'stats',
            'user',
            'featuredEvents',
            'tickets',
            'speakers',
            'paymentStats',
            'calendarEvents'
        ));
    }
}
