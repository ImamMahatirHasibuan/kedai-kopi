@extends('layouts.app')
@section('title', 'Lupa Password')
@section('content')
<div class="signin-wrap">
    <div class="signin-left" style="background-image:url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800&q=80')">
        <div class="signin-left-txt"><p>Tenang, kami bantu reset password-mu.</p></div>
    </div>
    <div class="signin-right">
        <div class="signin-form-wrap">
            <div class="signin-title">Lupa Password?</div>
            <div class="signin-sub" style="margin-bottom:28px;">Masukkan email untuk reset password</div>
            @if(session('status'))<div class="alert-success">{{ session('status') }}</div>@endif
            <form method="POST" action="/password/email">
                @csrf
                <div class="fg"><label>Email</label><input type="email" name="email" placeholder="email@example.com" required value="{{ old('email') }}"></div>
                <button type="submit" class="btn-signin-full">Kirim Link Reset</button>
            </form>
            <div class="signup-txt" style="margin-top:16px;"><a href="{{ route('signin') }}">← Kembali ke Sign In</a></div>
        </div>
    </div>
</div>
@endsection
