<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kos.test'],
            ['name' => 'Admin Kos', 'password' => 'admin123', 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'pemilik@kos.test'],
            ['name' => 'Pemilik Kos', 'password' => 'pemilik123', 'role' => 'pemilik']
        );

        $this->call([
            KamarSeeder::class,
            PenghuniSeeder::class,
            AssignPenghuniSeeder::class,
        ]);
    }
}
