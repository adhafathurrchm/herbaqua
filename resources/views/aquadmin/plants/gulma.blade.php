@extends('aquadmin.layout')

@section('title', 'Koleksi Gulma — Aquadmin')
@section('page_title', 'Data Koleksi Gulma')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <form method="GET" action="{{ route('aquadmin.gulma.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; flex:1; max-width:460px;">
      <input type="text" name="search" value="{{ $search }}" class="aq-input" placeholder="Cari nama gulma..." style="flex:1; min-width:180px;">
      <button type="submit" class="aq-btn aq-btn-outline">Cari</button>
    </form>
    <a href="{{ route('aquadmin.gulma.create') }}" class="aq-btn aq-btn-primary">+ Tambah Gulma</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>Nama Gulma</th>
          <th>Atribut</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          @php
            $url = $media->resolveUrl($row->foto, 'gulma');
            $attrs = json_decode((string)($row->atribut_dinamis ?? '[]'), true);
            $attrCount = is_array($attrs) ? count($attrs) : 0;
          @endphp
          <tr>
            <td>#{{ $row->id_gulma }}</td>
            <td>
              @if($url)
                <img src="{{ $url }}" alt="{{ $row->nama_gulma }}" class="aq-thumb">
              @else
                <span style="color:var(--aq-muted); font-size:12px;">-</span>
              @endif
            </td>
            <td><strong>{{ $row->nama_gulma }}</strong></td>
            <td>{{ $attrCount }} atribut</td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('aquadmin.gulma.edit', $row->id_gulma) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.gulma.destroy', $row->id_gulma) }}" onsubmit="return confirm('Hapus data gulma ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5">Belum ada data gulma.</td></tr>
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
