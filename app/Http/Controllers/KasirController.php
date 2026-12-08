<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Pembayaran;
use App\Models\MetodePembayaran;
use App\Models\RolePermission;
use App\Events\PesananBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    // =========================================================
    // DASHBOARD — POS + Pesanan Masuk dalam 1 layar
    // GET /kasir/dashboard
    // =========================================================
    public function dashboard(Request $request)
    {
        $pesanans = Transaksi::with(['user', 'details.menu', 'pembayaran.metode'])
            ->whereIn('status', ['pending', 'diproses', 'siap'])
            ->latest()
            ->get();

        if ($request->transaksi_id) {
            $selected = $pesanans->firstWhere('id', $request->transaksi_id);
            if ($selected) {
                $pesanans = $pesanans->reject(fn($p) => $p->id === $selected->id)->prepend($selected);
            }
        }

        $menus   = Menu::where('tersedia', true)->where('stok', '>', 0)->get()->groupBy('kategori');
        $metodes = MetodePembayaran::where('status', 'aktif')->get();

        return view('kasir.dashboard', compact('pesanans', 'menus', 'metodes'));
    }

    // =========================================================
    // UPDATE STATUS pesanan masuk
    // POST /kasir/transaksi/{id}/status
    // =========================================================
    public function updateStatus(int $id)
    {
        $t = Transaksi::findOrFail($id);

        // Kasir hanya bisa konfirmasi: pending → diproses
        // diproses → siap dilakukan oleh Dapur
        // siap → selesai dilakukan otomatis saat kasir proses bayar
        if ($t->status !== 'pending') {
            return redirect()->route('kasir.pesanan-masuk')
                ->with('error', 'Pesanan hanya bisa diproses saat masih berstatus pending.');
        }

        $t->status   = 'diproses';
        $t->kasir_id = Auth::id();
        $t->save();

        return redirect()->route('kasir.pesanan-masuk')
            ->with('success', 'Pesanan #' . $t->id . ' sekarang sedang diproses dapur.');
    }

    // =========================================================
    // KONFIRMASI BAYAR — pesanan dari pelanggan
    // POST /kasir/transaksi/{id}/bayar
    // =========================================================
    public function bayar(Request $request, int $id)
    {
        if (!RolePermission::roleHas('kasir', 'kasir.pos')) {
            return back()->with('error', '🚫 Fitur POS & Pembayaran dinonaktifkan oleh Admin.');
        }

        $request->validate([
            'metode_id'      => 'required|exists:metode_pembayarans,id',
            'jumlah_bayar'   => 'required|numeric|min:0',
            'kode_referensi' => 'nullable|string|max:100',
        ]);

        $transaksi = Transaksi::with('details.menu')->findOrFail($id);

        if ($transaksi->status === 'selesai') {
            return back()->with('error', 'Pesanan ini sudah dibayar.');
        }

        if ($transaksi->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        $metode     = MetodePembayaran::findOrFail($request->metode_id);
        $fee        = $metode->hitungFee($transaksi->total);
        $totalAkhir = $transaksi->total + $fee - $transaksi->diskon;
        $kembalian  = max(0, $request->jumlah_bayar - $totalAkhir);

        if ($request->jumlah_bayar < $totalAkhir) {
            return back()->with('error', '⚠️ Jumlah bayar kurang. Total yang harus dibayar: Rp ' . number_format($totalAkhir, 0, ',', '.'));
        }

        DB::beginTransaction();
        try {
            // ✅ Setelah bayar → langsung selesai
            $transaksi->update([
                'kasir_id'    => Auth::id(),
                'total_akhir' => $totalAkhir,
                'status'      => 'selesai',
            ]);

            Pembayaran::updateOrCreate(
                ['transaksi_id' => $transaksi->id],
                [
                    'metode_id'      => $metode->id,
                    'tanggal_bayar'  => now()->toDateString(),
                    'jumlah_bayar'   => $request->jumlah_bayar,
                    'kembalian'      => $kembalian,
                    'status'         => 'lunas',
                    'kode_referensi' => $request->kode_referensi ?? null,
                ]
            );

            // ✅ Kurangi stok sekarang (satu-satunya tempat decrement untuk order pelanggan)
            foreach ($transaksi->details as $detail) {
                if ($detail->menu) {
                    $detail->menu->decrement('stok', $detail->jumlah);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }

        $pesanKembalian = $kembalian > 0
            ? ' Kembalian: Rp ' . number_format($kembalian, 0, ',', '.')
            : '';

        return redirect()->route('kasir.pesanan-masuk')
            ->with('success', '✅ Pembayaran #' . $transaksi->id . ' berhasil!' . $pesanKembalian);
    }

    // =========================================================
    // POS STORE — transaksi baru input kasir langsung
    // POST /kasir/pos/store
    //
    // Mode 1 (default)     : bayar langsung → status selesai
    // Mode 2 (ke dapur)    : kirim_ke_dapur=1 → status pending,
    //                        bayar nanti di Pesanan Masuk
    // =========================================================
    public function posStore(Request $request)
    {
        if (!RolePermission::roleHas('kasir', 'kasir.pos')) {
            return back()->with('error', '🚫 Fitur POS dinonaktifkan oleh Admin.');
        }

        $kirimdDapur = $request->boolean('kirim_ke_dapur');

        $rules = [
            'items'           => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah'  => 'required|integer|min:1',
            'no_meja'         => 'nullable|integer|min:1|max:50',
        ];

        // Validasi pembayaran hanya jika langsung bayar
        if (!$kirimdDapur) {
            $rules['metode_id']    = 'required|exists:metode_pembayarans,id';
            $rules['jumlah_bayar'] = 'required|numeric|min:0';
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            $subtotal    = 0;
            $itemDetails = [];

            foreach ($request->items as $item) {
                $menu = Menu::lockForUpdate()->findOrFail($item['menu_id']);
                if ($menu->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$menu->nama_menu} tidak cukup (tersisa {$menu->stok}).");
                }
                $sub      = $menu->harga * $item['jumlah'];
                $subtotal += $sub;
                $itemDetails[] = [
                    'menu'         => $menu,
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $menu->harga,
                    'subtotal'     => $sub,
                ];
            }

            $diskon     = $request->diskon ?? 0;
            $totalAkhir = $subtotal - $diskon;

            // ── Mode: Kirim ke Dapur (bayar nanti) ──────────────
            if ($kirimdDapur) {
                $transaksi = Transaksi::create([
                    'user_id'     => null,
                    'pelanggan'   => $request->pelanggan ?? 'Pelanggan Umum',
                    'kasir_id'    => Auth::id(),
                    'tanggal'     => now()->toDateString(),
                    'total'       => $subtotal,
                    'diskon'      => $diskon,
                    'pajak'       => 0,
                    'total_akhir' => $totalAkhir,
                    'status'      => 'pending',   // masuk antrian dapur
                    'no_meja'     => $request->no_meja,
                    'catatan'     => $request->catatan,
                ]);

                foreach ($itemDetails as $d) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'menu_id'      => $d['menu']->id,
                        'jumlah'       => $d['jumlah'],
                        'harga_satuan' => $d['harga_satuan'],
                        'subtotal'     => $d['subtotal'],
                    ]);
                    // Stok dikurangi nanti saat bayar (di method bayar())
                }

                DB::commit();
                event(new PesananBaru($transaksi));

                return redirect()->route('kasir.pesanan-masuk')
                    ->with('success', '🍳 Pesanan #' . $transaksi->id . ' dikirim ke dapur!');
            }

            // ── Mode: Langsung Selesai (default) ────────────────
            $metode     = MetodePembayaran::findOrFail($request->metode_id);
            $fee        = $metode->hitungFee($subtotal);
            $totalAkhir = $subtotal + $fee - $diskon;
            $kembalian  = max(0, $request->jumlah_bayar - $totalAkhir);

            $transaksi = Transaksi::create([
                'user_id'     => null,
                'pelanggan'   => $request->pelanggan ?? 'Pelanggan Umum',
                'kasir_id'    => Auth::id(),
                'tanggal'     => now()->toDateString(),
                'total'       => $subtotal,
                'diskon'      => $diskon,
                'pajak'       => 0,
                'total_akhir' => $totalAkhir,
                'status'      => 'selesai',
                'no_meja'     => $request->no_meja,
                'catatan'     => $request->catatan,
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
                'transaksi_id'   => $transaksi->id,
                'metode_id'      => $metode->id,
                'tanggal_bayar'  => now()->toDateString(),
                'jumlah_bayar'   => $request->jumlah_bayar,
                'kembalian'      => $kembalian,
                'status'         => 'lunas',
                'kode_referensi' => $request->kode_referensi ?? null,
            ]);

            DB::commit();
            event(new PesananBaru($transaksi));

            return redirect()->route('kasir.struk', $transaksi->id)
                ->with('success', 'Transaksi berhasil! Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    // =========================================================
    // BATALKAN pesanan
    // PATCH /kasir/transaksi/{id}/batal
    // =========================================================
    public function batalkan(Request $request, int $id)
    {
        $t = Transaksi::findOrFail($id);

        if ($t->status === 'selesai') {
            return back()->with('error', 'Transaksi yang sudah selesai tidak bisa dibatalkan.');
        }

        $alasan = trim($request->input('alasan_batal', ''));
        if (empty($alasan)) {
            return back()->with('error', 'Alasan pembatalan wajib diisi.');
        }

        $data = ['status' => 'dibatalkan'];

        // Simpan alasan & siapa yang batalkan — hanya jika kolom sudah ada
        if (\Illuminate\Support\Facades\Schema::hasColumn('transaksis', 'alasan_batal')) {
            $data['alasan_batal'] = $alasan;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('transaksis', 'dibatalkan_oleh')) {
            $data['dibatalkan_oleh'] = 'kasir';
        }

        $t->update($data);

        return redirect()->route('kasir.pesanan-masuk')
            ->with('success', 'Pesanan #' . $t->id . ' berhasil dibatalkan.');
    }

    // =========================================================
    // STRUK
    // GET /kasir/struk/{id}
    // =========================================================
    public function struk(int $id)
    {
        if (!RolePermission::roleHas('kasir', 'kasir.cetak_struk')) {
            return redirect()->route('kasir.dashboard')->with('error', '🚫 Fitur Cetak Struk dinonaktifkan oleh Admin.');
        }

        $transaksi = Transaksi::with(['details.menu', 'pembayaran.metode', 'user', 'kasir'])
            ->findOrFail($id);

        return view('kasir.struk', compact('transaksi'));
    }

    // =========================================================
    // RIWAYAT
    // GET /kasir/riwayat
    // =========================================================
    public function riwayat(Request $request)
    {
        if (!RolePermission::roleHas('kasir', 'kasir.riwayat')) {
            return view('kasir.akses_ditolak', ['fitur' => 'Riwayat Transaksi']);
        }

        $query = Transaksi::with(['user', 'kasir', 'pembayaran.metode'])
            ->whereIn('status', ['selesai', 'dibatalkan']);

        if ($request->tanggal) $query->whereDate('tanggal', $request->tanggal);
        if ($request->status)  $query->where('status', $request->status);

        $transaksis = $query->latest()->paginate(20)->withQueryString();

        return view('kasir.transaksi', compact('transaksis'));
    }
}