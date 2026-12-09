@extends('layouts.admin')
@section('title', 'Kelola Users')
@section('content')

<div class="filter-bar">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;width:100%;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari nama atau email...">
        <select name="role">
            <option value="">Semua Role</option>
            <option value="user" {{ request('role')=='user'?'selected':'' }}>User</option>
            <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
        </select>
        <button type="submit" class="btn-sm btn-orange">Filter</button>
        <a href="{{ route('admin.users') }}" class="btn-sm btn-outline-sm">Reset</a>
    </form>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr><th>#</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th>Status</th><th>Total Order</th><th>Daftar</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td style="color:var(--text-lt);">{{ $user->id }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:var(--orange);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:13px;flex-shrink:0;">
                            {{ strtoupper(substr($user->name,0,1)) }}
                        </div>
                        <span style="font-weight:600;font-size:13px;">{{ $user->name }}</span>
                    </div>
                </td>
                <td style="font-size:13px;">{{ $user->email }}</td>
                <td style="font-size:13px;color:var(--text-lt);">{{ $user->phone ?? '-' }}</td>
                <td>
                    <span class="badge {{ $user->isAdmin()?'badge-admin':'badge-user' }}">
                        {{ $user->isAdmin() ? '👑 Admin' : '👤 User' }}
                    </span>
                </td>
                <td>
                    <label class="toggle">
                        <input type="checkbox" {{ $user->is_active ? 'checked' : '' }}
                            {{ $user->isAdmin() ? 'disabled' : '' }}
                            onchange="toggleUser({{ $user->id }}, this)">
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <span style="font-weight:600;">{{ $user->orders_count }}</span>
                    <span style="font-size:11px;color:var(--text-lt);"> order</span>
                </td>
                <td style="font-size:11px;color:var(--text-lt);">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    @if(!$user->isAdmin())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-sm btn-danger">🗑 Hapus</button>
                    </form>
                    @else
                    <span style="font-size:12px;color:var(--text-lt);">—</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;padding:40px;color:#9CA3AF;">Tidak ada user ditemukan</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $users->withQueryString()->links() }}</div>
</div>

@push('scripts')
<script>
function toggleUser(id, checkbox) {
    fetch(`/admin/users/${id}/toggle`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        const row = checkbox.closest('tr');
        row.style.background = d.is_active ? '#F0FDF4' : '#FFF1F2';
        setTimeout(() => row.style.background = '', 800);
    });
}
</script>
@endpush
@endsection
