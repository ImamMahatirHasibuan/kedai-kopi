@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ number_format($stats['orders_today']) }}</div>
        <div class="stat-label">Pesanan Hari Ini</div>
        <div class="stat-change">📋 Total: {{ $stats['total_orders'] }}</div>
    </div>
    <div class="stat-card" style="border-left-color:#10B981;">
        <div class="stat-value" style="color:#10B981;">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</div>
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-change">💰 Total: Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
    </div>
    <div class="stat-card" style="border-left-color:#3B82F6;">
        <div class="stat-value" style="color:#3B82F6;">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Pengguna</div>
        <div class="stat-change">👥 Aktif & Terdaftar</div>
    </div>
    <div class="stat-card" style="border-left-color:#F59E0B;">
        <div class="stat-value" style="color:#F59E0B;">{{ $stats['pending_orders'] }}</div>
        <div class="stat-label">Pesanan Menunggu</div>
        <div class="stat-change">⏳ Perlu diproses</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;">
    <!-- RECENT ORDERS -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">📋 Pesanan Terbaru</div>
            <a href="{{ route('admin.orders') }}" class="btn-sm btn-outline-sm">Lihat Semua</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Pelanggan</th>
                    <th>Meja</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->customer_name ?? ($order->user?->name ?? 'Guest') }}</td>
                    <td>Meja {{ $order->table_number }}</td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-{{ $order->status }}">
                            {{ match($order->status) {
                                'pending'=>'Menunggu','processing'=>'Diproses',
                                'ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatal',default=>$order->status
                            } }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm btn-outline-sm">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:30px;color:#9CA3AF;">Belum ada pesanan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- POPULAR MENU -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">🔥 Menu Terpopuler</div>
        </div>
        <div style="padding:8px 0;">
            @forelse($popularItems as $idx => $pop)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid #F3F4F6;">
                <span style="font-size:18px;width:24px;text-align:center;">{{ ['🥇','🥈','🥉','4️⃣','5️⃣'][$idx] ?? ($idx+1) }}</span>
                @if($pop->menuItem)
                    <img src="{{ $pop->menuItem->image_url }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                    <div style="flex:1;">
                        <div style="font-size:13px;font-weight:600;">{{ $pop->menuItem->name }}</div>
                        <div style="font-size:11px;color:#9CA3AF;">{{ $pop->total_qty }} terjual</div>
                    </div>
                    <div style="font-size:12px;font-weight:600;color:var(--orange);">Rp {{ number_format($pop->total_revenue, 0, ',', '.') }}</div>
                @endif
            </div>
            @empty
            <div style="padding:30px;text-align:center;color:#9CA3AF;font-size:13px;">Belum ada data penjualan</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
