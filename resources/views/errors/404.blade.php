@extends('layouts.app')

@section('title', '404 — Page not found')

@section('content')
<div class="text-center py-5">
    <div class="display-1 fw-bold text-muted opacity-25">404</div>
    <i class="ph ph-magnifying-glass" style="font-size: 3rem; color: var(--app-secondary);"></i>
    <h1 class="h3 mt-3 mb-2">Page not found</h1>
    <p class="text-muted mb-4">That page doesn't exist or was moved.</p>
    <a href="{{ route('app.home') }}" class="btn btn-primary">Go home</a>
</div>
@endsection
