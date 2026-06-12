<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bank;

class BankSeeder extends Seeder
{
    public function run(): void
    {
        $banks = [
            ['code' => '014', 'name' => 'Bank Central Asia (BCA)'],
            ['code' => '008', 'name' => 'Bank Mandiri'],
            ['code' => '002', 'name' => 'Bank Rakyat Indonesia (BRI)'],
            ['code' => '009', 'name' => 'Bank Negara Indonesia (BNI)'],
            ['code' => '200', 'name' => 'Bank Tabungan Negara (BTN)'],
            ['code' => '422', 'name' => 'Bank DKI'],
        ];

        foreach ($banks as $bank) {
            Bank::create($bank);
        }
    }
}