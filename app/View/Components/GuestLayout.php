<?php

namespace App\View\Components;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        $menus = Menu::isActive()->orderBy('sort_order')->get();
        $items = MenuItem::isActive()->orderBy('sort_order')->get();

        return view('layouts.guest', compact('menus', 'items'));
    }
}
