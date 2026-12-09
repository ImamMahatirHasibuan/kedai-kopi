@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@section('content')

<div class="filter-bar">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;width:100%;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari nomor order...">
        <select name="status">
            <option value="">Semua Status</option>
            @foreach(['pending'=>'Menunggu','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatal'] as $v=>$l)
                <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}">
        <button type="submit" class="btn-sm btn-orange">Filter</button>
        <a href="{{ route('admin.orders') }}" class="btn-sm btn-outline-sm">Reset</a>
    </form>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr><th>No. Order</th><th>Pelanggan</th><th>Meja</th><th>Items</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Waktu</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><strong style="font-size:12px;">{{ $order->order_number }}</strong></td>
                <td>{{ $order->customer_name ?? ($order->user?->name ?? 'Guest') }}</td>
                <td>Meja {{ $order->table_number }}</td>
                <td><span style="font-size:12px;color:var(--text-lt);">{{ $order->items->count() }} item</span></td>
                <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                <td>
                    <span class="badge {{ $order->payment_status=='paid'?'badge-paid':'badge-unpaid' }}">
                        {{ $order->payment_status=='paid'?'Lunas':'Belum' }}
                    </span>
                </td>
                <td>
                    <select class="status-select" data-id="{{ $order->id }}"
                        style="border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;font-family:var(--font-b);cursor:pointer;background:#fff;">
                        @foreach(['pending'=>'Menunggu','processing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatal'] as $v=>$l)
                            <option value="{{ $v }}" {{ $order->status==$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </td>
                <td style="font-size:11px;color:var(--text-lt);">{{ $order->created_at->format('d/m H:i') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm btn-outline-sm">Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;padding:40px;color:#9CA3AF;">Belum ada pesanan</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $orders->withQueryString()->links() }}</div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.status-select').forEach(sel => {
    sel.addEventListener('change', function() {
        const id = this.dataset.id;
        const status = this.value;
        fetch(`/admin/orders/${id}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ status }),
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                const row = this.closest('tr');
                row.style.background = '#F0FDF4';
                setTimeout(() => row.style.background = '', 1000);
            }
        });
    });
});
</script>
@endpush
@endsection
