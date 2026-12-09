{{-- resources/views/order/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Order Now')
@section('content')
<div class="order-page">
    <div class="order-head"><h1>Order Now</h1><p>Silakan pilih meja Anda</p></div>
    <div class="order-card">
        @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('order.table') }}">
            @csrf
            <div class="order-sec-lbl">Pilih Meja</div>
            <input type="hidden" name="table" id="selectedTable">
            <div class="tables-grid">
                @for($i = 1; $i <= 10; $i++)
                    <button type="button"
                        class="tbl-btn {{ in_array($i, $occupiedTables) ? '' : '' }} {{ $i == 3 ? 'selected' : '' }}"
                        data-table="{{ $i }}"
                        onclick="selectTable(this)"
                        {{ in_array($i, $occupiedTables) ? 'disabled' : '' }}>
                        {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                    </button>
                @endfor
            </div>
            <div class="order-sec-lbl">Catatan (Opsional)</div>
            <textarea class="notes-area" name="notes" placeholder="Contoh: Tidak pedas, tanpa es, dll."></textarea>
            <button type="submit" class="btn-proceed" id="proceedBtn" disabled>Lanjut ke Menu →</button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
// Pre-select table 3 as demo
document.addEventListener('DOMContentLoaded',()=>{
    const def = document.querySelector('.tbl-btn.selected');
    if(def){ document.getElementById('selectedTable').value = def.dataset.table; document.getElementById('proceedBtn').disabled = false; }
});
</script>
@endpush
