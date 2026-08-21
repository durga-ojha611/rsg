<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cart(Request $request): Cart
    {
        return Cart::firstOrCreate(auth()->check() ? ['user_id' => auth()->id(), 'status' => 'active'] : ['session_id' => $request->session()->getId(), 'status' => 'active'], ['currency' => 'INR']);
    }

    public function show(Request $request)
    {
        return view('store.cart', ['cart' => $this->cart($request)->load('items.product.images', 'items.variant')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['product_id' => ['required', 'exists:products,id'], 'variant_id' => ['nullable', 'exists:product_variants,id'], 'quantity' => ['required', 'integer', 'min:1', 'max:20']]);
        $product = Product::with('variants')->whereKey($data['product_id'])->where('status', 'active')->firstOrFail();
        $variant = filled($data['variant_id']) ? $product->variants->firstWhere('id', (int) $data['variant_id']) : null;
        if ($product->variants->isNotEmpty() && ! $variant) {
            return response()->json(['success' => false, 'message' => 'Please select an available option.'], 422);
        } $available = $variant?->stock_quantity ?? $product->stock_quantity;
        if ($available < $data['quantity']) {
            return response()->json(['success' => false, 'message' => 'Requested quantity is not available.'], 422);
        } $cart = $this->cart($request);
        $item = CartItem::firstOrNew(['cart_id' => $cart->id, 'product_id' => $product->id, 'product_variant_id' => $variant?->id]);
        $item->quantity = min($available, ($item->exists ? $item->quantity : 0) + $data['quantity']);
        $item->unit_price = $variant?->price ?? $product->price;
        $item->save();

        return response()->json(['success' => true, 'message' => 'Product added to cart.', 'data' => ['count' => $cart->items()->sum('quantity')]]);
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->cart_id === $this->cart($request)->id, 403);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:20']]);
        $available = $item->variant?->stock_quantity ?? $item->product->stock_quantity;
        abort_if($data['quantity'] > $available, 422, 'Insufficient stock.');
        $item->update($data);

        return back();
    }

    public function destroy(Request $request, CartItem $item)
    {
        abort_unless($item->cart_id === $this->cart($request)->id, 403);
        $item->delete();

        return back();
    }
}
