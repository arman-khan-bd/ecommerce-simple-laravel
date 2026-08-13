@extends('layouts.admin')

@section('title', 'Create New Product - Admin')
@section('page_title', 'Create Catalog Product')

@section('admin_content')
<div class="max-w-5xl mx-auto space-y-6 pb-12">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900">Create Advanced Product</h2>
            <p class="text-xs text-slate-500">Configure thumbnails, image gallery, attribute pricing, tag keywords & rich specs</p>
        </div>
        <a href="{{ route('admin.products') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back to Products
        </a>
    </div>

    <!-- Create Product Form Card -->
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Card 1: Basic Information -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-brand-600"></i> Basic Product Identity
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Product Title *</label>
                    <input type="text" name="name" required placeholder="e.g. Wireless Noise-Canceling Headphones" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Category *</label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Base Selling Price ($) *</label>
                    <input type="number" step="0.01" name="price" placeholder="99.99" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Original Price ($) (Optional)</label>
                    <input type="number" step="0.01" name="old_price" placeholder="129.99" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Stock Inventory *</label>
                    <input type="number" name="stock" value="50" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>
            </div>

            <!-- Tag Selector with Comma Input -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Product Search Tags (Comma Separated)</label>
                <input type="text" name="tags" placeholder="headphones, wireless, bluetooth, noise-canceling, sony" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                <span class="text-[10px] text-slate-400 mt-1 block">Separate tags with commas to enable search keywords on shop catalog</span>
            </div>
        </div>

        <!-- Card 2: Main Thumbnail & Image Gallery Upload System -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-images text-emerald-600"></i> Main Thumbnail & Image Gallery Uploader
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Main Thumbnail Photo -->
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                    <label class="block text-xs font-bold text-slate-900">Main Product Cover Thumbnail *</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
                    <span class="text-[10px] text-slate-400 block">Saved to <code>public/uploads/products/</code></span>
                </div>

                <!-- Multiple Gallery Photos Upload -->
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                    <label class="block text-xs font-bold text-slate-900">Multiple Gallery Photos Upload (Select Multiple)</label>
                    <input type="file" name="gallery_files[]" accept="image/*" multiple class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white">
                    <span class="text-[10px] text-slate-400 block">Hold Ctrl/Cmd to select multiple gallery angle photos</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Attribute Based Price & Attribute Gallery Image Link System -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-amber-500"></i> Attribute Based Pricing & Gallery Photo Link
                </h3>
                <button type="button" onclick="addAttributeRow()" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-extrabold px-3 py-1.5 rounded-xl shadow-sm transition-all flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Attribute Variant
                </button>
            </div>

            <p class="text-xs text-slate-500">Set specific custom prices for variants (e.g. 256GB storage, Deep Purple color) and map them to gallery photo indexes</p>

            <div id="attribute-rows-container" class="space-y-3">
                <!-- Default Attribute Variant Row -->
                <div class="attribute-row bg-slate-50 border border-slate-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Name (e.g. 256GB / Space Black)</label>
                        <input type="text" name="attr_name[]" placeholder="e.g. 256GB Storage" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Variant Price ($)</label>
                        <input type="number" step="0.01" name="attr_price[]" placeholder="129.99" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Link to Gallery Photo Index</label>
                        <select name="attr_gallery_idx[]" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                            <option value="0">Gallery Photo #1</option>
                            <option value="1">Gallery Photo #2</option>
                            <option value="2">Gallery Photo #3</option>
                            <option value="3">Gallery Photo #4</option>
                        </select>
                    </div>
                    <div class="flex justify-end pt-3 sm:pt-0">
                        <button type="button" onclick="removeAttributeRow(this)" class="text-rose-500 hover:text-rose-700 text-xs font-bold p-1">
                            <i class="fa-solid fa-trash"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Product Description & Rich Text Specifications Editor -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-indigo-600"></i> Product Description & Rich Text Specs Editor
            </h3>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Short Product Summary *</label>
                <textarea name="description" rows="3" required placeholder="Enter short product overview..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500"></textarea>
            </div>

            <!-- Rich Text Toolbar for Product Details -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Detailed Product Specifications (Rich HTML Editor)</label>
                
                <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white">
                    <div class="bg-slate-100 border-b border-slate-200 p-2 flex flex-wrap gap-1.5 text-xs font-bold text-slate-700">
                        <button type="button" onclick="execRichCommand('bold')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-bold"></i></button>
                        <button type="button" onclick="execRichCommand('italic')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-italic"></i></button>
                        <button type="button" onclick="execRichCommand('underline')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-underline"></i></button>
                        <button type="button" onclick="execRichCommand('insertUnorderedList')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-list-ul"></i></button>
                        <button type="button" onclick="execRichCommand('insertOrderedList')" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50"><i class="fa-solid fa-list-ol"></i></button>
                        <button type="button" onclick="insertTableSpec()" class="px-2.5 py-1 rounded bg-white border border-slate-300 hover:bg-slate-50 flex items-center gap-1"><i class="fa-solid fa-table"></i> Insert Spec Table</button>
                    </div>

                    <div id="rich-editor-content" contenteditable="true" oninput="syncRichContent()" class="p-4 min-h-[160px] text-xs font-medium text-slate-800 focus:outline-none max-h-80 overflow-y-auto">
                        <p><strong>Key Technical Specifications:</strong></p>
                        <ul>
                            <li>Active Noise Cancellation (ANC) with Dual Microphones</li>
                            <li>Battery Life: Up to 30 Hours with Fast Charging</li>
                            <li>Bluetooth 5.3 Multipoint Connectivity</li>
                        </ul>
                    </div>
                </div>
                <input type="hidden" name="details" id="hidden-details-input">
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-xs text-slate-700">
                    <input type="checkbox" name="is_popular" value="1" class="rounded text-brand-600 border-slate-300">
                    Mark as Featured Best Seller
                </label>

                <button type="submit" onclick="syncRichContent()" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-8 py-3.5 rounded-2xl text-xs shadow-xl shadow-brand-600/30 transition-all flex items-center gap-2">
                    Publish Product <i class="fa-solid fa-cloud-arrow-up"></i>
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
                <label class="block text-[10px] font-bold text-slate-600 mb-1">Link to Gallery Photo Index</label>
                <select name="attr_gallery_idx[]" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                    <option value="0">Gallery Photo #1</option>
                    <option value="1">Gallery Photo #2</option>
                    <option value="2">Gallery Photo #3</option>
                    <option value="3">Gallery Photo #4</option>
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
            <tr><td class="p-2 border">RAM</td><td class="p-2 border">16GB Unified</td></tr>
        </table>`;
        document.execCommand('insertHTML', false, html);
        syncRichContent();
    }

    function syncRichContent() {
        document.getElementById('hidden-details-input').value = document.getElementById('rich-editor-content').innerHTML;
    }

    // Initial sync
    document.addEventListener('DOMContentLoaded', syncRichContent);
</script>
@endsection
