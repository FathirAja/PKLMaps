<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;
    private Major $major;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@pklmaps.com',
        ]);

        $this->category = Category::create([
            'name' => 'Teknologi Informasi',
            'slug' => 'teknologi-informasi',
            'is_active' => true,
        ]);

        $this->major = Major::create([
            'name' => 'Rekayasa Perangkat Lunak',
            'code' => 'RPL',
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_access_any_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/partners')->assertRedirect('/login');
        $this->get('/admin/partners/create')->assertRedirect('/login');
        $this->get('/admin/categories')->assertRedirect('/login');
        $this->get('/admin/majors')->assertRedirect('/login');
    }

    public function test_admin_can_view_partner_list(): void
    {
        Partner::create([
            'category_id' => $this->category->id,
            'name' => 'PT Mitra Satu',
            'slug' => 'pt-mitra-satu',
            'description' => 'Deskripsi mitra',
            'address' => 'Jl. Kaliurang Km 5',
            'latitude' => -7.75,
            'longitude' => 110.38,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/partners')
            ->assertOk()
            ->assertSee('PT Mitra Satu');
    }

    public function test_admin_can_create_partner_with_logo_and_majors(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('logo.png');

        $response = $this->actingAs($this->admin)->post('/admin/partners', [
            'name' => 'PT Inovasi Cemerlang',
            'category_id' => $this->category->id,
            'description' => 'Perusahaan pengembangan AI',
            'address' => 'Jl. Gejayan No. 10',
            'latitude' => -7.7600,
            'longitude' => 110.3900,
            'phone' => '08123456789',
            'email' => 'contact@inovasi.com',
            'website' => 'https://inovasi.com',
            'logo' => $file,
            'majors' => [$this->major->id],
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/partners');
        $response->assertSessionHas('success');

        $partner = Partner::where('name', 'PT Inovasi Cemerlang')->first();
        $this->assertNotNull($partner);
        $this->assertEquals('pt-inovasi-cemerlang', $partner->slug);
        $this->assertTrue($partner->is_active);
        $this->assertCount(1, $partner->majors);

        Storage::disk('public')->assertExists($partner->logo);
    }

    public function test_partner_validation_rejects_invalid_coordinates(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/partners', [
            'name' => 'PT Invalid',
            'category_id' => $this->category->id,
            'description' => 'Deskripsi',
            'address' => 'Alamat',
            'latitude' => 150.0, // invalid: must be between -90 and 90
            'longitude' => 200.0, // invalid: must be between -180 and 180
        ]);

        $response->assertSessionHasErrors(['latitude', 'longitude']);
    }

    public function test_admin_can_update_partner_and_replace_logo(): void
    {
        Storage::fake('public');

        $oldFile = UploadedFile::fake()->image('old_logo.png');
        $oldPath = $oldFile->store('partners', 'public');

        $partner = Partner::create([
            'category_id' => $this->category->id,
            'name' => 'PT Lama',
            'slug' => 'pt-lama',
            'description' => 'Deskripsi lama',
            'address' => 'Alamat lama',
            'latitude' => -7.77,
            'longitude' => 110.37,
            'logo' => $oldPath,
            'is_active' => true,
        ]);

        $newFile = UploadedFile::fake()->image('new_logo.png');

        $response = $this->actingAs($this->admin)->put("/admin/partners/{$partner->id}", [
            'name' => 'PT Baru Sukses',
            'category_id' => $this->category->id,
            'description' => 'Deskripsi baru',
            'address' => 'Alamat baru',
            'latitude' => -7.78,
            'longitude' => 110.36,
            'logo' => $newFile,
            'is_active' => '0',
            'majors' => [],
        ]);

        $response->assertRedirect('/admin/partners');
        $response->assertSessionHas('success');

        $partner->refresh();
        $this->assertEquals('PT Baru Sukses', $partner->name);
        $this->assertFalse($partner->is_active);

        // Old logo deleted, new logo exists
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($partner->logo);
    }

    public function test_admin_can_delete_partner_and_cleanup_files(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('partner_logo.png');
        $path = $file->store('partners', 'public');

        $partner = Partner::create([
            'category_id' => $this->category->id,
            'name' => 'PT Akan Dihapus',
            'slug' => 'pt-akan-dihapus',
            'description' => 'Deskripsi',
            'address' => 'Alamat',
            'latitude' => -7.77,
            'longitude' => 110.37,
            'logo' => $path,
            'is_active' => true,
        ]);
        $partner->majors()->attach([$this->major->id]);

        $response = $this->actingAs($this->admin)->delete("/admin/partners/{$partner->id}");

        $response->assertRedirect('/admin/partners');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('partners', ['id' => $partner->id]);
        $this->assertDatabaseMissing('major_partner', ['partner_id' => $partner->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_admin_category_crud(): void
    {
        // Create
        $response = $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => 'Manufaktur & Otomotif',
            'description' => 'Bidang otomotif',
            'is_active' => '1',
        ]);
        $response->assertRedirect('/admin/categories');
        $category = Category::where('name', 'Manufaktur & Otomotif')->first();
        $this->assertNotNull($category);
        $this->assertEquals('manufaktur-otomotif', $category->slug);

        // Update
        $response = $this->actingAs($this->admin)->put("/admin/categories/{$category->id}", [
            'name' => 'Manufaktur Modern',
            'description' => 'Bidang manufaktur modern',
        ]);
        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Manufaktur Modern']);

        // Delete empty category
        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$category->id}");
        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_cannot_be_deleted_when_has_partners(): void
    {
        Partner::create([
            'category_id' => $this->category->id,
            'name' => 'PT Terkait Kategori',
            'slug' => 'pt-terkait-kategori',
            'description' => 'Deskripsi',
            'address' => 'Alamat',
            'latitude' => -7.75,
            'longitude' => 110.38,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$this->category->id}");

        $response->assertSessionHas('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh partner.');
        $this->assertDatabaseHas('categories', ['id' => $this->category->id]);
    }

    public function test_admin_major_crud(): void
    {
        // Create
        $response = $this->actingAs($this->admin)->post('/admin/majors', [
            'name' => 'Teknik Komputer Jaringan',
            'code' => 'TKJ',
            'description' => 'Jaringan komputer',
            'is_active' => '1',
        ]);
        $response->assertRedirect('/admin/majors');
        $major = Major::where('code', 'TKJ')->first();
        $this->assertNotNull($major);

        // Update
        $response = $this->actingAs($this->admin)->put("/admin/majors/{$major->id}", [
            'name' => 'Teknik Komputer & Jaringan',
            'code' => 'TKJ',
            'description' => 'Revisi deskripsi',
        ]);
        $response->assertRedirect('/admin/majors');
        $this->assertDatabaseHas('majors', ['name' => 'Teknik Komputer & Jaringan']);

        // Delete major
        $response = $this->actingAs($this->admin)->delete("/admin/majors/{$major->id}");
        $response->assertRedirect('/admin/majors');
        $this->assertDatabaseMissing('majors', ['id' => $major->id]);
    }

    public function test_partner_toggled_inactive_is_hidden_from_public_map_and_profile(): void
    {
        $partner = Partner::create([
            'category_id' => $this->category->id,
            'name' => 'PT Live Toggle',
            'slug' => 'pt-live-toggle',
            'description' => 'Akan dinonaktifkan',
            'address' => 'Jl. Magelang',
            'latitude' => -7.75,
            'longitude' => 110.38,
            'is_active' => true,
        ]);

        // Visible on public map
        $this->get('/map')->assertSee('PT Live Toggle');
        $this->get('/partners/' . $partner->slug)->assertOk();

        // Admin updates is_active to 0
        $this->actingAs($this->admin)->put("/admin/partners/{$partner->id}", [
            'name' => 'PT Live Toggle',
            'category_id' => $this->category->id,
            'description' => 'Akan dinonaktifkan',
            'address' => 'Jl. Magelang',
            'latitude' => -7.75,
            'longitude' => 110.38,
            'is_active' => '0',
            'majors' => [],
        ]);

        // Hidden from public map and 404 on profile
        $this->get('/map')->assertDontSee('PT Live Toggle');
        $this->get('/partners/' . $partner->slug)->assertNotFound();
    }
}
