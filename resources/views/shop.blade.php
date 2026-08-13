@extends('layouts.app')

@section('title', 'Shop Catalog - ApexMarket')

@section('content')
    <!-- Shop Header Banner -->
    <div class="bg-slate-900 text-white py-10 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Explore Shop Catalog</h1>
                <p class="text-slate-400 text-xs sm:text-sm mt-1">Browse our complete collection of top-rated gadgets and devices.</p>
            </div>
            <nav class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-brand-400 font-semibold">Shop</span>
            </nav>
        </div>
    </div>

    <!-- Shop Content Container -->
    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Advanced Sidebar Filters -->
                <aside class="w-full lg:w-64 shrink-0">
                    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm sticky top-28 space-y-6">
                        
                        <!-- Header filter title -->
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                                <i class="fa-solid fa-sliders text-brand-600"></i> Advanced Filters
                            </h3>
                            @if(request()->has('category') || request()->has('search') || request()->has('sort') || request()->has('min_price') || request()->has('max_price') || request()->has('is_popular'))
                                <a href="{{ route('shop') }}" class="text-[11px] font-bold text-rose-500 hover:underline">
                                    Reset
                                </a>
                            @endif
                        </div>

                        <!-- Filter Form -->
                        <form action="{{ route('shop') }}" method="GET" class="space-y-5">
                            
                            <!-- Search Input (Workable directly inside Sidebar Filter) -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Search Products</h4>
                                <div class="relative w-full">
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Type keywords..." class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2 pl-9 pr-3 text-xs focus:outline-none focus:border-brand-500">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Categories list -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Category</h4>
                                <div class="space-y-1 max-h-48 overflow-y-auto pr-1">
                                    <a href="{{ route('shop', array_merge(request()->except('category', 'page'), ['category' => ''])) }}" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ !request('category') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                                        <span>All Categories</span>
                                    </a>
                                    @foreach($categories as $cat)
                                        <a href="{{ route('shop', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs font-medium transition-colors {{ request('category') === $cat->slug ? 'bg-brand-50 text-brand-600 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                                            <span class="flex items-center gap-2 truncate">
                                                <i class="{{ $cat->icon }} text-[10px] opacity-70"></i>
                                                {{ $cat->name }}
                                            </span>
                                            <span class="text-[10px] bg-slate-100 px-1.5 py-0.5 rounded text-slate-500 shrink-0">{{ $cat->products_count }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Price Range Filter -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Price Range ($)</h4>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:border-brand-500">
                                    <span class="text-slate-400 text-xs">-</span>
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:border-brand-500">
                                </div>
                            </div>

                            <!-- Additional Filters (Checkboxes) -->
                            <div class="space-y-2 pt-2 border-t border-slate-100">
                                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                                    <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') == '1' ? 'checked' : '' }} class="rounded text-brand-600 border-slate-300">
                                    In Stock Only
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                                    <input type="checkbox" name="is_popular" value="1" {{ request('is_popular') == '1' ? 'checked' : '' }} class="rounded text-brand-600 border-slate-300">
                                    Popular / Best Sellers
                                </label>
                            </div>

                            <!-- Sorting Filter -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Sort By</h4>
                                <select name="sort" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 font-bold focus:outline-none focus:border-brand-500">
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest Arrivals</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-2.5 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-colors">
                                Apply Filters <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                            </button>
                        </form>
                    </div>
                </aside>

                <!-- Product Grid Main Area -->
                <main class="flex-grow">
                    <!-- Top Bar Info & Search result active indicators -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                        <p class="text-xs font-semibold text-slate-600">
                            Showing <span class="font-bold text-slate-900">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span> of <span class="font-bold text-slate-900">{{ $products->total() }}</span> products
                        </p>

                        <!-- Active Filter Badges -->
                        <div class="flex flex-wrap items-center gap-2">
                            @if(request('search'))
                                <span class="inline-flex items-center gap-1 bg-brand-50 text-brand-700 text-xs px-3 py-1 rounded-full font-bold">
                                    Search: "{{ request('search') }}"
                                    <a href="{{ route('shop', request()->except('search')) }}" class="hover:text-rose-600 ml-1"><i class="fa-solid fa-xmark"></i></a>
                                </span>
                            @endif

                            @if(request('min_price') || request('max_price'))
                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-xs px-3 py-1 rounded-full font-bold">
                                    Price: ${{ request('min_price', 0) }} - ${{ request('max_price', '∞') }}
                                    <a href="{{ route('shop', request()->except('min_price', 'max_price')) }}" class="hover:text-rose-600 ml-1"><i class="fa-solid fa-xmark"></i></a>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Products Grid (4 Column Desktop Grid / 2 Mobile) -->
                    @if($products->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-10">
                            @foreach($products as $product)
                                @include('partials.product-card', ['product' => $product])
                            @endforeach
                        </div>

                        <!-- Pagination Links -->
                        <div class="flex justify-center">
                            {{ $products->links('pagination::tailwind') }}
                        </div>
                    @else
                        <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center max-w-md mx-auto">
                            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                            <h3 class="font-bold text-slate-900 text-lg mb-1">No products found</h3>
                            <p class="text-sm text-slate-500 mb-6">We couldn't find any products matching your active filters or search phrase.</p>
                            <a href="{{ route('shop') }}" class="inline-block bg-brand-600 text-white font-bold px-6 py-2.5 rounded-xl text-sm hover:bg-brand-700 transition-colors">
                                Reset All Filters
                            </a>
                        </div>
                    @endif
                </main>

            </div>
        </div>
    </div>
@endsection
