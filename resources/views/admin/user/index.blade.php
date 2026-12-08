@extends('layouts.admin')
@section('title','Kelola User')
@section('page-title','Kelola User 👥')
@section('page-sub','Manajemen semua pengguna sistem Brewora')

@section('content')
<div class="flex-between mb-6">
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    @foreach([''  =>'Semua',
              'admin'    =>'Admin',
              'kasir'    =>'Kasir',
              'dapur'    =>'Dapur',
              'pelanggan'=>'Pelanggan'] as $val=>$label)
      <a href="{{ route('admin.user.index', array_merge(request()->query(),['role'=>$val])) }}"
         class="btn {{ request('role')===$val ? 'btn-primary' : 'btn-secondary' }} btn-sm">
        {{ match($val) { 'admin'=>'👑', 'kasir'=>'👨‍💼', 'dapur'=>'🍳', 'pelanggan'=>'👤', default=>'' } }}
        {{ $label }}
      </a>
    @endforeach
  </div>
  <button class="btn btn-primary" onclick="document.getElementById('modal-tambah').classList.add('open')">
    ＋ Tambah User
  </button>
</div>

{{-- SEARCH --}}
<form method="GET" action="{{ route('admin.user.index') }}" style="margin-bottom:16px;display:flex;gap:10px">
  <input type="hidden" name="role" value="{{ request('role') }}">
  <input type="text" name="search" value="{{ request('search') }}" class="form-input"
         placeholder="🔍  Cari nama atau email..." style="max-width:320px">
  <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
  @if(request('search'))
    <a href="{{ route('admin.user.index', ['role'=>request('role')]) }}" class="btn btn-secondary btn-sm">✕ Reset</a>
  @endif
</form>

<div class="table-card">
  <table>
    <thead>
      <tr>
        <th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    @forelse($users as $i => $u)
      <tr>
        <td style="color:var(--text3)">{{ $users->firstItem() + $i }}</td>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            @php
              $avatarGrad = match($u->role) {
                'admin'     => 'linear-gradient(135deg,#c8830a,#ffc845)',
                'kasir'     => 'linear-gradient(135deg,#1fa86e,#4ade80)',
                'dapur'     => 'linear-gradient(135deg,#ea580c,#fb923c)',
                default     => 'linear-gradient(135deg,#2d7fff,#60a5fa)',
              };
            @endphp
            <div style="width:34px;height:34px;border-radius:50%;background:{{ $avatarGrad }};
                        display:flex;align-items:center;justify-content:center;
                        font-weight:700;font-size:13px;color:#000;flex-shrink:0">
              {{ strtoupper(substr($u->name,0,1)) }}
            </div>
            <div>
              <div style="font-weight:500;font-size:13.5px">{{ $u->name }}</div>
              <div style="font-size:11px;color:var(--text3)">ID #{{ $u->id }}</div>
            </div>
          </div>
        </td>
        <td style="color:var(--text3)">{{ $u->email }}</td>
        <td>
          @php
            $badgeClass = match($u->role) {
              'admin'     => 'b-amber',
              'kasir'     => 'b-green',
              'dapur'     => 'b-red',
              default     => 'b-blue',
            };
            $roleIcon = match($u->role) {
              'admin'     => '👑',
              'kasir'     => '👨‍💼',
              'dapur'     => '🍳',
              default     => '👤',
            };
          @endphp
          <span class="badge {{ $badgeClass }}">{{ $roleIcon }} {{ ucfirst($u->role) }}</span>
        </td>
        <td style="color:var(--text3);font-size:12px">{{ $u->created_at->format('d M Y') }}</td>
        <td>
          <div style="display:flex;gap:6px">
            <button class="btn btn-secondary btn-xs"
                    onclick="editUser({{ $u->id }},'{{ addslashes($u->name) }}','{{ $u->email }}','{{ $u->role }}')">
              ✏️
            </button>
            @if($u->id !== auth()->id())
            <form method="POST" action="{{ route('admin.user.destroy',$u->id) }}"
                  onsubmit="return confirm('Hapus user {{ $u->name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-xs">🗑</button>
            </form>
            @endif
          </div>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" style="text-align:center;color:var(--text3);padding:40px">Tidak ada user ditemukan</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $users->links() }}

{{-- ── MODAL TAMBAH ── --}}
<div class="modal-overlay" id="modal-tambah" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal">
    <div class="modal-title">
      Tambah User Baru
      <button class="modal-close" onclick="document.getElementById('modal-tambah').classList.remove('open')">✕</button>
    </div>
    <form method="POST" action="{{ route('admin.user.store') }}">
      @csrf
      <div class="form-group"><label class="form-label">Nama Lengkap *</label>
        <input type="text" name="name" class="form-input" placeholder="Nama lengkap..." required></div>
      <div class="form-group"><label class="form-label">Email *</label>
        <input type="email" name="email" class="form-input" placeholder="email@brewora.com" required></div>
      <div class="form-group"><label class="form-label">Role *</label>
        <select name="role" class="form-select" required>
          <option value="pelanggan">👤 Pelanggan</option>
          <option value="kasir">👨‍💼 Kasir</option>
          <option value="dapur">🍳 Dapur</option>
          <option value="admin">👑 Admin</option>
        </select>
      </div>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Password *</label>
          <input type="password" name="password" class="form-input" placeholder="Min. 6 karakter" required></div>
        <div class="form-group"><label class="form-label">Konfirmasi Password *</label>
          <input type="password" name="password_confirmation" class="form-input" required></div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">
        💾 Simpan User
      </button>
    </form>
  </div>
</div>

{{-- ── MODAL EDIT ── --}}
<div class="modal-overlay" id="modal-edit" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal">
    <div class="modal-title">
      Edit User
      <button class="modal-close" onclick="document.getElementById('modal-edit').classList.remove('open')">✕</button>
    </div>
    <form method="POST" id="form-edit">
      @csrf @method('PUT')
      <div class="form-group"><label class="form-label">Nama *</label>
        <input type="text" name="name" id="edit-name" class="form-input" required></div>
      <div class="form-group"><label class="form-label">Email *</label>
        <input type="email" name="email" id="edit-email" class="form-input" required></div>
      <div class="form-group"><label class="form-label">Role *</label>
        <select name="role" id="edit-role" class="form-select">
          <option value="pelanggan">👤 Pelanggan</option>
          <option value="kasir">👨‍💼 Kasir</option>
          <option value="dapur">🍳 Dapur</option>
          <option value="admin">👑 Admin</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Password Baru <small style="color:var(--text3)">(kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" class="form-input" placeholder="Isi jika ingin ganti password"></div>
      <div class="form-group"><label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-input"></div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">
        ✅ Update User
      </button>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
function editUser(id, name, email, role) {
  document.getElementById('edit-name').value  = name;
  document.getElementById('edit-email').value = email;
  document.getElementById('edit-role').value  = role;
  document.getElementById('form-edit').action = `/cafe_ell/public/admin/user/${id}`;
  document.getElementById('modal-edit').classList.add('open');
}
</script>
@endsection