@extends('layouts.pelanggan')
@section('title','Riwayat Pesanan')

@section('content')
<div style="margin-bottom:22px">
  <div style="font-family:'Playfair Display',serif;font-size:28px;color:var(--amber3);margin-bottom:4px">📜 Riwayat Pesanan</div>
  <div style="font-size:13px;color:var(--text3)">Semua pesanan yang pernah Anda lakukan</div>
</div>

@if($transaksis->isEmpty())
  <div style="text-align:center;padding:80px">
    <div style="font-size:52px;margin-bottom:12px;opacity:.4">📜</div>
    <div style="font-size:16px;color:var(--text2);margin-bottom:8px">Belum ada pesanan</div>
    <a href="{{ route('pelanggan.menu') }}" class="btn btn-primary">☕ Mulai Pesan</a>
  </div>
@else
  <div style="display:grid;gap:12px">
    @foreach($transaksis as $t)
    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;backdrop-filter:blur(10px);transition:.2s" class="order-row">
      <div style="padding:18px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
          <div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px">
              <span style="font-family:monospace;color:var(--amber3);font-weight:700">#{{ $t->id }}</span>
              <span class="badge {{ $t->status=='selesai'?'b-green':($t->status=='diproses'?'b-blue':($t->status=='pending'?'b-amber':'b-red')) }}">
                {{ $t->status_label }}
              </span>
              @if($t->no_meja)<span style="font-size:11.5px;color:var(--text3)">🪑 Meja {{ $t->no_meja }}</span>@endif
            </div>
            <div style="font-size:12px;color:var(--text3)">{{ $t->created_at->isoFormat('dddd, D MMMM Y · HH:mm') }}</div>
          </div>
          <div style="text-align:right">
            <div style="font-size:18px;font-weight:700;color:var(--amber3)">{{ $t->total_akhir_format }}</div>
            <div style="font-size:11.5px;color:var(--text3)">{{ $t->details->count() }} item</div>
          </div>
        </div>

        {{-- Preview items --}}
        <div style="font-size:12.5px;color:var(--text3);margin-bottom:12px">
          {{ $t->details->take(3)->map(fn($d)=>($d->menu->nama_menu??'-').' ×'.$d->jumlah)->join(' · ') }}
          @if($t->details->count() > 3)<span>+{{ $t->details->count()-3 }} lainnya</span>@endif
        </div>

        @if($t->pembayaran)
          <span class="badge {{ $t->pembayaran->metode->kode=='qris'?'b-blue':($t->pembayaran->metode->kode=='debit'?'b-purple':'b-amber') }}" style="margin-right:8px">
            {{ $t->pembayaran->metode->icon }} {{ $t->pembayaran->metode->nama_metode }}
          </span>
        @endif

        {{-- Info pembatalan --}}
        @if($t->status === 'dibatalkan' && !empty($t->alasan_batal))
          <div style="margin-top:10px;padding:10px 12px;background:rgba(239,68,68,.07);border:1px solid rgba(239,68,68,.18);border-radius:10px">
            <div style="font-size:11px;font-weight:600;color:#f87171;letter-spacing:.4px;text-transform:uppercase;margin-bottom:4px">
              💬 Alasan Pembatalan
              @if(!empty($t->dibatalkan_oleh))
                · <span style="color:#fca5a5">oleh {{ $t->dibatalkan_oleh === 'kasir' ? 'Kasir' : 'Anda' }}</span>
              @endif
            </div>
            <div style="font-size:12.5px;color:#fca5a5">{{ $t->alasan_batal }}</div>
          </div>
        @endif

        <div style="margin-top:12px;display:flex;gap:8px">
          <a href="{{ route('pelanggan.status',$t->id) }}" class="btn btn-secondary btn-sm">Detail →</a>
          @if($t->status==='selesai')
            <a href="{{ route('pelanggan.status',$t->id) }}" class="btn btn-sm" style="background:rgba(251,191,36,.1);color:#fbbf24;border:1px solid rgba(251,191,36,.2)">⭐ Rating</a>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>
  <div style="margin-top:20px">{{ $transaksis->links('vendor.pagination.custom') }}</div>
@endif
@endsection
<style>.order-row:hover{border-color:var(--border2)!important;transform:translateY(-1px);box-shadow:0 8px 24px rgba(0,0,0,.3)}</style>