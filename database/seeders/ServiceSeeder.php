<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Cuci Kering Setrika', 'price_per_kg' => 8000, 'unit' => 'kg'],
            ['name' => 'Cuci Kering Saja', 'price_per_kg' => 6000, 'unit' => 'kg'],
            ['name' => 'Setrika Express', 'price_per_kg' => 5000, 'unit' => 'kg'],
            ['name' => 'Cuci Selimut / Bedcover', 'price_per_kg' => 25000, 'unit' => 'pcs'],
            ['name' => 'Cuci Sepatu Premium', 'price_per_kg' => 35000, 'unit' => 'pasang'],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }
    }
}