@extends('layouts.app')
@section('title', 'Order Receipt')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --success:#22c55e;
    --gray:#f7f7f7;
    --text-gray:#666;
    --radius:18px;
}

body {
    background:var(--gray);
}

/* WRAPPER */
.receipt-wrapper {
    max-width:800px;
    margin:70px auto;
    padding:0 20px;
}

/* HEADER */
.receipt-header {
    text-align:center;
    margin-bottom:30px;
}

.receipt-header h1 {
    font-size:2.5rem;
    margin-bottom:8px;
}

.receipt-header p {
    color:var(--text-gray);
}

/* CARD */
.receipt-card {
    background:white;
    border-radius:var(--radius);
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
    padding:35px;
}

/* ORDER INFO */
.order-info {
    margin-bottom:25px;
}

.order-info h2 {
    font-size:1.4rem;
    margin-bottom:8px;
}

.status-badge {
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    font-size:0.85rem;
    background:var(--primary);
    color:white;
    margin-top:6px;
}

/* DIVIDER */
.divider {
    height:1px;
    background:#eee;
    margin:25px 0;
}

/* ITEMS */
.item-row {
    padding:12px 0;
    border-bottom:1px solid #f1f1f1;
}

.item-row:last-child {
    border-bottom:none;
}

.item-title {
    font-weight:bold;
}

.item-meta {
    font-size:0.9rem;
    color:var(--text-gray);
    margin-top:4px;
}

/* TOTAL */
.total-section {
    margin-top:20px;
    text-align:right;
}

.total-amount {
    font-size:1.5rem;
    font-weight:bold;
    color:var(--primary);
}

/* BUTTONS */
.action-buttons {
    margin-top:30px;
    display:flex;
    gap:15px;
}

.btn-outline {
    flex:1;
    padding:14px;
    border:2px solid var(--primary);
    color:var(--primary);
    border-radius:30px;
    text-align:center;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-outline:hover {
    background:var(--primary);
    color:white;
}

.btn-primary {
    flex:1;
    padding:14px;
    background:var(--primary);
    color:white;
    border-radius:30px;
    text-align:center;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-primary:hover {
    background:var(--primary-dark);
}
</style>
@endsection

@section('content')

<div class="receipt-wrapper">

    <div class="receipt-header">
        <h1>Order Confirmation 🎉</h1>
        <p>Thank you for ordering with Dishy!</p>
    </div>

    <div class="receipt-card">

        <div class="order-info">
            <h2>Order #{{ $order->id }}</h2>
            <div class="status-badge">
                {{ ucfirst($order->status) }}
            </div>
            <div class="item-meta" style="margin-top:8px;">
                {{ $order->created_at->format('Y-m-d h:i A') }}
            </div>
        </div>

        <div class="divider"></div>

        <h3 style="margin-bottom:15px;">Items Ordered</h3>

        @foreach($order->items as $item)
            <div class="item-row">
                <div class="item-title">
                    {{ $item->product->name ?? 'Product deleted' }}
                </div>

                <div class="item-meta">
                    Portion: {{ $item->portion_name }} |
                    Qty: {{ $item->quantity }} |
                    {{ number_format($item->portion_price, 2) }} EGP each
                </div>

                <div style="margin-top:5px; font-weight:bold;">
                    Subtotal:
                    {{ number_format($item->price, 2) }} EGP
                </div>
            </div>
        @endforeach

        <div class="divider"></div>

        <div class="total-section">
            <div>Total Amount</div>
            <div class="total-amount">
                {{ number_format($order->total_amount, 2) }} EGP
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('order.my') }}" class="btn-outline">
                Back to My Orders
            </a>

            <a href="{{ route('track.index') }}" class="btn-primary">
                Track This Order
            </a>
        </div>

    </div>

</div>

@endsection
