<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            BankSeeder::class,
            RegionSeeder::class,
            
            // Jika nanti Anda membuat seeder lain (misal: WilayahSeeder), tambahkan di bawah sini
        ]);
    }
}