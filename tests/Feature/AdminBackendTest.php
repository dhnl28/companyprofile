<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_redirect_guests_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_can_manage_company_profiles(): void
    {
        $this->actingAs($this->createAdmin());

        $this->post(route('admin.profiles.store'), [
            'name' => 'Contoh Perusahaan',
            'about' => 'Tentang perusahaan',
            'email' => 'info@example.test',
        ])->assertRedirect(route('admin.profiles.index'));

        $profile = CompanyProfile::firstOrFail();
        $this->assertDatabaseHas('company_profiles', [
            'id' => $profile->id,
            'name' => 'Contoh Perusahaan',
        ]);

        $this->put(route('admin.profiles.update', $profile), [
            'name' => 'Perusahaan Diperbarui',
            'about' => 'Deskripsi diperbarui',
        ])->assertRedirect(route('admin.profiles.index'));

        $this->assertDatabaseHas('company_profiles', [
            'id' => $profile->id,
            'name' => 'Perusahaan Diperbarui',
        ]);

        $this->delete(route('admin.profiles.destroy', $profile))
            ->assertRedirect(route('admin.profiles.index'));

        $this->assertDatabaseMissing('company_profiles', ['id' => $profile->id]);
    }

    public function test_authenticated_admin_can_manage_gallery_images(): void
    {
        $this->actingAs($this->createAdmin());
        Storage::fake('public');

        $this->post(route('admin.galleries.store'), [
            'title' => 'Foto Acara',
            'image' => UploadedFile::fake()->image('acara.jpg'),
        ])->assertSessionHas('success');

        $gallery = \App\Models\Gallery::firstOrFail();
        Storage::disk('public')->assertExists($gallery->image);
        $this->get(route('storage.public', ['path' => $gallery->image]))->assertOk();

        $this->put(route('admin.galleries.update', $gallery->id), [
            'title' => 'Foto Acara Terbaru',
            'image' => UploadedFile::fake()->image('acara-baru.jpg'),
        ])->assertRedirect(route('admin.galleries'));

        $gallery->refresh();
        $this->assertSame('Foto Acara Terbaru', $gallery->title);
        Storage::disk('public')->assertExists($gallery->image);

        $this->delete(route('admin.galleries.delete', $gallery->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing($gallery->image);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
        ]);
    }
}
