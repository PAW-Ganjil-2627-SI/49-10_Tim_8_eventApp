<?php

namespace Database\Seeders;

use App\Models\Speaker;
use Illuminate\Database\Seeder;

class SpeakerSeeder extends Seeder
{
    /**
     * Seed data Modul B: Pembicara / Speaker (5 baris data).
     */
    public function run(): void
    {
        $speakers = [
            [
                'nama'       => 'Dr. Ir. Syafiq Ahmad',
                'email'      => 'syafiq@expert.com',
                'topik'      => 'AI & Machine Learning dalam Industri Modern',
                'keahlian'   => 'Artificial Intelligence, Big Data',
                'institusi'  => 'Universitas Indonesia',
                'portofolio' => 'https://linkedin.com/in/syafiq-ahmad',
                'no_hp'      => '081122334455',
            ],
            [
                'nama'       => 'Maya Putri, M.T.',
                'email'      => 'maya.putri@tech.id',
                'topik'      => 'Pengembangan Web Modern dengan Laravel & MySQL',
                'keahlian'   => 'Fullstack Web Development, Cloud Architecture',
                'institusi'  => 'Tech Innovators Academy',
                'portofolio' => 'https://github.com/mayaputri',
                'no_hp'      => '085566778899',
            ],
            [
                'nama'       => 'Rendra Pratama, M.Kom.',
                'email'      => 'rendra.pratama@cyberlab.id',
                'topik'      => 'Keamanan Aplikasi Web & Pencegahan OWASP Top 10',
                'keahlian'   => 'Application Security, Cloud Defense',
                'institusi'  => 'Telkom University',
                'portofolio' => 'https://linkedin.com/in/rendra-pratama',
                'no_hp'      => '081344556677',
            ],
            [
                'nama'       => 'Nadia Kusuma, MBA',
                'email'      => 'nadia.kusuma@ventures.id',
                'topik'      => 'Validasi Bisnis & Strategi Monetisasi SaaS',
                'keahlian'   => 'Product Strategy, Startup Growth',
                'institusi'  => 'Nusantara Ventures',
                'portofolio' => 'https://linkedin.com/in/nadia-kusuma',
                'no_hp'      => '082177889900',
            ],
            [
                'nama'       => 'Dimas Wijaya, S.Ds.',
                'email'      => 'dimas.wijaya@designhub.id',
                'topik'      => 'Membangun Design System yang Skalabel untuk Tim Web',
                'keahlian'   => 'UI/UX Engineering, Design Systems',
                'institusi'  => 'Bandung Design Collective',
                'portofolio' => 'https://dribbble.com/dimaswijaya',
                'no_hp'      => '087811223344',
            ],
        ];

        foreach ($speakers as $data) {
            Speaker::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
