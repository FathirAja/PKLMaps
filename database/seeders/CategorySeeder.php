<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Teknologi Informasi',
                'slug' => 'teknologi-informasi',
                'description' => 'Perusahaan software house, IT consulting, cloud & web developer.',
                'is_active' => true,
            ],
            [
                'name' => 'Industri Manufaktur',
                'slug' => 'industri-manufaktur',
                'description' => 'Pabrik perakitan, manufaktur presisi, otomasi & mesin industri.',
                'is_active' => true,
            ],
            [
                'name' => 'Digital & Kreatif',
                'slug' => 'digital-kreatif',
                'description' => 'Agensi periklanan, multimedia studio, animasi, dan desain komunikasi visual.',
                'is_active' => true,
            ],
            [
                'name' => 'Perbankan & Keuangan',
                'slug' => 'perbankan-keuangan',
                'description' => 'Bank, lembaga keuangan mikro, koperasi, dan asuransi.',
                'is_active' => true,
            ],
            [
                'name' => 'Perhotelan dan Pariwisata',
                'slug' => 'perhotelan-dan-pariwisata',
                'description' => 'Hotel, resort, pusat rekreasi, dan jasa akomodasi pariwisata.',
                'is_active' => true,
            ],
            [
                'name' => 'Instansi Pemerintah',
                'slug' => 'instansi-pemerintah',
                'description' => 'Dinas daerah, kantor kementerian, badan publik, dan BUMN/BUMD.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }
    }
}
