<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_cannot_access_management_area(): void
    {
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)
            ->get(route('app.management'))
            ->assertForbidden();
    }

    public function test_manager_can_access_management_area(): void
    {
        $manager = User::factory()->manager()->create();

        $this->actingAs($manager)
            ->get(route('app.management'))
            ->assertOk()
            ->assertSee('Team settings');
    }

    public function test_owner_admin_can_access_management_area(): void
    {
        $owner = User::factory()->ownerAdmin()->create();

        $this->actingAs($owner)
            ->get(route('app.management'))
            ->assertOk();
    }

}
