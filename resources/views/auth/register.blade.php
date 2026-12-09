@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<div class="signin-wrap">
    <div class="signin-left" style="background-image:url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800&q=80')">
        <div class="signin-left-txt"><p>Bergabunglah dan nikmati kopi terbaik bersama kami.</p></div>
    </div>
    <div class="signin-right">
        <div class="signin-form-wrap">
            <div class="signin-title">Buat Akun</div>
            <div class="signin-sub">Daftar untuk mulai memesan</div>
            @if($errors->any())<div class="alert-error">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="fg"><label>Nama Lengkap</label><input type="text" name="name" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required></div>
                <div class="fg"><label>Email</label><input type="email" name="email" placeholder="email@example.com" value="{{ old('email') }}" required></div>
                <div class="fg"><label>Nomor Telepon</label><input type="tel" name="phone" placeholder="08xx-xxxx-xxxx" value="{{ old('phone') }}"></div>
                <div class="fg">
                    <label>Password</label>
                    <div class="pwd-wrap">
                        <input type="password" name="password" id="pwdIn" placeholder="Minimal 8 karakter" required>
                        <button type="button" class="eye-btn" onclick="togglePwd('pwdIn')">👁</button>
                    </div>
                </div>
                <div class="fg"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" placeholder="Ulangi password" required></div>
                <button type="submit" class="btn-signin-full" style="margin-top:8px;">Buat Akun</button>
            </form>
            <div class="signup-txt">Sudah punya akun? <a href="{{ route('signin') }}">Sign In</a></div>
        </div>
    </div>
</div>
@endsection
