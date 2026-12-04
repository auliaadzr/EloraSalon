@if ($user)
    {{-- Edit: pegawai tidak bisa diganti --}}
    <div class="mb-3">
        <label class="form-label">Pegawai</label>
        <input type="text" class="form-control" disabled
               value="{{ $user->employee->name ?? '-' }} ({{ $user->employee->branch->name ?? '-' }})">
    </div>
@else
    {{-- Tambah: pilih pegawai yang belum punya akun --}}
    <div class="mb-3">
        <label for="employee_id" class="form-label">Pegawai</label>
        <select name="employee_id" id="employee_id"
                class="form-select @error('employee_id') is-invalid @enderror">
            <option value="">-- Pilih Pegawai --</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id_employees }}"
                    {{ old('employee_id') == $employee->id_employees ? 'selected' : '' }}>
                    {{ $employee->name }} - {{ $employee->branch->name }}
                </option>
            @endforeach
        </select>
        @error('employee_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">
            Password @if ($user) <small class="text-muted">(kosongkan jika tidak diubah)</small> @endif
        </label>
        <input type="password" name="password" id="password"
               class="form-control @error('password') is-invalid @enderror">
        <div class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
    </div>
</div>