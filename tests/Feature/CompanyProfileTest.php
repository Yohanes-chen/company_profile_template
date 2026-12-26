<?php

namespace Tests\Feature;

use App\Livewire\Admin\InlineEditor;
use App\Models\CompanySetting;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_company_content_and_only_active_items(): void
    {
        CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Solusi untuk bisnis',
        ]);
        Service::query()->create([
            'title' => 'Layanan aktif',
            'description' => 'Deskripsi layanan aktif.',
            'is_active' => true,
        ]);
        Service::query()->create([
            'title' => 'Layanan tersembunyi',
            'description' => 'Deskripsi layanan tersembunyi.',
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Contoh Perusahaan')
            ->assertSee('Solusi untuk bisnis')
            ->assertSee('Layanan aktif')
            ->assertDontSee('Layanan tersembunyi')
            ->assertDontSee('Admin');
    }

    public function test_homepage_shows_the_3d_object_until_a_hero_image_is_set(): void
    {
        $settings = CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Solusi untuk bisnis',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-hero-slot', false)
            ->assertDontSee('data-hero-frame', false);

        $settings->update(['hero_image_url' => 'https://example.com/hero.jpg']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://example.com/hero.jpg')
            ->assertSee('data-hero-frame', false)
            ->assertDontSee('data-hero-slot', false);
    }

    public function test_live_edit_page_leaves_out_scroll_effects_and_the_scroll_tracker(): void
    {
        $this->get(route('home'))
            ->assertSee('js/scroll-effects.js', false)
            ->assertSee('data-dock', false);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.live-edit'))
            ->assertOk()
            ->assertDontSee('js/scroll-effects.js', false)
            ->assertDontSee('data-dock', false);
    }

    public function test_contact_form_stores_a_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'phone' => '+628123456789',
            'subject' => 'Kerja sama',
            'message' => 'Saya ingin membahas proyek baru.',
        ])->assertRedirect(route('home').'#contact');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'subject' => 'Kerja sama',
            'is_read' => false,
        ]);
    }

    public function test_contact_success_page_disables_smooth_scrolling(): void
    {
        $this->withSession(['contact_sent' => true])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('class="contact-submitted"', false);
    }

    public function test_admin_routes_require_authentication_and_allow_service_management(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.live-edit'))->assertRedirect(route('login'));

        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secure-password',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'title' => 'Konsultasi',
                'description' => 'Pendampingan bisnis.',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'title' => 'Konsultasi',
            'is_active' => true,
        ]);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Ringkasan website');
        $this->get(route('admin.live-edit'))
            ->assertOk()
            ->assertSee('Live Edit Website')
            ->assertSee('Klik teks yang ingin diubah');
        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('Pengaturan perusahaan');
        $this->get(route('admin.projects.index'))->assertOk()->assertSee('Portofolio');
    }

    public function test_admin_can_sign_in_with_the_created_account(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secure-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'secure-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_can_save_company_settings_before_a_settings_row_exists(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), [
                'company_name' => 'Perusahaan Baru',
                'hero_title' => 'Mulai bertumbuh.',
                'email' => 'halo@example.com',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('company_settings', [
            'company_name' => 'Perusahaan Baru',
            'hero_title' => 'Mulai bertumbuh.',
            'email' => 'halo@example.com',
        ]);
    }

    public function test_running_the_seeder_again_preserves_custom_company_content(): void
    {
        $this->seed(DatabaseSeeder::class);
        CompanySetting::query()->firstOrFail()->update(['company_name' => 'Konten Kustom']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Konten Kustom', CompanySetting::query()->firstOrFail()->company_name);
        $this->assertSame(3, Service::query()->count());
    }

    public function test_database_creation_command_rejects_an_invalid_database_name(): void
    {
        $defaultConnection = config('database.default');
        $mysqlDatabase = config('database.connections.mysql.database');

        try {
            config([
                'database.default' => 'mysql',
                'database.connections.mysql.database' => 'invalid database name',
            ]);

            $this->artisan('db:create')
                ->expectsOutput('Nama database di DB_DATABASE tidak valid. Gunakan maksimal 64 karakter: huruf, angka, _, $, atau -.')
                ->assertExitCode(1);
        } finally {
            config([
                'database.default' => $defaultConnection,
                'database.connections.mysql.database' => $mysqlDatabase,
            ]);
        }
    }

    public function test_database_update_command_rejects_an_invalid_database_name(): void
    {
        $defaultConnection = config('database.default');

        try {
            config(['database.default' => 'mysql']);

            $this->artisan('db:update', ['name' => 'invalid database name'])
                ->expectsOutput('Nama database tidak valid. Gunakan maksimal 64 karakter: huruf, angka, _ atau -.')
                ->assertExitCode(1);
        } finally {
            config(['database.default' => $defaultConnection]);
        }
    }

    public function test_contact_message_is_marked_as_read_when_opened_by_admin(): void
    {
        $admin = User::factory()->create();
        $message = ContactMessage::query()->create([
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'message' => 'Halo.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('Ayu');

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'is_read' => true,
        ]);
    }

    public function test_livewire_inline_editor_saves_company_content_for_authenticated_admin(): void
    {
        $admin = User::factory()->create();
        CompanySetting::query()->create([
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Judul lama',
        ]);

        Livewire::actingAs($admin)
            ->test(InlineEditor::class, ['field' => 'hero_title', 'value' => 'Judul lama'])
            ->call('startEditing')
            ->set('draft', 'Judul baru')
            ->call('save')
            ->assertSet('value', 'Judul baru')
            ->assertSet('editing', false);

        $this->assertDatabaseHas('company_settings', [
            'company_name' => 'Contoh Perusahaan',
            'hero_title' => 'Judul baru',
        ]);
    }
}
