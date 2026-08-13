@extends('layouts.admin')

@section('title', 'Manage Categories - Admin Dashboard')
@section('page_title', 'Category Management')

@section('admin_content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Category Creation Form with Nova-Icon-Picker Style Popover & Search -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm h-fit space-y-4">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
            <i class="fa-solid fa-folder-plus text-brand-600"></i> Add New Category
        </h3>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Category Name *</label>
                <input type="text" name="name" required placeholder="e.g. Smart Watches" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
            </div>

            <!-- Nova-Icon-Picker Style Trigger Button & Modal Popover -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Select Category Icon *</label>
                <input type="hidden" name="icon" id="fa-icon-input" value="fa-solid fa-mobile-screen" required>

                <div class="relative">
                    <button type="button" onclick="toggleNovaPickerPopover()" class="w-full bg-slate-50 border border-slate-200 hover:border-brand-400 rounded-2xl p-3 flex items-center justify-between transition-all focus:outline-none shadow-sm group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 border border-brand-200 text-brand-600 flex items-center justify-center text-lg shadow-sm">
                                <i id="nova-picker-preview-icon" class="fa-solid fa-mobile-screen"></i>
                            </div>
                            <div class="text-left">
                                <span id="nova-picker-selected-title" class="block text-xs font-extrabold text-slate-800">fa-solid fa-mobile-screen</span>
                                <span class="block text-[10px] font-bold text-brand-600">Click to change icon</span>
                            </div>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-slate-200/60 group-hover:bg-brand-600 group-hover:text-white text-slate-500 flex items-center justify-center text-xs transition-all">
                            <i class="fa-solid fa-shapes"></i>
                        </div>
                    </button>

                    <!-- Nova-Icon-Picker Style Dropdown Popover Grid -->
                    <div id="nova-picker-popover" class="hidden absolute left-0 right-0 top-full mt-2 bg-white border border-slate-200 rounded-3xl p-4 shadow-2xl z-40 space-y-3 animate-scale-up border-slate-300">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                            <span class="text-xs font-black text-slate-900 flex items-center gap-1.5">
                                <i class="fa-solid fa-icons text-brand-600"></i> Nova Icon Picker
                            </span>
                            <span class="text-[10px] text-slate-400 font-bold">200+ Icons</span>
                        </div>

                        <!-- Search Field Inside Popover -->
                        <div class="relative">
                            <input type="text" id="nova-icon-search" onkeyup="filterNovaIconGrid()" placeholder="Search icons (e.g. phone, laptop, shirt)..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-3 pr-8 py-2 text-[11px] font-bold text-slate-700 focus:outline-none focus:border-brand-500">
                            <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-slate-400 text-xs pointer-events-none"></i>
                        </div>

                        <!-- 7-Column Icon Grid View Without Names (Pure Previews like Emoji) -->
                        @php
                            $faIconList = [
                                'fa-mobile-screen', 'fa-laptop', 'fa-headphones', 'fa-clock', 'fa-camera', 'fa-gamepad', 'fa-tv', 'fa-plug', 'fa-bolt', 'fa-desktop', 'fa-microchip', 'fa-robot', 'fa-battery-full', 'fa-wifi', 'fa-hard-drive', 'fa-sim-card', 'fa-compact-disc', 'fa-satellite-dish', 'fa-vr-cardboard', 'fa-walkie-talkie', 'fa-database', 'fa-server', 'fa-network-wired', 'fa-keyboard', 'fa-computer-mouse', 'fa-display', 'fa-memory', 'fa-solar-panel', 'fa-charging-station', 'fa-tower-cell', 'fa-sd-card', 'fa-ethernet', 'fa-satellite',
                                'fa-shirt', 'fa-shoe-prints', 'fa-socks', 'fa-glasses', 'fa-hat-cowboy', 'fa-hat-wizard', 'fa-user-tie', 'fa-ring', 'fa-gem', 'fa-vest', 'fa-mitten', 'fa-crown', 'fa-graduation-cap', 'fa-mask', 'fa-suitcase-rolling', 'fa-briefcase', 'fa-bag-shopping', 'fa-basket-shopping', 'fa-handbag', 'fa-tag', 'fa-tags', 'fa-receipt', 'fa-barcode', 'fa-qrcode',
                                'fa-house', 'fa-couch', 'fa-bed', 'fa-bath', 'fa-shower', 'fa-door-open', 'fa-lightbulb', 'fa-fan', 'fa-blender', 'fa-mug-hot', 'fa-utensils', 'fa-bowl-food', 'fa-pizza-slice', 'fa-burger', 'fa-apple-whole', 'fa-wine-glass', 'fa-fire-burner', 'fa-sink', 'fa-toilet', 'fa-chair', 'fa-mattress-pillow', 'fa-soap', 'fa-pump-soap', 'fa-broom', 'fa-snowflake',
                                'fa-football', 'fa-basketball', 'fa-baseball', 'fa-volleyball', 'fa-bowling-ball', 'fa-golf-ball-tee', 'fa-table-tennis-paddle-ball', 'fa-bicycle', 'fa-dumbbell', 'fa-person-biking', 'fa-person-running', 'fa-person-swimming', 'fa-person-hiking', 'fa-campground', 'fa-tent', 'fa-compass', 'fa-binoculars', 'fa-trophy', 'fa-medal', 'fa-award', 'fa-fire', 'fa-mountain', 'fa-tree', 'fa-leaf', 'fa-seedling', 'fa-sun', 'fa-moon', 'fa-cloud', 'fa-umbrella',
                                'fa-car', 'fa-truck', 'fa-motorcycle', 'fa-bus', 'fa-taxi', 'fa-truck-monster', 'fa-trailer', 'fa-ship', 'fa-plane', 'fa-rocket', 'fa-helicopter', 'fa-gas-pump', 'fa-car-battery', 'fa-oil-can', 'fa-gauge-high', 'fa-gears', 'fa-wrench', 'fa-screwdriver-wrench', 'fa-hammer', 'fa-toolbox',
                                'fa-heart-pulse', 'fa-notes-medical', 'fa-kit-medical', 'fa-pills', 'fa-syringe', 'fa-user-doctor', 'fa-tooth', 'fa-stethoscope', 'fa-pump-medical', 'fa-spa', 'fa-prescription-bottle', 'fa-eye',
                                'fa-book', 'fa-book-open', 'fa-newspaper', 'fa-pen-nib', 'fa-pencil', 'fa-paperclip', 'fa-folder', 'fa-file-lines', 'fa-clipboard', 'fa-calculator', 'fa-ruler', 'fa-magnifying-glass', 'fa-globe', 'fa-language', 'fa-pen-fancy', 'fa-highlighter', 'fa-boxes-packing',
                                'fa-music', 'fa-radio', 'fa-film', 'fa-photo-film', 'fa-microphone', 'fa-drum', 'fa-guitar', 'fa-ticket', 'fa-clapperboard', 'fa-masks-theater', 'fa-palette', 'fa-icons', 'fa-images', 'fa-video', 'fa-volume-high',
                                'fa-money-bill', 'fa-coins', 'fa-wallet', 'fa-credit-card', 'fa-piggy-bank', 'fa-chart-line', 'fa-chart-pie', 'fa-chart-bar', 'fa-building', 'fa-store', 'fa-shop', 'fa-vault', 'fa-lock', 'fa-key', 'fa-shield-halved', 'fa-user-shield', 'fa-scale-balanced',
                                'fa-star', 'fa-heart', 'fa-thumbs-up', 'fa-face-smile', 'fa-poop', 'fa-ghost', 'fa-skull', 'fa-crosshairs', 'fa-infinity', 'fa-atom', 'fa-shapes', 'fa-gift', 'fa-cake-candles', 'fa-party-horn', 'fa-bell', 'fa-comment', 'fa-envelope'
                            ];
                        @endphp

                        <div id="nova-icon-grid" class="grid grid-cols-6 sm:grid-cols-7 gap-2 max-h-56 overflow-y-auto p-2 bg-slate-50 border border-slate-200 rounded-2xl">
                            @foreach($faIconList as $iIdx => $iconName)
                                <button type="button" 
                                        onclick="selectNovaIcon('fa-solid {{ $iconName }}', this)" 
                                        data-icon-keyword="{{ $iconName }}"
                                        title="fa-solid {{ $iconName }}"
                                        class="nova-icon-btn w-9 h-9 rounded-xl flex items-center justify-center text-slate-700 text-sm hover:bg-brand-50 hover:text-brand-600 transition-all border {{ $iIdx === 0 ? 'bg-brand-600 text-white border-brand-600 shadow-sm' : 'border-slate-200/80 bg-white' }}">
                                    <i class="fa-solid {{ $iconName }}"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-3 rounded-xl text-xs transition-all shadow-md shadow-brand-600/20">
                Save Category <i class="fa-solid fa-plus text-[10px] ml-1"></i>
            </button>
        </form>
    </div>

    <!-- Category List View Container (Replaced Table with Card List View) -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
            <span class="flex items-center gap-2"><i class="fa-solid fa-list-ul text-brand-600"></i> Existing Categories ({{ $categories->count() }})</span>
        </h3>

        <!-- Clean Responsive Card List View -->
        <div class="space-y-3">
            @foreach($categories as $category)
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-between transition-all hover:bg-slate-100/80 hover:border-slate-300">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-brand-50 border border-brand-200 text-brand-600 flex items-center justify-center text-lg shadow-sm shrink-0">
                            <i class="{{ $category->icon }}"></i>
                        </div>
                        <div class="space-y-0.5">
                            <h4 class="font-extrabold text-slate-900 text-sm leading-tight">{{ $category->name }}</h4>
                            <div class="flex items-center gap-2 text-[11px]">
                                <span class="text-slate-500 font-mono">{{ $category->slug }}</span>
                                <span class="text-slate-300">•</span>
                                <span class="bg-slate-200/80 px-2 py-0.5 rounded-md text-slate-700 font-extrabold text-[10px]">{{ $category->products_count }} items</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <form action="{{ route('admin.categories.delete', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold flex items-center justify-center text-xs transition-colors" title="Delete Category">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function toggleNovaPickerPopover() {
        const popover = document.getElementById('nova-picker-popover');
        popover.classList.toggle('hidden');
    }

    function selectNovaIcon(iconClass, btn) {
        document.getElementById('fa-icon-input').value = iconClass;
        document.getElementById('nova-picker-preview-icon').className = iconClass;
        document.getElementById('nova-picker-selected-title').innerText = iconClass;

        document.querySelectorAll('.nova-icon-btn').forEach(b => {
            b.className = 'nova-icon-btn w-9 h-9 rounded-xl flex items-center justify-center text-slate-700 text-sm hover:bg-brand-50 hover:text-brand-600 transition-all border border-slate-200/80 bg-white';
        });

        if (btn) {
            btn.className = 'nova-icon-btn w-9 h-9 rounded-xl flex items-center justify-center text-white text-sm bg-brand-600 border-brand-600 shadow-sm transition-all';
        }

        // Close popover after selection like nova-icon-picker
        document.getElementById('nova-picker-popover').classList.add('hidden');
    }

    function filterNovaIconGrid() {
        const query = document.getElementById('nova-icon-search').value.toLowerCase().trim();
        const buttons = document.querySelectorAll('.nova-icon-btn');

        buttons.forEach(btn => {
            const keyword = btn.getAttribute('data-icon-keyword').toLowerCase();
            if (keyword.includes(query)) {
                btn.style.display = 'flex';
            } else {
                btn.style.display = 'none';
            }
        });
    }

    // Close popover when clicking outside
    document.addEventListener('click', function(e) {
        const popover = document.getElementById('nova-picker-popover');
        const triggerBtn = e.target.closest('button[onclick="toggleNovaPickerPopover()"]');
        const insidePopover = e.target.closest('#nova-picker-popover');

        if (!triggerBtn && !insidePopover && popover) {
            popover.classList.add('hidden');
        }
    });
</script>
@endsection
