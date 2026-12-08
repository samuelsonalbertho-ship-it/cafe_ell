@extends('layouts.dapur')
@section('title','Laporan Harian Dapur')

@section('content')
<style>
.lap-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.lap-title{font-family:'Playfair Display',serif;font-size:22px}
.lap-sub{font-size:13px;color:var(--text3);margin-top:2px}

/* Date filter */
.date-form{display:flex;align-items:center;gap:10px}
.date-input{padding:9px 14px;background:rgba(10,18,30,.8);border:1px solid var(--border);
  border-radius:var(--radius2);color:var(--text);font-size:13px;font-family:'DM Sans',sans-serif;
  outline:none;transition:.2s}
.date-input:focus{border-color:rgba(14,165,90,.5);box-shadow:0 0 0 3px rgba(14,165,90,.1)}
.day-btn{padding:5px 11px;border-radius:8px;font-size:11.5px;border:1px solid var(--border);
  background:rgba(10,18,30,.8);color:var(--text2);cursor:pointer;transition:.2s;font-family:'DM Sans',sans-serif}
.day-btn:hover{border-color:rgba(14,165,90,.35);color:var(--green3)}
.btn-filter{padding:9px 18px;border-radius:var(--radius2);background:linear-gradient(135deg,var(--green),var(--green2));
  color:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;transition:.2s;font-family:'DM Sans',sans-serif}
.btn-filter:hover{opacity:.9}

/* Stats row */
.lap-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px}
.l-stat{background:rgba(10,18,30,.85);border:1px solid var(--border);border-radius:var(--radius);
  padding:20px;text-align:center;position:relative;overflow:hidden}
.l-stat::before{content:'';position:absolute;top:0;left:0;right:0;height:2px}
.l-stat-trx::before{background:linear-gradient(90deg,#1e3a5f,var(--blue))}
.l-stat-porsi::before{background:linear-gradient(90deg,#064e2a,var(--green3))}
.l-stat-rev::before{background:linear-gradient(90deg,#78350f,var(--amber3))}
.l-stat-icon{font-size:26px;margin-bottom:8px}
.l-stat-val{font-size:26px;font-weight:700;font-family:'Playfair Display',serif}
.l-stat-label{font-size:11px;color:var(--text3);text-transform:uppercase;letter-spacing:.7px;margin-top:3px}

/* Table card */
.table-card{background:rgba(10,18,30,.85);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden}
.table-head-bar{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
.table-head-bar-title{font-size:15px;font-weight:500}
.table-head-bar-meta{font-size:12px;color:var(--text3)}
table{width:100%;border-collapse:collapse}
thead th{padding:11px 20px;font-size:10px;letter-spacing:1px;text-transform:uppercase;
  color:var(--text3);background:rgba(6,10,18,.8);text-align:left;font-weight:500;white-space:nowrap}
tbody td{padding:14px 20px;border-bottom:1px solid var(--border);font-size:13px;vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover td{background:rgba(255,255,255,.015)}

/* Rank */
.rank-num{width:28px;height:28px;border-radius:50%;display:inline-flex;align-items:center;
  justify-content:center;font-size:12px;font-weight:700}
.rank-1{background:linear-gradient(135deg,#b8860b,#ffd700);color:#000}
.rank-2{background:linear-gradient(135deg,#555,#aaa);color:#000}
.rank-3{background:linear-gradient(135deg,#8B4513,#cd7f32);color:#000}
.rank-other{background:rgba(255,255,255,.06);color:var(--text3)}

/* Progress bar in table */
.prog-wrap{min-width:120px}
.prog-track{height:7px;background:rgba(255,255,255,.06);border-radius:10px;overflow:hidden}
.prog-fill{height:100%;border-radius:10px;background:linear-gradient(90deg,var(--green),var(--green2))}
.prog-pct{font-size:11px;color:var(--text3);margin-top:4px}

.empty-state{text-align:center;padding:60px 20px;color:var(--text3);font-size:13px}
.empty-state-icon{font-size:48px;display:block;margin-bottom:12px;opacity:.4}

/* Quick date links */
.quick-dates{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px}
.quick-date{padding:4px 12px;border-radius:20px;font-size:11.5px;border:1px solid var(--border);
  color:var(--text3);cursor:pointer;transition:.2s;background:none;font-family:'DM Sans',sans-serif}
.quick-date:hover{border-color:rgba(14,165,90,.4);color:var(--green3)}
.quick-date.active{background:rgba(14,165,90,.18);border-color:rgba(14,165,90,.4);color:var(--green3);font-weight:600}
</style>

{{-- HEADER --}}
<div class="lap-header">
  <div>
    <div class="lap-title">📊 Laporan Harian Dapur</div>
    <div class="lap-sub">Rincian menu terjual per hari — termasuk pesanan aktif & selesai</div>
  </div>
  <form method="GET" action="{{ route('dapur.laporan') }}" class="date-form" id="lap-form">
    <input type="date" name="tanggal" id="tanggal-input" class="date-input"
           value="{{ $tanggal }}" max="{{ today()->toDateString() }}">
    <button type="submit" class="btn-filter">📊 Tampilkan</button>
  </form>
</div>

{{-- QUICK DATE SHORTCUTS --}}
<div class="quick-dates">
  @foreach($hariAktif->take(7) as $tgl)
    <button class="quick-date {{ $tgl == $tanggal ? 'active' : '' }}"
            onclick="setDate('{{ $tgl }}')">
      {{ \Carbon\Carbon::parse($tgl)->translatedFormat('d M') }}
    </button>
  @endforeach
</div>

{{-- STATS --}}
<div class="lap-stats">
  <div class="l-stat l-stat-trx">
    <div class="l-stat-icon">🧾</div>
    <div class="l-stat-val">{{ $statsHari->total_transaksi ?? 0 }}</div>
    <div class="l-stat-label">Total Transaksi</div>
  </div>
  <div class="l-stat l-stat-porsi">
    <div class="l-stat-icon">☕</div>
    <div class="l-stat-val">{{ $totalPorsi }}</div>
    <div class="l-stat-label">Total Porsi Terjual</div>
  </div>
  <div class="l-stat l-stat-rev">
    <div class="l-stat-icon">💰</div>
    <div class="l-stat-val">Rp {{ number_format($statsHari->total_pendapatan ?? 0,0,',','.') }}</div>
    <div class="l-stat-label">Total Pendapatan</div>
  </div>
</div>

{{-- MENU TABLE --}}
<div class="table-card">
  <div class="table-head-bar">
    <div class="table-head-bar-title">
      Daftar Menu Terjual
      — <span style="color:var(--amber3)">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</span>
    </div>
    <div class="table-head-bar-meta">{{ $rincianMenu->count() }} jenis menu</div>
  </div>

  @if($rincianMenu->isEmpty())
    <div class="empty-state">
      <span class="empty-state-icon">📭</span>
      Tidak ada data pesanan pada tanggal ini.
    </div>
  @else
  <table>
    <thead>
      <tr>
        <th style="width:50px">#</th>
        <th>Nama Menu</th>
        <th>Jumlah Porsi</th>
        <th>% dari Total
          <div style="font-size:9px;color:var(--text3);font-weight:400;letter-spacing:0;text-transform:none;margin-top:1px">persentase porsi hari ini</div>
        </th>
        <th>Frekuensi Order
          <div style="font-size:9px;color:var(--text3);font-weight:400;letter-spacing:0;text-transform:none;margin-top:1px">masuk di berapa pesanan</div>
        </th>
        <th>Pendapatan</th>
      </tr>
    </thead>
    <tbody>
      @foreach($rincianMenu as $i => $item)
      @php
        $rank  = $i + 1;
        $pct   = $totalPorsi > 0 ? round($item->total_porsi / $totalPorsi * 100, 1) : 0;
        $rCls  = match($rank) {1=>'rank-1',2=>'rank-2',3=>'rank-3',default=>'rank-other'};
        $emoji = match($rank) {1=>'🥇',2=>'🥈',3=>'🥉',default=>'—'};
      @endphp
      <tr>
        <td><span class="rank-num {{ $rCls }}">{{ $rank <= 3 ? $emoji : $rank }}</span></td>
        <td>
          <div style="font-weight:500">{{ $item->menu->nama_menu ?? '—' }}</div>
          @if(isset($item->menu->kategori))
            <div style="font-size:11px;color:var(--text3);margin-top:2px">{{ $item->menu->kategori }}</div>
          @endif
        </td>
        <td>
          <span style="font-size:16px;font-weight:700;color:var(--green3)">{{ $item->total_porsi }}</span>
          <span style="font-size:11px;color:var(--text3)"> porsi</span>
        </td>
        <td>
          <div class="prog-wrap">
            <div class="prog-track">
              <div class="prog-fill" style="width:{{ $pct }}%"></div>
            </div>
            <div class="prog-pct">{{ $pct }}% dari total porsi</div>
          </div>
        </td>
        <td>
          <span style="font-size:15px;font-weight:600;color:var(--text)">{{ $item->jumlah_transaksi }}</span>
          <span style="font-size:11px;color:var(--text3)"> pesanan</span>
        </td>
        <td style="font-weight:600;color:var(--amber3)">
          Rp {{ number_format($item->total_pendapatan ?? 0,0,',','.') }}
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @endif
</div>

@endsection

@section('scripts')
<script>
function setDate(d) {
  document.getElementById('tanggal-input').value = d;
  document.getElementById('lap-form').submit();
}
</script>
@endsection
