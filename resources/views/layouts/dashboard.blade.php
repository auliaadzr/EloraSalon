<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - EloraSalon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #faf5ee; }
        .brand { color: #b76e79; font-weight: 700; letter-spacing: 1px; }
        .sidebar { width: 250px; min-height: 100vh; background: #fff; border-right: 1px solid #eadfd3; }
        .sidebar .nav-link { color: #5a4a42; border-radius: .5rem; }
        .sidebar .nav-link:hover { background: #f6e9e9; }
        .sidebar .nav-link.active { background: #d4a5a5; color: #fff; }
        .sidebar .nav-link.disabled { color: #b8aaa2; }
        .topbar { background: #fff; border-bottom: 1px solid #eadfd3; }
        .main-area { min-width: 0; }
        .stat-card { border: 0; border-left: 4px solid #d4a5a5; }
        .btn-elora { background-color: #d4a5a5; border-color: #d4a5a5; color: #fff; }
        .btn-elora:hover { background-color: #b76e79; border-color: #b76e79; color: #fff; }
    </style>
</head>
<body>
@php
    $authUser = auth()->user();
    $sidebarView = $authUser->isAdmin() ? 'layouts.sidebar-admin' : 'layouts.sidebar-employee';
    $roleLabel = $authUser->isAdmin()
        ? 'Admin'
        : 'Pegawai - ' . ($authUser->employee->branch->name ?? '-');
@endphp

<div class="d-flex">
    {{-- Sidebar (layar besar) --}}
    <aside class="sidebar d-none d-lg-block p-3">
        <div class="brand h4 mb-4 px-2">EloraSalon</div>
        @include($sidebarView)
    </aside>

    {{-- Area utama --}}
    <div class="flex-grow-1 main-area">
        {{-- Navbar atas --}}
        <nav class="navbar topbar px-3">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary d-lg-none" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">Menu</button>
                <span class="fw-semibold">@yield('title')</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block lh-sm">
                    <div class="fw-semibold">{{ $authUser->name }}</div>
                    <small class="text-muted">{{ $roleLabel }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                </form>
            </div>
        </nav>

        {{-- Konten --}}
        <main class="p-3 p-md-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Sidebar (layar kecil) --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title brand">EloraSalon</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body sidebar border-0">
        @include($sidebarView)
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>