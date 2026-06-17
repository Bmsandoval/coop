<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (User $user): void {
            if ($user->teamMemberships()->exists()) {
                return;
            }

            $organization = Organization::factory()->create();

            TeamMembership::query()->create([
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'role' => UserRole::Employee,
            ]);

            $user->update(['current_organization_id' => $organization->id]);
        });
    }

    public function forTeam(Organization $organization, UserRole $role = UserRole::Employee): static
    {
        return $this->afterCreating(function (User $user) use ($organization, $role): void {
            $user->teamMemberships()->delete();

            TeamMembership::query()->create([
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'role' => $role,
            ]);

            $user->update(['current_organization_id' => $organization->id]);
        });
    }

    public function ownerAdmin(): static
    {
        return $this->afterCreating(function (User $user): void {
            $user->teamMemberships()->first()?->update(['role' => UserRole::OwnerAdmin]);
        });
    }

    public function manager(): static
    {
        return $this->afterCreating(function (User $user): void {
            $user->teamMemberships()->first()?->update(['role' => UserRole::Manager]);
        });
    }

    public function employee(): static
    {
        return $this->state(fn (array $attributes) => []);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function cognito(string $sub = 'cognito-sub-test'): static
    {
        return $this->state(fn (array $attributes) => [
            'ext_id' => $sub,
            'password' => null,
        ]);
    }

    public function shadowInvited(): static
    {
        return $this->state(fn (array $attributes) => [
            'ext_id' => null,
            'password' => null,
        ]);
    }
}
