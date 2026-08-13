@extends('layouts.admin')

@section('title', 'Product Attributes - Admin Dashboard')
@section('page_title', 'Product Attributes & Variants')

@section('admin_content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900">Manage Product Attributes</h2>
            <p class="text-xs text-slate-500">Create dynamic attribute groups with custom emoji badges, edit groups & add sub-attributes</p>
        </div>
        <button type="button" onclick="openAttributeModal()" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shadow-md shadow-brand-600/20 transition-all">
            <i class="fa-solid fa-plus"></i> New Attribute Group
        </button>
    </div>

    <!-- Attribute Cards Grid (Dynamic from Database) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($attributeGroups as $group)
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4 relative group flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                            <span class="text-xl">{{ $group->emoji }}</span> {{ $group->name }}
                        </h3>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="openEditAttributeModal({{ json_encode($group) }})" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold px-2 py-1 rounded-lg text-xs transition-colors" title="Edit Attribute Group">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <form action="{{ route('admin.attributes.delete', $group) }}" method="POST" onsubmit="return confirm('Delete this attribute group?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold p-1 hover:bg-rose-50 rounded-lg">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Sub-Attribute Option Tags -->
                    <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
                        @foreach($group->options ?? [] as $option)
                            <span class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-800 border border-slate-200/80 font-bold flex items-center gap-1">
                                {{ $option }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Add New Sub-Attribute Option Form -->
                <div class="pt-3 border-t border-slate-100">
                    <form action="{{ route('admin.attributes.add-option', $group) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <input type="text" name="new_option" required placeholder="+ New sub-attribute (e.g. 64GB)..." class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-[11px] font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                        <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-3 py-1.5 rounded-xl text-xs transition-all shadow-sm">
                            Add
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-3xl p-8 text-center text-slate-400 font-bold text-xs">
                No attribute groups configured. Click "New Attribute Group" above to add one.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Dialog 1: CREATE Attribute Group with Interactive Emoji Picker Grid -->
<div id="attribute-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-scale-up">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <span id="modal-emoji-preview" class="text-2xl">🎨</span> Create Attribute Group
            </h3>
            <button type="button" onclick="closeAttributeModal()" class="text-slate-400 hover:text-slate-600 text-sm font-bold">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form action="{{ route('admin.attributes.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold text-slate-700">Select Emoji Badge *</label>
                    <span class="text-[10px] text-brand-600 font-extrabold bg-brand-50 px-2 py-0.5 rounded border border-brand-200">Emoji Picker</span>
                </div>
                <input type="hidden" name="emoji" id="selected-emoji-input" value="🎨">
                
                <div class="mb-2 relative">
                    <input type="text" id="emoji-picker-search" onkeyup="filterEmojiPicker('emoji-picker-search', 'create-emoji-btn')" placeholder="🔍 Quick search emojis (e.g. fire, star, phone, bag, laptop)..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-3 pr-8 py-1.5 text-[11px] font-bold text-slate-700 focus:outline-none focus:border-brand-500">
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-2.5 max-h-48 overflow-y-auto grid grid-cols-7 gap-1.5 text-xl text-center">
                    @php
                        $emojiCatalog = [
                            '🎨' => 'palette paint art', '💾' => 'save disk storage', '📡' => 'antenna wifi signal', '⚡' => 'lightning power energy',
                            '📐' => 'ruler math size', '🔋' => 'battery power charge', '🎧' => 'headphones audio music', '📸' => 'camera photo DSLR',
                            '💎' => 'diamond gem luxury', '👟' => 'sneakers shoes footwear', '👕' => 'tshirt shirt clothes fashion', '⌚' => 'watch smartwatch time',
                            '🚀' => 'rocket space fast', '🔥' => 'fire hot deal popular', '⭐️' => 'star favorite rating', '🏆' => 'trophy award winner',
                            '📱' => 'mobile phone smartphone', '💻' => 'laptop macbook computer', '🎮' => 'gamepad gaming controller', '📺' => 'tv television display',
                            '🔌' => 'plug charger adapter', '🎁' => 'gift present box', '🛍️' => 'shopping bags retail', '🛒' => 'cart shopping store',
                            '👑' => 'crown royal premium', '✨' => 'sparkles new magic', '🥇' => 'gold medal first', '💡' => 'idea lightbulb smart',
                            '📦' => 'package box shipping', '🏷️' => 'tag discount price', '🚚' => 'truck express delivery', '🔒' => 'lock secure warranty'
                        ];
                    @endphp

                    @foreach($emojiCatalog as $emojiChar => $keywords)
                        <button type="button" 
                                onclick="pickAttrEmoji('{{ $emojiChar }}', this, 'selected-emoji-input', 'modal-emoji-preview', 'create-emoji-btn')" 
                                data-emoji-keywords="{{ $keywords }}"
                                class="create-emoji-btn p-2 rounded-xl border border-transparent hover:bg-white hover:border-slate-300 transition-all text-xl {{ $loop->first ? 'bg-white border-brand-500 shadow-sm' : '' }}">
                            {{ $emojiChar }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Group Name *</label>
                <input type="text" name="name" placeholder="e.g. Memory & RAM" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Option Values (Comma Separated) *</label>
                <textarea name="options" rows="3" placeholder="8GB RAM, 16GB RAM, 32GB Unified Memory" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500"></textarea>
                <span class="text-[10px] text-slate-400 mt-1 block">Separate option tags with commas</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeAttributeModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-all flex items-center gap-1.5">
                    Save Attribute <i class="fa-solid fa-check text-[11px]"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Dialog 2: EDIT Attribute Group Modal -->
<div id="edit-attribute-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-scale-up">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <span id="edit-modal-emoji-preview" class="text-2xl">🎨</span> Edit Attribute Group
            </h3>
            <button type="button" onclick="closeEditAttributeModal()" class="text-slate-400 hover:text-slate-600 text-sm font-bold">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="edit-attribute-form" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Select Emoji Badge *</label>
                <input type="hidden" name="emoji" id="edit-selected-emoji-input" value="🎨">
                
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-2.5 max-h-40 overflow-y-auto grid grid-cols-7 gap-1.5 text-xl text-center">
                    @foreach($emojiCatalog as $emojiChar => $keywords)
                        <button type="button" 
                                onclick="pickAttrEmoji('{{ $emojiChar }}', this, 'edit-selected-emoji-input', 'edit-modal-emoji-preview', 'edit-emoji-btn')" 
                                class="edit-emoji-btn p-2 rounded-xl border border-transparent hover:bg-white hover:border-slate-300 transition-all text-xl">
                            {{ $emojiChar }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Group Name *</label>
                <input type="text" name="name" id="edit-attribute-name" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Option Values (Comma Separated) *</label>
                <textarea name="options" id="edit-attribute-options" rows="3" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none"></textarea>
                <span class="text-[10px] text-slate-400 mt-1 block">Separate option tags with commas</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditAttributeModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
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
    function openAttributeModal() {
        document.getElementById('attribute-modal').classList.remove('hidden');
    }

    function closeAttributeModal() {
        document.getElementById('attribute-modal').classList.add('hidden');
    }

    function openEditAttributeModal(group) {
        document.getElementById('edit-attribute-form').action = '/admin/attributes/' + group.id;
        document.getElementById('edit-attribute-name').value = group.name || '';
        document.getElementById('edit-attribute-options').value = isArray(group.options) ? group.options.join(', ') : (group.options || '');
        document.getElementById('edit-selected-emoji-input').value = group.emoji || '🎨';
        document.getElementById('edit-modal-emoji-preview').innerText = group.emoji || '🎨';

        document.getElementById('edit-attribute-modal').classList.remove('hidden');
    }

    function closeEditAttributeModal() {
        document.getElementById('edit-attribute-modal').classList.add('hidden');
    }

    function isArray(val) {
        return Array.isArray(val);
    }

    function pickAttrEmoji(emoji, btn, inputId, previewId, btnClass) {
        document.getElementById(inputId).value = emoji;
        document.getElementById(previewId).innerText = emoji;

        document.querySelectorAll('.' + btnClass).forEach(b => {
            b.className = btnClass + ' p-2 rounded-xl border border-transparent hover:bg-white hover:border-slate-300 transition-all text-xl';
        });

        if (btn) {
            btn.className = btnClass + ' p-2 rounded-xl border border-brand-500 bg-white shadow-sm transition-all text-xl';
        }
    }

    function filterEmojiPicker(searchId, btnClass) {
        const query = document.getElementById(searchId).value.toLowerCase().trim();
        const buttons = document.querySelectorAll('.' + btnClass);

        buttons.forEach(btn => {
            const keywords = btn.getAttribute('data-emoji-keywords') ? btn.getAttribute('data-emoji-keywords').toLowerCase() : '';
            if (keywords.includes(query)) {
                btn.style.display = 'inline-block';
            } else {
                btn.style.display = 'none';
            }
        });
    }
</script>
@endsection
