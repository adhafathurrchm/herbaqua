@extends('aquadmin.layout')

@section('title', 'Dashboard — Aquadmin Herbaquatic')
@section('page_title', 'Dashboard Aquadmin')

@section('content')
<div class="aq-stats-grid">
  <a href="{{ route('aquadmin.kalimantan.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['kalimantan'] }}</span>
    <span class="aq-stat-label">Tanaman Kalimantan</span>
  </a>
  <a href="{{ route('aquadmin.sulawesi.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['sulawesi'] }}</span>
    <span class="aq-stat-label">Tanaman Sulawesi</span>
  </a>
  <a href="{{ route('aquadmin.dunia.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['dunia'] }}</span>
    <span class="aq-stat-label">Tanaman Dunia</span>
  </a>
  <a href="{{ route('aquadmin.gulma.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['gulma'] }}</span>
    <span class="aq-stat-label">Koleksi Gulma</span>
  </a>
  <a href="{{ route('aquadmin.senyawa.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['senyawa'] }}</span>
    <span class="aq-stat-label">Senyawa Tanaman</span>
  </a>
  <a href="{{ route('aquadmin.berita.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['artikel'] }}</span>
    <span class="aq-stat-label">Berita Riset</span>
  </a>
  <a href="{{ route('aquadmin.blog.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['blog'] }}</span>
    <span class="aq-stat-label">Blog &amp; Cerita</span>
  </a>
  <a href="{{ route('aquadmin.galeri.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['galeri'] }}</span>
    <span class="aq-stat-label">Galeri Video</span>
  </a>
  <a href="{{ route('aquadmin.cms.members') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['member'] }}</span>
    <span class="aq-stat-label">Member &amp; Pakar</span>
  </a>
  <a href="{{ route('aquadmin.accounts.index') }}" class="aq-stat-card">
    <span class="aq-stat-num">{{ $counts['users'] }}</span>
    <span class="aq-stat-label">Akun Admin</span>
  </a>
</div>

<section class="aq-card">
  <div class="aq-card-header">
    <h2 class="aq-card-title">Kontrol Visibilitas Wilayah Publik (ON / OFF)</h2>
  </div>
  <p style="margin-top:0; color:var(--aq-muted); font-size:13.5px;">
    Atur wilayah mana yang ditampilkan pada halaman Beranda dan Database Spesies publik. Wilayah yang dimatikan akan ditandai <em>Segera Hadir</em>.
  </p>

  <form method="POST" action="{{ route('aquadmin.region-visibility.update') }}">
    @csrf
    <div class="aq-form-grid">
      @foreach(['kalimantan' => 'Kalimantan', 'sulawesi' => 'Sulawesi', 'dunia' => 'Tanaman Air Dunia', 'gulma' => 'Koleksi Gulma'] as $key => $label)
        <div class="aq-field" style="background:#FAF8F5; border:1px solid var(--aq-border); border-radius:10px; padding:14px;">
          <label for="region_{{ $key }}" class="aq-label">{{ $label }}</label>
          <select id="region_{{ $key }}" name="regions[{{ $key }}]" class="aq-select">
            <option value="1" {{ ($visibility[$key] ?? false) ? 'selected' : '' }}>ON — Tampil di Publik</option>
            <option value="0" {{ !($visibility[$key] ?? false) ? 'selected' : '' }}>OFF — Segera Hadir (Terkunci)</option>
          </select>
        </div>
      @endforeach
    </div>
    <button type="submit" class="aq-btn aq-btn-primary">Simpan Pengaturan Wilayah</button>
  </form>
</section>
@endsection
