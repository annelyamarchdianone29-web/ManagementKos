<x-layout>
    <h1 class="h3 mb-3">Management Pembayaran</h1>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="h5 mb-0">Daftar Pembayaran</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Penghuni</th>
                    <th>Kamar</th>
                    <th>Harga Kamar</th>
                    <th>Status</th>
                    <th>Nominal Dibayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pembayaran as $p)
                <tr>
                    <td>{{ $p->kode_transaksi }}</td>
                    <td>{{ $p->assignPenghuni?->penghuni?->nama_lengkap ?? '-' }}</td>
                    <td>{{ $p->assignPenghuni?->kamar?->nomor_kamar ?? '-' }}</td>
                    <td>
                        {{ $p->assignPenghuni?->kamar ? 'Rp ' . number_format($p->assignPenghuni->kamar->harga, 0, ',', '.') : '-' }}
                    </td>
                    <td>
                        @if ($p->status == 1)
                        <span>Paid</span>
                        @else
                        <span>Unpaid</span>
                        @endif
                    </td>
                    <td>
                        {{ $p->nominal_pembayaran !== null ? 'Rp ' . number_format($p->nominal_pembayaran, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-center">
                        @if ($p->status == 0 && Auth::user()->role === 'admin')
                        <form action="{{ route('pembayaran.bayar', $p) }}" method="POST" class="d-inline"
                            data-pesan="Konfirmasi pembayaran {{ $p->kode_transaksi }}?"
                            onsubmit="return confirm(this.dataset.pesan)">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm px-3">Konfirmasi Bayar</button>
                        </form>
                        @else
                        <span class="text-secondary">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>