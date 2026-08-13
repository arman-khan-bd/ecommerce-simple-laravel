@extends('layouts.admin')

@section('title', 'Manage Orders - Admin Dashboard')
@section('page_title', 'Order Management')

@section('admin_content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900">Customer Orders</h2>
            <p class="text-xs text-slate-500">Monitor live customer orders and update shipment tracking status</p>
        </div>
        <span class="px-3 py-1.5 bg-brand-600/10 text-brand-600 text-xs font-extrabold rounded-xl">
            {{ $orders->total() }} Total Orders
        </span>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 p-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs font-bold text-emerald-700">
            <i class="fa-solid fa-circle-check text-emerald-500"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm p-4 sm:p-6">
        <!-- Mobile View (Card List) -->
        <div class="block md:hidden space-y-3">
            @foreach($orders as $order)
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-black text-slate-900">{{ $order->order_number }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase
                            {{ $order->status === 'delivered' ? 'bg-emerald-100 text-emerald-700' :
                               ($order->status === 'shipped' ? 'bg-blue-100 text-blue-700' :
                               ($order->status === 'cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700')) }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="text-xs space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-semibold">Customer:</span>
                            <span class="font-bold text-slate-800">{{ $order->user ? $order->user->name : 'Guest Customer' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-semibold">Items:</span>
                            <span class="font-bold text-slate-800">{{ $order->items->count() }} item(s)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-semibold">Total Amount:</span>
                            <span class="font-black text-emerald-600">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 line-clamp-1">📍 {{ $order->shipping_address }}</p>
                    </div>

                    <div class="pt-2 border-t border-slate-200 flex items-center justify-between gap-2">
                        <span class="text-[10px] text-slate-400 font-bold">{{ $order->created_at->format('M d, Y') }}</span>
                        <div class="flex items-center gap-2">
                            <button onclick="openOrderModal({{ $order->id }})"
                                class="bg-brand-600 hover:bg-brand-500 text-white font-bold px-3 py-1.5 rounded-xl text-[10px] flex items-center gap-1 transition-all">
                                <i class="fa-solid fa-eye"></i> Details
                            </button>
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="bg-white border border-slate-300 text-slate-800 rounded-xl px-2 py-1 text-xs font-bold focus:outline-none">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop View (Data Table) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 uppercase text-slate-400 font-bold border-b border-slate-200">
                    <tr>
                        <th class="p-4">Order #</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Shipping Address</th>
                        <th class="p-4">Items</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Update Status</th>
                        <th class="p-4 text-center">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($orders as $order)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-bold text-slate-900 font-mono">{{ $order->order_number }}</td>
                            <td class="p-4">
                                <span class="font-bold text-slate-800 block">{{ $order->user ? $order->user->name : 'Guest Customer' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $order->created_at->format('M d, Y') }}</span>
                            </td>
                            <td class="p-4 max-w-[180px] truncate text-slate-600">{{ $order->shipping_address }}</td>
                            <td class="p-4 font-bold text-slate-700">{{ $order->items->count() }} item(s)</td>
                            <td class="p-4 font-black text-emerald-700">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase
                                    {{ $order->status === 'delivered' ? 'bg-emerald-100 text-emerald-700' :
                                       ($order->status === 'shipped' ? 'bg-blue-100 text-blue-700' :
                                       ($order->status === 'cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700')) }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" class="bg-slate-100 border border-slate-200 text-slate-800 rounded-lg px-2.5 py-1 text-xs font-bold focus:outline-none focus:border-brand-500">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td class="p-4 text-center">
                                <button onclick="openOrderModal({{ $order->id }})"
                                    class="bg-brand-600 hover:bg-brand-500 text-white font-bold px-4 py-1.5 rounded-xl text-[10px] flex items-center gap-1.5 mx-auto transition-all shadow-sm shadow-brand-600/20 hover:shadow-md hover:shadow-brand-600/30 hover:-translate-y-0.5">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->links('pagination::tailwind') }}
        </div>
    </div>
</div>

<!-- ====================================================
     ORDER DETAILS MODAL
===================================================== -->
<div id="orderModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeOrderModal()"></div>

    <!-- Modal Panel -->
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto z-10">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-slate-100 sticky top-0 bg-white rounded-t-3xl z-10">
            <div>
                <h3 id="orderModalTitle" class="text-base font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-brand-600"></i>
                    Order Details
                </h3>
                <p id="modalOrderNumber" class="text-xs font-mono font-bold text-slate-400 mt-0.5"></p>
            </div>
            <button onclick="closeOrderModal()" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 transition-all">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div id="modalBody" class="p-6 space-y-6">
            <!-- Loading spinner -->
            <div id="modalLoading" class="flex items-center justify-center py-10">
                <div class="w-8 h-8 border-4 border-brand-600/30 border-t-brand-600 rounded-full animate-spin"></div>
            </div>

            <!-- Content (hidden until loaded) -->
            <div id="modalContent" class="hidden space-y-6">

                <!-- Status Badge + Order Info -->
                <div class="flex flex-wrap items-start justify-between gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-200">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Status</span>
                            <span id="modalStatusBadge" class="px-3 py-0.5 rounded-full text-[10px] font-extrabold uppercase"></span>
                        </div>
                        <p class="text-xs text-slate-500"><span class="font-bold text-slate-700">Customer:</span> <span id="modalCustomer"></span></p>
                        <p class="text-xs text-slate-500"><span class="font-bold text-slate-700">Placed:</span> <span id="modalDate"></span></p>
                        <p class="text-xs text-slate-500"><span class="font-bold text-slate-700">Payment:</span> <span id="modalPayment" class="capitalize"></span></p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-400 uppercase font-bold block">Order Total</span>
                        <span id="modalTotal" class="text-2xl font-black text-emerald-600"></span>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="space-y-2">
                    <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-brand-500"></i> Shipping Address
                    </h4>
                    <p id="modalAddress" class="text-xs font-semibold text-slate-700 bg-slate-50 rounded-xl p-3 border border-slate-100"></p>
                </div>

                <!-- Order Items -->
                <div class="space-y-2">
                    <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-box-open text-brand-500"></i> Items in Order
                    </h4>
                    <div id="modalItems" class="space-y-2"></div>
                </div>

                <!-- Update Status Form -->
                <div class="space-y-3 pt-4 border-t border-slate-100">
                    <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-pen-to-square text-brand-500"></i> Update Order Status
                    </h4>
                    <form id="modalStatusForm" method="POST" class="flex flex-wrap items-center gap-3">
                        @csrf
                        @method('PUT')
                        <select id="modalStatusSelect" name="status"
                            class="flex-1 min-w-[160px] bg-white border-2 border-slate-200 text-slate-800 rounded-xl px-3 py-2.5 text-xs font-bold focus:outline-none focus:border-brand-500 transition-colors">
                            <option value="pending">🕐 Pending</option>
                            <option value="processing">⚙️ Processing</option>
                            <option value="shipped">🚚 Shipped</option>
                            <option value="delivered">✅ Delivered</option>
                            <option value="cancelled">❌ Cancelled</option>
                        </select>
                        <button type="submit"
                            class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs transition-all shadow-sm shadow-brand-600/20 hover:shadow-md hover:shadow-brand-600/30 hover:-translate-y-0.5 flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Save Status
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Embedded order data for JS -->
<script>
const ordersData = {
    @foreach($orders as $order)
    {{ $order->id }}: {
        id: {{ $order->id }},
        order_number: "{{ $order->order_number }}",
        customer: "{{ $order->user ? addslashes($order->user->name) : 'Guest Customer' }}",
        customer_email: "{{ $order->user ? addslashes($order->user->email) : 'N/A' }}",
        status: "{{ $order->status }}",
        payment_status: "{{ $order->payment_status ?? 'N/A' }}",
        total_amount: "${{ number_format($order->total_amount, 2) }}",
        shipping_address: "{{ addslashes($order->shipping_address) }}",
        created_at: "{{ $order->created_at->format('M d, Y - h:i A') }}",
        update_url: "{{ route('admin.orders.update-status', $order) }}",
        items: [
            @foreach($order->items as $item)
            {
                name: "{{ addslashes($item->product ? $item->product->name : 'Deleted Product') }}",
                image: "{{ $item->product ? addslashes($item->product->image) : '' }}",
                quantity: {{ $item->quantity }},
                price: "${{ number_format((float)$item->price, 2) }}",
                subtotal: "${{ number_format((float)$item->price * (int)$item->quantity, 2) }}"
            },
            @endforeach
        ]
    },
    @endforeach
};

const statusColors = {
    pending:    'bg-amber-100 text-amber-700',
    processing: 'bg-blue-100 text-blue-700',
    shipped:    'bg-indigo-100 text-indigo-700',
    delivered:  'bg-emerald-100 text-emerald-700',
    cancelled:  'bg-rose-100 text-rose-700',
};

function openOrderModal(orderId) {
    const modal = document.getElementById('orderModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');

    // Simulate brief loading
    document.getElementById('modalLoading').classList.remove('hidden');
    document.getElementById('modalContent').classList.add('hidden');

    setTimeout(() => {
        populateModal(orderId);
        document.getElementById('modalLoading').classList.add('hidden');
        document.getElementById('modalContent').classList.remove('hidden');
    }, 200);
}

function closeOrderModal() {
    const modal = document.getElementById('orderModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
}

function populateModal(orderId) {
    const order = ordersData[orderId];
    if (!order) return;

    document.getElementById('modalOrderNumber').textContent = order.order_number;
    document.getElementById('modalCustomer').textContent = order.customer + (order.customer_email !== 'N/A' ? ' (' + order.customer_email + ')' : '');
    document.getElementById('modalDate').textContent = order.created_at;
    document.getElementById('modalPayment').textContent = order.payment_status;
    document.getElementById('modalTotal').textContent = order.total_amount;
    document.getElementById('modalAddress').textContent = order.shipping_address;

    // Status badge
    const badge = document.getElementById('modalStatusBadge');
    badge.textContent = order.status;
    badge.className = 'px-3 py-0.5 rounded-full text-[10px] font-extrabold uppercase ' + (statusColors[order.status] || 'bg-slate-100 text-slate-600');

    // Items
    const itemsContainer = document.getElementById('modalItems');
    itemsContainer.innerHTML = '';
    order.items.forEach(item => {
        const imgHtml = item.image
            ? `<img src="${item.image}" class="w-12 h-12 object-cover rounded-xl border border-slate-200 shrink-0" onerror="this.style.display='none'">`
            : `<div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center shrink-0"><i class="fa-solid fa-image text-slate-300 text-lg"></i></div>`;

        itemsContainer.innerHTML += `
            <div class="flex items-center justify-between gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                <div class="flex items-center gap-3">
                    ${imgHtml}
                    <div>
                        <span class="font-bold text-slate-900 text-xs block">${item.name}</span>
                        <span class="text-slate-400 text-[10px]">Qty: ${item.quantity} × ${item.price}</span>
                    </div>
                </div>
                <span class="font-extrabold text-emerald-700 text-xs shrink-0">${item.subtotal}</span>
            </div>
        `;
    });

    // Status form
    document.getElementById('modalStatusForm').action = order.update_url;
    document.getElementById('modalStatusSelect').value = order.status;
}

// Close on Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeOrderModal();
});
</script>
@endsection
