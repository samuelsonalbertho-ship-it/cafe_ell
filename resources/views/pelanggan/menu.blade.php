@extends('layouts.pelanggan')
@section('title','Menu Kopi')

@section('content')
<div style="margin-bottom:28px">
  <div style="font-family:'Playfair Display',serif;font-size:32px;color:var(--amber3);margin-bottom:6px">Menu Kopi Kami ☕</div>
  <div style="font-size:14px;color:var(--text3)">Pilih kopi favorit Anda dari koleksi kami</div>
</div>

{{-- Search & Filter --}}
<div style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap">
  <div style="position:relative;flex:1;min-width:200px">
    <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text3)">🔍</span>
    <input type="text" id="search" placeholder="Cari menu..." class="form-input" style="padding-left:36px" oninput="filterMenu()">
  </div>
</div>

{{-- Kategori tabs --}}
<div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:24px">
  <button class="cat-tab active" data-cat="semua" onclick="setFilter('semua',this)">☕ Semua</button>
  @foreach($kategoris as $k)
    <button class="cat-tab" data-cat="{{ $k }}" onclick="setFilter('{{ $k }}',this)">{{ $k }}</button>
  @endforeach
</div>

{{-- Menu grid per kategori --}}
@foreach($menus as $kat => $items)
<div class="kat-section" data-kat="{{ $kat }}" style="margin-bottom:36px">
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
    <h2 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--text2)">{{ $kat }}</h2>
    <div style="flex:1;height:1px;background:var(--border)"></div>
    <span style="font-size:12px;color:var(--text3)">{{ $items->count() }} menu</span>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:16px">
    @foreach($items as $m)
    <div class="menu-card" id="card-{{ $m->id }}" data-cat="{{ $kat }}" data-name="{{ strtolower($m->nama_menu) }}">
      <div style="height:160px;overflow:hidden;position:relative;border-radius:12px 12px 0 0;background:var(--bg3)">
        @if($m->gambar)
          <img src="{{ str_starts_with($m->gambar,'http')?$m->gambar:asset('storage/'.$m->gambar) }}"
               alt="{{ $m->nama_menu }}"
               style="width:100%;height:100%;object-fit:cover;transition:.4s"
               onerror="this.parentElement.innerHTML='<div style=\'width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:52px;background:linear-gradient(135deg,#1a1000,#0a0800)\'>☕</div>'">
        @else
          <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:52px;background:linear-gradient(135deg,#1a1000,#0a0800)">☕</div>
        @endif
        {{-- Rating badge --}}
        @if($m->ratings_count > 0)
          <div style="position:absolute;bottom:8px;left:8px;background:rgba(0,0,0,.7);padding:3px 8px;border-radius:12px;font-size:11px;backdrop-filter:blur(4px)">
            ⭐ {{ $m->ratings_avg_bintang ? number_format($m->ratings_avg_bintang,1) : '–' }}
          </div>
        @endif
        {{-- Cart qty badge --}}
        <div class="cart-badge" id="cbadge-{{ $m->id }}" style="display:none;position:absolute;top:8px;right:8px;background:var(--amber);color:#000;width:24px;height:24px;border-radius:50%;align-items:center;justify-content:center;font-size:11px;font-weight:700">0</div>
      </div>

      <div style="padding:14px">
        <div style="font-size:10.5px;color:var(--text3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px">{{ $kat }}</div>
        <div style="font-weight:500;font-size:14.5px;margin-bottom:4px;line-height:1.3">{{ $m->nama_menu }}</div>
        <div style="font-size:12px;color:var(--text3);line-height:1.55;margin-bottom:10px;height:36px;overflow:hidden">{{ $m->deskripsi }}</div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <span style="font-size:17px;font-weight:700;color:var(--amber3)">{{ $m->harga_format }}</span>
          <span style="font-size:11px;color:var(--text3)">Stok: {{ $m->stok }}</span>
        </div>
        {{-- Add to cart --}}
        <div id="btn-wrap-{{ $m->id }}">
          <button class="btn btn-primary" style="width:100%;justify-content:center;padding:10px"
                  onclick="addToCart({{ $m->id }},'{{ addslashes($m->nama_menu) }}',{{ $m->harga }})">
            🛒 Tambah ke Keranjang
          </button>
        </div>
        <div id="qty-wrap-{{ $m->id }}" style="display:none">
          <div style="display:flex;align-items:center;justify-content:space-between;background:var(--bg3);border-radius:var(--radius2);padding:6px 10px">
            <button onclick="changeQty({{ $m->id }},-1)" style="width:28px;height:28px;border-radius:50%;border:1px solid var(--border2);background:var(--bg2);color:var(--text);cursor:pointer;font-size:14px;font-weight:700">−</button>
            <span id="qty-{{ $m->id }}" style="font-weight:700;color:var(--amber3)">1</span>
            <button onclick="changeQty({{ $m->id }},1)" style="width:28px;height:28px;border-radius:50%;border:1px solid var(--border2);background:var(--bg2);color:var(--text);cursor:pointer;font-size:14px;font-weight:700">+</button>
          </div>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endforeach

<style>
.cat-tab{padding:8px 18px;border-radius:20px;border:1px solid var(--border);background:var(--card);color:var(--text2);cursor:pointer;font-size:12.5px;font-weight:500;transition:.2s}
.cat-tab.active{background:var(--amber);color:#000;border-color:var(--amber);font-weight:600}
.cat-tab:hover:not(.active){border-color:var(--border2);color:var(--text)}
.menu-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:.3s;backdrop-filter:blur(10px)}
.menu-card:hover{border-color:var(--border2);transform:translateY(-3px);box-shadow:0 16px 48px rgba(0,0,0,.4)}
.menu-card:hover img{transform:scale(1.06)}
</style>
@endsection

@section('scripts')
<script>
let cart = JSON.parse(localStorage.getItem('brewora_cart') || '{}');

function addToCart(id, nama, harga) {
  if (!cart[id]) cart[id] = { id, nama, harga, qty: 0 };
  cart[id].qty++;
  saveCart();
  updateCardUI(id);
  showToast(nama + ' ditambahkan ke keranjang! 🛒');
}

function changeQty(id, delta) {
  if (!cart[id]) return;
  cart[id].qty += delta;
  if (cart[id].qty <= 0) { delete cart[id]; }
  saveCart();
  updateCardUI(id);
}

function updateCardUI(id) {
  const item = cart[id];
  const btnWrap = document.getElementById('btn-wrap-' + id);
  const qtyWrap = document.getElementById('qty-wrap-' + id);
  const qtyEl   = document.getElementById('qty-' + id);
  const badge   = document.getElementById('cbadge-' + id);
  if (item && item.qty > 0) {
    btnWrap.style.display = 'none';
    qtyWrap.style.display = 'block';
    qtyEl.textContent = item.qty;
    badge.textContent = item.qty;
    badge.style.display = 'flex';
  } else {
    btnWrap.style.display = 'block';
    qtyWrap.style.display = 'none';
    badge.style.display = 'none';
  }
  updateCartNav();
}

function saveCart() { localStorage.setItem('brewora_cart', JSON.stringify(cart)); }

// Init UI from existing cart
Object.keys(cart).forEach(id => { if (cart[id].qty > 0) updateCardUI(id); });

function setFilter(cat, btn) {
  document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.kat-section').forEach(sec => {
    sec.style.display = (cat === 'semua' || sec.dataset.kat === cat) ? 'block' : 'none';
  });
}

function filterMenu() {
  const q = document.getElementById('search').value.toLowerCase();
  document.querySelectorAll('.menu-card').forEach(c => {
    c.style.display = c.dataset.name.includes(q) ? 'block' : 'none';
  });
}
</script>
@endsection