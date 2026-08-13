<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - ApexMarket')</title>
    
    <!-- Dynamic Favicon Support -->
    @if(file_exists(public_path('uploads/branding/favicon.ico')))
        <link rel="icon" type="image/x-icon" href="{{ asset('uploads/branding/favicon.ico') }}?v={{ time() }}">
    @elseif(file_exists(public_path('uploads/branding/favicon.png')))
        <link rel="icon" type="image/png" href="{{ asset('uploads/branding/favicon.png') }}?v={{ time() }}">
    @elseif(file_exists(public_path('uploads/branding/favicon.jpg')))
        <link rel="icon" type="image/jpeg" href="{{ asset('uploads/branding/favicon.jpg') }}?v={{ time() }}">
    @endif

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca' },
                        dark: { 800: '#1e1e2d', 900: '#151521' }
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased min-h-screen flex flex-col md:flex-row pb-20 md:pb-0">

    <!-- Mobile Slide-out Header Sidebar Drawer Overlay & Backdrop -->
    <div id="mobile-admin-drawer-backdrop" onclick="toggleAdminDrawer()" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-50 hidden md:hidden transition-opacity"></div>

    <!-- Admin Desktop Sidebar & Mobile Slide Drawer -->
    <aside id="admin-sidebar" class="fixed md:sticky top-0 left-0 bottom-0 w-72 md:w-64 bg-dark-900 text-slate-300 flex flex-col shrink-0 min-h-screen z-50 md:z-30 border-r border-slate-800 transition-transform duration-300 -translate-x-full md:translate-x-0">
        <!-- Sidebar Header -->
        <div class="p-6 border-b border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center font-extrabold shadow-md shadow-brand-600/30 overflow-hidden">
                    @if(file_exists(public_path('uploads/branding/brand_logo.png')))
                        <img src="{{ asset('uploads/branding/brand_logo.png') }}?v={{ time() }}" class="w-full h-full object-contain p-1">
                    @elseif(file_exists(public_path('uploads/branding/brand_logo.jpg')))
                        <img src="{{ asset('uploads/branding/brand_logo.jpg') }}?v={{ time() }}" class="w-full h-full object-contain p-1">
                    @else
                        <i class="fa-solid fa-shield-halved text-lg"></i>
                    @endif
                </div>
                <div>
                    <span class="font-extrabold text-white text-lg tracking-tight">Apex<span class="text-brand-500">Admin</span></span>
                    <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-widest -mt-1">Management Portal</span>
                </div>
            </div>
            <!-- Mobile Close Drawer Button -->
            <button type="button" onclick="toggleAdminDrawer()" class="md:hidden text-slate-400 hover:text-white p-1">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 p-4 space-y-1.5 text-xs font-bold overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-chart-line text-sm"></i> Dashboard Overview
            </a>

            <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.orders') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-cart-flatbed text-sm"></i> Customer Orders
            </a>

            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.products') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-box text-sm"></i> Manage Products
            </a>

            <a href="{{ route('admin.categories') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.categories') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-folder-tree text-sm"></i> Manage Categories
            </a>

            <a href="{{ route('admin.carousel') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.carousel') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-images text-sm"></i> Hero Carousel
            </a>

            <a href="{{ route('admin.shipping') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.shipping') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-truck-fast text-sm"></i> Shipping Rates
            </a>

            <a href="{{ route('admin.attributes') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.attributes') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-tags text-sm"></i> Product Attributes
            </a>

            <a href="{{ route('admin.faqs') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.faqs') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-circle-question text-sm"></i> FAQ Manager
            </a>

            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.users') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-users text-sm"></i> User Accounts
            </a>

            <a href="{{ route('admin.themes') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.themes') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-palette text-sm"></i> Appearance & Themes
            </a>

            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.settings') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-gear text-sm"></i> App Settings
            </a>

            <div class="pt-3 mt-3 border-t border-slate-800/80">
                <span class="px-4 text-[10px] uppercase font-bold text-slate-500 tracking-wider block mb-1">Storefront</span>
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition-colors">
                    <i class="fa-solid fa-store text-sm"></i> View Public Site
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-brand-600 text-white font-bold flex items-center justify-center text-xs">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <span class="block text-xs font-bold text-white truncate">{{ Auth::user()->name }}</span>
                        <span class="block text-[10px] text-slate-400">Administrator</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Logout" class="text-slate-400 hover:text-rose-400 text-sm p-1.5">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Navbar with Header Drawer Toggle & Mobile Notifications -->
        <header class="bg-white border-b border-slate-200 h-16 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-40">
            <div class="flex items-center gap-3">
                <!-- Header Drawer Left Trigger Button for Mobile View -->
                <button type="button" onclick="toggleAdminDrawer()" class="md:hidden p-2 rounded-xl text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors focus:outline-none">
                    <i class="fa-solid fa-bars-staggered text-base"></i>
                </button>

                <h1 class="font-extrabold text-slate-900 text-base sm:text-lg truncate">@yield('page_title', 'Dashboard')</h1>
            </div>
            
            <div class="flex items-center gap-3 sm:gap-4 text-xs font-semibold text-slate-600">
                <span class="hidden sm:flex items-center gap-2 bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> MySQL Connected
                </span>

                <!-- Admin Header Notifications Dropdown (Mobile & Desktop) -->
                @php
                    $unreadCount = \App\Models\Notification::where('is_read', false)->count();
                    $notifications = \App\Models\Notification::latest()->take(6)->get();
                @endphp
                <div class="relative">
                    <button type="button" onclick="toggleAdminNotifications()" class="relative p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none">
                        <i class="fa-solid fa-bell text-lg text-slate-700"></i>
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 w-4 h-4 bg-rose-500 text-white rounded-full text-[9px] font-black flex items-center justify-center animate-pulse">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Notifications Dropdown Box (Mobile Responsive Width) -->
                    <div id="admin-notifications-dropdown" class="hidden absolute right-0 mt-2 w-72 sm:w-96 bg-white border border-slate-200 rounded-3xl shadow-2xl z-50 overflow-hidden space-y-2 p-4 animate-scale-up">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h4 class="font-black text-slate-900 text-xs flex items-center gap-2">
                                <i class="fa-solid fa-bell text-brand-600"></i> Order Notifications
                                @if($unreadCount > 0)
                                    <span class="bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full text-[10px] font-extrabold">{{ $unreadCount }} New</span>
                                @endif
                            </h4>

                            @if($unreadCount > 0)
                                <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[10px] text-brand-600 font-bold hover:underline">
                                        Mark All as Read
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-72 overflow-y-auto space-y-2">
                            @forelse($notifications as $notif)
                                <a href="{{ route('admin.notifications.read', $notif) }}" class="block p-3 rounded-2xl transition-all border {{ $notif->is_read ? 'bg-slate-50 border-slate-100 text-slate-600' : 'bg-brand-50/60 border-brand-200/80 text-slate-900 font-bold' }} hover:border-brand-500">
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="text-xs font-black">{{ $notif->title }}</span>
                                        <span class="text-[9px] text-slate-400 font-semibold whitespace-nowrap">{{ $notif->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 mt-1 line-clamp-2">{{ $notif->message }}</p>
                                </a>
                            @empty
                                <div class="p-6 text-center text-slate-400 text-xs font-bold">
                                    No notifications received yet.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" class="w-8 h-8 rounded-xl object-cover border border-slate-200 shadow-sm">
                    @else
                        <div class="w-8 h-8 rounded-xl bg-brand-600 text-white font-black flex items-center justify-center text-xs shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="hidden md:inline font-bold text-slate-900">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="p-1 sm:p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs p-4 rounded-2xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-base"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 text-xs p-4 rounded-2xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-base"></i> {{ session('error') }}
                </div>
            @endif

            @yield('admin_content')
        </main>
    </div>

    <!-- Mobile Bottom Navbar (Orders Left, Products Left-Center, Overview Home Center, Users Right-Center, Settings Right) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-dark-900/95 backdrop-blur-xl border-t border-slate-800 text-slate-400 z-40 px-2 py-2 flex items-center justify-around text-[10px] font-bold shadow-2xl">
        <!-- 1. Orders (Left) -->
        <a href="{{ route('admin.orders') }}" class="flex flex-col items-center gap-1 p-1 rounded-xl transition-colors {{ request()->routeIs('admin.orders') ? 'text-brand-400 font-black' : 'hover:text-white' }}">
            <i class="fa-solid fa-cart-flatbed text-base"></i>
            <span>Orders</span>
        </a>

        <!-- 2. Products Manager (Left-Center) -->
        <a href="{{ route('admin.products') }}" class="flex flex-col items-center gap-1 p-1 rounded-xl transition-colors {{ request()->routeIs('admin.products') ? 'text-brand-400 font-black' : 'hover:text-white' }}">
            <i class="fa-solid fa-box text-base"></i>
            <span>Products</span>
        </a>

        <!-- 3. Overview Page / Home (Center Floating Button) -->
        <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center -mt-5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-500 text-white flex items-center justify-center text-xl shadow-lg shadow-brand-600/40 border-2 border-dark-900 transition-transform active:scale-95">
                <i class="fa-solid fa-house"></i>
            </div>
            <span class="mt-1 text-[10px] font-black {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}">Overview</span>
        </a>

        <!-- 4. User Manager (Right-Center) -->
        <a href="{{ route('admin.users') }}" class="flex flex-col items-center gap-1 p-1 rounded-xl transition-colors {{ request()->routeIs('admin.users') ? 'text-brand-400 font-black' : 'hover:text-white' }}">
            <i class="fa-solid fa-users text-base"></i>
            <span>Users</span>
        </a>

        <!-- 5. App Settings (Right) -->
        <a href="{{ route('admin.settings') }}" class="flex flex-col items-center gap-1 p-1 rounded-xl transition-colors {{ request()->routeIs('admin.settings') ? 'text-brand-400 font-black' : 'hover:text-white' }}">
            <i class="fa-solid fa-gear text-base"></i>
            <span>Settings</span>
        </a>
    </nav>

    <script>
        function toggleAdminDrawer() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('mobile-admin-drawer-backdrop');
            
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function toggleAdminNotifications() {
            const dropdown = document.getElementById('admin-notifications-dropdown');
            dropdown.classList.toggle('hidden');
        }

        // Close notifications dropdown on outside click
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('admin-notifications-dropdown');
            const bellBtn = e.target.closest('button[onclick="toggleAdminNotifications()"]');
            const insideDropdown = e.target.closest('#admin-notifications-dropdown');

            if (!bellBtn && !insideDropdown && dropdown && !dropdown.classList.contains('hidden')) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
