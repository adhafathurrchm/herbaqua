@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Tanaman Kalimantan — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tambah') . ' Tanaman Kalimantan')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Ubah Spesimen Kalimantan #' . $item->id : 'Spesimen Kalimantan Baru' }}</h2>
    <a href="{{ route('aquadmin.kalimantan.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.kalimantan.update', $item->id) : route('aquadmin.kalimantan.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="aq-form-grid">
      <div class="aq-field aq-col-full">
        <label for="nama_daun" class="aq-label">Nama Daun / Kultivar</label>
        <input id="nama_daun" name="nama_daun" type="text" class="aq-input" required value="{{ old('nama_daun', $item->nama_daun ?? '') }}">
      </div>

      @php
        $selects = [
          ['id_spesies', 'Spesies', $masters['spesies'], 'id_spesies', 'nama_spesies'],
          ['id_bentuk', 'Bentuk Daun', $masters['bentuk'], 'id_bentuk', 'bentuk_daun'],
          ['id_ujungdaun', 'Ujung Daun', $masters['ujungdaun'], 'id_ujungdaun', 'bentuk_ujungdaun'],
          ['id_tepidaun', 'Tepi Daun', $masters['tepidaun'], 'id_tepidaun', 'tepi_daun'],
          ['id_permukaan', 'Permukaan Daun', $masters['permukaan'], 'id_permukaan', 'permukaan_daun'],
          ['id_dudukan', 'Dudukan Daun', $masters['dudukan'], 'id_dudukan', 'dudukan_daun'],
          ['id_pangkal', 'Pangkal Daun', $masters['pangkal'], 'id_pangkal', 'pangkal_daun'],
          ['id_tulang', 'Tulang Daun', $masters['tulang'], 'id_tulang', 'tulang_daun'],
        ];
      @endphp

      @foreach($selects as [$field, $label, $options, $pkCol, $txtCol])
        <div class="aq-field">
          <label for="{{ $field }}" class="aq-label">{{ $label }}</label>
          <select id="{{ $field }}" name="{{ $field }}" class="aq-select" required>
            <option value="0">-- Pilih {{ $label }} --</option>
            @foreach($options as $opt)
              <option value="{{ $opt->$pkCol }}" {{ (int)old($field, $item->$field ?? 0) === (int)$opt->$pkCol ? 'selected' : '' }}>
                {{ $opt->$txtCol }}
              </option>
            @endforeach
          </select>
        </div>
      @endforeach

      <div class="aq-field">
        <label for="warna_tua" class="aq-label">Warna Daun Tua (Kode Hex tanpa #)</label>
        <input id="warna_tua" name="warna_tua" type="text" class="aq-input" value="{{ old('warna_tua', $item->warna_tua ?? '') }}" placeholder="1F4D3A">
      </div>
      <div class="aq-field">
        <label for="warna_muda" class="aq-label">Warna Daun Muda (Kode Hex tanpa #)</label>
        <input id="warna_muda" name="warna_muda" type="text" class="aq-input" value="{{ old('warna_muda', $item->warna_muda ?? '') }}" placeholder="5A8F6B">
      </div>
      <div class="aq-field">
        <label for="ukuran_panjang" class="aq-label">Ukuran Panjang (cm)</label>
        <input id="ukuran_panjang" name="ukuran_panjang" type="text" class="aq-input" value="{{ old('ukuran_panjang', $item->ukuran_panjang ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="ukuran_lebar" class="aq-label">Ukuran Lebar (cm)</label>
        <input id="ukuran_lebar" name="ukuran_lebar" type="text" class="aq-input" value="{{ old('ukuran_lebar', $item->ukuran_lebar ?? '') }}">
      </div>

      <div class="aq-field">
        <label for="nama" class="aq-label">Label Sekuens DNA</label>
        <input id="nama" name="nama" type="text" class="aq-input" value="{{ old('nama', $item->nama ?? '') }}">
      </div>
      <div class="aq-field">
        <label for="panjang_dna" class="aq-label">Panjang DNA (bp)</label>
        <input id="panjang_dna" name="panjang_dna" type="text" class="aq-input" value="{{ old('panjang_dna', $item->panjang_dna ?? '') }}">
      </div>

      <div class="aq-field aq-col-full">
        <label for="dna" class="aq-label">Sekuens DNA (teks atau unggah FASTA/TXT/AB1 di bawah)</label>
        <textarea id="dna" name="dna" class="aq-textarea" style="font-family:monospace;">{{ old('dna', $item->dna ?? '') }}</textarea>
      </div>

      <div class="aq-field">
        <label for="dna_file" class="aq-label">Unggah Berkas DNA (.txt/.fasta/.fa/.seq/.ab1)</label>
        <input id="dna_file" name="dna_file" type="file" accept=".txt,.fasta,.fa,.seq,.ab1" class="aq-input">
      </div>
      <div class="aq-field">
        <label for="foto" class="aq-label">Foto Spesimen (JPG/PNG/WEBP, maks 5 MB)</label>
        @if($photoUrl)
          <img src="{{ $photoUrl }}" alt="Foto spesimen" class="aq-form-preview">
        @endif
        <input id="foto" name="foto" type="file" accept="image/*" class="aq-input">
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Data Kalimantan</button>
  </form>
</section>
@endsection
