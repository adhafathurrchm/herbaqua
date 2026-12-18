@extends('aquadmin.layout')

@section('title', 'Visi, Misi & Tujuan — Aquadmin')
@section('page_title', 'Kelola Visi, Misi & Tujuan')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Pengaturan Seksi Visi, Misi &amp; Tujuan</h2>
  </div>

  <form method="POST" action="{{ route('aquadmin.cms.visi-misi.update') }}">
    @csrf
    @method('PUT')
    <div class="aq-form-grid">
      <div class="aq-field">
        <label for="label_fondasi" class="aq-label">Label Fondasi</label>
        <input id="label_fondasi" name="label_fondasi" type="text" class="aq-input" required value="{{ old('label_fondasi', $visiMisi->label_fondasi ?? 'FONDASI KELEMBAGAAN') }}">
      </div>
      <div class="aq-field">
        <label for="judul_utama" class="aq-label">Judul Utama</label>
        <input id="judul_utama" name="judul_utama" type="text" class="aq-input" required value="{{ old('judul_utama', $visiMisi->judul_utama ?? 'Visi, Misi & Tujuan Herbaquatic Indonesia') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="subjudul" class="aq-label">Subjudul</label>
        <textarea id="subjudul" name="subjudul" class="aq-textarea">{{ old('subjudul', $visiMisi->subjudul ?? '') }}</textarea>
      </div>

      <div class="aq-field">
        <label for="card1_judul" class="aq-label">Kartu 1: Judul</label>
        <input id="card1_judul" name="card1_judul" type="text" class="aq-input" required value="{{ old('card1_judul', $visiMisi->card1_judul ?? 'Visi & Misi') }}">
      </div>
      <div class="aq-field">
        <label for="card1_badge" class="aq-label">Kartu 1: Badge</label>
        <input id="card1_badge" name="card1_badge" type="text" class="aq-input" required value="{{ old('card1_badge', $visiMisi->card1_badge ?? 'Jaringan Komunitas & Akademisi Terpadu') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="card1_isi" class="aq-label">Kartu 1: Isi</label>
        <textarea id="card1_isi" name="card1_isi" class="aq-textarea">{{ old('card1_isi', $visiMisi->card1_isi ?? '') }}</textarea>
      </div>

      <div class="aq-field">
        <label for="card2_judul" class="aq-label">Kartu 2: Judul</label>
        <input id="card2_judul" name="card2_judul" type="text" class="aq-input" required value="{{ old('card2_judul', $visiMisi->card2_judul ?? 'Tujuan') }}">
      </div>
      <div class="aq-field">
        <label for="card2_badge" class="aq-label">Kartu 2: Badge</label>
        <input id="card2_badge" name="card2_badge" type="text" class="aq-input" required value="{{ old('card2_badge', $visiMisi->card2_badge ?? 'Pertukaran Informasi Biodiversitas Global') }}">
      </div>
      <div class="aq-field aq-col-full">
        <label for="card2_isi" class="aq-label">Kartu 2: Isi</label>
        <textarea id="card2_isi" name="card2_isi" class="aq-textarea">{{ old('card2_isi', $visiMisi->card2_isi ?? '') }}</textarea>
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Visi, Misi &amp; Tujuan</button>
  </form>
</section>
@endsection
