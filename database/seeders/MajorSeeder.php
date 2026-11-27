<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [
            [
                'name' => 'Rekayasa Perangkat Lunak',
                'code' => 'RPL',
                'description' => 'Kompetensi pemrograman web, mobile application, database, dan software engineering.',
                'is_active' => true,
            ],
            [
                'name' => 'Teknik Komputer dan Jaringan',
                'code' => 'TKJ',
                'description' => 'Kompetensi infrastruktur jaringan, administrasi server, mikrotik, dan cyber security dasar.',
                'is_active' => true,
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'code' => 'DKV',
                'description' => 'Kompetensi grafis multimedia, ilustrasi digital, videografi, motion graphic, dan UI visual.',
                'is_active' => true,
            ],
            [
                'name' => 'Akuntansi dan Keuangan Lembaga',
                'code' => 'AKL',
                'description' => 'Kompetensi pembukuan, laporan keuangan, perpajakan, dan aplikasi akuntansi perbankan.',
                'is_active' => true,
            ],
            [
                'name' => 'Manajemen Perkantoran',
                'code' => 'MPLB',
                'description' => 'Kompetensi tata kelola administrasi surat menyurat, kearsipan digital, dan layanan humas.',
                'is_active' => true,
            ],
            [
                'name' => 'Perhotelan',
                'code' => 'PH',
                'description' => 'Kompetensi front office, housekeeping, reservasi, dan pelayanan tamu hotel bertaraf nasional.',
                'is_active' => true,
            ],
        ];

        foreach ($majors as $m) {
            Major::updateOrCreate(
                ['name' => $m['name']],
                $m
            );
        }
    }
}
