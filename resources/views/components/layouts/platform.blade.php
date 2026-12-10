@props(['title', 'active'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Blood Donation</title>
    <meta name="color-scheme" content="dark">
    <link rel="stylesheet" href="{{ asset('css/platform.css') }}?v={{ filemtime(public_path('css/platform.css')) }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">B+</span>
                <span class="brand-copy">
                    <strong>Blood Donation</strong>
                    <small>Management platform</small>
                </span>
            </a>

            <p class="nav-label">Platform</p>
            <nav class="nav" aria-label="Main navigation">
                <a class="nav-item {{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span class="nav-icon">⌂</span><span>Dashboard</span>
                </a>
                <a class="nav-item {{ $active === 'campaigns' ? 'active' : '' }}" href="{{ route('campaigns.index') }}">
                    <span class="nav-icon">▦</span><span>Campaigns</span>
                </a>
                <a class="nav-item {{ $active === 'donors' ? 'active' : '' }}" href="{{ route('donors.index') }}">
                    <span class="nav-icon">♙</span><span>Donors</span>
                </a>
                <a class="nav-item {{ $active === 'donation-logs' ? 'active' : '' }}" href="{{ route('donation-logs.index') }}">
                    <span class="nav-icon">♡</span><span>Donation logs</span>
                </a>
                <a class="nav-item {{ $active === 'phlebotomists' ? 'active' : '' }}" href="{{ route('phlebotomists.index') }}">
                    <span class="nav-icon">+</span><span>Phlebotomists</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <span class="status-dot"></span>
                <span>Donation operations</span>
            </div>
        </aside>

        <main class="content">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
