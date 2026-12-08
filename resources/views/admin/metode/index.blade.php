@extends('layouts.admin')
@section('title','Metode Pembayaran')
@section('page-title','Metode Pembayaran 💳')
@section('page-sub','Kelola metode pembayaran yang tersedia')

@section('content')
<div class="flex-between mb-6">
  <div style="font-size:13px;color:var(--text3)">{{ $metodes->count() }} metode terdaftar</div>
  <button class="btn btn-primary" onclick="document.getElementById('modal-tambah').classList.add('open')">＋ Tambah Metode</button>
</div>

<div class="grid-3 mb-6">
  @foreach($metodes as $m)
  <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;backdrop-filter:blur(10px);transition:.3s;{{ $m->status==='nonaktif'?'opacity:.55':'' }}">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px">
      <div style="display:flex;align-items:center;gap:12px">
        <div style="width:48px;height:48px;border-radius:14px;background:{{ $m->kode==='cash'?'rgba(200,131,10,.15)':($m->kode==='qris'?'rgba(45,127,255,.15)':'rgba(124,58,237,.15)') }};display:flex;align-items:center;justify-content:center;font-size:22px">
          {{ $m->icon }}
        </div>
        <div>
          <div style="font-weight:600;font-size:15px">{{ $m->nama_metode }}</div>
          <div style="font-size:11px;color:var(--text3);font-family:monospace">{{ $m->kode }}</div>
        </div>
      </div>
      {{-- Toggle status --}}
      <form method="POST" action="{{ route('admin.metode.toggle', $m->id) }}">
        @csrf
        <label class="toggle" title="Toggle aktif/nonaktif">
          <input type="checkbox" onchange="this.form.submit()" {{ $m->status==='aktif'?'checked':'' }}>
          <span class="slider"></span>
        </label>
      </form>
    </div>

    <div style="font-size:12.5px;color:var(--text3);margin-bottom:14px;line-height:1.5">{{ $m->deskripsi }}</div>

    <div style="background:var(--bg3);border-radius:8px;padding:10px 12px;margin-bottom:14px;font-size:12px">
      <div style="display:flex;justify-content:space-between;margin-bottom:4px">
        <span style="color:var(--text3)">Fee Persen</span>
        <span style="color:var(--amber3)">{{ $m->fee_persen }}%</span>
      </div>
      <div style="display:flex;justify-content:space-between">
        <span style="color:var(--text3)">Fee Tetap</span>
        <span style="color:var(--amber3)">Rp {{ number_format($m->fee_tetap,0,',','.') }}</span>
      </div>
    </div>

    <div style="font-size:12px;color:var(--text3);margin-bottom:14px">
      <strong style="color:var(--text2)">Instruksi:</strong> {{ $m->instruksi }}
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center">
      <span class="badge {{ $m->status==='aktif'?'b-green':'b-red' }}">
        {{ $m->status==='aktif'?'✓ Aktif':'✗ Nonaktif' }}
      </span>
      <div style="display:flex;gap:6px">
        <button class="btn btn-secondary btn-xs" onclick="editMetode({{ $m->id }},'{{ addslashes($m->nama_metode) }}','{{ $m->fee_persen }}','{{ $m->fee_tetap }}','{{ addslashes($m->instruksi) }}','{{ $m->status }}')">✏️</button>
        <form method="POST" action="{{ route('admin.metode.destroy',$m->id) }}" onsubmit="return confirm('Hapus metode ini?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-xs">🗑</button>
        </form>
      </div>
    </div>
  </div>
  @endforeach
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal">
    <div class="modal-title">Tambah Metode Pembayaran
      <button class="modal-close" onclick="document.getElementById('modal-tambah').classList.remove('open')">✕</button></div>
    <form method="POST" action="{{ route('admin.metode.store') }}">
      @csrf
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Nama *</label>
          <input type="text" name="nama_metode" class="form-input" placeholder="cth: Transfer Bank" required></div>
        <div class="form-group"><label class="form-label">Kode *</label>
          <input type="text" name="kode" class="form-input" placeholder="cth: transfer" required></div>
      </div>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Icon (emoji)</label>
          <input type="text" name="icon" class="form-input" placeholder="🏦"></div>
        <div class="form-group"><label class="form-label">Fee Persen (%)</label>
          <input type="number" name="fee_persen" class="form-input" value="0" step="0.1" min="0"></div>
      </div>
      <div class="form-group"><label class="form-label">Fee Tetap (Rp)</label>
        <input type="number" name="fee_tetap" class="form-input" value="0" min="0"></div>
      <div class="form-group"><label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-textarea" rows="2"></textarea></div>
      <div class="form-group"><label class="form-label">Instruksi Penggunaan</label>
        <textarea name="instruksi" class="form-textarea" rows="3" placeholder="Langkah-langkah pembayaran..."></textarea></div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">💾 Simpan</button>
    </form>
  </div>
</div>

{{-- Modal Edit --}}
<div class="modal-overlay" id="modal-edit" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal">
    <div class="modal-title">Edit Metode <button class="modal-close" onclick="document.getElementById('modal-edit').classList.remove('open')">✕</button></div>
    <form method="POST" id="form-edit-metode">
      @csrf @method('PUT')
      <div class="form-group"><label class="form-label">Nama</label>
        <input type="text" name="nama_metode" id="e-nama" class="form-input" required></div>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Fee Persen (%)</label>
          <input type="number" name="fee_persen" id="e-feep" class="form-input" step="0.1" min="0"></div>
        <div class="form-group"><label class="form-label">Fee Tetap (Rp)</label>
          <input type="number" name="fee_tetap" id="e-feet" class="form-input" min="0"></div>
      </div>
      <div class="form-group"><label class="form-label">Instruksi</label>
        <textarea name="instruksi" id="e-instr" class="form-textarea" rows="3"></textarea></div>
      <div class="form-group"><label class="form-label">Status</label>
        <select name="status" id="e-status" class="form-select">
          <option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option>
        </select></div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">✅ Update</button>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
function editMetode(id,nama,feep,feet,instr,status){
  document.getElementById('e-nama').value=nama;
  document.getElementById('e-feep').value=feep;
  document.getElementById('e-feet').value=feet;
  document.getElementById('e-instr').value=instr;
  document.getElementById('e-status').value=status;
  document.getElementById('form-edit-metode').action=`/admin/metode/${id}`;
  document.getElementById('modal-edit').classList.add('open');
}
</script>
@endsection