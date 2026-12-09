<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Admin — @yield('title', 'Dashboard') | Kedai Kopi</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  --brown:#1A0C02;--orange:#C4622D;--orange-h:#D97540;
  --cream:#FDF8F2;--border:#E8D5C0;--white:#fff;
  --text:#1A0C02;--text-md:#5C3A1E;--text-lt:#A07858;
  --sidebar-w:240px;
  --font-d:'Playfair Display',serif;--font-b:'DM Sans',sans-serif;
  --shadow:0 2px 16px rgba(61,31,8,.08);
}
body{font-family:var(--font-b);background:#F4F6F9;color:var(--text);display:flex;min-height:100vh;}
a{text-decoration:none;color:inherit;}
button{font-family:var(--font-b);cursor:pointer;border:none;}

/* SIDEBAR */
.sidebar{
  width:var(--sidebar-w);flex-shrink:0;
  background:var(--brown);
  display:flex;flex-direction:column;
  position:fixed;top:0;left:0;bottom:0;z-index:100;
  overflow-y:auto;
}
.sidebar-logo{
  padding:24px 20px;
  display:flex;align-items:center;gap:10px;
  border-bottom:1px solid rgba(255,255,255,.08);
}
.sidebar-logo-icon{width:34px;height:34px;border-radius:50%;background:var(--orange);display:flex;align-items:center;justify-content:center;font-size:16px;}
.sidebar-logo-text{font-family:var(--font-d);font-size:17px;color:#fff;font-weight:600;}
.sidebar-label{font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.3);padding:20px 20px 8px;}
.sidebar-nav{list-style:none;}
.sidebar-nav li a{
  display:flex;align-items:center;gap:10px;
  padding:11px 20px;font-size:14px;font-weight:400;
  color:rgba(255,255,255,.65);transition:all .2s;border-left:3px solid transparent;
}
.sidebar-nav li a:hover{color:#fff;background:rgba(255,255,255,.05);}
.sidebar-nav li a.active{color:#fff;background:rgba(196,98,45,.2);border-left-color:var(--orange);}
.sidebar-nav li a .nav-icon{font-size:16px;width:20px;text-align:center;}
.sidebar-bottom{margin-top:auto;padding:20px;border-top:1px solid rgba(255,255,255,.08);}
.sidebar-user{display:flex;align-items:center;gap:10px;margin-bottom:14px;}
.sidebar-avatar{width:36px;height:36px;border-radius:50%;background:var(--orange);display:flex;align-items:center;justify-content:center;font-size:14px;color:#fff;font-weight:600;}
.sidebar-user-info .name{font-size:13px;color:#fff;font-weight:500;}
.sidebar-user-info .role{font-size:11px;color:rgba(255,255,255,.4);}
.btn-logout{width:100%;background:rgba(255,255,255,.06);color:rgba(255,255,255,.7);border-radius:8px;padding:9px;font-size:13px;transition:all .2s;}
.btn-logout:hover{background:rgba(196,98,45,.3);color:#fff;}

/* MAIN */
.admin-main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;}
.admin-topbar{
  background:#fff;border-bottom:1px solid var(--border);
  padding:0 32px;height:60px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:50;
}
.topbar-title{font-family:var(--font-d);font-size:20px;font-weight:700;}
.topbar-right{display:flex;align-items:center;gap:14px;}
.topbar-badge{background:var(--orange);color:#fff;border-radius:20px;padding:4px 12px;font-size:12px;font-weight:600;}
.admin-content{padding:28px 32px;flex:1;}

/* CARDS & STATS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:28px;}
.stat-card{background:#fff;border-radius:12px;padding:22px 24px;box-shadow:var(--shadow);border-left:4px solid var(--orange);}
.stat-value{font-family:var(--font-d);font-size:28px;font-weight:700;color:var(--text);margin-bottom:4px;}
.stat-label{font-size:13px;color:var(--text-lt);}
.stat-change{font-size:12px;color:#10B981;margin-top:6px;}

/* TABLE */
.admin-card{background:#fff;border-radius:12px;box-shadow:var(--shadow);overflow:hidden;margin-bottom:24px;}
.admin-card-header{display:flex;align-items:center;justify-content:space-between;padding:18px 24px;border-bottom:1px solid var(--border);}
.admin-card-title{font-size:16px;font-weight:600;}
.admin-table{width:100%;border-collapse:collapse;}
.admin-table th{background:#F9FAFB;text-align:left;padding:11px 16px;font-size:12px;font-weight:600;color:var(--text-lt);letter-spacing:.5px;text-transform:uppercase;border-bottom:1px solid var(--border);}
.admin-table td{padding:13px 16px;font-size:13px;border-bottom:1px solid #F3F4F6;vertical-align:middle;}
.admin-table tr:last-child td{border-bottom:none;}
.admin-table tr:hover td{background:#FAFAFA;}

/* BADGES */
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.badge-pending{background:#FEF3C7;color:#92400E;}
.badge-processing{background:#DBEAFE;color:#1E40AF;}
.badge-ready{background:#D1FAE5;color:#065F46;}
.badge-completed{background:#E0E7FF;color:#3730A3;}
.badge-cancelled{background:#FEE2E2;color:#991B1B;}
.badge-paid{background:#D1FAE5;color:#065F46;}
.badge-unpaid{background:#FEE2E2;color:#991B1B;}
.badge-admin{background:rgba(196,98,45,.12);color:var(--orange);}
.badge-user{background:#F3F4F6;color:#6B7280;}
.badge-active{background:#D1FAE5;color:#065F46;}
.badge-inactive{background:#FEE2E2;color:#991B1B;}

/* BUTTONS */
.btn-sm{padding:6px 14px;border-radius:7px;font-size:12px;font-weight:500;cursor:pointer;transition:all .2s;}
.btn-orange{background:var(--orange);color:#fff;}
.btn-orange:hover{background:var(--orange-h);}
.btn-outline-sm{background:transparent;border:1.5px solid var(--border);color:var(--text-md);}
.btn-outline-sm:hover{border-color:var(--orange);color:var(--orange);}
.btn-danger{background:#FEE2E2;color:#DC2626;border:none;}
.btn-danger:hover{background:#DC2626;color:#fff;}
.btn-group{display:flex;gap:6px;align-items:center;}

/* FORMS */
.admin-form-card{background:#fff;border-radius:12px;padding:28px;box-shadow:var(--shadow);}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.form-group{margin-bottom:0;}
.form-group label{display:block;font-size:12px;font-weight:600;color:var(--text-md);margin-bottom:5px;letter-spacing:.3px;}
.form-group input,.form-group textarea,.form-group select{
  width:100%;border:1.5px solid var(--border);border-radius:8px;padding:10px 13px;
  font-size:13px;font-family:var(--font-b);color:var(--text);background:#FAFAFA;outline:none;transition:all .2s;
}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{border-color:var(--orange);background:#fff;}
.form-group textarea{height:80px;resize:vertical;}
.form-span2{grid-column:1/-1;}
.form-actions{display:flex;gap:12px;margin-top:24px;}

/* TOGGLE SWITCH */
.toggle{position:relative;display:inline-flex;align-items:center;cursor:pointer;gap:8px;}
.toggle input{opacity:0;width:0;height:0;}
.toggle-slider{width:38px;height:20px;border-radius:10px;background:#D1D5DB;transition:.3s;position:relative;}
.toggle-slider::before{content:'';position:absolute;width:16px;height:16px;border-radius:50%;background:#fff;top:2px;left:2px;transition:.3s;}
.toggle input:checked+.toggle-slider{background:var(--orange);}
.toggle input:checked+.toggle-slider::before{transform:translateX(18px);}

/* FILTER BAR */
.filter-bar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:20px;}
.filter-bar input,.filter-bar select{border:1.5px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-family:var(--font-b);outline:none;background:#fff;transition:border-color .2s;}
.filter-bar input:focus,.filter-bar select:focus{border-color:var(--orange);}
.filter-bar .btn-sm{padding:8px 16px;}

/* MENU IMAGE */
.menu-thumb{width:48px;height:48px;border-radius:8px;object-fit:cover;}

/* ALERT */
.alert-success{background:#D1FAE5;border:1px solid #6EE7B7;color:#065F46;border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:20px;}
.alert-error{background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:20px;}

/* PAGINATION */
.pagination{display:flex;gap:6px;padding:16px 24px;}
.pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;font-size:13px;border:1.5px solid var(--border);}
.pagination a{color:var(--text-md);transition:all .2s;}
.pagination a:hover{border-color:var(--orange);color:var(--orange);}
.pagination .active span{background:var(--orange);color:#fff;border-color:var(--orange);}
</style>
@stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">☕</div>
        <span class="sidebar-logo-text">Kedai Kopi</span>
    </div>

    <div class="sidebar-label">Main Menu</div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.menu') }}" class="{{ request()->routeIs('admin.menu*') ? 'active' : '' }}">
                <span class="nav-icon">🍽️</span> Menu
            </a>
        </li>
        <li>
            <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Pesanan
                @if($pendingCount = \App\Models\Order::where('status','pending')->count())
                    <span style="margin-left:auto;background:var(--orange);color:#fff;border-radius:10px;padding:1px 7px;font-size:11px;">{{ $pendingCount }}</span>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Users
            </a>
        </li>
    </ul>

    <div class="sidebar-label">Website</div>
    <ul class="sidebar-nav">
        <li><a href="{{ route('home') }}" target="_blank"><span class="nav-icon">🌐</span> Lihat Website</a></li>
    </ul>

    <div class="sidebar-bottom">
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div class="sidebar-user-info">
                <div class="name">{{ Auth::user()->name }}</div>
                <div class="role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">🚪 Logout</button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="admin-main">
    <header class="admin-topbar">
        <div class="topbar-title">@yield('title', 'Dashboard')</div>
        <div class="topbar-right">
            @if(session('success'))
                <span class="topbar-badge">✅ {{ session('success') }}</span>
            @endif
            <span style="font-size:13px;color:var(--text-lt);">{{ now()->format('d M Y') }}</span>
        </div>
    </header>

    <div class="admin-content">
        @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif
        @yield('content')
    </div>
</div>

<script>
// Auto-dismiss alerts
document.querySelectorAll('.alert-success,.alert-error').forEach(el=>{
    setTimeout(()=>el.style.display='none',4000);
});
</script>
@stack('scripts')
</body>
</html>
