<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\HeroSlide;
use App\Models\Faq;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EcommerceSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks for clean truncation across MySQL
        Schema::disableForeignKeyConstraints();

        User::truncate();
        Order::truncate();
        OrderItem::truncate();
        Wishlist::truncate();
        HeroSlide::truncate();
        Product::truncate();
        Category::truncate();
        Faq::truncate();
        \App\Models\ShippingRate::truncate();
        \App\Models\AttributeGroup::truncate();

        Schema::enableForeignKeyConstraints();

        // Seed Attribute Groups with Emojis
        \App\Models\AttributeGroup::create([
            'name' => 'Color Swatches',
            'emoji' => '🎨',
            'options' => ['Space Black', 'Silver', 'Deep Purple', 'Alpine Green', 'Rose Gold']
        ]);

        \App\Models\AttributeGroup::create([
            'name' => 'Storage Variants',
            'emoji' => '💾',
            'options' => ['128GB', '256GB', '512GB', '1TB']
        ]);

        \App\Models\AttributeGroup::create([
            'name' => 'Connectivity & Specs',
            'emoji' => '📡',
            'options' => ['Wi-Fi Only', '5G Cellular', 'Bluetooth 5.3']
        ]);

        // Seed Bangladeshi City Shipping Rates
        $cities = [
            ['city_name' => 'Dhaka (Inside City)', 'division_name' => 'Dhaka', 'cost' => 60.00, 'estimated_days' => '1-2 Days'],
            ['city_name' => 'Dhaka (Suburbs / Gazipur / Savar)', 'division_name' => 'Dhaka', 'cost' => 100.00, 'estimated_days' => '2-3 Days'],
            ['city_name' => 'Chittagong (Chattogram)', 'division_name' => 'Chittagong', 'cost' => 120.00, 'estimated_days' => '2-4 Days'],
            ['city_name' => 'Sylhet', 'division_name' => 'Sylhet', 'cost' => 130.00, 'estimated_days' => '3-4 Days'],
            ['city_name' => 'Rajshahi', 'division_name' => 'Rajshahi', 'cost' => 130.00, 'estimated_days' => '3-4 Days'],
            ['city_name' => 'Khulna', 'division_name' => 'Khulna', 'cost' => 130.00, 'estimated_days' => '3-4 Days'],
            ['city_name' => 'Barisal (Barishal)', 'division_name' => 'Barisal', 'cost' => 130.00, 'estimated_days' => '3-4 Days'],
            ['city_name' => 'Rangpur', 'division_name' => 'Rangpur', 'cost' => 140.00, 'estimated_days' => '3-5 Days'],
            ['city_name' => 'Mymensingh', 'division_name' => 'Mymensingh', 'cost' => 120.00, 'estimated_days' => '2-3 Days'],
            ['city_name' => 'Comilla (Cumilla)', 'division_name' => 'Chittagong', 'cost' => 120.00, 'estimated_days' => '2-3 Days'],
            ['city_name' => 'Bogra (Bogura)', 'division_name' => 'Rajshahi', 'cost' => 130.00, 'estimated_days' => '3-4 Days'],
            ['city_name' => 'Cox\'s Bazar', 'division_name' => 'Chittagong', 'cost' => 140.00, 'estimated_days' => '3-5 Days'],
        ];

        foreach ($cities as $city) {
            \App\Models\ShippingRate::create($city);
        }

        // 0. Seed Admin & Customer Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@apexmarket.com',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
            'phone' => '+1 (555) 019-2834',
            'address' => '77 Apex Tower, Commerce Ave, San Francisco, CA',
        ]);

        $customer = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'phone' => '+1 (555) 392-1049',
            'address' => '452 Pine Street, Apt 3B, New York, NY',
        ]);

        // 1. Seed Hero Slides
        HeroSlide::create([
            'badge' => '🔥 Exclusive Summer Deal',
            'title' => 'Next-Gen Wireless Headphones',
            'subtitle' => 'Immerse yourself in high-fidelity audio with active noise cancellation and 40-hour battery life.',
            'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80',
            'button_text' => 'Shop Collection',
            'button_url' => '/shop',
            'order' => 1,
        ]);

        HeroSlide::create([
            'badge' => '⚡ New Arrival',
            'title' => 'Smart Watch Ultra Pro Series',
            'subtitle' => 'Track your fitness, heart rate, and sleep with vibrant AMOLED display and water resistance.',
            'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1200&q=80',
            'button_text' => 'Explore Features',
            'button_url' => '/shop',
            'order' => 2,
        ]);

        HeroSlide::create([
            'badge' => '✨ Limited Time Offer',
            'title' => 'Ultra Slim Gaming Laptops',
            'subtitle' => 'Unleash ultimate performance with latest GPU architecture and crystal clear 165Hz display.',
            'image' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=1200&q=80',
            'button_text' => 'Order Now',
            'button_url' => '/shop',
            'order' => 3,
        ]);

        // 2. Seed Categories
        $categoriesData = [
            ['name' => 'Electronics', 'icon' => 'fa-solid fa-laptop', 'image' => 'https://images.unsplash.com/photo-1498049860654-af1a5c566876?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Smartphones', 'icon' => 'fa-solid fa-mobile-screen-button', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Audio & Music', 'icon' => 'fa-solid fa-headphones', 'image' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Wearables', 'icon' => 'fa-solid fa-clock', 'image' => 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Cameras', 'icon' => 'fa-solid fa-camera', 'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Gaming Gear', 'icon' => 'fa-solid fa-gamepad', 'image' => 'https://images.unsplash.com/photo-1612287230202-1ff1d85d1bdf?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Accessories', 'icon' => 'fa-solid fa-plug', 'image' => 'https://images.unsplash.com/photo-1625772299848-391b6a87d7b3?auto=format&fit=crop&w=400&q=80'],
            ['name' => 'Smart Home', 'icon' => 'fa-solid fa-house-signal', 'image' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=400&q=80'],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[] = Category::create([
                'name' => $c['name'],
                'slug' => Str::slug($c['name']),
                'icon' => $c['icon'],
                'image' => $c['image'],
                'is_featured' => true,
            ]);
        }

        // 3. Seed Products
        $productsData = [
            [
                'name' => 'Sony WH-1000XM5 Wireless Headphones',
                'category_id' => $categories[2]->id,
                'price' => 349.99,
                'old_price' => 399.99,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=600&q=80'
                ],
                'attribute_prices' => [
                    ['name' => 'Midnight Black', 'price' => 349.99, 'gallery_index' => 0],
                    ['name' => 'Silver White', 'price' => 369.99, 'gallery_index' => 1],
                    ['name' => 'Midnight Blue Special', 'price' => 389.99, 'gallery_index' => 2]
                ],
                'tags' => 'sony, headphones, noise-canceling, bluetooth, audio',
                'is_popular' => true,
                'rating' => 4.9,
                'reviews_count' => 128,
                'description' => 'Industry-leading noise canceling with two processors and 8 microphones for unprecedented sound purity and call clarity.',
                'details' => "• Auto NC Optimizer automatically optimizes noise canceling based on your wearing conditions and environment.\n• Up to 30-hour battery life with quick charging (3 min charge for 3 hours of playback).\n• Ultra-comfortable, lightweight design with soft fit leather.",
            ],
            [
                'name' => 'Apple Watch Series 9 GPS 45mm',
                'category_id' => $categories[3]->id,
                'price' => 429.00,
                'old_price' => 459.00,
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?auto=format&fit=crop&w=600&q=80'
                ],
                'attribute_prices' => [
                    ['name' => '41mm Sport Band', 'price' => 429.00, 'gallery_index' => 0],
                    ['name' => '45mm Cellular Milanese', 'price' => 499.00, 'gallery_index' => 1]
                ],
                'tags' => 'apple, watch, smartwatch, fitness, health',
                'is_popular' => true,
                'rating' => 4.8,
                'reviews_count' => 95,
                'description' => 'S9 SiP enables a super-bright display and a magical new way to quickly and easily interact with your Apple Watch without touching the screen.',
                'details' => "• Advanced health metrics, including ECG and oxygen saturation sensor.\n• Crash Detection and Fall Detection.\n• Water resistant up to 50 meters.",
            ],
            [
                'name' => 'MacBook Pro 16" M3 Max 36GB',
                'category_id' => $categories[0]->id,
                'price' => 2499.00,
                'old_price' => 2699.00,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=600&q=80',
                'is_popular' => true,
                'rating' => 5.0,
                'reviews_count' => 42,
                'description' => 'Mind-blowing performance for demanding workflows with liquid retina XDR display and legendary battery longevity.',
                'details' => "• Apple M3 Max chip with 14-core CPU and 30-core GPU.\n• 36GB unified memory & 1TB SSD super-fast storage.\n• Dynamic XDR Liquid Display with 120Hz ProMotion.",
            ],
            [
                'name' => 'Canon EOS R6 Mark II Mirrorless Camera',
                'category_id' => $categories[4]->id,
                'price' => 2199.99,
                'old_price' => 2499.99,
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80',
                'is_popular' => true,
                'rating' => 4.7,
                'reviews_count' => 64,
                'description' => 'High-speed continuous shooting up to 40 fps with electronic shutter, 4K 60p full-width oversampled video.',
                'details' => "• 24.2 Megapixel Full-Frame CMOS Sensor.\n• Dual Pixel CMOS AF II with eye and animal tracking.\n• In-body 5-axis image stabilization.",
            ],
            [
                'name' => 'PlayStation 5 DualSense Wireless Controller',
                'category_id' => $categories[5]->id,
                'price' => 69.99,
                'old_price' => 79.99,
                'image' => 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&w=600&q=80',
                'is_popular' => true,
                'rating' => 4.8,
                'reviews_count' => 210,
                'description' => 'Discover a deeper, highly immersive gaming experience that brings the action to life in the palms of your hands.',
                'details' => "• Haptic feedback and dynamic adaptive triggers.\n• Built-in microphone and headset jack.\n• Create button to capture and broadcast gaming moments.",
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra 5G',
                'category_id' => $categories[1]->id,
                'price' => 1299.99,
                'old_price' => 1399.99,
                'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=600&q=80',
                'is_popular' => true,
                'rating' => 4.9,
                'reviews_count' => 150,
                'description' => 'Unleash new ways to create, connect and personalize with Galaxy AI integrated right into your smartphone.',
                'details' => "• 200MP Main Camera with 100x Space Zoom.\n• Built-in S-Pen for seamless productivity.\n• Titanium Armor frame with Gorilla Glass Armor.",
            ],
            [
                'name' => 'Bose SoundLink Flex Bluetooth Speaker',
                'category_id' => $categories[2]->id,
                'price' => 149.00,
                'old_price' => 179.00,
                'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=600&q=80',
                'is_popular' => false,
                'rating' => 4.6,
                'reviews_count' => 38,
                'description' => 'State-of-the-art transducer and PositionIQ technology automatically optimizes sound for any orientation.',
                'details' => "• Waterproof and dustproof (IP67 rating).\n• Up to 12 hours of playing time per charge.\n• Rugged utility loop for hanging.",
            ],
            [
                'name' => 'Mechanical RGB Gaming Keyboard',
                'category_id' => $categories[5]->id,
                'price' => 119.99,
                'old_price' => 149.99,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=600&q=80',
                'is_popular' => false,
                'rating' => 4.7,
                'reviews_count' => 56,
                'description' => 'Hot-swappable mechanical switches with per-key RGB lighting and durable PBT double-shot keycaps.',
                'details' => "• Aircraft-grade aluminum top frame.\n• Dedicated media keys & volume roller.\n• Detachable USB Type-C braided cable.",
            ],
            [
                'name' => 'Anker 737 Power Bank (PowerCore 24K)',
                'category_id' => $categories[6]->id,
                'price' => 139.99,
                'old_price' => 159.99,
                'image' => 'https://images.unsplash.com/photo-1625772299848-391b6a87d7b3?auto=format&fit=crop&w=600&q=80',
                'is_popular' => false,
                'rating' => 4.8,
                'reviews_count' => 88,
                'description' => 'Ultra-powerful two-way charging with Power Delivery 3.1 and smart digital display showing output wattage.',
                'details' => "• 140W max output charge laptops & phones simultaneously.\n• 24,000mAh capacity provides 5 charges for iPhone.\n• ActiveShield 2.0 temperature monitoring.",
            ],
            [
                'name' => 'Amazon Echo Dot 5th Generation',
                'category_id' => $categories[7]->id,
                'price' => 49.99,
                'old_price' => 59.99,
                'image' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=600&q=80',
                'is_popular' => false,
                'rating' => 4.5,
                'reviews_count' => 310,
                'description' => 'Best sounding Echo Dot yet with clearer vocals, deeper bass and vibrant sound in any room.',
                'details' => "• Smart voice control with Alexa.\n• In-built motion and temperature sensors.\n• Privacy controls with mic off button.",
            ],
            [
                'name' => 'Logitech MX Master 3S Wireless Mouse',
                'category_id' => $categories[6]->id,
                'price' => 99.99,
                'old_price' => 109.99,
                'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=600&q=80',
                'is_popular' => false,
                'rating' => 4.9,
                'reviews_count' => 205,
                'description' => 'An iconic ergonomic mouse remastered with 8K DPI tracking and quiet click switches.',
                'details' => "• MagSpeed electromagnetic scrolling.\n• Connect up to 3 devices via Bluetooth or Logi Bolt.\n• USB-C quick recharge lasts up to 70 days.",
            ],
            [
                'name' => 'DJI Mini 3 Pro Light Camera Drone',
                'category_id' => $categories[4]->id,
                'price' => 759.00,
                'old_price' => 829.00,
                'image' => 'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?auto=format&fit=crop&w=600&q=80',
                'is_popular' => false,
                'rating' => 4.8,
                'reviews_count' => 73,
                'description' => 'Ultra-light foldable drone under 249g with 4K HDR video and tri-directional obstacle sensing.',
                'details' => "• 1/1.3-inch sensor with f/1.7 aperture for night shots.\n• True vertical shooting for social media.\n• 34-min extended flight time.",
            ],
        ];

        foreach ($productsData as $p) {
            Product::create([
                'category_id' => $p['category_id'],
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'price' => $p['price'],
                'old_price' => $p['old_price'],
                'image' => $p['image'],
                'is_popular' => $p['is_popular'],
                'rating' => $p['rating'],
                'reviews_count' => $p['reviews_count'],
                'description' => $p['description'],
                'details' => $p['details'],
                'stock' => rand(15, 80),
            ]);
        }

        // 4. Seed FAQs
        $faqs = [
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept all major credit and debit cards (Visa, MasterCard, American Express), PayPal, Apple Pay, Google Pay, and Cash on Delivery for select regions.',
                'order' => 1,
            ],
            [
                'question' => 'How long does shipping take?',
                'answer' => 'Standard domestic shipping typically takes 2–4 business days. Express overnight shipping options are available at checkout.',
                'order' => 2,
            ],
            [
                'question' => 'What is your return and refund policy?',
                'answer' => 'We offer a hassle-free 30-day return policy. If you are not 100% satisfied with your item, return it in original condition for a full refund.',
                'order' => 3,
            ],
            [
                'question' => 'Do products come with a warranty?',
                'answer' => 'Yes, all electronic devices come with a standard 1-year brand warranty. Extended protection plans are also available upon checkout.',
                'order' => 4,
            ],
            [
                'question' => 'How can I track my order?',
                'answer' => 'Once your order is shipped, you will receive an email containing your tracking number and a link to monitor package progress in real-time.',
                'order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }

        // 5. Seed Sample Order
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'total_amount' => 778.99,
            'status' => 'completed',
            'payment_status' => 'paid',
            'shipping_address' => $customer->address,
        ]);

        $firstProduct = Product::first();
        if ($firstProduct) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $firstProduct->id,
                'quantity' => 1,
                'price' => $firstProduct->price,
            ]);
        }
    }
}
