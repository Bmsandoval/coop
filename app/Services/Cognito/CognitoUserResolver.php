<?php

namespace App\Services\Cognito;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\TeamMembership;
use App\Models\User;
use RuntimeException;

class CognitoUserResolver
{
    public function resolveAfterHostedLogin(string $extId, string $name, string $email, ?string $inviteCode = null): User
    {
        $existing = User::query()->where('ext_id', $extId)->first();
        if ($existing !== null) {
            return $existing;
        }

        if ($email === '') {
            throw new RuntimeException('email required to provision new user');
        }

        $shadow = User::query()->where('email', $email)->whereNull('ext_id')->first();
        if ($shadow !== null) {
            $updated = User::query()
                ->where('id', $shadow->id)
                ->whereNull('ext_id')
                ->update(['ext_id' => $extId, 'name' => $name !== '' ? $name : $shadow->name]);

            if ($updated < 1) {
                throw new RuntimeException('could not link invited user');
            }

            return User::query()->where('ext_id', $extId)->firstOrFail();
        }

        return $this->createFromCognito($extId, $name, $email, $inviteCode);
    }

    private function createFromCognito(string $extId, string $name, string $email, ?string $inviteCode): User
    {
        $organization = $inviteCode
            ? Organization::query()->where('invite_code', $inviteCode)->first()
            : null;

        $user = User::query()->create([
            'ext_id' => $extId,
            'name' => $name !== '' ? $name : $email,
            'email' => $email,
            'email_verified_at' => now(),
        ]);

        if ($organization !== null) {
            TeamMembership::query()->create([
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'role' => UserRole::Employee,
            ]);
            $user->update(['current_organization_id' => $organization->id]);
        }

        return $user->fresh();
    }
}
