@extends('aquadmin.layout')

@section('title', 'Senyawa Tanaman — Aquadmin')
@section('page_title', 'Data Senyawa Tanaman (PDF)')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <form method="GET" action="{{ route('aquadmin.senyawa.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; flex:1; max-width:460px;">
      <input type="text" name="search" value="{{ $search }}" class="aq-input" placeholder="Cari nama tanaman..." style="flex:1; min-width:180px;">
      <button type="submit" class="aq-btn aq-btn-outline">Cari</button>
    </form>
    <a href="{{ route('aquadmin.senyawa.create') }}" class="aq-btn aq-btn-primary">+ Tambah Senyawa PDF</a>
  </div>

  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Tanaman</th>
          <th>Berkas PDF</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $row)
          @php $pdfUrl = $media->resolveUrl($row->senyawa, 'senyawa'); @endphp
          <tr>
            <td>#{{ $row->id_senyawa }}</td>
            <td><strong>{{ $row->nama_tanaman }}</strong></td>
            <td>
              @if($pdfUrl)
                <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer" class="aq-btn aq-btn-outline aq-btn-sm">Buka PDF</a>
              @else
                <span style="color:var(--aq-muted); font-size:12px;">{{ $row->senyawa ?: '-' }}</span>
              @endif
            </td>
            <td>
              <div class="aq-actions">
                <a href="{{ route('aquadmin.senyawa.edit', $row->id_senyawa) }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
                <form method="POST" action="{{ route('aquadmin.senyawa.destroy', $row->id_senyawa) }}" onsubmit="return confirm('Hapus berkas senyawa ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4">Belum ada data senyawa tanaman.</td></tr>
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
