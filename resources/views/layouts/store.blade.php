<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>{{ $title ?? 'RSG International Embroidery' }}</title><meta name="description" content="Premium personalized embroidery, apparel and home décor by RSG International.">@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body><div class="announcement"><span class="social">● &nbsp; ◉ &nbsp; ◎ &nbsp; ▶</span><span>Flat ₹100 off* on your first order | Use Code: <b>FIRST10</b></span><span></span></div>
<header class="site-header"><button class="mobile-icon" data-menu aria-label="Open navigation">☰</button><a class="brand brand-image" href="{{ route('home') }}"><img src="https://rsgie.com/cdn/shop/files/logo2.png?v=1781247457&width=200" alt="RSG International Embroidery" style="width: 100px; height: 100px; object-fit: contain; background: #080808;"></a><nav class="main-nav" data-nav><a href="{{ route('home') }}" class="active">HOME</a><a href="{{ route('collections.show', 'custom-patches') }}">CUSTOM PATCHES</a><a href="{{ route('collections.show', 'customized-tshirts') }}">CUSTOMIZED TSHIRTS</a><a href="{{ route('collections.show', 'hoodies') }}">HOODIES</a><div class="nav-item"><a href="{{ route('collections.show', 'home-decor') }}" style="display:flex;align-items:center;gap:4px;">HOME DECOR <svg width="10" height="6" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1L5 5L9 1"/></svg></a><div class="dropdown"><a href="{{ route('collections.show', 'wall-hanging-arts') }}">WALL ART</a><a href="{{ route('collections.show', 'table-tops') }}">TABLE TOPS</a><a href="{{ route('collections.show', 'cushion') }}">CUSHIONS</a></div></div><div class="nav-item"><a href="javascript:void(0);" style="display:flex;align-items:center;gap:4px;">SUPPORT <svg width="10" height="6" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1L5 5L9 1"/></svg></a><div class="dropdown"><a href="{{ route('contact') }}">CONTACT</a></div></div><a href="/about-us">ABOUT US</a></nav><div class="header-actions"><button id="search-trigger" aria-label="Search" style="display:flex;align-items:center;cursor:pointer;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>@auth<a href="{{ route('account') }}" aria-label="Account" style="display:flex;align-items:center;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></a>@else<a href="{{ route('login') }}" aria-label="Login" style="display:flex;align-items:center;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></a>@endauth<a href="{{ route('cart.show') }}" aria-label="Cart" style="display:flex;align-items:center;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg><span data-cart-count>{{ App\Models\CartItem::whereHas('cart',fn($q)=>auth()->check()?$q->where('user_id',auth()->id()):$q->where('session_id',session()->getId()))->sum('quantity') }}</span></a></div></header>
@if(session('success'))<div class="flash">{{ session('success') }}</div>@endif<main>@yield('content')</main>
<footer id="footer"><div><a class="brand footer-brand" href="/"><span class="brand-rsg">RSG</span><small>INTERNATIONAL EMBROIDERY</small></a><p>Premium custom embroidered apparel and home décor, combining skilled craftsmanship and quality materials.</p></div><div><h4>Quick Links</h4><a href="/">Home</a><a href="/collections/hoodies">All Products</a><a href="#">About Us</a><a href="#">Contact Us</a></div><div><h4>Customer Support</h4><a href="#">Shipping Policy</a><a href="#">Return & Refund Policy</a><a href="#">Privacy Policy</a><a href="#">Terms & Conditions</a></div><div><h4>Sign up & save 15%</h4><p>Get a 15% discount on your first order.</p><form class="subscribe"><input type="email" placeholder="Your email"><button>Subscribe</button></form></div><small class="copyright">© {{ date('Y') }} RSG International Embroidery Pvt Ltd.</small></footer>
<div class="toast" data-toast></div>

<!-- Search Drawer Overlay -->
<div id="search-overlay" class="search-overlay"></div>

<!-- Search Drawer -->
<div id="search-drawer" class="search-drawer">
    <div class="search-drawer-header">
        <span class="search-drawer-label">WHAT ARE YOU LOOKING FOR?</span>
        <button id="search-close" class="search-close-btn" aria-label="Close Search">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>
    
    <div class="search-drawer-input-wrapper">
        <input type="text" id="search-input" class="search-drawer-input" placeholder="Search..." autocomplete="off">
        <button id="search-submit" class="search-submit-icon" aria-label="Submit Search">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </button>
    </div>

    <div id="search-results-container" style="display:none;">
        <span class="search-products-label">PRODUCTS</span>
        <div id="search-results-list" class="search-results-list">
            <!-- Results will be injected here via JS -->
        </div>
        
        <a href="#" id="search-full-btn" class="search-full-btn">
            <span id="search-full-text">Search for "..."</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
    </div>
    <div id="search-loading" class="search-loading" style="display:none;">
        <div class="spinner"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchTrigger = document.getElementById('search-trigger');
        const searchOverlay = document.getElementById('search-overlay');
        const searchDrawer = document.getElementById('search-drawer');
        const searchClose = document.getElementById('search-close');
        const searchInput = document.getElementById('search-input');
        const searchResultsContainer = document.getElementById('search-results-container');
        const searchResultsList = document.getElementById('search-results-list');
        const searchFullBtn = document.getElementById('search-full-btn');
        const searchFullText = document.getElementById('search-full-text');
        const searchSubmit = document.getElementById('search-submit');
        const searchLoading = document.getElementById('search-loading');
        let debounceTimer;

        // Toggle Drawer
        const openDrawer = () => {
            searchOverlay.classList.add('active');
            searchDrawer.classList.add('active');
            setTimeout(() => searchInput.focus(), 300);
            document.body.style.overflow = 'hidden';
        };

        const closeDrawer = () => {
            searchOverlay.classList.remove('active');
            searchDrawer.classList.remove('active');
            document.body.style.overflow = '';
        };

        searchTrigger.addEventListener('click', openDrawer);
        searchClose.addEventListener('click', closeDrawer);
        searchOverlay.addEventListener('click', closeDrawer);

        // Fetch Live Results
        searchInput.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            const query = e.target.value.trim();
            
            if (query.length < 2) {
                searchResultsContainer.style.display = 'none';
                return;
            }

            searchLoading.style.display = 'flex';
            
            debounceTimer = setTimeout(() => {
                fetch(`/api/search?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        searchLoading.style.display = 'none';
                        searchResultsList.innerHTML = '';
                        
                        if (data.length > 0) {
                            data.forEach(product => {
                                const priceHtml = product.compare_price 
                                    ? `<s style="color:#999; margin-right:6px; font-size:12px;">₹${product.compare_price}</s> <span>₹${product.price}</span>` 
                                    : `<span>₹${product.price}</span>`;
                                    
                                const imgSrc = product.image ? product.image : '/placeholder.jpg';
                                
                                const html = `
                                    <a href="${product.url}" class="search-result-item">
                                        <img src="${imgSrc}" alt="${product.name}">
                                        <div class="search-item-info">
                                            <h4>${product.name}</h4>
                                            <div class="search-item-price">${priceHtml}</div>
                                        </div>
                                    </a>
                                `;
                                searchResultsList.insertAdjacentHTML('beforeend', html);
                            });
                            
                            searchFullText.innerText = `Search for "${query}"`;
                            searchFullBtn.href = `/search?q=${encodeURIComponent(query)}`;
                            searchResultsContainer.style.display = 'block';
                        } else {
                            searchResultsList.innerHTML = '<p style="color:#777; padding:10px 0;">No products found.</p>';
                            searchFullText.innerText = `Search for "${query}"`;
                            searchFullBtn.href = `/search?q=${encodeURIComponent(query)}`;
                            searchResultsContainer.style.display = 'block';
                        }
                    })
                    .catch(err => {
                        searchLoading.style.display = 'none';
                        console.error('Search error:', err);
                    });
            }, 400);
        });

        const submitFullSearch = () => {
            const query = searchInput.value.trim();
            if (query) {
                window.location.href = `/search?q=${encodeURIComponent(query)}`;
            }
        };

        searchSubmit.addEventListener('click', submitFullSearch);
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') submitFullSearch();
        });
    });
</script>
</body></html>
