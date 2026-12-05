<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssignPenghuniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 3 penghuni pertama di-assign ke kamar kosong, urut dari nomor kamar terkecil
        $daftarPenghuni = Penghuni::orderBy('id')->take(3)->get();

        foreach ($daftarPenghuni as $i => $penghuni) {
            $assign = $penghuni->assignPenghuni;

            // lewati kalau sudah punya kamar (aman dijalankan ulang)
            if (!$assign || $assign->kamar_id !== null) {
                continue;
            }

            $kamar = Kamar::tersedia()->orderBy('nomor_kamar')->first();
            if (!$kamar) {
                break;
            }

            $assign->update(['kamar_id' => $kamar->id]);
            $kamar->update(['status_kamar' => Kamar::TERISI]);

            // kode_transaksi diisi otomatis oleh Pembayaran::booted()
            Pembayaran::create([
                't_assign_penghuni_id' => $assign->id,
                'nominal_pembayaran'   => $kamar->harga,
                'status'               => $i % 2, // Unpaid, Paid, Unpaid
            ]);
        }
    }
}
