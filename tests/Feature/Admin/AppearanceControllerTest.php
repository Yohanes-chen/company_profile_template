<?php

namespace Tests\Feature\Admin;

use App\Models\CompanySetting;
use App\Models\Service;
use App\Models\User;
use App\SiteTheme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppearanceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_change_colors_font_and_visible_sections(): void
    {
        CompanySetting::query()->create([
            'company_name' => 'Studio',
            'hero_title' => 'Mulai bertumbuh.',
            'public_content' => ['nav.cta' => 'Ngobrol yuk'],
        ]);
        Service::query()->create(['title' => 'Riset', 'description' => 'Riset pasar.', 'illustration' => 'plot', 'is_active' => true]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.appearance.update'), ['palette' => 'laut', 'font' => 'elegan', 'sections' => ['about']])
            ->assertRedirect(route('admin.appearance.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('--butter:#ff9f7d;', false)
            ->assertSee('family=Newsreader', false)
            ->assertSee('Ngobrol yuk')
            ->assertSee('id="about"', false)
            ->assertDontSee('id="services"', false)
            ->assertDontSee('href="#services"', false)
            ->assertDontSee('id="projects"', false)
            ->assertDontSee('href="#projects"', false);
        $this->get(route('admin.appearance.edit'))->assertOk()->assertSee('value="laut" checked', false);
        $this->assertDatabaseCount('services', 1);
    }

    public function test_preview_shows_unsaved_choices_without_changing_the_website(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.appearance.preview', ['palette' => 'hutan', 'font' => 'tegas', 'sections' => ['projects']]))
            ->assertOk()
            ->assertSee('--butter:#f2b98a;', false)
            ->assertDontSee('id="about"', false);

        $this->get(route('home'))->assertOk()->assertSee('--butter:#f2dc8c;', false)->assertSee('id="about"', false);
        $this->assertDatabaseCount('company_settings', 0);
    }

    public function test_invalid_appearance_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.appearance.update'), [
                'palette' => 'custom',
                'colors' => ['dark' => 'red;}', 'soft' => '#ffffff'],
                'font' => 'comic',
                'sections' => ['contact'],
            ])
            ->assertSessionHasErrors(['colors.dark', 'font', 'sections.0']);

        $this->assertDatabaseCount('company_settings', 0);
    }

    public function test_custom_colors_stay_readable(): void
    {
        foreach ([['#ff0000', '#101010', '#0000ff'], ['#ffffff', '#ffffff', '#000000'], ['#0b3d2e', '#ffd9d0', '#e11d48']] as [$dark, $soft, $accent]) {
            $theme = new SiteTheme(['palette' => 'custom', 'colors' => compact('dark', 'soft', 'accent')]);
            $colors = $theme->colors();

            $this->assertGreaterThanOrEqual(7, SiteTheme::contrast($colors['dark'], $colors['soft']));
            $this->assertGreaterThanOrEqual(4.5, SiteTheme::contrast($colors['dark'], $colors['accent']));
            $this->assertGreaterThanOrEqual(4.5, SiteTheme::contrast($colors['dark'], $theme->sceneColor('services')));
        }
    }

    public function test_guests_cannot_open_the_appearance_page(): void
    {
        $this->get(route('admin.appearance.edit'))->assertRedirect(route('login'));
        $this->get(route('admin.appearance.preview'))->assertRedirect(route('login'));
    }
}
