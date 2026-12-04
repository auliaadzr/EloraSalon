@extends('layouts.dashboard')

@section('title', 'Detail Pegawai')

@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h1 class="h5 mb-3">{{ $employee->name }}</h1>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Cabang</dt>
                        <dd class="col-sm-8">{{ $employee->branch->name }}</dd>

                        <dt class="col-sm-4">Telepon</dt>
                        <dd class="col-sm-8">{{ $employee->phone }}</dd>

                        <dt class="col-sm-4">Biaya Request</dt>
                        <dd class="col-sm-8">Rp {{ number_format($employee->request_fee, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4">Akun Login</dt>
                        <dd class="col-sm-8">
                            @if ($employee->user)
                                {{ $employee->user->email }}
                                <span class="badge bg-success">Terhubung</span>
                            @else
                                <span class="badge bg-secondary">Belum ada akun</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Jumlah Reservasi</dt>
                        <dd class="col-sm-8 mb-0">{{ $reservationCount }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Jadwal Kerja</div>
                <ul class="list-group list-group-flush">
                    @forelse ($employee->schedules as $schedule)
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

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Kembali</a>
        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-elora">Edit</a>
    </div>
@endsection