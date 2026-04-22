@extends('layouts.app')
@section('title', 'Track Order')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --success:#22c55e;
    --danger:#ef4444;
    --gray:#f7f7f7;
    --text-gray:#666;
    --radius:18px;
}

body {
    background:var(--gray);
}

/* WRAPPER */
.track-wrapper {
    max-width:700px;
    margin:70px auto;
    padding:0 20px;
}

/* HEADER */
.track-header {
    text-align:center;
    margin-bottom:30px;
}

.track-header h1 {
    font-size:2.5rem;
    margin-bottom:8px;
}

.track-header p {
    color:var(--text-gray);
}

/* SEARCH CARD */
.search-card {
    background:white;
    padding:30px;
    border-radius:var(--radius);
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    margin-bottom:30px;
    text-align:center;
}

.search-input {
    width:65%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:1rem;
    transition:0.2s;
}

.search-input:focus {
    outline:none;
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(249,115,22,0.15);
}

.search-btn {
    padding:12px 22px;
    background:var(--primary);
    color:white;
    border:none;
    border-radius:8px;
    font-size:1rem;
    cursor:pointer;
    transition:0.3s;
    margin-left:10px;
}

.search-btn:hover {
    background:var(--primary-dark);
}

/* RESULT CARD */
.result-card {
    background:white;
    padding:30px;
    border-radius:var(--radius);
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

/* STATUS BADGE */
.status-badge {
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    font-size:0.85rem;
    background:var(--primary);
    color:white;
    margin-bottom:10px;
}

/* ERROR */
.error-msg {
    text-align:center;
    color:var(--danger);
    font-weight:bold;
}

/* RECEIPT BUTTON */
.receipt-btn {
    display:block;
    margin-top:20px;
    background:var(--success);
    color:white;
    padding:12px;
    text-align:center;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.receipt-btn:hover {
    background:#16a34a;
}
</style>
@endsection

@section('content')

<div class="track-wrapper">

    <div class="track-header">
        <h1>Track Your Order</h1>
        <p>Enter your order ID to check its status.</p>
    </div>

    <div class="search-card">
        <form method="POST" action="{{ route('track.search') }}">
            @csrf

            <input
                type="text"
                name="order_id"
                placeholder="Enter Order ID"
                class="search-input"
                required
            >

            <button class="search-btn">
                Track
            </button>
        </form>
    </div>

    @if($order)
        <div class="result-card">

            <h2>Order #{{ $order->id }}</h2>

            <div class="status-badge">
                {{ ucfirst($order->status) }}
            </div>

            <p><strong>Total:</strong> {{ $order->total_amount }} EGP</p>
            <p><strong>Placed On:</strong>
                {{ $order->created_at->format('Y-m-d h:i A') }}
            </p>

            <a href="{{ route('order.receipt', $order->id) }}"
               class="receipt-btn">
                View Receipt
            </a>

        </div>

    @elseif($searched)
        <div class="error-msg">
            ❌ No order found with that ID.
        </div>
    @endif

</div>

@endsection
