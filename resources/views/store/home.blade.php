@extends('layouts.store',['title'=>'RSG International Embroidery']) @section('content')
<div class="hero-slider-wrapper">
    <button class="slider-nav prev" onclick="moveSlide(-1)">&#10094;</button>
    <button class="slider-nav next" onclick="moveSlide(1)">&#10095;</button>
    <div class="hero-slider" id="heroSlider">
        <div class="hero-slide">
            <img src="/images/hero-banner-1.png" alt="Custom Embroidery" class="slider-img">
        </div>
        <div class="hero-slide">
            <img src="/images/hero-banner-2.png" alt="Custom Patches" class="slider-img">
        </div>
        <div class="hero-slide">
            <img src="/images/hero-banner-3.png" alt="Elegance Woven Into Every Stitch" class="slider-img">
        </div>
    </div>
</div>
<script>
    let currentSlide = 0;
    function moveSlide(direction) {
        const slider = document.getElementById('heroSlider');
        const slides = document.querySelectorAll('.hero-slide');
        const totalSlides = slides.length;
        currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
        slider.style.transform = `translateX(-${currentSlide * 100}%)`;
    }
    setInterval(() => moveSlide(1), 6000);
</script>
<div class="trust-ticker">
<div class="ticker-track"><span><img src="https://rsgie.com/cdn/shop/files/limited_time_offer.png?v=1777074381&width=64" alt=""> Limited Stock – Order Before It’s Gone</span><span><img src="https://rsgie.com/cdn/shop/files/globaln_shipping.png?v=1777074333&width=64" alt=""> Worldwide Shipping Available</span><span><img src="https://rsgie.com/cdn/shop/files/premium_quality_fabric.png?v=1777074265&width=64" alt=""> Premium Quality Fabrics Only</span><span><img src="https://rsgie.com/cdn/shop/files/tusted_customer.png?v=1777074297&width=64" alt=""> Trusted by Happy Customers</span></div>
<div class="ticker-track" aria-hidden="true"><span><img src="https://rsgie.com/cdn/shop/files/limited_time_offer.png?v=1777074381&width=64" alt=""> Limited Stock – Order Before It’s Gone</span><span><img src="https://rsgie.com/cdn/shop/files/globaln_shipping.png?v=1777074333&width=64" alt=""> Worldwide Shipping Available</span><span><img src="https://rsgie.com/cdn/shop/files/premium_quality_fabric.png?v=1777074265&width=64" alt=""> Premium Quality Fabrics Only</span><span><img src="https://rsgie.com/cdn/shop/files/tusted_customer.png?v=1777074297&width=64" alt=""> Trusted by Happy Customers</span></div>
</div>
<section class="category-strip">@foreach($categories->take(6) as $category) @php($p=$category->products->first())<a href="{{ route('collections.show',$category->slug) }}"><img src="{{ $p?->images->first()?->path }}" alt="{{ $category->name }}"><b>{{ $category->name }}</b></a>@endforeach</section>
<section class="merch" id="featured"><header><h2>Featured Products</h2><span>✦</span></header><div class="product-grid">@foreach($featured as $product)<x-product-card :product="$product"/>@endforeach</div></section>
@foreach($categories->take(3) as $category) @if($category->products->isNotEmpty())<section class="merch"><header><h2>{{ $category->name }}</h2><span>✦</span></header><div class="product-grid">@foreach($category->products->take(5) as $product)<x-product-card :product="$product"/>@endforeach</div><a class="show-all" href="{{ route('collections.show',$category->slug) }}">Show All</a></section>@endif @endforeach
<section class="made-for-you"><h2>MADE FOR YOU</h2><div>@foreach($featured->skip(4)->take(5) as $product)<a href="{{ route('products.show',$product->slug) }}"><img src="{{ $product->images->first()?->path }}" alt="{{ $product->name }}"><span>▶</span></a>@endforeach</div></section>
<section class="why-rsg"><header><h2>Why Choose RSG International?</h2><p>Combining craftsmanship, innovation, and customization to create premium embroidered products that elevate brands, apparel, and home décor across the world.</p></header><div class="why-grid">
<article><img src="https://rsgie.com/cdn/shop/files/Master_Craftsmanship.jpg" alt=""><h3>Master Craftsmanship</h3><p>Skilled artisans and modern embroidery expertise create intricate designs with precision, elegance, and attention to every detail.</p></article>
<article><img src="https://rsgie.com/cdn/shop/files/Fully_Customized_Solutions.jpg" alt=""><h3>Fully Customized Solutions</h3><p>For fashion brands, uniforms, home décor or promotional products, every piece is customized to your specifications.</p></article>
<article><img src="https://rsgie.com/cdn/shop/files/Superior_Quality_Standards.jpg" alt=""><h3>Superior Quality Standards</h3><p>Premium fabrics, threads and finishing techniques ensure durability and a refined appearance.</p></article>
<article><img src="https://rsgie.com/cdn/shop/files/Global_Reach_Reliable_Service.jpg" alt=""><h3>Global Reach, Reliable Service</h3><p>Seamless support and dependable worldwide shipping bring embroidery projects to life.</p></article>
</div></section>
<section class="love-section"><header><h2>We Get Loved</h2><span>✦</span></header><div class="love-grid"><article class="love-score"><h3>We let our customers speak for themselves.</h3><b>4.98 average</b><p>213 reviews</p></article><article><b>★★★★★</b><p>Outstanding embroidery quality and flawless detailing. Every order was delivered exactly as promised.</p><strong>Aarav Mehta</strong><small>Fashion Brand Owner, Mumbai</small></article><article><b>★★★★★</b><p>Beautiful craftsmanship and premium finishing throughout. The customized designs exceeded our expectations.</p><strong>Sophia Williams</strong><small>Home Décor Retailer, London</small></article><article><b>★★★★★</b><p>Professional service with excellent communication. Their team handled our bulk order with remarkable consistency.</p><strong>Rahul Khanna</strong><small>Corporate Merchandise Consultant, Delhi</small></article></div></section>
<section class="steps-section"><div><h2>Create Your Custom Embroidery in 3 Simple Steps</h2><p>Choose your product, upload your artwork or logo, and leave the rest to our embroidery experts. We carefully craft every order and deliver a premium finished product to your doorstep.</p><details open><summary>Step 1: Select Your Product</summary><p>Browse our apparel, cushions and custom embroidery products to find the perfect item.</p></details><details><summary>Step 2: Upload Your Design</summary><p>Upload your logo, artwork, text or preferred embroidery placement. Our team reviews every design.</p></details><details><summary>Step 3: Place Your Order</summary><p>Complete checkout and your product is expertly crafted, quality-checked and delivered.</p></details></div><img src="https://rsgie.com/cdn/shop/files/rsg_international.png" alt="RSG embroidery process"></section>
@endsection
