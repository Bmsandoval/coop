@extends('layouts.auth')

@section('title', 'Reset your password — Starter Kit')

@section('content')
    <div class="auth-page-heading">
        <h1>Reset your password</h1>
        <p>Enter your email and we'll send a reset link.</p>
    </div>

    <form method="POST" action="{{ route('app.password.email') }}" class="vstack gap-3">
        @csrf
        <div>
            <label for="email" class="form-label fw-medium">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                class="form-control"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                autofocus
            >
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-1">
            Send reset link
        </button>
    </form>

    <p class="text-muted small text-center mt-4 mb-0">
        Remembered it? <a href="{{ route('app.login') }}" class="fw-medium">Back to login</a>
    </p>
@endsection
