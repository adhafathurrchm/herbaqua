@extends('aquadmin.layout')

@section('title', 'Blog & Cerita — Aquadmin')
@section('page_title', 'Kelola Blog & Cerita')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Pengaturan Seksi Blog di Beranda</h2>
  </div>
  <form method="POST" action="{{ route('aquadmin.blog.settings') }}">
    @csrf
    @method('PUT')
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="label_bagian" class="aq-label">Label Bagian</label>
        <input id="label_bagian" name="label_bagian" type="text" class="aq-input" required value="{{ old('label_bagian', $settings->label_bagian ?? 'JURNAL LAPANGAN & CERITA') }}">
      </div>
      <div class="aq-field">
        <label for="judul_bagian" class="aq-label">Judul Bagian</label>
        <input id="judul_bagian" name="judul_bagian" type="text" class="aq-input" required value="{{ old('judul_bagian', $settings->judul_bagian ?? 'Blog & Cerita Herbaquatic') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="subjudul_bagian" class="aq-label">Subjudul Bagian</label>
        <input id="subjudul_bagian" name="subjudul_bagian" type="text" class="aq-input" value="{{ old('subjudul_bagian', $settings->subjudul_bagian ?? '') }}">
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-outline aq-btn-sm">Simpan Pengaturan Blog</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <form method="GET" action="{{ route('aquadmin.blog.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; flex:1; max-width:460px;">
      <input type="text" name="search" value="{{ $search }}" class="aq-input" placeholder="Cari judul, penulis, kategori..." style="flex:1; min-width:180px;">
      <button type="submit" class="aq-btn aq-btn-outline">Cari</button>
    </form>
    <a href="{{ route('aquadmin.blog.create') }}" class="aq-btn aq-btn-primary">+ Tulis Cerita Blog</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Gambar</th>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Penulis</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          @php $url = $media->resolveUrl($row->gambar, 'foto'); @endphp
          <tr>
            <td>#{{ $row->id_blog }}</td>
            <td>
              @if($url)
                <img src="{{ $url }}" alt="{{ $row->judul }}" class="aq-thumb">
              @else
                <span style="color:var(--aq-muted); font-size:12px;">-</span>
              @endif
            </td>
            <td><strong>{{ $row->judul }}</strong></td>
            <td>{{ $row->kategori }}</td>
            <td>{{ $row->penulis }}</td>
            <td style="white-space:nowrap;">{{ $row->tanggal }}</td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('blog.show', $row->id_blog) }}" target="_blank" rel="noopener noreferrer" class="aq-btn aq-btn-outline aq-btn-sm">Lihat</a>
                <a href="{{ route('aquadmin.blog.edit', $row->id_blog) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.blog.destroy', $row->id_blog) }}" onsubmit="return confirm('Hapus artikel blog ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7">Belum ada artikel blog.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="aq-pagination">
    <div>Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} cerita</div>
    <div>{{ $items->links() }}</div>
  </div>
</section>
@endsection
