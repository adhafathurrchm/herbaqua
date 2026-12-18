@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Berita — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tambah') . ' Berita Riset')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Edit Berita #' . $item->id_artikel : 'Tulis Berita Baru' }}</h2>
    <a href="{{ route('aquadmin.berita.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.berita.update', $item->id_artikel) : route('aquadmin.berita.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="judul" class="aq-label">Judul Berita</label>
        <input id="judul" name="judul" type="text" class="aq-input" required value="{{ old('judul', isset($item->judul) ? strip_tags($item->judul) : '') }}">
      </div>
      <div class="aq-field">
        <label for="tanggal" class="aq-label">Tanggal Publikasi</label>
        <input id="tanggal" name="tanggal" type="date" class="aq-input" required value="{{ old('tanggal', $item->tanggal ?? date('Y-m-d')) }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="isi" class="aq-label">Isi Berita (HTML aman; script &amp; event handler dibersihkan otomatis)</label>
        <textarea id="isi" name="isi" class="aq-textarea" style="min-height:240px;" required>{{ old('isi', $item->isi ?? '') }}</textarea>
      </div>
      <div class="aq-field aq-col-full">
        <label for="foto" class="aq-label">Foto Sampul Berita (JPG/PNG/WEBP, maks 5 MB)</label>
        @if($photoUrl)
          <img src="{{ $photoUrl }}" alt="Sampul berita" class="aq-form-preview">
        @endif
        <input id="foto" name="foto" type="file" accept="image/*" class="aq-input">
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Berita</button>
  </form>
</section>
@endsection
