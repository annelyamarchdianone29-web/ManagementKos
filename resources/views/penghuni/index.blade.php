<x-layout>
    <h1 class="h3 mb-3">Management Penghuni
    </h1>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Penghuni</h3>
        <a href="{{ route('penghuni.create') }}" class="btn btn-primary">Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nomor Handphone</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Kamar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penghuni as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->no_hp}}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->assignPenghuni?->kamar?->nomor_kamar ?? '-' }}</td>
                    <td class="text-nowrap">
                        @if ($p->assignPenghuni)
                        @if ($p->assignPenghuni->kamar_id === null)
                        <a href="{{ route('assignPenghuni.edit', $p->assignPenghuni) }}"
                            class="btn btn-sm btn-success">Assign</a>
                        @else
                        <a href="{{ route('assignPenghuni.edit', $p->assignPenghuni) }}"
                            class="btn btn-sm btn-warning">Pindah</a>
                        @endif
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>