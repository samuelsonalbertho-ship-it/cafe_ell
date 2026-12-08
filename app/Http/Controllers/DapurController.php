<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DapurController extends Controller
{
    // =========================================================
    // DASHBOARD DAPUR — Pesanan aktif (pending + diproses)
    // GET /dapur/
    // =========================================================
    public function dashboard(Request $request)
    {
        if (!RolePermission::roleHas('dapur', 'dapur.lihat_pesanan')) {
            return view('dapur.akses_ditolak', ['fitur' => 'Dashboard Dapur']);
        }

        $statusFilter = $request->get('status', 'active');
        $search       = $request->get('search', '');

        $query = Transaksi::with(['details.menu', 'user'])
            ->whereIn('status', ['pending', 'diproses']);

        if ($statusFilter === 'pending') {
            $query->where('status', 'pending');
        } elseif ($statusFilter === 'diproses') {
            $query->where('status', 'diproses');
        }
        // 'active' = semua pending + diproses

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('pelanggan', 'like', "%{$search}%")
                  ->orWhere('no_meja', 'like', "%{$search}%");
            });
        }

        $pesanans = $query->latest()->get();

        // --- Statistik ---
        $statPending       = Transaksi::where('status', 'pending')->count();
        $statDiproses      = Transaksi::where('status', 'diproses')->count();
        $statSelesaiHariIni = Transaksi::where('status', 'selesai')
            ->whereDate('updated_at', today())->count();

        // Ringkasan menu terjual hari ini (semua status kecuali batal)
        $ringkasanHariIni = DetailTransaksi::select(
                'menu_id',
                DB::raw('SUM(jumlah) as total_porsi')
            )
            ->whereHas('transaksi', function ($q) {
                $q->whereIn('status', ['pending', 'diproses', 'siap', 'selesai'])
                  ->whereDate('created_at', today());
            })
            ->with('menu')
            ->groupBy('menu_id')
            ->orderByDesc('total_porsi')
            ->get();

        $totalItemHariIni = $ringkasanHariIni->sum('total_porsi');

        return view('dapur.dashboard', compact(
            'pesanans', 'statusFilter', 'search',
            'statPending', 'statDiproses', 'statSelesaiHariIni',
            'ringkasanHariIni', 'totalItemHariIni'
        ));
    }

    // =========================================================
    // UPDATE STATUS PESANAN
    // POST /dapur/pesanan/{id}/status
    // =========================================================
    public function updateStatus(Request $request, $id)
    {
        if (!RolePermission::roleHas('dapur', 'dapur.update_status')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => '🚫 Update status dinonaktifkan oleh Admin.'], 403);
            }
            return back()->with('error', '🚫 Fitur Update Status dinonaktifkan oleh Admin.');
        }

        $transaksi = Transaksi::findOrFail($id);
        $newStatus = $request->input('status');

        $validTransitions = [
            'pending'  => 'diproses',
            'diproses' => 'siap',
        ];

        if (
            !isset($validTransitions[$transaksi->status]) ||
            $validTransitions[$transaksi->status] !== $newStatus
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transisi status tidak valid.',
                ], 422);
            }
            return back()->with('error', 'Transisi status tidak valid.');
        }

        $transaksi->update(['status' => $newStatus]);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Status pesanan #' . str_pad($id, 4, '0', STR_PAD_LEFT) . ' diperbarui menjadi ' . $newStatus . '.',
                'new_status' => $newStatus,
            ]);
        }

        return back()->with('success', 'Status pesanan #' . $id . ' berhasil diperbarui.');
    }

    // =========================================================
    // API CHECK — Untuk polling real-time (count + latest_id)
    // GET /dapur/api/check
    // =========================================================
    public function apiCheck()
    {
        $count    = Transaksi::whereIn('status', ['pending', 'diproses'])->count();
        $latestId = Transaksi::whereIn('status', ['pending', 'diproses'])->max('id') ?? 0;

        return response()->json([
            'count'     => $count,
            'latest_id' => $latestId,
        ]);
    }

    // =========================================================
    // LAPORAN RINCIAN MENU PER HARI
    // GET /dapur/laporan
    // =========================================================
    public function laporan(Request $request)
    {
        if (!RolePermission::roleHas('dapur', 'dapur.lihat_laporan')) {
            return view('dapur.akses_ditolak', ['fitur' => 'Laporan Harian']);
        }

        $tanggal = $request->get('tanggal', today()->toDateString());

        $rincianMenu = DetailTransaksi::select(
                'menu_id',
                DB::raw('SUM(jumlah) as total_porsi'),
                DB::raw('SUM(subtotal) as total_pendapatan'),
                DB::raw('COUNT(DISTINCT transaksi_id) as jumlah_transaksi')
            )
            ->whereHas('transaksi', function ($q) use ($tanggal) {
                $q->whereIn('status', ['pending', 'diproses', 'siap', 'selesai'])
                  ->whereDate('created_at', $tanggal);
            })
            ->with('menu')
            ->groupBy('menu_id')
            ->orderByDesc('total_porsi')
            ->get();

        $statsHari = Transaksi::whereIn('status', ['pending', 'diproses', 'siap', 'selesai'])
            ->whereDate('created_at', $tanggal)
            ->selectRaw('COUNT(*) as total_transaksi, SUM(total_akhir) as total_pendapatan')
            ->first();

        $totalPorsi = $rincianMenu->sum('total_porsi');

        $hariAktif = Transaksi::selectRaw('DATE(created_at) as tgl')
            ->groupBy('tgl')
            ->orderByDesc('tgl')
            ->limit(30)
            ->pluck('tgl');

        return view('dapur.laporan', compact(
            'tanggal', 'rincianMenu', 'statsHari', 'totalPorsi', 'hariAktif'
        ));
    }
}
