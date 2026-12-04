@extends('layouts.public')

@section('title', 'Layanan')

@section('content')
    @php
        $reserveUrl = Route::has('reservation.create') ? route('reservation.create') : '#';
    @endphp

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="section-title">Informasi Layanan</h1>
            <p class="text-muted mb-0">Daftar layanan beserta harga dan estimasi durasi pengerjaan.</p>
        </div>

        {{-- Filter cabang --}}
        <ul class="nav nav-pills justify-content-center gap-2 mb-4">
            <li class="nav-item">
                <a class="btn {{ request('branch') ? 'btn-outline-elora' : 'btn-elora' }}"
                   href="{{ route('services') }}">Semua Cabang</a>
            </li>
            @foreach ($branches as $branch)
                <li class="nav-item">
                    <a class="btn {{ request('branch') == $branch->id_branches ? 'btn-elora' : 'btn-outline-elora' }}"
                       href="{{ route('services', ['branch' => $branch->id_branches]) }}">{{ $branch->name }}</a>
                </li>
            @endforeach
        </ul>

        @forelse ($listed as $branch)
            <div class="mb-5">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
                    <div>
                        <h2 class="h4 mb-0">{{ $branch->name }}</h2>
                        <small class="text-muted">{{ $branch->address }}</small>
                    </div>
                    <a href="{{ $reserveUrl }}?branch={{ $branch->id_branches }}"
                       class="btn btn-sm btn-elora">Reservasi di Cabang Ini</a>
                </div>

                <div class="row g-3">
                    @forelse ($branch->services as $service)
                        <div class="col-md-6 col-lg-4">
                            <div class="card card-soft h-100">
                                <div class="card-body">
                                    <h3 class="h5">{{ $service->name }}</h3>
                                    <p class="text-muted">{{ $service->description }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                        <small class="text-muted">Estimasi {{ $service->duration }} menit</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada layanan yang tersedia di cabang ini.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Cabang tidak ditemukan.</p>
        @endforelse
    </div>
@endsection