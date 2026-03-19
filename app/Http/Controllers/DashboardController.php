<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Footer;
use App\Models\Header;
use App\Models\MenuItem;
use App\Models\HeroSection;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $menus = Menu::isActive()->count();
        $menuItems = MenuItem::isActive()->count();
        $heroes = HeroSection::isActive()->count();
        $headers = Header::isActive()->count();
        $footers = Footer::isActive()->count();

        return view('admin.pages.dashboard', compact('menus', 'menuItems', 'heroes', 'headers', 'footers'));
    }
}
