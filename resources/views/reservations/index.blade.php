@extends('layouts.dashboard')

@section('title', 'Reservasi')

@section('content')
    <h1 class="h4 mb-3">Daftar Reservasi</h1>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="GET" action="{{ route($area . '.reservations.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                   placeholder="Kode, nama, atau telepon">
        </div>
        @if ($isAdmin)
            <div class="col-md-3">
                <select name="branch_id" class="form-select">
                    <option value="">Semua Cabang</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id_branches }}"
                            @selected(request('branch_id') == $branch->id_branches)>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="col-md-2">
            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-elora">Filter</button>
            <a href="{{ route($area . '.reservations.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Cabang</th>
                        <th>Jadwal</th>
                        <th>Pegawai</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->booking_code }}</td>
                            <td>
                                {{ $reservation->customer_name }}<br>
                                <small class="text-muted">{{ $reservation->customer_phone }}</small>
                            </td>
                            <td>{{ $reservation->branch->name }}</td>
                            <td>
                                {{ $reservation->reservation_date->format('d/m/Y') }}
                                {{ substr($reservation->reservation_time, 0, 5) }}
                            </td>
                            <td>{{ $reservation->employee->name ?? 'Belum ditugaskan' }}</td>
                            <td>Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                            <td>@include('partials.status-badge', ['status' => $reservation->status])</td>
                            <td class="text-end">
                                <a href="{{ route($area . '.reservations.show', $reservation) }}"
                                   class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reservations->links('pagination::bootstrap-5') }}</div>
@endsection