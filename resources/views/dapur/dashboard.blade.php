@extends('layouts.dapur')
@section('title','Dashboard Dapur')

@section('content')
<style>
/* ── STATS ── */
.kds-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px}
.kstat{background:rgba(10,18,30,.85);border:1px solid var(--border);border-radius:var(--radius);
  padding:20px;display:flex;align-items:center;gap:14px;position:relative;overflow:hidden;
  transition:.3s;cursor:default}
.kstat::before{content:'';position:absolute;top:0;left:0;right:0;height:2px}
.kstat-pending::before{background:linear-gradient(90deg,#78350f,var(--amber3))}
.kstat-diproses::before{background:linear-gradient(90deg,#1e3a5f,var(--blue))}
.kstat-selesai::before{background:linear-gradient(90deg,#064e2a,var(--green3))}
.kstat-items::before{background:linear-gradient(90deg,#3b0764,#a78bfa)}
.kstat:hover{transform:translateY(-2px);border-color:var(--border2)}
.kstat-icon{font-size:28px;flex-shrink:0;width:50px;height:50px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.04)}
.kstat-val{font-size:28px;font-weight:700;font-family:'Playfair Display',serif;line-height:1}
.kstat-label{font-size:11px;color:var(--text3);text-transform:uppercase;letter-spacing:.7px;margin-top:3px}

/* ── TOOLBAR ── */
.toolbar{display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap}
.search-wrap{flex:1;min-width:220px;position:relative}
.search-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text3);font-size:14px;pointer-events:none}
.search-input{width:100%;padding:9px 14px 9px 36px;background:rgba(10,18,30,.8);
  border:1px solid var(--border);border-radius:var(--radius2);color:var(--text);
  font-size:13px;font-family:'DM Sans',sans-serif;outline:none;transition:.2s}
.search-input:focus{border-color:rgba(14,165,90,.5);box-shadow:0 0 0 3px rgba(14,165,90,.1)}

.filter-group{display:flex;gap:6px}
.f-btn{padding:8px 16px;border-radius:var(--radius2);font-size:12.5px;font-weight:500;
  cursor:pointer;border:1px solid var(--border);background:rgba(10,18,30,.8);
  color:var(--text2);transition:.2s;font-family:'DM Sans',sans-serif}
.f-btn:hover{background:var(--bg3);color:var(--text)}
.f-btn.active{background:rgba(14,165,90,.18);border-color:rgba(14,165,90,.4);color:var(--green3);font-weight:600}
.f-btn.f-pending.active{background:rgba(200,131,10,.15);border-color:rgba(200,131,10,.35);color:var(--amber3)}
.f-btn.f-diproses.active{background:rgba(45,127,255,.15);border-color:rgba(45,127,255,.35);color:#60a5fa}

.refresh-wrap{display:flex;align-items:center;gap:8px;flex-shrink:0}
.countdown-ring{width:34px;height:34px;flex-shrink:0}
.countdown-ring svg{transform:rotate(-90deg)}
.countdown-ring circle{fill:none;stroke-width:3;stroke:rgba(14,165,90,.2)}
.countdown-ring .progress{stroke:var(--green2);stroke-dasharray:88;stroke-dashoffset:0;transition:stroke-dashoffset 1s linear;stroke-linecap:round}
.refresh-btn{padding:7px 13px;border-radius:var(--radius2);font-size:12px;font-weight:500;
  cursor:pointer;border:1px solid rgba(14,165,90,.3);background:rgba(14,165,90,.08);
  color:var(--green3);transition:.2s;font-family:'DM Sans',sans-serif}
.refresh-btn:hover{background:rgba(14,165,90,.18)}

/* ── NEW ORDER NOTIF ── */
.new-notif{padding:10px 16px;background:rgba(200,131,10,.12);border:1px solid rgba(200,131,10,.35);
  border-radius:var(--radius2);color:var(--amber3);font-size:13px;font-weight:500;
  display:flex;align-items:center;gap:8px;margin-bottom:16px;
  animation:slideDown .4s ease}
.new-notif.hidden{display:none}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}

/* ── EMPTY ── */
.kds-empty{text-align:center;padding:80px 20px;border:1px dashed var(--border);
  border-radius:var(--radius);background:rgba(10,18,30,.4)}
.kds-empty-icon{font-size:56px;margin-bottom:14px;opacity:.5}
.kds-empty-title{font-size:17px;font-weight:500;color:var(--text2);margin-bottom:6px}
.kds-empty-sub{font-size:13px;color:var(--text3)}

/* ── ORDER CARDS ── */
.order-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:32px}

.order-card{background:rgba(10,18,30,.85);border:1px solid var(--border);
  border-radius:var(--radius);overflow:hidden;transition:.3s;position:relative;
  display:flex;flex-direction:column}
.order-card:hover{border-color:var(--border2);transform:translateY(-2px);box-shadow:0 8px 32px rgba(0,0,0,.3)}
.order-card.pending{border-left:3px solid var(--amber)}
.order-card.diproses{border-left:3px solid var(--blue)}
.order-card.card-out{animation:cardOut .4s ease forwards}
@keyframes cardOut{to{opacity:0;transform:scale(.9) translateY(-10px)}}

.card-head{padding:14px 16px;border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;gap:8px}
.card-num{font-family:'Playfair Display',serif;font-size:16px;font-weight:700;color:var(--amber3)}
.card-time-badge{font-size:11px;color:var(--text3);display:flex;align-items:center;gap:4px}
.card-status{padding:3px 10px;border-radius:20px;font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.5px}
.status-pending{background:rgba(200,131,10,.15);color:var(--amber3);border:1px solid rgba(200,131,10,.3)}
.status-diproses{background:rgba(45,127,255,.15);color:#60a5fa;border:1px solid rgba(45,127,255,.3)}

.card-customer{padding:12px 16px;display:flex;align-items:center;justify-content:space-between}
.c-name{font-size:14px;font-weight:600;color:var(--text)}
.c-table{font-size:12px;color:var(--text3)}

.card-timer{padding:0 16px 10px;font-size:12px;color:var(--text3);display:flex;align-items:center;gap:5px}
.timer-val{font-variant-numeric:tabular-nums}

.card-note{margin:0 16px 10px;padding:8px 12px;background:rgba(200,131,10,.07);
  border:1px solid rgba(200,131,10,.18);border-radius:8px;font-size:12px;color:var(--amber3)}

.card-items{padding:0 16px 14px;flex:1}
.item-row{display:flex;align-items:center;gap:10px;padding:6px 0;
  border-bottom:1px solid rgba(255,255,255,.04)}
.item-row:last-child{border-bottom:none}
.item-qty{width:28px;height:28px;border-radius:8px;background:rgba(14,165,90,.15);
  color:var(--green3);font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.item-name{font-size:13px;color:var(--text);flex:1}

.card-actions{padding:12px 16px;border-top:1px solid var(--border);display:flex;gap:8px}
.act-btn{flex:1;padding:9px;border-radius:var(--radius2);font-size:12.5px;font-weight:600;
  cursor:pointer;border:none;transition:.2s;font-family:'DM Sans',sans-serif;display:flex;align-items:center;justify-content:center;gap:5px}
.act-proses{background:rgba(45,127,255,.18);color:#60a5fa;border:1px solid rgba(45,127,255,.3)}
.act-proses:hover{background:rgba(45,127,255,.3)}
.act-selesai{background:rgba(14,165,90,.18);color:var(--green3);border:1px solid rgba(14,165,90,.3)}
.act-selesai:hover{background:rgba(14,165,90,.3)}
.act-btn:disabled{opacity:.4;cursor:not-allowed}

/* ── MENU SUMMARY ── */
.summary-section{background:rgba(10,18,30,.85);border:1px solid var(--border);border-radius:var(--radius);padding:22px}
.section-title{font-family:'Playfair Display',serif;font-size:17px;margin-bottom:6px}
.section-sub{font-size:12px;color:var(--text3);margin-bottom:20px}
.menu-rows{display:flex;flex-direction:column;gap:10px}
.menu-row{display:grid;grid-template-columns:200px 1fr 60px;align-items:center;gap:12px}
.m-name{font-size:13px;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.m-bar-track{height:8px;background:rgba(255,255,255,.06);border-radius:10px;overflow:hidden}
.m-bar-fill{height:100%;border-radius:10px;background:linear-gradient(90deg,var(--green),var(--green2));transition:width 1s ease}
.m-qty{font-size:13px;font-weight:600;color:var(--green3);text-align:right}
.summary-empty{font-size:13px;color:var(--text3);text-align:center;padding:20px}
</style>

{{-- ── STAT CARDS ── --}}
<div class="kds-stats">
  <div class="kstat kstat-pending">
    <div class="kstat-icon">⏳</div>
    <div><div class="kstat-val" id="s-pending">{{ $statPending }}</div><div class="kstat-label">Menunggu</div></div>
  </div>
  <div class="kstat kstat-diproses">
    <div class="kstat-icon">🔄</div>
    <div><div class="kstat-val" id="s-diproses">{{ $statDiproses }}</div><div class="kstat-label">Diproses</div></div>
  </div>
  <div class="kstat kstat-selesai">
    <div class="kstat-icon">✅</div>
    <div><div class="kstat-val">{{ $statSelesaiHariIni }}</div><div class="kstat-label">Selesai Hari Ini</div></div>
  </div>
  <div class="kstat kstat-items">
    <div class="kstat-icon">☕</div>
    <div><div class="kstat-val">{{ $totalItemHariIni }}</div><div class="kstat-label">Item Hari Ini</div></div>
  </div>
</div>

{{-- ── TOOLBAR ── --}}
<div class="toolbar">
  <div class="search-wrap">
    <span class="search-icon">🔍</span>
    <input type="text" id="search-input" class="search-input"
           placeholder="Cari nomor pesanan atau nama pelanggan..."
           value="{{ $search }}" oninput="filterCards()">
  </div>

  <div class="filter-group">
    <button class="f-btn {{ $statusFilter==='active'?'active':'' }}"
            onclick="setFilter('active')">🔥 Semua Aktif</button>
    <button class="f-btn f-pending {{ $statusFilter==='pending'?'active':'' }}"
            onclick="setFilter('pending')">⏳ Pending</button>
    <button class="f-btn f-diproses {{ $statusFilter==='diproses'?'active':'' }}"
            onclick="setFilter('diproses')">🔄 Diproses</button>
  </div>

  <div class="refresh-wrap">
    <svg class="countdown-ring" viewBox="0 0 30 30">
      <circle cx="15" cy="15" r="14"/>
      <circle class="progress" id="countdown-circle" cx="15" cy="15" r="14"/>
    </svg>
    <button class="refresh-btn" onclick="manualRefresh()">↻ Refresh</button>
  </div>
</div>

{{-- NEW ORDER NOTIF --}}
<div class="new-notif hidden" id="new-notif">
  🔔 <span id="notif-text">Ada pesanan baru!</span>
  <button onclick="window.location.reload()" style="margin-left:auto;background:none;border:1px solid var(--amber3);color:var(--amber3);padding:3px 10px;border-radius:6px;cursor:pointer;font-size:11px">Muat Ulang</button>
</div>

{{-- ── ORDER CARDS ── --}}
@if($pesanans->isEmpty())
<div class="kds-empty">
  <div class="kds-empty-icon">✨</div>
  <div class="kds-empty-title">Tidak ada pesanan aktif</div>
  <div class="kds-empty-sub">Semua pesanan selesai atau belum ada pesanan masuk</div>
</div>
@else
<div class="order-grid" id="order-grid">
  @foreach($pesanans as $p)
  <div class="order-card {{ $p->status }}" id="card-{{ $p->id }}"
       data-search="{{ strtolower(($p->pelanggan ?? 'tamu').' '.$p->id) }}"
       data-status="{{ $p->status }}">

    <div class="card-head">
      <span class="card-num">#{{ str_pad($p->id,4,'0',STR_PAD_LEFT) }}</span>
      <span class="card-time-badge">🕐 {{ $p->created_at->format('H:i') }}</span>
      <span class="card-status status-{{ $p->status }}">{{ $p->statusLabel }}</span>
    </div>

    <div class="card-customer">
      <span class="c-name">{{ $p->pelanggan ?? 'Tamu' }}</span>
      <span class="c-table">{{ $p->no_meja ? '🪑 Meja '.$p->no_meja : '🥡 Take Away' }}</span>
    </div>

    <div class="card-timer">
      ⏱ <span class="timer-val" id="timer-{{ $p->id }}" data-ts="{{ $p->created_at->timestamp }}">—</span>
    </div>

    @if($p->catatan)
    <div class="card-note">📝 {{ $p->catatan }}</div>
    @endif

    <div class="card-items">
      @foreach($p->details as $d)
      <div class="item-row">
        <div class="item-qty">{{ $d->jumlah }}</div>
        <div class="item-name">{{ $d->menu->nama_menu ?? 'Menu' }}</div>
      </div>
      @endforeach
    </div>

    <div class="card-actions">
      @if($p->status === 'pending')
        <button class="act-btn act-proses" onclick="updateStatus({{ $p->id }},'diproses',this)">
          🔄 Tandai Diproses
        </button>
      @elseif($p->status === 'diproses')
        <button class="act-btn act-selesai" onclick="updateStatus({{ $p->id }},'siap',this)">
          🍽️ Tandai Siap
        </button>
      @endif
    </div>
  </div>
  @endforeach
</div>
@endif

{{-- ── MENU TERJUAL HARI INI ── --}}
<div class="summary-section">
  <div class="section-title">☕ Rincian Menu Terjual Hari Ini</div>
  <div class="section-sub">{{ now()->translatedFormat('l, d F Y') }} — Semua status pesanan aktif</div>

  @if($ringkasanHariIni->isEmpty())
    <div class="summary-empty">Belum ada menu yang terjual hari ini.</div>
  @else
  <div class="menu-rows">
    @foreach($ringkasanHariIni as $item)
    @php $pct = $totalItemHariIni > 0 ? ($item->total_porsi / $totalItemHariIni * 100) : 0; @endphp
    <div class="menu-row">
      <div class="m-name" title="{{ $item->menu->nama_menu ?? '-' }}">{{ $item->menu->nama_menu ?? '-' }}</div>
      <div class="m-bar-track">
        <div class="m-bar-fill" style="width:{{ round($pct) }}%"></div>
      </div>
      <div class="m-qty">{{ $item->total_porsi }} porsi</div>
    </div>
    @endforeach
  </div>
  @endif
</div>

@endsection

@section('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let currentFilter = '{{ $statusFilter }}';
let countdownSec  = 10;
let countdownTimer;
let lastId        = {{ $pesanans->max('id') ?? 0 }};

// ── Browser Notification Permission ──
if ('Notification' in window && Notification.permission === 'default') {
  Notification.requestPermission();
}
function pushNotif(title, body) {
  if ('Notification' in window && Notification.permission === 'granted') {
    new Notification(title, { body, icon: '/favicon.ico' });
  }
}

/* ── FILTER & SEARCH ── */
function setFilter(f) {
  currentFilter = f;
  document.querySelectorAll('.f-btn').forEach(b => b.classList.remove('active'));
  if (f === 'active')   document.querySelector('.f-btn:nth-child(1)').classList.add('active');
  if (f === 'pending')  document.querySelector('.f-btn.f-pending').classList.add('active');
  if (f === 'diproses') document.querySelector('.f-btn.f-diproses').classList.add('active');
  filterCards();
}

function filterCards() {
  const q = (document.getElementById('search-input').value || '').toLowerCase().trim();
  document.querySelectorAll('.order-card').forEach(card => {
    const matchSearch = !q || card.dataset.search.includes(q);
    const matchFilter = currentFilter === 'active' || card.dataset.status === currentFilter;
    card.style.display = (matchSearch && matchFilter) ? '' : 'none';
  });
}

/* ── STATUS UPDATE ── */
function updateStatus(id, newStatus, btn) {
  btn.disabled = true;
  btn.textContent = '⌛ Memproses...';

  fetch(`/dapur/pesanan/${id}/status`, {
    method: 'POST',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
    body: JSON.stringify({status: newStatus})
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      const card = document.getElementById('card-' + id);
      card.classList.add('card-out');
      setTimeout(() => card.remove(), 420);
      showToast(data.message);
      // Update stat badges
      fetchStats();
    } else {
      btn.disabled = false;
      btn.textContent = newStatus === 'diproses' ? '🔄 Tandai Diproses' : '🍽️ Tandai Siap';
      showToast(data.message, 'error');
    }
  })
  .catch(() => {
    btn.disabled = false;
    showToast('Gagal memperbarui status. Coba lagi.', 'error');
  });
}

/* ── TIMERS ── */
function updateTimers() {
  document.querySelectorAll('.timer-val').forEach(el => {
    const ts  = parseInt(el.dataset.ts, 10);
    const now = Math.floor(Date.now() / 1000);
    const sec = now - ts;
    const m   = Math.floor(sec / 60);
    const s   = sec % 60;
    el.textContent = m > 0 ? `${m}m ${s}s` : `${s}s`;
    if (m >= 15) el.style.color = '#f87171';
    else if (m >= 5) el.style.color = 'var(--amber3)';
  });
}
setInterval(updateTimers, 1000);
updateTimers();

/* ── AUTO REFRESH (POLLING) ── */
const circle   = document.getElementById('countdown-circle');
const maxDash  = 88; // 2π * 14 ≈ 88

function startCountdown() {
  countdownSec = 10;
  clearInterval(countdownTimer);
  countdownTimer = setInterval(() => {
    countdownSec--;
    if (circle) circle.style.strokeDashoffset = maxDash - (countdownSec / 10 * maxDash);
    if (countdownSec <= 0) {
      clearInterval(countdownTimer);
      checkNewOrders();
    }
  }, 1000);
}

function checkNewOrders() {
  fetch('{{ route("dapur.api.check") }}')
    .then(r => r.json())
    .then(data => {
      if (data.latest_id > lastId) {
        lastId = data.latest_id;
        const notif = document.getElementById('new-notif');
        document.getElementById('notif-text').textContent = `${data.count} pesanan aktif — ada pesanan baru masuk!`;
        notif.classList.remove('hidden');
        // Browser push notification
        pushNotif('🔔 Pesanan Baru Masuk!', `${data.count} pesanan aktif menunggu diproses.`);
      }
      startCountdown();
    })
    .catch(() => startCountdown());
}

function fetchStats() {
  fetch('{{ route("dapur.api.check") }}')
    .then(r => r.json())
    .then(data => {
      const sp = document.getElementById('s-pending');
      const sd = document.getElementById('s-diproses');
      if (sp) sp.textContent = data.pending  ?? sp.textContent;
      if (sd) sd.textContent = data.diproses ?? sd.textContent;
    });
}

function manualRefresh() { window.location.reload(); }

startCountdown();
</script>
@endsection
