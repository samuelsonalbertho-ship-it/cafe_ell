<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\User;
use App\Models\Rating;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();

        $stats = [
            'totalMenu'          => Menu::count(),
            'totalUser'          => User::count(),
            'totalTransaksi'     => Transaksi::count(),
            'pendapatanHariIni'  => Transaksi::whereDate('tanggal', $today)->where('status','selesai')->sum('total_akhir'),
            'pendapatanBulanIni' => Transaksi::whereYear('tanggal', now()->year)->whereMonth('tanggal', now()->month)->where('status','selesai')->sum('total_akhir'),
            'pendingCount'       => Transaksi::where('status','pending')->count(),
            'totalKasir'         => User::where('role','kasir')->count(),
            'totalPelanggan'     => User::where('role','pelanggan')->count(),
        ];

        $transaksiTerbaru = Transaksi::with(['user','kasir','pembayaran.metode'])
            ->latest()->limit(8)->get();

        $topMenu = DetailTransaksi::selectRaw('menu_id, SUM(jumlah) as total_terjual, SUM(subtotal) as total_revenue')
            ->with('menu')->groupBy('menu_id')
            ->orderByDesc('total_terjual')->limit(5)->get();

        $grafik7Hari = collect(range(6, 0))->map(fn($i) => [
            'label' => now()->subDays($i)->format('d M'),
            'total' => Transaksi::whereDate('tanggal', now()->subDays($i))->where('status','selesai')->sum('total_akhir'),
        ]);

        $kategoriStat = DetailTransaksi::selectRaw('menus.kategori, SUM(detail_transaksis.jumlah) as total')
            ->join('menus','menus.id','=','detail_transaksis.menu_id')
            ->groupBy('menus.kategori')
            ->orderByDesc('total')->get();

        return view('admin.dashboard', compact('stats','transaksiTerbaru','topMenu','grafik7Hari','kategoriStat'));
    }

    // ─── Rating ──────────────────────────────────────────────────────────────────

    public function rating(Request $request)
    {
        $query = Rating::with(['user:id,name', 'menu:id,nama_menu'])->latest();

        if ($request->filled('menu_id')) {
            $query->where('menu_id', $request->menu_id);
        }

        if ($request->filled('max_bintang')) {
            $query->where('bintang', '<=', (int) $request->max_bintang);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $ratings = $query->paginate(15)->withQueryString();

        // Rata-rata & jumlah rating per menu
        $summary = Menu::withCount('ratings')
            ->withAvg('ratings', 'bintang')
            ->having('ratings_count', '>', 0)
            ->orderByDesc('ratings_avg_bintang')
            ->get();

        $menus = Menu::orderBy('nama_menu')->get(['id', 'nama_menu']);

        return view('admin.rating', compact('ratings', 'summary', 'menus'));
    }
}