@extends('layouts.dashboard')

@section('title', 'Detail Reservasi')

@section('content')
    <a href="{{ route($area . '.reservations.index') }}" class="btn btn-sm btn-outline-secondary mb-3">Kembali</a>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white d-flex justify-content-between">
                    <span class="fw-semibold">{{ $reservation->booking_code }}</span>
                    @include('partials.status-badge', ['status' => $reservation->status])
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Pelanggan</dt>
                        <dd class="col-sm-8">{{ $reservation->customer_name }}</dd>
                        <dt class="col-sm-4">Telepon</dt>
                        <dd class="col-sm-8">{{ $reservation->customer_phone }}</dd>
                        <dt class="col-sm-4">Cabang</dt>
                        <dd class="col-sm-8">{{ $reservation->branch->name }}</dd>
                        <dt class="col-sm-4">Jadwal</dt>
                        <dd class="col-sm-8">
                            {{ $reservation->reservation_date->format('d/m/Y') }}
                            {{ substr($reservation->reservation_time, 0, 5) }}
                            ({{ $reservation->total_duration }} menit)
                        </dd>
                        <dt class="col-sm-4">Pegawai</dt>
                        <dd class="col-sm-8">{{ $reservation->employee->name ?? 'Belum ditugaskan' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr><th>Layanan</th><th>Durasi</th><th class="text-end">Harga</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($reservation->details as $detail)
                                <tr>
                                    <td>{{ $detail->service->name }}</td>
                                    <td>{{ $detail->duration }} menit</td>
                                    <td class="text-end">Rp {{ number_format($detail->service_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Total</th>
                                <th class="text-end">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Ubah Status</div>
                <div class="card-body d-grid gap-2">
                    @forelse ($nextStatuses as $status)
                        <form method="POST" action="{{ route($area . '.reservations.status', $reservation) }}"
                              onsubmit="return confirm('Ubah status menjadi {{ $statuses[$status] }}?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $status }}">
                            <button class="btn w-100 {{ $status === 'cancelled' ? 'btn-outline-danger' : 'btn-elora' }}">
                                Tandai {{ $statuses[$status] }}
                            </button>
                        </form>
                    @empty
                        <p class="text-muted mb-0">Status sudah final.</p>
                    @endforelse
                </div>
            </div>

            @if ($isAdmin && in_array($reservation->status, ['pending', 'confirmed']))
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-semibold">Tugaskan Pegawai</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.reservations.assign', $reservation) }}">
                            @csrf
                            @method('PATCH')
                            <select name="employee_id" class="form-select mb-2">
                                <option value="">Belum ditugaskan</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id_employees }}"
                                        @selected($reservation->employee_id == $employee->id_employees)>{{ $employee->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-elora w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection