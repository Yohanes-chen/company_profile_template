<?php

namespace Tests\Feature\Admin;

use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanySettingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_company_logo_and_hero_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('name="logo"', false)
            ->assertSee('name="hero_image"', false);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'company_name' => 'Perusahaan Baru',
                'hero_title' => 'Mulai bertumbuh.',
                'logo' => UploadedFile::fake()->image('logo.png'),
                'hero_image' => UploadedFile::fake()->image('hero.png', 1600, 1200),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $settings = CompanySetting::query()->firstOrFail();
        $logoPath = str_replace('/storage/', '', (string) parse_url($settings->logo_url, PHP_URL_PATH));
        $heroPath = str_replace('/storage/', '', (string) parse_url($settings->hero_image_url, PHP_URL_PATH));

        $this->assertStringStartsWith('/storage/company-profile/', (string) parse_url($settings->logo_url, PHP_URL_PATH));
        $this->assertStringStartsWith('/storage/company-profile/', (string) parse_url($settings->hero_image_url, PHP_URL_PATH));
        Storage::disk('public')->assertExists($logoPath);
        Storage::disk('public')->assertExists($heroPath);
    }

    public function test_admin_can_save_settings_without_replacing_existing_images(): void
    {
        $admin = User::factory()->create();
        CompanySetting::query()->create([
            'company_name' => 'Perusahaan Lama',
            'hero_title' => 'Judul lama',
            'logo_url' => 'https://example.com/logo.png',
            'hero_image_url' => 'https://example.com/hero.png',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'company_name' => 'Perusahaan Baru',
                'hero_title' => 'Judul baru',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $settings = CompanySetting::query()->firstOrFail();

        $this->assertSame('https://example.com/logo.png', $settings->logo_url);
        $this->assertSame('https://example.com/hero.png', $settings->hero_image_url);
    }

    public function test_replacing_company_images_deletes_old_local_files_but_not_external_files(): void
    {
        Storage::fake('public');
        $oldHeroPath = 'company-profile/old-hero.png';
        $externalLogoPath = 'company-profile/external-logo.png';
        Storage::disk('public')->put($oldHeroPath, 'old hero');
        Storage::disk('public')->put($externalLogoPath, 'external logo');

        CompanySetting::query()->create([
            'company_name' => 'Perusahaan Lama',
            'hero_title' => 'Judul lama',
            'logo_url' => 'https://cdn.example.test/storage/company-profile/external-logo.png',
            'hero_image_url' => Storage::disk('public')->url($oldHeroPath),
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), [
                'company_name' => 'Perusahaan Baru',
                'hero_title' => 'Judul baru',
                'logo' => UploadedFile::fake()->image('logo.png'),
                'hero_image' => UploadedFile::fake()->image('hero.png', 1600, 1200),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $settings = CompanySetting::query()->firstOrFail();
        $newLogoPath = str_replace('/storage/', '', (string) parse_url($settings->logo_url, PHP_URL_PATH));
        $newHeroPath = str_replace('/storage/', '', (string) parse_url($settings->hero_image_url, PHP_URL_PATH));

        Storage::disk('public')->assertMissing($oldHeroPath);
        Storage::disk('public')->assertExists($externalLogoPath);
        Storage::disk('public')->assertExists($newLogoPath);
        Storage::disk('public')->assertExists($newHeroPath);
    }

    public function test_company_image_is_kept_while_another_setting_still_uses_it(): void
    {
        Storage::fake('public');
        $sharedPath = 'company-profile/shared-image.png';
        $sharedUrl = Storage::disk('public')->url($sharedPath);
        Storage::disk('public')->put($sharedPath, 'shared image');
        CompanySetting::query()->create([
            'company_name' => 'Perusahaan Lama',
            'hero_title' => 'Judul lama',
            'logo_url' => $sharedUrl,
            'hero_image_url' => $sharedUrl,
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), [
                'company_name' => 'Perusahaan Baru',
                'hero_title' => 'Judul baru',
                'hero_image' => UploadedFile::fake()->image('hero.png', 1600, 1200),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        Storage::disk('public')->assertExists($sharedPath);
    }

    public function test_admin_cannot_upload_an_unsupported_company_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'company_name' => 'Perusahaan Baru',
                'hero_title' => 'Mulai bertumbuh.',
                'logo' => UploadedFile::fake()->create('unsafe.svg', 10, 'image/svg+xml'),
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors(['logo' => 'File logo harus berupa gambar.']);

        $this->assertDatabaseCount('company_settings', 0);
        Storage::disk('public')->assertDirectoryEmpty('company-profile');
    }

    public function test_admin_cannot_upload_a_hero_image_below_minimum_dimensions(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'company_name' => 'Perusahaan Baru',
                'hero_title' => 'Mulai bertumbuh.',
                'hero_image' => UploadedFile::fake()->image('hero.png', 799, 500),
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors(['hero_image' => 'Dimensi gambar hero harus minimal 800 × 500 px dan maksimal 6000 × 6000 px.']);

        $this->assertDatabaseCount('company_settings', 0);
        Storage::disk('public')->assertDirectoryEmpty('company-profile');
    }
}
