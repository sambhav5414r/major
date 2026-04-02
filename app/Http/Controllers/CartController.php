<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Footer;
use App\Models\Header;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = [];
        $total = 0;

        if (Auth::check()) {
            // Logged in user - get from database
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
            $total = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
        } else {
            // Guest user - get from session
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

        $header = Header::isActive()->where('slug', 'products')->first();
        $footer = Footer::isActive()->where('slug', 'products')->first();

        return view('user.cart', compact('cartItems', 'total', 'header', 'footer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min|1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity ?? 1;

        if (Auth::check()) {
            // Logged in user
            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $request->product_id)
                ->first();

            if ($cart) {
                $cart->increment('quantity', $quantity);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                    'quantity' => $quantity,
                ]);
            }
        } else {
            // Guest user - store in session
            $guestCart = session('guest_cart', []);
            $found = false;
            foreach ($guestCart as &$item) {
                if ($item['product_id'] == $request->product_id) {
                    $item['quantity'] += $quantity;
                    $found = true;
                    break;
                }
            }
            if (! $found) {
                $guestCart[] = [
                    'product_id' => $request->product_id,
                    'quantity' => $quantity,
                ];
            }
            session(['guest_cart' => $guestCart]);
        }

        return back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated successfully!');
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }
        $cart->delete();

        return back()->with('success', 'Product removed from cart!');
    }
}
