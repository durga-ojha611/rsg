<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);

        return view('account.wishlist', ['items' => $wishlist->items()->with('product.images')->get()]);
    }

    public function toggle(Request $request, Product $product)
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        $item = $wishlist->items()->where('product_id', $product->id)->first();
        $added = ! $item;
        $item ? $item->delete() : $wishlist->items()->create(['product_id' => $product->id]);

        return response()->json(['success' => true, 'message' => $added ? 'Added to wishlist.' : 'Removed from wishlist.', 'data' => ['added' => $added]]);
    }
}
