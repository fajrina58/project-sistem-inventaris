@extends('layouts.app')

@section('title', 'Login — Kala & Kata')

@section('styles')
    .login-card {
        max-width: 440px;
        margin: 40px auto;
        background: var(--card-bg);
        padding: 40px;
        border-radius: 18px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 35px rgba(45, 59, 50, 0.06);
    }
    .brand { text-align: center; margin-bottom: 28px; }
    .brand h1 { font-family: 'Playfair Display', serif; color: var(--primary); font-size: 32px; margin: 0 0 6px; }
    .brand p { margin: 0; color: var(--accent); font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; }
    .form-group { margin-bottom: 18px; }
    label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: var(--text-muted); margin-bottom: 8px; }
    input { width: 100%; padding: 13px 15px; border-radius: 10px; border: 1px solid var(--border-color); background: #faf8f5; font-family: inherit; font-size: 14px; }
    input:focus { outline: none; border-color: var(--primary); background: white; }
    .btn-submit { width: 100%; background: var(--primary); color: white; border: none; padding: 14px; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; margin-top: 6px; }
    .btn-submit:hover { background: var(--primary-hover); }
    .demo-box { margin-top: 24px; padding: 14px 16px; border-radius: 10px; background: var(--accent-light); font-size: 12px; color: var(--text-main); line-height: 1.7; }
    .demo-box strong { color: var(--primary); }
@endsection

@section('content')
    <div class="login-card">
        <div class="brand">
            <h1>Kala & Kata</h1>
            <p>Masuk ke Sistem Inventaris</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@kalakata.test" autofocus>
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password">
                @error('password') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <div class="demo-box">
            <strong>Akun Demo:</strong><br>
            Admin: <code>admin@kalakata.test</code> / <code>password</code><br>
            Staff: <code>staff@kalakata.test</code> / <code>password</code>
        </div>
    </div>
@endsection
