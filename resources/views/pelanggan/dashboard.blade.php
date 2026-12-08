@extends('layouts.pelanggan')
@section('title','Dashboard')

@section('content')
{{-- HERO --}}
<div style="background:linear-gradient(135deg,rgba(200,131,10,.12),rgba(200,131,10,.04));border:1px solid rgba(200,131,10,.15);border-radius:20px;padding:36px;margin-bottom:28px;position:relative;overflow:hidden">
  <div style="position:absolute;right:28px;top:50%;transform:translateY(-50%);font-size:100px;opacity:.07">☕</div>
  <div style="font-family:'Playfair Display',serif;font-size:30px;color:var(--amber3);margin-bottom:8px">
    Halo, {{ Auth::user()->name }}! 👋
  </div>
  <div style="font-size:14px;color:var(--text2);margin-bottom:20px">
    Selamat datang di Brewora Coffee. Apa yang ingin Anda nikmati hari ini?
  </div>
  <div style="display:flex;gap:10px">
    <a href="{{ route('pelanggan.menu') }}" class="btn btn-primary" style="padding:11px 22px;font-size:14px">☕ Pesan Sekarang</a>
    @if($pesananAktif)
      <a href="{{ route('pelanggan.status',$pesananAktif->id) }}" class="btn btn-secondary" style="padding:11px 22px;font-size:14px">📍 Cek Status Pesanan</a>
    @endif
  </div>
</div>

{{-- STATS --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px">
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px)">
    <div style="font-size:10.5px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px">Total Pesanan</div>
    <div style="font-size:28px;font-weight:700;font-family:'Playfair Display',serif;color:var(--text)">{{ $totalPesanan }}</div>
    <div style="font-size:11px;color:var(--text3);margin-top:4px">Pesanan dilakukan</div>
  </div>
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px)">
    <div style="font-size:10.5px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px">Total Belanja</div>
    <div style="font-size:24px;font-weight:700;font-family:'Playfair Display',serif;color:var(--amber3)">Rp {{ number_format($totalBelanja/1000,0,',','.') }}K</div>
    <div style="font-size:11px;color:var(--text3);margin-top:4px">Akumulasi pembelian</div>
  </div>
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px)">
    <div style="font-size:10.5px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px">Status Aktif</div>
    @if($pesananAktif)
      <div style="font-size:18px;font-weight:700;color:var(--amber3)">{{ $pesananAktif->status_label }}</div>
      <div style="font-size:11px;color:var(--text3);margin-top:4px">#{{ $pesananAktif->id }}</div>
    @else
      <div style="font-size:16px;color:var(--text3)">Tidak ada</div>
      <div style="font-size:11px;color:var(--text3);margin-top:4px">Pesanan aktif</div>
    @endif
  </div>
</div>

{{-- PESANAN AKTIF --}}
@if($pesananAktif)
<div style="background:linear-gradient(135deg,rgba(200,131,10,.08),rgba(200,131,10,.02));border:1px solid rgba(200,131,10,.2);border-radius:var(--radius);padding:20px;margin-bottom:28px">
  <div style="font-size:14px;font-weight:600;color:var(--amber3);margin-bottom:12px">📍 Pesanan Sedang Berjalan</div>
  <div style="display:flex;align-items:center;gap:16px">
    <div style="flex:1">
      <div style="font-size:13px;color:var(--text2);margin-bottom:4px">Pesanan #{{ $pesananAktif->id }} · {{ $pesananAktif->details->count() }} item</div>
      <div style="font-size:18px;font-weight:700;color:var(--amber3)">{{ $pesananAktif->total_akhir_format }}</div>
    </div>
    <span class="badge b-amber" style="font-size:13px;padding:6px 14px">{{ $pesananAktif->status_label }}</span>
    <a href="{{ route('pelanggan.status',$pesananAktif->id) }}" class="btn btn-primary btn-sm">Detail →</a>
  </div>
</div>
@endif

{{-- REKOMENDASI --}}
<div>
  <div style="font-family:'Playfair Display',serif;font-size:22px;margin-bottom:16px;color:var(--text)">⭐ Menu Rekomendasi</div>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px">
    @foreach($rekomendasi as $m)
    <a href="{{ route('pelanggan.menu') }}" style="text-decoration:none">
      <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:.3s;backdrop-filter:blur(10px)" class="rec-card">
        <div style="height:130px;overflow:hidden;background:var(--bg3)">
          @if($m->gambar)
            <img src="{{ str_starts_with($m->gambar,'http')?$m->gambar:asset('storage/'.$m->gambar) }}"
                 alt="{{ $m->nama_menu }}" style="width:100%;height:100%;object-fit:cover;transition:.4s"
                 onerror="this.parentElement.innerHTML='<div style=\'width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:44px\'>☕</div>'">
          @else
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:44px;background:linear-gradient(135deg,#1a1000,#0a0800)">☕</div>
          @endif
        </div>
        <div style="padding:12px">
          <div style="font-size:12.5px;font-weight:500;margin-bottom:3px;color:var(--text)">{{ $m->nama_menu }}</div>
          <div style="display:flex;justify-content:space-between;align-items:center">
            <span style="font-size:14px;font-weight:700;color:var(--amber3)">{{ $m->harga_format }}</span>
            @if($m->ratings_avg_bintang)
              <span style="font-size:11px;color:var(--text3)">⭐ {{ number_format($m->ratings_avg_bintang,1) }}</span>
            @endif
          </div>
        </div>
      </div>
    </a>
    @endforeach
  </div>
</div>
<style>.rec-card:hover{border-color:var(--border2)!important;transform:translateY(-2px);box-shadow:0 10px 30px rgba(0,0,0,.3)}.rec-card:hover img{transform:scale(1.06)}</style>
@endsection