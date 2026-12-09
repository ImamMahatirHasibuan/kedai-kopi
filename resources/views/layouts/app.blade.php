<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Kedai Kopi — @yield('title', 'Nikmati Kopi Terbaik Setiap Hari')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="nav">
    <a href="{{ route('home') }}" class="nav-logo">
        <div class="nav-logo-icon">☕</div>
        <span class="nav-logo-text">Kedai Kopi</span>
    </a>

    <ul class="nav-links">
        <li><a href="{{ route('home') }}"    class="{{ request()->routeIs('home')    ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('menu') }}"    class="{{ request()->routeIs('menu')    ? 'active' : '' }}">Menu</a></li>
        <li><a href="{{ route('about') }}"   class="{{ request()->routeIs('about')   ? 'active' : '' }}">About Us</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
    </ul>

    @guest
        <a href="{{ route('signin') }}" class="nav-signin">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M6 20c0-4 2.7-6 6-6s6 2 6 6"/></svg>
            Sign In
        </a>
    @else
        <span class="nav-signin" style="cursor:default;">
            👋 {{ Auth::user()->name }}
        </span>
        <form method="POST" action="{{ route('logout') }}" style="margin-right:16px;">
            @csrf
            <button type="submit" class="nav-signin" style="background:none;border:none;cursor:pointer;">Logout</button>
        </form>
    @endguest

    <a href="{{ route('cart') }}" class="nav-cart">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        @php $cartCount = session('cart_count', 0); @endphp
        @if($cartCount > 0)
            <span class="cart-badge">{{ $cartCount }}</span>
        @endif
    </a>

    <a href="{{ route('order') }}" class="nav-btn">Order Now</a>
</nav>

<!-- MAIN -->
<main class="pt">
    @yield('content')
</main>

<!-- TOAST -->
<div class="toast" id="kk-toast"></div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
