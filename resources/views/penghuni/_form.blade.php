<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
        placeholder="Masukkan Nama Lengkap"
        value="{{ old('nama_lengkap', $penghuni->nama_lengkap ?? '') }}">
    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Nomor HP</label>
    <input type="tel" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
        placeholder="Masukkan Nomor Hp"
        value="{{ old('no_hp', $penghuni->no_hp ?? '') }}">
    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Batal</a>