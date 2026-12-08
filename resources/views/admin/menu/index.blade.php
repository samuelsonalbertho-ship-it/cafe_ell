@extends('layouts.admin')

@section('content')
<div class="container-fluid" style="padding: 24px; background: #0f0f11; min-height: 100vh;">

    {{-- Header --}}
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem;">
        <div>
            <p style="font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 4px;">Admin Panel</p>
            <h1 style="font-size: 20px; font-weight: 500; color: #e8e8e8; margin: 0;">Daftar Menu</h1>
        </div>
        <a href="{{ route('admin.menu.create') }}"
           style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px;
                  background: #e8e8e8; color: #111; border-radius: 8px; font-size: 13px;
                  font-weight: 500; text-decoration: none;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Menu
        </a>
    </div>

    {{-- Search Bar --}}
    <div style="margin-bottom: 1.25rem;">
        <form action="{{ route('admin.menu.index') }}" method="GET">
            <div style="display: flex; align-items: center; gap: 10px; max-width: 480px;">
                <div style="position: relative; flex: 1;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="2"
                         style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); pointer-events: none;">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama menu..."
                        style="width: 100%; box-sizing: border-box; padding: 8px 12px 8px 34px;
                               background: #1a1a1e; border: 1px solid #2a2a2e; border-radius: 8px;
                               color: #ddd; font-size: 13px; outline: none;"
                        onfocus="this.style.borderColor='#3a3a4e'; this.style.boxShadow='0 0 0 3px rgba(100,100,255,0.08)'"
                        onblur="this.style.borderColor='#2a2a2e'; this.style.boxShadow='none'"
                    />
                </div>
                <button type="submit"
                        style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px;
                               background: #e8e8e8; border: none; border-radius: 8px; color: #111;
                               font-size: 13px; font-weight: 500; cursor: pointer;"
                        onmouseover="this.style.background='#d0d0d0'"
                        onmouseout="this.style.background='#e8e8e8'">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.menu.index') }}"
                       style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 12px;
                              background: transparent; border: 1px solid #2a2a2e; border-radius: 8px;
                              color: #555; font-size: 13px; text-decoration: none;"
                       onmouseover="this.style.borderColor='#3a3a3e'; this.style.color='#aaa'"
                       onmouseout="this.style.borderColor='#2a2a2e'; this.style.color='#555'">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div style="background: #1a1a1e; border: 1px solid #2a2a2e; border-radius: 12px; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #2a2a2e;">
                    <th style="text-align: left; padding: 10px 16px; font-size: 10px; font-weight: 500; color: #555; text-transform: uppercase; letter-spacing: 1px;">Nama</th>
                    <th style="text-align: left; padding: 10px 16px; font-size: 10px; font-weight: 500; color: #555; text-transform: uppercase; letter-spacing: 1px;">Kategori</th>
                    <th style="text-align: left; padding: 10px 16px; font-size: 10px; font-weight: 500; color: #555; text-transform: uppercase; letter-spacing: 1px;">Harga</th>
                    <th style="text-align: left; padding: 10px 16px; font-size: 10px; font-weight: 500; color: #555; text-transform: uppercase; letter-spacing: 1px;">Status</th>
                    {{-- ← KOLOM BARU --}}
                    <th style="text-align: left; padding: 10px 16px; font-size: 10px; font-weight: 500; color: #555; text-transform: uppercase; letter-spacing: 1px;">Stok</th>
                    <th style="text-align: right; padding: 10px 16px; font-size: 10px; font-weight: 500; color: #555; text-transform: uppercase; letter-spacing: 1px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                <tr style="border-bottom: 1px solid #222226;">
                    <td style="padding: 12px 16px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #252528; overflow: hidden; flex-shrink: 0;">
                                @if($menu->gambar)
                                    <img src="{{ Str::startsWith($menu->gambar, 'http') ? $menu->gambar : asset('storage/' . $menu->gambar) }}"
                                         alt="{{ $menu->nama_menu }}"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#444" stroke-width="1.5">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path d="m21 15-5-5L5 21"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <span style="font-size: 13px; font-weight: 500; color: #ddd;">{{ $menu->nama_menu }}</span>
                        </div>
                    </td>
                    <td style="padding: 12px 16px;">
                        <span style="font-size: 12px; color: #888; background: #252528; padding: 3px 8px; border-radius: 6px;">
                            {{ $menu->kategori }}
                        </span>
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px; color: #ccc;">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </td>
                    <td style="padding: 12px 16px;">
                        @if($menu->tersedia)
                            <span style="font-size: 11px; background: #0d2e1a; color: #4ade80; border: 1px solid #1a4a2a; padding: 3px 8px; border-radius: 20px;">Aktif</span>
                        @else
                            <span style="font-size: 11px; background: #2e0d0d; color: #f87171; border: 1px solid #4a1a1a; padding: 3px 8px; border-radius: 20px;">Non-Aktif</span>
                        @endif
                    </td>

                    {{-- ← KOLOM STOK BARU --}}
                    <td style="padding: 12px 16px;">
                        @if($menu->stok <= 0)
                            <span style="font-size: 11px; background: #2e0d0d; color: #f87171; border: 1px solid #4a1a1a; padding: 3px 10px; border-radius: 20px;">
                                Habis
                            </span>
                        @elseif($menu->stok <= 5)
                            <span style="font-size: 11px; background: #2e1e0d; color: #fb923c; border: 1px solid #4a3010; padding: 3px 10px; border-radius: 20px;">
                                ⚠️ {{ $menu->stok }}
                            </span>
                        @else
                            <span style="font-size: 12px; color: #aaa;">
                                {{ $menu->stok }}
                            </span>
                        @endif
                    </td>

                    <td style="padding: 12px 16px; text-align: right;">
                        <div style="display: inline-flex; gap: 4px; align-items: center;">
                            <a href="{{ route('admin.menu.show', $menu->id) }}"
                               style="padding: 5px 10px; font-size: 12px; background: #1e2d3d; border: 1px solid #2a4060; border-radius: 6px; color: #5b9bd5; text-decoration: none;">Lihat</a>
                            <a href="{{ route('admin.menu.edit', $menu->id) }}"
                               style="padding: 5px 10px; font-size: 12px; background: #2a2218; border: 1px solid #4a3a20; border-radius: 6px; color: #c9963a; text-decoration: none;">Edit</a>
                            <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')" style="margin: 0;">
                                @csrf @method('DELETE')
                                <button type="submit" style="padding: 5px 8px; background: transparent; border: 1px solid #2a2a2e; border-radius: 6px; color: #555; cursor: pointer;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                        <path d="M10 11v6M14 11v6"/>
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: #444;">Belum ada data menu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <style>
        nav[role="navigation"] .hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between > div:first-child,
        nav[role="navigation"] .flex.justify-between.flex-1.sm\:hidden,
        nav[role="navigation"] p,
        nav[role="navigation"] .text-sm { display: none !important; }
        nav[role="navigation"] { margin-top: 30px; display: flex; justify-content: center; }
        nav[role="navigation"] ul.pagination,
        nav[role="navigation"] .relative.z-0.inline-flex {
            display: flex !important; list-style: none !important;
            padding: 0 !important; gap: 8px !important;
            box-shadow: none !important; border-radius: 0 !important;
        }
        .page-item, .relative.z-0.inline-flex > span, .relative.z-0.inline-flex > a { list-style: none !important; text-decoration: none !important; }
        .page-link,
        .relative.z-0.inline-flex > span > span,
        .relative.z-0.inline-flex > a {
            background-color: #1a1a1e !important; border: 1px solid #2a2a2e !important;
            color: #888 !important; padding: 8px 16px !important;
            border-radius: 8px !important; font-size: 13px !important;
            display: inline-block !important;
        }
        .page-item.active .page-link,
        .relative.z-0.inline-flex > span[aria-current="page"] > span {
            background-color: #e8e8e8 !important; border-color: #e8e8e8 !important;
            color: #111 !important; font-weight: bold !important;
        }
        .page-link:hover, .relative.z-0.inline-flex > a:hover { background-color: #252528 !important; color: #fff !important; }
        .custom-pagination p, .custom-pagination .flex.justify-between:not(ul) { display: none !important; }
        .custom-pagination ul { display: flex !important; justify-content: center; gap: 8px; }
    </style>

    <div class="custom-pagination">
        {{ $menus->links() }}
    </div>

</div>
@endsection