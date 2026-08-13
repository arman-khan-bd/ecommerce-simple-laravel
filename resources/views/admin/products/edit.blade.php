@extends('layouts.admin')

@section('title', 'Edit Product - Admin')
@section('page_title', 'Edit Catalog Product')

@section('admin_content')
<div class="max-w-5xl mx-auto space-y-6 pb-12">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900">Edit Product: {{ $product->name }}</h2>
            <p class="text-xs text-slate-500">Modify product details, gallery photos, variant pricing & rich technical specs</p>
        </div>
        <a href="{{ route('admin.products') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back to Products
        </a>
    </div>

    <!-- Edit Product Form Card -->
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Card 1: Basic Information -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-brand-600"></i> Basic Product Information
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Product Title *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Category *</label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Base Selling Price ($) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Original Price ($) (Optional)</label>
                    <input type="number" step="0.01" name="old_price" value="{{ old('old_price', $product->old_price) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Stock Inventory *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <!-- Tag Selector with Comma Input -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Product Search Tags (Comma Separated)</label>
                <input type="text" name="tags" value="{{ old('tags', $product->tags) }}" placeholder="headphones, wireless, bluetooth, sony" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
            </div>
        </div>

        <!-- Card 2: Cover Photo & Image Gallery Upload -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-images text-emerald-600"></i> Cover Thumbnail & Gallery Uploads
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Cover Thumbnail -->
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                    <label class="block text-xs font-bold text-slate-900">Current Cover Thumbnail</label>
                    <img src="{{ $product->image }}" class="w-20 h-20 object-cover rounded-xl border border-slate-300">
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
                </div>

                <!-- Add More Gallery Photos -->
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                    <label class="block text-xs font-bold text-slate-900">Add Extra Gallery Photos</label>
                    @if(is_array($product->gallery) && count($product->gallery) > 0)
                        <div class="flex gap-2 overflow-x-auto pb-1">
                            @foreach($product->gallery as $gImg)
                                <img src="{{ $gImg }}" class="w-12 h-12 object-cover rounded-lg border border-slate-300">
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery_files[]" accept="image/*" multiple class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white">
                </div>
            </div>
        </div>

        <!-- Card 3: Attribute Based Price Selection -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-amber-500"></i> Attribute Based Pricing
                </h3>
                <button type="button" onclick="addAttributeRow()" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-extrabold px-3 py-1.5 rounded-xl shadow-sm transition-all flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Variant
                </button>
            </div>

            <div id="attribute-rows-container" class="space-y-3">
                @if(is_array($product->attribute_prices) && count($product->attribute_prices) > 0)
                    @foreach($product->attribute_prices as $aItem)
                        <div class="attribute-row bg-slate-50 border border-slate-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Name</label>
                                <input type="text" name="attr_name[]" value="{{ $aItem['name'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Price ($)</label>
                                <input type="number" step="0.01" name="attr_price[]" value="{{ $aItem['price'] }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Gallery Index Link</label>
                                <select name="attr_gallery_idx[]" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                                    <option value="0" {{ ($aItem['gallery_index'] ?? 0) == 0 ? 'selected' : '' }}>Gallery Photo #1</option>
                                    <option value="1" {{ ($aItem['gallery_index'] ?? 0) == 1 ? 'selected' : '' }}>Gallery Photo #2</option>
                                    <option value="2" {{ ($aItem['gallery_index'] ?? 0) == 2 ? 'selected' : '' }}>Gallery Photo #3</option>
                                </select>
                            </div>
                            <div class="flex justify-end pt-3 sm:pt-0">
                                <button type="button" onclick="removeAttributeRow(this)" class="text-rose-500 hover:text-rose-700 text-xs font-bold p-1">
                                    <i class="fa-solid fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="attribute-row bg-slate-50 border border-slate-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Name</label>
                            <input type="text" name="attr_name[]" placeholder="e.g. 256GB Storage" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Price ($)</label>
                            <input type="number" step="0.01" name="attr_price[]" placeholder="129.99" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Gallery Index Link</label>
                            <select name="attr_gallery_idx[]" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                                <option value="0">Gallery Photo #1</option>
                                <option value="1">Gallery Photo #2</option>
                                <option value="2">Gallery Photo #3</option>
                            </select>
                        </div>
                        <div class="flex justify-end pt-3 sm:pt-0">
                            <button type="button" onclick="removeAttributeRow(this)" class="text-rose-500 hover:text-rose-700 text-xs font-bold p-1">
                                <i class="fa-solid fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Card 4: Description & Details HTML Specs -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-indigo-600"></i> Description & Technical Specifications Editor
            </h3>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Short Overview Description *</label>
                <textarea name="description" rows="3" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Rich HTML Editor -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Detailed Product Specifications (Rich Text HTML)</label>
                
                <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white">
                    <div class="bg-slate-100 border-b border-slate-200 p-2 flex flex-wrap gap-1.5 text-xs font-bold text-slate-700">
                        <button type="button" onclick="execRichCommand('bold')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-bold"></i></button>
                        <button type="button" onclick="execRichCommand('italic')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-italic"></i></button>
                        <button type="button" onclick="execRichCommand('underline')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-underline"></i></button>
                        <button type="button" onclick="execRichCommand('insertUnorderedList')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-list-ul"></i></button>
                        <button type="button" onclick="insertTableSpec()" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50 flex items-center gap-1"><i class="fa-solid fa-table"></i> Insert Spec Table</button>
                    </div>

                    <div id="rich-editor-content" contenteditable="true" oninput="syncRichContent()" class="p-4 min-h-[160px] text-xs font-medium text-slate-800 focus:outline-none max-h-80 overflow-y-auto">
                        {!! old('details', $product->details) !!}
                    </div>
                </div>
                <input type="hidden" name="details" id="hidden-details-input" value="{{ $product->details }}">
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-xs text-slate-700">
                    <input type="checkbox" name="is_popular" value="1" {{ $product->is_popular ? 'checked' : '' }} class="rounded text-brand-600 border-slate-300">
                    Mark as Featured Best Seller
                </label>

                <button type="submit" onclick="syncRichContent()" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-8 py-3.5 rounded-2xl text-xs shadow-xl shadow-brand-600/30 transition-all flex items-center gap-2">
                    Update Product <i class="fa-solid fa-floppy-disk"></i>
                </button>
            </div>
        </div>
    </form>

</div>
@endsection

@section('scripts')
<script>
    function addAttributeRow() {
        const container = document.getElementById('attribute-rows-container');
        const row = document.createElement('div');
        row.className = 'attribute-row bg-slate-50 border border-slate-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 items-center';
        row.innerHTML = `
            <div>
                <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Name</label>
                <input type="text" name="attr_name[]" placeholder="e.g. 512GB Storage" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Price ($)</label>
                <input type="number" step="0.01" name="attr_price[]" placeholder="199.99" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-600 mb-1">Gallery Index Link</label>
                <select name="attr_gallery_idx[]" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                    <option value="0">Gallery Photo #1</option>
                    <option value="1">Gallery Photo #2</option>
                    <option value="2">Gallery Photo #3</option>
                </select>
            </div>
            <div class="flex justify-end pt-3 sm:pt-0">
                <button type="button" onclick="removeAttributeRow(this)" class="text-rose-500 hover:text-rose-700 text-xs font-bold p-1">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>
        `;
        container.appendChild(row);
    }

    function removeAttributeRow(btn) {
        const row = btn.closest('.attribute-row');
        if (row) {
            row.remove();
        }
    }

    function execRichCommand(cmd) {
        document.execCommand(cmd, false, null);
        syncRichContent();
    }

    function insertTableSpec() {
        const html = `<table class="w-full border border-slate-200 text-xs my-2">
            <tr class="bg-slate-100"><th class="p-2 border">Feature</th><th class="p-2 border">Specification</th></tr>
            <tr><td class="p-2 border">Processor</td><td class="p-2 border">Apple M3 Chip</td></tr>
        </table>`;
        document.execCommand('insertHTML', false, html);
        syncRichContent();
    }

    function syncRichContent() {
        document.getElementById('hidden-details-input').value = document.getElementById('rich-editor-content').innerHTML;
    }
</script>
@endsection
