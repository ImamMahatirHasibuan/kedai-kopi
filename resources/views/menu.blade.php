@extends('layouts.app')
@section('title', 'Our Menu')
@section('content')

<div class="menu-page">
    <div class="menu-header">
        <div class="eyebrow">Pilihan Kami</div>
        <h1>Our Menu</h1>
        <p>Berbagai pilihan terbaik untuk menemani harimu</p>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-row">
        <button class="ftab {{ $activeCategory == 'all' ? 'active' : '' }}" onclick="filterMenu(this,'all')">🍽️ All</button>
        <button class="ftab {{ $activeCategory == 'coffee'    ? 'active' : '' }}" onclick="filterMenu(this,'coffee')">☕ Coffee</button>
        <button class="ftab {{ $activeCategory == 'noncoffee' ? 'active' : '' }}" onclick="filterMenu(this,'noncoffee')">🍵 Non Coffee</button>
        <button class="ftab {{ $activeCategory == 'snack'     ? 'active' : '' }}" onclick="filterMenu(this,'snack')">🍟 Snack</button>
        <button class="ftab {{ $activeCategory == 'dessert'   ? 'active' : '' }}" onclick="filterMenu(this,'dessert')">🍰 Dessert</button>
    </div>

    <!-- Menu Grid -->
    <div class="menu-grid" id="menuGrid">
        @forelse($menuItems as $item)
        <div class="mcard" data-cat="{{ $item->category }}">
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
            <div class="mcard-info">
                <div>
                    <div class="mcard-name">{{ $item->name }}</div>
                    <div class="mcard-price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <div class="mcard-bot">
                    <div><span class="stars">★</span><span class="rating-val"> {{ number_format($item->rating, 1) }}</span></div>
                    <button class="add-btn" onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }})">+</button>
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--c-text-md);">Tidak ada menu tersedia.</div>
        @endforelse
    </div>
</div>

<footer>© {{ date('Y') }} Kedai Kopi. Semua hak dilindungi.</footer>
@endsection

@push('scripts')
<script>
// Apply filter from URL param on load
document.addEventListener('DOMContentLoaded', () => {
    const cat = '{{ $activeCategory }}';
    if (cat !== 'all') {
        document.querySelectorAll('#menuGrid .mcard').forEach(c => {
            c.style.display = c.dataset.cat === cat ? 'flex' : 'none';
        });
    }
});
</script>
@endpush
