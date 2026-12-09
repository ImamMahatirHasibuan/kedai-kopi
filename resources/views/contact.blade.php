@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
<div class="contact-page">
    <div class="contact-head"><h1>Contact Us</h1><p>Kami siap membantu Anda!</p></div>
    <div class="contact-layout">
        <div class="info-items">
            <div class="info-row"><div class="info-ico">📍</div><div><div class="info-lbl">Alamat</div><div class="info-val">Jl. Kopi No. 123, Bandung,<br>Jawa Barat</div></div></div>
            <div class="info-row"><div class="info-ico">📞</div><div><div class="info-lbl">Telepon</div><div class="info-val">+62 812-3456-7890</div></div></div>
            <div class="info-row"><div class="info-ico">✉️</div><div><div class="info-lbl">Email</div><div class="info-val">info@kedaikopi.com</div></div></div>
            <div class="info-row"><div class="info-ico">🕐</div><div><div class="info-lbl">Jam Operasional</div><div class="info-val">Setiap Hari<br>08.00 – 22.00</div></div></div>
            <div class="map-box">
                <span style="font-size:28px">📍</span>
                <div style="text-align:center"><strong style="color:var(--c-orange)">Kedai Kopi</strong><br>Jl. Kopi No. 123, Bandung.</div>
            </div>
        </div>
        <div class="form-card">
            @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
            <form method="POST" action="{{ route('contact.send') }}">
                @csrf
                <div class="fg"><label>Nama Lengkap</label><input type="text" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required></div>
                <div class="fg"><label>Email</label><input type="email" name="email" placeholder="email@example.com" value="{{ old('email') }}" required></div>
                <div class="fg"><label>Nomor Telepon</label><input type="tel" name="phone" placeholder="08xx-xxxx-xxxx" value="{{ old('phone') }}"></div>
                <div class="fg"><label>Pesan</label><textarea name="message" placeholder="Tulis pesan Anda..." required>{{ old('message') }}</textarea></div>
                <button type="submit" class="btn-send">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection
