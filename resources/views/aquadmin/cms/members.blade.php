@extends('aquadmin.layout')

@section('title', 'Member & Dewan Pakar — Aquadmin')
@section('page_title', 'Kelola Member & Dewan Pakar')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Tambah Member Baru</h2>
  </div>
  <form method="POST" action="{{ route('aquadmin.cms.members.store') }}">
    @csrf
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="nomor_urut" class="aq-label">Nomor Urut</label>
        <input id="nomor_urut" name="nomor_urut" type="number" min="1" class="aq-input" required value="{{ old('nomor_urut', ($members->max('nomor_urut') ?? 0) + 1) }}">
      </div>
      <div class="aq-field">
        <label for="nama" class="aq-label">Nama Lengkap</label>
        <input id="nama" name="nama" type="text" class="aq-input" required value="{{ old('nama') }}">
      </div>
      <div class="aq-field">
        <label for="afiliasi" class="aq-label">Afiliasi / Institusi</label>
        <input id="afiliasi" name="afiliasi" type="text" class="aq-input" required value="{{ old('afiliasi') }}">
      </div>
      <div class="aq-field">
        <label for="keahlian" class="aq-label">Bidang Keahlian</label>
        <input id="keahlian" name="keahlian" type="text" class="aq-input" required value="{{ old('keahlian') }}">
      </div>
      <div class="aq-field">
        <label for="badge" class="aq-label">Badge (opsional)</label>
        <input id="badge" name="badge" type="text" class="aq-input" value="{{ old('badge') }}" placeholder="Founder / Peneliti">
      </div>
      <div class="aq-field">
        <label for="badge_style" class="aq-label">Gaya Badge &amp; Lebar Kartu</label>
        <div style="display:flex; gap:8px;">
          <select id="badge_style" name="badge_style" class="aq-select">
            <option value="default">Default</option>
            <option value="terracotta">Terracotta</option>
            <option value="forest">Forest</option>
          </select>
          <select name="col_span" class="aq-select" aria-label="Lebar kolom">
            <option value="1">1 Kolom</option>
            <option value="2">2 Kolom</option>
          </select>
        </div>
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-accent">Tambah Member</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Daftar Member ({{ $members->count() }})</h2>
  </div>
  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>Urut</th>
          <th>Detail &amp; Edit</th>
          <th>Hapus</th>
        </tr>
      </thead>
      <tbody>
        @forelse($members as $m)
          <tr>
            <td>#{{ $m->nomor_urut }}</td>
            <td>
              <form method="POST" action="{{ route('aquadmin.cms.members.update', $m->id_member) }}">
                @csrf
                @method('PUT')
                <div class="aq-form-grid" style="gap:8px;">
                  <input type="number" name="nomor_urut" min="1" class="aq-input" value="{{ $m->nomor_urut }}" required aria-label="Nomor urut">
                  <input type="text" name="nama" class="aq-input" value="{{ $m->nama }}" required aria-label="Nama">
                  <input type="text" name="afiliasi" class="aq-input" value="{{ $m->afiliasi }}" required aria-label="Afiliasi">
                  <input type="text" name="keahlian" class="aq-input" value="{{ $m->keahlian }}" required aria-label="Keahlian">
                  <input type="text" name="badge" class="aq-input" value="{{ $m->badge }}" placeholder="Badge" aria-label="Badge">
                  <div style="display:flex; gap:8px;">
                    <select name="badge_style" class="aq-select" aria-label="Gaya badge">
                      <option value="default" {{ $m->badge_style === 'default' ? 'selected' : '' }}>Default</option>
                      <option value="terracotta" {{ $m->badge_style === 'terracotta' ? 'selected' : '' }}>Terracotta</option>
                      <option value="forest" {{ $m->badge_style === 'forest' ? 'selected' : '' }}>Forest</option>
                    </select>
                    <select name="col_span" class="aq-select" aria-label="Lebar kolom">
                      <option value="1" {{ (int)$m->col_span === 1 ? 'selected' : '' }}>1 Kolom</option>
                      <option value="2" {{ (int)$m->col_span === 2 ? 'selected' : '' }}>2 Kolom</option>
                    </select>
                  </div>
                </div>
                <button type="submit" class="aq-btn aq-btn-primary aq-btn-sm" style="margin-top:8px;">Simpan Perubahan</button>
              </form>
            </td>
            <td>
              <form method="POST" action="{{ route('aquadmin.cms.members.destroy', $m->id_member) }}" onsubmit="return confirm('Hapus member ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3">Belum ada data member.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
