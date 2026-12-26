<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\HeroImageEditor;
use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Tests\TestCase;

class HeroImageEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_admin_can_upload_and_save_a_hero_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Judul hero',
        ]);

        Livewire::actingAs($admin)
            ->test(HeroImageEditor::class)
            ->call('openPicker')
            ->assertSet('showPicker', true)
            ->assertSee('1600 × 1200 px')
            ->set('photo', UploadedFile::fake()->image('hero.png', 1600, 1200))
            ->assertHasNoErrors()
            ->call('save')
            ->assertSet('showPicker', false)
            ->assertSee('Gambar hero berhasil disimpan.');

        $settings = CompanySetting::query()->firstOrFail();
        $imagePath = str_replace('/storage/', '', (string) parse_url($settings->hero_image_url, PHP_URL_PATH));

        $this->assertStringStartsWith('/storage/company-profile/', (string) parse_url($settings->hero_image_url, PHP_URL_PATH));
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_replacing_hero_image_deletes_the_previous_local_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $oldImagePath = 'company-profile/old-hero.png';
        Storage::disk('public')->put($oldImagePath, 'old hero image');
        CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Judul hero',
            'hero_image_url' => Storage::disk('public')->url($oldImagePath),
        ]);

        Livewire::actingAs($admin)
            ->test(HeroImageEditor::class)
            ->call('openPicker')
            ->set('photo', UploadedFile::fake()->image('hero.png', 1600, 1200))
            ->call('save')
            ->assertSet('saved', true);

        $settings = CompanySetting::query()->firstOrFail();
        $newImagePath = str_replace('/storage/', '', (string) parse_url($settings->hero_image_url, PHP_URL_PATH));

        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($newImagePath);
    }

    public function test_admin_can_choose_the_3d_object_without_losing_other_public_copy(): void
    {
        $settings = CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Judul hero',
            'public_content' => ['nav.about' => 'Profil'],
        ]);

        Livewire::actingAs(User::factory()->create())
            ->test(HeroImageEditor::class)
            ->call('openPicker')
            ->set('selectedObject', 'bowl')
            ->call('saveObject')
            ->assertHasNoErrors()
            ->assertSet('showPicker', false)
            ->assertSee('Objek 3D hero berhasil disimpan.');

        $this->assertEquals(
            ['nav.about' => 'Profil', 'hero.object' => 'bowl'],
            $settings->refresh()->public_content,
        );
        $this->get(route('home'))->assertOk()->assertSee('data-object="bowl" data-tint="#f2dc8c" data-hero-slot', false);
    }

    public function test_unknown_3d_object_is_rejected(): void
    {
        Livewire::actingAs(User::factory()->create())
            ->test(HeroImageEditor::class)
            ->set('selectedObject', 'cube')
            ->call('saveObject')
            ->assertHasErrors('selectedObject');

        $this->assertDatabaseCount('company_settings', 0);
    }

    public function test_removing_the_hero_image_deletes_the_local_file_and_brings_back_the_3d_object(): void
    {
        Storage::fake('public');
        $imagePath = 'company-profile/hero.png';
        Storage::disk('public')->put($imagePath, 'hero image');
        $imageUrl = Storage::disk('public')->url($imagePath);
        $settings = CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Judul hero',
            'hero_image_url' => $imageUrl,
        ]);

        Livewire::actingAs(User::factory()->create())
            ->test(HeroImageEditor::class, ['imageUrl' => $imageUrl])
            ->call('openPicker')
            ->assertSee('Hapus gambar')
            ->call('removeImage')
            ->assertSet('imageUrl', '')
            ->assertSet('showPicker', true)
            ->assertSee('Gambar hero sudah dihapus.')
            ->assertSee('Objek 3D');

        $this->assertNull($settings->refresh()->hero_image_url);
        Storage::disk('public')->assertMissing($imagePath);
        $this->get(route('home'))->assertOk()->assertSee('data-hero-slot', false);
    }

    public function test_hero_image_below_minimum_dimensions_is_rejected(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(HeroImageEditor::class)
            ->call('openPicker')
            ->set('photo', UploadedFile::fake()->image('too-small.png', 799, 500))
            ->assertHasErrors(['photo' => 'dimensions'])
            ->assertSee('Dimensi gambar harus minimal 800 × 500 px dan maksimal 6000 × 6000 px.');

        $this->assertDatabaseCount('company_settings', 0);
        Storage::disk('public')->assertDirectoryEmpty('company-profile');
    }

    public function test_hero_image_with_an_unsupported_format_is_rejected(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(HeroImageEditor::class)
            ->call('openPicker')
            ->set('photo', UploadedFile::fake()->create('unsafe.svg', 10, 'image/svg+xml'))
            ->assertHasErrors(['photo' => 'image']);

        $this->assertDatabaseCount('company_settings', 0);
        Storage::disk('public')->assertDirectoryEmpty('company-profile');
    }

    public function test_hero_image_over_five_megabytes_is_rejected(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(HeroImageEditor::class)
            ->call('openPicker')
            ->set('photo', UploadedFile::fake()->image('large.png', 1600, 1200)->size(5121))
            ->assertHasErrors(['photo' => 'max']);

        $this->assertDatabaseCount('company_settings', 0);
        Storage::disk('public')->assertDirectoryEmpty('company-profile');
    }

    public function test_unauthenticated_visitor_cannot_open_the_hero_image_editor(): void
    {
        Livewire::test(HeroImageEditor::class)->assertStatus(403);
    }

    public function test_client_cannot_modify_the_rendered_hero_image_url(): void
    {
        $admin = User::factory()->create();

        $this->expectException(CannotUpdateLockedPropertyException::class);

        Livewire::actingAs($admin)
            ->test(HeroImageEditor::class, ['imageUrl' => 'https://example.com/hero.jpg'])
            ->set('imageUrl', 'javascript:alert(1)');
    }
}
