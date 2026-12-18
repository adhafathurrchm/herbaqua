@extends('aquadmin.layout')

@section('title', 'Tentang & About — Aquadmin')
@section('page_title', 'Kelola Tentang & About')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Sekilas Tentang Herbaquatic (Modern)</h2>
  </div>

  <form method="POST" action="{{ route('aquadmin.cms.tentang.update') }}">
    @csrf
    @method('PUT')
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="badge_text" class="aq-label">Badge Pendirian</label>
        <input id="badge_text" name="badge_text" type="text" class="aq-input" required value="{{ old('badge_text', $tentang->badge_text ?? 'DIDIRIKAN 17 AGUSTUS 2019') }}">
      </div>
      <div class="aq-field">
        <label for="judul" class="aq-label">Judul Seksi</label>
        <input id="judul" name="judul" type="text" class="aq-input" required value="{{ old('judul', $tentang->judul ?? 'Tentang Herbaquatic') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="ringkasan" class="aq-label">Ringkasan</label>
        <textarea id="ringkasan" name="ringkasan" class="aq-textarea">{{ old('ringkasan', $tentang->ringkasan ?? '') }}</textarea>
      </div>
      <div class="aq-field aq-col-full">
        <label for="konten" class="aq-label">Konten Sejarah Lengkap</label>
        <textarea id="konten" name="konten" class="aq-textarea">{{ old('konten', $tentang->konten ?? '') }}</textarea>
      </div>
      <div class="aq-field">
        <label for="katalog_judul" class="aq-label">Judul Kartu Katalog</label>
        <input id="katalog_judul" name="katalog_judul" type="text" class="aq-input" required value="{{ old('katalog_judul', $tentang->katalog_judul ?? 'Katalog Limnologi Nasional') }}">
      </div>
      <div class="aq-field">
        <label for="katalog_subjudul" class="aq-label">Subjudul Kartu Katalog</label>
        <input id="katalog_subjudul" name="katalog_subjudul" type="text" class="aq-input" required value="{{ old('katalog_subjudul', $tentang->katalog_subjudul ?? 'Dokumentasi Tumbuhan Air Nusantara') }}">
      </div>

      @foreach([
        1 => ['KALIMANTAN', 'Bucephalandra'],
        2 => ['SULAWESI', 'Ottelia & Eriocaulon'],
        3 => ['DUNIA', 'Cryptocoryne sp.'],
        4 => ['GULMA', 'Koleksi Gulma'],
      ] as $num => [$defName, $defSpec])
        <div class="aq-field">
          <label for="region{{ $num }}_nama" class="aq-label">Wilayah {{ $num }}: Nama</label>
          <input id="region{{ $num }}_nama" name="region{{ $num }}_nama" type="text" class="aq-input" required value="{{ old("region{$num}_nama", $tentang->{"region{$num}_nama"} ?? $defName) }}">
        </div>
        <div class="aq-field">
          <label for="region{{ $num }}_spesies" class="aq-label">Wilayah {{ $num }}: Contoh Spesies</label>
          <input id="region{{ $num }}_spesies" name="region{{ $num }}_spesies" type="text" class="aq-input" required value="{{ old("region{$num}_spesies", $tentang->{"region{$num}_spesies"} ?? $defSpec) }}">
        </div>
      @endforeach
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Seksi Tentang</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Profil About (Tabel Legacy <code>about</code>)</h2>
  </div>

  <form method="POST" action="{{ route('aquadmin.cms.about.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="aq-form-grid">
      <div class="aq-field aq-col-full">
        <label for="judul_about" class="aq-label">Judul About</label>
        <input id="judul_about" name="judul_about" type="text" class="aq-input" required value="{{ old('judul_about', $about->judul_about ?? 'Herbaquatic Indonesia') }}">
      </div>
      <div class="aq-field">
        <label for="visi" class="aq-label">Visi</label>
        <textarea id="visi" name="visi" class="aq-textarea" required>{{ old('visi', $about->visi ?? '') }}</textarea>
      </div>
      <div class="aq-field">
        <label for="misi" class="aq-label">Misi</label>
        <textarea id="misi" name="misi" class="aq-textarea" required>{{ old('misi', $about->misi ?? '') }}</textarea>
      </div>
      <div class="aq-field aq-col-full">
        <label for="isi_about" class="aq-label">Narasi About (HTML disanitasi otomatis)</label>
        <textarea id="isi_about" name="isi_about" class="aq-textarea" required>{{ old('isi_about', $about->isi_about ?? '') }}</textarea>
      </div>
      <div class="aq-field aq-col-full">
        <label for="foto_about" class="aq-label">Foto About (opsional)</label>
        @if($aboutPhotoUrl)
          <img src="{{ $aboutPhotoUrl }}" alt="Foto About" class="aq-form-preview">
        @endif
        <input id="foto_about" name="foto_about" type="file" accept="image/*" class="aq-input">
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-outline">Simpan Tabel About</button>
  </form>
</section>
@endsection
