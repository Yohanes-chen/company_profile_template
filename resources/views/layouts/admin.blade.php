<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} — Admin {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/template.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="brand admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark">C</span>
                <span>{{ config('app.name') }}<small>ADMIN PANEL</small></span>
            </a>
            <p class="sidebar-label">MENU</p>
            <nav class="admin-nav" aria-label="Navigasi dashboard">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>◫</span> Ringkasan</a>
                <a class="{{ request()->routeIs('admin.live-edit') ? 'active' : '' }}" href="{{ route('admin.live-edit') }}" target="_blank" rel="noopener noreferrer"><span>✎</span> Live Edit Website</a>
                <a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}"><span>✳</span> Layanan</a>
                <a class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}"><span>▧</span> Portofolio</a>
                <a class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><span>✉</span> Pesan masuk</a>
                @if (config('app.appearance_editor'))
                    <a class="{{ request()->routeIs('admin.appearance.*') ? 'active' : '' }}" href="{{ route('admin.appearance.edit') }}"><span>◐</span> Tampilan</a>
                @endif
                <a class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}"><span>⚙</span> Pengaturan</a>
            </nav>
            <div class="sidebar-bottom">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Lihat website <span>↗</span></a>
            </div>
        </aside>
        <div class="admin-main">
            <header class="admin-topbar">
                <span>{{ $title ?? 'Dashboard' }}</span>
                <div class="admin-topbar-actions">
                    <span class="admin-user">{{ auth()->user()->name }}</span>
                    <form action="{{ route('admin.logout') }}" method="post">
                        @csrf
                        <button class="topbar-logout" type="submit">Keluar</button>
                    </form>
                </div>
            </header>
            <main class="admin-content">
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
