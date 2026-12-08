@extends('layouts.kasir')
@section('title','Akses Ditolak')
@section('content')
<div style="text-align:center;padding:100px 20px">
  <div style="font-size:64px;margin-bottom:16px">🚫</div>
  <div style="font-family:'Playfair Display',serif;font-size:22px;margin-bottom:10px;color:var(--text)">
    Akses Ditolak
  </div>
  <div style="font-size:14px;color:var(--text2);margin-bottom:6px">
    Fitur <strong style="color:#f87171">{{ $fitur }}</strong> sedang dinonaktifkan oleh Admin.
  </div>
  <div style="font-size:13px;color:var(--text3);margin-bottom:28px">
    Hubungi Admin Brewora untuk mengaktifkan kembali.
  </div>
  <a href="{{ route('kasir.dashboard') }}"
     class="btn btn-secondary">← Kembali ke Dashboard</a>
</div>
@endsection
