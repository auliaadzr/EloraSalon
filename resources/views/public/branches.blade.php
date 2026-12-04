@extends('layouts.public')

@section('title', 'Cabang')

@section('content')
    @php
        $reserveUrl = Route::has('reservation.create') ? route('reservation.create') : '#';
    @endphp

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="section-title">Informasi Cabang</h1>
            <p class="text-muted mb-0">Pilih cabang EloraSalon yang ingin Anda kunjungi.</p>
        </div>

        <div class="row g-3">
            @forelse ($branches as $branch)
                <div class="col-md-6">
                    <div class="card card-soft h-100">
                        <div class="card-body d-flex flex-column">
                            <h2 class="h4">{{ $branch->name }}</h2>
                            <dl class="row mb-3">
                                <dt class="col-sm-4">Alamat</dt>
                                <dd class="col-sm-8">{{ $branch->address }}</dd>

                                <dt class="col-sm-4">Jam Operasional</dt>
                                <dd class="col-sm-8">
                                    {{ substr($branch->open_time, 0, 5) }} - {{ substr($branch->close_time, 0, 5) }}
                                </dd>

                                <dt class="col-sm-4">Layanan</dt>
                                <dd class="col-sm-8 mb-0">{{ $branch->services_count }} layanan tersedia</dd>
                            </dl>

                            <div class="mt-auto d-flex flex-wrap gap-2">
                                <a href="{{ route('services', ['branch' => $branch->id_branches]) }}"
                                   class="btn btn-outline-elora">Lihat Layanan</a>
                                <a href="{{ $reserveUrl }}?branch={{ $branch->id_branches }}"
                                   class="btn btn-elora">Reservasi di Cabang Ini</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Belum ada data cabang.</p>
            @endforelse
        </div>
    </div>
@endsection