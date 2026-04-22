<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dishy - Vendor Dashboard</title>

<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --gray:#f3f4f6;
    --card:#ffffff;
    --text-gray:#6b7280;
    --radius:14px;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Helvetica Neue', Arial, sans-serif;
    background:var(--gray);
}

/* ================= NAVBAR ================= */

header{
    background:white;
    border-bottom:1px solid #e5e7eb;
    padding:18px 0;
}

.nav-wrapper{
    max-width:1200px;
    margin:auto;
    padding:0 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:1.8rem;
    font-weight:800;
}

nav ul{
    display:flex;
    gap:28px;
    list-style:none;
}

nav a{
    text-decoration:none;
    font-size:0.9rem;
    font-weight:500;
    color:#111;
}

nav a:hover{
    color:var(--primary);
}

/* ================= MAIN ================= */

.container{
    max-width:1200px;
    margin:50px auto;
    padding:0 20px 80px;
}

.page-title{
    font-size:2.4rem;
    margin-bottom:5px;
}

.subtitle{
    color:var(--text-gray);
    margin-bottom:35px;
}

/* ================= STATS ================= */

.stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
    margin-bottom:40px;
}

.stat-card{
    background:white;
    padding:35px;
    border-radius:var(--radius);
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-number{
    font-size:2rem;
    font-weight:700;
    color:var(--primary);
}

.stat-label{
    font-size:0.85rem;
    color:var(--text-gray);
    margin-top:6px;
    letter-spacing:1px;
}

/* ================= QUICK ACTIONS ================= */

.dashboard-actions{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:50px;
}

.action-card{
    background:white;
    padding:30px;
    border-radius:var(--radius);
    text-align:center;
    text-decoration:none;
    font-weight:600;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    transition:0.3s;
    color:#111;
}

.action-card:hover{
    background:var(--primary);
    color:white;
}

/* ================= RECENT ORDERS ================= */

.orders-section{
    background:white;
    padding:30px;
    border-radius:var(--radius);
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.orders-section h3{
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    text-align:left;
    padding:12px;
    font-size:0.9rem;
}

th{
    color:var(--text-gray);
    border-bottom:1px solid #eee;
}

tr:not(:last-child){
    border-bottom:1px solid #f3f3f3;
}

/* RESPONSIVE */

@media(max-width:900px){
    .stats,
    .dashboard-actions{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<header>
    <div class="nav-wrapper">
        <div class="logo">Dishy.</div>
        <nav>
            <ul>
                <li><a href="{{ route('vendor.dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('vendor.orders.index') }}">Orders</a></li>
                <li><a href="{{ route('vendor.products.index') }}">My Menu</a></li>
                <li><a href="{{ route('vendor.settings') }}">Settings</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="container">

    <h1 class="page-title">Vendor Dashboard</h1>
    <p class="subtitle">
        Welcome, {{ auth()->user()->name }} 👋  
        Manage your kitchen and orders.
    </p>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-number">5</div>
            <div class="stat-label">NEW ORDERS</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">1</div>
            <div class="stat-label">COOKING</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">12</div>
            <div class="stat-label">TOTAL ORDERS</div>
        </div>
    </div>

    <div class="dashboard-actions">
        <a href="{{ route('vendor.settings') }}" class="action-card">
            🍳 Kitchen Settings
        </a>

        <a href="{{ route('vendor.products.index') }}" class="action-card">
            📦 Manage Menu
        </a>

        <a href="{{ route('vendor.orders.index') }}" class="action-card">
            🧾 View Orders
        </a>
    </div>

    <div class="orders-section">
        <h3>Recent Orders</h3>

        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#102</td>
                    <td>Pending</td>
                    <td>250 EGP</td>
                    <td>Today</td>
                </tr>
                <tr>
                    <td>#101</td>
                    <td>Cooking</td>
                    <td>180 EGP</td>
                    <td>Yesterday</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>