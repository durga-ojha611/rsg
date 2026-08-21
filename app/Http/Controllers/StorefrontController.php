<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home()
    {
        return view('store.home', ['categories' => Category::with('products.images')->where('is_active', true)->get(), 'featured' => Product::with('images')->where('status', 'active')->latest()->limit(10)->get()]);
    }

    public function collection(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::with('images')->where('category_id', $category->id)->where('status', 'active')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('min'), fn ($q) => $q->where('price', '>=', $request->decimal('min')))
            ->when($request->filled('max'), fn ($q) => $q->where('price', '<=', $request->decimal('max')))
            ->orderBy(...match ($request->get('sort')) {
                'price-asc' => ['price', 'asc'], 'price-desc' => ['price', 'desc'], default => ['created_at', 'desc']
            })->paginate(16)->withQueryString();

        return view('store.collection', compact('category', 'products'));
    }

    public function product(string $slug)
    {
        $product = Product::with(['images', 'variants.attributeValues.attribute'])->where('slug', $slug)->where('status', 'active')->firstOrFail();
        $related = Product::with('images')->where('category_id', $product->category_id)->whereKeyNot($product->id)->where('status', 'active')->limit(5)->get();

        return view('store.product', compact('product', 'related'));
    }

    public function search(Request $request)
    {
        $q = $request->string('q');
        
        $products = Product::with('images')
            ->where('status', 'active')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('name', 'like', '%' . $q . '%')
                             ->orWhere('description', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(16)
            ->withQueryString();

        return view('store.search', compact('products', 'q'));
    }

    public function apiSearch(Request $request)
    {
        $q = $request->string('q');
        
        if (empty(trim($q))) {
            return response()->json([]);
        }
        
        $products = Product::with('images')
            ->where('status', 'active')
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', '%' . $q . '%')
                      ->orWhere('description', 'like', '%' . $q . '%');
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $results = $products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'url' => route('products.show', $product->slug),
                'price' => number_format((float)$product->price, 2),
                'compare_price' => $product->compare_price ? number_format((float)$product->compare_price, 2) : null,
                'image' => $product->images->first() ? (str_starts_with($product->images->first()->path, 'http') ? $product->images->first()->path : \Illuminate\Support\Facades\Storage::url($product->images->first()->path)) : null
            ];
        });

        return response()->json($results);
    }
}
