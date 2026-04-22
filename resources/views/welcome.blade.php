<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dishy - Homemade Egyptian Food</title>

<style>
:root {
    --primary: #f97316; /* orange */
    --dark: #111;
    --gray: #f5f5f5;
    --text-gray: #666;
    --radius: 14px;
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: white;
    color: var(--dark);
}

/* NAVBAR */
header {
    position: sticky;
    top:0;
    background:white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    z-index:1000;
}

.nav-wrapper {
    max-width:1200px;
    margin:auto;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo {
    font-size:1.8rem;
    font-weight:bold;
}

nav ul {
    list-style:none;
    display:flex;
    gap:25px;
}

nav a {
    text-decoration:none;
    color:var(--dark);
    font-weight:500;
    transition:0.3s;
}

nav a:hover {
    color:var(--primary);
}

/* HERO */
.hero {
    height:70vh;
    background:url('https://images.unsplash.com/photo-1504674900247-0877df9cc836') center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    position:relative;
    color:white;
}

.hero::before {
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.6);
}

.hero-content {
    position:relative;
    max-width:700px;
    padding:20px;
}

.hero h1 {
    font-size:3rem;
    margin-bottom:20px;
}

.hero p {
    font-size:1.2rem;
    margin-bottom:30px;
    color:#eee;
}

.btn-main {
    padding:14px 30px;
    background:var(--primary);
    color:white;
    border:none;
    border-radius:30px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.btn-main:hover {
    background:#ea580c;
}

/* SECTION */
.section {
    max-width:1200px;
    margin:auto;
    padding:80px 20px;
}

.section-title {
    text-align:center;
    font-size:2.2rem;
    margin-bottom:40px;
}

/* CARDS */
.dish-grid {
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap:30px;
}

.dish-card {
    background:white;
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.dish-card:hover {
    transform:translateY(-6px);
    box-shadow:0 10px 30px rgba(0,0,0,0.12);
}

.dish-img {
    width:100%;
    height:200px;
    object-fit:cover;
}

.dish-body {
    padding:20px;
}

.dish-body h4 {
    margin-bottom:10px;
}

.price {
    color:var(--primary);
    font-weight:bold;
    margin-bottom:15px;
}

/* FOOTER */
footer {
    background:var(--dark);
    color:white;
    text-align:center;
    padding:40px 20px;
}

footer a {
    color:white;
    margin:0 10px;
    text-decoration:none;
    opacity:0.8;
}

footer a:hover {
    opacity:1;
}
</style>
</head>

<body>

<header>
    <div class="nav-wrapper">
        <div class="logo">Dishy.</div>
        <nav>
            <ul>
                <li><a href="/kitchens">Kitchens</a></li>
                <li><a href="/products">Menu</a></li>
                <li><a href="{{ route('track.index') }}">Track</a></li>
                <li><a href="{{ route('cart.index') }}">Cart</a></li>
                @auth
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button style="background:none;border:none;cursor:pointer;color:inherit;">Logout</button>
                    </form>
                </li>
                @else
                <li><a href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Order Homemade Egyptian Food</h1>
        <p>Fresh. Authentic. Delivered straight to your doorstep.</p>
        <a href="/kitchens" class="btn-main">Browse Kitchens</a>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Featured Dishes</h2>
    <div class="dish-grid">
        @forelse($featuredProducts as $product)
            <div class="dish-card">
                @if($product->image_url)
                    <img src="{{ asset('storage/' . $product->image_url) }}"
                         class="dish-img"
                         alt="{{ $product->name }}">
                @endif
                <div class="dish-body">
                    <h4>{{ $product->name }}</h4>
                    <div class="price">From {{ $product->base_price }} EGP</div>
                    <a href="/products/{{ $product->id }}" class="btn-main">View Dish</a>
                </div>
            </div>
        @empty
            <p>No featured dishes available.</p>
        @endforelse
    </div>
</section>

<footer>
    <h3>Dishy.</h3>
    <p>Homemade Egyptian food, prepared with love.</p>
    <div>
        <a href="/kitchens">Kitchens</a>
        <a href="/products">Menu</a>
        <a href="/track">Track</a>
        <a href="/cart">Cart</a>
    </div>
    <p style="margin-top:20px;font-size:0.8rem;">© {{ date('Y') }} Dishy. All rights reserved.</p>
</footer>

</body>
</html>
