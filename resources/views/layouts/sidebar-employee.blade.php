@php
    $menus = [
        ['Dashboard', 'employee.dashboard', 'employee.dashboard'],
        ['Reservasi', 'employee.reservations.index', 'employee.reservations.*'],
        ['Jadwal Kerja', 'employee.schedule.index', 'employee.schedule.*'],
        ['Informasi Layanan', 'employee.services.index', 'employee.services.*'],
    ];
@endphp

<div class="small text-uppercase text-muted px-2 mb-2">Panel Pegawai</div>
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