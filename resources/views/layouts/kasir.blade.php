<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Kasir') — Brewora</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☕</text></svg>">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#080810;--bg2:#0f0f1a;--bg3:#161625;--bg4:#1e1e30;--amber:#c8830a;--amber2:#e8a020;--amber3:#ffc845;--text:#f0ece4;--text2:#9e9282;--text3:#5c5248;--border:#252535;--border2:#333348;--green:#1fa86e;--red:#d94050;--blue:#2d7fff;--card:rgba(15,15,26,.8);--radius:14px;--radius2:10px;font-family:'DM Sans',sans-serif;}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--bg);color:var(--text);min-height:100vh;display:flex;flex-direction:column}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 10% 0%,rgba(200,131,10,.05),transparent 60%);pointer-events:none}

.topbar{background:var(--bg2);border-bottom:1px solid var(--border);padding:14px 28px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100;backdrop-filter:blur(20px)}
.logo{font-family:'Playfair Display',serif;font-size:20px;color:var(--amber3);font-weight:700;display:flex;align-items:center;gap:8px}
.logo-badge{background:rgba(31,168,110,.15);color:#4ade80;border:1px solid rgba(31,168,110,.25);padding:3px 10px;border-radius:20px;font-size:10px;letter-spacing:.8px;text-transform:uppercase;font-family:'DM Sans',sans-serif;font-weight:600}
.nav-links{display:flex;gap:4px}
.nav-link{padding:8px 14px;border-radius:var(--radius2);font-size:13px;color:var(--text2);text-decoration:none;transition:.2s;display:flex;align-items:center;gap:6px}
.nav-link:hover{background:var(--bg3);color:var(--text)}
.nav-link.active{background:rgba(200,131,10,.15);color:var(--amber3)}
.topbar-right{display:flex;align-items:center;gap:10px}
.user-pill{display:flex;align-items:center;gap:8px;padding:6px 12px;background:var(--bg3);border:1px solid var(--border);border-radius:20px;font-size:12.5px}
.avatar-sm{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--amber),var(--amber2));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#000}
.logout-link{padding:7px 14px;border-radius:var(--radius2);font-size:12.5px;color:var(--red);cursor:pointer;background:rgba(217,64,80,.08);border:1px solid rgba(217,64,80,.2);transition:.2s;text-decoration:none}
.logout-link:hover{background:rgba(217,64,80,.15)}

.content{flex:1;padding:24px 28px}
.alert{padding:12px 16px;border-radius:var(--radius2);margin-bottom:20px;font-size:13.5px;border:1px solid;display:flex;align-items:center;gap:8px}
.alert-success{background:rgba(31,168,110,.1);border-color:rgba(31,168,110,.25);color:#4ade80}
.alert-error{background:rgba(217,64,80,.1);border-color:rgba(217,64,80,.25);color:#f87171}

/* Reuse all admin CSS utility classes */
.table-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;backdrop-filter:blur(10px)}
.table-head{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
.table-title{font-size:14.5px;font-weight:500}
table{width:100%;border-collapse:collapse}
thead th{padding:11px 20px;font-size:10px;letter-spacing:1px;text-transform:uppercase;color:var(--text3);background:var(--bg3);text-align:left;font-weight:500}
tbody td{padding:13px 20px;border-bottom:1px solid var(--border);font-size:13px;vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover td{background:rgba(255,255,255,.02)}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
.b-green{background:rgba(31,168,110,.12);color:#4ade80;border:1px solid rgba(31,168,110,.2)}
.b-amber{background:rgba(200,131,10,.12);color:var(--amber3);border:1px solid rgba(200,131,10,.2)}
.b-red{background:rgba(217,64,80,.12);color:#f87171;border:1px solid rgba(217,64,80,.2)}
.b-blue{background:rgba(45,127,255,.12);color:#60a5fa;border:1px solid rgba(45,127,255,.2)}
.b-purple{background:rgba(124,58,237,.12);color:#a78bfa;border:1px solid rgba(124,58,237,.2)}
.b-gray{background:rgba(255,255,255,.06);color:var(--text2);border:1px solid var(--border)}
.btn{padding:9px 18px;border-radius:var(--radius2);cursor:pointer;font-size:13px;font-weight:500;transition:.2s;border:none;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.btn-primary{background:linear-gradient(135deg,var(--amber),var(--amber2));color:#000;font-weight:600}
.btn-primary:hover{opacity:.9;box-shadow:0 4px 16px rgba(200,131,10,.3)}
.btn-secondary{background:var(--bg3);color:var(--text);border:1px solid var(--border)}
.btn-secondary:hover{border-color:var(--border2)}
.btn-danger{background:rgba(217,64,80,.12);color:#f87171;border:1px solid rgba(217,64,80,.2)}
.btn-green{background:rgba(31,168,110,.12);color:#4ade80;border:1px solid rgba(31,168,110,.2)}
.btn-sm{padding:6px 12px;font-size:12px}.btn-xs{padding:4px 9px;font-size:11px;border-radius:7px}
.form-input,.form-select,.form-textarea{width:100%;padding:10px 14px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius2);color:var(--text);font-size:13px;font-family:'DM Sans',sans-serif;transition:.2s;outline:none}
.form-input:focus,.form-select:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(200,131,10,.1)}
.form-label{font-size:11.5px;color:var(--text2);margin-bottom:6px;display:block;font-weight:500}
.form-group{margin-bottom:14px}
.flex-between{display:flex;justify-content:space-between;align-items:center}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.mb-4{margin-bottom:16px}.mb-6{margin-bottom:24px}.mt-4{margin-top:16px}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:1000;display:none;align-items:center;justify-content:center;backdrop-filter:blur(6px)}
.modal-overlay.open{display:flex}
.modal{background:var(--bg2);border:1px solid var(--border2);border-radius:18px;padding:28px;width:500px;max-height:85vh;overflow-y:auto;max-width:90vw}
.modal-title{font-family:'Playfair Display',serif;font-size:18px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;padding-bottom:14px;border-bottom:1px solid var(--border)}
.modal-close{cursor:pointer;color:var(--text3);font-size:18px;background:none;border:none}
#toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--bg2);border:1px solid var(--green);border-radius:var(--radius2);padding:12px 20px;color:#4ade80;font-size:13px;z-index:9999;opacity:0;transition:.3s;pointer-events:none;display:flex;align-items:center;gap:8px}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-thumb{background:var(--border2);border-radius:5px}
</style>
</head>
<body>
<div class="topbar">
  <div style="display:flex;align-items:center;gap:20px">
    <div class="logo">☕ Brewora <span class="logo-badge">Kasir</span></div>
    <nav class="nav-links">
      <a href="{{ route('kasir.dashboard') }}" class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
      <a href="{{ route('kasir.pos') }}" class="nav-link {{ request()->routeIs('kasir.pos') ? 'active' : '' }}">🛒 POS</a>
      <a href="{{ route('kasir.pesanan-masuk') }}" class="nav-link {{ request()->routeIs('kasir.pesanan-masuk') ? 'active' : '' }}">
        🔔 Pesanan
        @php $pending = \App\Models\Transaksi::where('status','pending')->count() @endphp
        @if($pending > 0)<span style="background:var(--red);color:white;border-radius:50%;width:18px;height:18px;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:700">{{ $pending }}</span>@endif
      </a>
      <a href="{{ route('kasir.transaksi') }}" class="nav-link {{ request()->routeIs('kasir.transaksi') ? 'active' : '' }}">📋 Riwayat</a>
    </nav>
  </div>
  <div class="topbar-right">
    <div class="user-pill">
      <div class="avatar-sm">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
      <span>{{ Auth::user()->name }}</span>
    </div>
    <form method="POST" action="{{ route('logout') }}" id="logout-form-main">@csrf</form>
    <button type="button" class="logout-link" onclick="showLogoutConfirm()">⏻ Keluar</button>
  </div>
</div>

<div class="content">
  @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert alert-error">✗ {{ session('error') }}</div>@endif
  @yield('content')
</div>

<div id="toast"></div>
<!-- LOGOUT CONFIRM -->
<div id="logout-overlay" onclick="if(event.target===this)hideLogoutConfirm()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9998;backdrop-filter:blur(4px);align-items:center;justify-content:center">
  <div style="background:#0f0f1a;border:1px solid #333348;border-radius:16px;padding:28px 28px 22px;width:320px;box-shadow:0 24px 60px rgba(0,0,0,.5);animation:popIn .25s ease">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
      <div style="width:42px;height:42px;border-radius:50%;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);display:flex;align-items:center;justify-content:center;font-size:18px">⏻</div>
      <div><div style="font-size:15px;font-weight:600;color:#f0ece4">Konfirmasi Logout</div><div style="font-size:12px;color:#5c5248;margin-top:2px">Yakin ingin keluar dari sistem?</div></div>
    </div>
    <div style="padding:12px 14px;background:rgba(255,255,255,.03);border:1px solid #252535;border-radius:10px;margin-bottom:18px;display:flex;align-items:center;gap:10px">
      <div id="lc-avatar" style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#1fa86e,#4ade80);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#000"></div>
      <div><div id="lc-name" style="font-size:13px;font-weight:500;color:#f0ece4"></div><div id="lc-role" style="font-size:11px;color:#5c5248;text-transform:uppercase;letter-spacing:.5px"></div></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <button onclick="hideLogoutConfirm()" style="padding:10px;background:rgba(255,255,255,.04);border:1px solid #252535;border-radius:10px;color:#9e9282;cursor:pointer;font-size:13px;font-weight:500;font-family:inherit">Batal</button>
      <button onclick="document.getElementById('logout-form-main').submit()" style="padding:10px;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);border-radius:10px;color:#f87171;cursor:pointer;font-size:13px;font-weight:600;font-family:inherit">⏻ Ya, Keluar</button>
    </div>
  </div>
</div>
<style>@keyframes popIn{from{opacity:0;transform:scale(.92) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}</style>
<script>
function showLogoutConfirm(){const u='{{ Auth::user()->name }}';const r='{{ Auth::user()->role }}';document.getElementById('lc-avatar').textContent=u.charAt(0).toUpperCase();document.getElementById('lc-name').textContent=u;document.getElementById('lc-role').textContent=r;document.getElementById('logout-overlay').style.display='flex';}
function hideLogoutConfirm(){document.getElementById('logout-overlay').style.display='none';}
document.addEventListener('keydown',e=>{if(e.key==='Escape')hideLogoutConfirm();});
function showToast(msg,type='success'){const t=document.getElementById('toast');t.innerHTML=(type==='success'?'✓ ':'✗ ')+msg;t.className='show';setTimeout(()=>t.className='',3000);}
setTimeout(()=>document.querySelectorAll('.alert').forEach(a=>a.style.display='none'),5000);
</script>
@yield('scripts')
</body>
</html>