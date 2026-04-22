<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', ['cart' => $cart]);
    }

    public function add(Request $request, $product_id)
    {
        $product = Product::findOrFail($product_id);

        // 🔥 Limit quantity between 1 and 10
        $qty = max(1, min(10, (int)$request->quantity));

        $portion = $request->portion_name ?? 'Small';

        // Calculate price
        if ($portion === 'Small') {
            $price = $product->base_price;
        } elseif ($portion === 'Medium') {
            $price = $product->base_price + 10;
        } else {
            $price = $product->base_price + 20;
        }

        $cart = session()->get('cart', []);

        $found = false;

        foreach ($cart as $key => $item) {

            // ✅ If same product + same portion → increase quantity
            if (
                $item['product_id'] == $product->id &&
                $item['portion'] == $portion
            ) {

                $newQty = $item['quantity'] + $qty;

                // 🔥 Limit total to 10
                if ($newQty > 10) {
                    $newQty = 10;
                }

                $cart[$key]['quantity'] = $newQty;
                $cart[$key]['total'] = $newQty * $price;

                $found = true;
                break;
            }
        }

        // ✅ If not found → add new item
        if (!$found) {
            $cart[] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'portion'    => $portion,
                'quantity'   => $qty,
                'price'      => $price,
                'total'      => $price * $qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', array_values($cart));
        }

        return redirect()->route('cart.index');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index');
    }

    public function placeOrder()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $user = auth()->user();

        if (!$user->customer) {
            $user->customer()->create([
                'full_name' => $user->name,
                'address'   => 'Unknown Address',
                'phone'     => '0000000000'
            ]);
        }

        $customer = $user->customer;

        $totalAmount = array_sum(array_column($cart, 'total'));

        $order = Order::create([
            'customer_id'  => $customer->id,
            'total_amount' => $totalAmount,
            'status'       => 'Pending'
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'      => $order->id,
                'product_id'    => $item['product_id'],
                'portion_name'  => $item['portion'],
                'portion_price' => $item['price'],
                'quantity'      => $item['quantity'],
                'price'         => $item['total'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('track.index')
            ->with('message', 'Order placed successfully! Your Order ID is: ' . $order->id);
    }
}