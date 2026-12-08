@extends('layouts.admin')
@section('title','Laporan')
@section('page-title','Laporan & Analitik 📈')
@section('page-sub','Data penjualan dan performa Brewora Coffee')

@section('content')
{{-- Filter --}}
<div style="display:flex;gap:10px;align-items:center;margin-bottom:24px;flex-wrap:wrap">
  <form method="GET" style="display:flex;gap:8px;align-items:center">
    <select name="bulan" class="form-select" style="width:150px">
      @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i=>$bln)
        <option value="{{ $i+1 }}" {{ $bulan==($i+1)?'selected':'' }}>{{ $bln }}</option>
      @endforeach
    </select>
    <select name="tahun" class="form-select" style="width:100px">
      @for($y=2023;$y<=now()->year;$y++)
        <option value="{{ $y }}" {{ $tahun==$y?'selected':'' }}>{{ $y }}</option>
      @endfor
    </select>
    <button type="submit" class="btn btn-primary">Tampilkan</button>
  </form>
  <a href="{{ route('admin.laporan.export', ['bulan'=>$bulan,'tahun'=>$tahun]) }}" class="btn btn-secondary">⬇ Export CSV</a>
  <button onclick="window.print()" class="btn btn-secondary">🖨 Cetak</button>
</div>

{{-- Stats --}}
<div class="stat-grid">
  <div class="stat-card c-amber"><div class="stat-label">Total Pendapatan</div>
    <div class="stat-value">Rp {{ number_format($totalPendapatan/1000000,1,',','.') }}jt</div>
    <div class="stat-sub">Bulan ini</div><div class="stat-icon">💰</div></div>
  <div class="stat-card c-green"><div class="stat-label">Total Transaksi</div>
    <div class="stat-value">{{ $totalTransaksi }}</div>
    <div class="stat-sub">Transaksi selesai</div><div class="stat-icon">📋</div></div>
  <div class="stat-card c-blue"><div class="stat-label">Rata-rata / Transaksi</div>
    <div class="stat-value">Rp {{ number_format($rataRata/1000,0,',','.') }}K</div>
    <div class="stat-sub">Per pesanan</div><div class="stat-icon">📊</div></div>
  <div class="stat-card c-purple"><div class="stat-label">Total Pajak (11%)</div>
    <div class="stat-value">Rp {{ number_format($totalPajak/1000,0,',','.') }}K</div>
    <div class="stat-sub">PPN terkumpul</div><div class="stat-icon">🧾</div></div>
</div>

{{-- Charts --}}
<div class="grid-2 mb-6">
  <div class="chart-card">
    <div class="chart-title">📈 Pendapatan Harian (Bulan Ini)</div>
    <canvas id="chart-harian" height="170"></canvas>
  </div>
  <div class="chart-card">
    <div class="chart-title">📅 Pendapatan Bulanan {{ $tahun }}</div>
    <canvas id="chart-bulanan" height="170"></canvas>
  </div>
</div>

<div class="grid-2 mb-6">
  <div class="chart-card">
    <div class="chart-title">⭐ Menu Terlaris (Top 8)</div>
    <canvas id="chart-topmenu" height="200"></canvas>
  </div>
  <div class="chart-card">
    <div class="chart-title">💳 Metode Pembayaran</div>
    <canvas id="chart-metode" height="200"></canvas>
  </div>
</div>

{{-- Tabel metode --}}
<div class="grid-2 mb-6">
  <div class="table-card">
    <div class="table-head"><span class="table-title">💳 Ringkasan Metode Bayar</span></div>
    <table>
      <thead><tr><th>Metode</th><th>Transaksi</th><th>Total</th></tr></thead>
      <tbody>
      @foreach($metodeStat as $m)
        <tr>
          <td>{{ $m->metode->icon ?? '' }} {{ $m->metode->nama_metode ?? '-' }}</td>
          <td><span class="badge b-blue">{{ $m->total_tx }}×</span></td>
          <td style="color:var(--amber3)">Rp {{ number_format($m->total_nominal,0,',','.') }}</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  <div class="table-card">
    <div class="table-head"><span class="table-title">🏆 Menu Terlaris</span></div>
    <table>
      <thead><tr><th>#</th><th>Menu</th><th>Terjual</th><th>Revenue</th></tr></thead>
      <tbody>
      @foreach($topMenu as $i => $m)
        <tr>
          <td style="color:var(--amber3);font-weight:700">{{ $i+1 }}</td>
          <td>{{ $m->menu->nama_menu ?? '-' }}</td>
          <td><span class="badge b-green">{{ $m->total_terjual }}</span></td>
          <td style="color:var(--amber3)">Rp {{ number_format($m->revenue/1000,0,',','.') }}K</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- Detail Transaksi --}}
<div class="table-card">
  <div class="table-head">
    <span class="table-title">📋 Detail Transaksi</span>
    <span style="font-size:12px;color:var(--text3)">{{ $transaksis->total() }} transaksi</span>
  </div>
  <table>
    <thead><tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Kasir</th><th>Total</th><th>Metode</th><th>Status</th></tr></thead>
    <tbody>
    @forelse($transaksis as $t)
      <tr>
        <td style="font-family:monospace;color:var(--amber3)">#{{ $t->id }}</td>
        <td style="font-size:12px;color:var(--text3)">{{ $t->tanggal->format('d/m/Y') }}</td>
        <td>{{ $t->pelanggan ?: ($t->user->name ?? 'Pelanggan Umum') }}</td>
        <td style="color:var(--text3)">{{ $t->kasir->name ?? '-' }}</td>
        <td style="color:var(--amber3);font-weight:600">{{ $t->total_akhir_format }}</td>
        <td>
          @if($t->pembayaran)
            <span class="badge {{ $t->pembayaran->metode->kode=='qris'?'b-blue':($t->pembayaran->metode->kode=='debit'?'b-purple':'b-amber') }}">
              {{ $t->pembayaran->metode->nama_metode }}
            </span>
          @endif
        </td>
        <td><span class="badge b-green">Selesai</span></td>
      </tr>
    @empty
      <tr><td colspan="7" style="text-align:center;color:var(--text3);padding:40px">Tidak ada transaksi</td></tr>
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

        nav[role="navigation"] { margin-top: 30px; display: flex; justify-content: center; }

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
        .custom-pagination ul { display: flex !important; justify-content: center; gap: 8px; }
    </style>

    <div class="custom-pagination">
        {{ $transaksis->links() }}
    </div>

</div>
@endsection

@section('scripts')
<script>
Chart.defaults.color='#9e9282'; Chart.defaults.borderColor='rgba(255,255,255,0.05)';

const harianLabels = @json($harian->pluck('hari'));
const harianData   = @json($harian->pluck('total'));
const bulananData  = @json($bulanan->pluck('total'));
const topMenuL     = @json($topMenu->map(fn($m) => substr($m->menu->nama_menu??'-',0,14)));
const topMenuD     = @json($topMenu->pluck('total_terjual'));
const metodeL      = @json($metodeStat->map(fn($m) => $m->metode->nama_metode??'-'));
const metodeD      = @json($metodeStat->pluck('total_tx'));

new Chart(document.getElementById('chart-harian'),{type:'bar',data:{labels:harianLabels,datasets:[{label:'Pendapatan',data:harianData,backgroundColor:'rgba(200,131,10,0.6)',borderRadius:4,borderColor:'#c8830a',borderWidth:1}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{ticks:{callback:v=>'Rp '+(v/1000)+'K'}},x:{ticks:{font:{size:10}}}}}});
new Chart(document.getElementById('chart-bulanan'),{type:'line',data:{labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],datasets:[{data:bulananData,borderColor:'#e8a020',backgroundColor:'rgba(232,160,32,0.1)',fill:true,tension:0.4,pointBackgroundColor:'#e8a020',pointRadius:4}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{ticks:{callback:v=>'Rp '+(v/1000000).toFixed(1)+'jt'}},x:{}}}});
new Chart(document.getElementById('chart-topmenu'),{type:'bar',data:{labels:topMenuL,datasets:[{label:'Terjual',data:topMenuD,backgroundColor:['rgba(200,131,10,.8)','rgba(200,131,10,.7)','rgba(232,160,32,.7)','rgba(45,127,255,.6)','rgba(31,168,110,.6)','rgba(124,58,237,.6)','rgba(217,64,80,.6)','rgba(200,131,10,.5)'],borderRadius:5}]},options:{responsive:true,indexAxis:'y',plugins:{legend:{display:false}},scales:{x:{ticks:{font:{size:11}}},y:{ticks:{font:{size:11}}}}}});
new Chart(document.getElementById('chart-metode'),{type:'doughnut',data:{labels:metodeL,datasets:[{data:metodeD,backgroundColor:['#c8830a','#2d7fff','#7c3aed'],borderWidth:0,hoverOffset:8}]},options:{responsive:true,cutout:'60%',plugins:{legend:{position:'bottom',labels:{font:{size:12},padding:14}}}}});
</script>
@endsection