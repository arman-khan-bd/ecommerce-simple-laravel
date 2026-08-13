@extends('layouts.app')

@section('title', 'My Profile & Orders - ApexMarket')

@section('content')
<div class="py-12 bg-slate-50 min-h-[85vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row gap-8">
            
            <!-- Sidebar -->
            <aside class="w-full md:w-64 shrink-0">
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm sticky top-28 text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-brand-600 to-indigo-800 text-white rounded-full flex items-center justify-center text-3xl font-extrabold mx-auto mb-4 shadow-lg shadow-brand-600/30">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-500 mb-4">{{ $user->email }}</p>
                    
                    @if($user->is_admin)
                        <span class="inline-block bg-amber-500 text-white text-[10px] font-extrabold uppercase px-3 py-1 rounded-full mb-4">
                            <i class="fa-solid fa-shield-halved mr-1"></i> Admin User
                        </span>
                    @endif

                    <div class="pt-4 border-t border-slate-100 space-y-2">
                        <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold bg-brand-50 text-brand-600">
                            <i class="fa-solid fa-user"></i> My Profile
                        </a>
                        <a href="{{ route('wishlist') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            <i class="fa-solid fa-heart"></i> My Wishlist
                        </a>
                        @if($user->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold text-amber-600 hover:bg-amber-50">
                                <i class="fa-solid fa-gauge-high"></i> Admin Panel
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Profile & Order Manager -->
            <main class="flex-grow space-y-8">
                
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs p-4 rounded-2xl font-bold flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-base"></i> {{ session('success') }}
                    </div>
                @endif

                <!-- Profile Info Form -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                    <h3 class="text-xl font-extrabold text-slate-900 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-user-pen text-brand-600"></i> Edit Profile Information
                    </h3>

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">New Password (Optional)</label>
                                <input type="password" name="password" placeholder="Leave empty to keep current" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Default Shipping Address</label>
                            <textarea name="address" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition-all shadow-md shadow-brand-600/20">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Order History Manager -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                    <h3 class="text-xl font-extrabold text-slate-900 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-box-archive text-brand-600"></i> My Orders History ({{ $orders->count() }})
                    </h3>

                    @if($orders->count() > 0)
                        <div class="space-y-4">
                            @foreach($orders as $order)
                                <div class="border border-slate-200 rounded-2xl p-5 bg-slate-50/50">
                                    <div class="flex flex-wrap items-center justify-between gap-4 pb-3 border-b border-slate-200/60 text-xs">
                                        <div>
                                            <span class="font-bold text-slate-900 text-sm block">{{ $order->order_number }}</span>
                                            <span class="text-slate-500">Placed on {{ $order->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="px-3 py-1 rounded-full font-bold uppercase text-[10px] {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $order->status }}
                                            </span>
                                            <span class="font-black text-slate-900 text-base">${{ number_format($order->total_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <!-- Items -->
                                    <div class="pt-3 space-y-2">
                                        @foreach($order->items as $item)
                                            <div class="flex items-center justify-between text-xs text-slate-700">
                                                <div class="flex items-center gap-3">
                                                    <img src="{{ $item->product->image }}" class="w-10 h-10 object-cover rounded-lg">
                                                    <span class="font-bold">{{ $item->product->name }}</span>
                                                </div>
                                                <span>Qty: <strong>{{ $item->quantity }}</strong> &times; ${{ number_format($item->price, 2) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-slate-500 text-sm">
                            <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-300 block"></i>
                            You haven't placed any orders yet. <a href="{{ route('shop') }}" class="text-brand-600 font-bold hover:underline">Start Shopping</a>
                        </div>
                    @endif
                </div>

            </main>

        </div>

    </div>
</div>
@endsection
