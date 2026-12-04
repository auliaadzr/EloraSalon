@extends('layouts.dashboard')

@section('title', 'Dashboard Pegawai')

@section('content')
    <div class="mb-4">
        <h1 class="h4 mb-1">Halo, {{ $employee->name }}</h1>
        <p class="text-muted mb-0">Cabang: <strong>{{ $employee->branch->name }}</strong></p>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Reservasi Hari Ini</div>
                    <div class="h3 mb-0">{{ $stats['today'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Menunggu Konfirmasi</div>
                    <div class="h3 mb-0">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Reservasi Saya</div>
                    <div class="h3 mb-0">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Reservasi mendatang --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Reservasi Mendatang</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Jadwal</th>
                                <th>Pegawai</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcoming as $reservation)
                                <tr>
                                    <td>{{ $reservation->booking_code }}</td>
                                    <td>{{ $reservation->customer_name }}</td>
                                    <td>
                                        {{ $reservation->reservation_date->format('d/m/Y') }}
                                        {{ substr($reservation->reservation_time, 0, 5) }}
                                    </td>
                                    <td>{{ $reservation->employee->name ?? 'Belum ditugaskan' }}</td>
                                    <td>@include('partials.status-badge', ['status' => $reservation->status])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Tidak ada reservasi mendatang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Jadwal kerja --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Jadwal Kerja Saya</div>
                <ul class="list-group list-group-flush">
                    @forelse ($schedules as $schedule)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $schedule->day_name }}</span>
                            <span class="text-muted">
                                {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada jadwal kerja.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection