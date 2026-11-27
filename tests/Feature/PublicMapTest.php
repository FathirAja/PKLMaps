<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMapTest extends TestCase
{
    use RefreshDatabase;

    private Category $techCategory;
    private Category $manufactureCategory;
    private Major $rplMajor;
    private Major $tkjMajor;
    private Partner $activePartner1;
    private Partner $activePartner2;
    private Partner $inactivePartner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->techCategory = Category::create([
            'name' => 'Teknologi Informasi',
            'slug' => 'teknologi-informasi',
            'description' => 'Sektor teknologi',
            'is_active' => true,
        ]);

        $this->manufactureCategory = Category::create([
            'name' => 'Manufaktur',
            'slug' => 'manufaktur',
            'description' => 'Sektor manufaktur',
            'is_active' => true,
        ]);

        $this->rplMajor = Major::create([
            'name' => 'Rekayasa Perangkat Lunak',
            'code' => 'RPL',
            'description' => 'Software engineering',
            'is_active' => true,
        ]);

        $this->tkjMajor = Major::create([
            'name' => 'Teknik Komputer Jaringan',
            'code' => 'TKJ',
            'description' => 'Network engineering',
            'is_active' => true,
        ]);

        $this->activePartner1 = Partner::create([
            'category_id' => $this->techCategory->id,
            'name' => 'PT Solusi Digital Kreatif',
            'slug' => 'pt-solusi-digital-kreatif',
            'description' => 'Software house fokus aplikasi web',
            'address' => 'Jl. Malioboro No. 10, Yogyakarta',
            'latitude' => -7.7956,
            'longitude' => 110.3695,
            'is_active' => true,
        ]);
        $this->activePartner1->majors()->attach([$this->rplMajor->id]);

        $this->activePartner2 = Partner::create([
            'category_id' => $this->manufactureCategory->id,
            'name' => 'CV Logam Presisi',
            'slug' => 'cv-logam-presisi',
            'description' => 'Bengkel manufaktur permesinan',
            'address' => 'Jl. Bantul Km 5, Yogyakarta',
            'latitude' => -7.8200,
            'longitude' => 110.3500,
            'is_active' => true,
        ]);
        $this->activePartner2->majors()->attach([$this->tkjMajor->id]);

        $this->inactivePartner = Partner::create([
            'category_id' => $this->techCategory->id,
            'name' => 'PT Mitra Nonaktif',
            'slug' => 'pt-mitra-nonaktif',
            'description' => 'Perusahaan sedang tutup kerjasama',
            'address' => 'Jl. Solo Km 9, Yogyakarta',
            'latitude' => -7.7800,
            'longitude' => 110.4000,
            'is_active' => false,
        ]);
        $this->inactivePartner->majors()->attach([$this->rplMajor->id]);
    }

    public function test_map_page_is_accessible_publicly(): void
    {
        $response = $this->get('/map');

        $response->assertOk()
            ->assertViewIs('map.index')
            ->assertSee('Peta Tempat PKL')
            ->assertSee('PT Solusi Digital Kreatif');
    }

    public function test_inactive_partners_do_not_appear_on_map_or_list(): void
    {
        $response = $this->get('/map');

        $response->assertOk()
            ->assertDontSee('PT Mitra Nonaktif');

        $this->get('/partners/' . $this->inactivePartner->slug)
            ->assertNotFound();
    }

    public function test_search_partner_by_name(): void
    {
        $response = $this->get('/map?search=Digital');

        $response->assertOk()
            ->assertSee('PT Solusi Digital Kreatif')
            ->assertDontSee('CV Logam Presisi');
    }

    public function test_filter_by_category(): void
    {
        $response = $this->get('/map?category=' . $this->manufactureCategory->id);

        $response->assertOk()
            ->assertSee('CV Logam Presisi')
            ->assertDontSee('PT Solusi Digital Kreatif');
    }

    public function test_filter_by_major(): void
    {
        $response = $this->get('/map?major=' . $this->rplMajor->id);

        $response->assertOk()
            ->assertSee('PT Solusi Digital Kreatif')
            ->assertDontSee('CV Logam Presisi');
    }

    public function test_combination_of_search_category_and_major(): void
    {
        $response = $this->get('/map?search=Solusi&category=' . $this->techCategory->id . '&major=' . $this->rplMajor->id);

        $response->assertOk()
            ->assertSee('PT Solusi Digital Kreatif')
            ->assertDontSee('CV Logam Presisi');

        // Mismatch combination returns empty state
        $mismatch = $this->get('/map?search=Solusi&category=' . $this->manufactureCategory->id);
        $mismatch->assertOk()
            ->assertSee('Tempat tidak ditemukan')
            ->assertDontSee('PT Solusi Digital Kreatif');
    }

    public function test_partner_profile_url_uses_slug(): void
    {
        $response = $this->get('/partners/' . $this->activePartner1->slug);

        $response->assertOk()
            ->assertSee('PT Solusi Digital Kreatif')
            ->assertSee('Teknologi Informasi')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Jl. Malioboro No. 10, Yogyakarta');
    }

    public function test_invalid_or_null_coordinates_do_not_break_map(): void
    {
        Partner::create([
            'category_id' => $this->techCategory->id,
            'name' => 'PT No Coordinates',
            'slug' => 'pt-no-coordinates',
            'description' => 'Mitra tanpa koordinat',
            'address' => 'Alamat belum disurvei',
            'latitude' => 0.0,
            'longitude' => 0.0,
            'is_active' => true,
        ]);

        $response = $this->get('/map');

        $response->assertOk()
            ->assertSee('PT No Coordinates');
    }
}
