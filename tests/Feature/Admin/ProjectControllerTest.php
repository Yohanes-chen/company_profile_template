<?php

namespace Tests\Feature\Admin;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_a_project_image_and_keep_it_when_not_replaced(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.projects.create'))
            ->assertOk()
            ->assertSee('name="image"', false);

        $this->actingAs($admin)
            ->post(route('admin.projects.store'), [
                'title' => 'Proyek Baru',
                'description' => 'Deskripsi proyek.',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('project.png', 1200, 800),
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->firstOrFail();
        $imageUrl = $project->image_url;
        $imagePath = str_replace('/storage/', '', (string) parse_url($imageUrl, PHP_URL_PATH));

        $this->assertStringStartsWith('/storage/portfolio/', (string) parse_url($imageUrl, PHP_URL_PATH));
        Storage::disk('public')->assertExists($imagePath);

        $this->actingAs($admin)
            ->put(route('admin.projects.update', $project), [
                'title' => 'Proyek Diperbarui',
                'description' => 'Deskripsi proyek yang diperbarui.',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertSame($imageUrl, $project->fresh()->image_url);
    }

    public function test_admin_cannot_upload_an_unsupported_project_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), [
                'title' => 'Proyek Baru',
                'description' => 'Deskripsi proyek.',
                'sort_order' => 1,
                'image' => UploadedFile::fake()->create('unsafe.svg', 10, 'image/svg+xml'),
            ])
            ->assertRedirect(route('admin.projects.create'))
            ->assertSessionHasErrors(['image' => 'File gambar proyek harus berupa gambar.']);

        $this->assertDatabaseCount('projects', 0);
        Storage::disk('public')->assertDirectoryEmpty('portfolio');
    }

    public function test_replacing_project_image_deletes_the_previous_local_file(): void
    {
        Storage::fake('public');
        $oldImagePath = 'portfolio/old-project.png';
        Storage::disk('public')->put($oldImagePath, 'old project image');
        $project = Project::query()->create([
            'title' => 'Proyek Lama',
            'description' => 'Deskripsi lama.',
            'image_url' => Storage::disk('public')->url($oldImagePath),
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.projects.update', $project), [
                'title' => 'Proyek Baru',
                'description' => 'Deskripsi baru.',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('project.png', 1200, 800),
            ])
            ->assertRedirect(route('admin.projects.index'));

        $newImageUrl = $project->fresh()->image_url;
        $newImagePath = str_replace('/storage/', '', (string) parse_url($newImageUrl, PHP_URL_PATH));

        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($newImagePath);
    }

    public function test_replacing_external_project_image_does_not_delete_a_local_file(): void
    {
        Storage::fake('public');
        $externalImagePath = 'portfolio/external-project.png';
        Storage::disk('public')->put($externalImagePath, 'external project image');
        $project = Project::query()->create([
            'title' => 'Proyek Lama',
            'description' => 'Deskripsi lama.',
            'image_url' => 'https://cdn.example.test/storage/portfolio/external-project.png',
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.projects.update', $project), [
                'title' => 'Proyek Baru',
                'description' => 'Deskripsi baru.',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('project.png', 1200, 800),
            ])
            ->assertRedirect(route('admin.projects.index'));

        Storage::disk('public')->assertExists($externalImagePath);
    }

    public function test_admin_cannot_upload_a_project_image_over_five_megabytes(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), [
                'title' => 'Proyek Baru',
                'description' => 'Deskripsi proyek.',
                'sort_order' => 1,
                'image' => UploadedFile::fake()->image('large.png', 1200, 800)->size(5121),
            ])
            ->assertRedirect(route('admin.projects.create'))
            ->assertSessionHasErrors(['image' => 'Ukuran gambar proyek maksimal 5 MB.']);

        $this->assertDatabaseCount('projects', 0);
        Storage::disk('public')->assertDirectoryEmpty('portfolio');
    }
}
