<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Wardah',
                'country' => 'Indonesia',
                'description' => 'Brand skincare dan kosmetik halal.',
            ],
            [
                'name' => 'COSRX',
                'country' => 'South Korea',
                'description' => 'Brand skincare asal Korea Selatan.',
            ],
            [
                'name' => 'Somethinc',
                'country' => 'Indonesia',
                'description' => 'Brand skincare dan kosmetik lokal.',
            ],
            [
                'name' => 'Hada Labo',
                'country' => 'Japan',
                'description' => 'Brand skincare yang berfokus pada hidrasi.',
            ],
            [
                'name' => 'Avoskin',
                'country' => 'Indonesia',
                'description' => 'Brand skincare lokal Indonesia.',
            ],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand['name']],
                $brand
            );
        }
    }
}
