<?php

namespace Database\Seeders;

use App\Models\Peserta;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class PesertaSeeder extends Seeder
{
    /**
     * Seed data Modul D: Peserta & Biodata (5 baris data).
     */
    public function run(): void
    {
        $pesertaUser = User::where('email', 'peserta@event.test')->first();
        $tickets = Ticket::orderBy('id')->get();

        $ticket1 = $tickets->get(0);
        $ticket2 = $tickets->get(1) ?? $ticket1;
        $ticket3 = $tickets->get(2) ?? $ticket1;
        $ticket4 = $tickets->get(3) ?? $ticket1;

        if (! $ticket1) {
            return;
        }

        $pesertas = [
            [
                'user_id'           => $pesertaUser?->id,
                'id_tiket'          => $ticket2->id,
                'nama_lengkap'      => 'Budi Santoso',
                'email'             => 'peserta@event.test',
                'no_hp'             => '081234567890',
                'institusi'         => 'Universitas Indonesia',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'user_id'           => null,
                'id_tiket'          => $ticket3->id,
                'nama_lengkap'      => 'Siti Rahma',
                'email'             => 'siti.rahma@yahoo.com',
                'no_hp'             => '081987654321',
                'institusi'         => 'Institut Teknologi Bandung',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'user_id'           => null,
                'id_tiket'          => $ticket4->id,
                'nama_lengkap'      => 'Andi Pratama',
                'email'             => 'andi.pratama@gmail.com',
                'no_hp'             => '085712345678',
                'institusi'         => 'Telkom University',
                'status_pembayaran' => 'Menunggu',
            ],
            [
                'user_id'           => null,
                'id_tiket'          => $ticket1->id,
                'nama_lengkap'      => 'Rina Kartika',
                'email'             => 'rina.kartika@student.telkomuniversity.ac.id',
                'no_hp'             => '082233445566',
                'institusi'         => 'Telkom University',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'user_id'           => null,
                'id_tiket'          => $ticket3->id,
                'nama_lengkap'      => 'Fajar Nugroho',
                'email'             => 'fajar.nugroho@mail.id',
                'no_hp'             => '085299887766',
                'institusi'         => 'Universitas Padjadjaran',
                'status_pembayaran' => 'Batal',
            ],
        ];

        foreach ($pesertas as $data) {
            Peserta::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
