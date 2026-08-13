<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ApexMarket - Next-Gen Electronics & Premium E-Commerce')</title>

    <!-- SEO Meta Tags & OpenGraph Social Sharing -->
    <meta name="description" content="Shop top-rated laptops, smartphones, noise-canceling headphones, and modern accessories with fast shipping.">
    <meta name="keywords" content="electronics, smartphones, laptops, audio, headphones, gadgets, online shop">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="http://localhost:8000">
    <meta property="og:title" content="ApexMarket - Next-Gen Electronics & Premium E-Commerce">
    <meta property="og:description" content="Shop top-rated laptops, smartphones, noise-canceling headphones, and modern accessories.">
    @if(file_exists(public_path('uploads/branding/og_social_share.png')))
        <meta property="og:image" content="{{ asset('uploads/branding/og_social_share.png') }}">
    @elseif(file_exists(public_path('uploads/branding/og_social_share.jpg')))
        <meta property="og:image" content="{{ asset('uploads/branding/og_social_share.jpg') }}">
    @else
        <meta property="og:image" content="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1200&q=80">
    @endif
    @if(file_exists(public_path('uploads/branding/favicon.ico')))
        <link rel="icon" type="image/x-icon" href="{{ asset('uploads/branding/favicon.ico') }}?v={{ time() }}">
    @elseif(file_exists(public_path('uploads/branding/favicon.png')))
        <link rel="icon" type="image/png" href="{{ asset('uploads/branding/favicon.png') }}?v={{ time() }}">
    @elseif(file_exists(public_path('uploads/branding/favicon.jpg')))
        <link rel="icon" type="image/jpeg" href="{{ asset('uploads/branding/favicon.jpg') }}?v={{ time() }}">
    @else
        <link rel="icon" type="image/x-icon" href="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=64&q=80">
    @endif

    <!-- Google Analytics (GA4) Global Site Tag -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-X89234K091"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-X89234K091');
    </script>

    <!-- Facebook Pixel Code -->
    <script>
      !function(f,b,e,v,n,t,s)
      {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
      n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '1098239481230491');
      fbq('track', 'PageView');
    </script>

    <!-- TikTok Pixel Code -->
    <script>
    !function (w, d, t) {
      w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","attach","once","on","off","trigger","load","set","plugins"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};
      ttq.load('C983J29183921');
      ttq.page();
    }(window, document, 'ttq');
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Tailwind CSS (via CDN for instant seamless styling) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        },
                        dark: {
                            800: '#1e1e2d',
                            900: '#151521',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        /* Swiper custom overrides */
        .swiper-pagination-bullet {
            background: rgba(255, 255, 255, 0.5) !important;
            opacity: 1 !important;
            transition: all 0.3s ease !important;
        }
        .swiper-pagination-bullet-active {
            background: #6366f1 !important;
            width: 28px !important;
            border-radius: 6px !important;
        }

        .hero-slide-badge, .hero-slide-title, .hero-slide-subtitle, .hero-slide-btn {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .swiper-slide-active .hero-slide-badge {
            opacity: 1;
            transform: translateY(0);
            transition-delay: 0.2s;
        }

        .swiper-slide-active .hero-slide-title {
            opacity: 1;
            transform: translateY(0);
            transition-delay: 0.4s;
        }

        .swiper-slide-active .hero-slide-subtitle {
            opacity: 1;
            transform: translateY(0);
            transition-delay: 0.6s;
        }

        .swiper-slide-active .hero-slide-btn {
            opacity: 1;
            transform: translateY(0);
            transition-delay: 0.8s;
        }

        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Toast styling */
        #toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s ease;
        }
        /* Preloader Splash Screen styling */
        /* Preloader Splash Screen styling */
        #preloader {
            position: fixed;
            inset: 0;
            background: #0f172a;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        #preloader.fade-out {
            opacity: 0;
            visibility: hidden;
        }
    </style>
    @yield('styles')
</head>
<body class="flex flex-col min-h-screen overflow-x-hidden">

    <!-- Preloader Splash Screen (Centered with Uploaded Icon Support) -->
    <div id="preloader">
        <div class="relative flex items-center justify-center mb-6">
            <!-- Pulsing Ring Spinner with Uploaded Icon Image -->
            <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-brand-600 to-indigo-800 animate-bounce flex items-center justify-center p-3 text-white text-3xl shadow-2xl shadow-brand-500/50 overflow-hidden border border-white/20">
                @if(file_exists(public_path('uploads/branding/brand_logo.png')))
                    <img src="{{ asset('uploads/branding/brand_logo.png') }}" class="w-full h-full object-contain">
                @elseif(file_exists(public_path('uploads/branding/brand_logo.jpg')))
                    <img src="{{ asset('uploads/branding/brand_logo.jpg') }}" class="w-full h-full object-contain">
                @else
                    <i class="fa-solid fa-shop text-4xl"></i>
                @endif
            </div>
            <div class="absolute -inset-4 rounded-[32px] border-2 border-brand-500/40 animate-ping pointer-events-none"></div>
        </div>
        <div class="text-center">
            <h2 class="text-3xl font-black text-white tracking-tight">Apex<span class="text-brand-500">Market</span></h2>
            <p class="text-xs text-slate-400 font-bold tracking-widest uppercase mt-2 flex items-center justify-center gap-2">
                <i class="fa-solid fa-spinner animate-spin text-brand-500 text-sm"></i> Loading store resources...
            </p>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">

                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group">
                    <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-brand-600 to-indigo-800 flex items-center justify-center text-white shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform overflow-hidden p-1">
                        @if(file_exists(public_path('uploads/branding/brand_logo.png')))
                            <img src="{{ asset('uploads/branding/brand_logo.png') }}?v={{ time() }}" class="w-full h-full object-contain">
                        @elseif(file_exists(public_path('uploads/branding/brand_logo.jpg')))
                            <img src="{{ asset('uploads/branding/brand_logo.jpg') }}?v={{ time() }}" class="w-full h-full object-contain">
                        @else
                            <i class="fa-solid fa-shop text-lg sm:text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <span class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Apex<span class="text-brand-600">Market</span></span>
                        <span class="hidden sm:block text-[10px] uppercase font-bold tracking-widest text-slate-400 -mt-1">Next-Gen Commerce</span>
                    </div>
                </a>

                <!-- Search Bar (Desktop) -->
                <form action="{{ route('shop') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-8">
                    <div class="relative w-full">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products, brands, categories..." class="w-full bg-slate-100/80 border border-transparent rounded-full py-2.5 pl-11 pr-12 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all shadow-inner">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <button type="submit" class="absolute inset-y-1 right-1 px-4 bg-brand-600 text-white rounded-full text-xs font-semibold hover:bg-brand-700 transition-colors">
                            Search
                        </button>
                    </div>
                </form>

                <!-- Action Nav Icons -->
                <div class="flex items-center gap-3 sm:gap-6">
                    <a href="{{ route('shop') }}" class="text-sm font-semibold text-slate-700 hover:text-brand-600 transition-colors hidden sm:flex items-center gap-1.5">
                        <i class="fa-solid fa-store text-slate-400"></i> Shop All
                    </a>
                    <a href="{{ route('order.track') }}" class="text-sm font-bold text-slate-700 hover:text-brand-600 transition-colors flex items-center gap-1.5 px-3 py-1.5 rounded-full hover:bg-slate-100">
                        <i class="fa-solid fa-truck-fast text-brand-600"></i> Track Order
                    </a>

                    <!-- Wishlist Dropdown Trigger & Popover -->
                    <div class="relative group">
                        <button onclick="toggleWishlistDropdown()" class="relative p-2 text-slate-600 hover:text-rose-500 transition-colors rounded-full hover:bg-slate-100 focus:outline-none" title="Wishlist">
                            <i class="fa-regular fa-heart text-lg sm:text-xl"></i>
                            <span id="wishlist-badge" class="hidden absolute top-0 right-0 sm:top-1 sm:right-1 w-4 h-4 bg-rose-500 text-white text-[10px] font-bold rounded-full items-center justify-center">0</span>
                        </button>

                        <!-- Wishlist Dropdown Popover -->
                        <div id="wishlist-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-slate-200 rounded-2xl shadow-2xl p-4 z-50">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                                <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-heart text-rose-500"></i> Saved Wishlist
                                </h4>
                                <a href="{{ route('wishlist') }}" class="text-[11px] font-bold text-brand-600 hover:underline">View All</a>
                            </div>
                            <div id="wishlist-dropdown-items" class="max-h-60 overflow-y-auto space-y-2 text-xs">
                                <p class="text-slate-400 text-center py-4">No saved items in wishlist.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Right Side Drawer Trigger -->
                    <button onclick="openCartDrawer()" class="relative p-2 text-slate-600 hover:text-emerald-600 transition-colors rounded-full hover:bg-slate-100 focus:outline-none" title="Shopping Cart">
                        <i class="fa-solid fa-cart-shopping text-lg sm:text-xl"></i>
                        <span id="cart-badge" class="hidden absolute top-0 right-0 sm:top-1 sm:right-1 w-4 sm:w-5 h-4 sm:h-5 bg-emerald-600 text-white text-[10px] font-bold rounded-full items-center justify-center shadow-md">0</span>
                    </button>

                    <!-- Mobile Menu Toggle Button -->
                    <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-slate-700 hover:text-brand-600 focus:outline-none">
                        <i id="mobile-menu-icon" class="fa-solid fa-bars text-xl"></i>
                    </button>

                    <div class="hidden sm:block h-6 w-px bg-slate-200"></div>

                    @auth
                        <div class="flex items-center gap-2">
                            <a href="{{ route('profile') }}" class="hidden lg:inline-flex items-center gap-2 bg-slate-900 text-white text-xs font-semibold px-4 py-2.5 rounded-full hover:bg-brand-600 transition-colors shadow-md shadow-slate-900/10">
                                <i class="fa-solid fa-user"></i> Profile
                            </a>
                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="hidden lg:inline-flex items-center gap-2 bg-amber-500 text-white text-xs font-bold px-3 py-2 rounded-full hover:bg-amber-600 transition-colors shadow-md">
                                    <i class="fa-solid fa-shield-halved"></i> Admin
                                </a>
                            @endif
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden lg:inline-flex items-center gap-2 bg-brand-600 text-white text-xs font-semibold px-4 py-2.5 rounded-full hover:bg-brand-500 transition-colors shadow-md shadow-brand-600/20">
                            <i class="fa-solid fa-right-to-bracket"></i> Sign In
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-100 space-y-3">
                <form action="{{ route('shop') }}" method="GET" class="w-full">
                    <div class="relative w-full">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." class="w-full bg-slate-100 border border-transparent rounded-xl py-2 pl-10 pr-4 text-sm focus:outline-none focus:border-brand-500">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </div>
                    </div>
                </form>
                <div class="flex flex-col gap-2 font-semibold text-sm text-slate-700">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-house text-brand-600"></i> Home
                    </a>
                    <a href="{{ route('shop') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-store text-brand-600"></i> All Products
                    </a>
                    <a href="{{ route('order.track') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-brand-600"></i> Track Order
                    </a>
                    <a href="{{ route('home') }}#categories" class="px-3 py-2 rounded-lg hover:bg-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-list text-brand-600"></i> Categories
                    </a>
                    <a href="{{ route('home') }}#faq" class="px-3 py-2 rounded-lg hover:bg-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-circle-question text-brand-600"></i> FAQ
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Dynamic Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Toast Notification Component -->
    <div id="toast" class="bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700/50">
        <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
        <span id="toast-message" class="text-sm font-medium">Action completed successfully!</span>
    </div>

    <!-- Storefront Mobile Bottom Navigation Bar (Fixed at bottom on mobile screens) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-slate-200/80 z-40 px-3 py-2 shadow-2xl">
        <div class="flex items-center justify-around text-center">
            
            <!-- Item 1: Categories Drawer Toggle -->
            <button type="button" onclick="openFrontCategoriesDrawer()" class="flex flex-col items-center justify-center gap-1 text-slate-600 hover:text-brand-600 transition-colors">
                <i class="fa-solid fa-list-ul text-lg"></i>
                <span class="text-[10px] font-bold">Categories</span>
            </button>

            <!-- Item 2: Search Drawer Toggle -->
            <button type="button" onclick="openFrontSearchDrawer()" class="flex flex-col items-center justify-center gap-1 text-slate-600 hover:text-brand-600 transition-colors">
                <i class="fa-solid fa-magnifying-glass text-lg"></i>
                <span class="text-[10px] font-bold">Search</span>
            </button>

            <!-- Item 3: Home Page (Elevated Badge) -->
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center -mt-5">
                <div class="w-12 h-12 rounded-full bg-brand-600 text-white flex items-center justify-center text-xl shadow-lg shadow-brand-600/40 ring-4 ring-white">
                    <i class="fa-solid fa-house"></i>
                </div>
                <span class="text-[10px] font-extrabold text-brand-600 mt-1">Home</span>
            </a>

            <!-- Item 4: Shop Catalog -->
            <a href="{{ route('shop') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('shop') ? 'text-brand-600' : 'text-slate-600' }} hover:text-brand-600 transition-colors">
                <i class="fa-solid fa-store text-lg"></i>
                <span class="text-[10px] font-bold">Shop</span>
            </a>

            <!-- Item 5: Logged User (Profile) vs Non-Logged User (Cart Trigger) -->
            @auth
                <a href="{{ route('profile') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('profile') ? 'text-brand-600' : 'text-slate-600' }} hover:text-brand-600 transition-colors">
                    <i class="fa-solid fa-user text-lg"></i>
                    <span class="text-[10px] font-bold">Profile</span>
                </a>

                <!-- Item 6 (Logged User Cart) -->
                <button type="button" onclick="openCartDrawer()" class="flex flex-col items-center justify-center gap-1 text-slate-600 hover:text-brand-600 transition-colors relative">
                    <i class="fa-solid fa-basket-shopping text-lg"></i>
                    <span class="text-[10px] font-bold">Cart</span>
                </button>
            @else
                <!-- Item 5 (Non-Logged User Cart Trigger) -->
                <button type="button" onclick="openCartDrawer()" class="flex flex-col items-center justify-center gap-1 text-slate-600 hover:text-brand-600 transition-colors relative">
                    <i class="fa-solid fa-basket-shopping text-lg"></i>
                    <span class="text-[10px] font-bold">Cart</span>
                </button>
            @endauth

        </div>
    </div>

    <!-- Frontend Mobile Categories Slide-Out Drawer -->
    <div id="front-categories-backdrop" onclick="closeFrontCategoriesDrawer()" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 transition-opacity"></div>
    <div id="front-categories-drawer" class="fixed top-0 left-0 h-full w-4/5 max-w-xs bg-white z-50 shadow-2xl transform -translate-x-full transition-transform duration-300 flex flex-col">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                <i class="fa-solid fa-list-ul text-brand-600"></i> Browse Categories
            </h3>
            <button onclick="closeFrontCategoriesDrawer()" class="text-slate-400 hover:text-slate-600 font-bold">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="p-4 overflow-y-auto space-y-2 flex-1">
            @php
                $drawCategories = \App\Models\Category::all();
            @endphp

            <a href="{{ route('shop') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-100 text-xs font-bold text-slate-800 transition-colors">
                <i class="fa-solid fa-border-all text-brand-600 text-base"></i> All Categories
            </a>

            @foreach($drawCategories as $drawCat)
                <a href="{{ route('shop', ['category' => $drawCat->slug]) }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-brand-50 text-xs font-bold text-slate-800 hover:text-brand-600 transition-colors">
                    <div class="flex items-center gap-3">
                        <i class="{{ $drawCat->icon }} text-brand-600 text-base"></i>
                        <span>{{ $drawCat->name }}</span>
                    </div>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Frontend Mobile Quick Search Popover Drawer -->
    <div id="front-search-backdrop" onclick="closeFrontSearchDrawer()" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 transition-opacity"></div>
    <div id="front-search-drawer" class="fixed top-0 inset-x-0 bg-white z-50 shadow-2xl p-6 transform -translate-y-full transition-transform duration-300 rounded-b-3xl">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-black text-slate-900 text-sm flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-brand-600"></i> Search Products
            </h4>
            <button onclick="closeFrontSearchDrawer()" class="text-slate-400 hover:text-slate-600 font-bold">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('shop') }}" method="GET" class="w-full">
            <div class="relative">
                <input type="text" name="search" placeholder="Type product name, category, or keyword..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 pl-10 pr-24 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </div>
                <button type="submit" class="absolute right-2 top-1.5 bottom-1.5 bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-4 rounded-xl text-xs transition-colors shadow-md shadow-brand-600/20">
                    Search
                </button>
            </div>
        </form>
    </div>

    <!-- Right Side Cart Drawer Overlay -->
    <div id="cart-drawer-backdrop" onclick="closeCartDrawer()" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 transition-opacity"></div>
    <div id="cart-drawer" class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">
        <!-- Drawer Header -->
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="font-extrabold text-slate-900 text-lg flex items-center gap-2">
                <i class="fa-solid fa-cart-shopping text-emerald-600"></i> Your Cart Items
            </h3>
            <button onclick="closeCartDrawer()" class="w-8 h-8 rounded-full bg-white text-slate-400 hover:text-slate-900 flex items-center justify-center border border-slate-200">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Drawer Body Items Container -->
        <div id="cart-drawer-items" class="flex-1 overflow-y-auto p-6 space-y-4 text-sm">
            <div class="text-center py-12 text-slate-400">
                <i class="fa-solid fa-basket-shopping text-4xl mb-3 text-slate-200 block"></i>
                Your shopping cart is currently empty.
            </div>
        </div>

        <!-- Drawer Footer Checkout -->
        <div class="p-6 border-t border-slate-100 bg-slate-50/50 space-y-4">
            <div class="flex items-center justify-between text-base font-extrabold text-slate-900">
                <span>Subtotal</span>
                <span id="cart-total-price">$0.00</span>
            </div>
            <a href="{{ route('checkout') }}" class="block text-center w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-3.5 rounded-xl transition-all shadow-lg shadow-emerald-600/20 text-sm">
                Proceed to Checkout <i class="fa-solid fa-arrow-right-long ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark-900 text-slate-300 pt-12 sm:pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 sm:gap-10 pb-12 border-b border-slate-800/80">

                <!-- Company Info -->
                <div class="sm:col-span-2">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white font-bold shadow-md shadow-brand-600/30">
                            <i class="fa-solid fa-shop"></i>
                        </div>
                        <span class="text-2xl font-extrabold text-white">Apex<span class="text-brand-500">Market</span></span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6 max-w-sm">
                        Your trusted destination for premium electronics, cutting-edge technology, and modern accessories. Quality backed by full brand warranties.
                    </p>
                    <div class="flex items-center gap-3">
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">Quick Navigation</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:text-white transition-colors">Shop Catalog</a></li>
                        <li><a href="{{ route('home') }}#categories" class="hover:text-white transition-colors">Top Categories</a></li>
                        <li><a href="{{ route('home') }}#popular" class="hover:text-white transition-colors">Popular Deals</a></li>
                        <li><a href="{{ route('home') }}#faq" class="hover:text-white transition-colors">Help & FAQ</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">Customer Care</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#" onclick="showToast('Order Status loaded')" class="hover:text-white transition-colors">Order Tracking</a></li>
                        <li><a href="#" onclick="showToast('Shipping Policy loaded')" class="hover:text-white transition-colors">Shipping Info</a></li>
                        <li><a href="#" onclick="showToast('Returns Portal loaded')" class="hover:text-white transition-colors">Returns & Exchanges</a></li>
                        <li><a href="#" onclick="showToast('Warranty loaded')" class="hover:text-white transition-colors">Warranty Terms</a></li>
                        <li><a href="#" onclick="showToast('Privacy Policy loaded')" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">Stay Connected</h3>
                    <p class="text-xs text-slate-400 mb-4">Subscribe for VIP discounts, tech drops, and special offers.</p>
                    <form onsubmit="event.preventDefault(); showToast('Subscribed to VIP Newsletter!');" class="space-y-2">
                        <input type="email" required placeholder="Enter your email" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-brand-500">
                        <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors shadow-md shadow-brand-600/20">
                            Subscribe <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Bottom Copyright & Payment Methods -->
            <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400 text-center md:text-left">
                <p>&copy; {{ date('Y') }} ApexMarket Inc. All rights reserved. Crafted with Laravel & Tailwind.</p>
                <div class="flex items-center gap-4 text-xl text-slate-500">
                    <i class="fa-brands fa-cc-visa hover:text-white transition-colors"></i>
                    <i class="fa-brands fa-cc-mastercard hover:text-white transition-colors"></i>
                    <i class="fa-brands fa-cc-paypal hover:text-white transition-colors"></i>
                    <i class="fa-brands fa-cc-apple-pay hover:text-white transition-colors"></i>
                    <i class="fa-brands fa-cc-stripe hover:text-white transition-colors"></i>
                </div>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Global Toast & Mobile Nav Script -->
    <script>
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toast-message');
            toastMsg.innerText = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('mobile-menu-icon');
            menu.classList.toggle('hidden');
            if (menu.classList.contains('hidden')) {
                icon.className = 'fa-solid fa-bars text-xl';
            } else {
                icon.className = 'fa-solid fa-xmark text-xl';
            }
        }

        // Hide Preloader Splash Screen (Only show on initial refresh, skip on internal page navigation)
        window.addEventListener('DOMContentLoaded', () => {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                if (sessionStorage.getItem('apex_app_loaded')) {
                    preloader.style.display = 'none';
                } else {
                    sessionStorage.setItem('apex_app_loaded', 'true');
                    setTimeout(() => {
                        preloader.classList.add('fade-out');
                        setTimeout(() => {
                            preloader.style.display = 'none';
                        }, 500);
                    }, 600);
                }
            }
        });

        // LOCAL STORAGE WISHLIST & CART DRAWER SYSTEM
        document.addEventListener('DOMContentLoaded', () => {
            renderWishlistFromStorage();
            renderCartFromStorage();
        });

        // Wishlist LocalStorage Helpers
        function getWishlistStorage() {
            return JSON.parse(localStorage.getItem('apex_wishlist') || '[]');
        }

        function saveWishlistStorage(items) {
            localStorage.setItem('apex_wishlist', JSON.stringify(items));
            renderWishlistFromStorage();
        }

        function toggleWishlistLocal(id, name, image, price) {
            let list = getWishlistStorage();
            const index = list.findIndex(i => i.id == id);

            if (index > -1) {
                list.splice(index, 1);
                showToast('Removed ' + name + ' from Wishlist');
            } else {
                list.push({ id, name, image, price });
                showToast('Saved ' + name + ' to Wishlist!');
            }
            saveWishlistStorage(list);
        }

        function renderWishlistFromStorage() {
            const list = getWishlistStorage();
            const badge = document.getElementById('wishlist-badge');
            const itemsContainer = document.getElementById('wishlist-dropdown-items');

            if (list.length > 0) {
                badge.innerText = list.length;
                badge.classList.remove('hidden');
                badge.classList.add('flex');

                itemsContainer.innerHTML = list.map(item => `
                    <div class="flex items-center justify-between p-2 hover:bg-slate-50 rounded-xl border border-slate-100">
                        <div class="flex items-center gap-2.5 overflow-hidden">
                            <img src="${item.image}" class="w-8 h-8 object-cover rounded-md">
                            <div class="overflow-hidden">
                                <span class="font-bold text-slate-800 text-[11px] truncate block">${item.name}</span>
                                <span class="text-emerald-700 font-extrabold text-[10px]">$${item.price}</span>
                            </div>
                        </div>
                        <button onclick="toggleWishlistLocal(${item.id}, '${item.name.replace(/'/g, "\\'")}', '${item.image}', ${item.price})" class="text-rose-500 hover:text-rose-700 p-1">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                `).join('');
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('flex');
                itemsContainer.innerHTML = `<p class="text-slate-400 text-center py-4">No saved items in wishlist.</p>`;
            }

            // Sync heart icons state across product cards
            document.querySelectorAll('.local-wishlist-btn').forEach(btn => {
                const pid = btn.getAttribute('data-product-id');
                const isSaved = list.some(i => i.id == pid);
                if (isSaved) {
                    btn.innerHTML = `<i class="fa-solid fa-heart text-rose-500 text-xs"></i>`;
                } else {
                    btn.innerHTML = `<i class="fa-regular fa-heart text-xs"></i>`;
                }
            });
        }

        function toggleWishlistDropdown() {
            const dropdown = document.getElementById('wishlist-dropdown');
            dropdown.classList.toggle('hidden');
        }

        // Cart Right Drawer & LocalStorage Helpers
        function getCartStorage() {
            return JSON.parse(localStorage.getItem('apex_cart') || '[]');
        }

        function saveCartStorage(items) {
            localStorage.setItem('apex_cart', JSON.stringify(items));
            renderCartFromStorage();
        }

        // Facebook & TikTok Pixel Helper Functions
        function trackPixelAddToCart(pid, productName, price, qty = 1) {
            if (typeof fbq === 'function') {
                fbq('track', 'AddToCart', {
                    content_name: productName,
                    content_ids: [String(pid)],
                    content_type: 'product',
                    value: parseFloat(price) * parseInt(qty),
                    currency: 'USD'
                });
            }
            if (typeof ttq === 'object' && typeof ttq.track === 'function') {
                ttq.track('AddToCart', {
                    content_id: String(pid),
                    content_name: productName,
                    value: parseFloat(price) * parseInt(qty),
                    currency: 'USD',
                    quantity: parseInt(qty)
                });
            }
        }

        function trackPixelInitiateCheckout(items, totalValue) {
            if (typeof fbq === 'function') {
                fbq('track', 'InitiateCheckout', {
                    content_ids: items.map(i => String(i.id)),
                    num_items: items.reduce((acc, i) => acc + (parseInt(i.qty) || 1), 0),
                    value: parseFloat(totalValue),
                    currency: 'USD'
                });
            }
            if (typeof ttq === 'object' && typeof ttq.track === 'function') {
                ttq.track('InitiateCheckout', {
                    contents: items.map(i => ({
                        content_id: String(i.id),
                        content_name: i.name,
                        quantity: parseInt(i.qty) || 1,
                        price: parseFloat(i.price)
                    })),
                    value: parseFloat(totalValue),
                    currency: 'USD'
                });
            }
        }

        function openCartDrawer() {
            document.getElementById('cart-drawer-backdrop').classList.remove('hidden');
            document.getElementById('cart-drawer').classList.remove('translate-x-full');
        }

        function closeCartDrawer() {
            document.getElementById('cart-drawer-backdrop').classList.add('hidden');
            document.getElementById('cart-drawer').classList.add('translate-x-full');
        }

        function toggleCartState(btn, productName, pid, price, image) {
            let cart = getCartStorage();
            const existing = cart.find(i => i.id == pid);

            if (!existing) {
                cart.push({ id: pid, name: productName, price: price, image: image, qty: 1 });
                saveCartStorage(cart);
                showToast(productName + ' added to cart!');
                trackPixelAddToCart(pid, productName, price, 1);
            }

            const wrapper = btn.closest('.cart-btn-wrapper');
            if (wrapper) {
                wrapper.children[0].classList.add('hidden');
                wrapper.children[1].classList.remove('hidden');
            }
        }

        function updateQty(btn, change, pid) {
            let cart = getCartStorage();
            const item = cart.find(i => i.id == pid);

            if (item) {
                item.qty += change;
                if (change > 0) {
                    trackPixelAddToCart(pid, item.name, item.price, 1);
                }
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id != pid);
                    showToast('Item removed from cart');
                }
                saveCartStorage(cart);
            }

            const wrapper = btn.closest('.cart-btn-wrapper');
            if (wrapper && item) {
                const qtySpan = wrapper.querySelector('.qty-count');
                if (item.qty <= 0) {
                    wrapper.children[1].classList.add('hidden');
                    wrapper.children[0].classList.remove('hidden');
                } else if (qtySpan) {
                    qtySpan.innerText = item.qty + ' in cart';
                }
            }
        }

        function renderCartFromStorage() {
            const cart = getCartStorage();
            const badge = document.getElementById('cart-badge');
            const drawerItems = document.getElementById('cart-drawer-items');
            const totalPriceEl = document.getElementById('cart-total-price');

            let totalQty = 0;
            let totalPrice = 0;

            if (cart.length > 0) {
                drawerItems.innerHTML = cart.map(item => {
                    totalQty += item.qty;
                    totalPrice += (item.price * item.qty);
                    return `
                        <div class="flex items-center justify-between gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-100">
                            <img src="${item.image}" class="w-12 h-12 object-cover rounded-xl border border-slate-200">
                            <div class="flex-1 overflow-hidden">
                                <h5 class="font-bold text-slate-900 text-xs truncate">${item.name}</h5>
                                <span class="text-emerald-700 font-extrabold text-xs">$${item.price}</span>
                            </div>
                            <div class="flex items-center bg-white border border-slate-200 rounded-lg p-1">
                                <button onclick="updateQty(this, -1, ${item.id})" class="w-6 h-6 flex items-center justify-center font-bold text-slate-600 hover:bg-slate-100 rounded">-</button>
                                <span class="px-2 text-xs font-bold text-slate-800">${item.qty}</span>
                                <button onclick="updateQty(this, 1, ${item.id})" class="w-6 h-6 flex items-center justify-center font-bold text-slate-600 hover:bg-slate-100 rounded">+</button>
                            </div>
                        </div>
                    `;
                }).join('');

                badge.innerText = totalQty;
                badge.classList.remove('hidden');
                badge.classList.add('flex');
                totalPriceEl.innerText = '$' + totalPrice.toFixed(2);
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('flex');
                totalPriceEl.innerText = '$0.00';
                drawerItems.innerHTML = `
                    <div class="text-center py-12 text-slate-400">
                        <i class="fa-solid fa-basket-shopping text-4xl mb-3 text-slate-200 block"></i>
                        Your shopping cart is currently empty.
                    </div>
                `;
            }
        }

        // Frontend Mobile Categories Drawer Helpers
        function openFrontCategoriesDrawer() {
            document.getElementById('front-categories-backdrop').classList.remove('hidden');
            document.getElementById('front-categories-drawer').classList.remove('-translate-x-full');
        }

        function closeFrontCategoriesDrawer() {
            document.getElementById('front-categories-backdrop').classList.add('hidden');
            document.getElementById('front-categories-drawer').classList.add('-translate-x-full');
        }

        // Frontend Mobile Search Popover Helpers
        function openFrontSearchDrawer() {
            document.getElementById('front-search-backdrop').classList.remove('hidden');
            document.getElementById('front-search-drawer').classList.remove('-translate-y-full');
        }

        function closeFrontSearchDrawer() {
            document.getElementById('front-search-backdrop').classList.add('hidden');
            document.getElementById('front-search-drawer').classList.add('-translate-y-full');
        }
    </script>
    @yield('scripts')
</body>
</html>
