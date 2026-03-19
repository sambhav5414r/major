<?php
namespace Database\Seeders;

use App\Models\Footer;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $footers = [
            [
                'title'       => 'Ready to Transform Your Production?',
                'slug'        => 'home',
                'description' => 'Get in touch with us today for a customized solution tailored to your business needs',
                'links'       => [
                    [
                        'url'   => 'contact',
                        'title' => 'Contact Us',
                        'class' => 'bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300',
                    ],
                    [
                        'url'   => 'products',
                        'title' => 'View Products',
                        'class' => 'bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 px-10 py-4 rounded-lg text-lg font-semibold hover:bg-white/20 transition-all duration-300',
                    ],
                ],
                'status'      => true,
            ],
            [
                'title'       => 'Ready to Work With Us?',
                'slug'        => 'about-us',
                'description' => "Let's discuss how we can help transform your food production with our innovative solutions",
                'links'       => [
                    [
                        'url'   => 'contact',
                        'title' => 'Get in Touch',
                        'class' => 'bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300',
                    ],
                    [
                        'url'   => 'products',
                        'title' => 'View Products',
                        'class' => 'bg-transparent text-[#173152] border-2 border-[#173152] hover:bg-[#173152] hover:text-white text-sm sm:text-base px-5 py-2.5 sm:px-6 sm:py-3 md:px-8 md:py-3.5 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 inline-block',
                    ],
                ],
                'status'      => true,
            ],
            [
                'title'       => 'Need a Custom Solution?',
                'slug'        => 'products',
                'description' => 'Contact us to discuss your specific requirements',
                'links'       => [
                    [
                        'url'   => 'contact',
                        'title' => 'Contact Us',
                        'class' => 'bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300',
                    ],
                ],
                'status'      => true,
            ],
            [
                'title'       => 'Interested in Our Products?',
                'slug'        => 'gallery',
                'description' => 'Contact us to learn more or schedule a demo',
                'links'       => [
                    [
                        'url'   => 'contact',
                        'title' => 'Get in Touch',
                        'class' => 'bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300',
                    ],
                ],
                'status'      => true,
            ],
            [
                'title'       => 'Ready to Get Started?',
                'slug'        => 'contact-us',
                'description' => "Let's discuss how we can help transform your food production",
                'links'       => [
                    [
                        'url'   => 'products',
                        'title' => 'View Products',
                        'class' => 'bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300',
                    ],
                    [
                        'url'   => 'tel:+1234567890',
                        'title' => 'Call Now',
                        'class' => 'bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 px-10 py-4 rounded-lg text-lg font-semibold hover:bg-white/20 transition-all duration-300',
                    ],
                ],
                'status'      => true,
            ],
        ];

        foreach ($footers as $footer) {
            Footer::create($footer);
        }
    }
}
