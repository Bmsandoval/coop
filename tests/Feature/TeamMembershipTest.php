<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamMembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_belong_to_multiple_teams_with_different_roles(): void
    {
        $teamA = Organization::factory()->create(['name' => 'Team A']);
        $teamB = Organization::factory()->create(['name' => 'Team B']);

        $user = User::factory()->create();

        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $teamA->id,
            'role' => UserRole::Manager,
        ]);
        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $teamB->id,
            'role' => UserRole::Employee,
        ]);

        $user->update(['current_organization_id' => $teamA->id]);
        $user->refresh();

        $this->assertTrue($user->isManagerOrAdmin());
        $this->assertSame(UserRole::Manager, $user->role);

        $user->update(['current_organization_id' => $teamB->id]);
        $user->refresh();

        $this->assertFalse($user->isManagerOrAdmin());
        $this->assertSame(UserRole::Employee, $user->role);
    }

    public function test_organization_has_unique_invite_code(): void
    {
        $team = Organization::factory()->create();

        $this->assertNotNull($team->invite_code);
        $this->assertSame(8, strlen($team->invite_code));

        $duplicate = Organization::factory()->make(['invite_code' => $team->invite_code]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        $duplicate->save();
    }

    public function test_for_current_organization_scopes_to_active_team(): void
    {
        $teamA = Organization::factory()->create();
        $teamB = Organization::factory()->create();

        $userA = User::factory()->forTeam($teamA)->create();
        User::factory()->forTeam($teamB)->create();

        $userA->update(['current_organization_id' => $teamA->id]);

        $this->actingAs($userA);

        $visible = User::query()->forCurrentOrganization()->get();

        $this->assertCount(1, $visible);
        $this->assertTrue($visible->first()->is($userA));
    }

    public function test_membership_for_team_returns_role(): void
    {
        $team = Organization::factory()->create();
        $user = User::factory()->forTeam($team, UserRole::OwnerAdmin)->create();

        $membership = $user->membershipFor($team);

        $this->assertNotNull($membership);
        $this->assertSame(UserRole::OwnerAdmin, $membership->role);
    }
}
