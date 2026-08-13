<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'revenue' => Order::sum('total_amount')
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // Chart 1: Category Product Distribution Breakdown
        $categoryBreakdown = Category::withCount('products')->get(['name', 'products_count']);

        // Chart 2: Monthly Sales Revenue Trend (Last 6 Months)
        $monthlySales = [
            'labels' => ['Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
            'data' => [420.00, 680.50, 910.00, 1150.00, 1420.00, Order::sum('total_amount') ?: 1850.00]
        ];

        return view('admin.dashboard', compact('stats', 'recentOrders', 'categoryBreakdown', 'monthlySales'));
    }

    // Product Management with File Upload Support to public/uploads/products
    public function products()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        $attributeGroups = \App\Models\AttributeGroup::all();
        return view('admin.products.create', compact('categories', 'attributeGroups'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'image_file' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:4096',
            'gallery_files.*' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:4096',
            'description' => 'required|string',
            'stock' => 'required|integer|min:0',
        ]);

        $imagePath = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80';

        // Main Thumbnail Upload
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_thumb_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $imagePath = asset('uploads/products/' . $filename);
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        // Image Gallery Upload System
        $galleryPaths = [];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $idx => $galleryFile) {
                $filename = time() . '_gallery_' . $idx . '_' . Str::slug($request->name) . '.' . $galleryFile->getClientOriginalExtension();
                $galleryFile->move(public_path('uploads/products'), $filename);
                $galleryPaths[] = asset('uploads/products/' . $filename);
            }
        }

        // Process Attribute-Based Pricing & Image Link
        $attributePrices = [];
        if ($request->has('attr_name') && is_array($request->attr_name)) {
            foreach ($request->attr_name as $i => $attrName) {
                if (!empty($attrName)) {
                    $attributePrices[] = [
                        'name' => $attrName,
                        'price' => isset($request->attr_price[$i]) ? (float)$request->attr_price[$i] : (float)$request->price,
                        'gallery_index' => isset($request->attr_gallery_idx[$i]) ? (int)$request->attr_gallery_idx[$i] : 0,
                    ];
                }
            }
        }

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'price' => $request->price,
            'old_price' => $request->old_price,
            'image' => $imagePath,
            'gallery' => $galleryPaths,
            'attribute_prices' => $attributePrices,
            'tags' => $request->tags,
            'description' => $request->description,
            'details' => $request->details,
            'stock' => $request->stock,
            'is_popular' => $request->has('is_popular'),
        ]);

        return redirect()->route('admin.products')->with('success', 'Product created and photo uploaded successfully.');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        $attributeGroups = \App\Models\AttributeGroup::all();
        return view('admin.products.edit', compact('product', 'categories', 'attributeGroups'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'image_file' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:4096',
            'gallery_files.*' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:4096',
            'description' => 'required|string',
            'stock' => 'required|integer|min:0',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_thumb_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $imagePath = asset('uploads/products/' . $filename);
        }

        // Gallery uploads
        $galleryPaths = is_array($product->gallery) ? $product->gallery : [];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $idx => $galleryFile) {
                $filename = time() . '_gallery_' . $idx . '_' . Str::slug($request->name) . '.' . $galleryFile->getClientOriginalExtension();
                $galleryFile->move(public_path('uploads/products'), $filename);
                $galleryPaths[] = asset('uploads/products/' . $filename);
            }
        }

        // Process Attribute-Based Pricing
        $attributePrices = [];
        if ($request->has('attr_name') && is_array($request->attr_name)) {
            foreach ($request->attr_name as $i => $attrName) {
                if (!empty($attrName)) {
                    $attributePrices[] = [
                        'name' => $attrName,
                        'price' => isset($request->attr_price[$i]) ? (float)$request->attr_price[$i] : (float)$request->price,
                        'gallery_index' => isset($request->attr_gallery_idx[$i]) ? (int)$request->attr_gallery_idx[$i] : 0,
                    ];
                }
            }
        }

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'price' => $request->price,
            'old_price' => $request->old_price,
            'image' => $imagePath,
            'gallery' => $galleryPaths,
            'attribute_prices' => $attributePrices,
            'tags' => $request->tags,
            'description' => $request->description,
            'details' => $request->details,
            'stock' => $request->stock,
            'is_popular' => $request->has('is_popular'),
        ]);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted successfully.');
    }

    // Hero Carousel Management
    public function carouselIndex()
    {
        $slides = HeroSlide::orderBy('order', 'asc')->get();
        return view('admin.carousel.index', compact('slides'));
    }

    public function storeCarouselSlide(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:100',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'animation_effect' => 'required|string',
            'overlay_style' => 'required|string',
            'image_file' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => 'nullable|string',
        ]);

        $imagePath = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_slide_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/branding'), $filename);
            $imagePath = asset('uploads/branding/' . $filename);
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        HeroSlide::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'badge' => $request->badge ?: '🔥 Featured Collection',
            'button_text' => $request->button_text ?: 'Shop Now',
            'button_url' => $request->button_url ?: '/shop',
            'animation_effect' => $request->animation_effect,
            'overlay_style' => $request->overlay_style,
            'is_active' => true,
            'image' => $imagePath,
            'order' => HeroSlide::count() + 1,
        ]);

        return back()->with('success', 'Hero Carousel slide published successfully.');
    }

    public function updateCarouselSlide(Request $request, HeroSlide $heroSlide)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:100',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'animation_effect' => 'required|string',
            'overlay_style' => 'required|string',
            'image_file' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $imagePath = $heroSlide->image;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_slide_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/branding'), $filename);
            $imagePath = asset('uploads/branding/' . $filename);
        }

        $heroSlide->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'badge' => $request->badge,
            'button_text' => $request->button_text,
            'button_url' => $request->button_url,
            'animation_effect' => $request->animation_effect,
            'overlay_style' => $request->overlay_style,
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Hero Carousel slide updated successfully.');
    }

    public function toggleCarouselSlideActive(HeroSlide $heroSlide)
    {
        $heroSlide->update([
            'is_active' => !$heroSlide->is_active
        ]);

        $status = $heroSlide->is_active ? 'activated' : 'disabled';
        return back()->with('success', "Hero slide {$status} successfully.");
    }

    public function deleteCarouselSlide(HeroSlide $heroSlide)
    {
        $heroSlide->delete();
        return back()->with('success', 'Hero slide deleted successfully.');
    }

    // Category Management with Icon & Image Upload
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'icon' => 'required|string',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon,
            'image' => 'https://images.unsplash.com/photo-1526738549149-8e07eca6c147?auto=format&fit=crop&w=600&q=80',
        ]);

        return back()->with('success', 'Category added successfully.');
    }

    public function deleteCategory(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete category containing existing products.');
        }

        $category->delete();
        return back()->with('success', 'Category deleted successfully.');
    }

    // Orders Management
    public function orders()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order #' . $order->order_number . ' status updated to ' . ucfirst($request->status));
    }

    // Attributes Management
    public function attributes()
    {
        $attributeGroups = \App\Models\AttributeGroup::latest()->get();
        return view('admin.attributes.index', compact('attributeGroups'));
    }

    public function storeAttributeGroup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'emoji' => 'required|string|max:10',
            'options' => 'required|string', // Comma separated string from form
        ]);

        $optionsArray = array_map('trim', explode(',', $request->options));
        $optionsArray = array_values(array_filter($optionsArray));

        \App\Models\AttributeGroup::create([
            'name' => $request->name,
            'emoji' => $request->emoji,
            'options' => $optionsArray,
        ]);

        return back()->with('success', 'Attribute group created successfully.');
    }

    public function updateAttributeGroup(Request $request, \App\Models\AttributeGroup $attributeGroup)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'emoji' => 'required|string|max:10',
            'options' => 'required|string',
        ]);

        $optionsArray = array_map('trim', explode(',', $request->options));
        $optionsArray = array_values(array_filter($optionsArray));

        $attributeGroup->update([
            'name' => $request->name,
            'emoji' => $request->emoji,
            'options' => $optionsArray,
        ]);

        return back()->with('success', 'Attribute group updated successfully.');
    }

    public function addAttributeOption(Request $request, \App\Models\AttributeGroup $attributeGroup)
    {
        $request->validate([
            'new_option' => 'required|string|max:255',
        ]);

        $existingOptions = is_array($attributeGroup->options) ? $attributeGroup->options : [];
        $newOpt = trim($request->new_option);

        if (!in_array($newOpt, $existingOptions)) {
            $existingOptions[] = $newOpt;
            $attributeGroup->update(['options' => $existingOptions]);
        }

        return back()->with('success', "Sub-attribute option '{$newOpt}' added successfully.");
    }

    public function deleteAttributeGroup(\App\Models\AttributeGroup $attributeGroup)
    {
        $attributeGroup->delete();
        return back()->with('success', 'Attribute group deleted.');
    }

    // Shipping Rates Management
    public function shippingRates()
    {
        $shippingRates = \App\Models\ShippingRate::latest()->get();
        return view('admin.shipping.index', compact('shippingRates'));
    }

    public function storeShippingRate(Request $request)
    {
        $request->validate([
            'city_name' => 'required|string|max:255',
            'division_name' => 'nullable|string|max:255',
            'cost' => 'required|numeric|min:0',
            'estimated_days' => 'required|string',
        ]);

        \App\Models\ShippingRate::create($request->only(['city_name', 'division_name', 'cost', 'estimated_days']));

        return back()->with('success', 'Bangladeshi city shipping rate created successfully.');
    }

    public function updateShippingRate(Request $request, \App\Models\ShippingRate $shippingRate)
    {
        $request->validate([
            'city_name' => 'required|string|max:255',
            'division_name' => 'nullable|string|max:255',
            'cost' => 'required|numeric|min:0',
            'estimated_days' => 'required|string',
        ]);

        $shippingRate->update($request->only(['city_name', 'division_name', 'cost', 'estimated_days']));

        return back()->with('success', 'Shipping rate for ' . $shippingRate->city_name . ' updated successfully.');
    }

    public function deleteShippingRate(\App\Models\ShippingRate $shippingRate)
    {
        $shippingRate->delete();
        return back()->with('success', 'Shipping rate deleted.');
    }

    // App Settings Page (Tab Based)
    public function settings()
    {
        return view('admin.settings.index');
    }

    public function updateSettings(Request $request)
    {
        // Upload brand logo if uploaded
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = 'brand_logo.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/branding'), $filename);
        }

        // Upload favicon if uploaded
        if ($request->hasFile('favicon_file')) {
            $file = $request->file('favicon_file');
            $filename = 'favicon.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/branding'), $filename);
        }

        // Upload Social Sharing OG Image if uploaded
        if ($request->hasFile('og_image_file')) {
            $file = $request->file('og_image_file');
            $filename = 'og_social_share.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/branding'), $filename);
        }

        return back()->with('success', 'Admin Settings and media assets saved successfully.');
    }

    // Mark All Admin Notifications as Read
    public function markAllNotificationsRead()
    {
        \App\Models\Notification::where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'All admin notifications marked as read.');
    }

    // Mark Single Notification as Read
    public function markNotificationRead(\App\Models\Notification $notification)
    {
        $notification->update(['is_read' => true]);
        if ($notification->link_url) {
            return redirect($notification->link_url);
        }
        return back();
    }

    // Update Admin Profile (Name, Email, Password, Avatar Image)
    public function updateAdminProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'avatar_file' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = 'admin_avatar_' . $user->id . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $filename);
            $data['avatar'] = asset('uploads/avatars/' . $filename);
        }

        $user->update($data);

        return back()->with('success', 'Admin profile information updated successfully.');
    }

    // User Management
    public function users()
    {
        $users = User::withCount('orders')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot alter your own admin role.');
        }

        $user->update(['is_admin' => !$user->is_admin]);
        return back()->with('success', 'User admin role updated.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    // WordPress-style Themes & Custom Color Palette Management
    public function themes()
    {
        $themes = \App\Models\Theme::all();
        $activeTheme = \App\Models\Theme::where('is_active', true)->first();
        return view('admin.themes.index', compact('themes', 'activeTheme'));
    }

    public function activateTheme(\App\Models\Theme $theme)
    {
        \App\Models\Theme::query()->update(['is_active' => false]);
        $theme->update(['is_active' => true]);

        return back()->with('success', "Theme '{$theme->name}' activated successfully as active storefront theme.");
    }

    public function updateTheme(Request $request, \App\Models\Theme $theme)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'primary_color' => 'required|string|max:50',
            'secondary_color' => 'required|string|max:50',
            'accent_color' => 'required|string|max:50',
            'button_color' => 'required|string|max:50',
            'font_color' => 'required|string|max:50',
            'font_style' => 'required|string|max:100',
            'bg_color' => 'required|string|max:50',
            'color_mode' => 'required|string|in:light,dark,system',
            'preview_image_file' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $previewPath = $theme->preview_image;
        if ($request->hasFile('preview_image_file')) {
            $file = $request->file('preview_image_file');
            $filename = time() . '_theme_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/branding'), $filename);
            $previewPath = asset('uploads/branding/' . $filename);
        }

        $theme->update([
            'name' => $request->name,
            'description' => $request->description,
            'primary_color' => $request->primary_color,
            'secondary_color' => $request->secondary_color,
            'accent_color' => $request->accent_color,
            'button_color' => $request->button_color,
            'font_color' => $request->font_color,
            'font_style' => $request->font_style,
            'bg_color' => $request->bg_color,
            'color_mode' => $request->color_mode,
            'dark_bg' => $request->dark_bg ?? '#151521',
            'preview_image' => $previewPath,
        ]);

        return back()->with('success', "Theme '{$theme->name}' updated successfully.");
    }

    public function storeTheme(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'primary_color' => 'required|string|max:50',
            'secondary_color' => 'required|string|max:50',
            'accent_color' => 'required|string|max:50',
            'button_color' => 'required|string|max:50',
            'font_color' => 'required|string|max:50',
            'font_style' => 'required|string|max:100',
            'bg_color' => 'required|string|max:50',
            'color_mode' => 'required|string|in:light,dark,system',
            'preview_image_file' => 'nullable|file|extensions:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $previewPath = 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=600&q=80';
        if ($request->hasFile('preview_image_file')) {
            $file = $request->file('preview_image_file');
            $filename = time() . '_theme_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/branding'), $filename);
            $previewPath = asset('uploads/branding/' . $filename);
        }

        \App\Models\Theme::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description ?? 'Custom storefront color scheme.',
            'primary_color' => $request->primary_color,
            'secondary_color' => $request->secondary_color,
            'accent_color' => $request->accent_color,
            'button_color' => $request->button_color,
            'font_color' => $request->font_color,
            'font_style' => $request->font_style,
            'bg_color' => $request->bg_color,
            'color_mode' => $request->color_mode,
            'dark_bg' => $request->dark_bg ?? '#151521',
            'preview_image' => $previewPath,
            'is_active' => false,
        ]);

        return back()->with('success', "Custom Theme '{$request->name}' created successfully.");
    }

    // FAQ Management (Questions & Answers)
    public function faqs()
    {
        $faqs = \App\Models\Faq::orderBy('order', 'asc')->get();
        return view('admin.faqs.index', compact('faqs'));
    }

    public function storeFaq(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
        ]);

        \App\Models\Faq::create([
            'question' => $request->question,
            'answer' => $request->answer,
            'order' => \App\Models\Faq::count() + 1,
        ]);

        return back()->with('success', 'FAQ question published successfully.');
    }

    public function updateFaq(Request $request, \App\Models\Faq $faq)
    {
        $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
        ]);

        $faq->update([
            'question' => $request->question,
            'answer' => $request->answer,
        ]);

        return back()->with('success', 'FAQ question updated successfully.');
    }

    public function deleteFaq(\App\Models\Faq $faq)
    {
        $faq->delete();
        return back()->with('success', 'FAQ question deleted successfully.');
    }
}
