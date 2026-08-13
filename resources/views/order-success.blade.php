@extends('layouts.app')

@section('title', 'Order Placed Successfully - ApexMarket')

@section('content')
<div class="py-12 bg-slate-50 min-h-[85vh] flex items-center justify-center">
    <div class="max-w-2xl w-full mx-auto px-4 sm:px-6">
        
        <div class="bg-white border border-slate-200 rounded-3xl p-8 sm:p-12 text-center shadow-xl relative overflow-hidden">
            <!-- Top Confetti Decor Background -->
            <div class="absolute -top-10 -left-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-brand-500/10 rounded-full blur-2xl pointer-events-none"></div>

            <!-- Success Icon Badge -->
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl shadow-inner animate-bounce">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mb-2">Order Confirmed Successfully!</h1>
            <p class="text-xs sm:text-sm text-slate-500 mb-6">Thank you for your purchase. Your order request has been received and is now being processed.</p>

            <!-- Order Number Badge Card -->
            <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 max-w-sm mx-auto mb-8 space-y-1">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Order Reference Number</span>
                <div class="text-xl font-black text-emerald-700 tracking-wider flex items-center justify-center gap-2">
                    <i class="fa-solid fa-receipt text-emerald-500 text-base"></i>
                    {{ $order->order_number }}
                </div>
                <span class="text-[11px] font-bold text-slate-600 block pt-1 border-t border-slate-200/60 mt-2">
                    Total Amount Paid: <span class="text-slate-900 font-extrabold">${{ number_format($order->total_amount, 2) }}</span>
                </span>
            </div>

            <!-- Ordered Items Summary -->
            <div class="text-left mb-8 space-y-3">
                <h4 class="font-extrabold text-slate-900 text-xs uppercase tracking-wider border-b border-slate-100 pb-2">Order Summary</h4>
                <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl border border-slate-100 text-xs">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->product->image }}" class="w-10 h-10 object-cover rounded-lg border border-slate-200">
                                <div>
                                    <span class="font-bold text-slate-800 block truncate max-w-xs">{{ $item->product->name }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $item->quantity }} x ${{ number_format($item->price, 2) }}</span>
                                </div>
                            </div>
                            <span class="font-extrabold text-slate-900">${{ number_format(((float)$item->price) * ((int)$item->quantity), 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-3 rounded-xl text-xs transition-all shadow-md shadow-brand-600/20 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot"></i> Track Order Status
                </a>
                <a href="{{ route('shop') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-6 py-3 rounded-xl text-xs transition-all flex items-center gap-2">
                    <i class="fa-solid fa-store"></i> Continue Shopping
                </a>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const orderValue = {{ (float)$order->total_amount }};
        const orderNumber = @json($order->order_number);
        const orderItems = [
            @foreach($order->items as $item)
            {
                content_id: String({{ $item->product_id }}),
                content_name: @json($item->product->name ?? 'Product'),
                quantity: {{ (int)$item->quantity }},
                price: {{ (float)$item->price }}
            },
            @endforeach
        ];

        // Facebook Pixel Purchase Event
        if (typeof fbq === 'function') {
            fbq('track', 'Purchase', {
                content_ids: orderItems.map(i => i.content_id),
                content_type: 'product',
                value: orderValue,
                currency: 'USD'
            });
        }

        // TikTok Pixel CompletePayment & PlaceAnOrder Events
        if (typeof ttq === 'object' && typeof ttq.track === 'function') {
            ttq.track('CompletePayment', {
                contents: orderItems,
                value: orderValue,
                currency: 'USD'
            });
            ttq.track('PlaceAnOrder', {
                contents: orderItems,
                value: orderValue,
                currency: 'USD'
            });
        }
    });
</script>
@endsection

