<?php

namespace Database\Seeders;

use App\Models\Header;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class HeaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $headers = [
            [
                'title' => 'About VERTEX Enterprise',
                'sub_title' => 'About Us',
                'description' => 'Manufacturer of Food Machinery - Innovation For Life',
                'slug' => 'about-us',
                'image' => 'headers/about-hero.png',
                'status' => true,
            ],
            [
                'title' => 'Our Products',
                'sub_title' => 'Our Products',
                'description' => 'High-quality food machinery for your production needs',
                'slug' => 'products',
                'image' => 'headers/about-hero.png',
                'status' => true,
            ],
            [
                'title' => 'Our Gallery',
                'sub_title' => 'Our Gallery',
                'description' => 'Explore our products, installations, and manufacturing process',
                'slug' => 'gallery',
                'image' => 'headers/about-hero.png',
                'status' => true,
            ],
            [
                'title' => 'Contact Us',
                'sub_title' => 'Get In Touch',
                'description' => 'Get in touch with us for inquiries, quotes, or support',
                'slug' => 'contact-us',
                'image' => 'headers/about-hero.png',
                'status' => true,
            ],
        ];

        foreach ($headers as $header) {
            Header::create($header);
        }
    }
}
