<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

// Pemilik: P3. Butuh ekstensi PHP "gd" aktif (untuk UploadedFile::fake()->image()).
class HomeBrandPortfolioTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function cleanup(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }

    public function test_home_menampilkan_portofolio_dan_brand(): void
    {
        Portfolio::create(['title' => 'Akad Natural', 'image' => 'images/seed/portfolio-1.svg']);
        Brand::create(['name' => 'Wardah', 'logo' => 'images/seed/brand-1.svg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Akad Natural')
            ->assertSee('Wardah');
    }

    public function test_home_tetap_terbuka_saat_data_kosong(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_tamu_dialihkan_dari_halaman_admin(): void
    {
        $this->get(route('admin.brands.index'))->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('admin.portfolios.index'))->assertForbidden();
    }

    public function test_admin_bisa_menambah_brand_dengan_logo(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.brands.store'), [
                'name' => 'Brand Uji',
                'logo' => UploadedFile::fake()->image('logo.png', 100, 100),
            ])
            ->assertRedirect(route('admin.brands.index'));

        $brand = Brand::where('name', 'Brand Uji')->firstOrFail();
        $this->assertFileExists(public_path($brand->logo));
        $this->cleanup($brand->logo);
    }

    public function test_nama_brand_wajib_diisi(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.brands.store'), ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_gambar_portofolio_wajib_saat_tambah(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.portfolios.store'), ['title' => 'Tanpa Gambar'])
            ->assertSessionHasErrors('image');
    }

    public function test_admin_bisa_edit_dan_hapus_portofolio(): void
    {
        $admin = $this->admin();
        $portfolio = Portfolio::create(['title' => 'Lama', 'image' => 'images/seed/portfolio-1.svg']);

        $this->actingAs($admin)
            ->put(route('admin.portfolios.update', $portfolio), ['title' => 'Baru'])
            ->assertRedirect(route('admin.portfolios.index'));
        $this->assertSame('Baru', $portfolio->fresh()->title);

        $this->actingAs($admin)
            ->delete(route('admin.portfolios.destroy', $portfolio))
            ->assertRedirect(route('admin.portfolios.index'));
        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);

        // gambar seed tidak boleh ikut terhapus
        $this->assertFileExists(public_path('images/seed/portfolio-1.svg'));
    }
}
