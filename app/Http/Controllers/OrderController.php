<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MY ORDERS (CUSTOMER)
    |--------------------------------------------------------------------------
    */
    public function my()
    {
        $user = auth()->user();
        $customer = $user->customer;

        if (!$customer) {
            return view('order.my', ['orders' => collect()]);
        }

        $orders = Order::with('items.product')
            ->where('customer_id', $customer->id)
            ->latest()
            ->get();

        return view('order.my', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT CART
    |--------------------------------------------------------------------------
    */
    public function checkoutCart()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $user = auth()->user();

        // ✅ Ensure customer exists
        $customer = $user->customer;
        if (!$customer) {
            $customer = $user->customer()->create([
                'full_name' => $user->name,
                'address'   => 'Unknown Address',
                'phone'     => '0000000000'
            ]);
        }

        // ✅ Calculate total
        $totalAmount = array_sum(array_column($cart, 'total'));

        // ✅ Get vendor IDs from products
        $vendorIds = [];

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);

            if ($product) {
                $vendorIds[] = $product->vendor_id;
            }
        }

        // ❌ Prevent multi-vendor orders
        $vendorIds = array_unique($vendorIds);

        if (count($vendorIds) > 1) {
            return redirect()->back()->with('error', 'You cannot order from multiple vendors.');
        }

        // ✅ Get single vendor_id
        $vendorId = $vendorIds[0] ?? null;

        // ✅ Create order
        $order = Order::create([
            'customer_id'  => $customer->id,
            'vendor_id'    => $vendorId,
            'total_amount' => $totalAmount,
            'status'       => 'pending'
        ]);

        // ✅ Create order items
        foreach ($cart as $item) {
            $quantity = (int) $item['quantity'];
            $itemTotal = (float) $item['total'];


            OrderItem::create([
                'order_id'      => $order->id,
                'product_id'    => $item['product_id'],
                'quantity'      => $quantity,
                'base_price'         => $itemTotal
            ]);
        }

        
        session()->forget('cart');

        return redirect()->route('order.receipt', $order->id);
    }

    /*
    |--------------------------------------------------------------------------
    | ORDER RECEIPT
    |--------------------------------------------------------------------------
    */
    public function receipt(Order $order)
    {
        $customer = auth()->user()->customer;

        abort_if($order->customer_id !== $customer->id, 403);

        $order->load('items.product');

        return view('order.receipt', compact('order'));
    }
}