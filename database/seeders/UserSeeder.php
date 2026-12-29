<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun pengguna untuk pengujian peran Admin, Peserta, dan akun nonaktif.
     */
    public function run(): void
    {
        $users = [
            [
                'email'     => 'admin@event.test',
                'nama'      => 'Administrator Utama',
                'nim'       => '102022400001',
                'prodi'     => 'S1 Sistem Informasi',
                'password'  => Hash::make('password123'),
                'role'      => 'admin',
                'is_active' => true,
            ],
            [
                'email'     => 'peserta@event.test',
                'nama'      => 'Peserta Event (Budi)',
                'nim'       => '102022400003',
                'prodi'     => 'S1 Teknologi Informasi',
                'password'  => Hash::make('password123'),
                'role'      => 'peserta',
                'is_active' => true,
            ],
            [
                'email'     => 'nonaktif@event.test',
                'nama'      => 'User Akun Diblokir',
                'nim'       => '102022400099',
                'prodi'     => 'S1 Sistem Informasi',
                'password'  => Hash::make('password123'),
                'role'      => 'peserta',
                'is_active' => false,
            ],
            [
                'email'     => 'praktikan@student.telkomuniversity.ac.id',
                'nama'      => 'Praktikan WAD',
                'nim'       => '102022400088',
                'prodi'     => 'S1 Sistem Informasi',
                'password'  => Hash::make('password123'),
                'role'      => 'admin',
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
