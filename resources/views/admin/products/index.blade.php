@extends('layouts.admin')

@section('title', 'Manage Products - Admin')
@section('page_title', 'Product Catalog Manager')

@section('admin_content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900">Product Catalog Manager</h2>
            <p class="text-xs text-slate-500">Manage catalog inventory, pricing, and product items</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-5 py-3 rounded-2xl text-xs flex items-center gap-2 shadow-lg shadow-brand-600/30 transition-all">
            <i class="fa-solid fa-plus text-sm"></i> Create New Product
        </a>
    </div>

    <!-- Product List (Mobile Cards View & Desktop Data Table View) -->
    <div class="bg-white border border-slate-200 rounded-3xl p-4 sm:p-8 shadow-sm">
        <h3 class="text-base font-extrabold text-slate-900 mb-6 pb-3 border-b border-slate-100 flex items-center justify-between">
            <span>Catalog Items ({{ $products->total() }})</span>
            <span class="text-xs text-slate-400 font-semibold">Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>
        </h3>

        <!-- Mobile View (Clean Card List) -->
        <div class="block md:hidden space-y-3">
            @foreach($products as $product)
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $product->image }}" class="w-14 h-14 object-cover rounded-xl border border-slate-200 shrink-0">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-extrabold text-slate-900 text-xs truncate">{{ $product->name }}</h4>
                            <span class="text-[11px] text-slate-500 font-semibold block">{{ $product->category->name }}</span>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="font-black text-emerald-600 text-xs">${{ number_format($product->price, 2) }}</span>
                                <span class="text-[10px] font-bold bg-slate-200 px-2 py-0.5 rounded text-slate-700">{{ $product->stock }} in stock</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-slate-200/80">
                        @if($product->is_popular)
                            <span class="bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2 py-0.5 rounded">🔥 Popular</span>
                        @else
                            <span></span>
                        @endif

                        <div class="flex items-center gap-2">
                            <button type="button" onclick="openViewProductModal({{ json_encode($product) }}, '{{ $product->category->name }}')" class="bg-brand-50 text-brand-600 hover:bg-brand-100 font-bold px-2.5 py-1 rounded-lg text-xs transition-colors">
                                <i class="fa-solid fa-eye"></i> View
                            </button>
                            <a href="{{ route('admin.products.edit', $product) }}" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold px-2.5 py-1 rounded-lg text-xs transition-colors flex items-center gap-1">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.products.delete', $product) }}" method="POST" onsubmit="return confirm('Delete product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1 hover:bg-rose-50 rounded-lg transition-colors">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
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
                        <th class="p-3">Product Photo</th>
                        <th class="p-3">Title</th>
                        <th class="p-3">Category</th>
                        <th class="p-3">Price</th>
                        <th class="p-3">Stock</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($products as $product)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3">
                                <img src="{{ $product->image }}" class="w-12 h-12 object-cover rounded-xl border border-slate-200">
                            </td>
                            <td class="p-3 font-bold text-slate-900 max-w-xs truncate">
                                {{ $product->name }}
                                @if($product->is_popular)
                                    <span class="ml-1 bg-amber-100 text-amber-800 text-[9px] font-extrabold px-1.5 py-0.5 rounded">Popular</span>
                                @endif
                            </td>
                            <td class="p-3 text-slate-600">{{ $product->category->name }}</td>
                            <td class="p-3 font-extrabold text-emerald-700">${{ number_format($product->price, 2) }}</td>
                            <td class="p-3 font-bold">{{ $product->stock }} in stock</td>
                            <td class="p-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="openViewProductModal({{ json_encode($product) }}, '{{ $product->category->name }}')" class="bg-brand-50 text-brand-600 hover:bg-brand-100 font-bold p-2 rounded-xl transition-colors">
                                        <i class="fa-solid fa-eye"></i> View
                                    </button>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold p-2 rounded-xl transition-colors flex items-center gap-1">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.products.delete', $product) }}" method="POST" onsubmit="return confirm('Delete product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-2 hover:bg-rose-50 rounded-xl transition-colors">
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

        <div class="mt-6">
            {{ $products->links('pagination::tailwind') }}
        </div>
    </div>

</div>

<!-- Admin Product Quick View Modal -->
<div id="admin-view-product-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl space-y-6 animate-scale-up max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-box-open text-brand-600"></i> Product Overview & Details
            </h3>
            <button type="button" onclick="closeViewProductModal()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-3">
                <img id="modal-product-img" src="" class="w-full h-56 object-cover rounded-2xl border border-slate-200 shadow-sm">
                <div id="modal-product-gallery" class="flex items-center gap-2 overflow-x-auto pb-1"></div>
            </div>

            <div class="space-y-4 text-xs">
                <div>
                    <span id="modal-product-cat" class="text-[10px] uppercase font-bold text-brand-600 bg-brand-50 px-2.5 py-1 rounded-md border border-brand-200">Category</span>
                    <h4 id="modal-product-title" class="font-black text-slate-900 text-base mt-2 leading-tight">Product Title</h4>
                    <span id="modal-product-tags" class="text-[10px] font-bold text-slate-400 block mt-1">Tags</span>
                </div>

                <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-200">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Price</span>
                        <p id="modal-product-price" class="font-black text-emerald-600 text-base">$0.00</p>
                    </div>
                    <div class="border-l border-slate-200 pl-3">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Stock</span>
                        <p id="modal-product-stock" class="font-bold text-slate-800">0 in stock</p>
                    </div>
                </div>

                <div>
                    <h5 class="font-bold text-slate-900 mb-1">Variant Attributes & Pricing</h5>
                    <div id="modal-product-variants" class="p-2.5 bg-slate-50 rounded-xl border border-slate-200 space-y-1 text-[11px] font-semibold text-slate-700"></div>
                </div>
            </div>
        </div>

        <div>
            <h5 class="font-bold text-slate-900 text-xs mb-1">Product Description</h5>
            <div id="modal-product-desc" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-700 leading-relaxed max-h-40 overflow-y-auto"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openViewProductModal(product, categoryName) {
        document.getElementById('modal-product-img').src = product.image;
        document.getElementById('modal-product-cat').innerText = categoryName;
        document.getElementById('modal-product-title').innerText = product.name;
        document.getElementById('modal-product-tags').innerText = 'Tags: ' + (product.tags || 'General');
        document.getElementById('modal-product-price').innerText = '$' + parseFloat(product.price).toFixed(2);
        document.getElementById('modal-product-stock').innerText = product.stock + ' items in stock';
        document.getElementById('modal-product-desc').innerHTML = product.description || 'No description provided.';

        // Render variants
        const varDiv = document.getElementById('modal-product-variants');
        varDiv.innerHTML = '';
        if (product.attribute_prices && product.attribute_prices.length > 0) {
            product.attribute_prices.forEach(v => {
                varDiv.innerHTML += `<div class="flex justify-between border-b border-slate-200/60 pb-1"><span>${v.name}</span><span class="font-bold text-emerald-600">$${parseFloat(v.price).toFixed(2)}</span></div>`;
            });
        } else {
            varDiv.innerHTML = '<span class="text-slate-400">Standard single price item</span>';
        }

        // Render gallery
        const galDiv = document.getElementById('modal-product-gallery');
        galDiv.innerHTML = '';
        if (product.gallery && product.gallery.length > 0) {
            product.gallery.forEach(img => {
                galDiv.innerHTML += `<img src="${img}" class="w-12 h-12 object-cover rounded-lg border border-slate-200 cursor-pointer" onclick="document.getElementById('modal-product-img').src='${img}'">`;
            });
        }

        document.getElementById('admin-view-product-modal').classList.remove('hidden');
    }

    function closeViewProductModal() {
        document.getElementById('admin-view-product-modal').classList.add('hidden');
    }
</script>
@endsection
