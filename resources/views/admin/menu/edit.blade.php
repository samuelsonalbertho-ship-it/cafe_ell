@extends('layouts.admin')
@section('title','Edit Menu')
@section('page-title','Edit Menu')
@section('page-sub','Perbarui informasi menu: {{ $menu->nama_menu }}')

@section('content')
<div style="max-width:700px;margin:0 auto">
  <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary btn-sm mb-4">← Kembali</a>

  <div class="table-card" style="padding:28px">
    <form method="POST" action="{{ route('admin.menu.update', $menu->id) }}" enctype="multipart/form-data">
      @csrf @method('PUT')

      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Nama Menu *</label>
          <input type="text" name="nama_menu" class="form-input" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
          @error('nama_menu')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Kategori *</label>
          <select name="kategori" class="form-select" required>
            @foreach($kategoris as $k)
              <option value="{{ $k }}" {{ old('kategori', $menu->kategori) == $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Harga (Rp) *</label>
          <input type="number" name="harga" class="form-input" value="{{ old('harga', $menu->harga) }}" min="0" required>
        </div>
        <div class="form-group">
          <label class="form-label">Stok *</label>
          <input type="number" name="stok" class="form-input" value="{{ old('stok', $menu->stok) }}" min="0" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-textarea">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Foto Menu</label>
        @if($menu->gambar)
        <div style="margin-bottom:10px">
          <img src="{{ str_starts_with($menu->gambar,'http') ? $menu->gambar : asset('storage/'.$menu->gambar) }}"
               alt="{{ $menu->nama_menu }}" id="preview"
               style="height:160px;border-radius:10px;object-fit:cover;border:1px solid var(--border)">
        </div>
        @endif
        <div id="drop-area" style="border:2px dashed var(--border2);border-radius:var(--radius2);padding:24px;text-align:center;cursor:pointer;background:var(--bg3)" onclick="document.getElementById('gambar-input').click()">
          <div style="font-size:13px;color:var(--text2)">📸 Ganti foto (opsional)</div>
          <div style="font-size:11px;color:var(--text3);margin-top:4px">JPG, PNG, WEBP — maks 3MB</div>
        </div>
        <input type="file" id="gambar-input" name="gambar" accept="image/*" style="display:none" onchange="previewImg(this)">
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <div class="toggle-wrap">
          <label class="toggle">
            <input type="checkbox" name="tersedia" value="1" {{ old('tersedia', $menu->tersedia) ? 'checked' : '' }}>
            <span class="slider"></span>
          </label>
          <span style="font-size:13px;color:var(--text2)">Menu tersedia untuk dipesan</span>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end">
        <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">✅ Update Menu</button>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
function previewImg(input) {
  if (input.files && input.files[0]) {
    const r = new FileReader();
    r.onload = e => { let p=document.getElementById('preview'); if(p){p.src=e.target.result;}else{let img=document.createElement('img');img.id='preview';img.src=e.target.result;img.style='height:160px;border-radius:10px;object-fit:cover;margin-bottom:10px;display:block';document.getElementById('drop-area').before(img);} };
    r.readAsDataURL(input.files[0]);
  }
}
</script>
@endsection