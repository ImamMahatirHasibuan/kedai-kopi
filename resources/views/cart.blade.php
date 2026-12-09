@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<div class="cart-page">
    <div class="cart-title">Keranjang</div>

    @if($cartItems->isNotEmpty())
    <div class="cart-layout">
        <!-- Items -->
        <div class="cart-items" id="cartItemsList">
            @foreach($cartItems as $item)
            <div class="c-item" id="row-{{ $item->id }}">
                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
                <div class="c-item-info">
                    <div class="c-item-name">{{ $item->name }}</div>
                    <div class="c-item-price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <div class="qty-ctrl">
                    <button class="qty-b" onclick="updateQty({{ $item->id }}, -1)">−</button>
                    <span class="qty-v" id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                    <button class="qty-b" onclick="updateQty({{ $item->id }}, 1)">+</button>
                </div>
                <button class="del-btn" onclick="removeCartItem({{ $item->id }})">🗑</button>
            </div>
            @endforeach
        </div>

        <!-- Summary -->
        <div class="cart-summary">
            <div class="sum-row"><span>Subtotal</span><span id="sum-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
            <div class="sum-row"><span>Pajak (10%)</span><span id="sum-tax">Rp {{ number_format($tax, 0, ',', '.') }}</span></div>
            <hr class="sum-div">
            <div class="sum-total"><span>Total</span><span id="sum-total">Rp {{ number_format($total, 0, ',', '.') }}</span></div>
            <form method="POST" action="{{ route('order.checkout') }}">
                @csrf
                <button type="submit" class="btn-checkout">Checkout</button>
            </form>
            <a href="{{ route('menu') }}" class="btn-lanjut">Lanjut Belanja</a>
        </div>
    </div>
    @else
    <div class="cart-empty">
        <div class="cart-empty-icon">🛒</div>
        <h2>Keranjang Masih Kosong</h2>
        <p>Yuk, pilih menu favorit kamu!</p>
        <a href="{{ route('menu') }}" class="btn-primary" style="margin-top:24px;display:inline-flex;">Lihat Menu</a>
    </div>
    @endif
</div>
<footer>© {{ date('Y') }} Kedai Kopi.</footer>
@endsection
