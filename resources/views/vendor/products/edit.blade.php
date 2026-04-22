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

.form-wrapper {
    max-width:750px;
    margin:40px auto;
    background:white;
    padding:40px;
    border-radius:var(--radius);
    box-shadow:0 15px 35px rgba(0,0,0,0.06);
}

.page-title {
    font-size:2rem;
    font-weight:700;
    margin-bottom:25px;
}

.alert-error {
    background:#fee2e2;
    color:#7f1d1d;
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:0.9rem;
}

.form-group {
    margin-bottom:20px;
}

label {
    font-weight:600;
    font-size:0.9rem;
    display:block;
    margin-bottom:6px;
}

input[type="text"],
input[type="number"],
textarea {
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:0.9rem;
    transition:0.3s;
}

input:focus,
textarea:focus {
    outline:none;
    border-color:var(--primary);
}

textarea {
    min-height:100px;
    resize:vertical;
}

.current-image {
    margin-top:10px;
}

.current-image img {
    width:150px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.btn-submit {
    width:100%;
    padding:14px;
    border-radius:30px;
    border:none;
    background:var(--primary);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.btn-submit:hover {
    background:var(--primary-dark);
}
</style>

<div class="form-wrapper">

    <h1 class="page-title">Edit Product</h1>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('vendor.products.update', $product) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Product Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $product->name) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">
{{ old('description', $product->description) }}
            </textarea>
        </div>

        <div class="form-group">
            <label>Current Image</label>

            <div class="current-image">
                @if($product->image_url)
                    <img src="{{ asset('storage/' . $product->image_url) }}">
                @else
                    <p style="color:var(--text-gray);">No image uploaded.</p>
                @endif
            </div>
        </div>

        <div class="form-group">
            <label>Change Image (optional)</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-group">
            <label>Base Price (EGP)</label>
            <input type="number"
                   step="0.01"
                   name="base_price"
                   value="{{ old('base_price', $product->base_price) }}"
                   required>
        </div>

        <button type="submit" class="btn-submit">
            Update Product
        </button>

    </form>

</div>

@endsection