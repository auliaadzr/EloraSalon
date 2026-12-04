<div class="mb-3">
    <label for="branch_id" class="form-label">Cabang</label>
    <select name="branch_id" id="branch_id"
            class="form-select @error('branch_id') is-invalid @enderror">
        <option value="">-- Pilih Cabang --</option>
        @foreach ($branches as $branch)
            <option value="{{ $branch->id_branches }}"
                {{ old('branch_id', $employee->branch_id ?? '') == $branch->id_branches ? 'selected' : '' }}>
                {{ $branch->name }}
            </option>
        @endforeach
    </select>
    @error('branch_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama Pegawai</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $employee->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label">Nomor Telepon</label>
        <input type="text" name="phone" id="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $employee->phone ?? '') }}">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="request_fee" class="form-label">Biaya Request (Rp)</label>
        <input type="number" name="request_fee" id="request_fee" min="0" step="1"
               class="form-control @error('request_fee') is-invalid @enderror"
               value="{{ old('request_fee', $employee->request_fee ?? 0) }}">
        <div class="form-text">Opsional. Isi 0 jika tidak ada biaya khusus.</div>
        @error('request_fee')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>