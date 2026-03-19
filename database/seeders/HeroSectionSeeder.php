<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class HeroSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $heroes = [
            [
                'title' => 'Make Manufacturing Easy',
                'subtitle' => 'Since 2010',
                'subtitle_class' => 'bg-secondary/20 text-secondary',
                'description' => 'Premium Food Machinery Solutions for Modern Production',
                'image' => 'hero-section/hero-image-4.jpg',
                'gradient_class' => 'bg-gradient-to-br from-primary via-primary-dark to-primary',
                'links' => [
                    [
                        'url' => 'products',
                        'title' => 'Explore Products',
                        'class' => 'bg-[#F67325] hover:bg-[#D65F14] text-white sm:text-lg text-base sm:px-10 px-6 sm:py-4 py-2.5 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center max-sm:h-10'
                    ],
                    [
                        'url' => 'contact',
                        'title' => 'Watch Video',
                        'class' => 'bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 sm:px-10 px-6 sm:py-4 py-2.5 rounded-lg sm:text-lg text-base font-semibold hover:bg-white/20 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center max-sm:h-10'
                    ],
                ],
                'status' => true,
                'position' => 1,
            ],
            [
                'title' => 'Quality Machines for Quality Products',
                'subtitle' => 'Innovation For Life',
                'subtitle_class' => 'bg-white/20 text-white',
                'description' => 'Trusted by Industry Leaders Worldwide',
                'image' => 'hero-section/hero-image-1.jpg',
                'gradient_class' => 'bg-gradient-to-br from-secondary via-secondary-light to-secondary',
                'links' => [
                    [
                        'url' => 'contact',
                        'title' => 'Get in Touch',
                        'class' => 'bg-white text-secondary sm:px-10 px-6 sm:py-4 py-2.5 rounded-lg text-lg font-semibold hover:bg-gray-100 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 flex items-center justify-center max-sm:h-10'
                    ],
                    [
                        'url' => 'about',
                        'title' => 'Learn More',
                        'class' => 'bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 sm:px-10 px-6 sm:py-4 py-2.5 rounded-lg text-lg font-semibold hover:bg-white/20 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center max-sm:h-10'
                    ],
                ],
                'status' => true,
                'position' => 2,
            ],
            [
                'title' => 'Reliable Food Processing Equipment',
                'subtitle' => 'Trusted Globally',
                'subtitle_class' => 'bg-primary/20 text-white',
                'description' => '500+ Machines Installed Across the Globe',
                'image' => 'hero-section/hero-image-2.jpg',
                'gradient_class' => 'bg-gradient-to-br from-primary via-secondary to-primary-dark',
                'links' => [
                    [
                        'url' => 'products',
                        'title' => 'View Products',
                        'class' => 'bg-[#F67325] hover:bg-[#D65F14] text-white sm:text-lg text-base sm:px-10 px-6 sm:py-4 py-2.5 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center max-sm:h-10'
                    ],
                    [
                        'url' => 'gallery',
                        'title' => 'View Gallery',
                        'class' => 'bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 sm:px-10 px-6 sm:py-4 py-2.5 rounded-lg text-lg font-semibold hover:bg-white/20 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center max-sm:h-10'
                    ],
                ],
                'status' => true,
                'position' => 3,
            ],
        ];

        foreach ($heroes as $hero) {
            HeroSection::create($hero);
        }
    }
}
