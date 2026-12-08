<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Rating;
use App\Models\RolePermission;
use App\Events\PesananBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function dashboard()
    {
        $pesananAktif = Transaksi::where('user_id', Auth::id())
            ->whereIn('status', ['pending','diproses'])->latest()->first();
        $totalPesanan = Transaksi::where('user_id', Auth::id())->count();
        $totalBelanja = Transaksi::where('user_id', Auth::id())->where('status','selesai')->sum('total_akhir');
        $rekomendasi  = Menu::where('tersedia',true)->where('stok','>',0)
            ->withAvg('ratings','bintang')->orderByDesc('ratings_avg_bintang')->limit(6)->get();

        return view('pelanggan.dashboard', compact('pesananAktif','totalPesanan','totalBelanja','rekomendasi'));
    }

    public function menu(Request $request)
    {
        if (!RolePermission::roleHas('pelanggan', 'pelanggan.lihat_menu')) {
            return view('pelanggan.akses_ditolak', ['fitur' => 'Lihat Menu']);
        }

        $query     = Menu::where('tersedia',true)->where('stok','>',0)->withAvg('ratings','bintang')->withCount('ratings');
        $kategoris = Menu::distinct()->pluck('kategori');

        if ($request->search)   $query->where('nama_menu','like','%'.$request->search.'%');
        if ($request->kategori) $query->where('kategori',$request->kategori);

        $menus = $query->get()->groupBy('kategori');

        return view('pelanggan.menu', compact('menus','kategoris'));
    }

    public function cart()
    {
        return view('pelanggan.cart');
    }

    public function storePesanan(Request $request)
    {
        if (!RolePermission::roleHas('pelanggan', 'pelanggan.pesan_menu')) {
            return back()->with('error', '🚫 Fitur pemesanan sedang dinonaktifkan oleh Admin.');
        }

        $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.menu_id'  => 'required|exists:menus,id',
            'items.*.jumlah'   => 'required|integer|min:1',
            'no_meja'          => 'nullable|integer|min:1|max:50',
            'catatan'          => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;
            $details = [];

            foreach ($request->items as $item) {
                $menu = Menu::lockForUpdate()->findOrFail($item['menu_id']);

                // ✅ Validasi stok sebelum pesan
                if (!$menu->tersedia || $menu->stok < $item['jumlah']) {
                    throw new \Exception(
                        "Stok {$menu->nama_menu} tidak cukup (tersisa {$menu->stok}). Silakan kurangi jumlah atau pilih menu lain."
                    );
                }

                $sub  = $menu->harga * $item['jumlah'];
                $total += $sub;
                $details[] = ['menu' => $menu, 'jumlah' => $item['jumlah'], 'harga_satuan' => $menu->harga, 'subtotal' => $sub];
            }

            $transaksi = Transaksi::create([
                'user_id'     => Auth::id(),
                'tanggal'     => now()->toDateString(),
                'total'       => $total,
                'pajak'       => 0,
                'total_akhir' => $total,
                'status'      => 'pending',
                'no_meja'     => $request->no_meja,
                'catatan'     => $request->catatan,
            ]);

            foreach ($details as $d) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'menu_id'      => $d['menu']->id,
                    'jumlah'       => $d['jumlah'],
                    'harga_satuan' => $d['harga_satuan'],
                    'subtotal'     => $d['subtotal'],
                ]);
            }

            DB::commit();

            // 🔔 Kirim notifikasi real-time ke kasir
            event(new PesananBaru($transaksi));

            return redirect()->route('pelanggan.status', $transaksi->id)
                ->with('success', '🎉 Pesanan berhasil dikirim ke kasir!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function statusPesanan(int $id)
    {
        if (!RolePermission::roleHas('pelanggan', 'pelanggan.lihat_status')) {
            return view('pelanggan.akses_ditolak', ['fitur' => 'Lihat Status Pesanan']);
        }

        $transaksi = Transaksi::with(['details.menu','pembayaran.metode'])->findOrFail($id);
        abort_if($transaksi->user_id !== Auth::id(), 403);
        return view('pelanggan.status', compact('transaksi'));
    }

    public function riwayat()
    {
        if (!RolePermission::roleHas('pelanggan', 'pelanggan.riwayat')) {
            return view('pelanggan.akses_ditolak', ['fitur' => 'Riwayat Pesanan']);
        }

        $transaksis = Transaksi::with(['details.menu','pembayaran.metode'])
            ->where('user_id', Auth::id())->latest()->paginate(10);
        return view('pelanggan.riwayat', compact('transaksis'));
    }

    public function storeRating(Request $request)
    {
        if (!RolePermission::roleHas('pelanggan', 'pelanggan.beri_rating')) {
            return back()->with('error', '🚫 Fitur Rating sedang dinonaktifkan oleh Admin.');
        }

        $request->validate([
            'menu_id'  => 'required|exists:menus,id',
            'bintang'  => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:255',
        ]);

        Rating::updateOrCreate(
            ['user_id' => Auth::id(), 'menu_id' => $request->menu_id],
            ['bintang' => $request->bintang, 'komentar' => $request->komentar]
        );

        return back()->with('success', '⭐ Rating berhasil disimpan!');
    }

    public function apiStatus(int $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Pastikan milik pelanggan ini
        abort_if($transaksi->user_id !== Auth::id(), 403);

        return response()->json([
            'status' => $transaksi->status,
            'label'  => match($transaksi->status) {
                'pending'    => 'Menunggu',
                'diproses'   => 'Sedang Dimasak',
                'siap'       => 'Siap Disajikan',
                'selesai'    => 'Selesai',
                'dibatalkan' => 'Dibatalkan',
                default      => $transaksi->status,
            },
        ]);
    }

    public function batalkanPesanan(Request $request, int $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Pastikan milik pelanggan ini
        abort_if($transaksi->user_id !== Auth::id(), 403);

        // Hanya bisa batalkan saat pending
        if ($transaksi->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses.');
        }

        $alasan = trim($request->input('alasan_batal', ''));
        if (empty($alasan)) {
            return back()->with('error', 'Alasan pembatalan wajib diisi.');
        }

        $data = ['status' => 'dibatalkan'];

        if (\Illuminate\Support\Facades\Schema::hasColumn('transaksis', 'alasan_batal')) {
            $data['alasan_batal'] = $alasan;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('transaksis', 'dibatalkan_oleh')) {
            $data['dibatalkan_oleh'] = 'pelanggan';
        }

        $transaksi->update($data);

        return redirect()->route('pelanggan.riwayat')
            ->with('success', 'Pesanan #' . $transaksi->id . ' berhasil dibatalkan.');
    }
}