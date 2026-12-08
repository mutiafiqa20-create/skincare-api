<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\SkincareProduct;
use Illuminate\Database\Seeder;

class SkincareProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'brand' => 'Wardah',
                'name' => 'UV Shield Sunscreen',
                'product_type' => 'Sunscreen',
                'skin_type' => 'All Skin Types',
                'price' => 55000,
                'stock' => 50,
                'description' => 'Membantu melindungi kulit dari sinar UV.',
            ],
            [
                'brand' => 'Wardah',
                'name' => 'Lightening Face Wash',
                'product_type' => 'Cleanser',
                'skin_type' => 'Normal',
                'price' => 30000,
                'stock' => 40,
                'description' => 'Pembersih wajah untuk penggunaan sehari-hari.',
            ],
            [
                'brand' => 'COSRX',
                'name' => 'Low pH Good Morning Cleanser',
                'product_type' => 'Cleanser',
                'skin_type' => 'All Skin Types',
                'price' => 95000,
                'stock' => 30,
                'description' => 'Pembersih wajah dengan pH rendah.',
            ],
            [
                'brand' => 'COSRX',
                'name' => 'Advanced Snail 96 Essence',
                'product_type' => 'Essence',
                'skin_type' => 'Dry',
                'price' => 165000,
                'stock' => 25,
                'description' => 'Essence untuk membantu menjaga kelembapan kulit.',
            ],
            [
                'brand' => 'Somethinc',
                'name' => 'Niacinamide Serum',
                'product_type' => 'Serum',
                'skin_type' => 'Oily',
                'price' => 89000,
                'stock' => 35,
                'description' => 'Serum dengan kandungan niacinamide.',
            ],
            [
                'brand' => 'Somethinc',
                'name' => 'Ceramic Skin Saviour Moisturizer',
                'product_type' => 'Moisturizer',
                'skin_type' => 'Dry',
                'price' => 150000,
                'stock' => 20,
                'description' => 'Pelembap untuk membantu menjaga skin barrier.',
            ],
            [
                'brand' => 'Hada Labo',
                'name' => 'Gokujyun Lotion',
                'product_type' => 'Toner',
                'skin_type' => 'Dry',
                'price' => 65000,
                'stock' => 45,
                'description' => 'Lotion untuk membantu menghidrasi kulit.',
            ],
            [
                'brand' => 'Hada Labo',
                'name' => 'Gokujyun Face Wash',
                'product_type' => 'Cleanser',
                'skin_type' => 'All Skin Types',
                'price' => 45000,
                'stock' => 40,
                'description' => 'Pembersih wajah yang lembut.',
            ],
            [
                'brand' => 'Avoskin',
                'name' => 'Miraculous Refining Toner',
                'product_type' => 'Toner',
                'skin_type' => 'Oily',
                'price' => 180000,
                'stock' => 25,
                'description' => 'Toner eksfoliasi untuk perawatan kulit.',
            ],
            [
                'brand' => 'Avoskin',
                'name' => 'Your Skin Bae Serum',
                'product_type' => 'Serum',
                'skin_type' => 'Combination',
                'price' => 139000,
                'stock' => 30,
                'description' => 'Serum untuk perawatan kulit wajah.',
            ],
        ];

        foreach ($products as $product) {
            $brand = Brand::where('name', $product['brand'])
                ->firstOrFail();

            unset($product['brand']);

            $product['brand_id'] = $brand->id;

            SkincareProduct::updateOrCreate(
                [
                    'brand_id' => $brand->id,
                    'name' => $product['name'],
                ],
                $product
            );
        }
    }
}
