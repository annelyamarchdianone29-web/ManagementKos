@php $isPindah = $assignPenghuni->kamar_id !== null; @endphp

<x-layout>
    <h1 class="h3 mb-3">{{ $isPindah ? 'Pindah Kamar' : 'Assign Kamar' }}</h1>

    <div class="card card-body">
        <p class="mb-1">Penghuni: <strong>{{ $assignPenghuni->penghuni->nama_lengkap }}</strong></p>
        @if ($isPindah)
        <p>Kamar saat ini: <strong>{{ $assignPenghuni->kamar->nomor_kamar }}</strong></p>
        @endif

        @if ($kamar->isEmpty())
        <div class="alert alert-danger mt-3 mb-3">Tidak ada kamar kosong.</div>
        <div>
            <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @else
        <form action="{{ route('assignPenghuni.update', $assignPenghuni) }}" method="POST" class="mt-3">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="kamar_id" class="form-label">Pilih Kamar</label>
                <select name="kamar_id" id="kamar_kamar"
                    class="form-select @error('kamar_id') is-invalid @enderror" required>
                    <option value="">-- pilih kamar --</option>
                    @foreach ($kamar as $k)
                    <option value="{{ $k->id }}" @selected(old('kamar_id')==$k->id)>
                        {{ $k->nomor_kamar }} - Rp {{ number_format($k->harga, 0, ',', '.') }}
                    </option>
                    @endforeach
                </select>
                @error('kamar_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success">{{ $isPindah ? 'Pindah' : 'Assign' }}</button>
            <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Batal</a>
        </form>
        @endif
    </div>
</x-layout>