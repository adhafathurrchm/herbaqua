@extends('aquadmin.layout')

@section('title', 'Kelola Beranda & Slide — Aquadmin')
@section('page_title', 'Kelola Beranda & Hero Slide')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Konten Hero Beranda</h2>
  </div>

  <form method="POST" action="{{ route('aquadmin.cms.beranda.update') }}">
    @csrf
    @method('PUT')
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="badge_text" class="aq-label">Teks Badge Atas</label>
        <input id="badge_text" name="badge_text" type="text" class="aq-input" required value="{{ old('badge_text', $beranda->badge_text ?? 'REPOSITORI TUMBUHAN INDONESIA') }}">
      </div>
      <div class="aq-field">
        <label for="hero_title" class="aq-label">Judul Utama Hero</label>
        <input id="hero_title" name="hero_title" type="text" class="aq-input" required value="{{ old('hero_title', $beranda->hero_title ?? 'Tropical Inland Water') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="hero_lead" class="aq-label">Paragraf Pengantar</label>
        <textarea id="hero_lead" name="hero_lead" class="aq-textarea">{{ old('hero_lead', $beranda->hero_lead ?? '') }}</textarea>
      </div>
      <div class="aq-field">
        <label for="btn1_text" class="aq-label">Teks Tombol 1</label>
        <input id="btn1_text" name="btn1_text" type="text" class="aq-input" required value="{{ old('btn1_text', $beranda->btn1_text ?? 'Jelajahi Database Spesies') }}">
      </div>
      <div class="aq-field">
        <label for="btn1_url" class="aq-label">URL Tombol 1</label>
        <input id="btn1_url" name="btn1_url" type="text" class="aq-input" required value="{{ old('btn1_url', $beranda->btn1_url ?? '#database-spesies') }}">
      </div>
      <div class="aq-field">
        <label for="btn2_text" class="aq-label">Teks Tombol 2</label>
        <input id="btn2_text" name="btn2_text" type="text" class="aq-input" required value="{{ old('btn2_text', $beranda->btn2_text ?? 'Unduh Publikasi Riset') }}">
      </div>
      <div class="aq-field">
        <label for="btn2_url" class="aq-label">URL Tombol 2</label>
        <input id="btn2_url" name="btn2_url" type="text" class="aq-input" required value="{{ old('btn2_url', $beranda->btn2_url ?? '#galeri') }}">
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-primary">Simpan Beranda</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Tambah Hero Slide</h2>
  </div>
  <form method="POST" action="{{ route('aquadmin.cms.slides.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="slide_nomor" class="aq-label">Nomor Urut</label>
        <input id="slide_nomor" name="nomor_urut" type="number" min="1" class="aq-input" required value="{{ old('nomor_urut', ($slides->max('nomor_urut') ?? 0) + 1) }}">
      </div>
      <div class="aq-field">
        <label for="slide_tag" class="aq-label">Tag</label>
        <input id="slide_tag" name="tag" type="text" class="aq-input" value="{{ old('tag') }}" placeholder="HABITAT RIPARIAN ALAMI">
      </div>
      <div class="aq-field">
        <label for="slide_judul" class="aq-label">Judul Lokasi / Slide</label>
        <input id="slide_judul" name="judul" type="text" class="aq-input" value="{{ old('judul') }}">
      </div>
      <div class="aq-field">
        <label for="slide_deskripsi" class="aq-label">Deskripsi Singkat</label>
        <input id="slide_deskripsi" name="deskripsi" type="text" class="aq-input" value="{{ old('deskripsi') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="slide_gambar" class="aq-label">Gambar Slide (JPG/PNG/WEBP, maks 5 MB)</label>
        <input id="slide_gambar" name="gambar" type="file" accept="image/*" class="aq-input" required>
      </div>
    </div>
    <button type="submit" class="aq-btn aq-btn-accent">Tambah Slide</button>
  </form>
</section>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Daftar Hero Slides</h2>
  </div>
  <div class="aq-table-wrap">
    <table class="aq-table">
      <thead>
        <tr>
          <th>Urut</th>
          <th>Gambar</th>
          <th>Info Slide</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($slides as $slide)
          <tr>
            <td>{{ $slide->nomor_urut }}</td>
            <td>
              <img src="{{ asset('images/' . $slide->gambar) }}" alt="{{ $slide->judul }}" class="aq-thumb-wide">
            </td>
            <td>
              <form method="POST" action="{{ route('aquadmin.cms.slides.update', $slide->id_slide) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="aq-form-grid" style="gap:8px;">
                  <input type="number" name="nomor_urut" min="1" class="aq-input" value="{{ $slide->nomor_urut }}" required aria-label="Nomor urut">
                  <input type="text" name="tag" class="aq-input" value="{{ $slide->tag }}" placeholder="Tag" aria-label="Tag">
                  <input type="text" name="judul" class="aq-input" value="{{ $slide->judul }}" placeholder="Judul" aria-label="Judul">
                  <input type="text" name="deskripsi" class="aq-input" value="{{ $slide->deskripsi }}" placeholder="Deskripsi" aria-label="Deskripsi">
                  <input type="file" name="gambar" accept="image/*" class="aq-input aq-col-full" aria-label="Ganti gambar">
                </div>
                <button type="submit" class="aq-btn aq-btn-primary aq-btn-sm" style="margin-top:8px;">Simpan</button>
              </form>
            </td>
            <td>
              <form method="POST" action="{{ route('aquadmin.cms.slides.destroy', $slide->id_slide) }}" onsubmit="return confirm('Hapus slide ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4">Belum ada slide hero.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
