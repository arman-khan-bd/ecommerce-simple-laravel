@extends('layouts.app')

@section('title', 'My Wishlist - ApexMarket')

@section('content')
<div class="py-12 bg-slate-50 min-h-[85vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 flex items-center gap-3">
                    <i class="fa-solid fa-heart text-rose-500"></i> My Saved Wishlist
                </h1>
                <p class="text-sm text-slate-500 mt-1">Manage your saved favorite items</p>
            </div>
            <a href="{{ route('shop') }}" class="text-xs font-bold text-brand-600 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Continue Shopping
            </a>
        </div>

        <!-- LocalStorage Dynamic Render Container for Client Side Wishlist -->
        <div id="page-wishlist-grid" class="hidden grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4"></div>

        <!-- Empty Wishlist State -->
        <div id="page-wishlist-empty" class="hidden bg-white border border-slate-200 rounded-3xl p-12 text-center max-w-md mx-auto">
            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fa-regular fa-heart"></i>
            </div>
            <h3 class="font-bold text-slate-900 text-lg mb-1">Your wishlist is empty</h3>
            <p class="text-sm text-slate-500 mb-6">Explore our catalog and click the heart icon on any product to save it here.</p>
            <a href="{{ route('shop') }}" class="inline-block bg-brand-600 text-white font-bold px-6 py-2.5 rounded-xl text-sm hover:bg-brand-700 transition-colors shadow-md shadow-brand-600/20">
                Discover Products
            </a>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        renderFullWishlistPage();
    });

    function renderFullWishlistPage() {
        const list = JSON.parse(localStorage.getItem('apex_wishlist') || '[]');
        const grid = document.getElementById('page-wishlist-grid');
        const emptyState = document.getElementById('page-wishlist-empty');

        if (list.length > 0) {
            emptyState.classList.add('hidden');
            grid.classList.remove('hidden');

            grid.innerHTML = list.map(item => `
                <div class="group relative bg-white border border-slate-200/70 rounded-2xl overflow-hidden flex flex-col justify-between h-full transition-all duration-300 hover:shadow-xl">
                    <div>
                        <div class="relative overflow-hidden aspect-[4/3] bg-slate-100 flex items-center justify-center">
                            <a href="/shop" class="block w-full h-full">
                                <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover object-center">
                            </a>
                            <button onclick="toggleWishlistLocal(${item.id}, '${item.name.replace(/'/g, "\\'")}', '${item.image}', ${item.price}); renderFullWishlistPage();" class="absolute top-2.5 right-2.5 z-10 w-7 h-7 rounded-full bg-white text-rose-500 shadow-sm flex items-center justify-center border border-slate-100">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </button>
                        </div>
                        <div class="p-3 pt-2.5">
                            <span class="text-base sm:text-lg font-extrabold text-emerald-700">$${item.price}</span>
                            <h3 class="font-bold text-slate-900 line-clamp-1 text-xs leading-snug mt-1">
                                ${item.name}
                            </h3>
                        </div>
                    </div>
                    <div class="p-3 pt-0">
                        <button onclick="toggleCartState(this, '${item.name.replace(/'/g, "\\'")}', ${item.id}, ${item.price}, '${item.image}')" class="w-full bg-emerald-50/80 hover:bg-emerald-600 border border-emerald-200 text-emerald-700 hover:text-white font-bold py-1.5 rounded-lg text-xs flex items-center justify-center gap-1 transition-all">
                            <i class="fa-solid fa-cart-shopping text-[10px]"></i> Add to Cart
                        </button>
                    </div>
                </div>
            `).join('');
        } else {
            grid.classList.add('hidden');
            emptyState.classList.remove('hidden');
        }
    }
</script>
@endsection
