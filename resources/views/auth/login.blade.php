@extends('layouts.app')

@section('title', 'Login')

@section('styles')
<style>
:root {
    --primary:#f97316;
    --primary-dark:#ea580c;
    --dark:#1f2937;
    --gray:#f9fafb;
    --radius:18px;
}

/* BACKGROUND GRADIENT */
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
    max-width:540px;
    border-radius:var(--radius);
    box-shadow:0 25px 60px rgba(0,0,0,0.1);
    overflow:hidden;
}

/* TOP COLOR STRIP */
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
    opacity:0.9;
    font-size:0.95rem;
}

/* FORM SECTION */
.auth-body {
    padding:45px 40px;
}

/* INPUT GROUP */
.input-group {
    margin-bottom:20px;
}

.input-group label {
    display:block;
    margin-bottom:6px;
    font-size:0.9rem;
    color:var(--dark);
}

.input-group input {
    width:100%;
    padding:14px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:0.95rem;
    transition:0.2s;
}

.input-group input:focus {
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

/* FOOTER */
.auth-footer {
    margin-top:25px;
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
            <h1>Welcome Back</h1>
            <p>Sign in to continue ordering your favorite meals.</p>
        </div>

        <div class="auth-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="auth-btn">
                    Sign In
                </button>
            </form>

            <div class="auth-footer">
                New to Dishy?
                <a href="{{ route('register') }}">
                    Create an account
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
