<div class="mb-4" style="max-width: 480px;">
    <label for="nama_area" class="form-label">Nama Area</label>
    <input type="text" id="nama_area" name="nama_area"
           placeholder="Contoh: Rooftop Terrace"
           value="{{ old('nama_area', $area->nama_area) }}"
           class="form-control @error('nama_area') is-invalid @enderror">
    @error('nama_area')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>