<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dishy - Vendor</title>

    <style>
        :root {
            --black: #000;
            --white: #fff;
            --gray-light: #f4f4f4;
            --font-serif: 'Georgia', serif;
            --font-sans: 'Helvetica Neue', Arial, sans-serif;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            background: var(--white);
            font-family: var(--font-sans);
        }

        header {
            border-bottom: 2px solid var(--black);
            padding: 20px 0;
            margin-bottom: 40px;
        }

        .nav-wrapper {
            max-width: 1200px;
            margin: auto;
            padding: 0 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo {
            font-family: var(--font-serif);
            font-size: 2rem;
            font-weight: bold;
        }

        nav ul {
            display:flex;
            align-items:center;
            gap:25px;
            list-style:none;
        }

        nav li {
            display:flex;
            align-items:center;
        }

        nav a {
            text-decoration:none;
            color:black;
            font-size:0.9rem;
            text-transform:uppercase;
            cursor:pointer;
        }

        nav a:hover {
            text-decoration: underline;
        }

        nav form {
            margin:0;
        }

        nav button {
            background:none;
            border:none;
            cursor:pointer;
            font-size:0.9rem;
            text-transform:uppercase;
            color:black;
        }

        nav button:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 20px;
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
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</header>

<div class="container">
    @yield('content')
</div>

</body>
</html>
