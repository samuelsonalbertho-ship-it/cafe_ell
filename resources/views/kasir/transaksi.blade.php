@extends('layouts.kasir')
@section('title','Riwayat Transaksi')

@section('content')
<div class="flex-between mb-6">
  <div style="font-size:14px;font-weight:500">📋 Riwayat Transaksi</div>
  <form method="GET" style="display:flex;gap:8px">
    <select name="status" class="form-select" style="width:130px" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      <option value="pending"   {{ request('status')=='pending'?'selected':'' }}>Pending</option>
      <option value="diproses"  {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
      <option value="selesai"   {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
      <option value="dibatalkan"{{ request('status')=='dibatalkan'?'selected':'' }}>Dibatalkan</option>
    </select>
    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-input" style="width:150px" onchange="this.form.submit()">
  </form>
</div>

<div class="table-card">
  <table>
    <thead><tr><th>ID</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Metode</th><th>Status</th><th>Waktu</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($transaksis as $t)
      <tr>
        <td style="font-family:monospace;color:var(--amber3)">#{{ $t->id }}</td>
        <td>{{ $t->pelanggan ?? $t->user->name ?? '-' }}</td>
        <td style="color:var(--text3)">{{ $t->details->count() }} item</td>
        <td style="color:var(--amber3);font-weight:600">{{ $t->total_akhir_format }}</td>
        <td>
          @if($t->pembayaran)
            <span class="badge {{ $t->pembayaran->metode->kode=='qris'?'b-blue':($t->pembayaran->metode->kode=='debit'?'b-purple':'b-amber') }}">
              {{ $t->pembayaran->metode->icon }} {{ $t->pembayaran->metode->nama_metode }}
            </span>
          @else <span class="badge b-gray">Belum bayar</span> @endif
        </td>
        <td>
          <span class="badge {{ $t->status=='selesai'?'b-green':($t->status=='diproses'?'b-blue':($t->status=='pending'?'b-amber':'b-red')) }}">
            {{ $t->status_label }}
          </span>
        </td>
        <td style="font-size:12px;color:var(--text3)">{{ $t->created_at->format('d/m H:i') }}</td>
        <td>
          <div style="display:flex;gap:5px">
            <a href="{{ route('kasir.struk', $t->id) }}" class="btn btn-secondary btn-xs">🧾</a>
            @if(in_array($t->status,['pending','diproses']))
              <form method="POST" action="{{ route('kasir.update',$t->id) }}">@csrf
                <button type="submit" class="btn btn-green btn-xs">▶</button>
              </form>
            @endif
          </div>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" style="text-align:center;color:var(--text3);padding:40px">Tidak ada transaksi</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
  
  {{-- Pagination --}}
  <style>
        nav[role="navigation"] .hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between > div:first-child,
        nav[role="navigation"] .flex.justify-between.flex-1.sm\:hidden,
        nav[role="navigation"] p,
        nav[role="navigation"] .text-sm { display: none !important; }

        nav[role="navigation"] { margin-top: 30px; display: flex; justify-content: flex-end; }

        nav[role="navigation"] ul.pagination,
        nav[role="navigation"] .relative.z-0.inline-flex {
            display: flex !important; list-style: none !important;
            padding: 0 !important; gap: 8px !important;
            box-shadow: none !important; border-radius: 0 !important;
        }

        .page-item, .relative.z-0.inline-flex > span, .relative.z-0.inline-flex > a {
            list-style: none !important; text-decoration: none !important;
        }

        .page-link,
        .relative.z-0.inline-flex > span > span,
        .relative.z-0.inline-flex > a {
            background-color: #1a1a1e !important; border: 1px solid #2a2a2e !important;
            color: #888 !important; padding: 8px 16px !important;
            border-radius: 8px !important; font-size: 13px !important;
            display: inline-block !important; transition: 0.2s;
        }

        .page-item.active .page-link,
        .relative.z-0.inline-flex > span[aria-current="page"] > span {
            background-color: #e8e8e8 !important; border-color: #e8e8e8 !important;
            color: #111 !important; font-weight: bold !important;
        }

        .page-link:hover, .relative.z-0.inline-flex > a:hover {
            background-color: #252528 !important; color: #fff !important;
        }

        .custom-pagination p,
        .custom-pagination .flex.justify-between:not(ul) { display: none !important; }
        .custom-pagination ul { display: flex !important; justify-content: flex-end; gap: 8px; }
    </style>

    <div class="custom-pagination">
        {{ $transaksis->links() }}
    </div>

</div>
@endsection