@extends('aquadmin.layout')

@section('title', 'Berita Riset — Aquadmin')
@section('page_title', 'Kelola Berita Riset')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Pengaturan Seksi Berita di Beranda</h2>
  </div>
  <form method="POST" action="{{ route('aquadmin.berita.settings') }}">
    @csrf
    @method('PUT')
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="label_bagian" class="aq-label">Label Bagian</label>
        <input id="label_bagian" name="label_bagian" type="text" class="aq-input" required value="{{ old('label_bagian', $settings->label_bagian ?? 'INFORMASI & KEBIJAKAN RISET') }}">
      </div>
      <div class="aq-field">
        <label for="judul_bagian" class="aq-label">Judul Bagian</label>
        <input id="judul_bagian" name="judul_bagian" type="text" class="aq-input" required value="{{ old('judul_bagian', $settings->judul_bagian ?? 'BERITA TERKINI') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="subjudul_bagian" class="aq-label">Subjudul Bagian</label>
        <input id="subjudul_bagian" name="subjudul_bagian" type="text" class="aq-input" value="{{ old('subjudul_bagian', $settings->subjudul_bagian ?? '') }}">
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-outline aq-btn-sm">Simpan Pengaturan Seksi</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <form method="GET" action="{{ route('aquadmin.berita.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; flex:1; max-width:460px;">
      <input type="text" name="search" value="{{ $search }}" class="aq-input" placeholder="Cari judul berita..." style="flex:1; min-width:180px;">
      <button type="submit" class="aq-btn aq-btn-outline">Cari</button>
    </form>
    <a href="{{ route('aquadmin.berita.create') }}" class="aq-btn aq-btn-primary">+ Tambah Berita</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>Judul</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          @php $url = $media->resolveUrl($row->foto, 'foto'); @endphp
          <tr>
            <td>#{{ $row->id_artikel }}</td>
            <td>
              @if($url)
                <img src="{{ $url }}" alt="{{ strip_tags($row->judul) }}" class="aq-thumb">
              @else
                <span style="color:var(--aq-muted); font-size:12px;">-</span>
              @endif
            </td>
            <td><strong>{{ strip_tags($row->judul) }}</strong></td>
            <td style="white-space:nowrap;">{{ $row->tanggal }}</td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('news.show', $row->id_artikel) }}" target="_blank" rel="noopener noreferrer" class="aq-btn aq-btn-outline aq-btn-sm">Lihat</a>
                <a href="{{ route('aquadmin.berita.edit', $row->id_artikel) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.berita.destroy', $row->id_artikel) }}" onsubmit="return confirm('Hapus berita ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5">Belum ada berita.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="aq-pagination">
    <div>Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} berita</div>
    <div>{{ $items->links() }}</div>
  </div>
</section>
@endsection
