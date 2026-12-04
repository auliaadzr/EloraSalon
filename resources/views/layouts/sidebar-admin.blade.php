@php
    // [label, nama route, pola route untuk menu aktif]
    $menus = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['Cabang', 'admin.branches.index', 'admin.branches.*'],
        ['Layanan', 'admin.services.index', 'admin.services.*'],
        ['Pegawai', 'admin.employees.index', 'admin.employees.*'],
        ['Akun Pegawai', 'admin.users.index', 'admin.users.*'],
        ['Jadwal Pegawai', 'admin.schedules.index', 'admin.schedules.*'],
        ['Reservasi', 'admin.reservations.index', 'admin.reservations.*'],
    ];
@endphp

<div class="small text-uppercase text-muted px-2 mb-2">Panel Admin</div>
<nav class="nav flex-column gap-1">
    @foreach ($menus as [$label, $routeName, $pattern])
        @if (Route::has($routeName))
            <a href="{{ route($routeName) }}"
               class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a>
        @else
            <span class="nav-link disabled">{{ $label }}</span>
        @endif
    @endforeach
</nav>