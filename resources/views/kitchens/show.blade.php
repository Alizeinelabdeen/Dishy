@extends('layouts.app')

@section('title', $vendor->kitchen_name)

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

/* HERO */
.vendor-hero {
    text-align:center;
    padding:70px 20px 40px;
}

.vendor-hero h1 {
    font-size:2.6rem;
    margin-bottom:10px;
}

.vendor-hero p {
    color:var(--text-gray);
}

/* GRID WRAPPER */
.vendor-wrapper {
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
    flex:1;
}

.card-body h3 {
    margin-bottom:8px;
}

.card-body p {
    font-size:0.9rem;
    color:var(--text-gray);
    margin-bottom:15px;
}

.price {
    font-weight:bold;
    color:var(--primary);
    margin-bottom:20px;
}

/* BUTTON */
.card-body button {
    background:var(--primary);
    color:white;
    border:none;
    padding:12px;
    border-radius:30px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.card-body button:hover {
    background:#ea580c;
}

/* BACK LINK */
.back-link {
    display:inline-block;
    margin-bottom:20px;
    text-decoration:none;
    color:var(--primary);
    font-weight:600;
}
</style>
@endsection

@section('content')

<div class="vendor-hero">
    <h1>{{ $vendor->kitchen_name }}</h1>
    <p>{{ $vendor->description }}</p>
</div>

<div class="vendor-wrapper">

    <a href="{{ route('kitchens.index') }}" class="back-link">
        ← Back to Kitchens
    </a>

    <div class="grid">
        @foreach($products as $product)
            <div class="card">

                @if($product->image_url)
                    <img src="{{ asset('storage/' . $product->image_url) }}">
                @else
                    <img src="https://via.placeholder.com/400x300?text=Dish">
                @endif

                <div class="card-body">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <div class="price">
                        {{ $product->base_price }} EGP
                    </div>

                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                        @csrf
                        <input type="hidden" name="portion_name" value="Regular">
                        <input type="hidden" name="portion_price" value="{{ $product->base_price }}">
                        <input type="hidden" name="quantity" value="1">

                        <button type="submit">
                            Add to Cart
                        </button>
                    </form>

                </div>
            </div>
        @endforeach
    </div>

</div>

@endsection
