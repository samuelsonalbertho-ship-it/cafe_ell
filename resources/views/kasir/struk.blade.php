@extends('layouts.kasir')
@section('title','Struk Pembayaran')

@section('content')
<div style="max-width:420px;margin:0 auto">
  <div style="display:flex;gap:10px;margin-bottom:20px">
    <a href="{{ route('kasir.pos') }}" class="btn btn-primary">＋ Transaksi Baru</a>
    <button onclick="window.print()" class="btn btn-secondary">🖨 Cetak Struk</button>
    <a href="{{ route('kasir.transaksi') }}" class="btn btn-secondary">📋 Riwayat</a>
  </div>

  <div id="struk" style="background:white;border-radius:16px;padding:28px;color:#1a1a1a;font-family:'DM Sans',sans-serif;box-shadow:0 20px 60px rgba(0,0,0,.4)">
    <div style="text-align:center;margin-bottom:20px">
      <div style="font-size:32px;margin-bottom:6px">☕</div>
      <div style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#c8830a">BREWORA</div>
      <div style="font-size:11px;color:#888;letter-spacing:1.5px;text-transform:uppercase">Coffee Management System</div>
      <div style="font-size:11px;color:#888;margin-top:4px">Jl. Kopi Nusantara No. 17, Medan</div>
      <div style="border-top:2px dashed #ddd;margin:14px 0"></div>
    </div>

    <div style="font-size:12px;margin-bottom:14px;line-height:2">
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">No. Transaksi</span>
        <span style="font-family:monospace;font-weight:700;color:#c8830a">#{{ $transaksi->id }}</span>
      </div>
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Kasir</span>
        <span style="font-weight:500">{{ $transaksi->kasir->name ?? 'Kasir' }}</span>
      </div>
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Pelanggan</span>
        <span>{{ $transaksi->pelanggan ?? $transaksi->user->name ?? '-' }}</span>
      </div>
      @if($transaksi->no_meja)
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Meja</span>
        <span style="font-weight:500">No. {{ $transaksi->no_meja }}</span>
      </div>
      @endif
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Waktu</span>
        <span style="font-weight:500">{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
      </div>
    </div>

    <div style="border-top:1px dashed #ddd;padding-top:12px;margin-bottom:12px">
      @foreach($transaksi->details as $d)
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
        <div>
          <div style="font-weight:500">{{ $d->menu->nama_menu }}</div>
          <div style="font-size:11px;color:#888">{{ $d->jumlah }} × Rp {{ number_format($d->harga_satuan,0,',','.') }}</div>
        </div>
        <div style="font-weight:600">Rp {{ number_format($d->subtotal,0,',','.') }}</div>
      </div>
      @endforeach
    </div>

    {{-- Rincian Harga --}}
    @if($transaksi->diskon > 0)
    <div style="border-top:1px dashed #ddd;padding-top:12px;font-size:12.5px;line-height:2.2">
      <div style="display:flex;justify-content:space-between;color:#666">
        <span>Subtotal</span>
        <span>Rp {{ number_format($transaksi->total,0,',','.') }}</span>
      </div>
      <div style="display:flex;justify-content:space-between;color:#1fa86e">
        <span>Diskon</span>
        <span>- Rp {{ number_format($transaksi->diskon,0,',','.') }}</span>
      </div>
    </div>
    @else
    <div style="border-top:1px dashed #ddd;margin-top:4px"></div>
    @endif

    <div style="background:#fef3e2;border-radius:10px;padding:14px;margin:12px 0;display:flex;justify-content:space-between;align-items:center">
      <span style="font-weight:700;color:#1a1a1a;font-size:15px">TOTAL</span>
      <span style="font-size:22px;font-weight:700;color:#c8830a">Rp {{ number_format($transaksi->total_akhir,0,',','.') }}</span>
    </div>

    @if($transaksi->pembayaran)
    <div style="font-size:12.5px;line-height:2;border-top:1px dashed #ddd;padding-top:12px">
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Metode</span>
        <span style="font-weight:600">{{ $transaksi->pembayaran->metode->icon }} {{ $transaksi->pembayaran->metode->nama_metode }}</span>
      </div>
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Dibayar</span>
        <span>Rp {{ number_format($transaksi->pembayaran->jumlah_bayar,0,',','.') }}</span>
      </div>
      @if($transaksi->pembayaran->kembalian > 0)
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Kembalian</span>
        <span style="color:#1fa86e;font-weight:600">Rp {{ number_format($transaksi->pembayaran->kembalian,0,',','.') }}</span>
      </div>
      @endif
      @if($transaksi->pembayaran->kode_referensi)
      <div style="display:flex;justify-content:space-between">
        <span style="color:#666">Ref</span>
        <span style="font-family:monospace">{{ $transaksi->pembayaran->kode_referensi }}</span>
      </div>
      @endif
    </div>
    @endif

    <div style="text-align:center;margin-top:20px;padding-top:16px;border-top:2px dashed #ddd">
      <div style="font-size:13px;color:#888;line-height:2">
        Terima kasih telah mengunjungi<br>
        <strong style="color:#c8830a">Brewora Coffee</strong><br>
        Semoga hari Anda menyenangkan ☕
      </div>
      <div style="font-size:10px;color:#ccc;margin-top:10px">{{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
  </div>
</div>

<style>
@media print {
  body * { visibility: hidden; }
  #struk, #struk * { visibility: visible; }
  #struk { position: absolute; left: 50%; transform: translateX(-50%); top: 0; width: 380px; box-shadow: none; }
}
</style>
@endsection