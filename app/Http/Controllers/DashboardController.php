<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Footer;
use App\Models\Header;
use App\Models\HeroSection;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. Admin role required.');
        }

        $menus = Menu::isActive()->count();
        $menuItems = MenuItem::isActive()->count();
        $heroes = HeroSection::isActive()->count();
        $headers = Header::isActive()->count();
        $footers = Footer::isActive()->count();
        $products = Product::isActive()->count();
        $unreadContacts = Contact::unread()->count();

        return view('admin.pages.dashboard', compact('menus', 'menuItems', 'heroes', 'headers', 'footers', 'products', 'unreadContacts'));
    }
}

