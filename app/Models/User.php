<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['current_organization_id', 'ext_id', 'name', 'email', 'password', 'cognito_refresh_token'])]
#[Hidden(['password', 'remember_token', 'cognito_refresh_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function usesCognito(): bool
    {
        return $this->ext_id !== null;
    }

    public function isManagerOrAdmin(): bool
    {
        $role = $this->role;

        if ($role === null) {
            return false;
        }

        return in_array($role, [UserRole::OwnerAdmin, UserRole::Manager], true);
    }

    public function membershipFor(Organization|int $organization): ?TeamMembership
    {
        $organizationId = $organization instanceof Organization ? $organization->id : $organization;

        return $this->teamMemberships()
            ->where('organization_id', $organizationId)
            ->first();
    }

    public function membershipForCurrentTeam(): ?TeamMembership
    {
        if ($this->current_organization_id === null) {
            return null;
        }

        return $this->membershipFor($this->current_organization_id);
    }

    public function getRoleAttribute(): ?UserRole
    {
        return $this->membershipForCurrentTeam()?->role;
    }

    public function getOrganizationIdAttribute(): ?int
    {
        return $this->current_organization_id;
    }

    /** @return BelongsTo<Organization, $this> */
    public function currentOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'current_organization_id');
    }

    /** @return BelongsTo<Organization, $this> */
    public function organization(): BelongsTo
    {
        return $this->currentOrganization();
    }

    /** @return HasMany<TeamMembership, $this> */
    public function teamMemberships(): HasMany
    {
        return $this->hasMany(TeamMembership::class);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForCurrentOrganization(Builder $query): Builder
    {
        $user = auth()->user();

        if ($user === null || $user->current_organization_id === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('teamMemberships', function (Builder $membership) use ($user): void {
            $membership->where('organization_id', $user->current_organization_id);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'cognito_refresh_token' => 'encrypted',
        ];
    }
}
