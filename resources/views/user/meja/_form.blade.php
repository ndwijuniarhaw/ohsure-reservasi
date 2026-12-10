<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_meja" class="form-label">Nama / Tipe Meja</label>
        <input type="text" id="nama_meja" name="nama_meja"
               placeholder="Contoh: Indoor - 4 Orang (Sofa)"
               value="{{ old('nama_meja', $meja->nama_meja) }}"
               class="form-control @error('nama_meja') is-invalid @enderror">
        @error('nama_meja')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="area_id" class="form-label">Area</label>
        <select id="area_id" name="area_id"
                class="form-select @error('area_id') is-invalid @enderror">
            <option value="">-- Pilih area --</option>
            @foreach ($area as $item)
                <option value="{{ $item->id }}"
                    @selected(old('area_id', $meja->area_id) == $item->id)>
                    {{ $item->nama_area }}
                </option>
            @endforeach
        </select>
        @error('area_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kapasitas" class="form-label">Kapasitas (Orang)</label>
        <input type="number" id="kapasitas" name="kapasitas" min="1"
               value="{{ old('kapasitas', $meja->kapasitas) }}"
               class="form-control @error('kapasitas') is-invalid @enderror">
        @error('kapasitas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Jumlah Unit Tersedia</label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $meja->stok ?? 1) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga_booking" class="form-label">Biaya Booking (Isi 0 jika Free)</label>
        <input type="number" id="harga_booking" name="harga_booking" min="0"
               value="{{ old('harga_booking', $meja->harga_booking ?? 0) }}"
               class="form-control @error('harga_booking') is-invalid @enderror">
        @error('harga_booking')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="minimal_order" class="form-label">Minimal Order (Isi 0 jika Tidak Ada)</label>
        <input type="number" id="minimal_order" name="minimal_order" min="0"
               value="{{ old('minimal_order', $meja->minimal_order ?? 0) }}"
               class="form-control @error('minimal_order') is-invalid @enderror">
        @error('minimal_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- TAMBAHAN INPUT UPLOAD FOTO DI SINI -->
    <div class="col-md-6">
        <label for="foto" class="form-label">Foto Tempat Duduk (Opsional, JPG/PNG maks 2 MB)</label>
        <input type="file" id="foto" name="foto" accept="image/png,image/jpeg"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($meja->exists && $meja->foto)
            <img src="{{ $meja->foto_url }}" alt="Foto {{ $meja->nama_meja }}"
                 class="img-thumbnail mt-2" style="max-height: 120px;">
        @endif
    </div>
</div>