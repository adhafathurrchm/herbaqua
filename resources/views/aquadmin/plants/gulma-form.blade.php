@extends('aquadmin.layout')

@section('title', ($item ? 'Edit' : 'Tambah') . ' Gulma — Aquadmin')
@section('page_title', ($item ? 'Edit' : 'Tambah') . ' Koleksi Gulma')

@section('content')
<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">{{ $item ? 'Ubah Gulma #' . $item->id_gulma : 'Koleksi Gulma Baru' }}</h2>
    <a href="{{ route('aquadmin.gulma.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">&larr; Kembali</a>
  </div>

  <form method="POST" action="{{ $item ? route('aquadmin.gulma.update', $item->id_gulma) : route('aquadmin.gulma.store') }}" enctype="multipart/form-data">
    @csrf
    @if($item) @method('PUT') @endif

    <div class="aq-field">
      <label for="nama_gulma" class="aq-label">Nama Gulma / Spesies</label>
      <input id="nama_gulma" name="nama_gulma" type="text" class="aq-input" required value="{{ old('nama_gulma', $item->nama_gulma ?? '') }}">
    </div>

    <div class="aq-field">
      <label for="deskripsi" class="aq-label">Deskripsi (HTML aman / teks)</label>
      <textarea id="deskripsi" name="deskripsi" class="aq-textarea">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
    </div>

    <div class="aq-field">
      <label for="foto" class="aq-label">Foto Gulma (JPG/PNG/WEBP, maks 5 MB)</label>
      @if($photoUrl)
        <img src="{{ $photoUrl }}" alt="Foto gulma" class="aq-form-preview">
      @endif
      <input id="foto" name="foto" type="file" accept="image/*" class="aq-input">
    </div>

    <div class="aq-field">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
        <span class="aq-label">Atribut Morfologi Dinamis</span>
        <button type="button" id="addAttrBtn" class="aq-btn aq-btn-outline aq-btn-sm">+ Tambah Atribut</button>
      </div>
      <div id="attrList" style="display:flex; flex-direction:column; gap:8px;">
        @php $rows = !empty($attributes) ? $attributes : [['label' => '', 'value' => '']]; @endphp
        @foreach($rows as $attr)
          <div class="aq-attr-row" style="display:flex; gap:8px; flex-wrap:wrap;">
            <input type="text" name="attr_label[]" class="aq-input" placeholder="Label (mis. Famili)" value="{{ $attr['label'] ?? '' }}" style="flex:1; min-width:160px;">
            <input type="text" name="attr_value[]" class="aq-input" placeholder="Nilai (mis. Asteraceae)" value="{{ $attr['value'] ?? '' }}" style="flex:1; min-width:180px;">
            <button type="button" class="aq-btn aq-btn-danger aq-btn-sm remove-attr-btn">Hapus</button>
          </div>
        @endforeach
      </div>
    </div>

    <button type="submit" class="aq-btn aq-btn-primary">Simpan Data Gulma</button>
  </form>
</section>
@endsection

@push('scripts')
<script>
  (function () {
    var list = document.getElementById('attrList');
    var addBtn = document.getElementById('addAttrBtn');
    if (!list || !addBtn) return;

    function bindRemove(btn) {
      btn.addEventListener('click', function () {
        if (list.querySelectorAll('.aq-attr-row').length > 1) {
          btn.closest('.aq-attr-row').remove();
        } else {
          btn.closest('.aq-attr-row').querySelectorAll('input').forEach(function (i) { i.value = ''; });
        }
      });
    }

    list.querySelectorAll('.remove-attr-btn').forEach(bindRemove);

    addBtn.addEventListener('click', function () {
      var row = document.createElement('div');
      row.className = 'aq-attr-row';
      row.style.cssText = 'display:flex; gap:8px; flex-wrap:wrap;';
      row.innerHTML = '<input type="text" name="attr_label[]" class="aq-input" placeholder="Label" style="flex:1; min-width:160px;">' +
        '<input type="text" name="attr_value[]" class="aq-input" placeholder="Nilai" style="flex:1; min-width:180px;">' +
        '<button type="button" class="aq-btn aq-btn-danger aq-btn-sm remove-attr-btn">Hapus</button>';
      bindRemove(row.querySelector('.remove-attr-btn'));
      list.appendChild(row);
    });
  })();
</script>
@endpush
