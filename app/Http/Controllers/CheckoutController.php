<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Checkout View Page
    public function index()
    {
        $shippingRates = \App\Models\ShippingRate::all();
        return view('checkout', compact('shippingRates'));
    }

    // Process Place Order
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'cart_items' => 'required|string', // JSON payload from localStorage
        ]);

        $cartItems = json_decode($request->cart_items, true);

        if (empty($cartItems)) {
            return redirect()->back()->with('error', 'Your shopping cart is empty.');
        }

        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += ($item['price'] * $item['qty']);
        }

        $orderNumber = 'ORD-' . strtoupper(uniqid());

        $order = Order::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'order_number' => $orderNumber,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_status' => 'paid',
            'shipping_address' => $request->name . ', ' . $request->address . ', ' . $request->city . ' (Phone: ' . $request->phone . ')',
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['qty'],
                'price' => $item['price'],
            ]);
        }

        // Trigger Admin Notification for New Order
        \App\Models\Notification::create([
            'title' => 'New Order Received! 🛒',
            'message' => 'Customer ' . $request->name . ' placed order ' . $orderNumber . ' for $' . number_format($totalAmount, 2),
            'link_url' => route('admin.orders'),
            'is_read' => false,
        ]);

        return redirect()->route('order.success', ['order_number' => $orderNumber]);
    }

    // Order Successful Confirmation Page
    public function success(Request $request)
    {
        $orderNumber = $request->query('order_number');
        $order = Order::with('items.product')->where('order_number', $orderNumber)->firstOrFail();

        return view('order-success', compact('order'));
    }

    // Order Tracking Page
    public function track(Request $request)
    {
        $order = null;
        if ($request->filled('order_number')) {
            $orderNumber = trim($request->order_number);
            $order = Order::with('items.product')->where('order_number', $orderNumber)->first();
        }

        return view('order-track', compact('order'));
    }
}
