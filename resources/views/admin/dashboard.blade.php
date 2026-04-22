@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px;">

    <!-- Users -->
    <div class="card">
        <div style="display:flex; align-items:center; gap:15px;">
            <div style="background:#3b82f6; color:white; width:45px; height:45px; display:flex; align-items:center; justify-content:center; border-radius:10px;">
                👥
            </div>
            <div>
                <h4 style="color:#6b7280; font-size:0.85rem;">Total Users</h4>
                <p style="font-size:1.6rem; font-weight:bold;">{{ $users }}</p>
            </div>
        </div>
    </div>

    <!-- Vendors -->
    <div class="card">
        <div style="display:flex; align-items:center; gap:15px;">
            <div style="background:#f97316; color:white; width:45px; height:45px; display:flex; align-items:center; justify-content:center; border-radius:10px;">
                🏪
            </div>
            <div>
                <h4 style="color:#6b7280; font-size:0.85rem;">Total Vendors</h4>
                <p style="font-size:1.6rem; font-weight:bold;">{{ $vendors }}</p>
            </div>
        </div>
    </div>

    <!-- Orders -->
    <div class="card">
        <div style="display:flex; align-items:center; gap:15px;">
            <div style="background:#10b981; color:white; width:45px; height:45px; display:flex; align-items:center; justify-content:center; border-radius:10px;">
                📦
            </div>
            <div>
                <h4 style="color:#6b7280; font-size:0.85rem;">Total Orders</h4>
                <p style="font-size:1.6rem; font-weight:bold;">{{ $orders }}</p>
            </div>
        </div>
    </div>

</div>

@endsection