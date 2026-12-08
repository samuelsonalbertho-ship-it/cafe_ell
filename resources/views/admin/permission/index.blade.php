@extends('layouts.admin')
@section('title','Kelola Akses')
@section('page-title','Kelola Akses 🔐')
@section('page-sub','Atur izin akses fitur untuk setiap role pengguna')

@section('content')

{{-- INFO BANNER --}}
<div style="background:rgba(200,131,10,.08);border:1px solid rgba(200,131,10,.2);border-radius:var(--radius2);padding:14px 18px;margin-bottom:24px;display:flex;gap:10px;align-items:center">
  <span style="font-size:18px">💡</span>
  <div style="font-size:13px;color:var(--text2)">
    Toggle <strong>ON/OFF</strong> untuk mengaktifkan atau menonaktifkan akses fitur. Perubahan <strong style="color:var(--amber3)">langsung tersimpan otomatis</strong>.
    Admin selalu memiliki akses penuh dan tidak dapat diubah.
  </div>
</div>


{{-- 3-COLUMN GRID --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">

  @php
    $roleConfig = [
      'kasir'     => ['icon'=>'👨‍💼','color'=>'#4ade80','bg'=>'rgba(74,222,128,.1)','border'=>'rgba(74,222,128,.25)'],
      'pelanggan' => ['icon'=>'👤', 'color'=>'#60a5fa','bg'=>'rgba(96,165,250,.1)','border'=>'rgba(96,165,250,.25)'],
      'dapur'     => ['icon'=>'🍳','color'=>'#fb923c','bg'=>'rgba(251,146,60,.1)','border'=>'rgba(251,146,60,.25)'],
    ];
  @endphp

  @foreach($roles as $role)
  @php $cfg = $roleConfig[$role]; @endphp
  <div class="table-card" style="border-top:3px solid {{ $cfg['color'] }}">

    {{-- ROLE HEADER --}}
    <div class="table-head" style="padding:16px 20px;border-bottom:1px solid var(--border)">
      <div style="display:flex;align-items:center;gap:12px;justify-content:space-between">
        <div style="display:flex;align-items:center;gap:10px">
          <div style="width:38px;height:38px;border-radius:10px;background:{{ $cfg['bg'] }};border:1px solid {{ $cfg['border'] }};display:flex;align-items:center;justify-content:center;font-size:18px">
            {{ $cfg['icon'] }}
          </div>
          <div>
            <div class="table-title" style="color:{{ $cfg['color'] }}">Role: {{ ucfirst($role) }}</div>
            <div style="font-size:11px;color:var(--text3)" id="count-{{ $role }}">
              {{ count($active[$role] ?? []) }} izin aktif
            </div>
          </div>
        </div>
        {{-- ALL ON/OFF --}}
        <div style="display:flex;gap:6px">
          <button onclick="setAll('{{ $role }}',true)"
                  style="padding:4px 10px;font-size:11px;border-radius:6px;cursor:pointer;
                  border:1px solid rgba(74,222,128,.3);background:rgba(74,222,128,.08);
                  color:#4ade80;font-family:inherit">All ON</button>
          <button onclick="setAll('{{ $role }}',false)"
                  style="padding:4px 10px;font-size:11px;border-radius:6px;cursor:pointer;
                  border:1px solid rgba(217,64,80,.3);background:rgba(217,64,80,.08);
                  color:#f87171;font-family:inherit">All OFF</button>
        </div>
      </div>
    </div>

    {{-- PERMISSIONS --}}
    <div style="padding:16px 20px">
      @if($permsByRole[$role]->isEmpty())
        <div style="text-align:center;padding:30px;color:var(--text3);font-size:13px">
          Belum ada permission dikonfigurasi
        </div>
      @else
        @foreach($permsByRole[$role] as $grup => $perms)
        <div style="margin-bottom:18px">
          <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;
                      color:var(--text3);margin-bottom:10px;font-weight:600;
                      padding-bottom:6px;border-bottom:1px solid var(--border)">
            {{ $grup }}
          </div>
          @foreach($perms as $perm)
          <div style="display:flex;justify-content:space-between;align-items:center;
                      padding:9px 0;border-bottom:1px solid rgba(255,255,255,.03)">
            <div>
              <div style="font-size:13px;color:var(--text);font-weight:500">{{ $perm->label }}</div>
              <div style="font-size:10.5px;color:var(--text3);margin-top:2px">{{ $perm->name }}</div>
            </div>
            <label class="toggle" style="flex-shrink:0;margin-left:12px">
              <input type="checkbox"
                     class="perm-toggle"
                     data-role="{{ $role }}"
                     data-perm-id="{{ $perm->id }}"
                     data-label="{{ $perm->label }}"
                     {{ in_array($perm->id, $active[$role] ?? []) ? 'checked' : '' }}>
              <span class="slider"></span>
            </label>
          </div>
          @endforeach
        </div>
        @endforeach
      @endif
    </div>

  </div>
  @endforeach

</div>
@endsection

@section('scripts')
<style>
@keyframes fadeIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
</style>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const TOGGLE_URL = '{{ route("admin.permission.toggle") }}';

// Update the active count badge
function updateCount(role) {
  const checked = document.querySelectorAll(`.perm-toggle[data-role="${role}"]:checked`).length;
  const el = document.getElementById('count-' + role);
  if (el) el.textContent = checked + ' izin aktif';
}

// Single toggle
document.querySelectorAll('.perm-toggle').forEach(toggle => {
  toggle.addEventListener('change', async function() {
    const role   = this.dataset.role;
    const permId = this.dataset.permId;
    const label  = this.dataset.label;
    const self   = this;
    const originalChecked = !this.checked;

    try {
      const res = await fetch(TOGGLE_URL, {
        method: 'POST',
        headers: { 'Content-Type':'application/json','X-CSRF-TOKEN':CSRF },
        body: JSON.stringify({ role, permission_id: permId }),
      });
      const data = await res.json();

      if (data.success) {
        updateCount(role);
        showToast(data.message, 'success');
      } else {
        self.checked = originalChecked; // revert
        showToast(data.message || 'Gagal menyimpan', 'error');
      }
    } catch(e) {
      self.checked = originalChecked;
      showToast('Gagal memperbarui akses', 'error');
    }
  });
});

// Set ALL toggles for a role
async function setAll(role, enable) {
  const toggles = document.querySelectorAll(`.perm-toggle[data-role="${role}"]`);
  let changed = 0;
  for (const t of toggles) {
    if (t.checked !== enable) {
      t.checked = enable;
      changed++;
      await fetch(TOGGLE_URL, {
        method: 'POST',
        headers: { 'Content-Type':'application/json','X-CSRF-TOKEN':CSRF },
        body: JSON.stringify({ role, permission_id: t.dataset.permId }),
      });
    }
  }
  updateCount(role);
  if (changed > 0) {
    showToast(enable ? `✅ Semua akses ${role} diaktifkan` : `🚫 Semua akses ${role} dinonaktifkan`, 'success');
  }
}
</script>
@endsection