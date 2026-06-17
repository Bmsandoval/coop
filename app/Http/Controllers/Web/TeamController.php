<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function show(Organization $team): View
    {
        $this->authorizeTeamLeadAccess($team);

        return view('app.teams.show', [
            'team' => $team,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        abort_if($user->teamMemberships()->exists(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $slug = $this->uniqueSlug($validated['name']);

        $team = Organization::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $team->id,
            'role' => UserRole::Manager,
        ]);

        $user->update(['current_organization_id' => $team->id]);

        return redirect()
            ->route('app.teams.show', $team)
            ->with('status', 'Team created. Share your invite code with members.');
    }

    public function joinStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invite_code' => ['required', 'string', 'exists:organizations,invite_code'],
        ]);

        $team = Organization::query()
            ->where('invite_code', $validated['invite_code'])
            ->firstOrFail();

        /** @var User $user */
        $user = $request->user();

        if ($user->membershipFor($team) !== null) {
            return back()->withErrors([
                'invite_code' => 'You are already a member of this team.',
            ]);
        }

        TeamMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $team->id,
            'role' => UserRole::Employee,
        ]);

        $user->update(['current_organization_id' => $team->id]);

        return redirect()
            ->route('app.home')
            ->with('status', 'You joined '.$team->name.'.');
    }

    public function switchStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
        ]);

        /** @var User $user */
        $user = $request->user();

        abort_unless($user->membershipFor((int) $validated['organization_id']) !== null, 403);

        $user->update(['current_organization_id' => $validated['organization_id']]);

        return redirect()->back()->with('status', 'Switched team.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;

        while (Organization::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }

    private function authorizeTeamLeadAccess(Organization $team): void
    {
        $membership = auth()->user()?->membershipFor($team);

        abort_unless($membership !== null, 403);

        abort_unless(
            in_array($membership->role, [UserRole::OwnerAdmin, UserRole::Manager], true),
            403,
        );
    }
}
