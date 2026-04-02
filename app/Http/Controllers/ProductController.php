<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use App\Models\Header;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized. Admin cannot access user panel.');
        }

        $header = Header::isActive()->where('slug', 'products')->first();
        $footer = Footer::isActive()->where('slug', 'products')->first();
        $selectedCategory = $request->query('category');

        $categoryFilters = [
            'roti' => [
                'label' => 'Roti Making Machines',
                'keywords' => ['roti'],
            ],
            'khakhra' => [
                'label' => 'Khakhra Making Machines',
                'keywords' => ['khakhra', 'bhakhri'],
            ],
            'dough' => [
                'label' => 'Dough Processing Machines',
                'keywords' => ['dough', 'kneading', 'divider'],
            ],
            'food-processing' => [
                'label' => 'Food Processing Equipment',
                'keywords' => ['food processing', 'food machinery', 'processing equipment'],
            ],
        ];

        $productsQuery = Product::isActive()->orderBy('position');

        if ($selectedCategory && isset($categoryFilters[$selectedCategory])) {
            $keywords = $categoryFilters[$selectedCategory]['keywords'];

            $productsQuery->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $query->orWhere('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('model_no', 'like', "%{$keyword}%");
                }
            });
        } else {
            $selectedCategory = null;
        }

        $products = $productsQuery->get();
        $activeCategoryLabel = $selectedCategory ? $categoryFilters[$selectedCategory]['label'] : null;

        return view('user.products', compact('header', 'footer', 'products', 'selectedCategory', 'activeCategoryLabel'));
    }

    public function show($slug)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized. Admin cannot access user panel.');
        }

        $product = Product::isActive()->where('slug', $slug)->firstOrFail();

        $header = Header::isActive()->where('slug', 'product-detail')->first();
        $footer = Footer::isActive()->where('slug', 'product-detail')->first();

        return view('user.product-detail', compact('product', 'header', 'footer'));
    }

    public function search(\Illuminate\Http\Request $request)
    {
        $query = $request->input('query');
        $products = Product::isActive()
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderBy('position')
            ->get();

        $header = Header::isActive()->where('slug', 'products')->first();
        $footer = Footer::isActive()->where('slug', 'products')->first();

        return view('user.search', compact('products', 'query', 'header', 'footer'));
    }
}
