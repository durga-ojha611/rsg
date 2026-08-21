@extends('layouts.store')

@section('content')
<div class="page-header">
    <div class="header-content">
        <h1>Search Results</h1>
        <p>Results for "{{ $q }}" ({{ $products->total() }})</p>
    </div>
</div>

<div class="collection-layout">
    <div class="collection-main">
        @if($products->isEmpty())
            <div style="text-align:center; padding:50px 0; color:#777;">
                <h3>No products found matching "{{ $q }}"</h3>
                <p>Try checking your spelling or using different keywords.</p>
                <a href="{{ route('home') }}" class="btn" style="margin-top:20px; display:inline-block;">Back to Home</a>
            </div>
        @else
            <div class="product-grid">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product->slug) }}" class="product-card">
                        @if($product->featured)
                            <div class="badge">Featured</div>
                        @endif
                        <div class="product-image">
                            @if($product->images->isNotEmpty())
                                <img src="{{ str_starts_with($product->images->first()->path, 'http') ? $product->images->first()->path : Storage::url($product->images->first()->path) }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <div class="no-image">No Image</div>
                            @endif
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">{{ $product->name }}</h3>
                            <div class="product-price">
                                @if($product->compare_price)
                                    <s class="compare-price">₹{{ number_format($product->compare_price, 2) }}</s>
                                @endif
                                <span class="price">₹{{ number_format($product->price, 2) }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="pagination">
                {{ $products->links('pagination::default') }}
            </div>
        @endif
    </div>
</div>
@endsection
