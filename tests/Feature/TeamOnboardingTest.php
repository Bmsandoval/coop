<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_team_sees_onboarding_prompt(): void
    {
        $user = User::factory()->create();
        $user->teamMemberships()->delete();
        $user->update(['current_organization_id' => null]);

        $this->actingAs($user)
            ->get(route('app.home'))
            ->assertOk()
            ->assertSee('Create a team')
            ->assertSee('Join with invite code');
    }

    public function test_create_team_makes_user_manager_and_shows_invite_code(): void
    {
        $user = User::factory()->create();
        $user->teamMemberships()->delete();
        $user->update(['current_organization_id' => null]);

        $response = $this->actingAs($user)->post(route('app.teams.store'), [
            'name' => 'West Sales',
        ]);

        $response->assertRedirect(route('app.teams.show', Organization::query()->where('name', 'West Sales')->first()));

        $team = Organization::query()->where('name', 'West Sales')->first();
        $this->assertNotNull($team);
        $user->refresh();

        $this->assertSame($team->id, $user->current_organization_id);
        $this->assertSame(UserRole::Manager, $user->role);

        $this->actingAs($user)
            ->get(route('app.teams.show', $team))
            ->assertOk()
            ->assertSee($team->invite_code);
    }

    public function test_join_team_with_invite_code(): void
    {
        $team = Organization::factory()->create();
        $user = User::factory()->create();
        $user->teamMemberships()->delete();
        $user->update(['current_organization_id' => null]);

        $this->actingAs($user)->post(route('app.teams.join.store'), [
            'invite_code' => $team->invite_code,
        ])->assertRedirect(route('app.home'));

        $user->refresh();

        $this->assertSame($team->id, $user->current_organization_id);
        $this->assertSame(UserRole::Employee, $user->role);
    }

    public function test_join_rejects_duplicate_membership(): void
    {
        $team = Organization::factory()->create();
        $user = User::factory()->forTeam($team)->create();

        $this->actingAs($user)->post(route('app.teams.join.store'), [
            'invite_code' => $team->invite_code,
        ])->assertSessionHasErrors('invite_code');
    }

    public function test_user_can_switch_active_team(): void
    {
        $teamA = Organization::factory()->create(['name' => 'Team A']);
        $teamB = Organization::factory()->create(['name' => 'Team B']);

        $user = User::factory()->create();
        $user->teamMemberships()->delete();
        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $teamA->id,
            'role' => UserRole::Employee,
        ]);
        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $teamB->id,
            'role' => UserRole::Manager,
        ]);
        $user->update(['current_organization_id' => $teamA->id]);

        $this->actingAs($user)
            ->post(route('app.teams.switch.store'), ['organization_id' => $teamB->id])
            ->assertRedirect();

        $user->refresh();

        $this->assertSame($teamB->id, $user->current_organization_id);
        $this->assertSame(UserRole::Manager, $user->role);
    }

    public function test_team_switcher_visible_for_multiple_teams(): void
    {
        $teamA = Organization::factory()->create(['name' => 'Alpha Team']);
        $teamB = Organization::factory()->create(['name' => 'Beta Team']);

        $user = User::factory()->create();
        $user->teamMemberships()->delete();
        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $teamA->id,
            'role' => UserRole::Employee,
        ]);
        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $teamB->id,
            'role' => UserRole::Employee,
        ]);
        $user->update(['current_organization_id' => $teamA->id]);

        $this->actingAs($user)
            ->get(route('app.home'))
            ->assertOk()
            ->assertSee('Alpha Team')
            ->assertSee('Beta Team');
    }
}
