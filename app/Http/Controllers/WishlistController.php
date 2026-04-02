<?php

namespace App\Http\Controllers;
 
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Header;
use App\Models\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistItems = Wishlist::where('user_id', Auth::id())->with('product')->get();
        
        $header = Header::isActive()->where('slug', 'products')->first();
        $footer = Footer::isActive()->where('slug', 'products')->first();

        return view('user.wishlist', compact('wishlistItems', 'header', 'footer'));
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $wishlist = Wishlist::where('user_id', Auth::id())
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return back()->with('success', 'Product removed from wishlist!');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id
        ]);

        return back()->with('success', 'Product added to wishlist!');
    }

    public function destroy(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }
        $wishlist->delete();
        
        return back()->with('success', 'Product removed from wishlist!');
    }
}
