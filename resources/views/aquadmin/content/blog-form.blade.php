@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tulis') . ' Blog — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tulis') . ' Cerita Blog')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Edit Artikel Blog #' . $item->id_blog : 'Artikel Blog Baru' }}</h2>
    <a href="{{ route('aquadmin.blog.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.blog.update', $item->id_blog) : route('aquadmin.blog.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="aq-form-grid">
      <div class="aq-field aq-col-full">
        <label for="judul" class="aq-label">Judul Cerita</label>
        <input id="judul" name="judul" type="text" class="aq-input" required value="{{ old('judul', $item->judul ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="kategori" class="aq-label">Kategori</label>
        <input id="kategori" name="kategori" type="text" class="aq-input" required value="{{ old('kategori', $item->kategori ?? 'Catatan Lapangan') }}">
      </div>
      <div class="aq-field">
        <label for="penulis" class="aq-label">Penulis</label>
        <input id="penulis" name="penulis" type="text" class="aq-input" required value="{{ old('penulis', $item->penulis ?? 'Tim Herbaquatic Indonesia') }}">
      </div>
      <div class="aq-field">
        <label for="tanggal" class="aq-label">Tanggal</label>
        <input id="tanggal" name="tanggal" type="date" class="aq-input" required value="{{ old('tanggal', $item->tanggal ?? date('Y-m-d')) }}">
      </div>
      <div class="aq-field">
        <label for="gambar" class="aq-label">Gambar Sampul (JPG/PNG/WEBP, maks 5 MB)</label>
        @if($photoUrl)
          <img src="{{ $photoUrl }}" alt="Sampul blog" class="aq-form-preview">
        @endif
        <input id="gambar" name="gambar" type="file" accept="image/*" class="aq-input">
      </div>
      <div class="aq-field aq-col-full">
        <label for="isi" class="aq-label">Isi Cerita (HTML aman; script &amp; event handler dibersihkan otomatis)</label>
        <textarea id="isi" name="isi" class="aq-textarea" style="min-height:240px;" required>{{ old('isi', $item->isi ?? '') }}</textarea>
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Artikel Blog</button>
  </form>
</section>
@endsection
