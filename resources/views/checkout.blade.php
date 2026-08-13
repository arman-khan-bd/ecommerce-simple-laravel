@extends('layouts.app')

@section('title', 'Checkout Order - ApexMarket')

@section('content')
<div class="py-10 bg-slate-50 min-h-[85vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 flex items-center gap-3">
                    <i class="fa-solid fa-credit-card text-brand-600"></i> Checkout Order
                </h1>
                <p class="text-xs text-slate-500 mt-1">Complete your shipping and payment details to finalize purchase</p>
            </div>
            <a href="{{ route('shop') }}" class="text-xs font-bold text-brand-600 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Return to Shop
            </a>
        </div>

        <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf
            <input type="hidden" name="cart_items" id="cart-items-input">

            <!-- Shipping Details Column -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                    <h3 class="font-extrabold text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-emerald-600"></i> Shipping Address
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
                            <input type="text" name="name" value="{{ Auth::check() ? Auth::user()->name : '' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                            <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number (Bangladesh) *</label>
                            <input type="text" name="phone" value="{{ Auth::check() ? Auth::user()->phone : '' }}" placeholder="+880 1700-000000" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Select Delivery City / District (Bangladesh) *</label>
                            <select name="city" id="city-select" onchange="updateShippingFee()" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                                <option value="" data-cost="0" data-days="">-- Choose Bangladeshi City --</option>
                                @foreach($shippingRates as $rate)
                                    <option value="{{ $rate->city_name }}" data-cost="{{ $rate->cost }}" data-days="{{ $rate->estimated_days }}">
                                        {{ $rate->city_name }} (৳{{ number_format($rate->cost, 0) }} / ${{ number_format($rate->cost, 2) }}) - {{ $rate->estimated_days }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Detailed Street Address / Area *</label>
                        <textarea name="address" rows="2" placeholder="House/Flat No, Road Name, Area/Thana (e.g. House #12, Road #4, Dhanmondi)" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500">{{ Auth::check() ? Auth::user()->address : '' }}</textarea>
                    </div>
                </div>

                <!-- Payment Method Column -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                    <h3 class="font-extrabold text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-wallet text-brand-600"></i> Payment Options
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label onclick="togglePaymentSection('cod')" class="flex items-center gap-2.5 p-3 rounded-xl border-2 border-brand-600 bg-brand-50/50 cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" checked class="text-brand-600">
                            <div>
                                <span class="block text-xs font-extrabold text-slate-900">Cash on Delivery</span>
                                <span class="text-[10px] text-slate-500">Pay cash when package arrives</span>
                            </div>
                        </label>

                        <label onclick="togglePaymentSection('mobile_banking')" class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:border-brand-500">
                            <input type="radio" name="payment_method" value="mobile_banking" class="text-brand-600">
                            <div>
                                <span class="block text-xs font-extrabold text-slate-900">Mobile Banking</span>
                                <span class="text-[10px] text-slate-500">bKash, Nagad, Rocket, Upay</span>
                            </div>
                        </label>
                    </div>

                    <!-- Mobile Banking Transfer Instruction Box -->
                    <div id="mobile-banking-box" class="hidden bg-slate-50 border border-slate-200/80 rounded-2xl p-4 space-y-3">
                        <div class="flex items-center justify-between text-xs font-extrabold text-slate-900 border-b border-slate-200/60 pb-2">
                            <span class="flex items-center gap-1.5 text-brand-600"><i class="fa-solid fa-mobile-screen-button"></i> Mobile Payment Instructions</span>
                            <span class="text-[10px] bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full font-bold">Send Money</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200">
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block">bKash (Personal)</span>
                                <span class="font-black text-slate-900 text-sm font-mono">+880 1700-000000</span>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200">
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 block">Nagad / Rocket (Personal)</span>
                                <span class="font-black text-slate-900 text-sm font-mono">+880 1800-000000</span>
                            </div>
                        </div>

                        <div class="pt-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Enter Transaction ID (TrxID) *</label>
                            <input type="text" name="transaction_id" placeholder="e.g. 9J8A7B6C5D" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:outline-none focus:border-brand-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary Column -->
            <div class="lg:col-span-5">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4 sticky top-28">
                    <h3 class="font-extrabold text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Order Summary</span>
                        <span id="summary-item-count" class="text-xs bg-brand-50 text-brand-600 px-2 py-0.5 rounded-full font-bold">0 items</span>
                    </h3>

                    <div id="checkout-cart-items" class="max-h-64 overflow-y-auto space-y-3 pr-1 text-xs">
                        <!-- Loaded dynamically via JS -->
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-2 text-xs font-semibold text-slate-600">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span id="checkout-subtotal" class="font-bold text-slate-900">$0.00</span>
                        </div>
                        <div class="flex justify-between text-slate-700">
                            <span>City Delivery Fee</span>
                            <span id="checkout-shipping-rate" class="font-bold text-slate-900">$0.00</span>
                        </div>
                        <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-100">
                            <span>Total Payable</span>
                            <span id="checkout-total" class="text-emerald-700">$0.00</span>
                        </div>
                    </div>

                    <button type="submit" id="place-order-btn" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-3.5 rounded-xl text-xs transition-all shadow-lg shadow-emerald-600/20">
                        Place Order Now <i class="fa-solid fa-circle-check ml-1.5"></i>
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection

@section('scripts')
<script>
    let cartSubtotal = 0;

    document.addEventListener('DOMContentLoaded', () => {
        const cart = JSON.parse(localStorage.getItem('apex_cart') || '[]');
        const container = document.getElementById('checkout-cart-items');
        const itemsInput = document.getElementById('cart-items-input');
        const countSpan = document.getElementById('summary-item-count');
        const subtotalSpan = document.getElementById('checkout-subtotal');
        const totalSpan = document.getElementById('checkout-total');
        const submitBtn = document.getElementById('place-order-btn');

        if (cart.length > 0) {
            itemsInput.value = JSON.stringify(cart);
            countSpan.innerText = cart.length + ' items';

            cartSubtotal = 0;
            container.innerHTML = cart.map(item => {
                cartSubtotal += (item.price * item.qty);
                return `
                    <div class="flex items-center justify-between gap-3 p-2 bg-slate-50 rounded-xl border border-slate-100">
                        <img src="${item.image}" class="w-10 h-10 object-cover rounded-lg border border-slate-200">
                        <div class="flex-1 overflow-hidden">
                            <h5 class="font-bold text-slate-900 truncate text-[11px]">${item.name}</h5>
                            <span class="text-slate-500 font-medium text-[10px]">${item.qty} x $${item.price}</span>
                        </div>
                        <span class="font-extrabold text-emerald-700 text-xs">$${(item.price * item.qty).toFixed(2)}</span>
                    </div>
                `;
            }).join('');

            subtotalSpan.innerText = '$' + cartSubtotal.toFixed(2);
            totalSpan.innerText = '$' + cartSubtotal.toFixed(2);
            updateShippingFee();

            // Track InitiateCheckout event on Facebook & TikTok Pixels
            if (typeof trackPixelInitiateCheckout === 'function') {
                trackPixelInitiateCheckout(cart, cartSubtotal);
            }
        } else {
            container.innerHTML = `<p class="text-center py-6 text-slate-400">Your cart is empty. Add products before checking out.</p>`;
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }

        document.getElementById('checkout-form').addEventListener('submit', () => {
            // Clear cart on checkout submit
            localStorage.removeItem('apex_cart');
        });
    });

    function updateShippingFee() {
        const citySelect = document.getElementById('city-select');
        const shippingSpan = document.getElementById('checkout-shipping-rate');
        const totalSpan = document.getElementById('checkout-total');
        
        const selectedOption = citySelect.options[citySelect.selectedIndex];
        const cost = parseFloat(selectedOption ? selectedOption.getAttribute('data-cost') || 0 : 0);

        if (cost > 0) {
            shippingSpan.innerHTML = `<span class="text-emerald-600 font-bold">$${cost.toFixed(2)}</span>`;
        } else {
            shippingSpan.innerText = '$0.00';
        }

        const grandTotal = cartSubtotal + cost;
        totalSpan.innerText = '$' + grandTotal.toFixed(2);
    }

    function togglePaymentSection(type) {
        const mobileBox = document.getElementById('mobile-banking-box');
        if (type === 'mobile_banking') {
            mobileBox.classList.remove('hidden');
        } else {
            mobileBox.classList.add('hidden');
        }
    }
</script>
@endsection
