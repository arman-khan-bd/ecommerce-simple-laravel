<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// cPanel Setup Auto-Installer Wizard
Route::get('/install', [InstallController::class, 'showInstall'])->name('install');
Route::post('/install', [InstallController::class, 'processInstall'])->name('install.process');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Checkout & Order Tracking Routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/success', [CheckoutController::class, 'success'])->name('order.success');
Route::get('/order/track', [CheckoutController::class, 'track'])->name('order.track');

// Auth Routes (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Dedicated Admin Account Creation Setup Routes (Locked via storage/admin.lock)
    Route::get('/admin-setup', [AuthController::class, 'showAdminRegister'])->name('admin.register');
    Route::post('/admin-setup', [AuthController::class, 'createAdmin'])->name('admin.register.post');
});

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile & Orders
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Admin Dashboard Routes (Protected by AdminMiddleware)
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Orders Management
    Route::get('/orders', [AdminDashboardController::class, 'orders'])->name('orders');
    Route::put('/orders/{order}/status', [AdminDashboardController::class, 'updateOrderStatus'])->name('orders.update-status');

    // Product Management
    Route::get('/products', [AdminDashboardController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminDashboardController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminDashboardController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminDashboardController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminDashboardController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminDashboardController::class, 'deleteProduct'])->name('products.delete');

    // Category Management
    Route::get('/categories', [AdminDashboardController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminDashboardController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminDashboardController::class, 'deleteCategory'])->name('categories.delete');

    // Hero Carousel Manager
    Route::get('/carousel', [AdminDashboardController::class, 'carouselIndex'])->name('carousel');
    Route::post('/carousel', [AdminDashboardController::class, 'storeCarouselSlide'])->name('carousel.store');
    Route::put('/carousel/{heroSlide}', [AdminDashboardController::class, 'updateCarouselSlide'])->name('carousel.update');
    Route::post('/carousel/{heroSlide}/toggle-active', [AdminDashboardController::class, 'toggleCarouselSlideActive'])->name('carousel.toggle-active');
    Route::delete('/carousel/{heroSlide}', [AdminDashboardController::class, 'deleteCarouselSlide'])->name('carousel.delete');

    // Attributes Management
    Route::get('/attributes', [AdminDashboardController::class, 'attributes'])->name('attributes');
    Route::post('/attributes', [AdminDashboardController::class, 'storeAttributeGroup'])->name('attributes.store');
    Route::put('/attributes/{attributeGroup}', [AdminDashboardController::class, 'updateAttributeGroup'])->name('attributes.update');
    Route::post('/attributes/{attributeGroup}/add-option', [AdminDashboardController::class, 'addAttributeOption'])->name('attributes.add-option');
    Route::delete('/attributes/{attributeGroup}', [AdminDashboardController::class, 'deleteAttributeGroup'])->name('attributes.delete');

    // Shipping Rates Management
    Route::get('/shipping', [AdminDashboardController::class, 'shippingRates'])->name('shipping');
    Route::post('/shipping', [AdminDashboardController::class, 'storeShippingRate'])->name('shipping.store');
    Route::put('/shipping/{shippingRate}', [AdminDashboardController::class, 'updateShippingRate'])->name('shipping.update');
    Route::delete('/shipping/{shippingRate}', [AdminDashboardController::class, 'deleteShippingRate'])->name('shipping.delete');

    // App Settings & Admin Account Profile
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
    Route::post('/profile', [AdminDashboardController::class, 'updateAdminProfile'])->name('profile.update');

    // Themes & Color Palette Management
    Route::get('/themes', [AdminDashboardController::class, 'themes'])->name('themes');
    Route::post('/themes/{theme}/activate', [AdminDashboardController::class, 'activateTheme'])->name('themes.activate');
    Route::put('/themes/{theme}', [AdminDashboardController::class, 'updateTheme'])->name('themes.update');
    Route::post('/themes', [AdminDashboardController::class, 'storeTheme'])->name('themes.store');

    // FAQ Management
    Route::get('/faqs', [AdminDashboardController::class, 'faqs'])->name('faqs');
    Route::post('/faqs', [AdminDashboardController::class, 'storeFaq'])->name('faqs.store');
    Route::put('/faqs/{faq}', [AdminDashboardController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [AdminDashboardController::class, 'deleteFaq'])->name('faqs.delete');

    // Notifications Management
    Route::post('/notifications/read-all', [AdminDashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::get('/notifications/{notification}/read', [AdminDashboardController::class, 'markNotificationRead'])->name('notifications.read');

    // User Management
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::post('/users/{user}/toggle-admin', [AdminDashboardController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'deleteUser'])->name('users.delete');
});
