@extends('layouts.admin')

@section('title', 'Admin Dashboard - ApexMarket')
@section('page_title', 'Dashboard Overview')

@section('admin_content')
<div class="space-y-8">

    <!-- Metric Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Products Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Products</span>
                <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total_products'] }}</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-box"></i>
            </div>
        </div>

        <!-- Total Users Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Registered Users</span>
                <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total_users'] }}</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Orders</span>
                <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total_orders'] }}</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-cart-flatbed"></i>
            </div>
        </div>

        <!-- Total Revenue Card -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Sales Revenue</span>
                <h3 class="text-3xl font-black text-slate-900 mt-1">${{ number_format($stats['revenue'], 2) }}</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>
        </div>
    </div>

    <!-- Admin Overview Analytics Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Chart 1: Monthly Sales Revenue Trend (Line Chart) -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-brand-600"></i> Monthly Sales Revenue Performance ($)
                </h3>
                <span class="text-[10px] bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-md border border-emerald-200 font-extrabold">+24.5% Growth</span>
            </div>
            <div class="h-64">
                <canvas id="salesRevenueChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Category Product Distribution (Doughnut Chart) -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-amber-500"></i> Products by Category
                </h3>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="categoryDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Action Shortcuts & Recent Orders Table -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Recent Customer Orders List -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-brand-600"></i> Recent Customer Orders
                </h3>
                <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-brand-600 hover:underline">View All Orders</a>
            </div>

            @if($recentOrders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 uppercase text-slate-400 font-bold border-b border-slate-200">
                            <tr>
                                <th class="p-3">Order #</th>
                                <th class="p-3">Customer</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3 font-bold text-slate-900">{{ $order->order_number }}</td>
                                    <td class="p-3">{{ $order->user->name }}</td>
                                    <td class="p-3">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="p-3 font-black text-slate-900">${{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-slate-500 py-4 text-center">No orders recorded yet.</p>
            @endif
        </div>

        <!-- Quick Links Card -->
        <div class="bg-gradient-to-br from-slate-900 to-indigo-950 text-white rounded-3xl p-6 shadow-md flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-400 block mb-1">Quick Controls</span>
                <h3 class="text-xl font-extrabold mb-4">Manage Catalog & Accounts</h3>
                <p class="text-xs text-slate-300 leading-relaxed mb-6">Create new products, modify price tags, adjust inventory stock, or change user privileges instantly.</p>
            </div>

            <div class="space-y-3">
                <a href="{{ route('admin.products.create') }}" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3 rounded-xl text-xs flex items-center justify-center gap-2 transition-colors shadow-lg shadow-brand-600/30">
                    <i class="fa-solid fa-plus"></i> Create New Product
                </a>
                <a href="{{ route('admin.users') }}" class="w-full bg-white/10 hover:bg-white/20 text-white font-bold py-3 rounded-xl text-xs flex items-center justify-center gap-2 transition-colors border border-white/20">
                    <i class="fa-solid fa-user-gear"></i> Manage User Privileges
                </a>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Line Chart: Monthly Sales Revenue
        const ctxRevenue = document.getElementById('salesRevenueChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlySales['labels']) !!},
                datasets: [{
                    label: 'Revenue ($)',
                    data: {!! json_encode($monthlySales['data']) !!},
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.08)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { borderDash: [4, 4] }, ticks: { callback: v => '$' + v } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Doughnut Chart: Category Distribution
        const ctxCategory = document.getElementById('categoryDistributionChart').getContext('2d');
        const catLabels = {!! json_encode($categoryBreakdown->pluck('name')) !!};
        const catCounts = {!! json_encode($categoryBreakdown->pluck('products_count')) !!};

        new Chart(ctxCategory, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catCounts,
                    backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6', '#06b6d4'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                }
            }
        });
    });
</script>
@endsection
