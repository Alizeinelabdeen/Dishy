<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $vendor = Auth::user()->vendor;

        $orders = Order::whereHas('items.product', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            })
            ->with(['items.product', 'customer']) // ✅ FIXED (not user)
            ->latest()
            ->get();

        return view('vendor.orders.index', compact('orders'));
    }

    // ✅ Accept & Cook
    public function accept(Order $order)
    {
        $order->update([
            'status' => 'preparing',
        ]);

        return back();
    }

    // ✅ Mark as Ready
    public function ready(Order $order)
    {
        $order->update([
            'status' => 'ready',
        ]);

        return back();
    }
}
