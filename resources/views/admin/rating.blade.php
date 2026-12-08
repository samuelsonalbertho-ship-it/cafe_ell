@extends('layouts.admin')
@section('title', 'Rating & Komentar')
@section('page-title', 'Rating & Komentar')
@section('page-sub', 'Pantau ulasan pelanggan untuk setiap menu')

@section('content')

{{-- SUMMARY RATA-RATA PER MENU --}}
<div class="table-card mb-6">
    <div class="table-head">
        <span class="table-title">⭐ Rata-rata Rating per Menu</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Menu</th>
                <th>Rata-rata Bintang</th>
                <th>Jumlah Review</th>
                <th>Visual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($summary as $i => $menu)
                <tr>
                    <td><span style="color:var(--amber3);font-weight:700">{{ $i + 1 }}</span></td>
                    <td style="font-weight:600">{{ $menu->nama_menu }}</td>
                    <td>
                        <span style="color:var(--amber3);font-weight:700;font-size:16px">
                            {{ number_format($menu->ratings_avg_bintang, 1) }}
                        </span>
                        <span style="color:var(--text3);font-size:12px"> / 5</span>
                    </td>
                    <td>
                        <span class="badge b-blue">{{ $menu->ratings_count }} ulasan</span>
                    </td>
                    <td>
                        @php $avg = round($menu->ratings_avg_bintang); @endphp
                        @for($s = 1; $s <= 5; $s++)
                            <span style="color: {{ $s <= $avg ? '#e8a020' : 'var(--text3)' }}; font-size:14px">★</span>
                        @endfor
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:var(--text3);padding:40px">
                        Belum ada rating
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- FILTER --}}
<div class="table-card mb-6">
    <div class="table-head">
        <span class="table-title">🔍 Filter Komentar</span>
    </div>
    <div style="padding:16px">
        <form method="GET" action="{{ route('admin.rating') }}"
              style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end">

            {{-- Filter Menu --}}
            <div style="display:flex;flex-direction:column;gap:4px">
                <label style="font-size:12px;color:var(--text3)">Menu</label>
                <select name="menu_id"
                        style="background:var(--bg3);border:1px solid var(--border);color:var(--text1);
                               padding:8px 12px;border-radius:8px;min-width:160px">
                    <option value="">Semua Menu</option>
                    @foreach($menus as $m)
                        <option value="{{ $m->id }}" {{ request('menu_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->nama_menu }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Rating --}}
            <div style="display:flex;flex-direction:column;gap:4px">
                <label style="font-size:12px;color:var(--text3)">Maks. Bintang</label>
                <select name="max_bintang"
                        style="background:var(--bg3);border:1px solid var(--border);color:var(--text1);
                               padding:8px 12px;border-radius:8px;min-width:140px">
                    <option value="">Semua Rating</option>
                    <option value="1" {{ request('max_bintang') == 1 ? 'selected' : '' }}>⭐ 1 ke bawah</option>
                    <option value="2" {{ request('max_bintang') == 2 ? 'selected' : '' }}>⭐⭐ 2 ke bawah</option>
                    <option value="3" {{ request('max_bintang') == 3 ? 'selected' : '' }}>⭐⭐⭐ 3 ke bawah</option>
                </select>
            </div>

            {{-- Filter Tanggal --}}
            <div style="display:flex;flex-direction:column;gap:4px">
                <label style="font-size:12px;color:var(--text3)">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}"
                       style="background:var(--bg3);border:1px solid var(--border);color:var(--text1);
                              padding:8px 12px;border-radius:8px">
            </div>

            <div style="display:flex;flex-direction:column;gap:4px">
                <label style="font-size:12px;color:var(--text3)">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}"
                       style="background:var(--bg3);border:1px solid var(--border);color:var(--text1);
                              padding:8px 12px;border-radius:8px">
            </div>

            {{-- Tombol --}}
            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request()->hasAny(['menu_id','max_bintang','dari','sampai']))
                <a href="{{ route('admin.rating') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

{{-- TABEL KOMENTAR --}}
<div class="table-card">
    <div class="table-head">
        <span class="table-title">💬 Semua Komentar</span>
        <span style="color:var(--text3);font-size:13px">
            Total: {{ $ratings->total() }} ulasan
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Menu</th>
                <th>Bintang</th>
                <th>Komentar</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ratings as $r)
                <tr>
                    <td style="font-weight:600">{{ $r->user->name ?? '-' }}</td>
                    <td>
                        <span class="badge b-amber">{{ $r->menu->nama_menu ?? '-' }}</span>
                    </td>
                    <td>
                        @for($s = 1; $s <= 5; $s++)
                            <span style="color: {{ $s <= $r->bintang ? '#e8a020' : 'var(--text3)' }}; font-size:14px">★</span>
                        @endfor
                        <span style="color:var(--text3);font-size:11px;margin-left:4px">({{ $r->bintang }})</span>
                    </td>
                    <td style="max-width:300px">
                        @if($r->komentar)
                            <span style="color:var(--text2)">{{ $r->komentar }}</span>
                        @else
                            <span style="color:var(--text3);font-style:italic">Tidak ada komentar</span>
                        @endif
                    </td>
                    <td style="color:var(--text3);font-size:12px">
                        {{ $r->created_at->format('d M Y, H:i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:var(--text3);padding:40px">
                        Tidak ada komentar ditemukan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($ratings->hasPages())
        <div style="padding:16px;border-top:1px solid var(--border)">
            {{ $ratings->links() }}
        </div>
    @endif
</div>

@endsection