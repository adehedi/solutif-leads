<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['code' => 'KPR-001', 'name' => 'KPR Rumah Subsidi', 'price' => 150000000],
            ['code' => 'KPR-002', 'name' => 'KPR Rumah Komersial', 'price' => 500000000],
            ['code' => 'KPR-003', 'name' => 'KPR Apartemen', 'price' => 750000000],
            ['code' => 'KPR-004', 'name' => 'KPR Ruko', 'price' => 1000000000],
            ['code' => 'INV-001', 'name' => 'Investasi Properti', 'price' => 2000000000],
            ['code' => 'RNV-001', 'name' => 'Renovasi Rumah', 'price' => 100000000],
            ['code' => 'TKO-001', 'name' => 'Take Over KPR', 'price' => 300000000],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['code' => $product['code']],
                [
                    'name' => $product['name'],
                    'price' => $product['price']
                ]
            );
        }
    }
}
