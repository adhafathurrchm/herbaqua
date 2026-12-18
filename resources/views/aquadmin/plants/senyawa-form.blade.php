@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Senyawa Tanaman — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tambah') . ' Senyawa Tanaman')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Ubah Data Senyawa #' . $item->id_senyawa : 'Upload PDF Senyawa Baru' }}</h2>
    <a href="{{ route('aquadmin.senyawa.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.senyawa.update', $item->id_senyawa) : route('aquadmin.senyawa.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="aq-field">
      <label for="nama_tanaman" class="aq-label">Nama Tanaman</label>
      <input id="nama_tanaman" name="nama_tanaman" type="text" class="aq-input" required value="{{ old('nama_tanaman', $item->nama_tanaman ?? '') }}">
    </div>

    <div class="aq-field">
      <label for="senyawa" class="aq-label">Berkas PDF Senyawa (maks 15 MB)</label>
      @if($pdfUrl)
        <div style="margin-bottom:8px;">
          <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer" class="aq-btn aq-btn-outline aq-btn-sm">Lihat PDF Saat Ini</a>
        </div>
      @endif
      <input id="senyawa" name="senyawa" type="file" accept="application/pdf,.pdf" class="aq-input" {{ $item ? '' : 'required' }}>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Data Senyawa</button>
  </form>
</section>
@endsection
