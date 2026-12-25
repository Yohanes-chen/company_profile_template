<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\InlineEditor;
use App\Models\CompanySetting;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InlineEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_admin_can_save_public_copy_and_the_homepage_escapes_it(): void
    {
        $admin = User::factory()->create();
        CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Solusi untuk bisnis',
        ]);

        Livewire::actingAs($admin)
            ->test(InlineEditor::class, [
                'recordType' => 'content',
                'field' => 'nav.about',
                'value' => 'Tentang',
            ])
            ->call('startEditing')
            ->set('draft', "<script>alert('x')</script>")
            ->call('save')
            ->assertSet('value', "<script>alert('x')</script>")
            ->assertSet('editing', false);

        $this->assertSame(
            "<script>alert('x')</script>",
            CompanySetting::query()->firstOrFail()->public_content['nav.about'],
        );

        $this->get('/')
            ->assertOk()
            ->assertSee("<script>alert('x')</script>")
            ->assertDontSee('<x-site-text', false)
            ->assertDontSee("<script>alert('x')</script>", false);
    }

    public function test_authenticated_admin_can_edit_service_and_project_copy(): void
    {
        $admin = User::factory()->create();
        $service = Service::query()->create([
            'title' => 'Judul layanan lama',
            'description' => 'Deskripsi layanan lama.',
        ]);
        $project = Project::query()->create([
            'title' => 'Judul proyek',
            'description' => 'Deskripsi proyek lama.',
        ]);

        Livewire::actingAs($admin)
            ->test(InlineEditor::class, [
                'recordType' => 'service',
                'recordId' => $service->id,
                'field' => 'title',
                'value' => $service->title,
            ])
            ->call('startEditing')
            ->set('draft', 'Strategi digital')
            ->call('save')
            ->assertSet('value', 'Strategi digital');

        Livewire::actingAs($admin)
            ->test(InlineEditor::class, [
                'recordType' => 'project',
                'recordId' => $project->id,
                'field' => 'description',
                'value' => $project->description,
            ])
            ->call('startEditing')
            ->set('draft', 'Identitas baru untuk bisnis lokal.')
            ->call('save')
            ->assertSet('value', 'Identitas baru untuk bisnis lokal.');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Strategi digital',
        ]);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'description' => 'Identitas baru untuk bisnis lokal.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Strategi digital')
            ->assertSee('Identitas baru untuk bisnis lokal.');
    }

    public function test_unauthenticated_visitor_cannot_start_editing_public_copy(): void
    {
        Livewire::test(InlineEditor::class, [
            'recordType' => 'content',
            'field' => 'nav.about',
            'value' => 'Tentang',
        ])
            ->call('startEditing')
            ->assertStatus(403);
    }
}
