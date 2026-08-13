@extends('layouts.admin')

@section('title', 'Manage Shipping Rates - Admin Dashboard')
@section('page_title', 'Bangladeshi City Shipping Cost Manager')

@section('admin_content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Add Shipping Rate Form -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm h-fit space-y-4">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
            <i class="fa-solid fa-truck-ramp-box text-brand-600"></i> Add City Shipping Rate
        </h3>

        <form action="{{ route('admin.shipping.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">City / Region Name *</label>
                <input type="text" name="city_name" placeholder="e.g. Dhaka (Inside City)" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Division (Optional)</label>
                <select name="division_name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                    <option value="Dhaka">Dhaka Division</option>
                    <option value="Chittagong">Chittagong Division</option>
                    <option value="Sylhet">Sylhet Division</option>
                    <option value="Rajshahi">Rajshahi Division</option>
                    <option value="Khulna">Khulna Division</option>
                    <option value="Barisal">Barisal Division</option>
                    <option value="Rangpur">Rangpur Division</option>
                    <option value="Mymensingh">Mymensingh Division</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Shipping Cost ($) *</label>
                    <input type="number" step="0.01" name="cost" value="60.00" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Delivery Time *</label>
                    <input type="text" name="estimated_days" value="2-3 Days" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-3 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-all">
                Save Shipping Rate <i class="fa-solid fa-plus ml-1 text-[10px]"></i>
            </button>
        </form>
    </div>

    <!-- Existing Bangladeshi Cities (Mobile Cards View & Desktop Table View) -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-3xl p-4 sm:p-6 shadow-sm space-y-4">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
            <span class="flex items-center gap-2"><i class="fa-solid fa-earth-asia text-emerald-600"></i> Bangladesh Cities & Rates ({{ $shippingRates->count() }})</span>
        </h3>

        <!-- Mobile View (Cards List) -->
        <div class="block md:hidden space-y-3">
            @foreach($shippingRates as $rate)
                <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-between">
                    <div>
                        <h4 class="font-extrabold text-slate-900 text-xs">{{ $rate->city_name }}</h4>
                        <span class="text-[10px] text-slate-500 font-semibold block">{{ $rate->division_name ?? 'Bangladesh' }} • {{ $rate->estimated_days }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-black text-emerald-600 text-xs mr-1">${{ number_format($rate->cost, 2) }}</span>
                        <!-- Edit Button Modal Trigger -->
                        <button type="button" onclick="openEditShippingModal({{ json_encode($rate) }})" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold px-2 py-1 rounded-lg text-xs transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <form action="{{ route('admin.shipping.delete', $rate) }}" method="POST" onsubmit="return confirm('Delete shipping rate?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop View (Data Table) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 uppercase text-slate-400 font-bold border-b border-slate-200">
                    <tr>
                        <th class="p-3">City / Area</th>
                        <th class="p-3">Division</th>
                        <th class="p-3">Cost ($)</th>
                        <th class="p-3">Delivery Time</th>
                        <th class="p-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($shippingRates as $rate)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-bold text-slate-900">{{ $rate->city_name }}</td>
                            <td class="p-3 text-slate-500 font-semibold">{{ $rate->division_name ?? 'Bangladesh' }}</td>
                            <td class="p-3 font-extrabold text-emerald-700">${{ number_format($rate->cost, 2) }}</td>
                            <td class="p-3 font-bold text-slate-700">{{ $rate->estimated_days }}</td>
                            <td class="p-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="openEditShippingModal({{ json_encode($rate) }})" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold px-2.5 py-1 rounded-lg text-xs transition-colors flex items-center gap-1">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.shipping.delete', $rate) }}" method="POST" onsubmit="return confirm('Delete shipping rate?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 p-1 font-bold">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Dialog: EDIT Shipping Rate -->
<div id="edit-shipping-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl space-y-5 animate-scale-up">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-brand-600"></i> Edit City Shipping Rate
            </h3>
            <button type="button" onclick="closeEditShippingModal()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="edit-shipping-form" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">City / Region Name *</label>
                <input type="text" name="city_name" id="edit-shipping-city" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Division (Optional)</label>
                <select name="division_name" id="edit-shipping-division" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
                    <option value="Dhaka">Dhaka Division</option>
                    <option value="Chittagong">Chittagong Division</option>
                    <option value="Sylhet">Sylhet Division</option>
                    <option value="Rajshahi">Rajshahi Division</option>
                    <option value="Khulna">Khulna Division</option>
                    <option value="Barisal">Barisal Division</option>
                    <option value="Rangpur">Rangpur Division</option>
                    <option value="Mymensingh">Mymensingh Division</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Shipping Cost ($) *</label>
                    <input type="number" step="0.01" name="cost" id="edit-shipping-cost" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Delivery Time *</label>
                    <input type="text" name="estimated_days" id="edit-shipping-days" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditShippingModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-all flex items-center gap-1.5">
                    Save Changes <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditShippingModal(rate) {
        document.getElementById('edit-shipping-form').action = '/admin/shipping/' + rate.id;
        document.getElementById('edit-shipping-city').value = rate.city_name || '';
        document.getElementById('edit-shipping-division').value = rate.division_name || 'Dhaka';
        document.getElementById('edit-shipping-cost').value = rate.cost || '';
        document.getElementById('edit-shipping-days').value = rate.estimated_days || '';

        document.getElementById('edit-shipping-modal').classList.remove('hidden');
    }

    function closeEditShippingModal() {
        document.getElementById('edit-shipping-modal').classList.add('hidden');
    }
</script>
@endsection
