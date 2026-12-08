<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    private array $kategoris = [
        'Espresso','Cappuccino','Latte','Flat White','Macchiato',
        'Americano','Cold Brew','Signature','Non-Coffee','Coklat','Pastry','Makanan'
    ];

    public function index(Request $request)
    {
        $query = Menu::withCount('ratings')->withAvg('ratings','bintang');
        if ($request->search) $query->where('nama_menu','like','%'.$request->search.'%');
        if ($request->kategori) $query->where('kategori',$request->kategori);
        if ($request->status === 'tersedia')   $query->where('tersedia',true)->where('stok','>',0);
        if ($request->status === 'habis')      $query->where(fn($q) => $q->where('tersedia',false)->orWhere('stok',0));

        $menus     = $query->latest()->paginate(12)->withQueryString();
        $kategoris = $this->kategoris;

        return view('admin.menu.index', compact('menus','kategoris'));
    }

    public function create()
    {
        return view('admin.menu.create', ['kategoris' => $this->kategoris]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu'  => 'required|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'kategori'   => 'required|string',
            'stok'       => 'required|integer|min:0',
            'deskripsi'  => 'nullable|string|max:500',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'tersedia'   => 'nullable|boolean',
        ], [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'harga.required'     => 'Harga wajib diisi.',
            'gambar.image'       => 'File harus berupa gambar.',
            'gambar.max'         => 'Ukuran gambar maksimal 3MB.',
        ]);

        $validated['tersedia'] = $request->boolean('tersedia', true);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('menus','public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menu.create')->with('success', '☕ Menu berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menu.edit', ['menu' => $menu, 'kategoris' => $this->kategoris]);
    }

    public function update(Request $request, int $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'nama_menu'  => 'required|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'kategori'   => 'required|string',
            'stok'       => 'required|integer|min:0',
            'deskripsi'  => 'nullable|string|max:500',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'tersedia'   => 'nullable|boolean',
        ]);

        $validated['tersedia'] = $request->boolean('tersedia', true);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar && !str_starts_with($menu->gambar, 'http')) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('menus','public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menu.create')->with('success', '✅ Menu berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        $menu = Menu::findOrFail($id);
        if ($menu->gambar && !str_starts_with($menu->gambar, 'http')) {
            Storage::disk('public')->delete($menu->gambar);
        }
        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu dihapus.');
    }
    public function show(int $id)
    {
        $menu = Menu::withCount('ratings')->withAvg('ratings', 'bintang')->findOrFail($id);
        return view('admin.menu.show', compact('menu'));
    }
}