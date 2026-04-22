<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | @yield('title')</title>

    <style>
        body { display:flex; font-family:Arial; background:#f4f6fb; }

        .sidebar {
            width:250px;
            background:#111827;
            color:white;
            padding:20px;
        }

        .sidebar a {
            display:block;
            color:#d1d5db;
            padding:10px;
            margin-bottom:8px;
            text-decoration:none;
            border-radius:6px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background:#2563eb;
            color:white;
        }

        .main {
            flex:1;
        }

        .topbar {
            background:white;
            padding:20px;
            box-shadow:0 2px 8px rgba(0,0,0,0.05);
        }

        .content {
            padding:20px;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Admin</h2>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.users') }}">Users</a>
    <a href="{{ route('admin.vendors') }}">Vendors</a>
    <a href="{{ route('admin.orders') }}">Orders</a>
</div>

<div class="main">

    <div class="topbar">
        <h1>@yield('title')</h1>
    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>