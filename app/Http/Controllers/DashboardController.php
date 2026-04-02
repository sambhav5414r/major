<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. Admin role required.');
        }

        $menus = \App\Models\Menu::isActive()->count();
        $menuItems = \App\Models\MenuItem::isActive()->count();
        $heroes = \App\Models\HeroSection::isActive()->count();
        $headers = \App\Models\Header::isActive()->count();
        $footers = \App\Models\Footer::isActive()->count();
        $products = \App\Models\Product::isActive()->count();
        $categories = \App\Models\Category::count();
        $unreadContacts = \App\Models\Contact::unread()->count();

        // Order & Payment Tracking Stats
        $totalOrders = \App\Models\Order::count();
        $orderStats = [
            'processing' => \App\Models\Order::where('shipping_status', 'processing')->count(),
            'shipped' => \App\Models\Order::where('shipping_status', 'shipped')->count(),
            'out_for_delivery' => \App\Models\Order::where('shipping_status', 'out_for_delivery')->count(),
            'delivered' => \App\Models\Order::where('shipping_status', 'delivered')->count(),
        ];

        $paymentStats = [
            'completed' => \App\Models\Payment::where('status', 'completed')->count(),
            'pending' => \App\Models\Payment::where('status', 'pending')->count(),
            'failed' => \App\Models\Payment::where('status', 'failed')->count(),
        ];

        // Last 7 days sales for chart
        $salesData = \App\Models\Payment::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Get first menu for the "Items" link
        $firstMenu = \App\Models\Menu::isActive()->orderBy('sort_order')->first();

        return view('admin.pages.dashboard', compact(
            'totalOrders',
            'products',
            'categories',
            'unreadContacts',
            'menus',
            'menuItems',
            'heroes',
            'headers',
            'footers',
            'orderStats',
            'paymentStats',
            'salesData',
            'firstMenu'
        ));
    }
}
