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
                'model_no' => 'KM-01',
                'warranty_months' => 12,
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
                'model_no' => 'KB-01',
                'warranty_months' => 12,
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
                'model_no' => 'RM900',
                'warranty_months' => 12,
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
                'model_no' => 'RM300',
                'warranty_months' => 12,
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
                'model_no' => 'DD-01',
                'warranty_months' => 12,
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
                'model_no' => 'FK-01',
                'warranty_months' => 12,
            ],
            [
                'title' => 'Vegetable Cutting Machine',
                'slug' => 'vegetable-cutting-machine',
                'image' => 'products/Product (7).png',
                'description' => 'High-speed food processing equipment for uniform vegetable cutting in commercial kitchens and production units.',
                'content' => [
                    'Built for continuous commercial use with consistent cutting results.',
                    'Suitable for slicing, dicing, and chopping a variety of vegetables.',
                ],
                'features' => [
                    'Food Processing Equipment',
                    'High-speed output',
                    'Uniform cutting results',
                ],
                'specs' => [
                    'model' => 'VCM-01',
                    'capacity' => '300 kg/hr',
                ],
                'position' => 7,
                'price' => 135000.00,
                'model_no' => 'VCM-01',
                'warranty_months' => 12,
            ],
            [
                'title' => 'Masala Mixing Machine',
                'slug' => 'masala-mixing-machine',
                'image' => 'products/Product (8).jpg',
                'description' => 'Reliable food processing equipment designed for fast and even mixing of spices, flour blends, and food ingredients.',
                'content' => [
                    'Designed for hygienic batch mixing with uniform blending performance.',
                    'Ideal for masala manufacturers, snack plants, and food processing units.',
                ],
                'features' => [
                    'Food Processing Equipment',
                    'Uniform mixing',
                    'Low maintenance operation',
                ],
                'specs' => [
                    'model' => 'MMM-01',
                    'capacity' => '200 kg/batch',
                ],
                'position' => 8,
                'price' => 145000.00,
                'model_no' => 'MMM-01',
                'warranty_months' => 12,
            ],
            [
                'title' => 'Commercial Pulverizer Machine',
                'slug' => 'commercial-pulverizer-machine',
                'image' => 'products/Product (7).png',
                'description' => 'Heavy-duty food processing equipment for grinding grains, spices, and dry ingredients with excellent fineness.',
                'content' => [
                    'High-efficiency grinding system for commercial food production.',
                    'Supports multiple dry food applications with durable construction.',
                ],
                'features' => [
                    'Food Processing Equipment',
                    'Efficient grinding',
                    'Commercial-grade build',
                ],
                'specs' => [
                    'model' => 'CPM-01',
                    'capacity' => '100 kg/hr',
                ],
                'position' => 9,
                'price' => 165000.00,
                'model_no' => 'CPM-01',
                'warranty_months' => 12,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge(['status' => 'active'], $data)
            );
        }
    }
}
