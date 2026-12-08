@extends('layouts.admin')
@section('title','Dashboard Admin')
@section('page-title','Dashboard Admin')
@section('page-sub','Ringkasan performa Brewora Coffee hari ini')

@section('content')
{{-- STAT CARDS --}}
<div class="stat-grid">
  <div class="stat-card c-amber">
    <div class="stat-label">Pendapatan Hari Ini</div>
    <div class="stat-value">Rp {{ number_format($stats['pendapatanHariIni']/1000,0,',','.') }}K</div>
    <div class="stat-sub">Bulan ini: Rp {{ number_format($stats['pendapatanBulanIni']/1000000,1,',','.') }}jt</div>
    <div class="stat-icon">💰</div>
  </div>
  <div class="stat-card c-green">
    <div class="stat-label">Total Transaksi</div>
    <div class="stat-value">{{ $stats['totalTransaksi'] }}</div>
    <div class="stat-sub"><span class="badge b-amber" style="font-size:10px">{{ $stats['pendingCount'] }} pending</span></div>
    <div class="stat-icon">📋</div>
  </div>
  <div class="stat-card c-blue">
    <div class="stat-label">Item Menu</div>
    <div class="stat-value">{{ $stats['totalMenu'] }}</div>
    <div class="stat-sub">Tersedia di seluruh kategori</div>
    <div class="stat-icon">☕</div>
  </div>
  <div class="stat-card c-purple">
    <div class="stat-label">Total User</div>
    <div class="stat-value">{{ $stats['totalUser'] }}</div>
    <div class="stat-sub">{{ $stats['totalKasir'] }} kasir · {{ $stats['totalPelanggan'] }} pelanggan</div>
    <div class="stat-icon">👥</div>
  </div>
</div>

{{-- CHARTS --}}
<div class="grid-2 mb-6">
  <div class="chart-card">
    <div class="chart-title">📈 Pendapatan 7 Hari Terakhir</div>
    <canvas id="chart-revenue" height="160"></canvas>
  </div>
  <div class="chart-card">
    <div class="chart-title">🥧 Menu Terlaris</div>
    <canvas id="chart-topmenu" height="160"></canvas>
  </div>
</div>

{{-- TRANSAKSI TERBARU --}}
<div class="table-card mb-6">
  <div class="table-head">
    <span class="table-title">🔥 Transaksi Terbaru</span>
    <a href="{{ route('admin.laporan') }}" class="btn btn-secondary btn-sm">Lihat Semua →</a>
  </div>
  <table>
    <thead><tr>
      <th>ID</th><th>Pelanggan</th><th>Total</th>
      <th>Metode</th><th>Status</th><th>Kasir</th><th>Waktu</th>
    </tr></thead>
    <tbody>
    @forelse($transaksiTerbaru as $t)
      <tr>
        <td><span style="font-family:monospace;color:var(--amber3)">#{{ $t->id }}</span></td>
        <td>{{ $t->pelanggan ?? $t->user->name ?? '-' }}</td>
        <td style="color:var(--amber3);font-weight:600">{{ $t->total_akhir_format }}</td>
        <td>
          @if($t->pembayaran)
            <span class="badge {{ $t->pembayaran->metode->kode == 'qris' ? 'b-blue' : ($t->pembayaran->metode->kode == 'debit' ? 'b-purple' : 'b-amber') }}">
              {{ $t->pembayaran->metode->icon }} {{ $t->pembayaran->metode->nama_metode }}
            </span>
          @else <span class="badge b-gray">–</span> @endif
        </td>
        <td>
          <span class="badge {{ $t->status == 'selesai' ? 'b-green' : ($t->status == 'diproses' ? 'b-blue' : ($t->status == 'pending' ? 'b-amber' : 'b-red')) }}">
            {{ $t->status_label }}
          </span>
        </td>
        <td style="color:var(--text3)">{{ $t->kasir->name ?? '–' }}</td>
        <td style="color:var(--text3);font-size:12px">{{ $t->created_at->format('H:i') }}</td>
      </tr>
    @empty
      <tr><td colspan="7" style="text-align:center;color:var(--text3);padding:40px">Belum ada transaksi</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

{{-- TOP MENU --}}
<div class="grid-2">
  <div class="table-card">
    <div class="table-head"><span class="table-title">⭐ Menu Terlaris</span></div>
    <table>
      <thead><tr><th>#</th><th>Menu</th><th>Terjual</th><th>Revenue</th></tr></thead>
      <tbody>
      @forelse($topMenu as $i => $m)
        <tr>
          <td><span style="color:var(--amber3);font-weight:700">{{ $i+1 }}</span></td>
          <td>{{ $m->menu->nama_menu ?? '-' }}</td>
          <td><span class="badge b-green">{{ $m->total_terjual }} pcs</span></td>
          <td style="color:var(--amber3)">Rp {{ number_format($m->total_revenue,0,',','.') }}</td>
        </tr>
      @empty
        <tr><td colspan="4" style="text-align:center;color:var(--text3);padding:30px">Belum ada data</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="chart-card" style="display:flex;flex-direction:column">
    <div class="chart-title">📦 Kategori Penjualan</div>
    <canvas id="chart-kategori" style="flex:1"></canvas>
  </div>
</div>
@endsection

@section('scripts')
<script>
const labels7 = @json($grafik7Hari->pluck('label'));
const data7   = @json($grafik7Hari->pluck('total'));
const topMenuLabels = @json($topMenu->map(fn($m) => $m->menu->nama_menu ?? '-'));
const topMenuData   = @json($topMenu->pluck('total_terjual'));
const katLabels = @json($kategoriStat->pluck('kategori'));
const katData   = @json($kategoriStat->pluck('total'));

Chart.defaults.color = '#9e9282';
Chart.defaults.borderColor = 'rgba(255,255,255,0.05)';

new Chart(document.getElementById('chart-revenue'), {
  type: 'line',
  data: {
    labels: labels7,
    datasets: [{
      label: 'Pendapatan',
      data: data7,
      borderColor: '#c8830a',
      backgroundColor: 'rgba(200,131,10,0.1)',
      fill: true, tension: 0.4,
      pointBackgroundColor: '#e8a020',
      pointRadius: 4, pointHoverRadius: 7,
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } },
    scales: { y: { ticks: { callback: v => 'Rp '+(v/1000)+'K' } }, x: {} } }
});

new Chart(document.getElementById('chart-topmenu'), {
  type: 'bar',
  data: {
    labels: topMenuLabels,
    datasets: [{ label: 'Terjual', data: topMenuData,
      backgroundColor: ['rgba(200,131,10,0.7)','rgba(232,160,32,0.6)','rgba(255,200,69,0.5)',
        'rgba(45,127,255,0.5)','rgba(124,58,237,0.5)','rgba(31,168,110,0.5)'],
      borderRadius: 6 }]
  },
  options: { responsive: true, indexAxis: 'y', plugins: { legend: { display: false } },
    scales: { x: {}, y: { ticks: { font: { size: 11 } } } } }
});

new Chart(document.getElementById('chart-kategori'), {
  type: 'doughnut',
  data: {
    labels: katLabels,
    datasets: [{ data: katData,
      backgroundColor: ['#c8830a','#2d7fff','#1fa86e','#d94050','#7c3aed','#e8a020','#4ade80','#60a5fa'],
      borderWidth: 0, hoverOffset: 8 }]
  },
  options: { responsive: true, cutout: '65%',
    plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12 } } } }
});
</script>
@endsection