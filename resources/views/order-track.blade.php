@extends('layouts.app')

@section('title', 'Track Your Order - ApexMarket')

@section('content')
<div class="py-12 bg-slate-50 min-h-[85vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Tracking Search Bar -->
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-600 mb-1 block font-mono">Live Package Tracking</span>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-3">Track Your Order</h1>
            <p class="text-xs sm:text-sm text-slate-500 mb-6">Enter your Order Reference Number (e.g. ORD-64A7F9) to view real-time delivery status.</p>

            <form action="{{ route('order.track') }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1">
                    <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="Enter Order Number (e.g. ORD-XXXXX)" required class="w-full bg-white border border-slate-300 rounded-2xl py-3 pl-10 pr-4 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500 shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-barcode text-sm"></i>
                    </div>
                </div>
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-3 rounded-2xl text-xs shadow-md shadow-brand-600/20 transition-all shrink-0">
                    Track Now <i class="fa-solid fa-magnifying-glass ml-1"></i>
                </button>
            </form>
        </div>

        @if(request()->has('order_number'))
            @if($order)
                <!-- Found Order Result View -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-10 shadow-lg space-y-8">
                    
                    <!-- Top Status Summary -->
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Order Reference</span>
                            <h3 class="text-xl font-black text-slate-900 flex items-center gap-2">
                                <i class="fa-solid fa-box text-brand-600"></i> {{ $order->order_number }}
                            </h3>
                            <span class="text-xs text-slate-500">Placed on {{ $order->created_at->format('M d, Y - h:i A') }}</span>
                        </div>

                        <div class="text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $order->status === 'delivered' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                <i class="fa-solid fa-truck-ramp-box"></i> Status: {{ ucfirst($order->status) }}
                            </span>
                            <span class="text-xs font-extrabold text-slate-900 block mt-1">Total: ${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <!-- Visual Timeline Stepper -->
                    <div>
                        <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-400 mb-6">Delivery Progress</h4>
                        
                        <div class="grid grid-cols-4 gap-2 relative">
                            <!-- Stepper Line Background -->
                            <div class="absolute top-4 left-[12.5%] right-[12.5%] h-1 bg-slate-200 z-0 rounded-full"></div>
                            <div class="absolute top-4 left-[12.5%] h-1 bg-emerald-500 z-0 rounded-full transition-all duration-700"
                                 style="width: {{ $order->status === 'delivered' ? '75%' : ($order->status === 'shipped' ? '50%' : ($order->status === 'processing' ? '25%' : '0%')) }}"></div>

                            <!-- Step 1: Order Placed -->
                            <div class="text-center relative z-10 space-y-2">
                                <div class="w-9 h-9 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center mx-auto text-xs shadow-md">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="block text-xs font-bold text-slate-900">Order Placed</span>
                                <span class="text-[10px] text-slate-400">Confirmed</span>
                            </div>

                            <!-- Step 2: Processing -->
                            <div class="text-center relative z-10 space-y-2">
                                <div class="w-9 h-9 rounded-full {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }} font-bold flex items-center justify-center mx-auto text-xs shadow-md">
                                    <i class="fa-solid fa-gears"></i>
                                </div>
                                <span class="block text-xs font-bold text-slate-900">Processing</span>
                                <span class="text-[10px] text-slate-400">Packaging</span>
                            </div>

                            <!-- Step 3: On The Way -->
                            <div class="text-center relative z-10 space-y-2">
                                <div class="w-9 h-9 rounded-full {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }} font-bold flex items-center justify-center mx-auto text-xs shadow-md">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </div>
                                <span class="block text-xs font-bold text-slate-900">On The Way</span>
                                <span class="text-[10px] text-slate-400">In Transit</span>
                            </div>

                            <!-- Step 4: Delivered -->
                             <div class="text-center relative z-10 space-y-2">
                                <div class="w-9 h-9 rounded-full {{ $order->status === 'delivered' ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }} font-bold flex items-center justify-center mx-auto text-xs shadow-md transition-all duration-500">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <span class="block text-xs font-bold {{ $order->status === 'delivered' ? 'text-emerald-700' : 'text-slate-900' }}">Delivered</span>
                                <span class="text-[10px] text-slate-400">Arrival</span>
                            </div>
                        </div>
                    </div>

                    <!-- Items Included -->
                    <div class="pt-6 border-t border-slate-100 space-y-3">
                        <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-400">Items in Shipment</h4>
                        <div class="space-y-2">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->product->image }}" class="w-10 h-10 object-cover rounded-lg border border-slate-200">
                                        <div>
                                            <span class="font-bold text-slate-900 block truncate max-w-xs">{{ $item->product->name }}</span>
                                            <span class="text-slate-500 text-[10px]">Qty: {{ $item->quantity }}</span>
                                        </div>
                                    </div>
                                    <span class="font-extrabold text-emerald-700">${{ number_format(((float)$item->price) * ((int)$item->quantity), 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <!-- Order Not Found Warning -->
                <div class="bg-white border border-slate-200 rounded-3xl p-10 text-center max-w-md mx-auto shadow-sm">
                    <div class="w-14 h-14 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-3 text-xl">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-1">Order Not Found</h3>
                    <p class="text-xs text-slate-500">We couldn't find any order matching "<span class="font-bold text-slate-800">{{ request('order_number') }}</span>". Please double-check your order reference number.</p>
                </div>
            @endif
        @endif

    </div>
</div>
@endsection
