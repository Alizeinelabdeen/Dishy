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

/* HEADER SECTION */
.menu-header {
    text-align:center;
    padding:70px 20px 40px;
}

.menu-header h1 {
    font-size:2.7rem;
    margin-bottom:10px;
}

.menu-header p {
    color:var(--text-gray);
}

/* WRAPPER */
.menu-wrapper {
    max-width:1200px;
    margin:auto;
    padding:20px 20px 80px;
}

/* GRID */
.grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:40px;
}

/* CARD */
.card {
    background:white;
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s ease;
    display:flex;
    flex-direction:column;
}

.card:hover {
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

/* IMAGE */
.card img {
    width:100%;
    height:220px;
    object-fit:cover;
}

/* BODY */
.card-body {
    padding:25px;
    display:flex;
    flex-direction:column;
}

.card-title {
    font-size:1.3rem;
    margin-bottom:8px;
}

.card-desc {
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

/* INPUTS */
select, input[type="number"] {
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
    margin-bottom:12px;
    font-size:0.9rem;
}

select:focus, input:focus {
    outline:none;
    border-color:var(--primary);
}

/* BUTTON */
button {
    background:var(--primary);
    color:white;
    border:none;
    padding:12px;
    border-radius:30px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover {
    background:#ea580c;
}
</style>
@endsection

@section('content')

<div class="menu-header">
    <h1>Our Menu</h1>
    <p>Fresh homemade Egyptian meals prepared daily.</p>
</div>

<div class="menu-wrapper">

    <div class="grid">
        @foreach($products as $product)
        <div class="card">

            @if($product->image_url)
                <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}">
            @else
                <img src="https://via.placeholder.com/400x300?text=Dish">
            @endif

            <div class="card-body">
                <div class="card-title">{{ $product->name }}</div>
                <div class="card-desc">{{ $product->description }}</div>
                <div class="price">{{ $product->base_price }} EGP</div>

                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                    @csrf

                    <select name="portion_name" required>
                        <option value="Small">Small ({{ $product->base_price }} EGP)</option>
                        <option value="Medium">Medium ({{ $product->base_price + 10 }} EGP)</option>
                        <option value="Large">Large ({{ $product->base_price + 20 }} EGP)</option>
                    </select>

                    <!-- 🔥 MAX QUANTITY SET TO 10 -->
                    <input type="number"
                           name="quantity"
                           min="1"
                           max="10"
                           value="1"
                           required>

                    <button type="submit">Add to Cart</button>
                </form>

            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection