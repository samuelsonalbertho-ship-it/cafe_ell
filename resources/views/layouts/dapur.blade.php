<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dapur') — Brewora Kitchen</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍳</text></svg>">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#05080f;--bg2:#0a0f1c;--bg3:#111827;--bg4:#1a2235;
  --amber:#c8830a;--amber2:#e8a020;--amber3:#ffc845;
  --green:#0ea55a;--green2:#16c76b;--green3:#4ade80;
  --red:#d94050;--blue:#2d7fff;--purple:#7c3aed;
  --text:#eef2f7;--text2:#8fa3c0;--text3:#4a6080;
  --border:#1c2a3e;--border2:#263548;
  --card:rgba(10,15,28,.85);--radius:14px;--radius2:10px;
  font-family:'DM Sans',sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--text);min-height:100vh;display:flex;flex-direction:column;overflow-x:hidden}
body::before{content:'';position:fixed;inset:0;background:
  radial-gradient(ellipse at 0% 0%,rgba(14,165,90,.06) 0%,transparent 50%),
  radial-gradient(ellipse at 100% 100%,rgba(200,131,10,.05) 0%,transparent 50%);
  pointer-events:none;z-index:0}
body::after{content:'';position:fixed;inset:0;
  background-image:linear-gradient(rgba(14,165,90,.012) 1px,transparent 1px),linear-gradient(90deg,rgba(14,165,90,.012) 1px,transparent 1px);
  background-size:40px 40px;pointer-events:none;z-index:0}

/* ── TOPBAR ── */
.topbar{position:sticky;top:0;z-index:200;background:rgba(10,15,28,.92);
  border-bottom:1px solid var(--border);backdrop-filter:blur(20px);
  padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between}
.topbar-left{display:flex;align-items:center;gap:20px}
.logo{display:flex;align-items:center;gap:10px;text-decoration:none}
.logo-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--green),var(--green2));
  border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.logo-text{font-family:'Playfair Display',serif;font-size:18px;color:var(--amber3);font-weight:700}
.logo-badge{background:rgba(14,165,90,.18);color:var(--green3);border:1px solid rgba(14,165,90,.3);
  padding:2px 10px;border-radius:20px;font-size:10px;letter-spacing:.8px;text-transform:uppercase;font-weight:600}
.nav-links{display:flex;gap:2px}
.nav-link{padding:7px 14px;border-radius:var(--radius2);font-size:13px;color:var(--text2);
  text-decoration:none;transition:.2s;display:flex;align-items:center;gap:6px;border:1px solid transparent}
.nav-link:hover{background:var(--bg3);color:var(--text);border-color:var(--border)}
.nav-link.active{background:rgba(14,165,90,.15);color:var(--green3);border-color:rgba(14,165,90,.25)}

.topbar-right{display:flex;align-items:center;gap:10px}
.user-pill{display:flex;align-items:center;gap:8px;padding:5px 12px;
  background:var(--bg3);border:1px solid var(--border);border-radius:20px;font-size:12.5px}
.avatar-sm{width:28px;height:28px;border-radius:50%;
  background:linear-gradient(135deg,var(--green),var(--green2));
  display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff}
.time-pill{padding:5px 12px;background:var(--bg3);border:1px solid var(--border);
  border-radius:20px;font-size:12px;color:var(--text2);font-variant-numeric:tabular-nums}
.logout-btn{padding:6px 14px;border-radius:var(--radius2);font-size:12.5px;
  color:var(--red);background:rgba(217,64,80,.08);border:1px solid rgba(217,64,80,.2);
  cursor:pointer;transition:.2s;font-family:'DM Sans',sans-serif}
.logout-btn:hover{background:rgba(217,64,80,.18)}

/* ── CONTENT ── */
.content{flex:1;padding:24px 28px;position:relative;z-index:1}

/* ── ALERTS ── */
.alert{padding:12px 16px;border-radius:var(--radius2);margin-bottom:18px;
  font-size:13.5px;border:1px solid;display:flex;align-items:center;gap:10px;
  animation:slideDown .3s ease}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.alert-success{background:rgba(14,165,90,.1);border-color:rgba(14,165,90,.3);color:var(--green3)}
.alert-error{background:rgba(217,64,80,.1);border-color:rgba(217,64,80,.3);color:#f87171}
.alert-warning{background:rgba(200,131,10,.1);border-color:rgba(200,131,10,.3);color:var(--amber3)}

/* ── BADGES ── */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
.b-green{background:rgba(14,165,90,.15);color:var(--green3);border:1px solid rgba(14,165,90,.25)}
.b-amber{background:rgba(200,131,10,.15);color:var(--amber3);border:1px solid rgba(200,131,10,.25)}
.b-blue{background:rgba(45,127,255,.15);color:#60a5fa;border:1px solid rgba(45,127,255,.25)}
.b-red{background:rgba(217,64,80,.15);color:#f87171;border:1px solid rgba(217,64,80,.25)}
.b-gray{background:rgba(255,255,255,.06);color:var(--text2);border:1px solid var(--border)}

/* ── TOAST ── */
#toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);
  background:var(--bg2);border:1px solid var(--green);border-radius:var(--radius2);
  padding:12px 20px;color:var(--green3);font-size:13px;z-index:9999;
  opacity:0;transition:.35s;pointer-events:none;display:flex;align-items:center;gap:8px;
  box-shadow:0 8px 32px rgba(0,0,0,.4);white-space:nowrap}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
#toast.error{border-color:var(--red);color:#f87171}

/* ── SCROLLBAR ── */
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-thumb{background:var(--border2);border-radius:5px}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <div class="topbar-left">
    <a href="{{ route('dapur.dashboard') }}" class="logo">
      <div class="logo-icon">🍳</div>
      <span class="logo-text">Brewora</span>
      <span class="logo-badge">Dapur</span>
    </a>
    <nav class="nav-links">
      <a href="{{ route('dapur.dashboard') }}"
         class="nav-link {{ request()->routeIs('dapur.dashboard') ? 'active' : '' }}">
        📋 Dashboard
      </a>
      <a href="{{ route('dapur.laporan') }}"
         class="nav-link {{ request()->routeIs('dapur.laporan') ? 'active' : '' }}">
        📊 Laporan Harian
      </a>
    </nav>
  </div>

  <div class="topbar-right">
    <div class="time-pill" id="live-clock">--:--:--</div>
    <div class="user-pill">
      <div class="avatar-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
      <span>{{ Auth::user()->name }}</span>
    </div>
    <form method="POST" action="{{ route('logout') }}" id="logout-form-main">@csrf</form>
    <button type="button" class="logout-btn" onclick="showLogoutConfirm()">⏻ Keluar</button>
  </div>
</div>

<!-- CONTENT -->
<div class="content">
  @if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-error">✗ {{ session('error') }}</div>
  @endif

  @yield('content')
</div>

<div id="toast"></div>
<!-- LOGOUT CONFIRM -->
<div id="logout-overlay" onclick="if(event.target===this)hideLogoutConfirm()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9998;backdrop-filter:blur(4px);align-items:center;justify-content:center">
  <div style="background:#0a0f1c;border:1px solid #263548;border-radius:16px;padding:28px 28px 22px;width:320px;box-shadow:0 24px 60px rgba(0,0,0,.5);animation:popIn .25s ease">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
      <div style="width:42px;height:42px;border-radius:50%;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);display:flex;align-items:center;justify-content:center;font-size:18px">⏻</div>
      <div><div style="font-size:15px;font-weight:600;color:#eef2f7">Konfirmasi Logout</div><div style="font-size:12px;color:#4a6080;margin-top:2px">Yakin ingin keluar dari dapur?</div></div>
    </div>
    <div style="padding:12px 14px;background:rgba(255,255,255,.03);border:1px solid #1c2a3e;border-radius:10px;margin-bottom:18px;display:flex;align-items:center;gap:10px">
      <div id="lc-avatar" style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#0ea55a,#16c76b);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff"></div>
      <div><div id="lc-name" style="font-size:13px;font-weight:500;color:#eef2f7"></div><div id="lc-role" style="font-size:11px;color:#4a6080;text-transform:uppercase;letter-spacing:.5px"></div></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <button onclick="hideLogoutConfirm()" style="padding:10px;background:rgba(255,255,255,.04);border:1px solid #1c2a3e;border-radius:10px;color:#8fa3c0;cursor:pointer;font-size:13px;font-weight:500;font-family:inherit">Batal</button>
      <button onclick="document.getElementById('logout-form-main').submit()" style="padding:10px;background:rgba(217,64,80,.15);border:1px solid rgba(217,64,80,.3);border-radius:10px;color:#f87171;cursor:pointer;font-size:13px;font-weight:600;font-family:inherit">⏻ Ya, Keluar</button>
    </div>
  </div>
</div>
<style>@keyframes popIn{from{opacity:0;transform:scale(.92) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}</style>
<script>
function showLogoutConfirm(){const u='{{ Auth::user()->name }}';const r='{{ Auth::user()->role }}';document.getElementById('lc-avatar').textContent=u.charAt(0).toUpperCase();document.getElementById('lc-name').textContent=u;document.getElementById('lc-role').textContent=r;document.getElementById('logout-overlay').style.display='flex';}
function hideLogoutConfirm(){document.getElementById('logout-overlay').style.display='none';}
document.addEventListener('keydown',e=>{if(e.key==='Escape')hideLogoutConfirm();});
// Live clock
function updateClock() {
  const now = new Date();
  const h = String(now.getHours()).padStart(2,'0');
  const m = String(now.getMinutes()).padStart(2,'0');
  const s = String(now.getSeconds()).padStart(2,'0');
  const el = document.getElementById('live-clock');
  if (el) el.textContent = h + ':' + m + ':' + s;
}
setInterval(updateClock, 1000);
updateClock();

// Toast helper
function showToast(msg, type = 'success') {
  const t = document.getElementById('toast');
  t.textContent = (type === 'success' ? '✓ ' : '✗ ') + msg;
  t.className = 'show' + (type === 'error' ? ' error' : '');
  setTimeout(() => t.className = '', 3500);
}

// Auto-hide alerts after 5s
setTimeout(() => {
  document.querySelectorAll('.alert').forEach(a => {
    a.style.transition = 'opacity .5s';
    a.style.opacity = '0';
    setTimeout(() => a.remove(), 500);
  });
}, 5000);
</script>
@yield('scripts')
</body>
</html>
