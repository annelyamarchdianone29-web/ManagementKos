<x-layout>
    <h1 class="h3 mb-3">Dashboard</h1>
    <h3 class="fw-bold mb-1">Selamat Datang!{{ Auth::user()->name }}</h3>
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1">Kamar Ready</p>
                    <h3>{{ $kamarReady }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1">Kamar Terisi</p>
                    <h3>{{ $kamarTerisi }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1">Total Penghuni</p>
                    <h3>{{ $totalPenghuni }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1">Tunggakan</p>
                    <h3>Rp {{ number_format($tunggakan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Tagihan Belum Dibayar</h3>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Penghuni</th>
                    <th>Kamar</th>
                    <th>Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pembayaran as $p)
                <tr>
                    <td>{{ $p->kode_transaksi }}</td>
                    <td>{{ $p->assignPenghuni?->penghuni?->nama_lengkap ?? '-' }}</td>
                    <td>{{ $p->assignPenghuni?->kamar?->nomor_kamar ?? '-' }}</td>
                    <td>Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>