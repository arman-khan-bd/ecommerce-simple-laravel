@extends('layouts.admin')

@section('title', 'Theme & Color Customizer - Admin Dashboard')
@section('page_title', 'Appearance')

@section('admin_content')
<div class="space-y-8 pb-12">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900">Theme & Color Manager</h2>
            <p class="text-xs text-slate-500">Manage storefront color palettes, button colors, Google fonts, background colors, and light/dark modes like WordPress</p>
        </div>
        <button type="button" onclick="openCreateThemeModal()" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-5 py-3 rounded-2xl text-xs flex items-center gap-2 shadow-lg shadow-brand-600/30 transition-all">
            <i class="fa-solid fa-plus text-sm"></i> Create Custom Theme
        </button>
    </div>

    <!-- Active Theme Banner Card -->
    @if($activeTheme)
        <div class="bg-gradient-to-r from-dark-900 via-slate-900 to-indigo-950 rounded-3xl p-6 sm:p-8 text-white shadow-xl border border-slate-800 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-3 z-10">
                <div class="flex items-center gap-2">
                    <span class="bg-emerald-500 text-white text-[10px] font-extrabold uppercase px-3 py-1 rounded-full tracking-wider flex items-center gap-1">
                        <i class="fa-solid fa-circle-check"></i> Currently Active Theme
                    </span>
                    <span class="text-slate-400 text-xs font-mono">{{ $activeTheme->slug }}</span>
                    <span class="bg-slate-800 text-slate-300 text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full border border-slate-700">
                        Mode: {{ ucfirst($activeTheme->color_mode ?? 'light') }}
                    </span>
                </div>
                <h3 class="text-2xl font-black tracking-tight">{{ $activeTheme->name }}</h3>
                <p class="text-xs text-slate-300 max-w-xl leading-relaxed">{{ $activeTheme->description }}</p>

                <!-- Active Color Palette Swatches & Google Font Tag -->
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <div class="flex items-center gap-2 bg-slate-800/80 px-3 py-1.5 rounded-xl border border-slate-700 text-xs">
                        <span class="font-bold text-slate-400">Palette:</span>
                        <span class="w-4 h-4 rounded-full border border-white/20 shadow-sm" style="background-color: {{ $activeTheme->primary_color }}" title="Primary: {{ $activeTheme->primary_color }}"></span>
                        <span class="w-4 h-4 rounded-full border border-white/20 shadow-sm" style="background-color: {{ $activeTheme->button_color ?? $activeTheme->primary_color }}" title="Button: {{ $activeTheme->button_color ?? $activeTheme->primary_color }}"></span>
                        <span class="w-4 h-4 rounded-full border border-white/20 shadow-sm" style="background-color: {{ $activeTheme->font_color ?? '#0f172a' }}" title="Font Color: {{ $activeTheme->font_color ?? '#0f172a' }}"></span>
                        <span class="w-4 h-4 rounded-full border border-white/20 shadow-sm" style="background-color: {{ $activeTheme->bg_color ?? '#f8fafc' }}" title="BG Color: {{ $activeTheme->bg_color ?? '#f8fafc' }}"></span>
                    </div>

                    <span class="bg-brand-600/30 text-brand-300 text-xs font-bold px-3 py-1.5 rounded-xl border border-brand-500/40">
                        <i class="fa-solid fa-font mr-1"></i> Google Font: {{ $activeTheme->font_style ?? 'Plus Jakarta Sans' }}
                    </span>
                </div>
            </div>

            <div class="w-full md:w-72 h-44 rounded-2xl overflow-hidden border-2 border-brand-500/50 shadow-2xl relative shrink-0">
                <img src="{{ $activeTheme->preview_image }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-transparent to-transparent"></div>
            </div>
        </div>
    @endif

    <!-- Available Themes Catalog Grid -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
            <span class="flex items-center gap-2"><i class="fa-solid fa-palette text-brand-600"></i> Theme Catalog ({{ $themes->count() }})</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($themes as $theme)
                <div class="bg-slate-50 border border-slate-200 rounded-3xl overflow-hidden shadow-sm flex flex-col justify-between transition-all hover:border-brand-400 hover:shadow-md">
                    <div>
                        <!-- Theme Banner Preview -->
                        <div class="relative h-44 overflow-hidden bg-slate-900">
                            <img src="{{ $theme->preview_image }}" class="w-full h-full object-cover opacity-90">
                            
                            @if($theme->is_active)
                                <div class="absolute top-3 right-3 bg-emerald-500 text-white text-[10px] font-black uppercase px-3 py-1 rounded-full shadow-lg">
                                    Active Theme
                                </div>
                            @endif

                            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between p-2 rounded-xl bg-slate-950/80 backdrop-blur-md text-white border border-white/10 text-xs">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-300">{{ ucfirst($theme->color_mode ?? 'light') }} Mode</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3.5 h-3.5 rounded-full border border-white/30" style="background-color: {{ $theme->primary_color }}" title="Primary"></span>
                                    <span class="w-3.5 h-3.5 rounded-full border border-white/30" style="background-color: {{ $theme->button_color ?? $theme->primary_color }}" title="Button Color"></span>
                                    <span class="w-3.5 h-3.5 rounded-full border border-white/30" style="background-color: {{ $theme->font_color ?? '#0f172a' }}" title="Font Color"></span>
                                    <span class="w-3.5 h-3.5 rounded-full border border-white/30" style="background-color: {{ $theme->bg_color ?? '#f8fafc' }}" title="Background"></span>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 space-y-2">
                            <h4 class="font-extrabold text-slate-900 text-base leading-tight">{{ $theme->name }}</h4>
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ $theme->description }}</p>
                            <span class="text-[10px] font-extrabold text-brand-600 block">Font: {{ $theme->font_style ?? 'Plus Jakarta Sans' }}</span>
                        </div>
                    </div>

                    <div class="p-5 pt-0 flex items-center gap-2">
                        <button type="button" onclick="openEditThemeModal({{ json_encode($theme) }})" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold px-3 py-2.5 rounded-xl text-xs transition-colors flex items-center gap-1 shrink-0">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Colors
                        </button>

                        @if($theme->is_active)
                            <button type="button" disabled class="flex-1 bg-slate-200 text-slate-500 font-extrabold py-2.5 rounded-xl text-xs cursor-not-allowed">
                                <i class="fa-solid fa-check mr-1"></i> Active
                            </button>
                        @else
                            <form action="{{ route('admin.themes.activate', $theme) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-2.5 rounded-xl text-xs transition-all shadow-md shadow-brand-600/20">
                                    Activate Theme <i class="fa-solid fa-power-off text-[10px] ml-1"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Modal Dialog 1: CREATE Custom WordPress-style Theme -->
<div id="create-theme-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-scale-up max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-palette text-brand-600"></i> Create Custom Theme Preset
            </h3>
            <button type="button" onclick="closeCreateThemeModal()" class="text-slate-400 hover:text-slate-600 text-sm font-bold">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('admin.themes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Theme Name *</label>
                <input type="text" name="name" required placeholder="e.g. Neon Horizon Dark" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="2" placeholder="e.g. High energy vibrant neon theme for tech sales..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500"></textarea>
            </div>

            <!-- Color Palette & Button / Font Selectors Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Primary Color *</label>
                    <input type="color" name="primary_color" value="#4f46e5" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Secondary Color *</label>
                    <input type="color" name="secondary_color" value="#6366f1" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Button Color *</label>
                    <input type="color" name="button_color" value="#4f46e5" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Font Color *</label>
                    <input type="color" name="font_color" value="#0f172a" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">BG Color *</label>
                    <input type="color" name="bg_color" value="#f8fafc" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Accent Color *</label>
                    <input type="color" name="accent_color" value="#f59e0b" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Google Font Style Selector -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Google Font Style *</label>
                    <select name="font_style" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="Plus Jakarta Sans">Plus Jakarta Sans (Default)</option>
                        <option value="Inter">Inter (Clean Modern)</option>
                        <option value="Roboto">Roboto (Google Sans)</option>
                        <option value="Outfit">Outfit (Tech Luxury)</option>
                        <option value="Poppins">Poppins (Geometric)</option>
                        <option value="Montserrat">Montserrat (Bold Headings)</option>
                    </select>
                </div>

                <!-- Dark Mode / Light Mode Selector -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Color Theme Mode *</label>
                    <select name="color_mode" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="light">☀️ Light Mode</option>
                        <option value="dark">🌙 Dark Mode</option>
                        <option value="system">🖥️ System Auto</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Theme Preview Image (Optional)</label>
                <input type="file" name="preview_image_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeCreateThemeModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-all flex items-center gap-1.5">
                    Save Theme Preset <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Dialog 2: EDIT Custom Theme -->
<div id="edit-theme-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-scale-up max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-brand-600"></i> Edit Theme Colors & Typography
            </h3>
            <button type="button" onclick="closeEditThemeModal()" class="text-slate-400 hover:text-slate-600 text-sm font-bold">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="edit-theme-form" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Theme Name *</label>
                <input type="text" name="name" id="edit-theme-name" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
                <textarea name="description" id="edit-theme-description" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Primary Color *</label>
                    <input type="color" name="primary_color" id="edit-theme-primary" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Secondary Color *</label>
                    <input type="color" name="secondary_color" id="edit-theme-secondary" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Button Color *</label>
                    <input type="color" name="button_color" id="edit-theme-button" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Font Color *</label>
                    <input type="color" name="font_color" id="edit-theme-font-color" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">BG Color *</label>
                    <input type="color" name="bg_color" id="edit-theme-bg" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Accent Color *</label>
                    <input type="color" name="accent_color" id="edit-theme-accent" required class="w-full h-9 rounded-lg cursor-pointer border border-slate-200">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Google Font Style *</label>
                    <select name="font_style" id="edit-theme-font-style" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="Plus Jakarta Sans">Plus Jakarta Sans (Default)</option>
                        <option value="Inter">Inter (Clean Modern)</option>
                        <option value="Roboto">Roboto (Google Sans)</option>
                        <option value="Outfit">Outfit (Tech Luxury)</option>
                        <option value="Poppins">Poppins (Geometric)</option>
                        <option value="Montserrat">Montserrat (Bold Headings)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Color Theme Mode *</label>
                    <select name="color_mode" id="edit-theme-mode" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 focus:outline-none">
                        <option value="light">☀️ Light Mode</option>
                        <option value="dark">🌙 Dark Mode</option>
                        <option value="system">🖥️ System Auto</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Replace Preview Image (Optional)</label>
                <input type="file" name="preview_image_file" accept="image/*" class="w-full text-xs font-semibold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditThemeModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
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
    function openCreateThemeModal() {
        document.getElementById('create-theme-modal').classList.remove('hidden');
    }

    function closeCreateThemeModal() {
        document.getElementById('create-theme-modal').classList.add('hidden');
    }

    function openEditThemeModal(theme) {
        document.getElementById('edit-theme-form').action = '/admin/themes/' + theme.id;
        document.getElementById('edit-theme-name').value = theme.name || '';
        document.getElementById('edit-theme-description').value = theme.description || '';
        document.getElementById('edit-theme-primary').value = theme.primary_color || '#4f46e5';
        document.getElementById('edit-theme-secondary').value = theme.secondary_color || '#6366f1';
        document.getElementById('edit-theme-button').value = theme.button_color || theme.primary_color || '#4f46e5';
        document.getElementById('edit-theme-font-color').value = theme.font_color || '#0f172a';
        document.getElementById('edit-theme-bg').value = theme.bg_color || '#f8fafc';
        document.getElementById('edit-theme-accent').value = theme.accent_color || '#f59e0b';
        document.getElementById('edit-theme-font-style').value = theme.font_style || 'Plus Jakarta Sans';
        document.getElementById('edit-theme-mode').value = theme.color_mode || 'light';

        document.getElementById('edit-theme-modal').classList.remove('hidden');
    }

    function closeEditThemeModal() {
        document.getElementById('edit-theme-modal').classList.add('hidden');
    }
</script>
@endsection
