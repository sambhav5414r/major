<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menuItems = [
            ['menu_id' => 5, 'title' => 'Service', 'url' => 'service', 'class' => 'block px-4 py-3 text-[#173152] hover:bg-[#F67325] hover:text-white transition-colors duration-300 rounded-t-lg'],
            ['menu_id' => 5, 'title' => 'Warranty', 'url' => 'warranty', 'class' => 'block px-4 py-3 text-[#173152] hover:bg-[#F67325] hover:text-white transition-colors duration-300 rounded-t-lg'],
        ];

        foreach($menuItems as $items){
            MenuItem::create($items);
        }

    }
}
