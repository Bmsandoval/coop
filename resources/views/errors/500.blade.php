@extends('layouts.app')

@section('title', '500 — Server error')

@section('content')
<div class="text-center py-5">
    <div class="display-1 fw-bold text-muted opacity-25">500</div>
    <i class="ph ph-warning" style="font-size: 3rem; color: var(--app-secondary);"></i>
    <h1 class="h3 mt-3 mb-2">Something went wrong</h1>
    <p class="text-muted mb-4">We hit an unexpected error. Please try again in a moment.</p>
    <a href="{{ route('app.home') }}" class="btn btn-primary">Go home</a>
</div>
@endsection
