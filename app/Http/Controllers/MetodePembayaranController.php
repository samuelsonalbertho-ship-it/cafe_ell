<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    public function index()
    {
        $metodes = MetodePembayaran::withCount('pembayarans')->latest()->get();
        return view('admin.metode.index', compact('metodes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_metode' => 'required|string|max:50',
            'kode'        => 'required|string|max:20|unique:metode_pembayarans',
            'deskripsi'   => 'nullable|string',
            'icon'        => 'nullable|string|max:10',
            'fee_persen'  => 'nullable|numeric|min:0|max:100',
            'fee_tetap'   => 'nullable|numeric|min:0',
            'instruksi'   => 'nullable|string',
        ]);

        MetodePembayaran::create($request->all());
        return back()->with('success', 'Metode pembayaran ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $metode = MetodePembayaran::findOrFail($id);
        $request->validate([
            'nama_metode' => 'required|string|max:50',
            'fee_persen'  => 'nullable|numeric|min:0|max:100',
            'fee_tetap'   => 'nullable|numeric|min:0',
            'instruksi'   => 'nullable|string',
            'status'      => 'required|in:aktif,nonaktif',
        ]);
        $metode->update($request->all());
        return back()->with('success', 'Metode pembayaran diperbarui!');
    }

    public function toggleStatus(int $id)
    {
        $metode = MetodePembayaran::findOrFail($id);
        $metode->status = $metode->status === 'aktif' ? 'nonaktif' : 'aktif';
        $metode->save();
        return back()->with('success', "Metode {$metode->nama_metode} " . ($metode->isAktif() ? 'diaktifkan' : 'dinonaktifkan'));
    }

    public function destroy(int $id)
    {
        MetodePembayaran::findOrFail($id)->delete();
        return back()->with('success', 'Metode pembayaran dihapus.');
    }
}