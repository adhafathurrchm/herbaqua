@extends('aquadmin.layout')

@section('title', 'Tanaman Sulawesi — Aquadmin')
@section('page_title', 'Data Tanaman Sulawesi')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <form method="GET" action="{{ route('aquadmin.sulawesi.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; flex:1; max-width:460px;">
      <input type="text" name="search" value="{{ $search }}" class="aq-input" placeholder="Cari jenis, suku, atau no. koleksi..." style="flex:1; min-width:180px;">
      <button type="submit" class="aq-btn aq-btn-outline">Cari</button>
    </form>
    <a href="{{ route('aquadmin.sulawesi.create') }}" class="aq-btn aq-btn-primary">+ Tambah Tanaman</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>No. Koleksi</th>
          <th>Jenis</th>
          <th>Suku</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          @php $url = $media->resolveUrl($row->foto_sulawesi, 'foto'); @endphp
          <tr>
            <td>#{{ $row->id_sulawesi }}</td>
            <td>
              @if($url)
                <img src="{{ $url }}" alt="{{ $row->jenis }}" class="aq-thumb">
              @else
                <span style="color:var(--aq-muted); font-size:12px;">-</span>
              @endif
            </td>
            <td>{{ $row->no_kol ?: '-' }}</td>
            <td><strong>{{ $row->jenis }}</strong></td>
            <td>{{ $row->suku }}</td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('aquadmin.sulawesi.edit', $row->id_sulawesi) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.sulawesi.destroy', $row->id_sulawesi) }}" onsubmit="return confirm('Hapus data ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6">Belum ada data tanaman Sulawesi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="aq-pagination">
    <div>Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} data</div>
    <div>{{ $items->links() }}</div>
  </div>
</section>
@endsection
