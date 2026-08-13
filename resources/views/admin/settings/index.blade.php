@extends('layouts.admin')

@section('title', 'System Settings & Integrations - Admin Dashboard')
@section('page_title', 'Admin Settings')

@section('admin_content')
<div class="max-w-6xl space-y-6 pb-12">
    
    <!-- Premium Card Layout Settings Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        
        <!-- Navigation Sidebar Tabs (Icon-only single line on mobile, full labeled list on desktop) -->
        <div class="lg:col-span-1 bg-white border border-slate-200 rounded-3xl p-2 sm:p-3 shadow-sm sticky top-20 z-30">
            <div class="flex flex-row lg:flex-col items-center justify-around lg:justify-start gap-1 overflow-x-auto text-xs font-bold text-slate-600">
                <button type="button" onclick="switchTab('general')" id="tab-btn-general" title="General & Branding" class="tab-btn active shrink-0 px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl transition-all flex items-center justify-center lg:justify-start gap-3 bg-brand-600 text-white shadow-md shadow-brand-600/20">
                    <i class="fa-solid fa-sliders text-base lg:text-sm"></i> <span class="hidden lg:inline">General & Branding</span>
                </button>
                <button type="button" onclick="switchTab('profile')" id="tab-btn-profile" title="Admin Profile" class="tab-btn shrink-0 px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl transition-all flex items-center justify-center lg:justify-start gap-3 hover:bg-slate-100 hover:text-slate-900">
                    <i class="fa-solid fa-user-gear text-base lg:text-sm"></i> <span class="hidden lg:inline">Admin Profile</span>
                </button>
                <button type="button" onclick="switchTab('payments')" id="tab-btn-payments" title="Mobile Payments" class="tab-btn shrink-0 px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl transition-all flex items-center justify-center lg:justify-start gap-3 hover:bg-slate-100 hover:text-slate-900">
                    <i class="fa-solid fa-mobile-screen-button text-base lg:text-sm"></i> <span class="hidden lg:inline">Mobile Payments</span>
                </button>
                <button type="button" onclick="switchTab('seo')" id="tab-btn-seo" title="Advanced SEO & OG" class="tab-btn shrink-0 px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl transition-all flex items-center justify-center lg:justify-start gap-3 hover:bg-slate-100 hover:text-slate-900">
                    <i class="fa-solid fa-magnifying-glass text-base lg:text-sm"></i> <span class="hidden lg:inline">Advanced SEO & OG</span>
                </button>
                <button type="button" onclick="switchTab('pixels')" id="tab-btn-pixels" title="Analytics & Pixels" class="tab-btn shrink-0 px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl transition-all flex items-center justify-center lg:justify-start gap-3 hover:bg-slate-100 hover:text-slate-900">
                    <i class="fa-solid fa-chart-pie text-base lg:text-sm"></i> <span class="hidden lg:inline">Analytics & Pixels</span>
                </button>
                <button type="button" onclick="switchTab('advanced')" id="tab-btn-advanced" title="Security Controls" class="tab-btn shrink-0 px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl transition-all flex items-center justify-center lg:justify-start gap-3 hover:bg-slate-100 hover:text-slate-900">
                    <i class="fa-solid fa-shield-halved text-base lg:text-sm"></i> <span class="hidden lg:inline">Security Controls</span>
                </button>
            </div>
        </div>

        <!-- Right Side Main Content Panel -->
        <div class="lg:col-span-3">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- TAB 1: General & Branding -->
                <div id="tab-content-general" class="tab-content bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-store text-brand-600"></i> General & Branding Identity
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Application Name *</label>
                            <input type="text" name="app_name" value="ApexMarket" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Store Slogan / Tagline</label>
                            <input type="text" name="app_tagline" value="Next-Gen Electronics & E-Commerce" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Support Contact Email *</label>
                            <input type="email" name="support_email" value="support@apexmarket.com" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Store Hotline Phone</label>
                            <input type="text" name="store_phone" value="+880 1700-000000" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Free Shipping Limit ($)</label>
                            <input type="number" name="free_shipping_limit" value="99" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-slate-100">
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                            <label class="block text-xs font-bold text-slate-900">Upload Brand Logo Photo</label>
                            <input type="file" name="logo_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
                            <span class="text-[10px] text-slate-400 block">Saved to <code>public/uploads/branding/brand_logo.*</code></span>
                        </div>

                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                            <label class="block text-xs font-bold text-slate-900">Upload Favicon Icon</label>
                            <input type="file" name="favicon_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
                            <span class="text-[10px] text-slate-400 block">Saved to <code>public/uploads/branding/favicon.*</code></span>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: Admin Account Profile -->
                <div id="tab-content-profile" class="tab-content hidden bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-user-gear text-brand-600"></i> Administrator Credentials & Profile
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Admin Full Name *</label>
                            <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Admin Email Address *</label>
                            <input type="email" name="email" value="{{ Auth::user()->email }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">New Password (Optional)</label>
                            <input type="password" name="password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Confirm Password</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                        <label class="block text-xs font-bold text-slate-900">Upload Admin Profile Photo</label>
                        <input type="file" name="avatar_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
                        <span class="text-[10px] text-slate-400 block">Saved to <code>public/uploads/avatars/admin_avatar_*.*</code></span>
                    </div>
                </div>

                <!-- TAB 3: Mobile Payments -->
                <div id="tab-content-payments" class="tab-content hidden bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-mobile-screen-button text-emerald-600"></i> Mobile Banking & COD Settings
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="enable_cod" checked value="1" class="rounded text-brand-600 border-slate-300">
                            <div>
                                <span class="block text-xs font-extrabold text-slate-900">Cash on Delivery (COD)</span>
                                <span class="text-[10px] text-slate-500">Enable cash payment on delivery</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="enable_mobile_banking" checked value="1" class="rounded text-brand-600 border-slate-300">
                            <div>
                                <span class="block text-xs font-extrabold text-slate-900">Manual Mobile Banking</span>
                                <span class="text-[10px] text-slate-500">Enable bKash, Nagad, Rocket</span>
                            </div>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">bKash Personal Mobile</label>
                            <input type="text" name="bkash_number" value="+880 1700-000000" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-800 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nagad Personal Mobile</label>
                            <input type="text" name="nagad_number" value="+880 1800-000000" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-800 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Rocket / Upay Number</label>
                            <input type="text" name="rocket_number" value="+880 1900-000000" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-800 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Customer Mobile Instructions</label>
                        <textarea name="mobile_banking_instruction" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none">Please Send Money to the bKash or Nagad number above and enter your Transaction ID (TrxID) in the checkout box.</textarea>
                    </div>
                </div>

                <!-- TAB 4: Advanced SEO & OG -->
                <div id="tab-content-seo" class="tab-content hidden bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-indigo-600"></i> SEO & Social Sharing OpenGraph
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Meta Title Tag *</label>
                            <input type="text" name="seo_title" value="ApexMarket - Next-Gen Electronics & Premium E-Commerce" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Canonical Base URL</label>
                            <input type="text" name="seo_canonical" value="http://localhost:8000" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold text-slate-800 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Meta Description Tag *</label>
                        <textarea name="seo_description" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none">Shop top-rated laptops, smartphones, noise-canceling headphones, and modern accessories with fast shipping.</textarea>
                    </div>

                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                        <label class="block text-xs font-bold text-slate-900">Upload Social Sharing OpenGraph (OG) Photo</label>
                        <input type="file" name="og_image_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
                        <span class="text-[10px] text-slate-400 block">Saved to <code>public/uploads/branding/og_social_share.*</code></span>
                    </div>
                </div>

                <!-- TAB 5: Analytics & Pixels -->
                <div id="tab-content-pixels" class="tab-content hidden bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-amber-500"></i> Marketing Analytics & Custom Header Scripts
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Google Analytics ID</label>
                            <input type="text" name="ga_tracking_id" value="G-X89234K091" placeholder="G-XXXXXXXXXX" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold text-slate-800 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Facebook Pixel ID</label>
                            <input type="text" name="fb_pixel_id" value="1098239481230491" placeholder="1098239481230491" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold text-slate-800 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">TikTok Pixel ID</label>
                            <input type="text" name="tiktok_pixel_id" value="C983J29183921" placeholder="CXXXXXXXXXXXXX" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold text-slate-800 focus:outline-none">
                        </div>
                    </div>

                    <!-- Custom Header Scripts Container -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-extrabold text-xs text-slate-900 flex items-center gap-2">
                                    <i class="fa-solid fa-code text-brand-600"></i> Custom Header JS Snippets
                                </h4>
                                <p class="text-[10px] text-slate-500">Add live chat, tracking or Google Tag Manager script blocks</p>
                            </div>

                            <button type="button" onclick="addScriptBlock()" class="bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold px-3.5 py-2 rounded-xl text-xs flex items-center gap-1.5 shadow-md shadow-emerald-600/20 transition-all">
                                <i class="fa-solid fa-plus text-[10px]"></i> Add New Script
                            </button>
                        </div>

                        <div id="script-blocks-container" class="space-y-3">
                            <div class="script-block bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-bold text-slate-700">Script #1 (e.g. Crisp Live Chat / Tag Manager)</span>
                                    <button type="button" onclick="removeScriptBlock(this)" class="text-rose-500 hover:text-rose-700 text-xs font-bold p-1">
                                        <i class="fa-solid fa-trash"></i> Remove
                                    </button>
                                </div>
                                <textarea name="custom_scripts[]" rows="3" placeholder="Paste custom JS or live chat snippet here..." class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-mono text-slate-800 focus:outline-none"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 6: Security Controls -->
                <div id="tab-content-advanced" class="tab-content hidden bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <h3 class="font-black text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-rose-600"></i> Security & Feature Toggles
                    </h3>

                    <div class="space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer p-3.5 rounded-2xl border border-slate-200 hover:bg-slate-50 transition-colors">
                            <input type="checkbox" checked class="rounded text-brand-600 border-slate-300">
                            <div>
                                <span class="block text-xs font-extrabold text-slate-900">Enable Guest Checkout</span>
                                <span class="text-[10px] text-slate-500">Allow customers to place orders without creating an account</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 cursor-pointer p-3.5 rounded-2xl border border-slate-200 hover:bg-slate-50 transition-colors">
                            <input type="checkbox" checked class="rounded text-brand-600 border-slate-300">
                            <div>
                                <span class="block text-xs font-extrabold text-slate-900">Enable Client-side LocalStorage Cart & Wishlist Sync</span>
                                <span class="text-[10px] text-slate-500">Sync wishlist items and side drawer cart instantly</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Floating Save Configuration Button Bar -->
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-8 py-3.5 rounded-2xl text-xs shadow-xl shadow-brand-600/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Save System Configuration
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchTab(tabId) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Deactivate all tab buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.className = 'tab-btn w-full text-left px-4 py-3 rounded-2xl transition-all flex items-center gap-3 hover:bg-slate-100 hover:text-slate-900';
        });

        // Show active content and activate button
        document.getElementById('tab-content-' + tabId).classList.remove('hidden');
        document.getElementById('tab-btn-' + tabId).className = 'tab-btn active w-full text-left px-4 py-3 rounded-2xl transition-all flex items-center gap-3 bg-brand-600 text-white shadow-md shadow-brand-600/20';
    }

    function addScriptBlock() {
        const container = document.getElementById('script-blocks-container');
        const count = container.querySelectorAll('.script-block').length + 1;
        
        const newBlock = document.createElement('div');
        newBlock.className = 'script-block bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-2';
        
        const titleSpan = document.createElement('span');
        titleSpan.className = 'text-[11px] font-bold text-slate-700';
        titleSpan.innerText = 'Script #' + count + ' (e.g. Custom JS / Live Chat / Analytics)';
        
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'text-rose-500 hover:text-rose-700 text-xs font-bold p-1';
        removeBtn.onclick = function() { removeScriptBlock(this); };
        removeBtn.innerHTML = '<i class="fa-solid fa-trash"></i> Remove';
        
        const headerDiv = document.createElement('div');
        headerDiv.className = 'flex items-center justify-between';
        headerDiv.appendChild(titleSpan);
        headerDiv.appendChild(removeBtn);
        
        const textarea = document.createElement('textarea');
        textarea.name = 'custom_scripts[]';
        textarea.rows = 3;
        textarea.placeholder = 'Paste custom JS snippet...';
        textarea.className = 'w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-mono text-slate-800 focus:outline-none';
        
        newBlock.appendChild(headerDiv);
        newBlock.appendChild(textarea);
        container.appendChild(newBlock);
    }

    function removeScriptBlock(btn) {
        const block = btn.closest('.script-block');
        if (block) {
            block.remove();
        }
    }
</script>
@endsection
