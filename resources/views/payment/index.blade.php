@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<div class="pay-page">
    <div class="pay-head"><h1>Pembayaran</h1><p>Pilih metode pembayaran</p></div>
    <div class="pay-card">
        <form method="POST" action="{{ route('payment.post') }}">
            @csrf
            <div class="pay-sec-lbl">Metode Pembayaran</div>
            <div class="pay-methods">
                <label class="pay-opt sel" id="popt-ew" onclick="selectPayMethod(this)">
                    <input type="radio" name="payment_method" value="ewallet" checked>
                    <span class="pay-opt-lbl">E-Wallet</span>
                    <div class="pay-logos">
                        <span class="plbl p-gp">GoPay</span>
                        <span class="plbl p-dn">DANA</span>
                        <span class="plbl p-sp">ShopeePay</span>
                    </div>
                </label>
                <label class="pay-opt" id="popt-bt" onclick="selectPayMethod(this)">
                    <input type="radio" name="payment_method" value="bank_transfer">
                    <span class="pay-opt-lbl">Transfer Bank</span>
                </label>
                <label class="pay-opt" id="popt-cc" onclick="selectPayMethod(this)">
                    <input type="radio" name="payment_method" value="credit_card">
                    <span class="pay-opt-lbl">Kartu Kredit / Debit</span>
                </label>
                <label class="pay-opt" id="popt-cs" onclick="selectPayMethod(this)">
                    <input type="radio" name="payment_method" value="cash">
                    <span class="pay-opt-lbl">Tunai di Kasir</span>
                </label>
            </div>
            <div class="pay-row"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
            <div class="pay-row"><span>Pajak (10%)</span><span>Rp {{ number_format($tax, 0, ',', '.') }}</span></div>
            <hr class="pay-divider">
            <div class="pay-total"><span>Total Pembayaran</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
            <button type="submit" class="btn-pay">Bayar Sekarang</button>
        </form>
        <div class="secure-note">🔒 Pembayaran aman dan terenkripsi</div>
    </div>
</div>
@endsection
