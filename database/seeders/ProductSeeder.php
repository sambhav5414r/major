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
                'title' => 'Khakhra Making Machine',
                'slug' => 'khakhra-making-machine',
                'image' => 'products/Product (3).jpg',
                'description' => 'Stainless Steel Automatic Khakhra Making Machine',
                'content' => [
                    'High-quality stainless steel construction for durability and hygiene.',
                    'Automatic operation for efficient production.',
                ],
                'features' => [
                    'Fast production',
                    'Hygienic process',
                    'Easy to operate',
                ],
                'specs' => [
                    'model' => 'KM-01',
                    'capacity' => '500 kg/hr',
                ],
                'position' => 1,
                'price' => 200000.00,
            ],
            [
                'title' => 'Khakhra & Bhakhri Making Machine',
                'slug' => 'khakhra-bhakhri-making-machine',
                'image' => 'products/Product (4).png',
                'description' => 'Stainless Steel Automatic Khakhra & Bhakhri Making Machine',
                'content' => [
                    'Versatile machine for both khakhra and bhakhri.',
                ],
                'features' => [
                    'Multi-purpose',
                    'High output',
                ],
                'specs' => [
                    'model' => 'KB-01',
                    'capacity' => '400 kg/hr',
                ],
                'position' => 2,
                'price' => 215000.00,
            ],
            [
                'title' => 'Roti Making Machine 900 Roti/HR',
                'slug' => 'roti-making-machine-900',
                'image' => 'products/Product (1).jpg',
                'description' => 'Stainless Steel Automatic Roti Machine - 900 Roti in one Hours',
                'content' => [
                    'Advanced roti making with high capacity.',
                ],
                'features' => [
                    '900 Roti/Hour',
                    'Fully automatic',
                ],
                'specs' => [
                    'model' => 'RM900',
                    'capacity' => '900 Roti/Hour',
                ],
                'position' => 3,
                'price' => 150000.00,
            ],
            [
                'title' => 'Roti Making Machine 300 Roti/HR',
                'slug' => 'roti-making-machine-300',
                'image' => 'products/Product (2).jpg',
                'description' => 'Stainless Steel Automatic Roti Machine - 300 Roti in one Hours',
                'content' => [
                    'Compact roti making machine for smaller operations.',
                ],
                'features' => [
                    '300 Roti/Hour',
                    'Space-saving design',
                ],
                'specs' => [
                    'model' => 'RM300',
                    'capacity' => '300 Roti/Hour',
                ],
                'position' => 4,
                'price' => 175000.00,
            ],
            [
                'title' => 'Dough Divider Machine',
                'slug' => 'dough-divider-machine',
                'image' => 'products/Product (5).png',
                'description' => 'Stainless Steel Automatic Dough Processing Machine',
                'content' => [],
                'features' => [
                    'Precise dough division',
                    'Consistent portions',
                ],
                'specs' => [
                    'model' => 'DD-01',
                ],
                'position' => 5,
                'price' => 125000.00,
            ],
            [
                'title' => 'Flour Kneading Machine',
                'slug' => 'flour-kneading-machine',
                'image' => 'products/Product (6).png',
                'description' => 'Stainless Steel Automatic Flour Kneading Machine',
                'content' => [],
                'features' => [
                    'Powerful kneading',
                    'Uniform dough',
                ],
                'specs' => [
                    'model' => 'FK-01',
                ],
                'position' => 6,
                'price' => 100000.00,
            ],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}

