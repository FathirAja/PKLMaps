<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');
        $majors = Major::pluck('id', 'code');

        $partners = [
            [
                'name' => 'PT Maja Teknologi Nusantara',
                'slug' => 'pt-maja-teknologi-nusantara',
                'category_slug' => 'teknologi-informasi',
                'description' => 'Software house fokus pada pengembangan sistem enterprise, aplikasi cloud, dan rekayasa web modern untuk korporasi nasional.',
                'address' => 'Jl. Malioboro No. 45, Danurejan, Kota Yogyakarta, DIY',
                'latitude' => -7.7956000,
                'longitude' => 110.3695000,
                'phone' => '0274-555123',
                'email' => 'hrd@majatekno.co.id',
                'website' => 'https://majatekno.co.id',
                'is_active' => true,
                'major_codes' => ['RPL', 'TKJ'],
            ],
            [
                'name' => 'PT Solusi Informatika Mandiri',
                'slug' => 'pt-solusi-informatika-mandiri',
                'category_slug' => 'teknologi-informasi',
                'description' => 'Penyedia infrastruktur jaringan, IT managed services, dan instalasi data center terakreditasi.',
                'address' => 'Jl. C. Simanjuntak No. 18, Gondokusuman, Kota Yogyakarta, DIY',
                'latitude' => -7.7828000,
                'longitude' => 110.3671000,
                'phone' => '0274-561890',
                'email' => 'karir@solusiinfo.com',
                'website' => 'https://solusiinfo.com',
                'is_active' => true,
                'major_codes' => ['TKJ', 'RPL'],
            ],
            [
                'name' => 'CV Digital Kreatif Maja',
                'slug' => 'cv-digital-kreatif-maja',
                'category_slug' => 'digital-kreatif',
                'description' => 'Creative agency yang bergerak di bidang perancangan visual branding, produksi video promosi, UI/UX design, dan motion graphic.',
                'address' => 'Jl. Gejayan No. 22, Caturtunggal, Depok, Sleman, DIY',
                'latitude' => -7.7712000,
                'longitude' => 110.3804000,
                'phone' => '0812-9876-5432',
                'email' => 'studio@digitalkreatif.id',
                'website' => 'https://digitalkreatif.id',
                'is_active' => true,
                'major_codes' => ['DKV', 'RPL'],
            ],
            [
                'name' => 'PT Manufaktur Logam Presisi',
                'slug' => 'pt-manufaktur-logam-presisi',
                'category_slug' => 'industri-manufaktur',
                'description' => 'Industri manufaktur komponen otomotif presisi tinggi dengan teknologi CNC otomatis dan quality control berstandar internasional.',
                'address' => 'Kawasan Industri Bantul Km. 8, Sewon, Bantul, DIY',
                'latitude' => -7.8388000,
                'longitude' => 110.3356000,
                'phone' => '0274-452100',
                'email' => 'info@logampresisi.co.id',
                'website' => 'https://logampresisi.co.id',
                'is_active' => true,
                'major_codes' => ['TKJ'],
            ],
            [
                'name' => 'Bank Keuangan Syariah Mandiri',
                'slug' => 'bank-keuangan-syariah-mandiri',
                'category_slug' => 'perbankan-keuangan',
                'description' => 'Lembaga keuangan perbankan syariah yang melayani pembiayaan UMKM, simpanan digital, serta administrasi keuangan publik.',
                'address' => 'Jl. Jend. Sudirman No. 32, Jetis, Kota Yogyakarta, DIY',
                'latitude' => -7.7836000,
                'longitude' => 110.3702000,
                'phone' => '0274-513400',
                'email' => 'pkl@bksmandiri.co.id',
                'website' => 'https://bksmandiri.co.id',
                'is_active' => true,
                'major_codes' => ['AKL', 'MPLB'],
            ],
            [
                'name' => 'Grand Maja Hotel & Convention',
                'slug' => 'grand-maja-hotel-convention',
                'category_slug' => 'perhotelan-dan-pariwisata',
                'description' => 'Hotel bintang 4 dengan 180 kamar mewah, ruang konvensi internasional, dan layanan hospitality profesional.',
                'address' => 'Jl. Urip Sumoharjo No. 88, Klitren, Kota Yogyakarta, DIY',
                'latitude' => -7.7845000,
                'longitude' => 110.3752000,
                'phone' => '0274-589999',
                'email' => 'recruitment@grandmajahotel.com',
                'website' => 'https://grandmajahotel.com',
                'is_active' => true,
                'major_codes' => ['PH', 'MPLB'],
            ],
            [
                'name' => 'Dinas Komunikasi dan Informatika Daerah',
                'slug' => 'dinas-komunikasi-dan-informatika-daerah',
                'category_slug' => 'instansi-pemerintah',
                'description' => 'Instansi pemerintah yang menyelenggarakan urusan pemerintahan bidang komunikasi, informatika, statistik, dan persandian daerah.',
                'address' => 'Jl. Kenari No. 56, Muja Muju, Umbulharjo, Kota Yogyakarta, DIY',
                'latitude' => -7.7932000,
                'longitude' => 110.3887000,
                'phone' => '0274-540112',
                'email' => 'diskominfo@jogjakota.go.id',
                'website' => 'https://diskominfo.jogjakota.go.id',
                'is_active' => true,
                'major_codes' => ['RPL', 'TKJ', 'MPLB'],
            ],
            [
                'name' => 'Kantor Pelayanan Pajak Pratama',
                'slug' => 'kantor-pelayanan-pajak-pratama',
                'category_slug' => 'instansi-pemerintah',
                'description' => 'Unit vertikal Direktorat Jenderal Pajak yang bertugas memberikan penyuluhan, pelayanan, dan pengawasan kepatuhan perpajakan.',
                'address' => 'Jl. Ring Road Utara No. 10, Maguwoharjo, Depok, Sleman, DIY',
                'latitude' => -7.7588000,
                'longitude' => 110.4215000,
                'phone' => '0274-488200',
                'email' => 'kpp.pratama@pajak.go.id',
                'website' => 'https://pajak.go.id',
                'is_active' => true,
                'major_codes' => ['AKL', 'MPLB'],
            ],
        ];

        foreach ($partners as $item) {
            $catId = $categories[$item['category_slug']] ?? null;
            $partner = Partner::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $catId,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'address' => $item['address'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'phone' => $item['phone'],
                    'email' => $item['email'],
                    'website' => $item['website'],
                    'is_active' => $item['is_active'],
                ]
            );

            $attachIds = [];
            foreach ($item['major_codes'] as $mCode) {
                if (isset($majors[$mCode])) {
                    $attachIds[] = $majors[$mCode];
                }
            }
            if (!empty($attachIds)) {
                $partner->majors()->sync($attachIds);
            }
        }
    }
}
