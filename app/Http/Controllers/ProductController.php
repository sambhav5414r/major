<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use App\Models\Header;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $header = Header::isActive()->where('slug', 'products')->first();
        $footer = Footer::isActive()->where('slug', 'products')->first();
        $products = Product::isActive()->orderBy('position')->get();

        return view('user.products', compact('header', 'footer', 'products'));
    }

    public function show($slug)
    {
        $product = Product::isActive()->where('slug', $slug)->firstOrFail();

        $header = Header::isActive()->where('slug', 'product-detail')->first();
        $footer = Footer::isActive()->where('slug', 'product-detail')->first();

        return view('user.product-detail', compact('product', 'header', 'footer'));
    }
}

