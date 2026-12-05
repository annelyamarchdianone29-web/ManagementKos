<div class="mb-3">
    <label class="form-label">Nomor Kamar</label>
    <input type="text" name="nomor_kamar" class="form-control @error('nomor_kamar') is-invalid @enderror"
        placeholder="Masukkan Nomor Kamar"
        value="{{ old('nomor_kamar', $kamar->nomor_kamar ?? '') }}">
    @error('nomor_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
        placeholder="Masukkan Harga Kamar"
        value="{{ old('harga', $kamar->harga ?? '') }}">
    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Status Kamar</label>
    <select name="status_kamar" class="form-select @error('status_kamar') is-invalid @enderror">
        <option value="">-- Pilih Status --</option>
        <option value="0" @selected(old('status_kamar', $kamar->status_kamar ?? '') == '0')>Ready</option>
        <option value="1" @selected(old('status_kamar', $kamar->status_kamar ?? '') == '1')>Not Ready</option>
    </select>
    @error('status_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Status Aktif</label>
    <select name="is_active" class="form-select @error('is_active') is-invalid @enderror">
        <option value="">-- Pilih Status Aktif --</option>
        <option value="0" @selected(old('is_active', $kamar->is_active ?? '') == '0')>Aktifkan</option>
        <option value="1" @selected(old('is_active', $kamar->is_active ?? '') == '1')>Nonaktifkan</option>
    </select>
    @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>