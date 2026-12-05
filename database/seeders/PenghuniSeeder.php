<?php

namespace Database\Seeders;

use App\Models\AssignPenghuni;
use App\Models\Penghuni;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenghuniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['no_hp' => '081200000001', 'nama_lengkap' => 'Kim Minji'],
            ['no_hp' => '081200000002', 'nama_lengkap' => 'Pham Hanni'],
            ['no_hp' => '081200000003', 'nama_lengkap' => 'Danielle Marsh'],
            ['no_hp' => '081200000004', 'nama_lengkap' => 'Kang Haerin'],
            ['no_hp' => '081200000005', 'nama_lengkap' => 'Lee Hyein'],
        ];

        foreach ($data as $row) {
            $penghuni = Penghuni::updateOrCreate(
                ['no_hp' => $row['no_hp']],
                [
                    'nama_lengkap' => $row['nama_lengkap'],
                    'email'        => $row['no_hp'] . '@example.com',
                ]
            );

            //Tiap penghuni punya baris assign (kamar masih kosong)
            AssignPenghuni::firstOrCreate(
                ['penghuni_id' => $penghuni->id],
                ['kamar_id' => null]
            );
        }
    }
}
