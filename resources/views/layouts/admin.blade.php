<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Brewora') — Admin</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☕</text></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{
  --bg:#080810;--bg2:#0f0f1a;--bg3:#161625;--bg4:#1e1e30;
  --amber:#c8830a;--amber2:#e8a020;--amber3:#ffc845;--amber-glow:rgba(200,131,10,.15);
  --text:#f0ece4;--text2:#9e9282;--text3:#5c5248;
  --border:#252535;--border2:#333348;
  --green:#1fa86e;--red:#d94050;--blue:#2d7fff;--purple:#7c3aed;
  --card:rgba(15,15,26,.8);--radius:14px;--radius2:10px;
  font-family:'DM Sans',sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 20% 0%, rgba(200,131,10,.06) 0%,transparent 60%),radial-gradient(ellipse at 80% 100%,rgba(45,127,255,.04) 0%,transparent 60%);pointer-events:none;z-index:0}

/* SIDEBAR */
.sidebar{width:260px;background:var(--bg2);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;height:100vh;z-index:100;transition:.3s ease}
.logo-wrap{padding:28px 24px 20px;border-bottom:1px solid var(--border)}
.logo{font-family:'Playfair Display',serif;font-size:24px;color:var(--amber3);font-weight:700;display:flex;align-items:center;gap:10px;letter-spacing:-.3px}
.logo-icon{width:38px;height:38px;background:linear-gradient(135deg,var(--amber),var(--amber3));border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.logo-sub{font-size:10px;color:var(--text3);margin-top:3px;letter-spacing:1.5px;text-transform:uppercase}
.role-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:10px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;margin-top:10px}
.role-admin{background:rgba(200,131,10,.15);color:var(--amber3);border:1px solid rgba(200,131,10,.3)}
.role-kasir{background:rgba(31,168,110,.12);color:#4ade80;border:1px solid rgba(31,168,110,.25)}
.role-pelanggan{background:rgba(124,58,237,.12);color:#a78bfa;border:1px solid rgba(124,58,237,.25)}

.nav{flex:1;padding:16px 12px;overflow-y:auto}
.nav::-webkit-scrollbar{width:3px}.nav::-webkit-scrollbar-thumb{background:var(--border2)}
.nav-section{font-size:9px;letter-spacing:2px;color:var(--text3);padding:14px 14px 6px;text-transform:uppercase;font-weight:500}
.nav-item{display:flex;align-items:center;gap:11px;padding:10px 14px;border-radius:var(--radius2);cursor:pointer;transition:.2s;color:var(--text2);font-size:13.5px;font-weight:400;margin-bottom:2px;text-decoration:none;border:1px solid transparent;position:relative;overflow:hidden}
.nav-item::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(200,131,10,.03));opacity:0;transition:.2s}
.nav-item:hover{background:var(--bg3);color:var(--text);border-color:var(--border)}
.nav-item:hover::before{opacity:1}
.nav-item.active{background:linear-gradient(135deg,rgba(200,131,10,.18),rgba(200,131,10,.05));color:var(--amber3);border-color:rgba(200,131,10,.25)}
.nav-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;background:var(--bg3);flex-shrink:0;transition:.2s}
.nav-item.active .nav-icon{background:rgba(200,131,10,.2)}
.nav-badge{margin-left:auto;background:var(--red);color:white;font-size:10px;padding:2px 7px;border-radius:10px;font-weight:600}

.sidebar-footer{padding:14px;border-top:1px solid var(--border)}
.user-card{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:var(--radius2);background:var(--bg3);border:1px solid var(--border);margin-bottom:10px}
.avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--amber),var(--amber3));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#000;flex-shrink:0}
.user-name{font-size:13px;font-weight:500;line-height:1.3}
.user-role{font-size:10px;color:var(--text3);text-transform:uppercase;letter-spacing:.5px}
.logout-btn{width:100%;padding:9px;background:transparent;border:1px solid rgba(217,64,80,.3);border-radius:var(--radius2);color:var(--red);cursor:pointer;font-size:13px;font-weight:500;transition:.2s;display:flex;align-items:center;justify-content:center;gap:7px}
.logout-btn:hover{background:rgba(217,64,80,.1)}

/* MAIN */
.main{margin-left:260px;min-height:100vh;display:flex;flex-direction:column;position:relative;z-index:1}
.topbar{padding:18px 32px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;background:rgba(8,8,16,.7);backdrop-filter:blur(20px);position:sticky;top:0;z-index:50}
.page-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:600;color:var(--text)}
.page-sub{font-size:12px;color:var(--text2);margin-top:2px}
.topbar-right{display:flex;align-items:center;gap:10px}
.date-pill{padding:6px 14px;background:var(--bg3);border:1px solid var(--border);border-radius:20px;font-size:11.5px;color:var(--text2)}
.notif-btn{width:36px;height:36px;border-radius:50%;background:var(--bg3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;transition:.2s}
.notif-btn:hover{border-color:var(--border2)}
.notif-dot{position:absolute;top:7px;right:7px;width:7px;height:7px;border-radius:50%;background:var(--red);border:2px solid var(--bg)}

.content{padding:28px 32px;flex:1}

/* ALERTS */
.alert{padding:12px 16px;border-radius:var(--radius2);margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:13.5px;border:1px solid}
.alert-success{background:rgba(31,168,110,.1);border-color:rgba(31,168,110,.25);color:#4ade80}
.alert-error{background:rgba(217,64,80,.1);border-color:rgba(217,64,80,.25);color:#f87171}
.alert-warning{background:rgba(200,131,10,.1);border-color:rgba(200,131,10,.25);color:var(--amber3)}

/* CARDS */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;position:relative;overflow:hidden;backdrop-filter:blur(10px);transition:.3s}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px}
.stat-card.c-amber::before{background:linear-gradient(90deg,var(--amber),var(--amber3))}
.stat-card.c-green::before{background:linear-gradient(90deg,#0e6644,var(--green))}
.stat-card.c-red::before{background:linear-gradient(90deg,#7a1020,var(--red))}
.stat-card.c-blue::before{background:linear-gradient(90deg,#1040aa,var(--blue))}
.stat-card.c-purple::before{background:linear-gradient(90deg,#3b1680,var(--purple))}
.stat-card:hover{border-color:var(--border2);transform:translateY(-2px);box-shadow:0 8px 32px rgba(0,0,0,.3)}
.stat-label{font-size:10.5px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px;font-weight:500}
.stat-value{font-size:26px;font-weight:600;font-family:'Playfair Display',serif;color:var(--text);line-height:1}
.stat-sub{font-size:11px;color:var(--text3);margin-top:6px}
.stat-icon{position:absolute;right:18px;top:50%;transform:translateY(-50%);font-size:32px;opacity:.12}
.stat-trend{display:inline-flex;align-items:center;gap:4px;font-size:11px;padding:2px 8px;border-radius:10px;margin-top:6px}
.trend-up{background:rgba(31,168,110,.15);color:#4ade80}
.trend-down{background:rgba(217,64,80,.15);color:#f87171}

/* TABLE */
.table-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;backdrop-filter:blur(10px)}
.table-head{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
.table-title{font-size:14.5px;font-weight:500}
table{width:100%;border-collapse:collapse}
thead th{padding:11px 20px;font-size:10px;letter-spacing:1px;text-transform:uppercase;color:var(--text3);background:var(--bg3);text-align:left;font-weight:500;white-space:nowrap}
tbody td{padding:13px 20px;border-bottom:1px solid var(--border);font-size:13px;color:var(--text);vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover td{background:rgba(255,255,255,.02)}

/* BADGES */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
.b-green{background:rgba(31,168,110,.12);color:#4ade80;border:1px solid rgba(31,168,110,.2)}
.b-amber{background:rgba(200,131,10,.12);color:var(--amber3);border:1px solid rgba(200,131,10,.2)}
.b-red{background:rgba(217,64,80,.12);color:#f87171;border:1px solid rgba(217,64,80,.2)}
.b-blue{background:rgba(45,127,255,.12);color:#60a5fa;border:1px solid rgba(45,127,255,.2)}
.b-purple{background:rgba(124,58,237,.12);color:#a78bfa;border:1px solid rgba(124,58,237,.2)}
.b-gray{background:rgba(255,255,255,.06);color:var(--text2);border:1px solid var(--border)}

/* BUTTONS */
.btn{padding:9px 18px;border-radius:var(--radius2);cursor:pointer;font-size:13px;font-weight:500;transition:.2s;border:none;display:inline-flex;align-items:center;gap:6px;text-decoration:none;line-height:1}
.btn-primary{background:linear-gradient(135deg,var(--amber),var(--amber2));color:#000;font-weight:600}
.btn-primary:hover{opacity:.9;transform:translateY(-1px);box-shadow:0 4px 16px rgba(200,131,10,.3)}
.btn-secondary{background:var(--bg3);color:var(--text);border:1px solid var(--border)}
.btn-secondary:hover{border-color:var(--border2);background:var(--bg4)}
.btn-danger{background:rgba(217,64,80,.12);color:#f87171;border:1px solid rgba(217,64,80,.2)}
.btn-danger:hover{background:rgba(217,64,80,.22)}
.btn-green{background:rgba(31,168,110,.12);color:#4ade80;border:1px solid rgba(31,168,110,.2)}
.btn-green:hover{background:rgba(31,168,110,.22)}
.btn-sm{padding:6px 12px;font-size:12px}
.btn-xs{padding:4px 9px;font-size:11px;border-radius:7px}

/* FORMS */
.form-group{margin-bottom:16px}
.form-label{font-size:11.5px;color:var(--text2);margin-bottom:6px;display:block;font-weight:500;letter-spacing:.2px}
.form-input,.form-select,.form-textarea{width:100%;padding:10px 14px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius2);color:var(--text);font-size:13px;font-family:'DM Sans',sans-serif;transition:.2s;outline:none}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(200,131,10,.1)}
.form-textarea{resize:vertical;min-height:80px}
.form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='%239e9282' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center}
.form-error{font-size:11.5px;color:#f87171;margin-top:4px}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:1000;display:none;align-items:center;justify-content:center;backdrop-filter:blur(6px)}
.modal-overlay.open{display:flex}
.modal{background:var(--bg2);border:1px solid var(--border2);border-radius:18px;padding:28px;width:520px;max-height:85vh;overflow-y:auto;max-width:90vw;box-shadow:0 32px 80px rgba(0,0,0,.5)}
.modal-title{font-family:'Playfair Display',serif;font-size:19px;margin-bottom:22px;display:flex;justify-content:space-between;align-items:center;padding-bottom:16px;border-bottom:1px solid var(--border)}
.modal-close{cursor:pointer;color:var(--text3);font-size:18px;background:none;border:none;transition:.2s}
.modal-close:hover{color:var(--text)}

/* CHART */
.chart-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px)}
.chart-title{font-size:13.5px;font-weight:500;margin-bottom:16px;color:var(--text2)}

/* PAGINATION */
.pagination{display:flex;gap:6px;align-items:center;margin-top:20px}
.page-link{padding:7px 12px;background:var(--bg3);border:1px solid var(--border);border-radius:8px;color:var(--text2);font-size:12.5px;cursor:pointer;transition:.2s;text-decoration:none}
.page-link:hover{border-color:var(--amber);color:var(--amber3)}
.page-link.active{background:var(--amber);color:#000;border-color:var(--amber);font-weight:600}

/* TOGGLE */
.toggle-wrap{display:flex;align-items:center;gap:10px}
.toggle{position:relative;width:44px;height:24px;flex-shrink:0}
.toggle input{opacity:0;width:0;height:0}
.slider{position:absolute;cursor:pointer;inset:0;background:var(--bg4);border:1px solid var(--border2);border-radius:24px;transition:.3s}
.slider::before{content:'';position:absolute;width:18px;height:18px;left:2px;top:2px;background:#fff;border-radius:50%;transition:.3s;box-shadow:0 1px 4px rgba(0,0,0,.3)}
input:checked+.slider{background:linear-gradient(135deg,var(--amber),var(--amber2));border-color:var(--amber)}
input:checked+.slider::before{transform:translateX(20px)}

/* SEARCH */
.search-wrap{position:relative}
.search-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text3);font-size:14px;pointer-events:none}
.search-input{padding-left:36px!important}

/* GRID HELPERS */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.flex{display:flex;align-items:center}
.flex-between{display:flex;justify-content:space-between;align-items:center}
.gap-2{gap:8px}.gap-3{gap:12px}.gap-4{gap:16px}
.mb-4{margin-bottom:16px}.mb-6{margin-bottom:24px}.mt-4{margin-top:16px}

/* SCROLLBAR */
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--border2);border-radius:5px}

/* TOAST */
#toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--bg2);border:1px solid var(--green);border-radius:var(--radius2);padding:12px 20px;color:#4ade80;font-size:13px;z-index:9999;opacity:0;transition:.3s;pointer-events:none;display:flex;align-items:center;gap:8px;box-shadow:0 8px 32px rgba(0,0,0,.3)}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
#toast.error{border-color:var(--red);color:#f87171}
</style>
</head>
<body>
<div class="sidebar">
  <div class="logo-wrap">
    <div class="logo">
      <div class="logo-icon">☕</div>
      <div>
        <div>Brewora</div>
        <div class="logo-sub">Coffee System</div>
      </div>
    </div>
    <span class="role-pill role-{{ Auth::user()->role }}">{{ ucfirst(Auth::user()->role) }}</span>
  </div>

  <nav class="nav">
    <div class="nav-section">Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <div class="nav-icon">📊</div><span>Dashboard</span>
    </a>

    <div class="nav-section">Manajemen</div>
    <a href="{{ route('admin.menu.index') }}" class="nav-item {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
      <div class="nav-icon">☕</div><span>Kelola Menu</span>
    </a>
    <a href="{{ route('admin.user.index') }}" class="nav-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
      <div class="nav-icon">👥</div><span>Kelola User</span>
    </a>
    <a href="{{ route('admin.metode.index') }}" class="nav-item {{ request()->routeIs('admin.metode.*') ? 'active' : '' }}">
      <div class="nav-icon">💳</div><span>Metode Pembayaran</span>
    </a>

    <div class="nav-section">Laporan & Akses</div>

<a href="{{ route('admin.rating') }}" class="nav-item {{ request()->routeIs('admin.rating*') ? 'active' : '' }}">
    <div class="nav-icon">⭐</div><span>Rating & Ulasan</span>
</a>

<a href="{{ route('admin.permission') }}" class="nav-item {{ request()->routeIs('admin.role-permission.*') ? 'active' : '' }}">
        <div class="nav-icon">🔐</div><span>Kelola Akses</span>
    </a>
  </nav>

<a href="{{ route('admin.laporan') }}" class="nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
    <div class="nav-icon">📈</div><span>Laporan</span>
</a>

  <div class="sidebar-footer">
    <div class="user-card">
      <div class="avatar">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
      <div>
        <div class="user-name">{{ Auth::user()->name }}</div>
        <div class="user-role">{{ Auth::user()->role }}</div>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}" id="logout-form-main">
      @csrf
    </form>
    <button type="button" class="logout-btn" onclick="showLogoutConfirm()">⏻ Keluar</button>
  </div>
</div>

<div class="main">
  <div class="topbar">
    <div>
      <div class="page-title">@yield('page-title','Dashboard')</div>
      <div class="page-sub">@yield('page-sub','Selamat datang kembali 👋')</div>
    </div>
    <div class="topbar-right">
      <div class="date-pill">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
      @php $pending = \App\Models\Transaksi::where('status','pending')->count() @endphp
      @if($pending > 0)
      <div style="display:flex;align-items:center;gap:6px;padding:6px 12px;background:rgba(200,131,10,.1);border:1px solid rgba(200,131,10,.2);border-radius:20px;font-size:11.5px;color:var(--amber3)">
        🔔 {{ $pending }} pesanan pending
      </div>
      @endif
    </div>
  </div>

  <div class="content">
    @if(session('success'))
      <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    @yield('content')
  </div>
</div>

<div id="toast"></div>

<!-- LOGOUT CONFIRM POPUP -->
<div id="logout-overlay" onclick="if(event.target===this)hideLogoutConfirm()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9998;backdrop-filter:blur(4px);align-items:center;justify-content:center">
  <div style="background:#0f0f1a;border:1px solid #333348;border-radius:16px;padding:28px 28px 22px;width:320px;box-shadow:0 24px 60px rgba(0,0,0,.5);animation:popIn .25s ease">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
      <div style="width:42px;height:42px;border-radius:50%;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0">⏻</div>
      <div>
        <div style="font-size:15px;font-weight:600;color:#f0ece4">Konfirmasi Logout</div>
        <div style="font-size:12px;color:#5c5248;margin-top:2px">Yakin ingin keluar dari sistem?</div>
      </div>
    </div>
    <div style="padding:12px 14px;background:rgba(255,255,255,.03);border:1px solid #252535;border-radius:10px;margin-bottom:18px;display:flex;align-items:center;gap:10px">
      <div id="lc-avatar" style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#c8830a,#ffc845);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#000"></div>
      <div>
        <div id="lc-name" style="font-size:13px;font-weight:500;color:#f0ece4"></div>
        <div id="lc-role" style="font-size:11px;color:#5c5248;text-transform:uppercase;letter-spacing:.5px"></div>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <button onclick="hideLogoutConfirm()" style="padding:10px;background:rgba(255,255,255,.04);border:1px solid #252535;border-radius:10px;color:#9e9282;cursor:pointer;font-size:13px;font-weight:500;font-family:inherit;transition:.2s" onmouseover="this.style.background='rgba(255,255,255,.08)'" onmouseout="this.style.background='rgba(255,255,255,.04)'">Batal</button>
      <button onclick="document.getElementById('logout-form-main').submit()" style="padding:10px;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);border-radius:10px;color:#f87171;cursor:pointer;font-size:13px;font-weight:600;font-family:inherit;transition:.2s" onmouseover="this.style.background='rgba(217,64,80,.28)'" onmouseout="this.style.background='rgba(217,64,80,.15)'">⏻ Ya, Keluar</button>
    </div>
  </div>
</div>
<style>
@keyframes popIn{from{opacity:0;transform:scale(.92) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}
</style>
<script>
function showLogoutConfirm(){
  const user='{{ Auth::user()->name }}';
  const role='{{ Auth::user()->role }}';
  document.getElementById('lc-avatar').textContent=user.charAt(0).toUpperCase();
  document.getElementById('lc-name').textContent=user;
  document.getElementById('lc-role').textContent=role;
  const ov=document.getElementById('logout-overlay');
  ov.style.display='flex';
}
function hideLogoutConfirm(){
  document.getElementById('logout-overlay').style.display='none';
}
document.addEventListener('keydown',e=>{if(e.key==='Escape')hideLogoutConfirm();});
function showToast(msg, type='success'){
  const t=document.getElementById('toast');
  t.textContent=(type==='success'?'✓ ':' ✗ ')+msg;
  t.className='show'+(type==='error'?' error':'');
  setTimeout(()=>t.className='',3000);
}
setTimeout(()=>{ document.querySelectorAll('.alert').forEach(a=>a.style.display='none') }, 5000);
</script>
@yield('scripts')
</body>
</html>