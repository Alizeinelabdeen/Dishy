@extends('layouts.app')

@section('title', 'My Orders')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --success:#22c55e;
    --warning:#f59e0b;
    --danger:#ef4444;
    --gray:#f7f7f7;
    --text-gray:#666;
    --radius:18px;
}

body {
    background:var(--gray);
}

/* WRAPPER */
.orders-wrapper {
    max-width:1000px;
    margin:70px auto;
    padding:0 20px;
}

/* TITLE */
.orders-title {
    font-size:2.5rem;
    margin-bottom:30px;
}

/* CARD */
.order-card {
    background:white;
    border-radius:var(--radius);
    box-shadow:0 12px 35px rgba(0,0,0,0.08);
    padding:25px;
    margin-bottom:20px;
    transition:0.3s;
}

.order-card:hover {
    transform:translateY(-4px);
    box-shadow:0 18px 45px rgba(0,0,0,0.12);
}

/* HEADER ROW */
.order-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

.order-id {
    font-weight:bold;
    font-size:1.1rem;
}

/* STATUS BADGE */
.status-badge {
    padding:6px 14px;
    border-radius:20px;
    font-size:0.8rem;
    color:white;
}

.status-pending { background:var(--warning); }
.status-paid { background:var(--primary); }
.status-completed { background:var(--success); }
.status-cancelled { background:var(--danger); }

/* INFO */
.order-meta {
    color:var(--text-gray);
    font-size:0.9rem;
    margin-bottom:6px;
}

/* ACTION BUTTONS */
.order-actions {
    margin-top:15px;
}

.btn-outline {
    display:inline-block;
    padding:10px 16px;
    border:2px solid var(--primary);
    color:var(--primary);
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    margin-right:10px;
    transition:0.3s;
}

.btn-outline:hover {
    background:var(--primary);
    color:white;
}

.btn-primary {
    display:inline-block;
    padding:10px 16px;
    background:var(--primary);
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-primary:hover {
    background:var(--primary-dark);
}

/* EMPTY */
.empty-state {
    text-align:center;
    padding:80px 20px;
    color:var(--text-gray);
}
</style>
@endsection

@section('content')

<div class="orders-wrapper">

    <div class="orders-title">My Orders</div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <h3>You haven’t placed any orders yet 🛒</h3>
            <p>Start exploring kitchens and order your favorite meals.</p>
        </div>
    @else

        @foreach($orders as $order)

            @php
                $statusClass = 'status-pending';

                if($order->status === 'paid') $statusClass = 'status-paid';
                if($order->status === 'completed') $statusClass = 'status-completed';
                if($order->status === 'cancelled') $statusClass = 'status-cancelled';
            @endphp

            <div class="order-card">

                <div class="order-header">
                    <div class="order-id">
                        Order #{{ $order->id }}
                    </div>

                    <div class="status-badge {{ $statusClass }}">
                        {{ ucfirst($order->status) }}
                    </div>
                </div>

                <div class="order-meta">
                    Total:
                    <strong>
                        {{ number_format($order->total_amount, 2) }} EGP
                    </strong>
                </div>

                <div class="order-meta">
                    Placed:
                    {{ $order->created_at->diffForHumans() }}
                </div>

                <div class="order-actions">
                    <a href="{{ route('order.receipt', $order->id) }}"
                       class="btn-outline">
                        View Receipt
                    </a>

                    <a href="{{ route('track.index') }}"
                       class="btn-primary">
                        Track Order
                    </a>
                </div>

            </div>

        @endforeach

    @endif

</div>

@endsection
