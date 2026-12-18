@extends('aquadmin.layout')

@section('title', 'Data Master: ' . $cfg['title'] . ' — Aquadmin')
@section('page_title', 'Data Master Morfologi (Kalimantan)')

@section('content')
<div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:18px;">
  @foreach($allTypes as $key => $info)
    <a href="{{ route('aquadmin.master.index', $key) }}"
       class="aq-btn aq-btn-sm {{ $key === $type ? 'aq-btn-primary' : 'aq-btn-outline' }}">
      {{ $info['title'] }}
    </a>
  @endforeach
</div>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Tambah {{ $cfg['title'] }}</h2>
  </div>
  <form method="POST" action="{{ route('aquadmin.master.store', $type) }}" style="display:flex; gap:10px; flex-wrap:wrap;">
    @csrf
    <input type="text" name="value" class="aq-input" placeholder="Masukkan {{ strtolower($cfg['title']) }}..." required style="flex:1; min-width:220px;">
    <button type="submit" class="aq-btn aq-btn-accent">+ Simpan</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Daftar {{ $cfg['title'] }} ({{ $items->count() }})</h2>
  </div>
  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>{{ $cfg['title'] }}</th>
          <th>Hapus</th>
        </tr>
      </thead>
      <tbody>
        @php $pkCol = $cfg['pk']; $valCol = $cfg['col']; @endphp
        @forelse($items as $row)
          <tr>
            <td>#{{ $row->$pkCol }}</td>
            <td>
              <form method="POST" action="{{ route('aquadmin.master.update', [$type, $row->$pkCol]) }}" style="display:flex; gap:8px; align-items:center;">
                @csrf
                @method('PUT')
                <input type="text" name="value" class="aq-input" value="{{ $row->$valCol }}" required style="min-width:200px;">
                <button type="submit" class="aq-btn aq-btn-primary aq-btn-sm">Ubah</button>
              </form>
            </td>
            <td>
              <form method="POST" action="{{ route('aquadmin.master.destroy', [$type, $row->$pkCol]) }}" onsubmit="return confirm('Hapus item master ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3">Belum ada data master {{ strtolower($cfg['title']) }}.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
