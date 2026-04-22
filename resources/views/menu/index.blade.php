@extends('layouts.app')

@section('title', 'Menu')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --dark:#111;
    --gray:#f7f7f7;
    --text-gray:#666;
    --radius:18px;
}

body {
    background:var(--gray);
}

/* HEADER */
.menu-header {
    text-align:center;
    padding:70px 20px 40px;
}

.menu-header h1 {
    font-size:2.8rem;
    margin-bottom:10px;
}

.menu-header p {
    color:var(--text-gray);
}

/* GRID */
.menu-wrapper {
    max-width:1200px;
    margin:auto;
    padding:20px 20px 80px;
}

.product-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));
    gap:40px;
}

/* CARD */
.product-card {
    background:white;
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s ease;
    display:flex;
    flex-direction:column;
}

.product-card:hover {
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

/* IMAGE */
.product-img {
    width:100%;
    height:220px;
    object-fit:cover;
}

/* BODY */
.product-body {
    padding:25px;
    display:flex;
    flex-direction:column;
    flex:1;
}

.product-body h3 {
    font-size:1.3rem;
    margin-bottom:8px;
}

.product-desc {
    font-size:0.9rem;
    color:var(--text-gray);
    margin-bottom:15px;
}

.price {
    font-weight:bold;
    font-size:1.1rem;
    color:var(--primary);
    margin-bottom:15px;
}

/* SELECT + INPUT */
.product-body select,
.product-body input {
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
    margin-bottom:12px;
    font-size:0.9rem;
    transition:0.2s;
}

.product-body select:focus,
.product-body input:focus {
    border-color:var(--primary);
    outline:none;
}

/* BUTTON */
.add-btn {
    background:var(--primary);
    color:white;
    padding:12px;
    border:none;
    border-radius:30px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.add-btn:hover {
    background:#ea580c;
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

<div class="menu-header">
    <h1>Our Menu</h1>
    <p>Fresh homemade Egyptian meals prepared daily.</p>
</div>

<div class="menu-wrapper">
    <div class="product-grid">

        @forelse($products as $product)
        <div class="product-card">

            @if($product->image_url)
                <img src="{{ asset('storage/' . $product->image_url) }}"
                     class="product-img"
                     alt="{{ $product->name }}">
            @else
                <img src="https://via.placeholder.com/400x300?text=Dish"
                     class="product-img"
                     alt="Dish">
            @endif

            <div class="product-body">

                <h3>{{ $product->name }}</h3>

                <div class="product-desc">
                    {{ $product->description }}
                </div>

                <div class="price">
                    {{ $product->base_price }} EGP
                </div>

                {{-- Example Form --}}
                <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <select name="size">
                        <option value="small">
                            Small ({{ $product->base_price }} EGP)
                        </option>
                    </select>

                    <input type="number" name="quantity" value="1" min="1">

                    <button type="submit" class="add-btn">
                        Add to Cart
                    </button>
                </form>

            </div>
        </div>
        @empty
            <div class="empty-state">
                <h3>No dishes available 🍽</h3>
                <p>Please check back later.</p>
            </div>
        @endforelse

    </div>
</div>

@endsection
