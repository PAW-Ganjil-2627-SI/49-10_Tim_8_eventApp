<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\Peserta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.eventapp', function ($view) {
            $data = $view->getData();
            $user = $data['user'] ?? Auth::user();

            if (! array_key_exists('recentNotifications', $data)) {
                $recentNotifications = [];

                try {
                    if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
                        $recentPesertas = Peserta::with('ticket')->latest()->take(2)->get();
                        foreach ($recentPesertas as $p) {
                            $recentNotifications[] = [
                                'title' => 'Pendaftaran ' . ($p->ticket->tipe_tiket ?? 'Tiket') . ' — ' . $p->nama_lengkap,
                                'meta'  => 'Status: ' . $p->status_pembayaran,
                            ];
                        }
                    }

                    if (count($recentNotifications) < 2) {
                        $events = Event::latest()->take(2 - count($recentNotifications))->get();
                        foreach ($events as $ev) {
                            $recentNotifications[] = [
                                'title' => $ev->judul_event,
                                'meta'  => ($ev->tanggal_mulai ? $ev->tanggal_mulai->format('d M Y') : 'Jadwal menyusul') . ' • ' . ($ev->lokasi ?? 'Telkom University'),
                            ];
                        }
                    }
                } catch (\Throwable $e) {
                    $recentNotifications = [];
                }

                $view->with('recentNotifications', $recentNotifications);
            }

            if (! array_key_exists('user', $data)) {
                $view->with('user', $user);
            }
        });
    }
}
