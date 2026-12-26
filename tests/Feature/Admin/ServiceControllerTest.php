<?php

namespace Tests\Feature\Admin;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_choose_and_remove_a_service_illustration(): void
    {
        $service = Service::query()->create([
            'title' => 'Strategi Digital',
            'description' => 'Rencana digital untuk bisnis.',
        ]);
        $data = [
            'title' => $service->title,
            'description' => $service->description,
            'sort_order' => 1,
            'is_active' => '1',
        ];

        $this->actingAs(User::factory()->create())
            ->put(route('admin.services.update', $service), [...$data, 'illustration' => 'plot'])
            ->assertRedirect(route('admin.services.index'));

        $this->assertSame('plot', $service->refresh()->illustration);
        $this->get(route('admin.services.edit', $service))->assertOk()->assertSee('value="plot" checked', false);
        $this->get(route('home'))->assertOk()->assertSee('data-illustration="plot"', false);

        $this->put(route('admin.services.update', $service), [...$data, 'illustration' => ''])
            ->assertRedirect(route('admin.services.index'));

        $this->assertNull($service->refresh()->illustration);
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('data-illustration', false)
            ->assertDontSee('js/service-illustrations.js', false);
    }

    public function test_unknown_service_illustration_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.services.store'), [
                'title' => 'Strategi Digital',
                'description' => 'Rencana digital untuk bisnis.',
                'illustration' => 'unknown',
                'sort_order' => 1,
            ])
            ->assertSessionHasErrors('illustration');

        $this->assertDatabaseCount('services', 0);
    }
}
