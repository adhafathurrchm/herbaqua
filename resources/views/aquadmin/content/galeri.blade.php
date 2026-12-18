@extends('aquadmin.layout')

@section('title', 'Galeri Video — Aquadmin')
@section('page_title', 'Kelola Galeri Video')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Pengaturan Seksi Galeri di Beranda</h2>
  </div>
  <form method="POST" action="{{ route('aquadmin.galeri.settings') }}">
    @csrf
    @method('PUT')
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="label_bagian" class="aq-label">Label Bagian</label>
        <input id="label_bagian" name="label_bagian" type="text" class="aq-input" required value="{{ old('label_bagian', $settings->label_bagian ?? 'MULTIMEDIA & DOKUMENTASI') }}">
      </div>
      <div class="aq-field">
        <label for="judul_bagian" class="aq-label">Judul Bagian</label>
        <input id="judul_bagian" name="judul_bagian" type="text" class="aq-input" required value="{{ old('judul_bagian', $settings->judul_bagian ?? 'Galeri Video Riset') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="subjudul_bagian" class="aq-label">Subjudul Bagian</label>
        <input id="subjudul_bagian" name="subjudul_bagian" type="text" class="aq-input" value="{{ old('subjudul_bagian', $settings->subjudul_bagian ?? '') }}">
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-outline aq-btn-sm">Simpan Pengaturan Galeri</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Daftar Video ({{ $items->total() }})</h2>
    <a href="{{ route('aquadmin.galeri.create') }}" class="aq-btn aq-btn-primary">+ Tambah Video</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Judul</th>
          <th>Tipe</th>
          <th>Sumber Video</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          <tr>
            <td>#{{ $row->id_galeri }}</td>
            <td><strong>{{ $row->judul }}</strong></td>
            <td><span class="aq-pill aq-pill-on">{{ strtoupper($row->tipe ?: 'youtube') }}</span></td>
            <td style="max-width:320px; overflow-wrap:anywhere;">{{ $row->video }}</td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('aquadmin.galeri.edit', $row->id_galeri) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.galeri.destroy', $row->id_galeri) }}" onsubmit="return confirm('Hapus video ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5">Belum ada video galeri.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="aq-pagination">
    <div>Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} video</div>
    <div>{{ $items->links() }}</div>
  </div>
</section>
@endsection
