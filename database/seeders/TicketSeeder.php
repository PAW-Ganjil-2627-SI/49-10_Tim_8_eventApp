<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Seed data Modul C: Tiket & Kategori (4 baris data).
     */
    public function run(): void
    {
        $tickets = [
            [
                'tipe_tiket' => 'Student Pass',
                'harga'      => 50000,
                'kuota'      => 40,
                'benefit'    => "E-Sertifikat Resmi\nAkses Materi Workshop PDF\nGrup Diskusi Peserta",
            ],
            [
                'tipe_tiket' => 'Early Bird',
                'harga'      => 75000,
                'kuota'      => 30,
                'benefit'    => "E-Sertifikat Resmi\nSnack Box\nAkses Materi Workshop Lengkap",
            ],
            [
                'tipe_tiket' => 'Regular',
                'harga'      => 100000,
                'kuota'      => 50,
                'benefit'    => "E-Sertifikat Resmi\nSnack Box\nAkses Materi Workshop Lengkap\nSeminar Kit Eksklusif",
            ],
            [
                'tipe_tiket' => 'VIP',
                'harga'      => 150000,
                'kuota'      => 20,
                'benefit'    => "E-Sertifikat Resmi\nLunch & Premium Snack\nAkses Kursi Baris Depan\nGoodie Bag & Merchandise Eksklusif",
            ],
        ];

        foreach ($tickets as $data) {
            Ticket::updateOrCreate(['tipe_tiket' => $data['tipe_tiket']], $data);
        }
    }
}
