@extends('layouts.dapur')
@section('title','Akses Ditolak')
@section('content')
<div style="text-align:center;padding:100px 20px">
  <div style="font-size:64px;margin-bottom:16px">🚫</div>
  <div style="font-family:'Playfair Display',serif;font-size:24px;margin-bottom:10px;color:var(--text)">
    Akses Ditolak
  </div>
  <div style="font-size:14px;color:var(--text3);margin-bottom:24px;max-width:360px;margin-left:auto;margin-right:auto">
    Fitur <strong style="color:#f87171">{{ $fitur }}</strong> telah dinonaktifkan oleh Admin.
    Hubungi Admin untuk mengaktifkan kembali.
  </div>
  <a href="{{ route('dapur.dashboard') }}"
     style="padding:10px 24px;background:rgba(14,165,90,.15);border:1px solid rgba(14,165,90,.3);
            border-radius:10px;color:var(--green3);text-decoration:none;font-size:13px;font-weight:600">
    ← Kembali ke Dashboard
  </a>
</div>
@endsection
