@extends('layouts.auth')

@section('title', 'Choose a new password — Starter Kit')

@section('content')
    <div class="auth-page-heading">
        <h1>Choose a new password</h1>
        <p>Enter and confirm your new password below.</p>
    </div>

    <form method="POST" action="{{ route('app.password.update') }}" class="vstack gap-3">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="form-label fw-medium">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                class="form-control"
                value="{{ old('email', request('email')) }}"
                required
                autocomplete="email"
                autofocus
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
        <button type="submit" class="btn btn-primary w-100 mt-1">
            Reset password
        </button>
    </form>
@endsection
