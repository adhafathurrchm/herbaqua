@extends('aquadmin.layout')

@section('title', 'User Account — Aquadmin')
@section('page_title', 'Kelola Akun Admin')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Tambah Akun Admin Baru</h2>
  </div>
  <form method="POST" action="{{ route('aquadmin.accounts.store') }}">
    @csrf
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="new_user" class="aq-label">Username</label>
        <input id="new_user" name="user" type="text" class="aq-input" required value="{{ old('user') }}" autocomplete="off">
      </div>
      <div class="aq-field">
        <label for="new_password" class="aq-label">Password (minimal 8 karakter)</label>
        <input id="new_password" name="password" type="password" class="aq-input" required minlength="8" autocomplete="new-password">
      </div>
      <div class="aq-field">
        <label for="new_password_confirmation" class="aq-label">Konfirmasi Password</label>
        <input id="new_password_confirmation" name="password_confirmation" type="password" class="aq-input" required minlength="8" autocomplete="new-password">
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-accent">+ Buat Akun Admin</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Daftar Akun Admin ({{ $users->count() }})</h2>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>Username</th>
          <th>Ganti Password</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          <tr>
            <td>
              <strong>{{ $u->user }}</strong>
              @if($u->user === $currentUser)
                <span class="aq-pill aq-pill-on" style="margin-left:6px;">Sedang Aktif</span>
              @endif
            </td>
            <td>
              <form method="POST" action="{{ route('aquadmin.accounts.password', $u->user) }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                @csrf
                @method('PUT')
                <input type="password" name="password" class="aq-input" placeholder="Password baru (min 8)" required minlength="8" autocomplete="new-password" style="min-width:170px; flex:1;">
                <input type="password" name="password_confirmation" class="aq-input" placeholder="Konfirmasi password" required minlength="8" autocomplete="new-password" style="min-width:170px; flex:1;">
                <button type="submit" class="aq-btn aq-btn-primary aq-btn-sm">Update Password</button>
              </form>
            </td>
            <td>
              @if($u->user !== $currentUser && $users->count() > 1)
                <form method="POST" action="{{ route('aquadmin.accounts.destroy', $u->user) }}" onsubmit="return confirm('Hapus akun admin {{ $u->user }}?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              @else
                <span style="font-size:12px; color:var(--aq-muted);">Tidak dapat dihapus</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>
@endsection
