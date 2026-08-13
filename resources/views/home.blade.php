@extends('layouts.app')

@section('title', 'ApexMarket - Next-Gen Electronics & Commerce')

@section('content')
    <!-- 1. MODERN COMPACT HERO CAROUSEL WITH GLASSMORPHISM UI -->
    <section class="relative bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 overflow-hidden py-4 sm:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="swiper heroSwiper rounded-2xl border border-slate-800/80 shadow-xl overflow-hidden">
                <div class="swiper-wrapper">
                    @foreach($heroSlides as $slide)
                        @php
                            $overlayClass = match($slide->overlay_style ?? 'gradient-dark') {
                                'overlay-brand' => 'bg-gradient-to-r from-brand-950 via-indigo-950/80 to-transparent',
                                'soft-blur' => 'bg-slate-950/50 backdrop-blur-sm',
                                'minimal' => 'bg-slate-950/20',
                                default => 'bg-gradient-to-r from-slate-950 via-slate-950/80 to-transparent'
                            };
                            $animClass = match($slide->animation_effect ?? 'fade') {
                                'zoom' => 'hover:scale-110 duration-1000',
                                'slide-up' => 'translate-y-2 hover:translate-y-0 duration-700',
                                'kenburns' => 'scale-105 hover:scale-115 duration-1000',
                                default => 'scale-105 transition-transform duration-1000'
                            };
                        @endphp
                        <div class="swiper-slide min-h-[320px] sm:min-h-[360px] lg:min-h-[400px] flex items-center relative p-4 sm:p-8 lg:p-10">
                            <!-- Background Overlay Image -->
                            <div class="absolute inset-0 z-0 overflow-hidden">
                                <img src="{{ $slide->image }}" alt="{{ $slide->title }}" class="w-full h-full object-cover object-center opacity-40 {{ $animClass }}">
                                <div class="absolute inset-0 {{ $overlayClass }}"></div>
                            </div>

                            <!-- Floating Compact Glass Card Container -->
                            <div class="max-w-md relative z-10 bg-slate-900/40 backdrop-blur-xl border border-white/10 p-5 sm:p-6 rounded-2xl shadow-xl">
                                @if($slide->badge)
                                    <span class="hero-slide-badge inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-brand-500/20 text-brand-300 border border-brand-500/30 mb-2.5 backdrop-blur-md">
                                        {{ $slide->badge }}
                                    </span>
                                @endif
                                <h1 class="hero-slide-title text-xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-snug mb-2.5">
                                    {{ $slide->title }}
                                </h1>
                                <p class="hero-slide-subtitle text-xs text-slate-300 mb-4 line-clamp-2 leading-relaxed">
                                    {{ $slide->subtitle }}
                                </p>
                                <div class="hero-slide-btn flex flex-wrap items-center gap-2.5">
                                    <a href="{{ $slide->button_url }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-500 hover:to-indigo-500 text-white font-extrabold px-4 sm:px-5 py-2.5 rounded-xl text-xs transition-all shadow-md shadow-brand-600/30 hover:scale-105">
                                        {{ $slide->button_text }} <i class="fa-solid fa-arrow-right-long text-[10px]"></i>
                                    </a>
                                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white font-bold px-4 py-2.5 rounded-xl text-xs border border-white/15 backdrop-blur-md transition-all">
                                        <i class="fa-solid fa-fire text-amber-400 text-[10px]"></i> Deals
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Carousel Navigation Arrow Buttons -->
                <button class="hero-nav-prev absolute left-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-10 sm:h-10 bg-white/10 hover:bg-brand-600 text-white backdrop-blur-md rounded-full border border-white/20 flex items-center justify-center transition-all shadow-lg focus:outline-none">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button class="hero-nav-next absolute right-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-10 sm:h-10 bg-white/10 hover:bg-brand-600 text-white backdrop-blur-md rounded-full border border-white/20 flex items-center justify-center transition-all shadow-lg focus:outline-none">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>

                <!-- Slider Pagination Dots -->
                <div class="swiper-pagination !bottom-3"></div>
            </div>
        </div>
    </section>

    <!-- 2. COMPACT CATEGORIES SECTION WITH WATERMARK ICON TOP-LEFT -->
    <section id="categories" class="py-8 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-5 gap-4">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-brand-600 block">Browse Catalog</span>
                    <h2 class="text-lg sm:text-xl font-black text-slate-900">Explore Top Categories</h2>
                </div>
                
                <!-- View Switcher -->
                <div class="flex items-center bg-slate-100 p-1 rounded-xl">
                    <button id="cat-carousel-btn" onclick="toggleCategoryView('carousel')" class="px-2.5 py-1 text-xs font-bold rounded-lg bg-white text-brand-600 shadow-sm transition-all flex items-center gap-1">
                        <i class="fa-solid fa-sliders"></i> Carousel
                    </button>
                    <button id="cat-grid-btn" onclick="toggleCategoryView('grid')" class="px-2.5 py-1 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-900 transition-all flex items-center gap-1">
                        <i class="fa-solid fa-border-all"></i> Grid
                    </button>
                </div>
            </div>

            <!-- Compact Swiper Carousel View (Watermark Icon Top-Left) -->
            <div id="category-carousel-view" class="swiper categorySwiper py-2">
                <div class="swiper-wrapper">
                    @foreach($categories as $category)
                        <div class="swiper-slide">
                            <a href="{{ route('shop', ['category' => $category->slug]) }}" class="group relative overflow-hidden block bg-slate-50 border border-slate-200/80 rounded-xl p-3.5 text-center hover:bg-white hover:border-brand-500 hover:shadow-lg transition-all">
                                <!-- Watermark Icon Top Left -->
                                <i class="{{ $category->icon }} absolute -top-1 -left-1 text-3xl text-brand-500/10 group-hover:text-brand-500/20 transition-colors pointer-events-none"></i>
                                
                                <div class="w-8 h-8 mx-auto mb-1.5 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center text-xs group-hover:bg-brand-600 group-hover:text-white transition-colors relative z-10">
                                    <i class="{{ $category->icon }}"></i>
                                </div>
                                <h3 class="font-bold text-slate-900 text-[11px] group-hover:text-brand-600 transition-colors truncate relative z-10">{{ $category->name }}</h3>
                                <span class="text-[9px] text-slate-400 block mt-0.5 relative z-10">{{ $category->products_count }} items</span>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination !-bottom-2"></div>
            </div>

            <!-- Compact Grid View (Watermark Icon Top-Left) -->
            <div id="category-grid-view" class="hidden grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2.5 pt-2">
                @foreach($categories as $category)
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="group relative overflow-hidden block bg-slate-50 border border-slate-200/80 rounded-xl p-3 text-center hover:bg-white hover:border-brand-500 hover:shadow-md transition-all">
                        <!-- Watermark Icon Top Left -->
                        <i class="{{ $category->icon }} absolute -top-1 -left-1 text-2xl text-brand-500/10 group-hover:text-brand-500/20 transition-colors pointer-events-none"></i>

                        <div class="w-7 h-7 mx-auto mb-1 rounded-lg bg-brand-100/70 text-brand-600 flex items-center justify-center text-[11px] group-hover:bg-brand-600 group-hover:text-white transition-colors relative z-10">
                            <i class="{{ $category->icon }}"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 text-[10px] group-hover:text-brand-600 transition-colors truncate relative z-10">{{ $category->name }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. POPULAR PRODUCTS SECTION -->
    <section id="popular" class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-500 mb-1 block">Best Sellers</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Popular Products</h2>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-3">
                    <div class="flex items-center bg-white border border-slate-200 p-1 rounded-xl">
                        <button id="pop-carousel-btn" onclick="togglePopularView('carousel')" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-brand-600 text-white shadow-sm transition-all">
                            <i class="fa-solid fa-play mr-1"></i> Carousel
                        </button>
                        <button id="pop-grid-btn" onclick="togglePopularView('grid')" class="px-3 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-900 transition-all">
                            <i class="fa-solid fa-grid-2 mr-1"></i> Grid
                        </button>
                    </div>

                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-600 hover:text-brand-700">
                        View All <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Popular Products Swiper View -->
            <div id="popular-carousel-view" class="swiper popularSwiper py-2">
                <div class="swiper-wrapper">
                    @foreach($popularProducts as $product)
                        <div class="swiper-slide">
                            @include('partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination !-bottom-2"></div>
            </div>

            <!-- Popular Products Grid View -->
            <div id="popular-grid-view" class="hidden grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($popularProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. RECENT PRODUCTS SECTION -->
    <section id="recent" class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 mb-1 block">Fresh Additions</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Recent Products</h2>
                </div>
                <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full self-start sm:self-auto">
                    Page {{ $recentProducts->currentPage() }} of {{ $recentProducts->lastPage() }}
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-8">
                @foreach($recentProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="flex justify-center">
                {{ $recentProducts->appends(request()->query())->links('pagination::tailwind') }}
            </div>
        </div>
    </section>

    <!-- 5. FAQ SECTION -->
    <section id="faq" class="py-12 bg-slate-50 border-t border-slate-200/60">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 mb-1 block font-mono">Got Questions?</span>
                <h2 class="text-2xl font-extrabold text-slate-900">Frequently Asked Questions</h2>
            </div>

            <div class="space-y-3">
                @foreach($faqs as $index => $faq)
                    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden transition-all shadow-sm">
                        <button onclick="toggleFaq({{ $index }})" class="w-full px-5 py-4 text-left flex items-center justify-between gap-3 font-bold text-slate-900 text-sm hover:text-brand-600 transition-colors">
                            <span class="flex items-center gap-3">
                                <i class="fa-regular fa-circle-question text-brand-500 shrink-0"></i>
                                {{ $faq->question }}
                            </span>
                            <i id="faq-icon-{{ $index }}" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-300 shrink-0"></i>
                        </button>
                        <div id="faq-answer-{{ $index }}" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    // Initialize Swiper Hero Carousel
    const heroSwiper = new Swiper('.heroSwiper', {
        loop: true,
        speed: 800,
        autoplay: {
            delay: 4500,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.heroSwiper .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.hero-nav-next',
            prevEl: '.hero-nav-prev',
        },
        effect: 'fade',
        fadeEffect: { crossFade: true }
    });

    // Initialize Swiper Category Carousel (Compact 6 slides)
    const categorySwiper = new Swiper('.categorySwiper', {
        slidesPerView: 3,
        spaceBetween: 12,
        pagination: {
            el: '.categorySwiper .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            640: { slidesPerView: 4, spaceBetween: 12 },
            768: { slidesPerView: 6, spaceBetween: 14 },
            1024: { slidesPerView: 8, spaceBetween: 16 },
        }
    });

    // Initialize Swiper Popular Products Carousel (2 mobile, 5 desktop)
    const popularSwiper = new Swiper('.popularSwiper', {
        slidesPerView: 2,
        spaceBetween: 12,
        pagination: {
            el: '.popularSwiper .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            640: { slidesPerView: 3, spaceBetween: 14 },
            768: { slidesPerView: 4, spaceBetween: 16 },
            1024: { slidesPerView: 5, spaceBetween: 16 },
        }
    });

    // Category View Toggle Script
    function toggleCategoryView(mode) {
        const carouselView = document.getElementById('category-carousel-view');
        const gridView = document.getElementById('category-grid-view');
        const carouselBtn = document.getElementById('cat-carousel-btn');
        const gridBtn = document.getElementById('cat-grid-btn');

        if (mode === 'grid') {
            carouselView.classList.add('hidden');
            gridView.classList.remove('hidden');
            gridBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg bg-white text-brand-600 shadow-sm transition-all flex items-center gap-1.5';
            carouselBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-900 transition-all flex items-center gap-1.5';
        } else {
            gridView.classList.add('hidden');
            carouselView.classList.remove('hidden');
            carouselBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg bg-white text-brand-600 shadow-sm transition-all flex items-center gap-1.5';
            gridBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-900 transition-all flex items-center gap-1.5';
        }
    }

    function togglePopularView(mode) {
        const carouselView = document.getElementById('popular-carousel-view');
        const gridView = document.getElementById('popular-grid-view');
        const carouselBtn = document.getElementById('pop-carousel-btn');
        const gridBtn = document.getElementById('pop-grid-btn');

        if (mode === 'grid') {
            carouselView.classList.add('hidden');
            gridView.classList.remove('hidden');
            gridBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg bg-brand-600 text-white shadow-sm transition-all';
            carouselBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-900 transition-all';
        } else {
            gridView.classList.add('hidden');
            carouselView.classList.remove('hidden');
            carouselBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg bg-brand-600 text-white shadow-sm transition-all';
            gridBtn.className = 'px-3 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-900 transition-all';
        }
    }

    function toggleFaq(index) {
        const answer = document.getElementById(`faq-answer-${index}`);
        const icon = document.getElementById(`faq-icon-${index}`);

        if (answer.classList.contains('hidden')) {
            answer.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            answer.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }
</script>
@endsection
