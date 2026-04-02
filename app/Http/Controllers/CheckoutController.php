<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Footer;
use App\Models\Header;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function product($id)
    {
        $product = Product::findOrFail($id);
        $header = Header::isActive()->where('slug', 'checkout')->first();
        $footer = Footer::isActive()->where('slug', 'checkout')->first();

        return view('user.checkout', compact('product', 'header', 'footer'));
    }

    public function index()
    {
        $userId = Auth::id();
        $cartItems = [];
        $total = 0;

        if (Auth::check()) {
            $cartItems = Cart::where('user_id', $userId)->with('product')->get();
            $total = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
        } else {
            $guestCart = session('guest_cart', []);
            foreach ($guestCart as $item) {
                $product = Product::find($item['product_id']);
                if ($product) {
                    $item['product'] = $product;
                    $total += $product->price * $item['quantity'];
                    $cartItems[] = (object) $item;
                }
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('products')->with('error', 'Your cart is empty');
        }

        $header = Header::isActive()->where('slug', 'checkout')->first();
        $footer = Footer::isActive()->where('slug', 'checkout')->first();

        return view('user.checkout', compact('cartItems', 'total', 'header', 'footer'));
    }
}
