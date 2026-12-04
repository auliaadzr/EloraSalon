<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EloraSalon') - EloraSalon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #faf5ee; color: #4a3b35; }
        .brand { color: #b76e79; font-weight: 700; letter-spacing: 1px; }
        .btn-elora { background-color: #d4a5a5; border-color: #d4a5a5; color: #fff; }
        .btn-elora:hover { background-color: #b76e79; border-color: #b76e79; color: #fff; }
        .btn-outline-elora { border-color: #d4a5a5; color: #b76e79; }
        .btn-outline-elora:hover { background-color: #d4a5a5; border-color: #d4a5a5; color: #fff; }
        .navbar .nav-link.active { color: #b76e79; }
        /* Hero: jika public/images/hero.jpg tidak ada, yang tampil hanya gradasi warna */
        .hero {
            min-height: 70vh;
            background-size: cover;
            background-position: center;
            background-image:
                linear-gradient(rgba(250, 245, 238, .82), rgba(250, 245, 238, .82)),
                url('{{ asset('images/hero.png') }}'),
                linear-gradient(135deg, #d4a5a5, #f6e9e9);
        }
        .card-soft { border: 0; box-shadow: 0 2px 12px rgba(120, 90, 80, .08); }
        .section-title { color: #b76e79; font-weight: 700; }
        .site-footer { background-color: #f1e4e4; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand brand fs-4" href="{{ route('home') }}">EloraSalon</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}"
                       href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('branches') ? 'active fw-semibold' : '' }}"
                       href="{{ route('branches') }}">Cabang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services') ? 'active fw-semibold' : '' }}"
                       href="{{ route('services') }}">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-elora ms-lg-2"
                       href="{{ Route::has('reservation.create') ? route('reservation.create') : '#' }}">Reservasi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @if (session('success') || session('error'))
        <div class="container pt-3">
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
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer mt-5 py-4">
    <div class="container">
        <div class="row gy-3">
            <div class="col-md-6">
                <div class="brand fs-5">EloraSalon</div>
                <p class="mb-0 small">Salon kecantikan dengan reservasi online di beberapa cabang.</p>
            </div>
            <div class="col-md-6 text-md-end small">
                <div><a href="{{ route('branches') }}" class="text-decoration-none">Informasi Cabang</a> |
                    <a href="{{ route('services') }}" class="text-decoration-none">Informasi Layanan</a></div>
                <div class="mt-1">
                    <a href="{{ route('login') }}" class="text-decoration-none text-muted">Login Admin/Pegawai</a>
                </div>
                <div class="mt-1 text-muted">&copy; {{ date('Y') }} EloraSalon</div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>