@extends('layouts.app')

@section('title', 'Kitchens')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --dark:#111;
    --gray:#f7f7f7;
    --text-gray:#666;
    --radius:16px;
}

/* PAGE BACKGROUND */
body {
    background:var(--gray);
}

/* HERO SECTION */
.kitchen-hero {
    text-align:center;
    padding:70px 20px 40px;
}

.kitchen-hero h1 {
    font-size:2.8rem;
    margin-bottom:10px;
}

.kitchen-hero p {
    color:var(--text-gray);
    font-size:1rem;
}

/* GRID WRAPPER */
.kitchen-wrapper {
    max-width:1200px;
    margin:auto;
    padding:20px 20px 80px;
}

/* GRID */
.grid {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));
    gap:35px;
}

/* CARD */
.card {
    background:white;
    border-radius:var(--radius);
    padding:40px 25px;
    text-align:center;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.3s ease;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.card:hover {
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* AVATAR */
.avatar {
    font-size:70px;
    margin-bottom:20px;
}

/* TEXT */
.card h3 {
    font-size:1.3rem;
    margin-bottom:10px;
}

.card p {
    color:var(--text-gray);
    font-size:0.95rem;
    margin-bottom:25px;
    min-height:50px;
}

/* BUTTON */
.card a {
    background:var(--primary);
    color:white;
    text-decoration:none;
    padding:12px 25px;
    border-radius:30px;
    font-weight:600;
    transition:0.3s;
    display:inline-block;
}

.card a:hover {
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

<div class="kitchen-hero">
    <h1>Choose Your Kitchen</h1>
    <p>Discover homemade Egyptian meals prepared with love.</p>
</div>

<div class="kitchen-wrapper">
    <div class="grid">
        @forelse($vendors as $vendor)
            <div class="card">
                <div>
                    <div class="avatar">👩‍🍳</div>
                    <h3>{{ $vendor->kitchen_name }}</h3>
                    <p>{{ $vendor->description }}</p>
                </div>

                <a href="{{ route('kitchens.show', $vendor->id) }}">
                    View Menu
                </a>
            </div>
        @empty
            <div class="empty-state">
                <h3>No kitchens available right now 🍽</h3>
                <p>Please check back later.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection
