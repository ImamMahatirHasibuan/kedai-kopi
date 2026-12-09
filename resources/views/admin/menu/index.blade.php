@extends('layouts.admin')
@section('title', 'Kelola Menu')
@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <div style="font-size:13px;color:var(--text-lt);">Total: {{ $menuItems->count() }} item menu</div>
    </div>
    <a href="{{ route('admin.menu.create') }}" class="btn-sm btn-orange">+ Tambah Menu</a>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Rating</th>
                <th>Tersedia</th>
                <th>Featured</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menuItems as $item)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <img src="{{ $item->image_url }}" class="menu-thumb" alt="{{ $item->name }}">
                        <div>
                            <div style="font-weight:600;font-size:13px;">{{ $item->name }}</div>
                            <div style="font-size:11px;color:var(--text-lt);">{{ Str::limit($item->description, 40) }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge" style="background:rgba(196,98,45,.1);color:var(--orange);">
                        {{ match($item->category){'coffee'=>'☕ Coffee','noncoffee'=>'🍵 Non Coffee','snack'=>'🍟 Snack','dessert'=>'🍰 Dessert',default=>$item->category} }}
                    </span>
                </td>
                <td>
                    <div style="font-weight:600;font-size:13px;">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    @if($item->original_price)<div style="font-size:11px;color:var(--text-lt);text-decoration:line-through;">Rp {{ number_format($item->original_price, 0, ',', '.') }}</div>@endif
                </td>
                <td>
                    <span style="color:#F59E0B;">★</span>
                    <span style="font-size:13px;">{{ $item->rating }}</span>
                </td>
                <td>
                    <label class="toggle">
                        <input type="checkbox" {{ $item->is_available ? 'checked' : '' }}
                            onchange="toggleAvailable({{ $item->id }}, this)">
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <span class="badge {{ $item->is_featured ? 'badge-active' : 'badge-inactive' }}">
                        {{ $item->is_featured ? 'Ya' : 'Tidak' }}
                    </span>
                </td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('admin.menu.edit', $item) }}" class="btn-sm btn-outline-sm">✏️ Edit</a>
                        <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:40px;color:#9CA3AF;">Belum ada menu. <a href="{{ route('admin.menu.create') }}" style="color:var(--orange);">Tambah sekarang</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script>
function toggleAvailable(id, checkbox) {
    fetch(`/admin/menu/${id}/toggle`, {
        method:'PATCH',
        headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Content-Type':'application/json'}
    })
    .then(r=>r.json())
    .then(d => {
        const label = checkbox.closest('td').querySelector('.toggle-slider');
    });
}
</script>
@endpush
@endsection
