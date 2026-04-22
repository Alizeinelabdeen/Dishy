@extends('vendor.layout')

@section('content')

<style>
    :root {
        --primary:#f97316;
        --primary-dark:#ea580c;
        --gray:#f3f4f6;
        --card:#ffffff;
        --text-gray:#6b7280;
        --radius:14px;
    }

    body {
        background: var(--gray);
    }

    .section-title {
        font-size: 2.2rem;
        margin-bottom: 30px;
        font-weight: 700;
    }

    /* ===== ORDER ROW CARD ===== */

    .order-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 22px 25px;
        margin-bottom: 18px;
        background: white;
        border-radius: var(--radius);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        cursor: pointer;
        transition: 0.3s;
    }

    .order-row:hover {
        transform: translateY(-4px);
    }

    .order-left {
        display:flex;
        flex-direction:column;
        gap:6px;
    }

    .order-id {
        font-weight:700;
        font-size:1.05rem;
    }

    .order-time {
        font-size:0.8rem;
        color:var(--text-gray);
    }

    /* ===== STATUS BADGES ===== */

    .status {
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status.new {
        background: #e5e7eb;
    }

    .status.preparing {
        background: #fde68a;
        color: #92400e;
    }

    .status.ready {
        background: #bbf7d0;
        color: #166534;
    }

    .status.pending {
        background: #fecaca;
        color: #7f1d1d;
    }

    /* ===== MODAL ===== */

    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .modal-box {
        background: white;
        width: 480px;
        padding: 30px;
        border-radius: var(--radius);
        position: relative;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        animation: fadeIn 0.25s ease;
    }

    @keyframes fadeIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .close {
        position: absolute;
        right: 18px;
        top: 15px;
        font-size: 22px;
        cursor: pointer;
    }

    .modal-box h3 {
        margin-bottom: 10px;
    }

    .modal-meta {
        font-size: 0.85rem;
        color: var(--text-gray);
        margin-bottom: 6px;
    }

    .items-box {
        background: #f9fafb;
        padding: 15px;
        border-radius: 10px;
        margin: 18px 0;
    }

    .items-box p {
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .total {
        font-weight: 700;
        margin-bottom: 15px;
    }

    /* ===== BUTTONS ===== */

    .btn-primary {
        width: 100%;
        padding: 12px;
        border-radius: 30px;
        border: none;
        background: var(--primary);
        color: white;
        font-weight: 600;
        cursor: pointer;
        margin-bottom: 10px;
        transition:0.3s;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-outline {
        width: 100%;
        padding: 12px;
        border-radius: 30px;
        border: 1px solid #ddd;
        background: white;
        font-weight: 600;
        cursor: pointer;
        transition:0.3s;
    }

    .btn-outline:hover {
        border-color: var(--primary);
        color: var(--primary);
    }
</style>

<h1 class="section-title">Active Orders</h1>

@foreach($orders as $order)

    <div class="order-row" onclick="openOrder({{ $order->id }})">
        
        <div class="order-left">
            <div class="order-id">Order #{{ $order->id }}</div>
            <div class="order-time">
                {{ $order->created_at->diffForHumans() }}
            </div>
        </div>

        <span class="status {{ $order->status ?? 'new' }}">
            {{ ucfirst($order->status ?? 'new') }}
        </span>
    </div>

    <!-- MODAL -->
    <div class="modal" id="orderModal{{ $order->id }}">
        <div class="modal-box">

            <span class="close" onclick="closeOrder({{ $order->id }})">&times;</span>

            <h3>Order #{{ $order->id }}</h3>

            <p class="modal-meta">
                Customer: {{ $order->customer->name ?? 'Customer' }}
            </p>

            <p class="modal-meta">
                Status: {{ ucfirst($order->status ?? 'new') }}
            </p>

            <p class="modal-meta">
                {{ $order->created_at->format('d M Y - h:i A') }}
            </p>

            <div class="items-box">
                @foreach($order->items as $item)
                    <p>
                        {{ $item->quantity }} × {{ $item->product->name }}
                        ({{ $item->portion_name }})
                    </p>
                @endforeach
            </div>

            <div class="total">
                Total: {{ $order->total_price }} EGP
            </div>

            <form method="POST" action="{{ route('vendor.orders.accept', $order->id) }}">
                @csrf
                <button class="btn-primary" type="submit">
                    Accept & Cook
                </button>
            </form>

            <form method="POST" action="{{ route('vendor.orders.ready', $order->id) }}">
                @csrf
                <button class="btn-outline" type="submit">
                    Mark as Ready
                </button>
            </form>

        </div>
    </div>

@endforeach

<script>
function openOrder(id) {
    document.getElementById('orderModal' + id).style.display = 'flex';
}

function closeOrder(id) {
    document.getElementById('orderModal' + id).style.display = 'none';
}
</script>

@endsection