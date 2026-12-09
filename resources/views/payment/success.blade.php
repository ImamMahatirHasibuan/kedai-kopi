@extends('layouts.app')
@section('title', 'Pembayaran Berhasil')
@section('content')
<div class="success-page">
    <div class="success-card">
        <div class="success-icon">✅</div>
        <h1>Pembayaran Berhasil!</h1>
        @if($order)
            <p>Order <strong>{{ $order->order_number }}</strong> untuk meja <strong>{{ $order->table_number }}</strong> sedang diproses. Pesanan Anda akan segera siap!</p>
            <div style="background:var(--c-cream2);border-radius:10px;padding:16px;margin-bottom:24px;text-align:left;">
                @foreach($order->items as $item)
                <div style="display:flex;justify-content:space-between;font-size:13px;padding:4px 0;color:var(--c-text-md);">
                    <span>{{ $item->item_name }} x{{ $item->quantity }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
                <div style="border-top:1px solid var(--c-border);margin-top:10px;padding-top:10px;display:flex;justify-content:space-between;font-weight:700;font-size:14px;">
                    <span>Total</span><span style="color:var(--c-orange)">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        @else
            <p>Terima kasih! Pesanan Anda sedang diproses.</p>
        @endif
        <a href="{{ route('home') }}" class="btn-primary" style="display:inline-flex;justify-content:center;width:100%;">🏠 Kembali ke Home</a>
        <a href="{{ route('menu') }}" style="display:block;text-align:center;margin-top:12px;font-size:13px;color:var(--c-text-md);">Pesan lagi →</a>
    </div>
</div>
@endsection
