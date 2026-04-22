@extends('vendor.layout')

@section('content')
    <h1 style="font-family: Georgia; font-size: 2.5rem; margin-bottom: 10px;">
        Vendor Dashboard
    </h1>

    <p style="color:#555; margin-bottom:40px;">
        Welcome, {{ auth()->user()->name }} 👋
    </p>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px;">
        <a href="{{ route('vendor.settings') }}"
           style="border:1px solid black; padding:30px; text-align:center; text-decoration:none; color:black;">
            🍳 Kitchen Settings
        </a>

        <a href="{{ route('vendor.products.index') }}"
           style="border:1px solid black; padding:30px; text-align:center; text-decoration:none; color:black;">
            📦 My Menu
        </a>

        <a href="#"
           style="border:1px solid black; padding:30px; text-align:center; text-decoration:none; color:black;">
            🧾 Orders
        </a>
    </div>
@endsection
