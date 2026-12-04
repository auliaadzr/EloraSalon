@extends('layouts.dashboard')

@section('title', 'Manajemen Cabang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 mb-0">Daftar Cabang</h1>
        <a href="{{ route('admin.branches.create') }}" class="btn btn-elora">+ Tambah Cabang</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Jam Operasional</th>
                        <th>Pegawai</th>
                        <th>Layanan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($branches as $branch)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $branch->name }}</td>
                            <td>{{ $branch->address }}</td>
                            <td>{{ substr($branch->open_time, 0, 5) }} - {{ substr($branch->close_time, 0, 5) }}</td>
                            <td>{{ $branch->employees_count }}</td>
                            <td>{{ $branch->services_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.branches.show', $branch) }}"
                                   class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('admin.branches.edit', $branch) }}"
                                   class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.branches.destroy', $branch) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus cabang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data cabang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection