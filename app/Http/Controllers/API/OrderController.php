<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    // =========================
    // 🛒 CREATE ORDER
    // =========================
    public function store(Request $request)
 {
    // ✅ Validation
    $request->validate([
        'vendor_id' => 'required|exists:vendors,id',
        'items' => 'required|array',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]);

    // ✅ Get customer from logged-in user
    $customer = \App\Models\Customer::where('user_id', $request->user()->id)->first();

    if (!$customer) {
        return response()->json([
            'message' => 'Customer not found'
        ], 404);
    }

    // ✅ Calculate total price
    $total = 0;

    foreach ($request->items as $item) {
        $product = Product::find($item['product_id']);
        $total += $product->base_price * $item['quantity'];
    }

    // ✅ Create order
    $order = Order::create([
        'customer_id' => $customer->id, // 🔥 FIXED
        'vendor_id' => $request->vendor_id,
        'total_amount' => $total,
        'status' => 'pending',
    ]);

    // ✅ Create order items
    foreach ($request->items as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
        ]);
    }

    return response()->json([
        'message' => 'Order placed successfully',
        'order' => $order
    ]);
 }
}