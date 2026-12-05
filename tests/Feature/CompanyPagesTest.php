<?php

namespace Tests\Feature;

use App\Models\ProductService;
use Database\Seeders\ProductServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_main_pages_have_the_four_navigation_links(): void
    {
        foreach (['home', 'profile', 'product-services.index', 'contact'] as $routeName) {
            $response = $this->get(route($routeName))->assertOk();

            foreach (['Beranda', 'Profil Perusahaan', 'Produk &amp; Layanan', 'Kontak'] as $label) {
                $response->assertSee($label, false);
            }

            $response->assertSee('Bukan website resmi PT Bank Central Asia Tbk.');
        }
    }

    public function test_articles_and_gallery_are_public_pages(): void
    {
        $this->assertSame('/artikel', parse_url(route('articles.index'), PHP_URL_PATH));
        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee(route('articles.index'), false);

        $this->assertSame('/galeri', parse_url(route('gallery.index'), PHP_URL_PATH));
        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee(route('gallery.index'), false);
    }

    public function test_home_shows_only_active_selected_products(): void
    {
        $this->seed(ProductServiceSeeder::class);

        $this->get(route('home'))->assertOk()
            ->assertViewHas('productServices', fn ($products) => $products->count() === 3);

        ProductService::query()->where('slug', 'mybca')->update(['is_active' => false]);
        $this->get(route('home'))->assertOk()
            ->assertViewHas('productServices', fn ($products) =>
                $products->count() === 2 && ! $products->contains('slug', 'mybca'));
    }

    public function test_home_handles_an_empty_database(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Produk dan layanan belum tersedia.');
    }

    public function test_seeded_products_have_different_local_image_files(): void
    {
        $this->seed(ProductServiceSeeder::class);
        $hashes = [];

        foreach (ProductService::all() as $productService) {
            $path = public_path($productService->image);
            $this->assertFileExists($path);
            $dimensions = getimagesize($path);
            $this->assertNotFalse($dimensions, 'Gambar produk harus valid.');
            $this->assertGreaterThanOrEqual(375, $dimensions[0]);
            $this->assertStringStartsWith('https://www.bca.co.id/', $productService->source_url);
            $hashes[] = hash_file('sha256', $path);
        }

        $this->assertCount(10, array_unique($hashes));
    }

    public function test_official_assets_match_the_recorded_source_files(): void
    {
        $assets = json_decode(file_get_contents(base_path('docs/asset-sources.json')), true, flags: JSON_THROW_ON_ERROR);

        foreach ($assets as $asset) {
            $path = public_path($asset['local_path']);
            $this->assertFileExists($path);
            $this->assertContains(parse_url($asset['source_url'], PHP_URL_HOST), ['www.bca.co.id', 'pustaka.bca.co.id']);
            $this->assertSame($asset['sha256'], hash_file('sha256', $path));
        }

        $this->get(route('home'))->assertOk()
            ->assertSee(asset('images/brand/bca-logo-white.svg'), false)
            ->assertSee(asset('images/company/menara-bca.jpg'), false)
            ->assertSee(asset('images/brand/favicon-bca.png'), false);
    }

    public function test_all_seeded_product_details_can_be_opened(): void
    {
        $this->seed(ProductServiceSeeder::class);

        foreach (ProductService::all() as $productService) {
            $this->get(route('product-services.show', ['slug' => $productService->slug]))
                ->assertOk()
                ->assertSee($productService->name)
                ->assertSee(asset($productService->image), false);
        }
    }

    public function test_uploaded_product_images_use_the_public_storage_url(): void
    {
        $this->seed(ProductServiceSeeder::class);
        $productService = ProductService::firstOrFail();
        $productService->update(['image' => 'products/uploaded-product.jpg']);

        $imageUrl = asset('storage/products/uploaded-product.jpg');

        $this->get(route('home'))->assertOk()->assertSee($imageUrl, false);
        $this->get(route('product-services.show', ['slug' => $productService->slug]))
            ->assertOk()
            ->assertSee($imageUrl, false);
    }

    public function test_contact_uses_verified_contact_links(): void
    {
        $this->get(route('contact'))->assertOk()
            ->assertSee('tel:1500888', false)
            ->assertSee('mailto:halobca@bca.co.id', false)
            ->assertSee('https://wa.me/628111500998', false);
    }

    public function test_unknown_page_returns_the_custom_404(): void
    {
        $this->get('/halaman-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }
}
