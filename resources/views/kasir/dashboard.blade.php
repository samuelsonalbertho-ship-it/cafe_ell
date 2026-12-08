@extends('layouts.kasir')
@section('title','Dashboard Kasir')

@section('content')
@php
  $today     = now()->toDateString();
  $txHariIni = \App\Models\Transaksi::whereDate('tanggal',$today)->where('kasir_id',auth()->id())->count();
  $revHariIni= \App\Models\Transaksi::whereDate('tanggal',$today)->where('kasir_id',auth()->id())->where('status','selesai')->sum('total_akhir');
  $pending   = \App\Models\Transaksi::where('status','pending')->count();
  $diproses  = \App\Models\Transaksi::where('status','diproses')->count();
@endphp

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px">
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px);border-top:2px solid var(--amber)">
    <div style="font-size:10px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px">Transaksi Hari Ini</div>
    <div style="font-size:26px;font-weight:700;font-family:'Playfair Display',serif">{{ $txHariIni }}</div>
    <div style="font-size:11px;color:var(--text3);margin-top:4px">oleh Anda</div>
  </div>
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px);border-top:2px solid var(--green)">
    <div style="font-size:10px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px">Pendapatan Hari Ini</div>
    <div style="font-size:22px;font-weight:700;color:var(--amber3)">Rp {{ number_format($revHariIni/1000,0,',','.') }}K</div>
    <div style="font-size:11px;color:var(--text3);margin-top:4px">transaksi selesai</div>
  </div>
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px);border-top:2px solid {{ $pending>0?'var(--red)':'var(--border)' }}">
    <div style="font-size:10px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px">Pesanan Pending</div>
    <div style="font-size:26px;font-weight:700;color:{{ $pending>0?'#f87171':'var(--text)' }}">{{ $pending }}</div>
    @if($pending > 0)<a href="{{ route('kasir.pesanan-masuk') }}" style="font-size:11px;color:var(--amber3);text-decoration:none">Proses sekarang →</a>@endif
  </div>
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;backdrop-filter:blur(10px);border-top:2px solid var(--blue)">
    <div style="font-size:10px;color:var(--text3);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px">Sedang Diproses</div>
    <div style="font-size:26px;font-weight:700;color:#60a5fa">{{ $diproses }}</div>
    <div style="font-size:11px;color:var(--text3);margin-top:4px">pesanan aktif</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
  <div style="background:linear-gradient(135deg,rgba(200,131,10,.1),rgba(200,131,10,.03));border:1px solid rgba(200,131,10,.15);border-radius:var(--radius);padding:24px">
    <div style="font-size:16px;font-weight:600;margin-bottom:6px">Mulai Transaksi Baru</div>
    <div style="font-size:13px;color:var(--text3);margin-bottom:16px">Buka Point of Sale untuk input pesanan</div>
    <a href="{{ route('kasir.pos') }}" class="btn btn-primary" style="padding:12px 22px">🛒 Buka POS</a>
  </div>
  <div style="background:linear-gradient(135deg,rgba(31,168,110,.08),rgba(31,168,110,.02));border:1px solid rgba(31,168,110,.15);border-radius:var(--radius);padding:24px;position:relative">
    <div style="font-size:16px;font-weight:600;margin-bottom:6px">Pesanan Masuk
      @if($pending>0)<span style="background:var(--red);color:white;border-radius:50%;width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;margin-left:6px">{{ $pending }}</span>@endif
    </div>
    <div style="font-size:13px;color:var(--text3);margin-bottom:16px">Lihat dan proses pesanan dari pelanggan</div>
    <a href="{{ route('kasir.pesanan-masuk') }}" class="btn btn-green" style="padding:12px 22px">🔔 Lihat Pesanan</a>
  </div>
</div>
@endsection