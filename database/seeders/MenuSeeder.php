<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            ['title' => 'Home', 'url' => 'home', 'class' => 'text-[#173152] font-semibold hover:text-[#F67325] transition-colors duration-300 relative group'],
            ['title' => 'About Us', 'url' => 'about', 'class' => 'text-[#173152] font-semibold hover:text-[#F67325] transition-colors duration-300 relative group'],
            ['title' => 'Products', 'url' => 'products', 'class' => 'text-[#173152] font-semibold hover:text-[#F67325] transition-colors duration-300 relative group'],
            ['title' => 'Gallery', 'url' => 'gallery', 'class' => 'text-[#173152] font-semibold hover:text-[#F67325] transition-colors duration-300 relative group'],
            ['title' => 'Support', 'url' => null, 'class' => 'text-[#173152] font-semibold hover:text-[#F67325] transition-colors duration-300 relative group'],
            ['title' => 'Contact Us', 'url' => 'contact' , 'class' => '	block bg-[#F67325] text-white px-6 py-3 rounded-lg hover:bg-[#D65F14] transition-all duration-300 text-center font-semibold
                                                                        shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 mt-2'],
        ];


        foreach($menus as $menu){
            Menu::create($menu);
        }

    }
}
