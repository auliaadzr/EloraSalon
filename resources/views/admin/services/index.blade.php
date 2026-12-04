@extends('layouts.dashboard')

@section('title', 'Manajemen Layanan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h5 mb-0">Daftar Layanan</h1>
        <a href="{{ route('admin.services.create') }}" class="btn btn-elora">+ Tambah Layanan</a>
    </div>

    {{-- Filter cabang --}}
    <form method="GET" action="{{ route('admin.services.index') }}" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <select name="branch" class="form-select">
                <option value="">Semua Cabang</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id_branches }}"
                        {{ request('branch') == $branch->id_branches ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Layanan</th>
                        <th>Cabang</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $service->name }}</div>
                                <small class="text-muted">{{ $service->description }}</small>
                            </td>
                            <td>{{ $service->branch->name }}</td>
                            <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td>{{ $service->duration }} menit</td>
                            <td>
                                @if ($service->status === 'available')
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Tidak tersedia</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.services.edit', $service) }}"
                                   class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection