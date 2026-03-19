<?php

namespace App\View\Components;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\View\View;
use App\Models\HeroSection;
use Illuminate\View\Component;

class GuestLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        $menus = Menu::isActive()->get();
        $items = MenuItem::isActive()->get();

        return view('layouts.guest', compact('menus', 'items'));
    }
}
