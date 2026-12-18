@extends('aquadmin.layout')

@section('title', 'Tanaman Dunia — Aquadmin')
@section('page_title', 'Data Tanaman Dunia')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <form method="GET" action="{{ route('aquadmin.dunia.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; flex:1; max-width:460px;">
      <input type="text" name="search" value="{{ $search }}" class="aq-input" placeholder="Cari common name, family, genus, species..." style="flex:1; min-width:180px;">
      <button type="submit" class="aq-btn aq-btn-outline">Cari</button>
    </form>
    <a href="{{ route('aquadmin.dunia.create') }}" class="aq-btn aq-btn-primary">+ Tambah Tanaman</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>Common Name</th>
          <th>Family</th>
          <th>Genus / Species</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          @php $url = $media->resolveUrl($row->foto, 'foto'); @endphp
          <tr>
            <td>#{{ $row->id_dunia }}</td>
            <td>
              @if($url)
                <img src="{{ $url }}" alt="{{ $row->commoname }}" class="aq-thumb">
              @else
                <span style="color:var(--aq-muted); font-size:12px;">-</span>
              @endif
            </td>
            <td><strong>{{ $row->commoname }}</strong></td>
            <td>{{ $row->family }}</td>
            <td><em>{{ trim($row->genus . ' ' . $row->species) }}</em></td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('aquadmin.dunia.edit', $row->id_dunia) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.dunia.destroy', $row->id_dunia) }}" onsubmit="return confirm('Hapus data ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6">Belum ada data tanaman Dunia.</td></tr>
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
