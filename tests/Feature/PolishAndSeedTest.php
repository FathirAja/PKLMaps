<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MajorSeeder;
use Database\Seeders\PartnerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolishAndSeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_runs_idempotently(): void
    {
        // First run
        $this->seed(DatabaseSeeder::class);
        $partnerCountFirst = Partner::count();
        $categoryCountFirst = Category::count();
        $majorCountFirst = Major::count();

        $this->assertGreaterThan(0, $partnerCountFirst);
        $this->assertGreaterThan(0, $categoryCountFirst);
        $this->assertGreaterThan(0, $majorCountFirst);

        // Second run must not create duplicates
        $this->seed(DatabaseSeeder::class);
        $this->assertEquals($partnerCountFirst, Partner::count());
        $this->assertEquals($categoryCountFirst, Category::count());
        $this->assertEquals($majorCountFirst, Major::count());
    }

    public function test_public_pages_have_seo_and_opengraph_meta_tags(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('<title>Beranda — PKLMaps</title>', false)
            ->assertSee('property="og:site_name" content="PKLMaps"', false)
            ->assertSee('name="description"', false)
            ->assertSee('favicon.svg');
    }

    public function test_partner_profile_has_dynamic_seo_and_opengraph_tags(): void
    {
        $this->seed(DatabaseSeeder::class);

        $partner = Partner::where('is_active', true)->first();
        $this->assertNotNull($partner);

        $response = $this->get('/partners/' . $partner->slug);
        $response->assertOk()
            ->assertSee("<title>{$partner->name} — PKLMaps</title>", false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false);
    }

    public function test_custom_404_error_page_renders(): void
    {
        $response = $this->get('/partners/non-existent-partner-slug-xyz');
        $response->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('404');
    }
}
