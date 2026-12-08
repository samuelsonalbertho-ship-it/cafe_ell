<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Brewora') — Coffee Shop</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☕</text></svg>">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#05050d;--bg2:#0c0c18;--bg3:#141420;--bg4:#1c1c28;--amber:#c8830a;--amber2:#e8a020;--amber3:#ffc845;--text:#f0ece4;--text2:#9e9282;--text3:#5c5248;--border:#202030;--border2:#2e2e42;--green:#1fa86e;--red:#d94050;--card:rgba(12,12,24,.9);--radius:16px;--radius2:10px;font-family:'DM Sans',sans-serif;}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--bg);color:var(--text);min-height:100vh}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 50% -20%,rgba(200,131,10,.08),transparent 70%),radial-gradient(ellipse at 80% 100%,rgba(45,127,255,.04),transparent 50%);pointer-events:none;z-index:0}

/* NAVBAR */
.navbar{background:rgba(5,5,13,.85);border-bottom:1px solid var(--border);padding:14px 28px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100;backdrop-filter:blur(20px)}
.logo{font-family:'Playfair Display',serif;font-size:22px;color:var(--amber3);font-weight:700;display:flex;align-items:center;gap:8px;text-decoration:none}
.nav-links{display:flex;gap:4px}
.nav-link{padding:8px 14px;border-radius:var(--radius2);font-size:13px;color:var(--text2);text-decoration:none;transition:.2s;display:flex;align-items:center;gap:6px}
.nav-link:hover{background:var(--bg3);color:var(--text)}
.nav-link.active{background:rgba(200,131,10,.15);color:var(--amber3)}
.navbar-right{display:flex;align-items:center;gap:10px}
.cart-btn{padding:8px 16px;background:linear-gradient(135deg,var(--amber),var(--amber2));color:#000;border-radius:20px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;display:flex;align-items:center;gap:6px;border:none;transition:.2s}
.cart-btn:hover{opacity:.9;transform:translateY(-1px)}
.cart-count{background:#000;color:var(--amber3);border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700}
.user-pill{display:flex;align-items:center;gap:7px;padding:6px 12px;background:var(--bg3);border:1px solid var(--border);border-radius:20px;font-size:12.5px}
.avatar-sm{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--amber),var(--amber2));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#000}
.logout-link{padding:7px 12px;border-radius:var(--radius2);font-size:12px;color:var(--red);cursor:pointer;background:rgba(217,64,80,.08);border:1px solid rgba(217,64,80,.2);transition:.2s;text-decoration:none}

.content{position:relative;z-index:1;min-height:calc(100vh - 66px)}
.alert{padding:12px 16px;border-radius:var(--radius2);margin-bottom:20px;font-size:13.5px;border:1px solid;display:flex;align-items:center;gap:8px}
.alert-success{background:rgba(31,168,110,.1);border-color:rgba(31,168,110,.25);color:#4ade80}
.alert-error{background:rgba(217,64,80,.1);border-color:rgba(217,64,80,.25);color:#f87171}

.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
.b-green{background:rgba(31,168,110,.12);color:#4ade80;border:1px solid rgba(31,168,110,.2)}
.b-amber{background:rgba(200,131,10,.12);color:var(--amber3);border:1px solid rgba(200,131,10,.2)}
.b-red{background:rgba(217,64,80,.12);color:#f87171;border:1px solid rgba(217,64,80,.2)}
.b-blue{background:rgba(45,127,255,.12);color:#60a5fa;border:1px solid rgba(45,127,255,.2)}
.btn{padding:9px 18px;border-radius:var(--radius2);cursor:pointer;font-size:13px;font-weight:500;transition:.2s;border:none;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.btn-primary{background:linear-gradient(135deg,var(--amber),var(--amber2));color:#000;font-weight:600}
.btn-primary:hover{opacity:.9;box-shadow:0 4px 16px rgba(200,131,10,.3);transform:translateY(-1px)}
.btn-secondary{background:var(--bg3);color:var(--text);border:1px solid var(--border)}
.btn-sm{padding:6px 12px;font-size:12px}
.form-input,.form-select,.form-textarea{width:100%;padding:10px 14px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius2);color:var(--text);font-size:13px;font-family:'DM Sans',sans-serif;transition:.2s;outline:none}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(200,131,10,.1)}
.form-label{font-size:11.5px;color:var(--text2);margin-bottom:6px;display:block;font-weight:500}
.form-group{margin-bottom:14px}
.flex-between{display:flex;justify-content:space-between;align-items:center}
::-webkit-scrollbar{width:4px}::-webkit-scrollbar-thumb{background:var(--border2);border-radius:4px}
#toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--bg2);border:1px solid var(--green);border-radius:var(--radius2);padding:12px 20px;color:#4ade80;font-size:13px;z-index:9999;opacity:0;transition:.3s;pointer-events:none}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
</style>
</head>
<body>
<nav class="navbar">
  <a href="{{ route('pelanggan.dashboard') }}" class="logo">☕ Brewora</a>
  <div class="nav-links">
    <a href="{{ route('pelanggan.dashboard') }}" class="nav-link {{ request()->routeIs('pelanggan.dashboard')?'active':'' }}">🏠 Beranda</a>
    <a href="{{ route('pelanggan.menu') }}" class="nav-link {{ request()->routeIs('pelanggan.menu')?'active':'' }}">☕ Menu</a>
    <a href="{{ route('pelanggan.riwayat') }}" class="nav-link {{ request()->routeIs('pelanggan.riwayat')?'active':'' }}">📜 Pesanan Saya</a>
  </div>
  <div class="navbar-right">
    <a href="{{ route('pelanggan.cart') }}" class="cart-btn" id="cart-nav-btn">
      🛒 Keranjang
      <span class="cart-count" id="cart-nav-count">0</span>
    </a>
    <div class="user-pill">
      <div class="avatar-sm">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
      <span style="font-size:13px">{{ Auth::user()->name }}</span>
    </div>
    <form method="POST" action="{{ route('logout') }}" id="logout-form-main">@csrf</form>
    <button type="button" class="logout-link" onclick="showLogoutConfirm()" title="Keluar">⏻</button>
  </div>
</nav>

<div class="content">
  <div style="max-width:1200px;margin:0 auto;padding:28px 24px">
    @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">✗ {{ session('error') }}</div>@endif
    @yield('content')
  </div>
</div>

<div id="toast"></div>
<!-- LOGOUT CONFIRM -->
<div id="logout-overlay" onclick="if(event.target===this)hideLogoutConfirm()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9998;backdrop-filter:blur(4px);align-items:center;justify-content:center">
  <div style="background:#0c0c18;border:1px solid #2e2e42;border-radius:16px;padding:28px 28px 22px;width:320px;box-shadow:0 24px 60px rgba(0,0,0,.5);animation:popIn .25s ease">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
      <div style="width:42px;height:42px;border-radius:50%;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);display:flex;align-items:center;justify-content:center;font-size:18px">⏻</div>
      <div><div style="font-size:15px;font-weight:600;color:#f0ece4">Konfirmasi Logout</div><div style="font-size:12px;color:#5c5248;margin-top:2px">Yakin ingin keluar dari akun?</div></div>
    </div>
    <div style="padding:12px 14px;background:rgba(255,255,255,.03);border:1px solid #202030;border-radius:10px;margin-bottom:18px;display:flex;align-items:center;gap:10px">
      <div id="lc-avatar" style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#c8830a,#ffc845);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#000"></div>
      <div><div id="lc-name" style="font-size:13px;font-weight:500;color:#f0ece4"></div><div id="lc-role" style="font-size:11px;color:#5c5248;text-transform:uppercase;letter-spacing:.5px"></div></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <button onclick="hideLogoutConfirm()" style="padding:10px;background:rgba(255,255,255,.04);border:1px solid #202030;border-radius:10px;color:#9e9282;cursor:pointer;font-size:13px;font-weight:500;font-family:inherit">Batal</button>
      <button onclick="document.getElementById('logout-form-main').submit()" style="padding:10px;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);border-radius:10px;color:#f87171;cursor:pointer;font-size:13px;font-weight:600;font-family:inherit">⏻ Ya, Keluar</button>
    </div>
  </div>
</div>
<style>@keyframes popIn{from{opacity:0;transform:scale(.92) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}</style>
<script>
function showLogoutConfirm(){const u='{{ Auth::user()->name }}';const r='{{ Auth::user()->role }}';document.getElementById('lc-avatar').textContent=u.charAt(0).toUpperCase();document.getElementById('lc-name').textContent=u;document.getElementById('lc-role').textContent=r;document.getElementById('logout-overlay').style.display='flex';}
function hideLogoutConfirm(){document.getElementById('logout-overlay').style.display='none';}
document.addEventListener('keydown',e=>{if(e.key==='Escape')hideLogoutConfirm();});
function showToast(msg,type='success'){const t=document.getElementById('toast');t.textContent=(type==='success'?'✓ ':'✗ ')+msg;t.className='show';setTimeout(()=>t.className='',3000);}
function updateCartNav(){const cart=JSON.parse(localStorage.getItem('brewora_cart')||'{}');const count=Object.values(cart).reduce((s,i)=>s+i.qty,0);document.getElementById('cart-nav-count').textContent=count;}
updateCartNav();
setTimeout(()=>document.querySelectorAll('.alert').forEach(a=>a.style.display='none'),5000);
</script>
@yield('scripts')
</body>
</html>