@extends('layouts.kasir')
@section('title','POS — Input Pesanan')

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
html, body { background: var(--bg-primary); color: var(--text-primary); font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }

.pos-wrap { display: grid; grid-template-columns: 1fr 380px; gap: 20px; height: calc(100vh - 120px); overflow: hidden; padding: 20px; }
.pos-menu { overflow-y: auto; padding-right: 8px; scroll-behavior: smooth; }
.pos-menu::-webkit-scrollbar { width: 6px; }
.pos-menu::-webkit-scrollbar-track { background: transparent; }
.pos-menu::-webkit-scrollbar-thumb { background: var(--border-light); border-radius: 3px; }
.pos-menu::-webkit-scrollbar-thumb:hover { background: var(--primary); }

.pos-panel { background: linear-gradient(135deg, rgba(31,31,31,0.8), rgba(20,20,20,0.9)); border: 1px solid var(--glass-border); border-radius: 16px; display: flex; flex-direction: column; height: 100%; overflow: hidden; backdrop-filter: blur(20px); box-shadow: var(--shadow-lg); }

.menu-search-wrap { display: flex; gap: 10px; margin-bottom: 16px; position: relative; }
.menu-search-wrap input { flex: 1; padding: 12px 16px 12px 40px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 12px; color: var(--text-primary); font-size: 14px; transition: all 0.2s; outline: none; }
.menu-search-wrap input::placeholder { color: var(--text-tertiary); }
.menu-search-wrap input:focus { background: rgba(255,255,255,0.08); border-color: var(--primary); box-shadow: 0 0 0 3px rgba(184,134,11,0.1); }
.menu-search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 16px; pointer-events: none; }

.cat-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
.cat-tab { padding: 8px 16px; border-radius: 20px; border: 1px solid var(--border-light); background: rgba(255,255,255,0.03); color: var(--text-secondary); cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); white-space: nowrap; }
.cat-tab:hover { border-color: var(--primary); background: rgba(184,134,11,0.1); color: var(--primary-light); }
.cat-tab.active { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #000; border-color: var(--primary); font-weight: 600; box-shadow: 0 0 12px rgba(184,134,11,0.3); }

.menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; }
.menu-tile { background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02)); border: 1px solid var(--glass-border); border-radius: 12px; overflow: hidden; cursor: pointer; transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); position: relative; display: flex; flex-direction: column; }
.menu-tile:hover { border-color: var(--primary); transform: translateY(-4px); box-shadow: 0 8px 20px rgba(184,134,11,0.2); }
.menu-tile.in-cart { border-color: var(--primary) !important; box-shadow: inset 0 0 0 1px rgba(184,134,11,0.5), 0 0 12px rgba(184,134,11,0.2); background: linear-gradient(135deg, rgba(184,134,11,0.08), rgba(184,134,11,0.04)); }

.tile-img { height: 100px; overflow: hidden; background: linear-gradient(135deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)); position: relative; }
.tile-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
.menu-tile:hover .tile-img img { transform: scale(1.12); }
.tile-img-fallback { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 32px; background: linear-gradient(135deg, #2a2015, #1a1410); }

.tile-qty-badge { position: absolute; top: 8px; right: 8px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #000; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; box-shadow: 0 4px 12px rgba(184,134,11,0.4); animation: badgePulse 2s ease-in-out infinite; }
@keyframes badgePulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }

.tile-body { padding: 10px; flex: 1; display: flex; flex-direction: column; }
.tile-name { font-size: 13px; font-weight: 600; margin-bottom: 4px; line-height: 1.3; color: var(--text-primary); }
.tile-cat  { font-size: 11px; color: var(--text-tertiary); margin-bottom: 6px; }
.tile-price { font-size: 14px; font-weight: 700; color: var(--primary-light); margin-top: auto; }

.panel-head { padding: 16px 18px; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center; }
.panel-head-title    { font-weight: 600; font-size: 15px; color: var(--text-primary); }
.panel-head-subtitle { font-size: 12px; color: var(--text-tertiary); margin-top: 4px; display: flex; align-items: center; gap: 8px; }

.table-input { width: 45px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-light); border-radius: 8px; color: var(--text-primary); text-align: center; font-size: 12px; padding: 4px 8px; outline: none; transition: all 0.2s; }
.table-input:focus { background: rgba(255,255,255,0.1); border-color: var(--primary); }

.btn-reset { padding: 8px 14px; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: var(--danger-light); border-radius: 8px; font-size: 13px; cursor: pointer; transition: all 0.2s; }
.btn-reset:hover { background: rgba(239,68,68,0.25); border-color: var(--danger); }

.panel-body { flex: 1; overflow-y: auto; padding: 12px; min-height: 0; }
.panel-body::-webkit-scrollbar { width: 6px; }
.panel-body::-webkit-scrollbar-track { background: transparent; }
.panel-body::-webkit-scrollbar-thumb { background: var(--border-light); border-radius: 3px; }
.panel-body::-webkit-scrollbar-thumb:hover { background: var(--primary); }

.pelanggan-input-group { padding: 12px 18px; border-bottom: 1px solid var(--glass-border); }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
.form-input { width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary); font-size: 13px; outline: none; transition: all 0.2s; }
.form-input::placeholder { color: var(--text-tertiary); }
.form-input:focus { background: rgba(255,255,255,0.08); border-color: var(--primary); box-shadow: 0 0 0 3px rgba(184,134,11,0.1); }

.empty-cart { text-align: center; padding: 60px 20px; color: var(--text-tertiary); }
.empty-cart-icon { font-size: 48px; margin-bottom: 12px; opacity: 0.5; }
.empty-cart-text { font-size: 14px; font-weight: 500; margin-bottom: 4px; }
.empty-cart-hint { font-size: 12px; }

.order-item { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px; border-radius: 10px; background: rgba(255,255,255,0.03); border: 1px solid var(--border); margin-bottom: 10px; min-height: 68px; overflow: hidden; transition: all 0.2s; }
.order-item:hover { background: rgba(255,255,255,0.05); border-color: var(--border-light); }
.order-item-content { flex: 1; min-width: 0; }
.order-item-name  { font-size: 13px; font-weight: 600; line-height: 1.4; word-break: break-word; color: var(--text-primary); }
.order-item-price { font-size: 12px; color: var(--primary-light); margin-top: 4px; }

.qty-ctrl { display: flex; align-items: center; gap: 8px; min-width: 72px; justify-content: flex-end; }
.qty-btn { width: 24px; height: 24px; border-radius: 50%; border: 1px solid var(--border-light); background: rgba(255,255,255,0.03); color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; transition: all 0.2s; outline: none; }
.qty-btn:hover { background: var(--primary); border-color: var(--primary); color: #000; transform: scale(1.1); }
.qty-display { min-width: 24px; text-align: center; font-size: 13px; font-weight: 600; color: var(--text-primary); }

.panel-foot { flex-shrink: 0; padding: 16px 18px; border-top: 1px solid var(--glass-border); background: rgba(255,255,255,0.02); max-height: 50%; overflow-y: auto; }
.panel-foot::-webkit-scrollbar { width: 6px; }
.panel-foot::-webkit-scrollbar-thumb { background: var(--border-light); border-radius: 3px; }

.totals-section { margin-bottom: 12px; }
.total-row { display: flex; justify-content: space-between; font-size: 13px; padding: 6px 0; color: var(--text-secondary); }
.total-row span:last-child { font-weight: 500; }
.total-divider { border-top: 1px solid var(--glass-border); margin: 8px 0; padding-top: 8px; }
.total-final-row { display: flex; justify-content: space-between; align-items: center; }
.total-final-label { font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-primary); }
.total-final-value { font-size: 22px; font-weight: 700; color: var(--primary-light); }

.form-group { margin-bottom: 12px; }
.form-select { width: 100%; padding: 10px 12px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary); font-size: 13px; outline: none; transition: all 0.2s; cursor: pointer; }
.form-select:focus { background: rgba(255,255,255,0.08); border-color: var(--primary); box-shadow: 0 0 0 3px rgba(184,134,11,0.1); }
.form-select option { background: var(--bg-secondary); color: var(--text-primary); }

.cash-area { background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.2); border-radius: 8px; padding: 10px; margin-bottom: 12px; }
.cash-input { width: 100%; padding: 8px 10px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 6px; color: var(--text-primary); font-size: 13px; outline: none; margin-bottom: 8px; transition: all 0.2s; }
.cash-input:focus { background: rgba(255,255,255,0.08); border-color: var(--primary); }

.kembalian-display { display: flex; justify-content: space-between; font-size: 13px; color: var(--text-secondary); }
.kembalian-value { font-weight: 600; color: var(--success-light); }

.cash-warning { padding: 8px 10px; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); border-radius: 6px; font-size: 12px; color: var(--danger-light); margin-top: 8px; display: none; text-align: center; font-weight: 600; }
.cash-warning.show { display: block; }

.btn { padding: 12px 16px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; outline: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap; }
.btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #000; width: 100%; box-shadow: 0 4px 12px rgba(184,134,11,0.3); }
.btn-primary:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(184,134,11,0.4); }
.btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

.catatan-input { width: 100%; padding: 8px 10px; background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 6px; color: var(--text-primary); font-size: 12px; outline: none; transition: all 0.2s; margin-top: 8px; }
.catatan-input::placeholder { color: var(--text-tertiary); }
.catatan-input:focus { background: rgba(255,255,255,0.05); border-color: var(--primary); }

.modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; animation: fadeIn 0.25s ease; }
.modal-overlay.open { display: flex; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.modal { background: linear-gradient(135deg, rgba(31,31,31,0.95), rgba(20,20,20,0.98)); border: 1px solid var(--glass-border); border-radius: 16px; box-shadow: var(--shadow-lg); animation: slideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1); max-height: 90vh; overflow-y: auto; }
@keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
.modal-title { display: flex; justify-content: space-between; align-items: center; font-size: 16px; font-weight: 700; padding: 20px; border-bottom: 1px solid var(--glass-border); color: var(--text-primary); }
.modal-close { background: rgba(255,255,255,0.1); border: 1px solid var(--border); color: var(--text-secondary); width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: all 0.2s; outline: none; }
.modal-close:hover { background: rgba(255,255,255,0.15); color: var(--text-primary); }

.qris-header { text-align: center; padding: 20px; }
.qris-status-badge { display: inline-flex; padding: 8px 14px; background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(245,158,11,0.1)); border: 1px solid rgba(245,158,11,0.3); border-radius: 20px; font-size: 12px; font-weight: 600; color: var(--warning-light); align-items: center; gap: 6px; }
.status-pulse { width: 8px; height: 8px; background: var(--warning-light); border-radius: 50%; animation: pulse 2s ease-in-out infinite; }
@keyframes pulse { 0%, 100% { opacity: 0.8; transform: scale(1); } 50% { opacity: 1; transform: scale(1.2); } }
.qris-card { background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); border-radius: 14px; padding: 20px; text-align: center; margin: 20px; }
.qris-brand { font-size: 12px; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 1px; }
.qris-subtitle { font-size: 12px; color: var(--text-tertiary); margin-bottom: 16px; }
.qris-code-wrapper { position: relative; width: 240px; margin: 0 auto 16px; background: white; padding: 12px; border-radius: 14px; }
.qris-code-wrapper img { width: 100%; height: auto; display: block; border-radius: 10px; }
.qris-store-name { font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-top: 8px; letter-spacing: 0.5px; }
.qris-methods { display: flex; gap: 6px; flex-wrap: wrap; justify-content: center; margin: 16px 0; }
.qris-method-badge { padding: 4px 10px; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 16px; font-size: 11px; color: var(--text-tertiary); }
.qris-amount { background: rgba(184,134,11,0.1); border: 1px solid rgba(184,134,11,0.2); border-radius: 10px; padding: 14px; margin: 16px; text-align: center; }
.qris-amount-label { font-size: 11px; color: var(--text-tertiary); margin-bottom: 4px; }
.qris-amount-value { font-size: 28px; font-weight: 700; color: var(--primary-light); }
.qris-buttons { display: flex; flex-direction: column; gap: 10px; padding: 0 20px 20px; }
.qris-btn { padding: 12px 16px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; outline: none; }
.qris-btn-confirm { background: linear-gradient(135deg, var(--success), #059669); color: white; }
.qris-btn-confirm:hover { transform: translateY(-2px); }
.qris-btn-upload { background: rgba(255,255,255,0.05); border: 1px solid var(--border-light); color: var(--text-secondary); }
.qris-btn-upload:hover { background: rgba(255,255,255,0.1); border-color: var(--primary); color: var(--primary-light); }
.qris-upload-area { margin: 20px; padding: 16px; background: rgba(255,255,255,0.02); border: 2px dashed var(--border-light); border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.2s; }
.qris-upload-area:hover { border-color: var(--primary); }
.qris-upload-label { font-size: 12px; color: var(--text-secondary); }
#qris-file-input { display: none; }
.qris-preview { margin: 16px; border-radius: 10px; overflow: hidden; }
.qris-preview img { width: 100%; height: auto; display: block; border-radius: 10px; }

.debit-header { text-align: center; padding: 20px; }
.edc-card { width: 80px; height: 50px; background: linear-gradient(135deg, #1a6bb5, #0a4080); border-radius: 8px; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 28px; }
.debit-status-badge { display: inline-flex; padding: 8px 14px; background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(59,130,246,0.1)); border: 1px solid rgba(59,130,246,0.3); border-radius: 20px; font-size: 12px; font-weight: 600; color: #60a5fa; margin: 12px 0; align-items: center; gap: 6px; }
.debit-loading { width: 8px; height: 8px; background: #60a5fa; border-radius: 50%; animation: loading 1.5s ease-in-out infinite; }
@keyframes loading { 0%, 100% { opacity: 0.5; } 50% { opacity: 1; } }
.debit-instructions { font-size: 13px; color: var(--text-secondary); margin-bottom: 16px; line-height: 1.6; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 8px; padding: 12px; }
.debit-amount { background: rgba(59,130,246,0.1); border: 1px solid rgba(59,130,246,0.2); border-radius: 10px; padding: 14px; margin: 16px; text-align: center; }
.debit-amount-label { font-size: 11px; color: var(--text-tertiary); margin-bottom: 4px; }
.debit-amount-value { font-size: 28px; font-weight: 700; color: #60a5fa; }
.debit-form { padding: 0 20px; margin-bottom: 20px; }
.debit-buttons { display: flex; gap: 10px; padding: 0 20px 20px; }
.debit-btn { flex: 1; padding: 12px 16px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; outline: none; }
.debit-btn-success { background: linear-gradient(135deg, var(--success), #059669); color: white; }
.debit-btn-success:hover { transform: translateY(-2px); }
.debit-btn-fail { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: var(--danger-light); }
.debit-btn-fail:hover { background: rgba(239,68,68,0.25); border-color: var(--danger); }

.toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 2000; }
.toast { background: linear-gradient(135deg, rgba(31,31,31,0.95), rgba(20,20,20,0.98)); border: 1px solid var(--glass-border); border-radius: 10px; padding: 14px 16px; margin-bottom: 10px; color: var(--text-primary); font-size: 13px; font-weight: 500; box-shadow: var(--shadow-lg); animation: toastSlideIn 0.3s cubic-bezier(0.4, 0, 0.2, 1); min-width: 280px; display: flex; align-items: center; gap: 10px; }
@keyframes toastSlideIn { from { opacity: 0; transform: translateX(400px); } to { opacity: 1; transform: translateX(0); } }
.toast-success { border-left: 3px solid var(--success); }
.toast-error   { border-left: 3px solid var(--danger); }
.toast-info    { border-left: 3px solid var(--primary); }
.toast-icon { font-size: 16px; flex-shrink: 0; }

@media (max-width: 1200px) {
  .pos-wrap { grid-template-columns: 1fr 320px; gap: 16px; }
  .menu-grid { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); }
}
@media (max-width: 900px) {
  .pos-wrap { grid-template-columns: 1fr; height: auto; }
  .pos-panel { position: fixed; right: 0; top: 120px; width: 360px; bottom: 0; z-index: 100; border-radius: 0; transform: translateX(400px); transition: transform 0.3s ease; }
  .pos-panel.open { transform: translateX(0); }
  .menu-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); }
}
</style>

<div class="pos-wrap">
  <div class="pos-menu">
    <div class="menu-search-wrap">
      <span class="menu-search-icon">🔍</span>
      <input type="text" id="menu-search" placeholder="Cari menu..." oninput="filterMenu()">
    </div>

    <div class="cat-tabs" id="cat-tabs">
      <button class="cat-tab active" data-cat="semua" onclick="filterCat('semua',this)">☕ Semua</button>
      @foreach($menus->keys() as $kat)
        <button class="cat-tab" data-cat="{{ $kat }}" onclick="filterCat('{{ $kat }}',this)">{{ $kat }}</button>
      @endforeach
    </div>

    <div class="menu-grid" id="menu-grid">
      @foreach($menus as $kat => $items)
        @foreach($items as $m)
        <div class="menu-tile" id="tile-{{ $m->id }}" data-cat="{{ $kat }}" data-name="{{ strtolower($m->nama_menu) }}"
             onclick="addToCart({{ $m->id }},'{{ addslashes($m->nama_menu) }}',{{ $m->harga }})">
          <div class="tile-img">
            @if($m->gambar)
              <img src="{{ str_starts_with($m->gambar,'http')?$m->gambar:asset('storage/'.$m->gambar) }}" alt="{{ $m->nama_menu }}"
                   onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
              <div class="tile-img-fallback" style="display:none">☕</div>
            @else
              <div class="tile-img-fallback">☕</div>
            @endif
            <div class="tile-qty-badge" id="badge-{{ $m->id }}" style="display:none">0</div>
          </div>
          <div class="tile-body">
            <div class="tile-name">{{ $m->nama_menu }}</div>
            <div class="tile-cat">{{ $kat }}</div>
            <div class="tile-price">Rp {{ number_format($m->harga,0,',','.') }}</div>
          </div>
        </div>
        @endforeach
      @endforeach
    </div>
  </div>

  <div class="pos-panel">
    <div class="panel-head">
      <div>
        <div class="panel-head-title">🛒 Pesanan #<span id="order-no">{{ rand(1000,9999) }}</span></div>
        <div class="panel-head-subtitle" style="gap:6px;flex-wrap:wrap;margin-top:6px">
          <button type="button" id="btn-pos-dinein" onclick="setPosTipe('dinein')" style="
            padding:4px 10px;border-radius:12px;font-size:11.5px;font-weight:700;cursor:pointer;
            background:rgba(184,134,11,.2);border:1px solid rgba(184,134,11,.5);color:#d4a017;font-family:inherit;
          ">🪑 Dine In</button>
          <button type="button" id="btn-pos-takeaway" onclick="setPosTipe('takeaway')" style="
            padding:4px 10px;border-radius:12px;font-size:11.5px;font-weight:700;cursor:pointer;
            background:rgba(255,255,255,.05);border:1px solid var(--border-light);color:var(--text-tertiary);font-family:inherit;
          ">🛍 Takeaway</button>
          <span id="meja-wrap" style="display:flex;align-items:center;gap:4px;font-size:12px;color:var(--text-tertiary)">
            No.&nbsp;<input type="number" id="no-meja" min="1" max="50" class="table-input" placeholder="–" onwheel="this.blur()" oninput="updateMejaLabel()">
          </span>
        </div>
      </div>
      <button onclick="clearCart()" class="btn-reset">🗑 Reset</button>
    </div>

    <div class="pelanggan-input-group">
      <label class="form-label">Nama Pelanggan</label>
      <input type="text" id="pelanggan-input" class="form-input" placeholder="Masukkan nama pelanggan...">
    </div>

    <div class="panel-body" id="order-items">
      <div class="empty-cart">
        <div class="empty-cart-icon">🛒</div>
        <div class="empty-cart-text">Belum ada item</div>
        <div class="empty-cart-hint">Klik menu untuk menambahkan</div>
      </div>
    </div>

    <div class="panel-foot">
      <div class="totals-section">
        <div class="total-row" id="row-subtotal" style="display:none">
          <span>Subtotal</span>
          <span id="t-sub">Rp 0</span>
        </div>
        <div class="total-row">
          <span>Diskon</span>
          <div style="display:flex;align-items:center;gap:4px">
            <span>- Rp </span>
            <input type="number" id="diskon-input" value="0" min="0"
                   style="width:60px;background:transparent;border:none;border-bottom:1px solid var(--border-light);color:var(--success-light);text-align:right;font-size:13px;outline:none;font-weight:500"
                   oninput="recalc()" onwheel="this.blur()">
          </div>
        </div>

        <div class="total-divider">
          <div class="total-final-row">
            <span class="total-final-label">Total</span>
            <span class="total-final-value" id="t-total">Rp 0</span>
          </div>
        </div>
      </div>

      {{-- Toggle: Kirim ke Dapur --}}
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;padding:10px 12px;
                  background:rgba(20,184,166,.07);border:1px solid rgba(20,184,166,.25);border-radius:10px">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;flex:1;user-select:none">
          <div style="position:relative;width:40px;height:22px;flex-shrink:0">
            <input type="checkbox" id="toggle-dapur" onchange="onDapurToggle()"
                   style="opacity:0;width:0;height:0;position:absolute">
            <span id="toggle-track" style="
              position:absolute;inset:0;border-radius:22px;
              background:rgba(255,255,255,.12);border:1px solid var(--border-light);
              transition:.25s;cursor:pointer;
            "></span>
            <span id="toggle-thumb" style="
              position:absolute;top:3px;left:3px;
              width:16px;height:16px;border-radius:50%;
              background:#fff;transition:.25s;pointer-events:none;
            "></span>
          </div>
          <div>
            <div style="font-size:12.5px;font-weight:600;color:#2dd4bf">🍳 Kirim ke Dapur</div>
            <div id="dapur-hint" style="font-size:11px;color:var(--text-tertiary)">Bayar nanti setelah masak selesai</div>
          </div>
        </label>
      </div>

      {{-- Form pembayaran (sembunyi saat mode dapur aktif) --}}
      <div id="payment-section">
        <div class="form-group">
          <label class="form-label">Metode Pembayaran</label>
          <select id="metode-select" class="form-select" onchange="onMetodeChange()">
            @foreach($metodes as $mt)
              <option value="{{ $mt->id }}" data-kode="{{ $mt->kode }}" data-nama="{{ $mt->nama_metode }}">
                {{ $mt->icon }} {{ $mt->nama_metode }}
              </option>
            @endforeach
          </select>
        </div>

        <div id="cash-area" class="cash-area" style="display:none">
          <label class="form-label">Uang Diterima (Rp)</label>
          <input type="number" id="cash-input" class="cash-input" placeholder="0" oninput="hitungKembalian()" onwheel="this.blur()">
          <div class="kembalian-display">
            <span>Kembalian:</span>
            <span id="kembalian" class="kembalian-value">Rp 0</span>
          </div>
          <div id="cash-warning" class="cash-warning"></div>
        </div>
      </div>

      <input type="text" id="catatan-input" class="catatan-input" placeholder="Catatan (opsional)..." style="margin-bottom:10px">

      <button onclick="prosesTransaksi()" class="btn btn-primary" id="pay-button">💳 Bayar</button>
    </div>
  </div>
</div>

{{-- MODAL QRIS --}}
<div class="modal-overlay" id="modal-qris" onclick="if(event.target===this)closeQRIS()">
  <div class="modal" style="width:460px">
    <div class="modal-title">
      Pembayaran QRIS 📱
      <button class="modal-close" onclick="closeQRIS()">✕</button>
    </div>
    <div class="qris-header">
      <div class="qris-status-badge"><span class="status-pulse"></span>Menunggu Pembayaran</div>
    </div>
    <div class="qris-card">
      <div class="qris-brand">☕ BREWORA COFFEE</div>
      <div class="qris-subtitle">Scan dengan aplikasi apapun ✅</div>
      <div class="qris-code-wrapper">
        <img src="{{ asset('images/qris-ku.jpg') }}" alt="QRIS Code">
      </div>
      <div class="qris-store-name">☕ BREWORA</div>
      <div style="font-size:11px;color:var(--text-tertiary);margin-top:4px">Powered by QRIS Indonesia</div>
    </div>
    <div class="qris-amount">
      <div class="qris-amount-label">Total Pembayaran</div>
      <div class="qris-amount-value" id="qris-total">Rp 0</div>
    </div>
    <div class="qris-methods">
      @foreach(['GoPay','OVO','DANA','ShopeePay','LinkAja','m-Banking'] as $app)
        <span class="qris-method-badge">{{ $app }}</span>
      @endforeach
    </div>
    <div class="qris-buttons">
      <button onclick="konfirmasiQRIS()" class="qris-btn qris-btn-confirm">✅ Saya Sudah Terima Pembayaran</button>
      <button onclick="toggleQRISUpload()" class="qris-btn qris-btn-upload">📷 Upload Bukti Pembayaran</button>
    </div>
    <div id="qris-upload-section" style="display:none">
      <div class="qris-upload-area" onclick="document.getElementById('qris-file-input').click()">
        <div style="font-size:20px;margin-bottom:6px">📸</div>
        <div class="qris-upload-label">Klik untuk upload bukti pembayaran</div>
      </div>
      <input type="file" id="qris-file-input" accept="image/*" onchange="previewQRIS(event)">
      <div id="qris-preview" class="qris-preview" style="display:none"></div>
    </div>
  </div>
</div>

{{-- MODAL DEBIT --}}
<div class="modal-overlay" id="modal-debit" onclick="if(event.target===this)closeDebit()">
  <div class="modal" style="width:420px">
    <div class="modal-title">
      Pembayaran Debit 💳
      <button class="modal-close" onclick="closeDebit()">✕</button>
    </div>
    <div class="debit-header">
      <div class="edc-card">💳</div>
      <div class="debit-status-badge"><span class="debit-loading"></span>Menunggu Approval Bank</div>
    </div>
    <div class="debit-instructions">Masukkan kartu debit ke mesin EDC dan minta pelanggan input PIN untuk melanjutkan</div>
    <div class="debit-amount">
      <div class="debit-amount-label">Total Tagihan</div>
      <div class="debit-amount-value" id="debit-total">Rp 0</div>
    </div>
    <div class="debit-form">
      <label class="form-label">No Referensi EDC</label>
      <input type="text" id="kode-ref-input" class="form-input" placeholder="Masukkan kode referensi dari EDC...">
    </div>
    <div class="debit-buttons">
      <button onclick="konfirmasiDebit()" class="debit-btn debit-btn-success">✅ Pembayaran Berhasil</button>
      <button onclick="closeDebit()" class="debit-btn debit-btn-fail">❌ Pembayaran Gagal</button>
    </div>
  </div>
</div>

{{-- HIDDEN FORM --}}
<form method="POST" action="{{ route('kasir.pos.store') }}" id="pos-form">
  @csrf
  <input type="hidden" name="metode_id"      id="f-metode">
  <input type="hidden" name="jumlah_bayar"   id="f-jumlah-bayar">
  <input type="hidden" name="no_meja"        id="f-meja">
  <input type="hidden" name="catatan"        id="f-catatan">
  <input type="hidden" name="diskon"         id="f-diskon">
  <input type="hidden" name="kode_referensi" id="f-ref">
  <input type="hidden" name="pelanggan"      id="f-pelanggan">
  <input type="hidden" name="kirim_ke_dapur" id="f-kirim-dapur" value="0">
  <div id="items-container"></div>
</form>

@endsection

@section('scripts')
<script>
let cart       = {};
let totalAkhir = 0;
let isSubmitting = false;

let _posTipe    = 'dinein';
let _modeDapur  = false;

function setPosTipe(t) {
  _posTipe = t;
  const btnDI  = document.getElementById('btn-pos-dinein');
  const btnTA  = document.getElementById('btn-pos-takeaway');
  const mejaW  = document.getElementById('meja-wrap');

  const activeStyle   = 'background:rgba(184,134,11,.2);border:1px solid rgba(184,134,11,.5);color:#d4a017;';
  const inactiveStyle = 'background:rgba(255,255,255,.05);border:1px solid var(--border-light);color:var(--text-tertiary);';

  if (t === 'dinein') {
    btnDI.style.cssText += activeStyle;
    btnTA.style.cssText += inactiveStyle;
    mejaW.style.display = 'flex';
  } else {
    btnTA.style.cssText += activeStyle;
    btnDI.style.cssText += inactiveStyle;
    mejaW.style.display = 'none';
    document.getElementById('no-meja').value = '';
  }
}

function updateMejaLabel() { /* kept for compatibility */ }

// ── Toggle Kirim ke Dapur ──
function onDapurToggle() {
  _modeDapur = document.getElementById('toggle-dapur').checked;

  const track  = document.getElementById('toggle-track');
  const thumb  = document.getElementById('toggle-thumb');
  const payBtn = document.getElementById('pay-button');
  const paySection = document.getElementById('payment-section');
  const hint   = document.getElementById('dapur-hint');

  if (_modeDapur) {
    track.style.background   = 'rgba(20,184,166,.5)';
    track.style.borderColor  = 'rgba(20,184,166,.7)';
    thumb.style.left         = '21px';
    paySection.style.display = 'none';
    payBtn.textContent       = '🍳 Kirim ke Dapur';
    payBtn.style.background  = 'linear-gradient(135deg,#0d9488,#0f766e)';
    payBtn.style.color       = '#fff';
    payBtn.style.boxShadow   = '0 4px 12px rgba(20,184,166,.3)';
    hint.textContent         = 'Mode aktif — bayar nanti setelah masak';
  } else {
    track.style.background   = 'rgba(255,255,255,.12)';
    track.style.borderColor  = 'var(--border-light)';
    thumb.style.left         = '3px';
    paySection.style.display = 'block';
    payBtn.textContent       = '💳 Bayar';
    payBtn.style.background  = 'linear-gradient(135deg, var(--primary), var(--primary-dark))';
    payBtn.style.color       = '#000';
    payBtn.style.boxShadow   = '0 4px 12px rgba(184,134,11,.3)';
    hint.textContent         = 'Bayar nanti setelah masak selesai';
    recalc();
  }
}

// ===== CART =====
function addToCart(id, nama, harga) {
  if (!cart[id]) cart[id] = { id, nama, harga, qty: 0 };
  cart[id].qty++;
  renderCart();
  updateTileBadge(id);
  showToast('Item ditambahkan', 'success');
}

function changeQty(id, delta) {
  if (!cart[id]) return;
  cart[id].qty += delta;
  if (cart[id].qty <= 0) delete cart[id];
  renderCart();
  updateTileBadge(id);
}

function updateTileBadge(id) {
  const badge = document.getElementById('badge-' + id);
  const tile  = document.getElementById('tile-' + id);
  if (!badge) return;
  if (cart[id] && cart[id].qty > 0) {
    badge.textContent = cart[id].qty;
    badge.style.display = 'flex';
    tile.classList.add('in-cart');
  } else {
    badge.style.display = 'none';
    tile.classList.remove('in-cart');
  }
}

function renderCart() {
  const container = document.getElementById('order-items');
  const items = Object.values(cart);
  if (items.length === 0) {
    container.innerHTML = `<div class="empty-cart"><div class="empty-cart-icon">🛒</div><div class="empty-cart-text">Belum ada item</div><div class="empty-cart-hint">Klik menu untuk menambahkan</div></div>`;
    recalc();
    return;
  }
  container.innerHTML = items.map(item => `
    <div class="order-item">
      <div class="order-item-content">
        <div class="order-item-name">${item.nama}</div>
        <div class="order-item-price">Rp ${fmt(item.harga * item.qty)}</div>
      </div>
      <div class="qty-ctrl" onwheel="event.stopPropagation(); event.preventDefault()">
        <button type="button" class="qty-btn" onclick="changeQty(${item.id},-1)">−</button>
        <span class="qty-display">${item.qty}</span>
        <button type="button" class="qty-btn" onclick="changeQty(${item.id},1)">+</button>
      </div>
    </div>`).join('');
  recalc();
}

function clearCart() {
  if (Object.keys(cart).length === 0) { showToast('Keranjang sudah kosong', 'info'); return; }
  Object.keys(cart).forEach(id => { cart[id].qty = 0; updateTileBadge(id); });
  cart = {};
  renderCart();
  showToast('Keranjang direset', 'success');
}

// ===== KALKULASI — Nett, tanpa PPN, tanpa fee =====
function recalc() {
  const sub    = Object.values(cart).reduce((s, i) => s + i.harga * i.qty, 0);
  const diskon = parseInt(document.getElementById('diskon-input').value) || 0;

  totalAkhir = Math.max(0, sub - diskon);

  document.getElementById('t-sub').textContent   = 'Rp ' + fmt(sub);
  document.getElementById('t-total').textContent = 'Rp ' + fmt(totalAkhir);

  // Tampilkan subtotal hanya jika ada diskon
  document.getElementById('row-subtotal').style.display = diskon > 0 ? 'flex' : 'none';

  hitungKembalian();
}

// ===== KEMBALIAN =====
function hitungKembalian() {
  const bayar   = parseInt(document.getElementById('cash-input').value) || 0;
  const kembali = bayar - totalAkhir;
  const el      = document.getElementById('kembalian');
  const display = document.querySelector('.kembalian-display');
  const warning = document.getElementById('cash-warning');
  const payBtn  = document.getElementById('pay-button');

  if (bayar > 0 && kembali < 0) {
    display.style.display = 'none';
    warning.classList.add('show');
    warning.textContent = `❌ Uang kurang Rp ${fmt(Math.abs(kembali))}`;
    payBtn.disabled = true;
  } else {
    display.style.display = 'flex';
    el.textContent = 'Rp ' + fmt(Math.max(0, kembali));
    warning.classList.remove('show');
    payBtn.disabled = false;
  }
}

// ===== METODE =====
function onMetodeChange() {
  const sel  = document.getElementById('metode-select');
  const kode = sel.options[sel.selectedIndex].dataset.kode;
  document.getElementById('cash-area').style.display = kode === 'cash' ? 'block' : 'none';

  if (kode !== 'cash') {
    document.getElementById('cash-input').value = '';
    document.getElementById('cash-warning').classList.remove('show');
    document.getElementById('pay-button').disabled = false;
  }

  recalc();
}

// ===== PROSES =====
function prosesTransaksi() {
  if (Object.keys(cart).length === 0) { showToast('Tambahkan item terlebih dahulu!', 'error'); return; }

  const pelanggan = document.getElementById('pelanggan-input').value.trim();
  if (!pelanggan) { showToast('Nama pelanggan harus diisi!', 'error'); return; }

  // Mode Kirim ke Dapur — tidak perlu pembayaran sekarang
  if (_modeDapur) {
    submitForm(0, true);
    return;
  }

  const sel  = document.getElementById('metode-select');
  const kode = sel.options[sel.selectedIndex].dataset.kode;

  if (kode === 'cash') {
    const bayar = parseInt(document.getElementById('cash-input').value) || 0;
    if (bayar <= 0)         { showToast('Masukkan jumlah uang yang diterima!', 'error'); return; }
    if (bayar < totalAkhir) { showToast(`Uang kurang Rp ${fmt(totalAkhir - bayar)}`, 'error'); return; }
    submitForm(bayar);
  } else if (kode === 'qris') {
    openQRIS();
  } else if (kode === 'debit') {
    openDebit();
  } else {
    submitForm(totalAkhir);
  }
}

// ===== QRIS =====
function openQRIS() {
  document.getElementById('qris-total').textContent = 'Rp ' + fmt(totalAkhir);
  document.getElementById('qris-upload-section').style.display = 'none';
  document.getElementById('qris-preview').style.display = 'none';
  document.getElementById('qris-file-input').value = '';
  document.getElementById('modal-qris').classList.add('open');
}
function closeQRIS() { document.getElementById('modal-qris').classList.remove('open'); }
function toggleQRISUpload() {
  const s = document.getElementById('qris-upload-section');
  s.style.display = s.style.display === 'none' ? 'block' : 'none';
}
function previewQRIS(event) {
  const file = event.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (e) => {
    const preview = document.getElementById('qris-preview');
    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
    preview.style.display = 'block';
  };
  reader.readAsDataURL(file);
}
function konfirmasiQRIS() {
  closeQRIS();
  submitForm(totalAkhir);
}

// ===== DEBIT =====
function openDebit() {
  document.getElementById('debit-total').textContent = 'Rp ' + fmt(totalAkhir);
  document.getElementById('kode-ref-input').value = '';
  document.getElementById('modal-debit').classList.add('open');
}
function closeDebit() { document.getElementById('modal-debit').classList.remove('open'); }
function konfirmasiDebit() {
  document.getElementById('f-ref').value = document.getElementById('kode-ref-input').value;
  closeDebit();
  submitForm(totalAkhir);
}

// ===== SUBMIT =====
function submitForm(jumlahBayar, keDapur = false) {
  if (isSubmitting) { showToast('Sedang memproses...', 'info'); return; }

  isSubmitting = true;
  const payBtn = document.getElementById('pay-button');
  payBtn.disabled    = true;
  payBtn.textContent = keDapur ? '⏳ Mengirim ke Dapur...' : '⏳ Memproses...';

  const sel = document.getElementById('metode-select');
  document.getElementById('f-metode').value       = keDapur ? '' : sel.value;
  document.getElementById('f-jumlah-bayar').value  = jumlahBayar;
  document.getElementById('f-meja').value          = document.getElementById('no-meja').value;
  document.getElementById('f-catatan').value       = document.getElementById('catatan-input').value;
  document.getElementById('f-diskon').value        = document.getElementById('diskon-input').value || 0;
  document.getElementById('f-pelanggan').value     = document.getElementById('pelanggan-input').value;
  document.getElementById('f-kirim-dapur').value   = keDapur ? '1' : '0';

  const container = document.getElementById('items-container');
  container.innerHTML = '';
  Object.values(cart).forEach((item, i) => {
    container.innerHTML +=
      `<input type="hidden" name="items[${i}][menu_id]" value="${item.id}">` +
      `<input type="hidden" name="items[${i}][jumlah]" value="${item.qty}">`;
  });

  showToast(keDapur ? 'Mengirim pesanan ke dapur...' : 'Memproses transaksi...', 'info');
  setTimeout(() => document.getElementById('pos-form').submit(), 800);
}

// ===== FILTER =====
function filterCat(cat, btn) {
  document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.menu-tile').forEach(tile => {
    tile.style.display = (cat === 'semua' || tile.dataset.cat === cat) ? 'block' : 'none';
  });
}
function filterMenu() {
  const q = document.getElementById('menu-search').value.toLowerCase();
  document.querySelectorAll('.menu-tile').forEach(tile => {
    tile.style.display = tile.dataset.name.includes(q) ? 'block' : 'none';
  });
}

// ===== TOAST =====
function showToast(message, type = 'info') {
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  const icons = { success: '✅', error: '❌', info: 'ℹ️' };
  toast.innerHTML = `<span class="toast-icon">${icons[type]}</span><span>${message}</span>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.animation = 'toastSlideOut 0.3s ease forwards';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

function fmt(n) { return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }

onMetodeChange();
renderCart();
setPosTipe('dinein');
</script>
@endsection