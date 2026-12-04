<div class="mb-3">
    <label for="branch_id" class="form-label">Cabang</label>
    <select name="branch_id" id="branch_id"
            class="form-select @error('branch_id') is-invalid @enderror">
        <option value="">-- Pilih Cabang --</option>
        @foreach ($branches as $branch)
            <option value="{{ $branch->id_branches }}"
                {{ old('branch_id', $service->branch_id ?? '') == $branch->id_branches ? 'selected' : '' }}>
                {{ $branch->name }}
            </option>
        @endforeach
    </select>
    @error('branch_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama Layanan</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $service->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea name="description" id="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="price" class="form-label">Harga (Rp)</label>
        <input type="number" name="price" id="price" min="0" step="1"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $service->price ?? '') }}">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="duration" class="form-label">Durasi (menit)</label>
        <input type="number" name="duration" id="duration" min="1" step="1"
               class="form-control @error('duration') is-invalid @enderror"
               value="{{ old('duration', $service->duration ?? '') }}">
        @error('duration')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status"
                class="form-select @error('status') is-invalid @enderror">
            <option value="available"
                {{ old('status', $service->status ?? 'available') === 'available' ? 'selected' : '' }}>Tersedia</option>
            <option value="unavailable"
                {{ old('status', $service->status ?? 'available') === 'unavailable' ? 'selected' : '' }}>Tidak tersedia</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>