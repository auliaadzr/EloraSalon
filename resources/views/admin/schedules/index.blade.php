@extends('layouts.dashboard')

@section('title', 'Jadwal Pegawai')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h5 mb-0">Daftar Jadwal Kerja</h1>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-elora">+ Tambah Jadwal</a>
    </div>

    {{-- Filter pegawai --}}
    <form method="GET" action="{{ route('admin.schedules.index') }}" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <select name="employee" class="form-select">
                <option value="">Semua Pegawai</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id_employees }}"
                        {{ request('employee') == $employee->id_employees ? 'selected' : '' }}>
                        {{ $employee->name }} - {{ $employee->branch->name }}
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
                        <th>Pegawai</th>
                        <th>Cabang</th>
                        <th>Hari</th>
                        <th>Jam Kerja</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $schedule->employee->name }}</td>
                            <td>{{ $schedule->employee->branch->name }}</td>
                            <td>{{ $schedule->day_name }}</td>
                            <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.schedules.edit', $schedule) }}"
                                   class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal kerja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection