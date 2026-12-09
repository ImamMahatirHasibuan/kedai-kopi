{{-- resources/views/about.blade.php --}}
@extends('layouts.app')
@section('title', 'About Us')
@section('content')
<div class="about-hero" style="background-image:url('https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=1400&q=80')">
    <div class="about-hero-c">
        <h1>About Us</h1>
        <p>Kedai Kopi berdiri sejak 2020 dengan tujuan menghadirkan kopi berkualitas tinggi dan suasana nyaman untuk semua pecinta kopi.</p>
    </div>
</div>
<div class="about-body">
    <div class="values-grid">
        <div class="val-card"><div class="val-icon">☕</div><div class="val-title">Kopi Berkualitas</div><div class="val-desc">Biji kopi pilihan dari petani lokal terbaik.</div></div>
        <div class="val-card"><div class="val-icon">⭐</div><div class="val-title">Suasana Nyaman</div><div class="val-desc">Tempat hangout yang cozy dan Instagramable.</div></div>
        <div class="val-card"><div class="val-icon">💎</div><div class="val-title">Pelayanan Terbaik</div><div class="val-desc">Kami selalu siap melayani dengan hati.</div></div>
    </div>
    <div class="gallery-title">Our Gallery</div>
    <div class="gallery-grid">
        <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=600&q=80" alt="Gallery 1">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80" alt="Gallery 2">
        <img src="https://images.unsplash.com/photo-1559496417-e7f25cb247f3?w=600&q=80" alt="Gallery 3">
    </div>
</div>
<footer>© {{ date('Y') }} Kedai Kopi. Semua hak dilindungi.</footer>
@endsection
