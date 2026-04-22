<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | @yield('title')</title>

    <style>
        body {
            margin:0;
            font-family:Arial;
            display:flex;
            background:#f4f6fb;
        }

        /* SIDEBAR */
        .sidebar {
            width:240px;
            background:#111827;
            color:white;
            height:100vh;
            padding:20px;
        }

        .sidebar h2 {
            margin-bottom:20px;
        }

        .sidebar a {
            display:block;
            padding:10px;
            margin-bottom:8px;
            color:#d1d5db;
            text-decoration:none;
            border-radius:6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background:#2563eb;
            color:white;
        }

        /* MAIN */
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

        table {
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th, td {
            padding:12px;
            border-bottom:1px solid #eee;
        }

        th {
            background:#f8fafc;
            text-align:left;
        }

        .btn {
            padding:6px 10px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }

        .badge {
            padding:4px 8px;
            border-radius:6px;
            font-size:12px;
        }

        .badge-admin { background:#fee2e2; color:#b91c1c; }
        .badge-vendor { background:#dbeafe; color:#1d4ed8; }
        .badge-customer { background:#dcfce7; color:#15803d; }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin</h2>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.users') }}">Users</a>
    <a href="{{ route('admin.vendors') }}">Vendors</a>
    <a href="{{ route('admin.orders') }}">Orders</a>
</div>

<!-- MAIN -->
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