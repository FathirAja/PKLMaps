<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinalQaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@pklmaps.com')->first();
    }

    public function test_all_public_endpoints_respond_with_200_and_contain_branding(): void
    {
        $endpoints = ['/', '/map', '/partners', '/about', '/login'];

        foreach ($endpoints as $url) {
            $response = $this->get($url);
            $response->assertOk()
                ->assertSee('PKLMaps');
        }
    }

    public function test_active_partner_profile_and_google_maps_url(): void
    {
        $partner = Partner::where('is_active', true)->first();
        $this->assertNotNull($partner);

        $response = $this->get('/partners/' . $partner->slug);
        $response->assertOk()
            ->assertSee($partner->name)
            ->assertSee('Google Maps');
    }

    public function test_inactive_partner_cannot_be_viewed_publicly(): void
    {
        $partner = Partner::where('is_active', true)->first();
        $partner->update(['is_active' => false]);

        $this->get('/partners/' . $partner->slug)
            ->assertNotFound();

        $this->get('/map')
            ->assertDontSee($partner->name);

        $this->get('/partners')
            ->assertDontSee($partner->name);
    }

    public function test_combined_search_and_filters_flow(): void
    {
        $category = Category::where('slug', 'teknologi-informasi')->first();
        $major = Major::where('code', 'RPL')->first();

        $response = $this->get('/map?search=Maja&category=' . $category->id . '&major=' . $major->id);
        $response->assertOk()
            ->assertSee('PT Maja Teknologi Nusantara')
            ->assertDontSee('Grand Maja Hotel');
    }

    public function test_admin_dashboard_metrics_and_routes_protection(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertOk()
            ->assertSee('Total Tempat')
            ->assertSee('Tempat Aktif')
            ->assertSee('Dashboard');
    }

    public function test_category_deletion_protection(): void
    {
        $categoryWithPartners = Category::has('partners')->first();
        $this->assertNotNull($categoryWithPartners);

        $response = $this->actingAs($this->admin)->delete('/admin/categories/' . $categoryWithPartners->id);
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $categoryWithPartners->id]);
    }
}
