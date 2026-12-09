@extends('layouts.admin')
@section('title', 'Detail Pesanan '.$order->order_number)
@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('admin.orders') }}" style="font-size:13px;color:var(--text-lt);">← Kembali ke Pesanan</a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;">
    <!-- Order Items -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">🛒 Item Pesanan</div>
        </div>
        <table class="admin-table">
            <thead><tr><th>Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            @if($item->menuItem)
                                <img src="{{ $item->menuItem->image_url }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                            @endif
                            <span style="font-weight:600;font-size:13px;">{{ $item->item_name }}</span>
                        </div>
                    </td>
                    <td>Rp {{ number_format($item->item_price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <!-- Totals -->
        <div style="padding:16px 24px;border-top:1px solid var(--border);">
            <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text-lt);margin-bottom:6px;"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text-lt);margin-bottom:10px;"><span>Pajak 10%</span><span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span></div>
            <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:700;"><span>Total</span><span style="color:var(--orange);">Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
        </div>
    </div>

    <!-- Order Info -->
    <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="admin-card">
            <div class="admin-card-header"><div class="admin-card-title">📋 Info Pesanan</div></div>
            <div style="padding:16px 20px;display:flex;flex-direction:column;gap:12px;">
                <div><div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">NOMOR ORDER</div><div style="font-weight:600;">{{ $order->order_number }}</div></div>
                <div><div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">PELANGGAN</div><div style="font-weight:600;">{{ $order->customer_name ?? ($order->user?->name ?? 'Guest') }}</div></div>
                @if($order->user?->email)<div><div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">EMAIL</div><div style="font-size:13px;">{{ $order->user->email }}</div></div>@endif
                <div><div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">NOMOR MEJA</div><div style="font-weight:600;">Meja {{ $order->table_number }}</div></div>
                @if($order->notes)<div><div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">CATATAN</div><div style="font-size:13px;font-style:italic;">{{ $order->notes }}</div></div>@endif
                <div><div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">WAKTU ORDER</div><div style="font-size:13px;">{{ $order->created_at->format('d M Y, H:i') }}</div></div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><div class="admin-card-title">💳 Pembayaran</div></div>
            <div style="padding:16px 20px;display:flex;flex-direction:column;gap:12px;">
                <div>
                    <div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">METODE</div>
                    <div style="font-weight:600;">{{ match($order->payment_method){'ewallet'=>'💳 E-Wallet','bank_transfer'=>'🏦 Transfer Bank','credit_card'=>'💳 Kartu Kredit','cash'=>'💵 Tunai',default=>'-'} }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">STATUS BAYAR</div>
                    <span class="badge {{ $order->payment_status=='paid'?'badge-paid':'badge-unpaid' }}">{{ $order->payment_status=='paid'?'✅ Lunas':'⏳ Belum Lunas' }}</span>
                </div>
                @if($order->paid_at)<div><div style="font-size:11px;color:var(--text-lt);margin-bottom:3px;">WAKTU BAYAR</div><div style="font-size:13px;">{{ $order->paid_at->format('d M Y, H:i') }}</div></div>@endif
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><div class="admin-card-title">🔄 Update Status</div></div>
            <div style="padding:16px 20px;">
                <form method="POST" id="statusForm">
                    @csrf
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>Status Pesanan</label>
                        <select name="status" id="statusSel" style="width:100%;border:1.5px solid var(--border);border-radius:8px;padding:10px;font-size:13px;font-family:var(--font-b);">
                            @foreach(['pending'=>'Menunggu','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatal'] as $v=>$l)
                                <option value="{{ $v }}" {{ $order->status==$v?'selected':'' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" onclick="updateStatus({{ $order->id }})" class="btn-sm btn-orange" style="width:100%;padding:10px;">💾 Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateStatus(id) {
    const status = document.getElementById('statusSel').value;
    fetch(`/admin/orders/${id}/status`, {
        method: 'PATCH',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
        body: JSON.stringify({ status }),
    })
    .then(r=>r.json())
    .then(d => {
        if (d.success) {
            document.querySelector('.topbar-right').insertAdjacentHTML('afterbegin','<span class="topbar-badge">✅ Status diperbarui!</span>');
            setTimeout(()=>location.reload(), 1200);
        }
    });
}
</script>
@endpush
@endsection
