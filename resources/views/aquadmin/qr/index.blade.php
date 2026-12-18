@extends('aquadmin.layout')

@section('title', 'Cetak QR Code — Aquadmin')
@section('page_title', 'Cetak Label QR Code Spesimen')

@section('content')
<div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:18px;">
  @foreach(['kalimantan' => 'Kalimantan', 'sulawesi' => 'Sulawesi', 'dunia' => 'Tanaman Dunia', 'gulma' => 'Koleksi Gulma'] as $key => $label)
    <a href="{{ route('aquadmin.qr.index', ['region' => $key]) }}"
       class="aq-btn aq-btn-sm {{ $region === $key ? 'aq-btn-primary' : 'aq-btn-outline' }}">
      {{ $label }}
    </a>
  @endforeach
</div>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Pilih Spesimen ({{ ucfirst($region) }}) — {{ $items->count() }} data</h2>
    <button type="button" id="toggleAllQr" class="aq-btn aq-btn-outline aq-btn-sm">Pilih / Batal Semua</button>
  </div>

  <form method="POST" action="{{ route('aquadmin.qr.print') }}" target="_blank">
    @csrf
    <input type="hidden" name="region" value="{{ $region }}">

    <div class="aq-table-wrap">
      <table class="aq-table">
        <thead>
          <tr>
            <th style="width:44px;">Pilih</th>
            <th>Foto</th>
            <th>Nama Spesimen</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @php $bucket = $region === 'gulma' ? 'gulma' : 'foto'; @endphp
          @forelse($items as $row)
            @php $url = $media->resolveUrl($row->photo, $bucket); @endphp
            <tr>
              <td>
                <input type="checkbox" name="ids[]" value="{{ $row->pk }}" class="qr-checkbox" style="width:18px; height:18px;">
              </td>
              <td>
                @if($url)
                  <img src="{{ $url }}" alt="{{ $row->title }}" class="aq-thumb">
                @else
                  <span style="color:var(--aq-muted); font-size:12px;">-</span>
                @endif
              </td>
              <td><strong>{{ $row->title }}</strong></td>
              <td>{{ $row->subtitle ?: '-' }}</td>
            </tr>
          @empty
            <tr><td colspan="4">Belum ada data spesimen untuk wilayah ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($items->isNotEmpty())
      <div style="margin-top:16px;">
        <button type="submit" class="aq-btn aq-btn-accent">Cetak Label QR Terpilih</button>
      </div>
    @endif
  </form>
</section>
@endsection

@push('scripts')
<script>
  (function () {
    var btn = document.getElementById('toggleAllQr');
    if (!btn) return;
    var checked = false;
    btn.addEventListener('click', function () {
      checked = !checked;
      document.querySelectorAll('.qr-checkbox').forEach(function (cb) {
        cb.checked = checked;
      });
    });
  })();
</script>
@endpush
