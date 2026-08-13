@extends('layouts.app')

@section('title', $product->name . ' - ApexMarket')

@section('content')
    <!-- Breadcrumb Header -->
    <div class="bg-white border-b border-slate-200 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-600 transition-colors">Home</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <a href="{{ route('shop') }}" class="hover:text-brand-600 transition-colors">Shop</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="hover:text-brand-600 transition-colors">{{ $product->category->name }}</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-slate-900 font-bold truncate max-w-xs">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-10 shadow-sm mb-12">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                    
                    <!-- Left: Gallery & Main Image -->
                    <div class="space-y-4">
                        <div class="relative aspect-square rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 group shadow-sm">
                            <img id="main-product-image" src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center transition-all duration-300">
                            @if($product->is_popular)
                                <span class="absolute top-4 left-4 bg-amber-500 text-white text-xs font-extrabold px-3 py-1 rounded-md shadow-md uppercase tracking-wider">
                                    <i class="fa-solid fa-fire mr-1"></i> Best Seller
                                </span>
                            @endif
                        </div>

                        <!-- Dynamic Gallery Thumbnails -->
                        @php
                            $allGallery = array_merge([$product->image], is_array($product->gallery) ? $product->gallery : []);
                        @endphp
                        <div class="grid grid-cols-4 gap-3">
                            @foreach($allGallery as $idx => $galleryUrl)
                                <button type="button" onclick="selectGalleryPhoto('{{ $galleryUrl }}', this)" class="gallery-thumb-btn aspect-square rounded-xl overflow-hidden border-2 {{ $idx === 0 ? 'border-brand-600 shadow-sm' : 'border-slate-200 hover:border-brand-500' }} focus:outline-none transition-all">
                                    <img src="{{ $galleryUrl }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Right: Product Info & Actions -->
                    <div>
                        <!-- Category Tag & Stock Status -->
                        <div class="flex items-center justify-between gap-4 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-600 border border-brand-100">
                                <i class="{{ $product->category->icon }}"></i>
                                {{ $product->category->name }}
                            </span>

                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200/60 flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i> In Stock ({{ $product->stock }} available)
                            </span>
                        </div>

                        <!-- Title -->
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight mb-4">
                            {{ $product->name }}
                        </h1>

                        <!-- Pricing Container (Dynamic with Attribute Selection) -->
                        <div class="flex items-baseline gap-4 mb-6">
                            <span id="product-display-price" class="text-3xl sm:text-4xl font-extrabold text-slate-900">${{ number_format($product->price, 2) }}</span>
                            @if($product->old_price)
                                <span class="text-lg text-slate-400 line-through font-medium">${{ number_format($product->old_price, 2) }}</span>
                                <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-md border border-rose-200/60">
                                    SAVE {{ number_format((($product->old_price - $product->price) / $product->old_price) * 100, 0) }}%
                                </span>
                            @endif
                        </div>

                        <!-- Attribute-Based Variant Selection Pill Buttons -->
                        @if(is_array($product->attribute_prices) && count($product->attribute_prices) > 0)
                            <div class="mb-6 space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Select Variant / Specification:</label>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($product->attribute_prices as $aIdx => $attr)
                                        <button type="button" onclick="selectVariantPrice({{ $attr['price'] }}, {{ $attr['gallery_index'] ?? 0 }}, this)" class="variant-pill-btn px-4 py-2 rounded-xl border text-xs font-bold transition-all {{ $aIdx === 0 ? 'border-brand-600 bg-brand-50 text-brand-600 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300' }}">
                                            {{ $attr['name'] }} (${{ number_format($attr['price'], 2) }})
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Short Description -->
                        <p class="text-slate-600 text-sm leading-relaxed mb-6">
                            {{ $product->description }}
                        </p>

                        <!-- Product Tags Badges -->
                        @if($product->tags)
                            <div class="mb-6 flex flex-wrap items-center gap-1.5 text-[11px] font-bold">
                                <span class="text-slate-400 mr-1"><i class="fa-solid fa-tags"></i> Tags:</span>
                                @foreach(array_map('trim', explode(',', $product->tags)) as $tag)
                                    <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg border border-slate-200/70">#{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Quantity Selector & Action Buttons -->
                        <div class="space-y-4 pt-4 border-t border-slate-100">
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-slate-700">Quantity:</span>
                                <div class="flex items-center border border-slate-300 rounded-xl bg-slate-50 overflow-hidden">
                                    <button onclick="decrementQty()" class="px-3.5 py-2 text-slate-600 hover:bg-slate-200 transition-colors font-bold text-sm">-</button>
                                    <input id="product-qty" type="text" value="1" readonly class="w-12 text-center bg-transparent text-sm font-bold text-slate-800 focus:outline-none">
                                    <button onclick="incrementQty()" class="px-3.5 py-2 text-slate-600 hover:bg-slate-200 transition-colors font-bold text-sm">+</button>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-4 pt-2">
                                <button onclick="handleDetailAddToCart()" class="flex-1 bg-brand-600 hover:bg-brand-500 text-white font-bold py-3.5 px-6 rounded-xl transition-all shadow-lg shadow-brand-600/30 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                                </button>
                                <button onclick="handleDetailBuyNow()" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-bold py-3.5 px-6 rounded-xl transition-colors flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-bolt text-yellow-400"></i> Buy Now
                                </button>
                            </div>
                        </div>

                        <!-- Value Perks / Trust Badges -->
                        <div class="grid grid-cols-3 gap-4 pt-8 mt-8 border-t border-slate-100 text-center">
                            <div class="p-3 bg-slate-50 rounded-xl">
                                <i class="fa-solid fa-truck-fast text-brand-600 text-xl mb-1"></i>
                                <h6 class="text-xs font-bold text-slate-800">Free Express Delivery</h6>
                                <span class="text-[10px] text-slate-500">2-3 Business Days</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl">
                                <i class="fa-solid fa-shield-halved text-brand-600 text-xl mb-1"></i>
                                <h6 class="text-xs font-bold text-slate-800">1-Year Warranty</h6>
                                <span class="text-[10px] text-slate-500">Official Brand Coverage</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl">
                                <i class="fa-solid fa-rotate-left text-brand-600 text-xl mb-1"></i>
                                <h6 class="text-xs font-bold text-slate-800">30 Days Return</h6>
                                <span class="text-[10px] text-slate-500">100% Money Back</span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Detailed Specifications & Rich Text HTML Render -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-10 shadow-sm mb-12">
                <h3 class="text-xl font-extrabold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-brand-600"></i> Technical Details & Specifications
                </h3>
                <div class="prose max-w-none text-slate-700 text-xs leading-relaxed space-y-2">
                    {!! $product->details ?? 'Full technical manual and breakdown coming soon.' !!}
                </div>
            </div>

            <!-- Related Products Grid -->
            @if($relatedProducts->count() > 0)
                <div>
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-extrabold text-slate-900">You Might Also Like</h3>
                        <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="text-xs font-bold text-brand-600 hover:underline">View Category</a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedProducts as $relProduct)
                            @include('partials.product-card', ['product' => $relProduct])
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection

@section('scripts')
<script>
    const productId = {{ $product->id }};
    const productName = @json($product->name);
    const productImage = @json($product->image);
    let currentPrice = {{ (float)$product->price }};

    document.addEventListener('DOMContentLoaded', () => {
        // Track Product ViewContent event on Facebook & TikTok Pixels
        if (typeof fbq === 'function') {
            fbq('track', 'ViewContent', {
                content_name: productName,
                content_ids: [String(productId)],
                content_type: 'product',
                value: currentPrice,
                currency: 'USD'
            });
        }
        if (typeof ttq === 'object' && typeof ttq.track === 'function') {
            ttq.track('ViewContent', {
                content_id: String(productId),
                content_name: productName,
                content_type: 'product',
                value: currentPrice,
                currency: 'USD'
            });
        }
    });

    function selectGalleryPhoto(src, btn) {
        document.getElementById('main-product-image').src = src;
        
        // Highlight active gallery thumbnail
        document.querySelectorAll('.gallery-thumb-btn').forEach(b => {
            b.classList.remove('border-brand-600', 'shadow-sm');
            b.classList.add('border-slate-200');
        });

        if (btn) {
            btn.classList.remove('border-slate-200');
            btn.classList.add('border-brand-600', 'shadow-sm');
        }
    }

    function selectVariantPrice(price, galleryIdx, btn) {
        currentPrice = parseFloat(price);
        // 1. Update Price Display
        document.getElementById('product-display-price').innerText = '$' + parseFloat(price).toFixed(2);
        
        // 2. Select & Sync Linked Gallery Image by Index
        const galleryButtons = document.querySelectorAll('.gallery-thumb-btn');
        const targetIndex = parseInt(galleryIdx);

        if (galleryButtons.length > targetIndex) {
            const targetBtn = galleryButtons[targetIndex];
            const targetImg = targetBtn.querySelector('img');
            if (targetImg && targetImg.src) {
                selectGalleryPhoto(targetImg.src, targetBtn);
            }
        }

        // 3. Highlight Selected Attribute Pill Button
        document.querySelectorAll('.variant-pill-btn').forEach(b => {
            b.className = 'variant-pill-btn px-4 py-2 rounded-xl border text-xs font-bold transition-all border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300';
        });
        if (btn) {
            btn.className = 'variant-pill-btn px-4 py-2 rounded-xl border text-xs font-bold transition-all border-brand-600 bg-brand-50 text-brand-600 shadow-sm';
        }
    }

    function incrementQty() {
        const qtyInput = document.getElementById('product-qty');
        qtyInput.value = parseInt(qtyInput.value) + 1;
    }

    function decrementQty() {
        const qtyInput = document.getElementById('product-qty');
        if (parseInt(qtyInput.value) > 1) {
            qtyInput.value = parseInt(qtyInput.value) - 1;
        }
    }

    function handleDetailAddToCart() {
        const qty = parseInt(document.getElementById('product-qty').value) || 1;
        let cart = getCartStorage();
        const existing = cart.find(i => i.id == productId);

        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({ id: productId, name: productName, price: currentPrice, image: productImage, qty: qty });
        }

        saveCartStorage(cart);
        showToast(qty + ' item(s) added to cart!');
        trackPixelAddToCart(productId, productName, currentPrice, qty);
        openCartDrawer();
    }

    function handleDetailBuyNow() {
        const qty = parseInt(document.getElementById('product-qty').value) || 1;
        let cart = getCartStorage();
        const existing = cart.find(i => i.id == productId);

        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({ id: productId, name: productName, price: currentPrice, image: productImage, qty: qty });
        }

        saveCartStorage(cart);
        trackPixelAddToCart(productId, productName, currentPrice, qty);
        const subtotal = cart.reduce((acc, i) => acc + (i.price * i.qty), 0);
        trackPixelInitiateCheckout(cart, subtotal);
        window.location.href = "{{ route('checkout') }}";
    }
</script>
@endsection
