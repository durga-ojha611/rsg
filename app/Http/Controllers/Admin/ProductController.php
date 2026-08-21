<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::with('category')->when($request->filled('q'), fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$request->q.'%')->orWhere('sku', 'like', '%'.$request->q.'%')))->latest()->paginate(20)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get(), 'brands' => Brand::orderBy('name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product->load('images', 'variants'), 'categories' => Category::orderBy('name')->get(), 'brands' => Brand::orderBy('name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $product->update($data);

        return back()->with('success', 'Product updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate(['name' => ['required', 'max:255'], 'slug' => ['nullable', 'max:255', 'unique:products,slug,'.($product?->id ?? 'NULL')], 'category_id' => ['nullable', 'exists:categories,id'], 'brand_id' => ['nullable', 'exists:brands,id'], 'sku' => ['nullable', 'max:100', 'unique:products,sku,'.($product?->id ?? 'NULL')], 'description' => ['nullable'], 'price' => ['required', 'numeric', 'min:0'], 'compare_price' => ['nullable', 'numeric', 'min:0'], 'stock_quantity' => ['required', 'integer', 'min:0'], 'low_stock_threshold' => ['required', 'integer', 'min:0'], 'status' => ['required', 'in:draft,active,disabled'], 'featured' => ['nullable', 'boolean'], 'inventory_tracking' => ['nullable', 'boolean']]);
    }
}
