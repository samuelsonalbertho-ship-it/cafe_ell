@extends('layouts.admin')
@section('title','Tambah Menu')
@section('page-title','Tambah Menu Baru')
@section('page-sub','Tambahkan item menu baru ke Brewora Coffee')

@section('content')
<div style="max-width:700px;margin:0 auto">
  <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary btn-sm mb-4">← Kembali</a>

  <div class="table-card" style="padding:28px">
    <form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Nama Menu *</label>
          <input type="text" name="nama_menu" class="form-input" placeholder="cth: Caramel Latte" value="{{ old('nama_menu') }}" required>
          @error('nama_menu')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Kategori *</label>
          <select name="kategori" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoris as $k)
              <option value="{{ $k }}" {{ old('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
          </select>
          @error('kategori')<div class="form-error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Harga (Rp) *</label>
          <input type="number" name="harga" class="form-input" placeholder="35000" value="{{ old('harga') }}" min="0" required>
          @error('harga')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Stok *</label>
          <input type="number" name="stok" class="form-input" placeholder="50" value="{{ old('stok', 50) }}" min="0" required>
          @error('stok')<div class="form-error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-textarea" placeholder="Deskripsi singkat menu ini...">{{ old('deskripsi') }}</textarea>
        @error('deskripsi')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Foto Menu</label>
        <div id="drop-area" style="border:2px dashed var(--border2);border-radius:var(--radius2);padding:32px;text-align:center;cursor:pointer;transition:.2s;background:var(--bg3)" onclick="document.getElementById('gambar-input').click()">
          <img id="preview" src="" alt="" style="display:none;max-height:180px;border-radius:10px;margin:0 auto 12px">
          <div id="drop-text">
            <div style="font-size:32px;margin-bottom:8px">📸</div>
            <div style="font-size:13px;color:var(--text2)">Klik untuk upload foto</div>
            <div style="font-size:11px;color:var(--text3);margin-top:4px">JPG, PNG, WEBP — maks 3MB</div>
          </div>
        </div>
        <input type="file" id="gambar-input" name="gambar" accept="image/*" style="display:none" onchange="previewImg(this)">
        @error('gambar')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <div class="toggle-wrap">
          <label class="toggle">
            <input type="checkbox" name="tersedia" value="1" {{ old('tersedia', true) ? 'checked' : '' }}>
            <span class="slider"></span>
          </label>
          <span style="font-size:13px;color:var(--text2)">Menu tersedia untuk dipesan</span>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px">
        <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">💾 Simpan Menu</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
function previewImg(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('preview').src = e.target.result;
      document.getElementById('preview').style.display = 'block';
      document.getElementById('drop-text').style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
const dropArea = document.getElementById('drop-area');
['dragenter','dragover'].forEach(e => dropArea.addEventListener(e, ev => { ev.preventDefault(); dropArea.style.borderColor='var(--amber)'; }));
['dragleave','drop'].forEach(e => dropArea.addEventListener(e, ev => { ev.preventDefault(); dropArea.style.borderColor='var(--border2)'; }));
dropArea.addEventListener('drop', ev => {
  const file = ev.dataTransfer.files[0];
  if (file) { document.getElementById('gambar-input').files = ev.dataTransfer.files; previewImg(document.getElementById('gambar-input')); }
});
</script>
@endsection