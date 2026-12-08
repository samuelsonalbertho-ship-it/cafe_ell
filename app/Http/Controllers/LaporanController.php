<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $baseQ = Transaksi::whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->where('status','selesai');

        $transaksis         = (clone $baseQ)->with(['user','kasir','pembayaran.metode','details.menu'])->latest()->paginate(20)->withQueryString();
        $totalPendapatan    = (clone $baseQ)->sum('total_akhir');
        $totalTransaksi     = (clone $baseQ)->count();
        $rataRata           = $totalTransaksi ? $totalPendapatan / $totalTransaksi : 0;
        $totalPajak         = (clone $baseQ)->sum('pajak');

        // Grafik harian
        $harian = collect(range(1, now()->daysInMonth))->map(fn($d) => [
            'hari'  => $d,
            'total' => (clone $baseQ)->whereDay('tanggal', $d)->sum('total_akhir'),
        ]);

        // Top menu
        $topMenu = DetailTransaksi::selectRaw('menu_id, SUM(jumlah) as total_terjual, SUM(subtotal) as revenue')
            ->with('menu')->groupBy('menu_id')->orderByDesc('total_terjual')->limit(8)->get();

        // Metode pembayaran
        $metodeStat = Pembayaran::selectRaw('metode_id, COUNT(*) as total_tx, SUM(jumlah_bayar) as total_nominal')
            ->whereHas('transaksi', fn($q) => $q->whereYear('tanggal',$tahun)->whereMonth('tanggal',$bulan))
            ->with('metode')->groupBy('metode_id')->get();

        // Grafik bulanan setahun
        $bulanan = collect(range(1,12))->map(fn($m) => [
            'bulan' => $m,
            'total' => Transaksi::whereYear('tanggal',$tahun)->whereMonth('tanggal',$m)->where('status','selesai')->sum('total_akhir'),
        ]);

        return view('admin.laporan.index', compact(
            'transaksis','totalPendapatan','totalTransaksi','rataRata','totalPajak',
            'harian','topMenu','metodeStat','bulanan','bulan','tahun'
        ));
    }

    // Export CSV
    public function exportCsv(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $data = Transaksi::whereYear('tanggal',$tahun)->whereMonth('tanggal',$bulan)
            ->where('status','selesai')->with(['user','kasir','pembayaran.metode'])->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=laporan-brewora-{$tahun}-{$bulan}.csv",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
            fputcsv($file, ['ID','Tanggal','Pelanggan','Kasir','Total','Metode','Status']);
            foreach ($data as $t) {
                fputcsv($file, [
                    $t->id, $t->tanggal->format('d/m/Y'),
                    $t->user->name ?? '-',
                    $t->kasir->name ?? '-',
                    $t->total_akhir,
                    $t->pembayaran->metode->nama_metode ?? '-',
                    $t->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}