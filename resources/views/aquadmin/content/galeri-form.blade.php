@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Galeri Video — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tambah') . ' Galeri Video')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Edit Video #' . $item->id_galeri : 'Tambah Video Baru' }}</h2>
    <a href="{{ route('aquadmin.galeri.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.galeri.update', $item->id_galeri) : route('aquadmin.galeri.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    @php $currentTipe = old('tipe', $item->tipe ?? 'youtube'); @endphp

    <div class="aq-form-grid">
      <div class="aq-field aq-col-full">
        <label for="judul" class="aq-label">Judul Video</label>
        <input id="judul" name="judul" type="text" class="aq-input" required value="{{ old('judul', $item->judul ?? '') }}">
      </div>

      <div class="aq-field">
        <label for="tipe" class="aq-label">Sumber Video</label>
        <select id="tipe" name="tipe" class="aq-select">
          <option value="youtube" {{ $currentTipe === 'youtube' ? 'selected' : '' }}>YouTube URL / ID</option>
          <option value="mp4" {{ $currentTipe === 'mp4' ? 'selected' : '' }}>Upload File MP4 / WEBM</option>
        </select>
      </div>

      <div class="aq-field" id="youtubeGroup">
        <label for="video_url" class="aq-label">URL atau ID Video YouTube</label>
        <input id="video_url" name="video_url" type="text" class="aq-input" value="{{ old('video_url', $item->video ?? '') }}" placeholder="https://www.youtube.com/watch?v=...">
      </div>

      <div class="aq-field aq-col-full" id="mp4Group" style="display:none;">
        <label for="video_file" class="aq-label">Unggah Video Lokal (MP4/WEBM, maks 100 MB)</label>
        @if($item && $item->tipe === 'mp4')
          <div style="font-size:12.5px; color:var(--aq-muted); margin-bottom:6px;">File saat ini: {{ $item->video }}</div>
        @endif
        <input id="video_file" name="video_file" type="file" accept="video/mp4,video/webm,.mp4,.webm" class="aq-input">
      </div>

      <div class="aq-field aq-col-full">
        <label for="thumb_file" class="aq-label">Thumbnail Kustom (opsional, JPG/PNG/WEBP)</label>
        @if($thumbUrl)
          <img src="{{ $thumbUrl }}" alt="Thumbnail video" class="aq-form-preview">
        @endif
        <input id="thumb_file" name="thumb_file" type="file" accept="image/*" class="aq-input">
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Video Galeri</button>
  </form>
</section>
@endsection

@push('scripts')
<script>
  (function () {
    var sel = document.getElementById('tipe');
    var yt = document.getElementById('youtubeGroup');
    var mp4 = document.getElementById('mp4Group');
    if (!sel || !yt || !mp4) return;
    function sync() {
      var isMp4 = sel.value === 'mp4';
      yt.style.display = isMp4 ? 'none' : 'flex';
      mp4.style.display = isMp4 ? 'flex' : 'none';
    }
    sel.addEventListener('change', sync);
    sync();
  })();
</script>
@endpush
