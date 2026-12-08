@extends('layouts.pelanggan')
@section('title','Keranjang Belanja')

@section('content')
<div style="max-width:700px;margin:0 auto">
  <div style="margin-bottom:24px">
    <div style="font-family:'Playfair Display',serif;font-size:28px;color:var(--amber3);margin-bottom:4px">🛒 Keranjang Belanja</div>
    <div style="font-size:13px;color:var(--text3)">Periksa pesanan Anda sebelum dikirim ke kasir</div>
  </div>

  <div id="cart-empty" style="display:none;text-align:center;padding:80px 20px">
    <div style="font-size:56px;margin-bottom:14px;opacity:.4">🛒</div>
    <div style="font-size:16px;color:var(--text2);margin-bottom:8px">Keranjang masih kosong</div>
    <div style="font-size:13px;color:var(--text3);margin-bottom:20px">Yuk pilih kopi favorit Anda</div>
    <a href="{{ route('pelanggan.menu') }}" class="btn btn-primary">← Lihat Menu</a>
  </div>

  <div id="cart-content">
    <div id="cart-list" style="display:grid;gap:10px;margin-bottom:24px"></div>

    <div style="margin-bottom:20px">
      {{-- Tipe Pesanan --}}
      <label class="form-label" style="margin-bottom:10px;display:block">Tipe Pesanan</label>
      <div style="display:flex;gap:10px;margin-bottom:16px">
        <button type="button" id="btn-dinein" onclick="setTipe('dinein')" style="
          flex:1;padding:12px;border-radius:12px;cursor:pointer;font-family:inherit;
          font-size:13.5px;font-weight:600;transition:.2s;
          background:linear-gradient(135deg,rgba(200,131,10,.25),rgba(200,131,10,.15));
          border:1.5px solid rgba(200,131,10,.6);color:#d4a96a;
        ">🪑 Dine In</button>
        <button type="button" id="btn-takeaway" onclick="setTipe('takeaway')" style="
          flex:1;padding:12px;border-radius:12px;cursor:pointer;font-family:inherit;
          font-size:13.5px;font-weight:600;transition:.2s;
          background:var(--bg3);border:1.5px solid var(--border2);color:var(--text3);
        ">🛍 Takeaway</button>
      </div>

      {{-- No Meja (hanya tampil saat Dine In) --}}
      <div id="wrap-meja" style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="form-group">
          <label class="form-label">Nomor Meja <span style="color:#ef4444">*</span></label>
          <input type="number" id="no-meja" class="form-input" placeholder="Nomor meja Anda" min="1" max="50">
          <div id="meja-error" style="display:none;font-size:12px;color:#f87171;margin-top:4px">⚠ Nomor meja wajib diisi.</div>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan</label>
          <input type="text" id="catatan" class="form-input" placeholder="cth: less sugar, tanpa es...">
        </div>
      </div>

      {{-- Catatan saja (saat Takeaway) --}}
      <div id="wrap-takeaway" style="display:none">
        <div class="form-group">
          <label class="form-label">Catatan</label>
          <input type="text" id="catatan-takeaway" class="form-input" placeholder="cth: less sugar, tanpa es...">
        </div>
      </div>
    </div>

    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:20px;backdrop-filter:blur(10px)">
      <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;color:var(--text2)">
        <span>Subtotal</span><span id="s-sub">Rp 0</span>
      </div>

      <div style="border-top:1px solid var(--border);margin:10px 0;padding-top:10px;display:flex;justify-content:space-between;align-items:center">
        <span style="font-weight:600;font-size:15px">Total</span>
        <span style="font-size:22px;font-weight:700;color:var(--amber3)" id="s-total">Rp 0</span>
      </div>
      <div style="font-size:11.5px;color:var(--text3);margin-top:6px">* Pembayaran dilakukan di kasir</div>
    </div>

    <button onclick="submitPesanan()" class="btn btn-primary" style="width:100%;justify-content:center;padding:15px;font-size:15px;border-radius:var(--radius)">
      📤 Kirim Pesanan ke Kasir
    </button>
    <a href="{{ route('pelanggan.menu') }}" class="btn btn-secondary" style="width:100%;justify-content:center;padding:12px;margin-top:10px">← Tambah Menu Lagi</a>
  </div>
</div>

<form method="POST" action="{{ route('pelanggan.pesan') }}" id="pesanan-form">
  @csrf
  <div id="form-items"></div>
  <input type="hidden" name="no_meja"      id="f-meja">
  <input type="hidden" name="catatan"      id="f-catatan">
  <input type="hidden" name="tipe_pesanan" id="f-tipe" value="dinein">
</form>
@endsection

@section('scripts')
<script>
let cart = JSON.parse(localStorage.getItem('brewora_cart') || '{}');
const fmt = n => n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

function render() {
  const items = Object.values(cart).filter(i => i.qty > 0);
  const empty = document.getElementById('cart-empty');
  const content = document.getElementById('cart-content');

  if (items.length === 0) {
    empty.style.display = 'block';
    content.style.display = 'none';
    return;
  }
  empty.style.display = 'none';
  content.style.display = 'block';

  document.getElementById('cart-list').innerHTML = items.map(item => `
    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius2);padding:14px;display:flex;align-items:center;gap:14px;backdrop-filter:blur(10px)">
      <div style="font-size:36px;flex-shrink:0">☕</div>
      <div style="flex:1">
        <div style="font-weight:500;font-size:14px;margin-bottom:3px">${item.nama}</div>
        <div style="font-size:13px;color:var(--amber3)">Rp ${fmt(item.harga)} / pcs</div>
      </div>
      <div style="display:flex;align-items:center;gap:8px">
        <button onclick="changeQty(${item.id},-1)" style="width:28px;height:28px;border-radius:50%;border:1px solid var(--border2);background:var(--bg3);color:var(--text);cursor:pointer;font-size:14px;font-weight:700">−</button>
        <span style="font-weight:700;min-width:24px;text-align:center;color:var(--amber3)">${item.qty}</span>
        <button onclick="changeQty(${item.id},1)" style="width:28px;height:28px;border-radius:50%;border:1px solid var(--border2);background:var(--bg3);color:var(--text);cursor:pointer;font-size:14px;font-weight:700">+</button>
      </div>
      <div style="font-weight:700;color:var(--amber3);min-width:90px;text-align:right">Rp ${fmt(item.harga * item.qty)}</div>
      <button onclick="removeItem(${item.id})" style="background:rgba(217,64,80,.1);border:none;color:#f87171;cursor:pointer;padding:6px 8px;border-radius:7px;font-size:13px">✕</button>
    </div>`).join('');

  const sub = items.reduce((s,i)=>s+i.harga*i.qty,0);
  document.getElementById('s-sub').textContent   = 'Rp '+fmt(sub);
  document.getElementById('s-total').textContent = 'Rp '+fmt(sub);
  updateCartNav();
}

function changeQty(id,d){
  if(cart[id]){cart[id].qty+=d;if(cart[id].qty<=0)delete cart[id];}
  save();render();
}
function removeItem(id){delete cart[id];save();render();}
function save(){localStorage.setItem('brewora_cart',JSON.stringify(cart));}

let _tipe = 'dinein';

function setTipe(t) {
  _tipe = t;
  const btnDI = document.getElementById('btn-dinein');
  const btnTA = document.getElementById('btn-takeaway');
  const wrapMeja = document.getElementById('wrap-meja');
  const wrapTA   = document.getElementById('wrap-takeaway');

  if (t === 'dinein') {
    btnDI.style.background = 'linear-gradient(135deg,rgba(200,131,10,.25),rgba(200,131,10,.15))';
    btnDI.style.borderColor = 'rgba(200,131,10,.6)';
    btnDI.style.color = '#d4a96a';
    btnTA.style.background = 'var(--bg3)';
    btnTA.style.borderColor = 'var(--border2)';
    btnTA.style.color = 'var(--text3)';
    wrapMeja.style.display = 'grid';
    wrapTA.style.display   = 'none';
  } else {
    btnTA.style.background = 'linear-gradient(135deg,rgba(200,131,10,.25),rgba(200,131,10,.15))';
    btnTA.style.borderColor = 'rgba(200,131,10,.6)';
    btnTA.style.color = '#d4a96a';
    btnDI.style.background = 'var(--bg3)';
    btnDI.style.borderColor = 'var(--border2)';
    btnDI.style.color = 'var(--text3)';
    wrapMeja.style.display = 'none';
    wrapTA.style.display   = 'block';
  }
}

function submitPesanan(){
  const items=Object.values(cart).filter(i=>i.qty>0);
  if(items.length===0){showToast('Keranjang masih kosong!','error');return;}

  // Validasi no meja jika Dine In
  if (_tipe === 'dinein') {
    const meja = document.getElementById('no-meja').value.trim();
    if (!meja) {
      document.getElementById('meja-error').style.display = 'block';
      document.getElementById('no-meja').focus();
      return;
    }
    document.getElementById('meja-error').style.display = 'none';
    document.getElementById('f-meja').value = meja;
    document.getElementById('f-catatan').value = document.getElementById('catatan').value;
  } else {
    document.getElementById('f-meja').value = '';
    document.getElementById('f-catatan').value = document.getElementById('catatan-takeaway').value;
  }

  document.getElementById('f-tipe').value = _tipe;

  const fc=document.getElementById('form-items');
  fc.innerHTML=items.map((item,i)=>`
    <input type="hidden" name="items[${i}][menu_id]" value="${item.id}">
    <input type="hidden" name="items[${i}][jumlah]" value="${item.qty}">`).join('');
  localStorage.removeItem('brewora_cart');
  document.getElementById('pesanan-form').submit();
}

render();
</script>
@endsection