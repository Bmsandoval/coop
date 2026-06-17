<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Starter Kit')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="dash-body">
    <div class="app-shell">

        {{-- Mobile top bar --}}
        <nav class="app-topbar d-flex d-lg-none align-items-center justify-content-between">
            <a href="{{ route('app.home') }}" class="sidebar-brand-link text-decoration-none">
                <i class="ph ph-rocket-launch"></i>
                <span>Starter Kit</span>
            </a>
            @auth
                <form method="POST" action="{{ route('app.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout">
                        <i class="ph ph-sign-out"></i>
                    </button>
                </form>
            @endauth
        </nav>

        {{-- Desktop sidebar --}}
        <aside class="app-sidebar d-none d-lg-flex flex-column">

            {{-- Brand --}}
            <div class="sidebar-brand">
                <a href="{{ route('app.home') }}" class="sidebar-brand-link text-decoration-none">
                    <i class="ph ph-rocket-launch"></i>
                    <span>Starter Kit</span>
                </a>
            </div>

            {{-- Active team --}}
            @auth
                @php
                    $__memberships = auth()->user()->teamMemberships()->with('organization')->get();
                    $__activeOrg = auth()->user()->currentOrganization;
                @endphp
                <div class="sidebar-team">
                    <div class="sidebar-section-label">Team</div>
                    @if ($__memberships->count() > 1)
                        <div class="dropdown">
                            <button class="sidebar-team-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ $__activeOrg?->name ?? 'Select team' }}
                            </button>
                            <ul class="dropdown-menu">
                                @foreach ($__memberships as $__mem)
                                    <li>
                                        <form method="POST" action="{{ route('app.teams.switch.store') }}">
                                            @csrf
                                            <input type="hidden" name="organization_id" value="{{ $__mem->organization_id }}">
                                            <button type="submit" class="dropdown-item {{ auth()->user()->current_organization_id === $__mem->organization_id ? 'active' : '' }}">
                                                {{ $__mem->organization->name }}
                                            </button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="sidebar-team-name">{{ $__activeOrg?->name ?? '—' }}</div>
                    @endif
                </div>
            @endauth

            {{-- Navigation --}}
            <nav class="sidebar-nav flex-grow-1">
                <div class="sidebar-section-label">Navigation</div>
                @auth
                    <a href="{{ route('app.dashboard') }}"
                       class="sidebar-nav-link {{ request()->routeIs('app.dashboard') ? 'active' : '' }}">
                        <i class="ph ph-gauge"></i>
                        Dashboard
                    </a>
                    @if (auth()->user()->isManagerOrAdmin())
                        <a href="{{ route('app.management') }}"
                           class="sidebar-nav-link {{ request()->routeIs('app.management') ? 'active' : '' }}">
                            <i class="ph ph-users-three"></i>
                            Team
                        </a>
                    @endif
                    <a href="{{ route('app.profile.edit') }}"
                       class="sidebar-nav-link {{ request()->routeIs('app.profile.edit') ? 'active' : '' }}">
                        <i class="ph ph-user"></i>
                        Profile
                    </a>
                @endauth
            </nav>

            {{-- User / Logout --}}
            @auth
                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        <i class="ph ph-user-circle"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('app.logout') }}">
                        @csrf
                        <button type="submit" class="sidebar-logout">
                            <i class="ph ph-sign-out"></i>
                            Log out
                        </button>
                    </form>
                </div>
            @endauth

        </aside>

        {{-- Page content --}}
        <div class="app-content">
            <main class="app-main">

                @if (session('status'))
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="status">
                        <i class="ph ph-check-circle ph-icon"></i>
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="ph ph-warning ph-icon mt-1"></i>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
