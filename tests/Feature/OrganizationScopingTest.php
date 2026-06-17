<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationScopingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_belongs_to_organization(): void
    {
        $organization = Organization::factory()->create(['name' => 'Acme Sales', 'slug' => 'acme']);
        $user = User::factory()->forTeam($organization)->create();

        $this->assertTrue($user->organization->is($organization));
    }

    public function test_users_are_isolated_by_organization_scope(): void
    {
        $orgA = Organization::factory()->create();
        $orgB = Organization::factory()->create();

        $userA = User::factory()->forTeam($orgA)->create();
        User::factory()->forTeam($orgB)->create();

        $this->actingAs($userA);

        $visible = User::query()->forCurrentOrganization()->get();

        $this->assertCount(1, $visible);
        $this->assertTrue($visible->first()->is($userA));
    }

}
