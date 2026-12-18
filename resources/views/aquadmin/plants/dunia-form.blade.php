@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Tanaman Dunia — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tambah') . ' Tanaman Dunia')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Ubah Tanaman Dunia #' . $item->id_dunia : 'Tanaman Dunia Baru' }}</h2>
    <a href="{{ route('aquadmin.dunia.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.dunia.update', $item->id_dunia) : route('aquadmin.dunia.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="aq-form-grid">
      <div class="aq-field aq-col-full">
        <label for="commoname" class="aq-label">Common Name</label>
        <input id="commoname" name="commoname" type="text" class="aq-input" required value="{{ old('commoname', $item->commoname ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="kingdom" class="aq-label">Kingdom</label>
        <input id="kingdom" name="kingdom" type="text" class="aq-input" required value="{{ old('kingdom', $item->kingdom ?? 'Plantae') }}">
      </div>
      <div class="aq-field">
        <label for="ordo" class="aq-label">Ordo</label>
        <input id="ordo" name="ordo" type="text" class="aq-input" required value="{{ old('ordo', $item->ordo ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="family" class="aq-label">Family</label>
        <input id="family" name="family" type="text" class="aq-input" required value="{{ old('family', $item->family ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="genus" class="aq-label">Genus</label>
        <input id="genus" name="genus" type="text" class="aq-input" required value="{{ old('genus', $item->genus ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="species" class="aq-label">Species</label>
        <input id="species" name="species" type="text" class="aq-input" required value="{{ old('species', $item->species ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="foto" class="aq-label">Foto (JPG/PNG/WEBP, maks 5 MB)</label>
        @if($photoUrl)
          <img src="{{ $photoUrl }}" alt="Foto Dunia" class="aq-form-preview">
        @endif
        <input id="foto" name="foto" type="file" accept="image/*" class="aq-input">
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Data Dunia</button>
  </form>
</section>
@endsection
