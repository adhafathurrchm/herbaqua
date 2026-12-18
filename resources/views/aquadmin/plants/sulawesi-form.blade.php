@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Tanaman Sulawesi — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tambah') . ' Tanaman Sulawesi')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Ubah Spesimen Sulawesi #' . $item->id_sulawesi : 'Spesimen Sulawesi Baru' }}</h2>
    <a href="{{ route('aquadmin.sulawesi.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.sulawesi.update', $item->id_sulawesi) : route('aquadmin.sulawesi.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="no_kol" class="aq-label">Nomor Koleksi</label>
        <input id="no_kol" name="no_kol" type="text" class="aq-input" value="{{ old('no_kol', $item->no_kol ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="suku" class="aq-label">Suku / Famili</label>
        <input id="suku" name="suku" type="text" class="aq-input" required value="{{ old('suku', $item->suku ?? '') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="jenis" class="aq-label">Nama Jenis / Spesies</label>
        <input id="jenis" name="jenis" type="text" class="aq-input" required value="{{ old('jenis', $item->jenis ?? '') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="foto_sulawesi" class="aq-label">Foto Spesimen (JPG/PNG/WEBP, maks 5 MB)</label>
        @if($photoUrl)
          <img src="{{ $photoUrl }}" alt="Foto Sulawesi" class="aq-form-preview">
        @endif
        <input id="foto_sulawesi" name="foto_sulawesi" type="file" accept="image/*" class="aq-input">
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Data Sulawesi</button>
  </form>
</section>
@endsection
