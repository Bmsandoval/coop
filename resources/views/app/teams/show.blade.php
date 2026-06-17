@extends('layouts.dashboard')

@section('title', $team->name.' — Invite code')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 mb-3 d-flex align-items-center gap-2">
                <i class="ph ph-users-three ph-icon"></i>
                {{ $team->name }}
            </h1>

            <p class="text-muted mb-4">
                Share this invite code so others can join your team on signup or from their account.
            </p>

            <label for="team-invite-code" class="form-label">Invite code</label>
            <div class="input-group input-group-lg mb-4">
                <input
                    id="team-invite-code"
                    type="text"
                    class="form-control font-monospace user-select-all"
                    value="{{ $team->invite_code }}"
                    readonly
                >
            </div>

            @if (auth()->user()->isManagerOrAdmin())
                <a href="{{ route('app.management') }}" class="btn btn-primary">
                    <i class="ph ph-briefcase ph-icon"></i> Open management
                </a>
            @endif

            <a href="{{ route('app.home') }}" class="btn btn-link ms-2">Back to home</a>
        </div>
    </div>
@endsection
