<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Seed data Modul A: Master Event (5 baris data).
     */
    public function run(): void
    {
        $events = [
            [
                'judul_event'   => 'Workshop Fullstack Web Development Modern 2026',
                'deskripsi'     => 'Pelatihan intensif pengembangan aplikasi web berbasis MVC Laravel 10 dan Tailwind CSS.',
                'kategori'      => 'Teknologi',
                'silabus'       => "1. Arsitektur RESTful API & Relational Database\n2. Otentikasi & Role-Based Middleware\n3. Blade Templating & Dynamic CRUD",
                'durasi_sesi'   => '2 Hari (12 Jam)',
                'tanggal_mulai' => '2026-11-20',
                'lokasi'        => 'Auditorium Gd. Damar Telkom University',
            ],
            [
                'judul_event'   => 'Seminar Nasional Cyber Security & Cloud Defense',
                'deskripsi'     => 'Membahas ancaman keamanan siber modern, OWASP Top 10, dan implementasi cloud security.',
                'kategori'      => 'Teknologi',
                'silabus'       => "1. Pengenalan OWASP Top 10 Vulnerabilities\n2. Praktik Pengamanan Endpoints & Authorization\n3. Cloud Hardening Architecture",
                'durasi_sesi'   => '1 Hari (4 Jam)',
                'tanggal_mulai' => '2026-12-05',
                'lokasi'        => 'Hybrid (Zoom & Hall B Telkom University)',
            ],
            [
                'judul_event'   => 'Masterclass Startup Business Model & Monetization',
                'deskripsi'     => 'Strategi validasi ide bisnis, perancangan revenue stream, dan pitching investor untuk tech startup.',
                'kategori'      => 'Bisnis',
                'silabus'       => "1. Lean Canvas Formulation\n2. Customer Acquisition Strategy\n3. Financial Projection & Investor Pitch",
                'durasi_sesi'   => '1 Hari (5 Jam)',
                'tanggal_mulai' => '2026-12-12',
                'lokasi'        => 'Ruang Seminar FRI Lt. 3',
            ],
            [
                'judul_event'   => 'Hands-On UI/UX Design System & Prototyping',
                'deskripsi'     => 'Merancang komponen antarmuka yang konsisten, aksesibel, dan siap diserahkan ke tim developer.',
                'kategori'      => 'Teknologi',
                'silabus'       => "1. Design Token & Component Architecture\n2. Usability Testing & Accessibility Audit\n3. Developer Handoff Workflow",
                'durasi_sesi'   => '1 Hari (6 Jam)',
                'tanggal_mulai' => '2026-12-18',
                'lokasi'        => 'Lab Inovasi Gd. Cacuk Sudarijanto',
            ],
            [
                'judul_event'   => 'Forum Digital Marketing & Growth Analytics',
                'deskripsi'     => 'Penerapan data analytics untuk optimasi kampanye akuisisi pengguna dan retensi produk digital.',
                'kategori'      => 'Bisnis',
                'silabus'       => "1. Funnel Metrics & Cohort Retention\n2. Content & Performance Campaign Strategy\n3. Evaluasi ROI Berbasis Data",
                'durasi_sesi'   => '1 Hari (4 Jam)',
                'tanggal_mulai' => '2026-12-22',
                'lokasi'        => 'Aula Fakultas Ekonomi & Bisnis',
            ],
        ];

        foreach ($events as $data) {
            Event::updateOrCreate(['judul_event' => $data['judul_event']], $data);
        }
    }
}
