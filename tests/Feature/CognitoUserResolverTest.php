<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use App\Services\Cognito\CognitoUserResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CognitoUserResolverTest extends TestCase
{
    use RefreshDatabase;

    public function test_shadow_invite_is_claimed_on_first_cognito_login(): void
    {
        $organization = Organization::factory()->create();
        $shadow = User::factory()->create([
            'email' => 'invited@example.com',
            'ext_id' => null,
        ]);

        $user = app(CognitoUserResolver::class)->resolveAfterHostedLogin(
            'cognito-sub-abc',
            'Invited User',
            'invited@example.com',
        );

        $this->assertSame($shadow->id, $user->id);
        $this->assertSame('cognito-sub-abc', $user->ext_id);
    }

    public function test_register_with_invite_assigns_employee_role(): void
    {
        $organization = Organization::factory()->create();

        $user = app(CognitoUserResolver::class)->resolveAfterHostedLogin(
            'cognito-sub-new',
            'New Rep',
            'rep@example.com',
            $organization->invite_code,
        );

        $this->assertSame(UserRole::Employee, $user->role);
        $this->assertSame($organization->id, $user->current_organization_id);
    }
}
