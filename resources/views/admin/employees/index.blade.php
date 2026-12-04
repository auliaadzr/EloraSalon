@extends('layouts.dashboard')

@section('title', 'Manajemen Pegawai')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h5 mb-0">Daftar Pegawai</h1>
        <a href="{{ route('admin.employees.create') }}" class="btn btn-elora">+ Tambah Pegawai</a>
    </div>

    {{-- Filter cabang --}}
    <form method="GET" action="{{ route('admin.employees.index') }}" class="row g-2 mb-3">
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
                        <th>Nama</th>
                        <th>Cabang</th>
                        <th>Telepon</th>
                        <th>Biaya Request</th>
                        <th>Akun Login</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $employee->name }}</td>
                            <td>{{ $employee->branch->name }}</td>
                            <td>{{ $employee->phone }}</td>
                            <td>Rp {{ number_format($employee->request_fee, 0, ',', '.') }}</td>
                            <td>
                                @if ($employee->user)
                                    <small>{{ $employee->user->email }}</small>
                                @else
                                    <span class="badge bg-secondary">Belum ada akun</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.employees.show', $employee) }}"
                                   class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('admin.employees.edit', $employee) }}"
                                   class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pegawai ini? Akun login dan jadwal kerjanya juga akan dihapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data pegawai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection