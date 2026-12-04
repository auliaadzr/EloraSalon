@extends('layouts.dashboard')

@section('title', 'Informasi Layanan')

@section('content')
    <h1 class="h4 mb-3">Layanan {{ $employee->branch->name }}</h1>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Layanan</th><th>Harga</th><th>Durasi</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>
                                <span class="fw-semibold">{{ $service->name }}</span><br>
                                <small class="text-muted">{{ $service->description }}</small>
                            </td>
                            <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td>{{ $service->duration }} menit</td>
                            <td>
                                <span class="badge bg-{{ $service->status === 'available' ? 'success' : 'secondary' }}">
                                    {{ $service->status === 'available' ? 'Tersedia' : 'Tidak Tersedia' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada layanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection