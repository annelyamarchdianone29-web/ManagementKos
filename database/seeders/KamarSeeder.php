<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $harga = [800000, 850000, 900000];

        // nomor kamar berurutan: 101 sampai 110
        for ($i = 1; $i <= 10; $i++) {
            // firstOrCreate: kamar yang sudah ada tidak ditimpa
            Kamar::firstOrCreate(
                ['nomor_kamar' => (string) (100 + $i)],
                [
                    'harga'        => $harga[$i % 3],
                    'status_kamar' => 0, // 0 = Ready
                    'is_active'    => 0, // 0 = Active
                ]
            );
        }
    }
}
