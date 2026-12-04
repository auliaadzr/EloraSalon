@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    @php
        $reserveUrl = Route::has('reservation.create') ? route('reservation.create') : '#';
    @endphp

    {{-- Hero --}}
    <section class="hero d-flex align-items-center">
        <div class="container py-5">
            <div class="col-lg-7">
                <p class="text-uppercase small text-muted mb-2">Salon Kecantikan</p>
                <h1 class="display-4 fw-bold brand">EloraSalon</h1>
                <p class="lead mb-4">
                    Perawatan rambut, wajah, dan kuku dengan suasana yang nyaman.
                    Pesan jadwal Anda secara online tanpa antre dan tanpa perlu membuat akun.
                </p>
                <a href="{{ $reserveUrl }}" class="btn btn-elora btn-lg me-2">Reservasi Sekarang</a>
                <a href="{{ route('services') }}" class="btn btn-outline-elora btn-lg">Lihat Layanan</a>
            </div>
        </div>
    </section>

    {{-- Tentang --}}
    <section class="container py-5">
        <div class="text-center mb-4">
            <h2 class="section-title">Mengapa EloraSalon</h2>
            <p class="text-muted mb-0">Reservasi mudah dalam beberapa langkah.</p>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card card-soft h-100 text-center p-3">
                    <h3 class="h5">Tanpa Login</h3>
                    <p class="text-muted mb-0">Cukup isi nama dan nomor telepon untuk memesan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-soft h-100 text-center p-3">
                    <h3 class="h5">Pilih Cabang dan Layanan</h3>
                    <p class="text-muted mb-0">Pilih cabang terdekat dan satu atau beberapa layanan sekaligus.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-soft h-100 text-center p-3">
                    <h3 class="h5">Kode Booking</h3>
                    <p class="text-muted mb-0">Setiap reservasi mendapat kode booking sebagai bukti pemesanan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Layanan unggulan --}}
    <section class="container py-4">
        <div class="text-center mb-4">
            <h2 class="section-title">Layanan Unggulan</h2>
        </div>
        <div class="row g-3">
            @forelse ($featuredServices as $service)
                <div class="col-md-4">
                    <div class="card card-soft h-100">
                        <div class="card-body">
                            <h3 class="h5">{{ $service->name }}</h3>
                            <p class="text-muted">{{ $service->description }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                <small class="text-muted">{{ $service->duration }} menit</small>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Belum ada layanan yang tersedia.</p>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('services') }}" class="btn btn-outline-elora">Lihat Semua Layanan</a>
        </div>
    </section>

    {{-- Cabang --}}
    <section class="container py-5">
        <div class="text-center mb-4">
            <h2 class="section-title">Cabang Kami</h2>
        </div>
        <div class="row g-3">
            @forelse ($branches as $branch)
                <div class="col-md-6">
                    <div class="card card-soft h-100">
                        <div class="card-body">
                            <h3 class="h5">{{ $branch->name }}</h3>
                            <p class="mb-1">{{ $branch->address }}</p>
                            <p class="text-muted mb-0">
                                Buka {{ substr($branch->open_time, 0, 5) }} - {{ substr($branch->close_time, 0, 5) }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Belum ada data cabang.</p>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('branches') }}" class="btn btn-outline-elora">Lihat Informasi Cabang</a>
        </div>
    </section>

    {{-- Ajakan reservasi --}}
    <section class="container pb-4">
        <div class="card card-soft text-center p-4 p-md-5">
            <h2 class="section-title">Siap untuk tampil lebih segar?</h2>
            <p class="text-muted">Pesan jadwal perawatan Anda sekarang.</p>
            <div>
                <a href="{{ $reserveUrl }}" class="btn btn-elora btn-lg">Buat Reservasi</a>
            </div>
        </div>
    </section>
@endsection