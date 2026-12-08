@extends('layouts.admin')

@section('content')
<div class="container-fluid" style="padding: 24px;">

    <div class="mb-3">
        <a href="{{ route('admin.menu.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-1"
           style="font-size: 12px; color: #888;"
           onmouseover="this.style.color='#111'" onmouseout="this.style.color='#888'">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 5l-7 7 7 7"/>
            </svg>
            Kembali ke Daftar Menu
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 200px 1fr; background: #fff; border: 1px solid #ebebeb; border-radius: 12px; overflow: hidden; max-width: 680px;">

        {{-- Foto --}}
        <div style="position: relative; background: #f7f7f5; min-height: 300px; display: flex; align-items: center; justify-content: center;">
            @if($menu->gambar)
        <div style="margin-bottom:10px">
          <img src="{{ str_starts_with($menu->gambar,'http') ? $menu->gambar : asset('storage/'.$menu->gambar) }}"
               alt="{{ $menu->nama_menu }}" id="preview"
               style="height:160px;border-radius:10px;object-fit:cover;border:1px solid var(--border)">
          </div>
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <path d="m21 15-5-5L5 21"/>
                </svg>
            @endif
            <div style="position: absolute; top: 10px; left: 10px;">
                <span style="background: {{ $menu->tersedia ? '#f0fdf4' : '#fef2f2' }};
                             color: {{ $menu->tersedia ? '#16a34a' : '#dc2626' }};
                             border: 1px solid {{ $menu->tersedia ? '#bbf7d0' : '#fecaca' }};
                             font-size: 10px; font-weight: 500; padding: 3px 8px; border-radius: 20px;">
                    {{ $menu->tersedia ? 'Aktif' : 'Non-Aktif' }}
                </span>
            </div>
        </div>

        {{-- Info --}}
        <div style="padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <p style="font-size: 10px; color: #aaa; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 4px;">{{ $menu->kategori }}</p>
                <h2 style="font-size: 18px; font-weight: 500; color: #111; margin: 0 0 8px;">{{ $menu->nama_menu }}</h2>
                <p style="font-size: 20px; font-weight: 500; color: #16a34a; margin: 0 0 1rem;">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

                <div style="display: flex; gap: 8px; margin-bottom: 1rem;">
                    <div style="background: #f7f7f5; border-radius: 8px; padding: 8px 12px; flex: 1;">
                        <p style="font-size: 10px; color: #aaa; margin: 0 0 2px; text-transform: uppercase; letter-spacing: 0.5px;">Stok</p>
                        <p style="font-size: 15px; font-weight: 500; color: #111; margin: 0;">{{ $menu->stok }} <span style="font-size: 12px; font-weight: 400; color: #888;">porsi</span></p>
                    </div>
                    <div style="background: #f7f7f5; border-radius: 8px; padding: 8px 12px; flex: 1;">
                        <p style="font-size: 10px; color: #aaa; margin: 0 0 2px; text-transform: uppercase; letter-spacing: 0.5px;">Kategori</p>
                        <p style="font-size: 13px; font-weight: 500; color: #111; margin: 0;">{{ $menu->kategori }}</p>
                    </div>
                </div>

                <div style="border-top: 1px solid #f0f0f0; padding-top: 0.75rem; margin-bottom: 0.75rem;">
                    <p style="font-size: 10px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Deskripsi</p>
                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0;">
                        {{ $menu->deskripsi ?: 'Belum ada deskripsi.' }}
                    </p>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div style="display: flex; gap: 8px; align-items: center; margin-top: auto;">
                <a href="{{ route('admin.menu.edit', $menu->id) }}"
                   style="padding: 8px 20px; background: #111; color: #fff; border-radius: 8px;
                          font-size: 13px; font-weight: 500; text-decoration: none; white-space: nowrap;">
                    Edit Menu
                </a>
                <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST"
                      onsubmit="return confirm('Hapus menu ini?')" style="margin: 0;">
                    @csrf @method('DELETE')
                    <button type="submit"
                            style="padding: 8px 10px; background: transparent; border: 1px solid #e5e5e5;
                                   border-radius: 8px; color: #888; cursor: pointer; display: flex; align-items: center;"
                            onmouseover="this.style.borderColor='#fca5a5';this.style.color='#dc2626'"
                            onmouseout="this.style.borderColor='#e5e5e5';this.style.color='#888'">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection