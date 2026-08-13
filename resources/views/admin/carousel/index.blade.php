@extends('layouts.admin')

@section('title', 'Hero Carousel Manager - Admin Dashboard')
@section('page_title', 'Hero Carousel Manager')

@section('admin_content')
<div class="space-y-6">

    <!-- Top Action Bar with Create New Slide Modal Trigger Button -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900">Hero Carousel Manager</h2>
            <p class="text-xs text-slate-500">Manage hero banner slides, animation effects, overlay styles & link targets</p>
        </div>
        <button type="button" onclick="openCreateSlideModal()" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-5 py-3 rounded-2xl text-xs flex items-center gap-2 shadow-lg shadow-brand-600/30 transition-all">
            <i class="fa-solid fa-plus text-sm"></i> Add New Carousel Slide
        </button>
    </div>

    <!-- Published Hero Slides Grid -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
            <span class="flex items-center gap-2"><i class="fa-solid fa-images text-brand-600"></i> Published Hero Slides ({{ $slides->count() }})</span>
        </h3>

        @if($slides->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($slides as $slide)
                    <div class="bg-slate-50 border border-slate-200 rounded-3xl overflow-hidden shadow-sm flex flex-col justify-between {{ !$slide->is_active ? 'opacity-60 grayscale-[40%]' : '' }}">
                        <div class="relative h-44 overflow-hidden bg-slate-900">
                            <img src="{{ $slide->image }}" class="w-full h-full object-cover opacity-80">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent p-4 flex flex-col justify-end text-white">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="bg-brand-600 text-white text-[9px] font-extrabold px-2.5 py-0.5 rounded-md w-fit">{{ $slide->badge }}</span>
                                    
                                    <!-- Active/Disabled Status Badge -->
                                    <form action="{{ route('admin.carousel.toggle-active', $slide) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[9px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider flex items-center gap-1 transition-all {{ $slide->is_active ? 'bg-emerald-500 text-white hover:bg-emerald-600' : 'bg-slate-700 text-slate-300 hover:bg-slate-600' }}">
                                            <i class="fa-solid {{ $slide->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i> {{ $slide->is_active ? 'Active' : 'Disabled' }}
                                        </button>
                                    </form>
                                </div>
                                <h4 class="font-extrabold text-sm leading-tight truncate">{{ $slide->title }}</h4>
                                <p class="text-[11px] text-slate-300 truncate mt-0.5">{{ $slide->subtitle }}</p>
                            </div>
                        </div>

                        <div class="p-4 bg-white border-t border-slate-200 flex items-center justify-between text-xs">
                            <div class="space-x-1">
                                <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded">Anim: {{ $slide->animation_effect ?? 'fade' }}</span>
                                <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded">Overlay: {{ $slide->overlay_style ?? 'gradient-dark' }}</span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <!-- Edit Button Modal Trigger -->
                                <button type="button" onclick="openEditSlideModal({{ json_encode($slide) }})" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold px-3 py-1.5 rounded-xl text-xs transition-colors flex items-center gap-1">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>

                                <!-- Delete Button Option -->
                                <form action="{{ route('admin.carousel.delete', $slide) }}" method="POST" onsubmit="return confirm('Delete slide permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold px-3 py-1.5 rounded-xl text-xs transition-colors flex items-center gap-1">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-12 text-center text-slate-400 font-bold text-xs space-y-3">
                <i class="fa-solid fa-images text-3xl text-slate-300"></i>
                <p>No hero carousel slides configured. Click "+ Add New Carousel Slide" above to create one.</p>
            </div>
        @endif
    </div>

</div>

<!-- Modal Dialog 1: CREATE New Hero Carousel Slide -->
<div id="create-slide-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-scale-up max-h-[90vh] overflow-y-auto">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-square-plus text-brand-600"></i> Create New Carousel Slide
            </h3>
            <button type="button" onclick="closeCreateSlideModal()" class="text-slate-400 hover:text-slate-600 text-sm font-bold">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('admin.carousel.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Slide Title *</label>
                <input type="text" name="title" required placeholder="e.g. Next-Gen Wireless Audio" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Subtitle / Description</label>
                <textarea name="subtitle" rows="2" placeholder="e.g. Experience active noise cancellation & 40h battery..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Badge Input with Dynamic Popover Emoji Picker Dropdown -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Badge Tag</label>
                    <div class="relative">
                        <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 focus-within:border-brand-500">
                            <button type="button" onclick="toggleEmojiDropdown('create-badge-emoji-popover')" class="text-base hover:scale-115 transition-all focus:outline-none p-1 rounded-lg hover:bg-slate-200" title="Open Emoji Picker Dropdown">
                                <span id="create-badge-emoji-preview">🔥</span>
                            </button>
                            <input type="text" name="badge" id="create-carousel-badge" value="🔥 New Arrival" placeholder="🔥 New Arrival" class="w-full bg-transparent text-xs font-bold text-slate-800 focus:outline-none">
                        </div>

                        <!-- Dropdown Emoji Picker Popover Box -->
                        <div id="create-badge-emoji-popover" class="hidden absolute left-0 top-full mt-2 w-64 bg-white border border-slate-200 rounded-2xl p-3 shadow-2xl z-50 space-y-2 animate-scale-up">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Select Badge Emoji</span>
                                <button type="button" onclick="toggleEmojiDropdown('create-badge-emoji-popover')" class="text-slate-400 hover:text-slate-600 text-xs font-bold">✕</button>
                            </div>
                            <div class="grid grid-cols-6 gap-1 max-h-36 overflow-y-auto text-lg text-center p-1">
                                @php
                                    $badgeEmojis = ['🔥', '⚡', '✨', '💎', '🚀', '⭐️', '🏆', '🎉', '🎁', '🛍️', '🛒', '👑', '🥇', '💡', '🏷️', '📦', '🎯', '💥'];
                                @endphp
                                @foreach($badgeEmojis as $bEmoji)
                                    <button type="button" onclick="selectBadgeEmoji('{{ $bEmoji }}', 'create-carousel-badge', 'create-badge-emoji-preview', 'create-badge-emoji-popover')" class="p-1 rounded-lg hover:bg-brand-50 transition-all hover:scale-110">
                                        {{ $bEmoji }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Button Text</label>
                    <input type="text" name="button_text" placeholder="Shop Now" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Button Target Link URL</label>
                <input type="text" name="button_url" placeholder="/shop?category=audio" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 focus:outline-none">
            </div>

            <!-- Animation & Overlay Effect Selection -->
            <div class="grid grid-cols-2 gap-3 p-3 bg-slate-50 border border-slate-200 rounded-2xl">
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Animation Effect *</label>
                    <select name="animation_effect" required class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="fade">Smooth Fade</option>
                        <option value="zoom">Dynamic Zoom In</option>
                        <option value="slide-up">Slide Up Motion</option>
                        <option value="kenburns">Kenburns Scale</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Overlay Style *</label>
                    <select name="overlay_style" required class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="gradient-dark">Dark Gradient Overlay</option>
                        <option value="overlay-brand">Brand Color Overlay</option>
                        <option value="soft-blur">Glassmorphism Blur</option>
                        <option value="minimal">Minimalist Clear</option>
                    </select>
                </div>
            </div>

            <!-- Image Uploader -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Slide Photo Image *</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
                <span class="text-[10px] text-slate-400 block">Saved to <code>public/uploads/branding/</code></span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeCreateSlideModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-all flex items-center gap-1.5">
                    Publish Slide <i class="fa-solid fa-cloud-arrow-up text-[11px]"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Dialog 2: EDIT Hero Carousel Slide -->
<div id="edit-slide-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-scale-up max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-brand-600"></i> Edit Hero Carousel Slide
            </h3>
            <button type="button" onclick="closeEditSlideModal()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="edit-slide-form" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Slide Title *</label>
                <input type="text" name="title" id="edit-slide-title" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Subtitle / Description</label>
                <textarea name="subtitle" id="edit-slide-subtitle" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Badge Tag</label>
                    <div class="relative">
                        <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 focus-within:border-brand-500">
                            <button type="button" onclick="toggleEmojiDropdown('edit-badge-emoji-popover')" class="text-base hover:scale-115 transition-all focus:outline-none p-1 rounded-lg hover:bg-slate-200">
                                <span id="edit-badge-emoji-preview">🔥</span>
                            </button>
                            <input type="text" name="badge" id="edit-slide-badge" class="w-full bg-transparent text-xs font-bold text-slate-800 focus:outline-none">
                        </div>

                        <!-- Edit Form Dropdown Emoji Picker Popover -->
                        <div id="edit-badge-emoji-popover" class="hidden absolute left-0 top-full mt-2 w-64 bg-white border border-slate-200 rounded-2xl p-3 shadow-2xl z-50 space-y-2 animate-scale-up">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Select Badge Emoji</span>
                                <button type="button" onclick="toggleEmojiDropdown('edit-badge-emoji-popover')" class="text-slate-400 hover:text-slate-600 text-xs font-bold">✕</button>
                            </div>
                            <div class="grid grid-cols-6 gap-1 max-h-36 overflow-y-auto text-lg text-center p-1">
                                @foreach($badgeEmojis as $bEmoji)
                                    <button type="button" onclick="selectBadgeEmoji('{{ $bEmoji }}', 'edit-slide-badge', 'edit-badge-emoji-preview', 'edit-badge-emoji-popover')" class="p-1 rounded-lg hover:bg-brand-50 transition-all hover:scale-110">
                                        {{ $bEmoji }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Button Text</label>
                    <input type="text" name="button_text" id="edit-slide-button-text" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Button Target Link URL</label>
                <input type="text" name="button_url" id="edit-slide-button-url" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3 p-3 bg-slate-50 border border-slate-200 rounded-2xl">
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Animation Effect *</label>
                    <select name="animation_effect" id="edit-slide-animation" required class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="fade">Smooth Fade</option>
                        <option value="zoom">Dynamic Zoom In</option>
                        <option value="slide-up">Slide Up Motion</option>
                        <option value="kenburns">Kenburns Scale</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Overlay Style *</label>
                    <select name="overlay_style" id="edit-slide-overlay" required class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="gradient-dark">Dark Gradient Overlay</option>
                        <option value="overlay-brand">Brand Color Overlay</option>
                        <option value="soft-blur">Glassmorphism Blur</option>
                        <option value="minimal">Minimalist Clear</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Replace Slide Photo (Optional)</label>
                <img id="edit-slide-preview-img" src="" class="w-full h-24 object-cover rounded-xl border border-slate-200">
                <input type="file" name="image_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditSlideModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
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
    function openCreateSlideModal() {
        document.getElementById('create-slide-modal').classList.remove('hidden');
    }

    function closeCreateSlideModal() {
        document.getElementById('create-slide-modal').classList.add('hidden');
    }

    function openEditSlideModal(slide) {
        document.getElementById('edit-slide-form').action = '/admin/carousel/' + slide.id;
        document.getElementById('edit-slide-title').value = slide.title || '';
        document.getElementById('edit-slide-subtitle').value = slide.subtitle || '';
        document.getElementById('edit-slide-badge').value = slide.badge || '';
        document.getElementById('edit-slide-button-text').value = slide.button_text || '';
        document.getElementById('edit-slide-button-url').value = slide.button_url || '';
        document.getElementById('edit-slide-animation').value = slide.animation_effect || 'fade';
        document.getElementById('edit-slide-overlay').value = slide.overlay_style || 'gradient-dark';
        document.getElementById('edit-slide-preview-img').src = slide.image;

        // Sync Badge Emoji Preview
        const badgeVal = slide.badge || '';
        const match = badgeVal.match(/^\p{Extended_Pictographic}/u);
        if (match) {
            document.getElementById('edit-badge-emoji-preview').innerText = match[0];
        }

        document.getElementById('edit-slide-modal').classList.remove('hidden');
    }

    function closeEditSlideModal() {
        document.getElementById('edit-slide-modal').classList.add('hidden');
    }

    function toggleEmojiDropdown(popoverId) {
        const popover = document.getElementById(popoverId);
        if (popover) {
            popover.classList.toggle('hidden');
        }
    }

    function selectBadgeEmoji(emoji, inputId, previewId, popoverId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (input) {
            const textWithoutEmoji = input.value.replace(/^\p{Extended_Pictographic}\s*/u, '');
            input.value = emoji + ' ' + textWithoutEmoji;
        }

        if (preview) {
            preview.innerText = emoji;
        }

        toggleEmojiDropdown(popoverId);
    }
</script>
@endsection
