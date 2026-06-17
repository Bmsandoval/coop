@extends('layouts.app')

@section('title', '403 — Forbidden')

@section('content')
<div class="text-center py-5">
    <div class="display-1 fw-bold text-muted opacity-25">403</div>
    <i class="ph ph-lock" style="font-size: 3rem; color: var(--app-secondary);"></i>
    <h1 class="h3 mt-3 mb-2">Access denied</h1>
    <p class="text-muted mb-4">You don't have permission to view this page.</p>
    <a href="{{ route('app.home') }}" class="btn btn-primary">Go home</a>
</div>
@endsection
