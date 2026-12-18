@extends('aquadmin.layout')

@section('title', 'Tanaman Kalimantan — Aquadmin')
@section('page_title', 'Data Tanaman Kalimantan')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <form method="GET" action="{{ route('aquadmin.kalimantan.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; flex:1; max-width:460px;">
      <input type="text" name="search" value="{{ $search }}" class="aq-input" placeholder="Cari nama daun atau spesies..." style="flex:1; min-width:180px;">
      <button type="submit" class="aq-btn aq-btn-outline">Cari</button>
    </form>
    <a href="{{ route('aquadmin.kalimantan.create') }}" class="aq-btn aq-btn-primary">+ Tambah Tanaman</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>Nama Daun</th>
          <th>Spesies</th>
          <th>Bentuk</th>
          <th>DNA</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          @php $url = $media->resolveUrl($row->foto, 'foto'); @endphp
          <tr>
            <td>#{{ $row->id }}</td>
            <td>
              @if($url)
                <img src="{{ $url }}" alt="{{ $row->nama_daun }}" class="aq-thumb">
              @else
                <span style="color:var(--aq-muted); font-size:12px;">-</span>
              @endif
            </td>
            <td><strong>{{ $row->nama_daun }}</strong></td>
            <td><em>{{ $row->nama_spesies ?: '-' }}</em></td>
            <td>{{ $row->bentuk_daun ?: '-' }}</td>
            <td>
              @if(!empty($row->dna))
                <span class="aq-pill aq-pill-on">{{ $row->panjang_dna ? $row->panjang_dna . ' bp' : 'Ada' }}</span>
              @else
                <span class="aq-pill aq-pill-off">Kosong</span>
              @endif
            </td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('aquadmin.kalimantan.edit', $row->id) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.kalimantan.destroy', $row->id) }}" onsubmit="return confirm('Hapus spesimen ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7">Belum ada data tanaman Kalimantan.</td></tr>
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
