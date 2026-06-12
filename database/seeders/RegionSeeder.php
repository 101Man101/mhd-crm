<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\City;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            'DKI Jakarta' => ['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara'],
            'Banten' => ['Tangerang', 'Tangerang Selatan', 'Serang', 'Cilegon'],
            'Jawa Barat' => ['Bandung', 'Bogor', 'Depok', 'Bekasi', 'Cimahi', 'Cirebon'],
            'Jawa Tengah' => ['Semarang', 'Surakarta', 'Magelang', 'Pekalongan', 'Tegal'],
        ];

        foreach ($regions as $provName => $cities) {
            $province = Province::create(['name' => $provName]);
            foreach ($cities as $cityName) {
                City::create([
                    'province_id' => $province->id,
                    'name' => $cityName
                ]);
            }
        }
    }
}