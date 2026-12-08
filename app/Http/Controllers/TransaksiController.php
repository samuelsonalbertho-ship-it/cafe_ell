<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Pembayaran;
use App\Models\MetodePembayaran;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Events\PesananBaru;

class TransaksiController extends Controller
{
    // Kasir: lihat semua transaksi (Riwayat)
    public function index(Request $request)
    {
        if (!RolePermission::roleHas('kasir', 'kasir.riwayat')) {
            return view('kasir.akses_ditolak', ['fitur' => 'Riwayat Transaksi']);
        }

        $query = Transaksi::with(['user', 'kasir', 'pembayaran.metode']);

        if ($request->status)  $query->where('status', $request->status);
        if ($request->tanggal) $query->whereDate('tanggal', $request->tanggal);

        $transaksis = $query->latest()->paginate(15)->withQueryString();
        return view('kasir.transaksi', compact('transaksis'));
    }

    // Kasir: POS form
    public function create()
    {
        if (!RolePermission::roleHas('kasir', 'kasir.pos')) {
            return view('kasir.akses_ditolak', ['fitur' => 'Akses POS']);
        }

        $menus   = Menu::where('tersedia', true)->get()->groupBy('kategori');
        $metodes = MetodePembayaran::where('status', 'aktif')->get();
        return view('kasir.pos', compact('menus', 'metodes'));
    }

    // Kasir simpan transaksi baru dari POS
    public function store(Request $request)
    {
        if (!RolePermission::roleHas('kasir', 'kasir.pos')) {
            return back()->with('error', '🚫 Fitur POS dinonaktifkan oleh Admin.');
        }

        $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.menu_id'  => 'required|exists:menus,id',
            'items.*.jumlah'   => 'required|integer|min:1',
            'metode_id'        => 'required|exists:metode_pembayarans,id',
            'jumlah_bayar'     => 'required|numeric|min:0',
            'pelanggan'        => 'required|string|min:2|max:100',
            'no_meja'          => 'nullable|integer|min:1|max:50',
        ]);

        DB::beginTransaction();
        try {
            $subtotal    = 0;
            $itemDetails = [];

            foreach ($request->items as $item) {
                $menu = Menu::lockForUpdate()->findOrFail($item['menu_id']);
                if ($menu->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$menu->nama_menu} tidak cukup.");
                }
                $sub       = $menu->harga * $item['jumlah'];
                $subtotal += $sub;
                $itemDetails[] = compact('menu') + [
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $menu->harga,
                    'subtotal'     => $sub,
                ];
            }

            $metode  = MetodePembayaran::findOrFail($request->metode_id);
            $fee     = $metode->hitungFee($subtotal);
            $pajak   = 0;
            $diskon  = (int)($request->diskon ?? 0);

            // Total yang harus dibayar pelanggan
            $totalFix = (int) round($subtotal + $fee - $diskon);

            // =====================================================
            // LOGIKA JUMLAH BAYAR BERDASARKAN METODE
            // Cash   → pakai uang yang diterima dari input kasir
            // QRIS   → jumlah_bayar = totalFix (tidak ada kembalian)
            // Debit  → jumlah_bayar = totalFix (tidak ada kembalian)
            // Lainnya → jumlah_bayar = totalFix
            // =====================================================
            $kode = $metode->kode;

            if ($kode === 'cash') {
                // Uang yang benar-benar diterima dari pelanggan
                $jumlahDiterima = (int) $request->jumlah_bayar;

                if ($jumlahDiterima < $totalFix) {
                    DB::rollBack();
                    return back()->with('error', '❌ Uang kurang! Harus bayar Rp ' . number_format($totalFix, 0, ',', '.'))->withInput();
                }

                $kembalian = $jumlahDiterima - $totalFix;
            } else {
                // QRIS, Debit, dll — tidak ada kembalian
                $jumlahDiterima = $totalFix;
                $kembalian      = 0;
            }

            $transaksi = Transaksi::create([
                'pelanggan'   => $request->pelanggan,
                'kasir_id'    => Auth::id(),
                'tanggal'     => now()->toDateString(),
                'total'       => $subtotal,
                'diskon'      => $diskon,
                'pajak'       => $pajak,
                'total_akhir' => $totalFix,
                'status'      => 'selesai',
                'no_meja'     => $request->no_meja,
                'catatan'     => $request->catatan ?? '',
            ]);

            foreach ($itemDetails as $d) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'menu_id'      => $d['menu']->id,
                    'jumlah'       => $d['jumlah'],
                    'harga_satuan' => $d['harga_satuan'],
                    'subtotal'     => $d['subtotal'],
                ]);
                $d['menu']->decrement('stok', $d['jumlah']);
            }

            Pembayaran::create([
                'transaksi_id'  => $transaksi->id,
                'metode_id'     => $metode->id,
                'tanggal_bayar' => now()->toDateString(),
                'jumlah_bayar'  => $jumlahDiterima, // ← uang diterima (cash) atau totalFix (non-cash)
                'kembalian'     => $kembalian,
                'status'        => 'lunas',
            ]);

            DB::commit();
            return redirect()->route('kasir.struk', $transaksi->id)->with('success', '✅ Berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Gagal: ' . $e->getMessage());
        }
    }

    // Kasir: struk
    public function struk(int $id)
    {
        $transaksi = Transaksi::with(['details.menu', 'pembayaran.metode', 'user', 'kasir'])->findOrFail($id);
        return view('kasir.struk', compact('transaksi'));
    }

    // Update Status pesanan (pending → diproses → selesai)
    public function updateStatus(int $id)
    {
        $t = Transaksi::with('details.menu')->findOrFail($id);

        $statusLama = $t->status;

        $t->status = match($t->status) {
            'pending'  => 'diproses',
            'diproses' => 'selesai',
            default    => $t->status,
        };

        $t->kasir_id = Auth::id();
        $t->save();

        // ✅ Kurangi stok hanya ketika baru berubah ke 'selesai'
        if ($statusLama === 'diproses' && $t->status === 'selesai') {
            foreach ($t->details as $detail) {
                if ($detail->menu) {
                    $detail->menu->decrement('stok', $detail->jumlah);
                }
            }
        }

        return redirect()->route('kasir.pesanan-masuk')
                         ->with('success', 'Status pesanan #' . $t->id . ' diperbarui ke: ' . $t->status);
    }

    // Pesanan Masuk: tampilkan pending & diproses
    public function pesananMasuk()
    {
        if (!RolePermission::roleHas('kasir', 'kasir.pesanan_masuk')) {
            return view('kasir.akses_ditolak', ['fitur' => 'Pesanan Masuk']);
        }

        $pesanan = Transaksi::with(['user', 'details.menu', 'pembayaran.metode'])
                    ->whereIn('status', ['pending', 'diproses', 'siap'])
                    ->latest()
                    ->get();

        $metodes = MetodePembayaran::where('status', 'aktif')->get();

        $stats = [
            'total_pending' => $pesanan->where('status', 'pending')->count(),
            'hari_ini'      => Transaksi::whereDate('created_at', today())->count(),
        ];

        // Pesanan yang baru dibatalkan pelanggan (30 mnt terakhir) → notif kasir
        $dibatalkanPelanggan = Transaksi::with(['user', 'details.menu'])
            ->where('status', 'dibatalkan')
            ->where(function($q) {
                $q->where('dibatalkan_oleh', 'pelanggan')
                  ->orWhereNull('dibatalkan_oleh');
            })
            ->where('updated_at', '>=', now()->subMinutes(10))
            ->latest('updated_at')
            ->get();

        return view('kasir.PesananMasuk', compact('pesanan', 'metodes', 'stats', 'dibatalkanPelanggan'));
    }

    // Bayar pesanan dari halaman pesanan-masuk
    public function bayarPesanan(Request $request, int $id)
    {
        $request->validate([
            'metode_id'    => 'required|exists:metode_pembayarans,id',
            'jumlah_bayar' => 'required|numeric|min:0',
        ]);

        $transaksi = Transaksi::with('details.menu')->findOrFail($id);
        $metode    = MetodePembayaran::findOrFail($request->metode_id);

        // Hitung ulang total yang benar berdasarkan metode yang dipilih sekarang
        $fee      = $metode->hitungFee($transaksi->total);
        $totalFix = (int) round($transaksi->total + $fee - $transaksi->diskon);

        // =====================================================
        // LOGIKA JUMLAH BAYAR BERDASARKAN METODE
        // Cash   → pakai uang dari input kasir
        // QRIS   → jumlah_bayar = totalFix
        // Debit  → jumlah_bayar = totalFix
        // =====================================================
        $kode = $metode->kode;

        if ($kode === 'cash') {
            $jumlahDiterima = (int) $request->jumlah_bayar;

            if ($jumlahDiterima < $totalFix) {
                return redirect()->route('kasir.pesanan-masuk')
                    ->with('error', '⚠ Uang kurang! Total + Biaya: Rp ' . number_format($totalFix, 0, ',', '.'));
            }

            $kembalian = $jumlahDiterima - $totalFix;
        } else {
            // QRIS, Debit, dll — tidak ada kembalian, jumlah dibayar = total fix
            $jumlahDiterima = $totalFix;
            $kembalian      = 0;
        }

        DB::beginTransaction();
        try {
            // Update total_akhir di transaksi agar sinkron dengan metode yang dipilih
            $transaksi->update([
                'status'      => 'selesai',
                'kasir_id'    => Auth::id(),
                'pajak'       => 0,
                'total_akhir' => $totalFix,
            ]);

            Pembayaran::create([
                'transaksi_id'   => $transaksi->id,
                'metode_id'      => $metode->id,
                'tanggal_bayar'  => now()->toDateString(),
                'jumlah_bayar'   => $jumlahDiterima, // ← uang diterima (cash) atau totalFix (non-cash)
                'kembalian'      => $kembalian,
                'kode_referensi' => $request->kode_referensi ?? null,
                'status'         => 'lunas',
            ]);

            // ✅ Kurangi stok setiap menu yang ada di pesanan ini
            foreach ($transaksi->details as $detail) {
                if ($detail->menu) {
                    $detail->menu->decrement('stok', $detail->jumlah);
                }
            }

            DB::commit();

            $pesanKembalian = $kembalian > 0
                ? ' Kembalian: Rp ' . number_format($kembalian, 0, ',', '.')
                : '';

            return redirect()->route('kasir.pesanan-masuk')
                ->with('success', '✅ Pembayaran #' . $transaksi->id . ' berhasil!' . $pesanKembalian);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('kasir.pesanan-masuk')
                ->with('error', '❌ Gagal: ' . $e->getMessage());
        }
    }

    // Batalkan pesanan
    public function batalkan(int $id)
    {
        $t = Transaksi::findOrFail($id);
        $t->update(['status' => 'dibatalkan']);

        return redirect()->route('kasir.pesanan-masuk')
                         ->with('success', 'Pesanan #' . $t->id . ' berhasil dibatalkan.');
    }
}