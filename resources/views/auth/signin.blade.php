@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<div class="signin-wrap">
    <div class="signin-left" style="background-image:url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80')">
        <div class="signin-left-txt"><p>Kopi terbaik untuk hari terbaikmu.</p></div>
    </div>
    <div class="signin-right">
        <div class="signin-form-wrap">
            <div class="signin-title">Welcome Back!</div>
            <div class="signin-sub">Masuk untuk melanjutkan</div>
            @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif
            @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
            <form method="POST" action="{{ route('signin.post') }}">
                @csrf
                <div class="fg">
                    <label>Email atau Username</label>
                    <input type="text" name="email" placeholder="Masukkan email atau username" value="{{ old('email') }}" required>
                </div>
                <div class="fg">
                    <label>Password</label>
                    <div class="pwd-wrap">
                        <input type="password" name="password" id="pwdIn" placeholder="Masukkan password" required>
                        <button type="button" class="eye-btn" onclick="togglePwd('pwdIn')">👁</button>
                    </div>
                </div>
                <a href="{{ route('password.request') }}" class="forgot">Lupa Password?</a>
                <button type="submit" class="btn-signin-full">Sign In</button>
            </form>
            <div class="signup-txt">Belum punya akun? <a href="{{ route('register') }}">Sign Up</a></div>
        </div>
    </div>
</div>
@endsection
