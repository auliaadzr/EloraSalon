@extends('layouts.dashboard')

@section('title', 'Detail Cabang')

@section('content')
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h1 class="h5 mb-3">{{ $branch->name }}</h1>
            <dl class="row mb-0">
                <dt class="col-sm-3">Alamat</dt>
                <dd class="col-sm-9">{{ $branch->address }}</dd>

                <dt class="col-sm-3">Jam Operasional</dt>
                <dd class="col-sm-9 mb-0">
                    {{ substr($branch->open_time, 0, 5) }} - {{ substr($branch->close_time, 0, 5) }}
                </dd>
            </dl>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Pegawai ({{ $branch->employees->count() }})</div>
                <ul class="list-group list-group-flush">
                    @forelse ($branch->employees as $employee)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $employee->name }}</span>
                            <span class="text-muted">{{ $employee->phone }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada pegawai.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Layanan ({{ $branch->services->count() }})</div>
                <ul class="list-group list-group-flush">
                    @forelse ($branch->services as $service)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>
                                {{ $service->name }}
                                <small class="text-muted">({{ $service->duration }} menit)</small>
                            </span>
                            <span class="text-muted">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada layanan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('admin.branches.index') }}" class="btn btn-outline-secondary">Kembali</a>
        <a href="{{ route('admin.branches.edit', $branch) }}" class="btn btn-elora">Edit</a>
    </div>
@endsection