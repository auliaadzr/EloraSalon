@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- Kartu ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Jumlah Cabang</div>
                    <div class="h3 mb-0">{{ $totals['branches'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Jumlah Pegawai</div>
                    <div class="h3 mb-0">{{ $totals['employees'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Jumlah Layanan</div>
                    <div class="h3 mb-0">{{ $totals['services'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Jumlah Reservasi</div>
                    <div class="h3 mb-0">{{ $totals['reservations'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Reservasi terbaru --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Reservasi Terbaru</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Cabang</th>
                                <th>Jadwal</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->booking_code }}</td>
                                    <td>{{ $reservation->customer_name }}</td>
                                    <td>{{ $reservation->branch->name }}</td>
                                    <td>
                                        {{ $reservation->reservation_date->format('d/m/Y') }}
                                        {{ substr($reservation->reservation_time, 0, 5) }}
                                    </td>
                                    <td>Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                                    <td>@include('partials.status-badge', ['status' => $reservation->status])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada reservasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Ringkasan status --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Ringkasan Status Reservasi</div>
                <ul class="list-group list-group-flush">
                    @foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $status)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @include('partials.status-badge', ['status' => $status])
                            <span class="fw-semibold">{{ $statusCounts[$status] ?? 0 }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection