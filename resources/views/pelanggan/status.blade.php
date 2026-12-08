{{-- resources/views/pelanggan/status.blade.php --}}
@extends('layouts.pelanggan')
@section('title','Status Pesanan')

@section('content')
<div style="max-width:560px;margin:0 auto">
  <div style="margin-bottom:22px">
    <div style="font-family:'Playfair Display',serif;font-size:26px;color:var(--amber3);margin-bottom:4px">📍 Status Pesanan</div>
    <div style="font-size:13px;color:var(--text3)">Pesanan #{{ $transaksi->id }}</div>
  </div>

  {{-- Status Timeline --}}
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;margin-bottom:16px;backdrop-filter:blur(10px)">
    @php
      $steps = [
        ['pending',   '📥', 'Pesanan Diterima',   'Pesanan masuk ke sistem'],
        ['diproses',  '🔄', 'Sedang Dimasak',     'Dapur sedang menyiapkan pesanan'],
        ['siap',      '🍽️', 'Siap Disajikan',    'Makanan siap, tunggu sebentar!'],
        ['selesai',   '✅', 'Selesai & Lunas',    'Terima kasih sudah memesan!'],
      ];
      $statusOrder = ['pending'=>0,'diproses'=>1,'siap'=>2,'selesai'=>3,'dibatalkan'=>-1];
      $currentIdx  = $statusOrder[$transaksi->status] ?? 0;
    @endphp

    @if($transaksi->status === 'dibatalkan')
      <div style="text-align:center;padding:20px 10px">
        <div style="font-size:44px;margin-bottom:12px">❌</div>
        <div style="font-size:17px;font-weight:700;color:#f87171;margin-bottom:8px">Pesanan Dibatalkan</div>
        @php $oleh = $transaksi->dibatalkan_oleh ?? null; @endphp
        @if($oleh)
          <div style="font-size:12px;color:#9e9282;margin-bottom:14px">
            Dibatalkan oleh: <strong style="color:#f87171">{{ $oleh === 'kasir' ? '👨‍💼 Kasir' : '👤 Anda' }}</strong>
          </div>
        @endif
        @if(!empty($transaksi->alasan_batal))
          <div style="
            background:rgba(239,68,68,.08);
            border:1px solid rgba(239,68,68,.2);
            border-radius:12px;padding:14px 16px;
            text-align:left;margin-top:4px;
          ">
            <div style="font-size:11px;font-weight:600;color:#f87171;letter-spacing:.5px;text-transform:uppercase;margin-bottom:6px">
              💬 Alasan Pembatalan
            </div>
            <div style="font-size:14px;color:#f0ece4;line-height:1.6">
              {{ $transaksi->alasan_batal }}
            </div>
          </div>
        @else
          <div style="font-size:13px;color:#9e9282">Tidak ada alasan yang dicantumkan.</div>
        @endif
      </div>
    @else
      @foreach($steps as $i => [$statusKey, $icon, $title, $sub])
        <div style="display:flex;gap:16px;{{ !$loop->last?'margin-bottom:24px':'' }}">
          <div style="display:flex;flex-direction:column;align-items:center">
            <div style="width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;
              {{ $i < $currentIdx ? 'background:var(--green);border:2px solid var(--green)' :
                 ($i === $currentIdx ? 'background:linear-gradient(135deg,var(--amber),var(--amber2));border:2px solid var(--amber);animation:pulse 1.5s infinite' :
                 'background:var(--bg3);border:2px solid var(--border2)') }}">
              {{ $i <= $currentIdx ? $icon : '○' }}
            </div>
            @if(!$loop->last)
              <div style="width:2px;flex:1;min-height:20px;margin-top:4px;background:{{ $i < $currentIdx ? 'var(--green)' : 'var(--border)' }};border-radius:2px"></div>
            @endif
          </div>
          <div style="padding-top:8px;flex:1">
            <div style="font-size:14px;font-weight:500;color:{{ $i <= $currentIdx ? 'var(--text)' : 'var(--text3)' }}">{{ $title }}</div>
            <div style="font-size:12px;color:var(--text3);margin-top:2px">{{ $sub }}</div>
            @if($i === $currentIdx && in_array($transaksi->status, ['siap','selesai']))
              <div style="font-size:11.5px;color:var(--green);margin-top:4px">
                @if($transaksi->status === 'siap') 🍽️ Makanan siap, mohon menuju kasir!
                @else 🎉 Selamat menikmati! @endif
              </div>
            @endif
          </div>
        </div>
      @endforeach
    @endif
  </div>

  {{-- Detail Pesanan --}}
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:18px;margin-bottom:16px;backdrop-filter:blur(10px)">
    <div style="font-size:14px;font-weight:500;margin-bottom:14px;color:var(--text2)">🛍 Detail Pesanan</div>
    @foreach($transaksi->details as $d)
      <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0;border-bottom:1px solid var(--border)">
        <span>{{ $d->menu->nama_menu ?? '–' }} <span style="color:var(--text3)">×{{ $d->jumlah }}</span></span>
        <span style="color:var(--amber3)">Rp {{ number_format($d->subtotal,0,',','.') }}</span>
      </div>
    @endforeach
    <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:700;padding-top:12px;margin-top:4px">
      <span>Total</span>
      <span style="color:var(--amber3)">{{ $transaksi->total_akhir_format }}</span>
    </div>
    @if($transaksi->catatan)
      <div style="font-size:12px;color:var(--amber3);margin-top:10px;padding:8px 10px;background:rgba(200,131,10,.08);border-radius:8px">📝 {{ $transaksi->catatan }}</div>
    @endif
  </div>

  {{-- Rating (jika sudah selesai) --}}
  @if($transaksi->status === 'selesai')
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:18px;backdrop-filter:blur(10px)">
    <div style="font-size:14px;font-weight:500;margin-bottom:14px;color:var(--text2)">⭐ Beri Rating</div>
    @foreach($transaksi->details as $d)
      <div style="margin-bottom:14px;padding:12px;background:var(--bg3);border-radius:var(--radius2)">
        <div style="font-size:13px;font-weight:500;margin-bottom:8px">{{ $d->menu->nama_menu ?? '–' }}</div>
        <form method="POST" action="{{ route('pelanggan.rating') }}" style="display:flex;align-items:center;gap:10px">
          @csrf
          <input type="hidden" name="menu_id" value="{{ $d->menu_id }}">
          <div class="star-group" data-menu="{{ $d->menu_id }}">
            @for($s=1;$s<=5;$s++)
              <span onclick="setRating({{ $d->menu_id }},{{ $s }})"
                    style="font-size:24px;cursor:pointer;color:var(--border2);transition:.2s"
                    data-val="{{ $s }}" class="star">★</span>
            @endfor
          </div>
          <input type="hidden" name="bintang" id="bintang-{{ $d->menu_id }}" value="0">
          <input type="text" name="komentar" class="form-input" style="flex:1;font-size:12px;padding:7px 10px" placeholder="Komentar (opsional)">
          <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
        </form>
      </div>
    @endforeach
  </div>
  @endif

  {{-- Tombol Batalkan — hanya jika masih pending --}}
  @if($transaksi->status === 'pending')
  <div style="background:rgba(239,68,68,.06);border:1px solid rgba(239,68,68,.2);border-radius:14px;padding:16px 18px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;gap:12px">
    <div>
      <div style="font-size:13px;font-weight:600;color:#f0ece4;margin-bottom:2px">Ingin membatalkan?</div>
      <div style="font-size:12px;color:#9e9282">Pesanan hanya bisa dibatalkan selama masih menunggu.</div>
    </div>
    <button onclick="bukaBatalPelanggan()" style="
      padding:9px 18px;border-radius:10px;cursor:pointer;font-family:inherit;font-size:13px;font-weight:600;
      background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#f87171;white-space:nowrap;
      transition:.2s;
    " onmouseover="this.style.background='rgba(239,68,68,.25)'" onmouseout="this.style.background='rgba(239,68,68,.15)'">
      ❌ Batalkan
    </button>
  </div>
  @elseif($transaksi->status === 'diproses')
  <div style="background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.2);border-radius:14px;padding:14px 18px;margin-bottom:16px;font-size:13px;color:#fbbf24">
    ⚠️ Pesanan sedang dimasak dapur — tidak dapat dibatalkan.
  </div>
  @elseif($transaksi->status === 'siap')
  <div style="
    background:rgba(20,184,166,.1);border:1px solid rgba(20,184,166,.4);
    border-radius:14px;padding:16px 18px;margin-bottom:16px;
    display:flex;align-items:center;gap:12px;
    animation:siapPulse 2s ease-in-out infinite;
  ">
    <div style="font-size:28px">🍽️</div>
    <div>
      <div style="font-size:14px;font-weight:700;color:#2dd4bf">Pesanan Anda Siap!</div>
      <div style="font-size:12px;color:var(--text3);margin-top:2px">Silakan menuju kasir untuk pembayaran.</div>
    </div>
  </div>
  @endif

  <div style="display:flex;gap:10px;margin-top:4px">
    <a href="{{ route('pelanggan.menu') }}" class="btn btn-primary" style="flex:1;justify-content:center">☕ Pesan Lagi</a>
    <a href="{{ route('pelanggan.riwayat') }}" class="btn btn-secondary" style="flex:1;justify-content:center">📜 Riwayat</a>
  </div>
</div>

{{-- MODAL BATALKAN PELANGGAN --}}
<div id="modal-batal-pelanggan" style="
  display:none;position:fixed;inset:0;z-index:9999;
  background:rgba(0,0,0,.65);backdrop-filter:blur(6px);
  align-items:center;justify-content:center;padding:20px;
">
  <div style="
    background:linear-gradient(135deg,rgba(26,10,0,.97),rgba(13,5,0,.98));
    border:1px solid rgba(200,131,10,.2);
    border-radius:20px;padding:28px;width:100%;max-width:400px;
    box-shadow:0 20px 60px rgba(0,0,0,.7);
    animation:slideUp .25s ease;
  ">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
      <div style="width:42px;height:42px;background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px">❌</div>
      <div>
        <div style="font-size:15px;font-weight:700;color:#f0ece4">Batalkan Pesanan</div>
        <div style="font-size:12px;color:#9e9282">Pesanan #{{ $transaksi->id }}</div>
      </div>
      <button onclick="tutupBatalPelanggan()" style="margin-left:auto;background:none;border:none;color:#9e9282;font-size:22px;cursor:pointer">×</button>
    </div>

    <div style="font-size:11.5px;font-weight:600;color:#9e9282;letter-spacing:.5px;text-transform:uppercase;margin-bottom:10px">Pilih Alasan</div>
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px">
      @foreach(['Salah pesan','Berubah pikiran','Terlalu lama menunggu','Pesanan tidak sesuai','Lainnya...'] as $chip)
        <button type="button" onclick="pilihAlasanPelanggan('{{ $chip }}')" style="
          padding:6px 13px;border-radius:20px;font-size:12px;cursor:pointer;
          background:rgba(200,131,10,.08);border:1px solid rgba(200,131,10,.2);
          color:#d4a96a;transition:.2s;font-family:inherit;
        " onmouseover="this.style.background='rgba(200,131,10,.2)'" onmouseout="this.style.background='rgba(200,131,10,.08)'">
          {{ $chip }}
        </button>
      @endforeach
    </div>

    <div style="margin-bottom:20px">
      <label style="font-size:11.5px;font-weight:600;color:#9e9282;letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:8px">
        Alasan <span style="color:#ef4444">*</span>
      </label>
      <textarea id="input-alasan-pelanggan" rows="3" placeholder="Tulis alasan pembatalan..." style="
        width:100%;padding:10px 13px;
        background:rgba(255,255,255,.04);
        border:1px solid rgba(200,131,10,.2);border-radius:10px;
        color:#f0ece4;font-size:13.5px;font-family:inherit;
        resize:none;outline:none;box-sizing:border-box;
      " onfocus="this.style.borderColor='rgba(200,131,10,.5)'" onblur="this.style.borderColor='rgba(200,131,10,.2)'"></textarea>
      <div id="error-alasan-pelanggan" style="display:none;font-size:12px;color:#f87171;margin-top:5px">⚠ Alasan wajib diisi.</div>
    </div>

    <form id="form-batal-pelanggan" method="POST" action="{{ route('pelanggan.pesanan.batal', $transaksi->id) }}">
      @csrf @method('PATCH')
      <input type="hidden" name="alasan_batal" id="hidden-alasan-pelanggan">
      <div style="display:flex;gap:10px">
        <button type="button" onclick="tutupBatalPelanggan()" style="
          flex:1;padding:11px;border-radius:10px;cursor:pointer;font-family:inherit;font-size:13.5px;
          background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:#9e9282;
        ">Tutup</button>
        <button type="button" onclick="konfirmasiBatalPelanggan()" style="
          flex:1;padding:11px;border-radius:10px;cursor:pointer;font-family:inherit;font-size:13.5px;font-weight:700;
          background:linear-gradient(135deg,#dc2626,#b91c1c);border:none;color:#fff;
          box-shadow:0 4px 14px rgba(220,38,38,.3);
        ">❌ Batalkan Pesanan</button>
      </div>
    </form>
  </div>
</div>

@verbatim
<style>
@keyframes slideUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
#modal-batal-pelanggan.open{display:flex!important}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(200,131,10,.4)}50%{box-shadow:0 0 0 10px rgba(200,131,10,0)}}
@keyframes siapPulse{
  0%,100%{box-shadow:0 0 0 1px rgba(20,184,166,.3), 0 0 12px rgba(20,184,166,.1);}
  50%    {box-shadow:0 0 0 2px rgba(20,184,166,.6), 0 0 24px rgba(20,184,166,.25);}
}
</style>
@endverbatim
@endsection

@section('scripts')
<script>
function setRating(menuId, val) {
  document.getElementById('bintang-' + menuId).value = val;
  document.querySelectorAll(`.star-group[data-menu="${menuId}"] .star`).forEach(star => {
    star.style.color = parseInt(star.dataset.val) <= val ? '#fbbf24' : 'var(--border2)';
  });
}

// ── Modal Batalkan Pelanggan ──────────────────────────────────
function bukaBatalPelanggan() {
  document.getElementById('input-alasan-pelanggan').value = '';
  document.getElementById('error-alasan-pelanggan').style.display = 'none';
  document.getElementById('modal-batal-pelanggan').classList.add('open');
  setTimeout(() => document.getElementById('input-alasan-pelanggan').focus(), 300);
}

function tutupBatalPelanggan() {
  document.getElementById('modal-batal-pelanggan').classList.remove('open');
}

function pilihAlasanPelanggan(teks) {
  const ta = document.getElementById('input-alasan-pelanggan');
  ta.value = teks === 'Lainnya...' ? '' : teks;
  ta.focus();
  document.getElementById('error-alasan-pelanggan').style.display = 'none';
}

function konfirmasiBatalPelanggan() {
  const alasan = document.getElementById('input-alasan-pelanggan').value.trim();
  if (!alasan) {
    document.getElementById('error-alasan-pelanggan').style.display = 'block';
    document.getElementById('input-alasan-pelanggan').focus();
    return;
  }
  document.getElementById('hidden-alasan-pelanggan').value = alasan;
  document.getElementById('form-batal-pelanggan').submit();
}

// Tutup saat klik backdrop
document.getElementById('modal-batal-pelanggan').addEventListener('click', function(e) {
  if (e.target === this) tutupBatalPelanggan();
});

// ── Auto-polling status pesanan (setiap 8 detik) ─────────────
@if(!in_array($transaksi->status, ['selesai','dibatalkan']))
const _currentStatus = '{{ $transaksi->status }}';
const _transaksiId   = {{ $transaksi->id }};

async function cekStatusPesanan() {
  try {
    const res  = await fetch(`/pelanggan/api/status/${_transaksiId}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const data = await res.json();

    if (data.status !== _currentStatus) {
      // Status berubah — tampilkan notif lalu reload
      if (data.status === 'siap') {
        tampilToast('🍽️ Pesanan Anda sudah siap! Silakan ke kasir.');
      } else if (data.status === 'selesai') {
        tampilToast('✅ Pesanan selesai!');
      } else if (data.status === 'dibatalkan') {
        tampilToast('❌ Pesanan dibatalkan.');
      }
      setTimeout(() => location.reload(), 1800);
    }
  } catch(e) { /* silent */ }
}

function tampilToast(msg) {
  const d = document.createElement('div');
  d.textContent = msg;
  d.style.cssText = `
    position:fixed;bottom:24px;left:50%;transform:translateX(-50%);
    background:rgba(20,184,166,.95);color:#fff;
    padding:12px 22px;border-radius:12px;font-size:14px;font-weight:600;
    z-index:9999;box-shadow:0 8px 24px rgba(0,0,0,.4);
    animation:fadeInUp .3s ease;
  `;
  document.body.appendChild(d);
}

// Mulai polling
setInterval(cekStatusPesanan, 8000);

// Indikator polling kecil di pojok
const indicator = document.createElement('div');
indicator.innerHTML = '🔄 <span id="poll-label">Memantau status...</span>';
indicator.style.cssText = `
  position:fixed;bottom:16px;right:16px;
  font-size:11px;color:rgba(255,255,255,.35);
  display:flex;align-items:center;gap:4px;
`;
document.body.appendChild(indicator);

// Countdown visual
let _sec = 8;
setInterval(() => {
  _sec--;
  if (_sec <= 0) _sec = 8;
  const lbl = document.getElementById('poll-label');
  if (lbl) lbl.textContent = `Cek ulang dalam ${_sec}s...`;
}, 1000);
@endif
</script>

@verbatim
<style>
@keyframes fadeInUp {
  from { opacity:0; transform:translateX(-50%) translateY(10px); }
  to   { opacity:1; transform:translateX(-50%) translateY(0); }
}
</style>
@endverbatim
@endsection