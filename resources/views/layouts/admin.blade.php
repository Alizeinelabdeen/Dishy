<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background:#f4f6fb;
            display:flex;
            min-height:100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width:260px;
            background:linear-gradient(180deg,#111827,#1f2937);
            color:white;
            padding:25px 20px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }

        .brand {
            font-size:1.4rem;
            font-weight:700;
            margin-bottom:30px;
        }

        .menu a {
            display:flex;
            align-items:center;
            gap:10px;
            padding:12px 14px;
            border-radius:10px;
            margin-bottom:8px;
            text-decoration:none;
            color:#d1d5db;
            transition:0.3s;
        }

        .menu a:hover {
            background:#374151;
            color:white;
            transform:translateX(5px);
        }

        .menu a.active {
            background:#2563eb;
            color:white;
            font-weight:600;
        }

        .sidebar-footer {
            border-top:1px solid #374151;
            padding-top:15px;
            font-size:0.85rem;
            color:#9ca3af;
        }

        /* ===== MAIN ===== */
        .main {
            flex:1;
            display:flex;
            flex-direction:column;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background:white;
            padding:20px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }

        .topbar h1 {
            font-size:1.5rem;
            color:#111827;
        }

        .user-box {
            font-size:0.9rem;
            color:#374151;
        }

        /* ===== CONTENT ===== */
        .content {
            padding:30px;
        }

        /* ===== CARDS ===== */
        .card {
            background:white;
            border-radius:16px;
            padding:20px;
            box-shadow:0 8px 20px rgba(0,0,0,0.05);
        }

        /* ===== TABLE ===== */
        table {
            width:100%;
            border-collapse:collapse;
        }

        th, td {
            padding:14px;
            text-align:left;
        }

        thead {
            background:#f8fafc;
        }

        th {
            font-size:0.75rem;
            text-transform:uppercase;
            color:#64748b;
        }

        tbody tr {
            border-top:1px solid #e5e7eb;
            transition:0.2s;
        }

        tbody tr:hover {
            background:#f9fafb;
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding:6px 12px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:0.85rem;
        }

        .btn-blue {
            background:#2563eb;
            color:white;
        }

        .btn-blue:hover {
            background:#1d4ed8;
        }

        /* ===== BADGES ===== */
        .badge {
            padding:4px 8px;
            border-radius:8px;
            font-size:0.75rem;
        }

        .badge-admin { background:#fee2e2; color:#b91c1c; }
        .badge-vendor { background:#dbeafe; color:#1d4ed8; }
        .badge-customer { background:#dcfce7; color:#15803d; }

    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div>
        <div class="brand">🚀 Dishy Admin</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">👥 Users</a>
            <a href="{{ route('admin.vendors') }}" class="{{ request()->routeIs('admin.vendors*') ? 'active' : '' }}">🏪 Vendors</a>
            <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">📦 Orders</a>
        </nav>
    </div>

    <div class="sidebar-footer">
        Logged in as <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
    </div>
</aside>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h1>@yield('title')</h1>
        <div class="user-box">
            👋 {{ auth()->user()->name ?? 'Admin' }}
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>