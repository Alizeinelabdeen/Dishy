@extends('vendor.layout')

@section('content')

@php
    $vendor = auth()->user()->vendor;
@endphp

<style>
:root {
    --primary:#f97316;
    --gray:#f3f4f6;
    --radius:14px;
}

.settings-wrapper {
    max-width:700px;
    margin:40px auto;
    background:white;
    padding:40px;
    border-radius:var(--radius);
    box-shadow:0 15px 35px rgba(0,0,0,0.06);
}

.page-title {
    font-size:2rem;
    font-weight:700;
    margin-bottom:10px;
}

.subtitle {
    color:#666;
    margin-bottom:30px;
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

input, textarea, select {
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:0.9rem;
    transition:0.3s;
}

input:focus,
textarea:focus,
select:focus {
    outline:none;
    border-color:var(--primary);
}

textarea {
    resize:vertical;
    min-height:100px;
}

.btn {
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

.btn:hover {
    background:#ea580c;
}

.alert-success {
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
}
</style>

<div class="settings-wrapper">

    <h1 class="page-title">Kitchen Settings</h1>
    <p class="subtitle">Manage your kitchen information</p>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('vendor.settings.store') }}">
        @csrf

        <div class="form-group">
            <label>Kitchen Name</label>
            <input type="text"
                   name="kitchen_name"
                   value="{{ old('kitchen_name', $vendor->kitchen_name ?? '') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">
{{ old('description', $vendor->description ?? '') }}
            </textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="open"
                    {{ ($vendor->status ?? '') === 'open' ? 'selected' : '' }}>
                    Open
                </option>

                <option value="closed"
                    {{ ($vendor->status ?? '') === 'closed' ? 'selected' : '' }}>
                    Closed
                </option>
            </select>
        </div>

        <button class="btn">Save Changes</button>
    </form>

</div>

@endsection