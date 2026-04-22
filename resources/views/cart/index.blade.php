@extends('layouts.app')

@section('title', 'Cart')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --danger:#ef4444;
    --gray:#f7f7f7;
    --text-gray:#666;
    --radius:18px;
}

body {
    background:var(--gray);
}

/* WRAPPER */
.cart-wrapper {
    max-width:1000px;
    margin:60px auto;
    padding:0 20px;
}

/* TITLE */
.cart-title {
    font-size:2.5rem;
    margin-bottom:30px;
}

/* CARD */
.cart-item {
    background:white;
    border-radius:var(--radius);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    padding:20px;
    display:flex;
    gap:20px;
    margin-bottom:20px;
    transition:0.3s;
}

.cart-item:hover {
    transform:translateY(-4px);
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

/* IMAGE */
.cart-image {
    width:130px;
    height:130px;
    border-radius:12px;
    overflow:hidden;
    flex-shrink:0;
}

.cart-image img {
    width:100%;
    height:100%;
    object-fit:cover;
}

/* INFO */
.cart-info h2 {
    font-size:1.2rem;
    margin-bottom:6px;
}

.cart-meta {
    font-size:0.9rem;
    color:var(--text-gray);
    margin-bottom:4px;
}

.cart-price {
    font-size:1.1rem;
    font-weight:bold;
    margin-top:8px;
}

/* REMOVE BUTTON */
.remove-btn {
    background:var(--danger);
    color:white;
    border:none;
    padding:10px 14px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
    height:40px;
}

.remove-btn:hover {
    background:#dc2626;
}

/* SUMMARY BOX */
.summary-box {
    background:white;
    border-radius:var(--radius);
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    padding:30px;
    margin-top:30px;
}

.summary-total {
    font-size:1.8rem;
    font-weight:bold;
    margin-bottom:20px;
}

/* CHECKOUT BUTTON */
.checkout-btn {
    width:100%;
    padding:15px;
    background:var(--primary);
    color:white;
    border:none;
    border-radius:30px;
    font-size:1rem;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.checkout-btn:hover {
    background:var(--primary-dark);
}

/* EMPTY STATE */
.empty-state {
    text-align:center;
    padding:80px 20px;
    color:var(--text-gray);
}
</style>
@endsection

@section('content')

<div class="cart-wrapper">

    <div class="cart-title">Your Cart</div>

    @if(session('error'))
        <p style="color:red; margin-bottom:15px;">
            {{ session('error') }}
        </p>
    @endif

    @if(session('message'))
        <p style="color:green; margin-bottom:15px;">
            {{ session('message') }}
        </p>
    @endif

    @if(empty($cart))
        <div class="empty-state">
            <h3>Your cart is empty 🛒</h3>
            <p>Start adding delicious meals to your basket.</p>
        </div>
    @else

        @php
            $grandTotal = array_sum(array_column($cart, 'total'));
        @endphp

        @foreach($cart as $index => $item)

            @php
                $product = \App\Models\Product::find($item['product_id']);
            @endphp

            <div class="cart-item">

                <div class="cart-image">
                    @if($product && $product->image_url)
                        <img src="{{ asset('storage/' . $product->image_url) }}">
                    @else
                        <img src="https://via.placeholder.com/200x200?text=Dish">
                    @endif
                </div>

                <div class="cart-info" style="flex:1;">
                    <h2>{{ $item['name'] }}</h2>
                    <div class="cart-meta">Portion: {{ $item['portion'] }}</div>
                    <div class="cart-meta">Quantity: {{ $item['quantity'] }}</div>
                    <div class="cart-price">
                        {{ $item['total'] }} EGP
                    </div>
                </div>

                <form method="POST" action="{{ route('cart.remove', $index) }}">
                    @csrf
                    <button class="remove-btn">Remove</button>
                </form>

            </div>

        @endforeach

        <div class="summary-box">
            <div class="summary-total">
                Total: {{ $grandTotal }} EGP
            </div>

            <form method="POST" action="{{ route('cart.checkout') }}">
                @csrf
                <button class="checkout-btn">
                    Place Order
                </button>
            </form>
        </div>

    @endif

</div>

@endsection
