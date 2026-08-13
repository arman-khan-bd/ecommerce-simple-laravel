<div class="group relative bg-white border border-slate-200/70 rounded-2xl overflow-hidden flex flex-col justify-between h-full transition-all duration-300 hover:shadow-xl hover:border-emerald-500/30">
    <div>
        <!-- Image Container with Fit Cover Image & Clickable Product Link -->
        <div class="relative overflow-hidden aspect-[4/3] bg-slate-100 flex items-center justify-center">
            <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
            </a>
            
            <!-- Top Left: Heart Wishlist Button (LocalStorage Sync) -->
            <button onclick="toggleWishlistLocal({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $product->image }}', {{ $product->price }})" data-product-id="{{ $product->id }}" title="Save to Wishlist" class="local-wishlist-btn absolute top-2.5 left-2.5 z-10 w-7 h-7 rounded-full bg-white/90 backdrop-blur-sm text-slate-400 hover:text-rose-500 shadow-sm flex items-center justify-center transition-colors border border-slate-100">
                <i class="fa-regular fa-heart text-[11px]"></i>
            </button>

            <!-- Top Right: Discount Pill -->
            @if($product->old_price)
                <span class="absolute top-2.5 right-2.5 z-10 bg-emerald-700 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full shadow-sm">
                    -{{ number_format((($product->old_price - $product->price) / $product->old_price) * 100, 0) }}%
                </span>
            @elseif($product->is_popular)
                <span class="absolute top-2.5 right-2.5 z-10 bg-amber-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full shadow-sm">
                    Popular
                </span>
            @endif
        </div>

        <!-- Product Body Information -->
        <div class="p-3 pt-2.5">
            <!-- Price and Weight/Unit Row -->
            <div class="flex items-center justify-between gap-1.5 mb-1">
                <div class="flex items-baseline gap-1">
                    <span class="text-base sm:text-lg font-extrabold text-emerald-700">${{ number_format($product->price, 2) }}</span>
                    @if($product->old_price)
                        <span class="text-[10px] text-slate-400 line-through">${{ number_format($product->old_price, 2) }}</span>
                    @endif
                </div>

                <!-- Unit Badge -->
                <span class="text-[9px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-100">
                    1 item
                </span>
            </div>

            <!-- Product Title -->
            <h3 class="font-bold text-slate-900 line-clamp-1 text-xs leading-snug mb-1 group-hover:text-emerald-700 transition-colors">
                <a href="{{ route('product.show', $product->slug) }}">
                    {{ $product->name }}
                </a>
            </h3>
        </div>
    </div>

    <!-- Bottom Add To Cart Button System -->
    <div class="p-3 pt-0">
        <div class="cart-btn-wrapper font-sans">
            <!-- Default Out of Cart state button -->
            <button onclick="toggleCartState(this, '{{ addslashes($product->name) }}', {{ $product->id }}, {{ $product->price }}, '{{ $product->image }}')" class="w-full bg-emerald-50/80 hover:bg-emerald-600 border border-emerald-200 text-emerald-700 hover:text-white font-bold py-1.5 rounded-lg text-xs flex items-center justify-center gap-1 transition-all shadow-none">
                <i class="fa-solid fa-cart-shopping text-[10px]"></i> Add to Cart
            </button>
            
            <!-- In-Cart Stepper State -->
            <div class="hidden flex items-center justify-between bg-emerald-600 text-white rounded-lg py-0.5 px-1.5 font-bold text-xs shadow-sm">
                <button onclick="updateQty(this, -1, {{ $product->id }})" class="w-6 h-6 flex items-center justify-center hover:bg-emerald-700 rounded text-white font-black text-xs">-</button>
                <span class="qty-count text-[11px] font-extrabold">1 in cart</span>
                <button onclick="updateQty(this, 1, {{ $product->id }})" class="w-6 h-6 flex items-center justify-center hover:bg-emerald-700 rounded text-white font-black text-xs">+</button>
            </div>
        </div>
    </div>
</div>
