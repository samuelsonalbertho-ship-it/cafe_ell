{{-- resources/views/kasir/pesanan-masuk.blade.php --}}
@extends('layouts.kasir')
@section('title','Pesanan Masuk')

@section('content')

<style>
:root {
  --primary: #b8860b;
  --primary-light: #d4a017;
  --primary-dark: #8b6914;
  --success: #10b981;
  --success-light: #6ee7b7;
  --danger: #ef4444;
  --danger-light: #f87171;
  --warning: #f59e0b;
  --warning-light: #fbbf24;
  --bg-primary: #0f0f0f;
  --bg-secondary: #1a1a1a;
  --bg-tertiary: #242424;
  --text-primary: #ffffff;
  --text-secondary: #d4d4d8;
  --text-tertiary: #a1a1a5;
  --border: #3f3f46;
  --border-light: #52525b;
  --shadow-sm: 0 2px 8px rgba(0,0,0,0.3);
  --shadow-md: 0 8px 24px rgba(0,0,0,0.4);
  --shadow-lg: 0 12px 32px rgba(0,0,0,0.5);
  --glass: rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.1);
}

* { box-sizing: border-box; }

.pesanan-card { background: linear-gradient(135deg, rgba(31,31,31,0.8), rgba(20,20,20,0.9)); border: 1px solid var(--glass-border); border-radius: 16px; padding: 20px; margin-bottom: 14px; backdrop-filter: blur(10px); box-shadow: var(--shadow-sm); transition: all 0.2s; }
.pesanan-card.pending  { border-color: rgba(245,158,11,0.35); box-shadow: 0 0 0 1px rgba(245,158,11,0.15); }
.pesanan-card.diproses { border-color: rgba(59,130,246,0.35); }
.pesanan-card.siap     {
  border-color: rgba(20,184,166,0.7);
  box-shadow: 0 0 0 2px rgba(20,184,166,0.25), 0 0 20px rgba(20,184,166,0.15);
  animation: siapPulse 2s ease-in-out infinite;
}
@keyframes siapPulse {
  0%,100% { box-shadow: 0 0 0 2px rgba(20,184,166,0.25), 0 0 20px rgba(20,184,166,0.15); }
  50%     { box-shadow: 0 0 0 3px rgba(20,184,166,0.45), 0 0 32px rgba(20,184,166,0.3);  }
}

.badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.badge-amber { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
.badge-blue  { background: rgba(59,130,246,0.15);  color: #60a5fa; border: 1px solid rgba(59,130,246,0.3); }
.badge-teal  { background: rgba(20,184,166,0.15);  color: #2dd4bf; border: 1px solid rgba(20,184,166,0.3); }
.badge-green { background: rgba(16,185,129,0.15);  color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
.badge-red   { background: rgba(239,68,68,0.15);   color: #f87171; border: 1px solid rgba(239,68,68,0.3); }

.item-row { display: flex; justify-content: space-between; font-size: 13px; padding: 5px 0; border-bottom: 1px solid rgba(255,255,255,0.06); color: var(--text-secondary); }
.item-row:last-child { border-bottom: none; }

.summary-box { background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); border-radius: 12px; padding: 14px; margin-bottom: 14px; }
.summary-row { display: flex; justify-content: space-between; font-size: 12px; color: var(--text-tertiary); padding: 3px 0; }
.summary-total { display: flex; justify-content: space-between; font-size: 15px; font-weight: 700; color: var(--primary-light); margin-top: 8px; padding-top: 8px; border-top: 1px solid var(--glass-border); }

.paid-strip { display: flex; align-items: center; gap: 8px; padding: 10px 14px; background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.2); border-radius: 10px; margin-bottom: 14px; font-size: 13px; }

.action-group { display: flex; gap: 8px; justify-content: flex-end; align-items: center; flex-wrap: wrap; }

.btn { padding: 9px 16px; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; outline: none; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
.btn-primary   { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #000; box-shadow: 0 4px 12px rgba(184,134,11,0.3); }
.btn-primary:hover   { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(184,134,11,0.4); }
.btn-success   { background: linear-gradient(135deg, var(--success), #059669); color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
.btn-success:hover   { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(16,185,129,0.4); }
.btn-danger    { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: var(--danger-light); }
.btn-danger:hover    { background: rgba(239,68,68,0.25); border-color: var(--danger); }
.btn-secondary { background: rgba(255,255,255,0.06); border: 1px solid var(--border-light); color: var(--text-secondary); }
.btn-secondary:hover { background: rgba(255,255,255,0.1); border-color: var(--primary); color: var(--primary-light); }

.modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.75); backdrop-filter: blur(8px); z-index: 1000; align-items: center; justify-content: center; animation: fadeIn 0.25s ease; }
.modal-overlay.open { display: flex; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.modal-box { background: linear-gradient(135deg, rgba(31,31,31,0.97), rgba(20,20,20,0.99)); border: 1px solid var(--glass-border); border-radius: 20px; width: 520px; max-width: 92vw; max-height: 90vh; overflow-y: auto; box-shadow: 0 32px 80px rgba(0,0,0,0.6); animation: slideUp 0.3s cubic-bezier(0.4,0,0.2,1); }
@keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
.modal-box::-webkit-scrollbar { width: 6px; }
.modal-box::-webkit-scrollbar-thumb { background: var(--border-light); border-radius: 3px; }

.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 22px 24px; border-bottom: 1px solid var(--glass-border); }
.modal-title    { font-size: 17px; font-weight: 600; color: var(--text-primary); }
.modal-subtitle { font-size: 12px; color: var(--text-tertiary); margin-top: 3px; }
.modal-close-btn { background: rgba(255,255,255,0.06); border: 1px solid var(--border); color: var(--text-secondary); width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
.modal-close-btn:hover { background: rgba(255,255,255,0.12); color: var(--text-primary); }

.total-box { margin: 20px 24px; background: rgba(184,134,11,0.08); border: 1px solid rgba(184,134,11,0.2); border-radius: 12px; padding: 18px; text-align: center; }
.total-box-label { font-size: 11px; color: var(--text-tertiary); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px; }
.total-box-value { font-size: 32px; font-weight: 700; color: var(--primary-light); }

.metode-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
.metode-card { padding: 12px 8px; border: 1px solid var(--border); border-radius: 10px; text-align: center; transition: all 0.2s; background: rgba(255,255,255,0.03); cursor: pointer; user-select: none; }
.metode-card:hover { border-color: var(--primary) !important; background: rgba(184,134,11,0.1) !important; }
.metode-card.active { border-color: var(--primary) !important; background: rgba(184,134,11,0.12) !important; }
.metode-card.active .mc-nama { color: var(--primary-light) !important; }
.mc-icon { font-size: 20px; margin-bottom: 4px; }
.mc-nama { font-size: 12px; font-weight: 500; color: var(--text-secondary); }

.cash-area { background: rgba(16,185,129,0.06); border: 1px solid rgba(16,185,129,0.2); border-radius: 10px; padding: 16px; margin-bottom: 16px; }

.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }

.form-input { width: 100%; padding: 10px 14px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary); font-size: 14px; outline: none; transition: all 0.2s; }
.form-input:focus { background: rgba(255,255,255,0.08); border-color: var(--primary); box-shadow: 0 0 0 3px rgba(184,134,11,0.1); }
.form-input::placeholder { color: var(--text-tertiary); }

.cash-input-big { font-size: 18px; font-weight: 600; text-align: right; margin-bottom: 10px; }

.kembalian-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; background: rgba(255,255,255,0.03); border-radius: 8px; font-size: 14px; }
.kembalian-val { font-weight: 700; font-size: 16px; color: #4ade80; }

.cash-warning-box { display: none; margin-top: 8px; padding: 8px 12px; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); border-radius: 8px; font-size: 13px; color: #f87171; text-align: center; font-weight: 600; }

.qris-area { background: rgba(45,127,255,0.06); border: 1px solid rgba(45,127,255,0.2); border-radius: 10px; padding: 16px; text-align: center; margin-bottom: 16px; }
.qris-code-wrapper { background: white; border-radius: 12px; padding: 12px; display: inline-block; margin: 10px 0; }
.qris-code-wrapper img { width: 180px; height: 180px; object-fit: cover; border-radius: 8px; display: block; }

.debit-area { background: rgba(124,58,237,0.06); border: 1px solid rgba(124,58,237,0.2); border-radius: 10px; padding: 16px; text-align: center; margin-bottom: 16px; }

.ref-area { margin-bottom: 16px; }

.btn-konfirmasi { width: 100%; padding: 14px; font-size: 15px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #000; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(184,134,11,0.3); margin-top: 4px; }
.btn-konfirmasi:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(184,134,11,0.4); }
.btn-konfirmasi:disabled { opacity: 0.45; cursor: not-allowed; }

.alert-success { padding: 12px 16px; background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3); border-radius: 10px; color: #34d399; margin-bottom: 16px; font-size: 13px; }
.alert-error   { padding: 12px 16px; background: rgba(239,68,68,0.12);   border: 1px solid rgba(239,68,68,0.3);   border-radius: 10px; color: #f87171; margin-bottom: 16px; font-size: 13px; }

.toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 2000; }
.toast { background: linear-gradient(135deg, rgba(31,31,31,0.97), rgba(20,20,20,0.99)); border: 1px solid var(--glass-border); border-radius: 10px; padding: 14px 16px; margin-bottom: 10px; color: var(--text-primary); font-size: 13px; font-weight: 500; box-shadow: var(--shadow-lg); animation: toastSlideIn 0.3s ease; min-width: 280px; display: flex; align-items: center; gap: 10px; }
.toast-success { border-left: 3px solid var(--success); }
.toast-error   { border-left: 3px solid var(--danger); }
.toast-info    { border-left: 3px solid var(--primary); }
@keyframes toastSlideIn { from { opacity: 0; transform: translateX(400px); } to { opacity: 1; transform: translateX(0); } }
</style>

{{-- ── BANNER PESANAN SIAP ── --}}
@php $siapCount = $pesanan->where('status','siap')->count(); @endphp
@if($siapCount > 0)
<div id="siap-banner" style="
  display:flex;align-items:center;gap:14px;
  padding:14px 18px;margin-bottom:16px;
  background:rgba(20,184,166,.12);
  border:1px solid rgba(20,184,166,.4);
  border-radius:14px;
  animation:slideDown .4s ease;
">
  <div style="font-size:26px;flex-shrink:0;animation:bellRing .6s ease infinite">🍽️</div>
  <div style="flex:1">
    <div style="font-size:14px;font-weight:700;color:#2dd4bf">
      {{ $siapCount }} Pesanan Siap Diantar!
    </div>
    <div style="font-size:12px;color:var(--text-tertiary);margin-top:2px">
      Makanan sudah selesai dimasak — segera proses pembayaran.
    </div>
  </div>
  <button onclick="scrollToSiap()" style="
    padding:8px 16px;border-radius:8px;cursor:pointer;
    background:rgba(20,184,166,.25);border:1px solid rgba(20,184,166,.5);
    color:#2dd4bf;font-size:13px;font-weight:600;font-family:inherit;
    white-space:nowrap;
  ">Lihat →</button>
</div>
@endif


<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
  <div style="font-size:15px;font-weight:600;color:var(--text-primary)">
    <span id="bell-icon" style="margin-right:4px">🔔</span> Pesanan Masuk
    @if($pesanan->where('status','pending')->count() > 0)
      <span class="badge badge-red" style="margin-left:8px">{{ $pesanan->where('status','pending')->count() }} baru</span>
    @endif
    @if($siapCount > 0)
      <span class="badge badge-teal" style="margin-left:4px">{{ $siapCount }} siap 🍽️</span>
    @endif
  </div>
  <div style="display:flex;gap:8px;align-items:center">
    <button id="btn-notif" onclick="aktifkanNotif()" class="btn btn-secondary" style="font-size:12px;padding:7px 12px" title="Klik untuk aktifkan notifikasi suara">
      🔕 Aktifkan Suara
    </button>
    <button onclick="location.reload()" class="btn btn-secondary">🔄 Refresh</button>
  </div>
</div>




{{-- Notif pesanan yang baru dibatalkan pelanggan --}}
@if(isset($dibatalkanPelanggan) && $dibatalkanPelanggan->isNotEmpty())
  @foreach($dibatalkanPelanggan as $dp)
  <div id="notif-batal-{{ $dp->id }}" style="
    background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);
    border-radius:14px;padding:14px 16px;margin-bottom:12px;
    display:flex;align-items:flex-start;gap:14px;
    animation:slideDown .3s ease;
  ">
    <div style="font-size:22px;flex-shrink:0">🔴</div>
    <div style="flex:1">
      <div style="font-size:13px;font-weight:700;color:#f87171;margin-bottom:4px">
        Pesanan #{{ $dp->id }} dibatalkan oleh Pelanggan
      </div>
      <div style="font-size:12px;color:#9e9282;margin-bottom:4px">
        👤 {{ $dp->user->name ?? $dp->pelanggan ?? 'Pelanggan' }}
        · {{ $dp->updated_at->diffForHumans() }}
      </div>
      @if(!empty($dp->alasan_batal))
      <div style="font-size:12.5px;color:#fca5a5;background:rgba(239,68,68,.1);padding:6px 10px;border-radius:8px;margin-top:6px">
        💬 "{{ $dp->alasan_batal }}"
      </div>
      @endif
    </div>
    <button onclick="dismissNotif({{ $dp->id }}, 'notif-batal-{{ $dp->id }}')"
      style="background:none;border:none;color:#9e9282;font-size:18px;cursor:pointer;flex-shrink:0;line-height:1;padding:0">×</button>
  </div>
  @endforeach
@endif

@if($pesanan->isEmpty())
  <div style="text-align:center;padding:80px;color:var(--text-tertiary)">
    <div style="font-size:52px;margin-bottom:12px;opacity:.4">📭</div>
    <p style="font-size:15px">Tidak ada pesanan masuk saat ini</p>
  </div>
@else
<div>
  @foreach($pesanan as $p)
  <div class="pesanan-card {{ $p->status }}">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <span style="font-family:monospace;color:var(--primary-light);font-weight:700;font-size:15px">#{{ $p->id }}</span>
        <span class="badge @if($p->status==='pending') badge-amber @elseif($p->status==='diproses') badge-blue @elseif($p->status==='siap') badge-teal @else badge-green @endif">
          {{ $p->status_label }}
        </span>
        @if($p->no_meja)
          <span style="font-size:12px;color:var(--text-tertiary)">🪑 Meja {{ $p->no_meja }}</span>
        @else
          <span style="
            font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;
            background:rgba(251,146,60,.15);border:1px solid rgba(251,146,60,.35);
            color:#fb923c;letter-spacing:.3px;
          ">🛍 TAKEAWAY</span>
        @endif
      </div>
      <span style="font-size:12px;color:var(--text-tertiary)">{{ $p->created_at->diffForHumans() }}</span>
    </div>

    <div style="font-size:13px;color:var(--text-secondary);margin-bottom:12px">
      👤 {{ $p->user->name ?? $p->pelanggan ?? 'Pelanggan' }}
    </div>

    <div class="summary-box">
      @foreach($p->details as $d)
        <div class="item-row">
          <span>{{ $d->menu->nama_menu ?? '-' }} <span style="color:var(--text-tertiary)">×{{ $d->jumlah }}</span></span>
          <span style="color:var(--primary-light)">Rp {{ number_format($d->subtotal,0,',','.') }}</span>
        </div>
      @endforeach

      @if($p->catatan)
        <div style="font-size:12px;color:var(--warning-light);margin-top:8px">📝 {{ $p->catatan }}</div>
      @endif

      {{-- Ringkasan harga --}}
      <div style="margin-top:10px">
        @if($p->diskon > 0)
        <div class="summary-row">
          <span>Subtotal</span>
          <span>Rp {{ number_format($p->total,0,',','.') }}</span>
        </div>
        <div class="summary-row" style="color:#4ade80">
          <span>Diskon</span>
          <span>- Rp {{ number_format($p->diskon,0,',','.') }}</span>
        </div>
        @endif
        <div class="summary-total">
          <span>Total</span>
          <span>Rp {{ number_format($p->total_akhir,0,',','.') }}</span>
        </div>
      </div>
    </div>

    @if($p->pembayaran && $p->pembayaran->status === 'lunas')
      <div class="paid-strip">
        <span>✅</span>
        <span style="color:#4ade80;font-weight:600">Sudah Bayar</span>
        <span style="color:var(--text-tertiary)">via {{ $p->pembayaran->metode->nama_metode ?? '-' }}</span>
        @if($p->pembayaran->kembalian > 0)
          <span style="margin-left:auto;color:var(--text-tertiary)">
            Kembalian: Rp {{ number_format($p->pembayaran->kembalian,0,',','.') }}
          </span>
        @endif
      </div>
    @endif

    <div class="action-group">
      @if($p->status === 'pending')
        <form method="POST" action="{{ route('kasir.transaksi.status', $p->id) }}">
          @csrf
          <button type="submit" class="btn btn-primary">▶ Proses</button>
        </form>
        <button type="button" class="btn btn-danger"
                onclick="bukaBatal({{ $p->id }}, '{{ addslashes($p->user->name ?? $p->pelanggan ?? 'Pelanggan') }}')">
          ❌ Batalkan
        </button>

      @elseif($p->status === 'diproses')
        {{-- Sedang dibuat dapur, kasir bisa bayar duluan --}}
        <button onclick="bukaBayar(
            {{ $p->id }},
            {{ $p->total_akhir }},
            '{{ addslashes($p->user->name ?? $p->pelanggan ?? 'Pelanggan') }}',
            {{ $p->no_meja ?? 'null' }}
          )" class="btn btn-primary">💳 Bayar</button>

        <form method="POST" action="{{ route('kasir.transaksi.batal', $p->id) }}"
              onsubmit="return confirm('Batalkan pesanan ini?')">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-danger">❌ Batal</button>
        </form>

      @elseif($p->status === 'siap')
        {{-- Makanan sudah diantar ke meja oleh dapur — kasir proses bayar --}}
        <button onclick="bukaBayar(
            {{ $p->id }},
            {{ $p->total_akhir }},
            '{{ addslashes($p->user->name ?? $p->pelanggan ?? 'Pelanggan') }}',
            {{ $p->no_meja ?? 'null' }}
          )" class="btn btn-success" style="font-size:14px;padding:10px 20px">🍽️ Bayar Sekarang</button>

        <form method="POST" action="{{ route('kasir.transaksi.batal', $p->id) }}"
              onsubmit="return confirm('Batalkan pesanan ini?')">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-danger">❌ Batal</button>
        </form>
      @endif

      <a href="{{ route('kasir.struk', $p->id) }}" class="btn btn-secondary">🧾 Struk</a>
    </div>

  </div>
  @endforeach
</div>
@endif

{{-- ===== MODAL BAYAR ===== --}}
<div class="modal-overlay" id="modal-bayar" onclick="if(event.target===this)tutupBayar()">
  <div class="modal-box">

    <div class="modal-header">
      <div>
        <div class="modal-title">💳 Pembayaran Pesanan</div>
        <div class="modal-subtitle" id="modal-info"></div>
      </div>
      <button onclick="tutupBayar()" class="modal-close-btn">✕</button>
    </div>

    <div class="total-box">
      <div class="total-box-label">Total Tagihan</div>
      <div class="total-box-value" id="modal-total">Rp 0</div>
    </div>

    <form id="form-bayar" method="POST" action="">
      @csrf
      <div style="padding:0 24px 24px">

        <div style="margin-bottom:16px">
          <label class="form-label">Metode Pembayaran</label>
          <div class="metode-grid" id="metode-grid">
            @foreach($metodes as $mt)
              <label style="cursor:pointer">
                <input type="radio" name="metode_id" value="{{ $mt->id }}"
                       data-kode="{{ $mt->kode }}"
                       data-nama="{{ $mt->nama_metode }}"
                       onchange="onMetodeChange(this)"
                       {{ $loop->first ? 'checked' : '' }}
                       style="display:none">
                <div class="metode-card {{ $loop->first ? 'active' : '' }}"
                     onclick="this.previousElementSibling.checked=true;onMetodeChange(this.previousElementSibling)">
                  <div class="mc-icon">{{ $mt->icon }}</div>
                  <div class="mc-nama">{{ $mt->nama_metode }}</div>
                </div>
              </label>
            @endforeach
          </div>
        </div>

        <div id="area-cash" class="cash-area" style="display:none">
          <label class="form-label">Uang Diterima (Rp)</label>
          <input type="number" id="cash-input" class="form-input cash-input-big"
                 placeholder="Masukkan jumlah uang..."
                 oninput="hitungKembalian()">
          <div id="kembalian-wrap" class="kembalian-row">
            <span style="color:var(--text-tertiary)">Kembalian:</span>
            <span class="kembalian-val" id="kembalian-value">Rp 0</span>
          </div>
          <div id="cash-warning" class="cash-warning-box"></div>
        </div>

        <div id="area-qris" class="qris-area" style="display:none">
          <div style="font-size:13px;color:var(--text-secondary);margin-bottom:10px">Scan QR berikut untuk membayar</div>
          <div class="qris-code-wrapper">
            <img src="{{ asset('images/qris-ku.jpg') }}" alt="QRIS">
          </div>
          <div style="font-size:12px;color:var(--text-tertiary)">GoPay · OVO · DANA · ShopeePay · m-Banking</div>
        </div>

        <div id="area-debit" class="debit-area" style="display:none">
          <div style="font-size:32px;margin-bottom:8px">💳</div>
          <div style="font-size:13px;color:var(--text-secondary)">Masukkan kartu ke mesin EDC dan minta pelanggan input PIN</div>
        </div>

        <div id="area-referensi" class="ref-area" style="display:none">
          <label class="form-label">Kode Referensi EDC / QRIS</label>
          <input type="text" name="kode_referensi" class="form-input" placeholder="Masukkan kode referensi...">
        </div>

        <input type="hidden" name="jumlah_bayar" id="input-jumlah-bayar">

        <button type="button" id="btn-konfirmasi" class="btn-konfirmasi" onclick="konfirmasiBayar()">
          ✅ Konfirmasi Pembayaran
        </button>

      </div>
    </form>
  </div>
</div>

<div class="toast-container" id="toast-container"></div>

{{-- ===== MODAL BATALKAN ===== --}}
<div id="modal-batal" style="
  display:none;position:fixed;inset:0;z-index:9999;
  background:rgba(0,0,0,.65);backdrop-filter:blur(6px);
  align-items:center;justify-content:center;
">
  <div style="
    background:linear-gradient(135deg,#1a0a00,#120600);
    border:1px solid rgba(200,131,10,.25);
    border-radius:20px;padding:32px;width:100%;max-width:440px;
    box-shadow:0 20px 60px rgba(0,0,0,.6);
    animation:slideUp .25s ease;
  ">
    {{-- Header --}}
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
      <div style="width:44px;height:44px;background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px">❌</div>
      <div>
        <div style="font-size:16px;font-weight:700;color:#f0ece4">Batalkan Pesanan</div>
        <div id="batal-info" style="font-size:12px;color:#9e9282;margin-top:2px"></div>
      </div>
      <button onclick="tutupBatal()" style="margin-left:auto;background:none;border:none;color:#9e9282;font-size:20px;cursor:pointer;line-height:1">×</button>
    </div>

    {{-- Pilihan cepat --}}
    <div style="font-size:12px;font-weight:600;color:#9e9282;letter-spacing:.5px;text-transform:uppercase;margin-bottom:10px">Pilih Alasan</div>
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px" id="alasan-chips">
      @foreach(['Stok habis','Pelanggan tidak hadir','Kesalahan input','Pesanan terlalu lama','Lainnya...'] as $chip)
        <button type="button" onclick="pilihAlasan('{{ $chip }}')" style="
          padding:6px 14px;border-radius:20px;font-size:12.5px;cursor:pointer;
          background:rgba(200,131,10,.08);border:1px solid rgba(200,131,10,.2);
          color:#d4a96a;transition:.2s;font-family:inherit;
        " onmouseover="this.style.background='rgba(200,131,10,.2)'" onmouseout="this.style.background='rgba(200,131,10,.08)'">
          {{ $chip }}
        </button>
      @endforeach
    </div>

    {{-- Textarea --}}
    <div style="margin-bottom:20px">
      <label style="font-size:12px;font-weight:600;color:#9e9282;letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:8px">
        Alasan Pembatalan <span style="color:#ef4444">*</span>
      </label>
      <textarea id="input-alasan" rows="3" placeholder="Tulis alasan pembatalan..." style="
        width:100%;padding:11px 14px;
        background:rgba(255,255,255,.04);
        border:1px solid rgba(200,131,10,.2);border-radius:10px;
        color:#f0ece4;font-size:14px;font-family:inherit;
        resize:none;outline:none;transition:.2s;box-sizing:border-box;
      " onfocus="this.style.borderColor='rgba(200,131,10,.5)'" onblur="this.style.borderColor='rgba(200,131,10,.2)'"></textarea>
      <div id="alasan-error" style="display:none;font-size:12px;color:#f87171;margin-top:6px">⚠ Alasan wajib diisi.</div>
    </div>

    {{-- Form hidden --}}
    <form id="form-batal" method="POST" action="">
      @csrf
      @method('PATCH')
      <input type="hidden" name="alasan_batal" id="hidden-alasan">
      <div style="display:flex;gap:10px">
        <button type="button" onclick="tutupBatal()" style="
          flex:1;padding:11px;border-radius:10px;cursor:pointer;font-family:inherit;font-size:14px;
          background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:#9e9282;
        ">Tutup</button>
        <button type="button" onclick="konfirmasiBatal()" style="
          flex:1;padding:11px;border-radius:10px;cursor:pointer;font-family:inherit;font-size:14px;font-weight:700;
          background:linear-gradient(135deg,#dc2626,#b91c1c);border:none;color:#fff;
          box-shadow:0 4px 16px rgba(220,38,38,.3);
        ">❌ Konfirmasi Batalkan</button>
      </div>
    </form>
  </div>
</div>

<style>
@keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
#modal-batal.open{display:flex!important}
</style>

@endsection

@section('scripts')
<script>
let modalTotal   = 0;
let isSubmitting = false;

// ── Notif dismiss (localStorage) ─────────────────────────────
function dismissNotif(id, elId) {
  const dismissed = JSON.parse(localStorage.getItem('dismissed_batal') || '[]');
  if (!dismissed.includes(id)) dismissed.push(id);
  localStorage.setItem('dismissed_batal', JSON.stringify(dismissed));
  const el = document.getElementById(elId);
  if (el) el.remove();
}

// Auto-hide notif yang sudah pernah ditutup
(function() {
  const dismissed = JSON.parse(localStorage.getItem('dismissed_batal') || '[]');
  dismissed.forEach(function(id) {
    const el = document.getElementById('notif-batal-' + id);
    if (el) el.remove();
  });
  // Bersihkan localStorage dari ID lama (>10 menit tidak relevan lagi)
  // Cukup simpan max 20 ID terakhir
  if (dismissed.length > 20) {
    localStorage.setItem('dismissed_batal', JSON.stringify(dismissed.slice(-20)));
  }
})();

// ── MODAL BATALKAN ────────────────────────────────────────────
function bukaBatal(id, nama) {
  document.getElementById('batal-info').textContent = '👤 ' + nama + '  ·  Pesanan #' + id;
  document.getElementById('form-batal').action = '/kasir/transaksi/' + id + '/batal';
  document.getElementById('input-alasan').value = '';
  document.getElementById('alasan-error').style.display = 'none';
  document.getElementById('modal-batal').classList.add('open');
  setTimeout(() => document.getElementById('input-alasan').focus(), 300);
}

function tutupBatal() {
  document.getElementById('modal-batal').classList.remove('open');
}

function pilihAlasan(teks) {
  const ta = document.getElementById('input-alasan');
  ta.value = teks === 'Lainnya...' ? '' : teks;
  ta.focus();
  document.getElementById('alasan-error').style.display = 'none';
}

function konfirmasiBatal() {
  const alasan = document.getElementById('input-alasan').value.trim();
  if (!alasan) {
    document.getElementById('alasan-error').style.display = 'block';
    document.getElementById('input-alasan').focus();
    return;
  }
  document.getElementById('hidden-alasan').value = alasan;
  document.getElementById('form-batal').submit();
}

// Tutup modal saat klik backdrop
document.getElementById('modal-batal').addEventListener('click', function(e) {
  if (e.target === this) tutupBatal();
});


function bukaBayar(id, total, nama, meja) {
  modalTotal   = total;
  isSubmitting = false;

  document.getElementById('modal-total').textContent      = 'Rp ' + fmt(total);
  document.getElementById('modal-info').textContent       = '👤 ' + nama + (meja ? '  ·  🪑 Meja ' + meja : '');
  document.getElementById('form-bayar').action            = '/kasir/transaksi/' + id + '/bayar';
  document.getElementById('cash-input').value             = '';
  document.getElementById('kembalian-value').textContent  = 'Rp 0';
  document.getElementById('cash-warning').style.display  = 'none';
  document.getElementById('kembalian-wrap').style.display = 'flex';
  document.getElementById('btn-konfirmasi').disabled      = false;
  document.getElementById('btn-konfirmasi').textContent   = '✅ Konfirmasi Pembayaran';

  const firstRadio = document.querySelector('#metode-grid input[type=radio]');
  if (firstRadio) { firstRadio.checked = true; onMetodeChange(firstRadio); }

  document.getElementById('modal-bayar').classList.add('open');
}

function tutupBayar() {
  if (isSubmitting) return;
  document.getElementById('modal-bayar').classList.remove('open');
}

function onMetodeChange(radio) {
  document.querySelectorAll('.metode-card').forEach(c => c.classList.remove('active'));
  radio.nextElementSibling.classList.add('active');

  const kode = radio.dataset.kode;

  // Total tidak berubah — fee = 0
  document.getElementById('modal-total').textContent = 'Rp ' + fmt(modalTotal);

  document.getElementById('area-cash').style.display      = kode === 'cash'  ? 'block' : 'none';
  document.getElementById('area-qris').style.display      = kode === 'qris'  ? 'block' : 'none';
  document.getElementById('area-debit').style.display     = kode === 'debit' ? 'block' : 'none';
  document.getElementById('area-referensi').style.display = (kode === 'qris' || kode === 'debit') ? 'block' : 'none';

  if (kode === 'cash') {
    document.getElementById('cash-input').value             = '';
    document.getElementById('kembalian-value').textContent  = 'Rp 0';
    document.getElementById('cash-warning').style.display  = 'none';
    document.getElementById('kembalian-wrap').style.display = 'flex';
    document.getElementById('btn-konfirmasi').disabled      = true;
    document.getElementById('input-jumlah-bayar').value    = '';
  } else {
    // QRIS / Debit → jumlah_bayar = modalTotal
    document.getElementById('input-jumlah-bayar').value = modalTotal;
    document.getElementById('btn-konfirmasi').disabled   = false;
  }
}

function hitungKembalian() {
  const bayar   = parseInt(document.getElementById('cash-input').value) || 0;
  const kembali = bayar - modalTotal;

  const warning = document.getElementById('cash-warning');
  const kemEl   = document.getElementById('kembalian-value');
  const btn     = document.getElementById('btn-konfirmasi');
  const wrap    = document.getElementById('kembalian-wrap');

  document.getElementById('input-jumlah-bayar').value = bayar > 0 ? bayar : '';

  if (bayar <= 0) {
    wrap.style.display    = 'flex';
    kemEl.textContent     = 'Rp 0';
    warning.style.display = 'none';
    btn.disabled          = true;
  } else if (kembali < 0) {
    wrap.style.display    = 'none';
    warning.style.display = 'block';
    warning.textContent   = '❌ Uang kurang Rp ' + fmt(Math.abs(kembali));
    btn.disabled          = true;
  } else {
    wrap.style.display    = 'flex';
    warning.style.display = 'none';
    kemEl.textContent     = 'Rp ' + fmt(kembali);
    btn.disabled          = false;
  }
}

function konfirmasiBayar() {
  if (isSubmitting) { showToast('Sedang memproses...', 'info'); return; }

  const radio = document.querySelector('#metode-grid input[type=radio]:checked');
  const kode  = radio ? radio.dataset.kode : '';

  if (kode === 'cash') {
    const bayar = parseInt(document.getElementById('cash-input').value) || 0;
    if (bayar <= 0)          { showToast('Masukkan jumlah uang yang diterima!', 'error'); return; }
    if (bayar < modalTotal)  { showToast('Uang yang diterima kurang!', 'error'); return; }
    document.getElementById('input-jumlah-bayar').value = bayar;
  } else {
    document.getElementById('input-jumlah-bayar').value = modalTotal;
  }

  isSubmitting = true;
  const btn = document.getElementById('btn-konfirmasi');
  btn.disabled    = true;
  btn.textContent = '⏳ Memproses...';

  showToast('Memproses pembayaran...', 'info');
  setTimeout(() => document.getElementById('form-bayar').submit(), 600);
}

function fmt(n) { return parseInt(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }

function showToast(message, type = 'info') {
  const container = document.getElementById('toast-container');
  const toast     = document.createElement('div');
  toast.className = 'toast toast-' + type;
  const icons     = { success: '✅', error: '❌', info: 'ℹ️' };
  toast.innerHTML = `<span>${icons[type]}</span><span>${message}</span>`;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

// ── Web Audio Notification (no MP3 needed) ──────────────────
let _audioCtx = null;

function aktifkanNotif() {
  try {
    _audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    _audioCtx.resume();
    const btn = document.getElementById('btn-notif');
    if (btn) { btn.textContent = '🔔 Suara Aktif'; btn.style.color = '#4ade80'; btn.style.borderColor = 'rgba(74,222,128,.4)'; }
    // Test sound
    playNotifSound();
    showToast('✅ Notifikasi suara aktif!', 'success');
  } catch(e) {
    console.warn('Audio gagal diaktifkan:', e);
  }
}

function playNotifSound() {
  try {
    const ctx = _audioCtx || new (window.AudioContext || window.webkitAudioContext)();
    if (ctx.state === 'suspended') ctx.resume();

    function bell(freq, when, duration, volume) {
      const sine = ctx.createOscillator();
      const tri  = ctx.createOscillator();
      const gain = ctx.createGain();
      sine.type = 'sine';
      tri.type  = 'triangle';
      sine.frequency.value = freq;
      tri.frequency.value  = freq * 2;
      sine.connect(gain);
      tri.connect(gain);
      gain.connect(ctx.destination);
      gain.gain.setValueAtTime(0, when);
      gain.gain.linearRampToValueAtTime(volume, when + 0.008);
      gain.gain.exponentialRampToValueAtTime(volume * 0.3, when + 0.1);
      gain.gain.exponentialRampToValueAtTime(0.0001, when + duration);
      sine.start(when); sine.stop(when + duration + 0.05);
      tri.start(when);  tri.stop(when + duration + 0.05);
    }

    const t = ctx.currentTime;
    bell(523.25, t + 0.0,  0.6, 0.35); // C5 - do
    bell(659.25, t + 0.15, 0.6, 0.30); // E5 - mi
    bell(783.99, t + 0.30, 0.9, 0.40); // G5 - sol

  } catch(e) {
    console.warn('Web Audio tidak tersedia:', e);
  }
}

// ── AUTO POLLING: cek pesanan baru tiap 10 detik ─────────────
let _knownCount = {{ $pesanan->count() }};
let _knownSiap  = {{ $pesanan->where('status','siap')->count() }};
let _polling    = true;

async function cekPesananBaru() {
  if (!_polling) return;
  try {
    const res  = await fetch('/kasir/api/pending-count', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    if (!res.ok) return;
    const data = await res.json();

    // Cek pesanan baru masuk
    if (data.count > _knownCount) {
      _polling = false;
      const bell = document.getElementById('bell-icon');
      if (bell) bell.style.animation = 'bellRing 0.5s ease infinite';
      playNotifSound();
      if ('Notification' in window && Notification.permission === 'granted') {
        new Notification('🔔 Pesanan Baru!', { body: `${data.count} pesanan aktif masuk.` });
      }
      showToast('🔔 Pesanan baru masuk! Memuat ulang...', 'info');
      setTimeout(() => location.reload(), 2000);
      return;
    }

    // Cek pesanan yang baru jadi SIAP dari dapur
    if (typeof data.siap !== 'undefined' && data.siap > _knownSiap) {
      _knownSiap = data.siap;
      playSiapSound();
      if ('Notification' in window && Notification.permission === 'granted') {
        new Notification('🍽️ Pesanan Siap!', { body: 'Makanan sudah selesai dimasak — proses pembayaran.' });
      }
      showToast('🍽️ Pesanan siap di dapur! Memuat ulang...', 'info');
      _polling = false;
      setTimeout(() => location.reload(), 2000);
      return;
    }

    if (data.count < _knownCount) {
      _polling = false;
      showToast('🔴 Ada pesanan yang dibatalkan pelanggan! Memuat ulang...', 'warning');
      setTimeout(() => location.reload(), 2000);
    } else {
      _knownCount = data.count;
    }
  } catch(e) { /* silent */ }
}

setInterval(cekPesananBaru, 10000);

// ── Suara khusus "Siap" (nada berbeda lebih meriah) ─────────
function playSiapSound() {
  try {
    const ctx = _audioCtx || new (window.AudioContext || window.webkitAudioContext)();
    if (ctx.state === 'suspended') ctx.resume();
    function bell(freq, when, dur, vol) {
      const osc  = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.value = freq;
      osc.connect(gain); gain.connect(ctx.destination);
      gain.gain.setValueAtTime(0, when);
      gain.gain.linearRampToValueAtTime(vol, when + 0.01);
      gain.gain.exponentialRampToValueAtTime(0.0001, when + dur);
      osc.start(when); osc.stop(when + dur + 0.05);
    }
    const t = ctx.currentTime;
    bell(880,   t,      0.5, 0.4);  // A5
    bell(1046,  t+0.12, 0.5, 0.35); // C6
    bell(1318,  t+0.24, 0.8, 0.45); // E6 — lebih tinggi dari notif biasa
  } catch(e) {}
}

// Minta izin notifikasi browser saat halaman dimuat
if ('Notification' in window && Notification.permission === 'default') {
  Notification.requestPermission();
}

// ── Scroll ke card siap pertama ───────────────────────────────
function scrollToSiap() {
  const card = document.querySelector('.pesanan-card.siap');
  if (card) card.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ── Reverb (jika aktif) ──────────────────────────────────────
if (typeof Pusher !== 'undefined') {
  window.Pusher = Pusher;
  var EchoClass = window.LaravelEcho || window.Echo;
  if (EchoClass) {
    window.echoInstance = new EchoClass({
      broadcaster: 'reverb',
      key: '{{ env("REVERB_APP_KEY", "2zodcq8juxkvk2pzd3bj") }}',
      wsHost: '127.0.0.1',
      wsPort: 8080,
      forceTLS: false,
      enabledTransports: ['ws', 'wss'],
    });
    window.echoInstance.channel('kasir').listen('pesanan.baru', () => {
      _polling = false;
      playNotifSound();
      showToast('🔔 Pesanan baru masuk!', 'info');
      setTimeout(() => location.reload(), 1500);
    });
    console.info('✅ Reverb aktif');
  }
}
</script>

<style>
@keyframes bellRing {
  0%,100% { transform: rotate(0); }
  25%     { transform: rotate(-20deg); }
  75%     { transform: rotate(20deg); }
}
@keyframes slideDown {
  from { opacity:0; transform:translateY(-10px); }
  to   { opacity:1; transform:translateY(0); }
}
</style>
@endsection