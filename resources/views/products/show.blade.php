@extends('layouts.app')

@section('title', $product->name)

@section('styles')
<style>
:root {
    --black: #000;
    --white: #fff;
    --gray-medium: #ccc;
    --font-serif: 'Georgia', serif;
    --font-sans: 'Helvetica Neue', Arial, sans-serif;
}

/* PAGE */
.product-container {
    max-width:1000px;
    margin:50px auto;
    padding:0 20px;
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap:40px;
}

.image-box img {
    width:100%;
    height:350px;
    object-fit:contain;
    background:#f9f9f9;
    border:1px solid var(--gray-medium);
}

.details h1 {
    font-family: var(--font-serif);
    font-size:2.2rem;
    margin-bottom:15px;
}

.details p {
    color:#555;
    margin-bottom:20px;
}

.price {
    font-size:1.4rem;
    font-weight:bold;
    margin-bottom:20px;
}

select, input[type="number"] {
    width:100%;
    padding:10px;
    border:1px solid black;
    margin-bottom:15px;
}

/* 🔥 LIMIT TO 10 */
input[type="number"] {
    max:10;
}

button {
    width:100%;
    background:black;
    color:white;
    border:1px solid black;
    padding:12px;
    cursor:pointer;
    font-weight:bold;
    text-transform:uppercase;
    transition:0.2s;
}

button:hover {
    background:white;
    color:black;
}

@media(max-width:768px) {
    .product-container {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@section('content')

<div class="product-container">

    <div class="image-box">
        @if($product->image_url)
            <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}">
        @else
            <img src="https://via.placeholder.com/400x300?text=Dish">
        @endif
    </div>

    <div class="details">
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <div class="price">{{ $product->base_price }} EGP</div>

        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf

            <select name="portion_name" required>
                <option value="Small">Small ({{ $product->base_price }} EGP)</option>
                <option value="Medium">Medium ({{ $product->base_price + 10 }} EGP)</option>
                <option value="Large">Large ({{ $product->base_price + 20 }} EGP)</option>
            </select>

            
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

@endsection