<div class="mb-3">
    <label for="employee_id" class="form-label">Pegawai</label>
    <select name="employee_id" id="employee_id"
            class="form-select @error('employee_id') is-invalid @enderror">
        <option value="">-- Pilih Pegawai --</option>
        @foreach ($employees as $employee)
            <option value="{{ $employee->id_employees }}"
                {{ old('employee_id', $schedule->employee_id ?? '') == $employee->id_employees ? 'selected' : '' }}>
                {{ $employee->name }} - {{ $employee->branch->name }}
            </option>
        @endforeach
    </select>
    @error('employee_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="day_of_week" class="form-label">Hari</label>
    <select name="day_of_week" id="day_of_week"
            class="form-select @error('day_of_week') is-invalid @enderror">
        <option value="">-- Pilih Hari --</option>
        @foreach (\App\Models\EmployeeSchedule::DAYS as $number => $dayName)
            <option value="{{ $number }}"
                {{ old('day_of_week', $schedule->day_of_week ?? '') == $number ? 'selected' : '' }}>
                {{ $dayName }}
            </option>
        @endforeach
    </select>
    @error('day_of_week')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="start_time" class="form-label">Jam Mulai</label>
        <input type="time" name="start_time" id="start_time"
               class="form-control @error('start_time') is-invalid @enderror"
               value="{{ old('start_time', $schedule ? substr($schedule->start_time, 0, 5) : '') }}">
        @error('start_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="end_time" class="form-label">Jam Selesai</label>
        <input type="time" name="end_time" id="end_time"
               class="form-control @error('end_time') is-invalid @enderror"
               value="{{ old('end_time', $schedule ? substr($schedule->end_time, 0, 5) : '') }}">
        @error('end_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>