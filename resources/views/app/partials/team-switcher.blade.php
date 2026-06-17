@php
    $memberships = auth()->user()->teamMemberships()->with('organization')->get();
    $activeTeam = $memberships->firstWhere('organization_id', auth()->user()->current_organization_id)?->organization;
@endphp

@if ($memberships->count() > 1)
    <li class="nav-item dropdown">
        <button
            class="btn btn-outline-secondary btn-sm dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            {{ $activeTeam?->name ?? 'Teams' }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            @foreach ($memberships as $membership)
                <li>
                    <form method="POST" action="{{ route('app.teams.switch.store') }}">
                        @csrf
                        <input type="hidden" name="organization_id" value="{{ $membership->organization_id }}">
                        <button
                            type="submit"
                            class="dropdown-item {{ auth()->user()->current_organization_id === $membership->organization_id ? 'active' : '' }}"
                        >
                            {{ $membership->organization->name }}
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
    </li>
@endif
