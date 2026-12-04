<div class="mb-3">
    <label for="name" class="form-label">Nama Cabang</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $branch->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">Alamat</label>
    <textarea name="address" id="address" rows="3"
              class="form-control @error('address') is-invalid @enderror">{{ old('address', $branch->address ?? '') }}</textarea>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="open_time" class="form-label">Jam Buka</label>
        <input type="time" name="open_time" id="open_time"
               class="form-control @error('open_time') is-invalid @enderror"
               value="{{ old('open_time', $branch ? substr($branch->open_time, 0, 5) : '') }}">
        @error('open_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="close_time" class="form-label">Jam Tutup</label>
        <input type="time" name="close_time" id="close_time"
               class="form-control @error('close_time') is-invalid @enderror"
               value="{{ old('close_time', $branch ? substr($branch->close_time, 0, 5) : '') }}">
        @error('close_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>