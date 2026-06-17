@extends('layouts.dashboard')

@section('title', 'Profile & settings — Starter Kit')

@section('content')
    <header class="mb-4">
        <h1 class="h2 mb-1">Profile &amp; settings</h1>
        <p class="text-muted mb-0">Update your account info@if (! $user->usesCognito()) and password@endif.</p>
    </header>

    <div class="row g-4">
        {{-- Account info card --}}
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 d-flex align-items-center gap-2 mb-4">
                        <i class="ph ph-user-circle ph-icon"></i>
                        Account info
                    </h2>
                    <form method="POST" action="{{ route('app.profile.update') }}" class="vstack gap-3">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="name" class="form-label fw-medium">Name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                required
                                autocomplete="name"
                            >
                        </div>
                        <div>
                            <label for="email" class="form-label fw-medium">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                required
                                autocomplete="email"
                            >
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if (! $user->usesCognito())
        {{-- Change password card (local accounts only) --}}
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 d-flex align-items-center gap-2 mb-4">
                        <i class="ph ph-lock ph-icon"></i>
                        Change password
                    </h2>
                    <form method="POST" action="{{ route('app.profile.password') }}" class="vstack gap-3">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="current_password" class="form-label fw-medium">Current password</label>
                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                class="form-control"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                        <div>
                            <label for="password" class="form-label fw-medium">New password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-control"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                        <div>
                            <label for="password_confirmation" class="form-label fw-medium">Confirm new password</label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="form-control"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Update password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @else
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 d-flex align-items-center gap-2 mb-3">
                        <i class="ph ph-lock ph-icon"></i>
                        Password
                    </h2>
                    <p class="text-muted mb-0">Your password is managed in Cognito Hosted UI.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection
