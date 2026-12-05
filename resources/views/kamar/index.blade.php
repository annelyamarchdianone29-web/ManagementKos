<x-layout>
    <h1 class="h3 mb-3">Kamar</h1>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Kamar</h3>
        <a href="{{ route('kamar.create') }}" class="btn btn-primary">Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nomor Kamar</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Is Active</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kamar as $k)
                <tr>
                    <td>{{ $k->id }}</td>
                    <td>{{ $k->nomor_kamar }}</td>
                    <td>Rp {{ number_format($k->harga, 0, ',', '.') }}</td>
                    <td>{{ $k->status_kamar == 0 ? 'Ready' : 'Not Ready' }}</td>
                    <td>{{ $k->is_active == 0 ? 'Active' : 'Not active' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('kamar.edit', $k) }}" class="btn btn-sm btn-warning">Ubah</a>

                        <form action="{{ route('kamar.toggle', $k) }}" method="POST" class="d-inline"
                            data-pesan="{{ $k->is_active == 0 ? 'Nonaktifkan' : 'Aktifkan' }} kamar {{ $k->nomor_kamar }}?"
                            onsubmit="return confirm(this.dataset.pesan)">
                            @csrf
                            @method('PATCH')
                            @if ($k->is_active == 0)
                            <button class="btn btn-sm btn-danger">Nonaktifkan</button>
                            @else
                            <button class="btn btn-sm btn-success">Aktifkan</button>
                            @endif
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>