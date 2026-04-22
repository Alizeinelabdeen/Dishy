@extends('vendor.layout')

@section('content')

<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --gray:#f3f4f6;
    --text-gray:#6b7280;
    --radius:14px;
}

body {
    background: var(--gray);
}

.section-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.section-title {
    font-size:2rem;
    font-weight:700;
}

.btn-add {
    background:var(--primary);
    color:white;
    padding:10px 20px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-add:hover {
    background:var(--primary-dark);
}

/* GRID */
.grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:25px;
}

/* CARD */
.card {
    background:white;
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    transition:0.3s;
    display:flex;
    flex-direction:column;
}

.card:hover {
    transform:translateY(-5px);
}

.card img {
    width:100%;
    height:200px;
    object-fit:cover;
}

.card-body {
    padding:20px;
    flex:1;
    display:flex;
    flex-direction:column;
}

.product-name {
    font-weight:700;
    margin-bottom:6px;
}

.product-desc {
    font-size:0.85rem;
    color:var(--text-gray);
    margin-bottom:12px;
}

.price {
    font-weight:700;
    color:var(--primary);
    margin-bottom:12px;
}

/* STATUS BADGE */
.status {
    display:inline-block;
    padding:5px 12px;
    border-radius:20px;
    font-size:0.7rem;
    font-weight:600;
    text-transform:uppercase;
    margin-bottom:15px;
}

.status.approved {
    background:#bbf7d0;
    color:#166534;
}

.status.pending {
    background:#fde68a;
    color:#92400e;
}

.status.rejected {
    background:#fecaca;
    color:#7f1d1d;
}

/* ACTION BUTTONS */
.actions {
    margin-top:auto;
    display:flex;
    gap:10px;
}

.btn-edit {
    flex:1;
    padding:8px;
    border-radius:8px;
    background:#f3f4f6;
    text-align:center;
    text-decoration:none;
    font-size:0.85rem;
    font-weight:600;
    color:black;
}

.btn-delete {
    flex:1;
    padding:8px;
    border-radius:8px;
    background:#fee2e2;
    border:none;
    font-size:0.85rem;
    font-weight:600;
    cursor:pointer;
}

/* EMPTY */
.empty {
    text-align:center;
    padding:60px;
    color:var(--text-gray);
}
</style>

<div class="section-header">
    <h1 class="section-title">My Menu</h1>

    <a href="{{ route('vendor.products.create') }}" class="btn-add">
        + Add Product
    </a>
</div>

@if($products->isEmpty())

    <div class="empty">
        <h3>No products yet 🍽</h3>
        <p>Start by adding your first dish.</p>
    </div>

@else

<div class="grid">

@foreach($products as $product)

    <div class="card">

        @if($product->image_url)
            <img src="{{ asset('storage/' . $product->image_url) }}">
        @else
            <img src="https://via.placeholder.com/400x300?text=Dish">
        @endif

        <div class="card-body">

            <div class="product-name">
                {{ $product->name }}
            </div>

            <div class="product-desc">
                {{ $product->description }}
            </div>

            <div class="price">
                {{ number_format($product->base_price,2) }} EGP
            </div>

            <span class="status {{ $product->status }}">
                {{ ucfirst($product->status) }}
            </span>

            <div class="actions">

                <a href="{{ route('vendor.products.edit', $product->id) }}"
                   class="btn-edit">
                   Edit
                </a>

                <form method="POST"
                      action="{{ route('vendor.products.destroy', $product->id) }}"
                      style="flex:1;">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn-delete"
                            onclick="return confirm('Delete this product?')">
                        Delete
                    </button>
                </form>

            </div>

        </div>
    </div>

@endforeach

</div>

@endif

@endsection