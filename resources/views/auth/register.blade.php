@extends('layouts.app')

@section('title', 'Register')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --dark:#1f2937;
    --gray:#f9fafb;
    --radius:18px;
}

/* BACKGROUND */
body {
    background:linear-gradient(135deg,#fff7ed,#ffedd5);
}

/* WRAPPER */
.auth-wrapper {
    min-height:90vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 20px;
}

/* CARD */
.auth-card {
    background:white;
    width:100%;
    max-width:600px;
    border-radius:var(--radius);
    box-shadow:0 25px 60px rgba(0,0,0,0.1);
    overflow:hidden;
}

/* HEADER STRIP */
.auth-header {
    background:var(--primary);
    padding:35px 40px;
    color:white;
}

.auth-header h1 {
    font-size:2rem;
    margin-bottom:5px;
}

.auth-header p {
    font-size:0.95rem;
    opacity:0.9;
}

/* BODY */
.auth-body {
    padding:40px;
}

/* INPUT GROUP */
.form-group {
    margin-bottom:18px;
}

.form-group label {
    display:block;
    margin-bottom:6px;
    font-size:0.9rem;
    color:var(--dark);
}

.form-group input,
.form-group select {
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:0.95rem;
    transition:0.2s;
}

.form-group input:focus,
.form-group select:focus {
    outline:none;
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(249,115,22,0.15);
}

/* BUTTON */
.auth-btn {
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:var(--primary);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    margin-top:10px;
}

.auth-btn:hover {
    background:var(--primary-dark);
}

/* ERROR BOX */
.error-box {
    background:#fee2e2;
    color:#b91c1c;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:0.9rem;
}

/* FOOTER */
.auth-footer {
    margin-top:20px;
    text-align:center;
    font-size:0.9rem;
}

.auth-footer a {
    color:var(--primary);
    text-decoration:none;
    font-weight:600;
}

.auth-footer a:hover {
    text-decoration:underline;
}
</style>
@endsection

@section('content')

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-header">
            <h1>Create an Account</h1>
            <p>Join Dishy and start ordering homemade meals.</p>
        </div>

        <div class="auth-body">

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label>Full Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required>
                </div>

                <div class="form-group">
                    <label>Register As</label>
                    <select name="role" required>
                        <option value="customer">Customer</option>
                        <option value="vendor">Vendor</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="auth-btn">
                    Create Account
                </button>
            </form>

            <div class="auth-footer">
                Already have an account?
                <a href="{{ route('login') }}">Sign In</a>
            </div>

        </div>
    </div>
</div>

@endsection
