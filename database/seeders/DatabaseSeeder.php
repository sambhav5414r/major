<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FrontendMenu;
use Illuminate\Database\Seeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\FooterSeeder;
use Database\Seeders\HeaderSeeder;
use Database\Seeders\MenuItemSeeder;
use Database\Seeders\HeroSectionSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(MenuItemSeeder::class);
        $this->call(HeroSectionSeeder::class);
        $this->call(HeaderSeeder::class);
        $this->call(FooterSeeder::class);
        $this->call(ProductSeeder::class);
    }
}
