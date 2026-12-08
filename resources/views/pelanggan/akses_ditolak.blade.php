@extends('layouts.pelanggan')
@section('title','Akses Ditolak')
@section('content')
<div style="text-align:center;padding:100px 20px">
  <div style="font-size:64px;margin-bottom:16px">🚫</div>
  <div style="font-family:'Playfair Display',serif;font-size:24px;margin-bottom:10px">Akses Ditolak</div>
  <div style="font-size:14px;color:var(--text2);margin-bottom:24px;max-width:360px;margin:0 auto 24px">
    Fitur <strong style="color:var(--red)">{{ $fitur }}</strong> sedang dinonaktifkan oleh Admin.
    Silakan coba lagi nanti.
  </div>
  <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary">← Kembali ke Beranda</a>
</div>
@endsection
