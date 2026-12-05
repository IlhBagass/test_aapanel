<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop',
                'description' => 'Laptop kerja dengan performa tinggi dan layar Full HD.',
                'price' => 12500000,
                'stock' => 10,
            ],
            [
                'name' => 'Mouse Wireless',
                'description' => 'Mouse nirkabel ergonomis dengan sensor optik presisi.',
                'price' => 250000,
                'stock' => 35,
            ],
            [
                'name' => 'Keyboard Mekanikal',
                'description' => 'Keyboard mekanikal dengan switch tactile dan lampu backlight.',
                'price' => 750000,
                'stock' => 20,
            ],
            [
                'name' => 'Monitor 24 Inch',
                'description' => 'Monitor IPS 24 inch resolusi 1080p untuk produktivitas.',
                'price' => 2100000,
                'stock' => 15,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
