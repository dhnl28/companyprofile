<?php

namespace Tests\Feature;

use App\Models\ProductService;
use Database\Seeders\ProductServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_can_run_twice_without_duplicate_products(): void
    {
        $this->seed(ProductServiceSeeder::class);
        $this->seed(ProductServiceSeeder::class);

        $this->assertDatabaseCount('product_services', 10);
        $this->assertSame(10, ProductService::query()->distinct()->count('image'));

        $productService = ProductService::query()->where('slug', 'tahapan')->firstOrFail();
        $this->assertIsArray($productService->features);
        $this->assertTrue($productService->is_active);
    }

    public function test_catalog_only_displays_active_products(): void
    {
        $this->seed(ProductServiceSeeder::class);
        ProductService::query()->where('slug', 'tapres')->update(['is_active' => false]);

        $this->get(route('product-services.index'))
            ->assertOk()
            ->assertViewHas('productServices', fn ($products) =>
                $products->count() === 9 && ! $products->contains('slug', 'tapres'))
            ->assertSee('Tahapan Xpresi');
    }

    public function test_product_detail_is_found_by_slug(): void
    {
        $this->seed(ProductServiceSeeder::class);

        $this->get(route('product-services.show', ['slug' => 'tahapan-xpresi']))
            ->assertOk()
            ->assertViewHas('productService', fn ($product) => $product->slug === 'tahapan-xpresi')
            ->assertSee('Tahapan Xpresi')
            ->assertSee('Fitur utama');
    }

    public function test_missing_slug_returns_404(): void
    {
        $this->get(route('product-services.show', ['slug' => 'produk-tidak-ada']))
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_inactive_product_cannot_be_opened_directly(): void
    {
        $this->seed(ProductServiceSeeder::class);
        ProductService::query()->where('slug', 'tahapan')->update(['is_active' => false]);

        $this->get(route('product-services.show', ['slug' => 'tahapan']))
            ->assertNotFound();
    }

    public function test_empty_catalog_displays_a_message(): void
    {
        $this->get(route('product-services.index'))
            ->assertOk()
            ->assertSee('Produk dan layanan belum tersedia.');
    }

    public function test_product_text_is_escaped_in_blade(): void
    {
        $this->seed(ProductServiceSeeder::class);
        ProductService::query()->where('slug', 'tahapan')->update([
            'description' => '<script>alert("test")</script>',
        ]);

        $this->get(route('product-services.show', ['slug' => 'tahapan']))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("test")</script>', false);
    }
}
