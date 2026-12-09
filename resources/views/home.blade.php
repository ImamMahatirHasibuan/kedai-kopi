@extends('layouts.app')
@section('title', 'Nikmati Kopi Terbaik Setiap Hari')
@section('content')

<!-- HERO -->
<section class="hero">
    <div class="hero-bg" style="background-image:url('https://images.unsplash.com/photo-1509785307050-d4066910ec1e?w=1400&q=80');"></div>
    <div class="hero-left">
        <span class="hero-badge">☕ Kopi Premium Pilihan</span>
        <h1 class="hero-title">Nikmati<br><span>Kopi Terbaik</span><br>Setiap Hari</h1>
        <p class="hero-desc">Pesan favoritmu langsung dari meja. Cepat, praktis, dan tanpa antri.</p>
        <div class="hero-btns">
            <a href="{{ route('order') }}" class="btn-primary">☕ Order Now</a>
            <a href="{{ route('menu') }}"  class="btn-outline">📋 Lihat Menu</a>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-img-wrap">
            <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80" alt="Kopi">
        </div>
    </div>
</section>

<!-- CATEGORY BAR -->
<div class="cat-bar">
    <a href="{{ route('menu', ['category' => 'coffee']) }}"    class="cat-item"><div class="cat-icon">☕</div><span>Coffee</span></a>
    <a href="{{ route('menu', ['category' => 'noncoffee']) }}" class="cat-item"><div class="cat-icon">🍵</div><span>Non Coffee</span></a>
    <a href="{{ route('menu', ['category' => 'snack']) }}"     class="cat-item"><div class="cat-icon">🍟</div><span>Snack</span></a>
    <a href="{{ route('menu', ['category' => 'dessert']) }}"   class="cat-item"><div class="cat-icon">🍰</div><span>Dessert</span></a>
</div>

<!-- FAVORITE MENU -->
<section class="fav-section">
    <div class="sec-header">
        <div>
            <div class="eyebrow">Pilihan Pelanggan</div>
            <div class="sec-title">Menu Favorit</div>
        </div>
        <a href="{{ route('menu') }}" class="see-all">Lihat Semua →</a>
    </div>
    <div class="fav-grid">
        @foreach($favorites as $item)
        <div class="menu-card" onclick="window.location='{{ route('menu') }}'">
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
            <div class="menu-card-body">
                <div class="menu-card-name">{{ $item->name }}</div>
                <div style="display:flex;align-items:center;gap:4px;margin-bottom:7px;">
                    <span class="stars">★★★★★</span>
                    <span class="rating-val">{{ number_format($item->rating, 1) }}</span>
                </div>
                @if($item->original_price)
                    <div class="price-strike">Rp {{ number_format($item->original_price, 0, ',', '.') }}</div>
                @endif
                <div class="price-now">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<footer>© {{ date('Y') }} Kedai Kopi. Semua hak dilindungi. | Jl. Kopi No. 123, Bandung, Jawa Barat</footer>
@endsection
