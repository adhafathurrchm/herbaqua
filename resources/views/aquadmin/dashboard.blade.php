@extends('aquadmin.layout')

@section('title', 'Dashboard — Aquadmin Herbaquatic')
@section('page_title', 'Dashboard Aquadmin')

@section('content')
<!-- Greeting Header -->
<div class="aq-greeting-bar">
  <h1 class="aq-greeting-title">
    Selamat Datang, <strong>{{ session('aquadmin_user') }}</strong>
  </h1>
  <div class="aq-greeting-actions">
    <span class="aq-btn aq-btn-outline" style="cursor:default;">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      <span>{{ date('d M Y') }}</span>
    </span>
    <a href="{{ route('aquadmin.kalimantan.create') }}" class="aq-btn aq-btn-primary">+ Tambah Spesimen</a>
    <a href="{{ route('aquadmin.berita.create') }}" class="aq-btn aq-btn-outline">+ Tulis Berita</a>
  </div>
</div>

<!-- Top Bento Row -->
<div class="aq-bento-top">
  <!-- Column 1: Emerald Hero Stat + Mini DNA Stat -->
  <div class="aq-bento-stack">
    <section class="aq-bento-card">
      <div class="aq-bento-head">
        <div>
          <h2 class="aq-bento-title">Total Koleksi Spesies</h2>
          <div class="aq-bento-sub">Gabungan seluruh wilayah aktif</div>
        </div>
        <a href="{{ route('aquadmin.kalimantan.index') }}" class="aq-arrow-btn" title="Kelola Spesies" aria-label="Kelola Spesies">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
      </div>

      <div class="aq-hero-stat-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="font-size:12px; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; opacity:0.9;">HERBARIUM DIGITAL</span>
          <span style="font-size:12px; opacity:0.85;">4 Wilayah</span>
        </div>
        <div class="aq-hero-stat-num">{{ number_format($counts['total_species']) }} Spesimen</div>
        <div class="aq-hero-stat-chips">
          <span class="aq-hero-chip">KLM: {{ $counts['kalimantan'] }}</span>
          <span class="aq-hero-chip">SLW: {{ $counts['sulawesi'] }}</span>
          <span class="aq-hero-chip">Dunia: {{ $counts['dunia'] }}</span>
          <span class="aq-hero-chip">Gulma: {{ $counts['gulma'] }}</span>
        </div>
      </div>
    </section>

    <section class="aq-bento-card">
      <div class="aq-mini-metric">
        <div>
          <div class="aq-bento-sub" style="margin-top:0; margin-bottom:4px;">Sekuens DNA &amp; Senyawa</div>
          <div class="aq-mini-metric-num">{{ $counts['dna_count'] }} DNA</div>
        </div>
        <a href="{{ route('aquadmin.senyawa.index') }}" class="aq-emerald-badge">{{ $counts['senyawa'] }} PDF Senyawa</a>
      </div>
    </section>
  </div>

  <!-- Column 2: Striped Emerald Pill Bar Chart -->
  <section class="aq-bento-card">
    <div class="aq-bento-head">
      <div>
        <h2 class="aq-bento-title">Distribusi Koleksi &amp; Konten</h2>
        <div class="aq-bento-sub">Jumlah data terverifikasi per modul</div>
      </div>
      <a href="{{ route('species.index') }}" target="_blank" rel="noopener noreferrer" class="aq-arrow-btn" title="Lihat Katalog Publik" aria-label="Lihat Katalog Publik">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
      </a>
    </div>

    <div class="aq-chart-bars" role="img" aria-label="Grafik jumlah data per kategori">
      @foreach($chartBars as $bar)
        <a href="{{ $bar['url'] }}" class="aq-chart-col" title="{{ $bar['full'] }}: {{ $bar['count'] }} data">
          <div class="aq-chart-pill-wrap">
            <div class="aq-chart-pill {{ $bar['count'] === 0 ? 'is-empty' : '' }}" style="height: {{ $bar['height'] }}%;">
              <span class="aq-chart-val">{{ $bar['count'] }}</span>
            </div>
          </div>
          <span class="aq-chart-label">{{ $bar['label'] }}</span>
        </a>
      @endforeach
    </div>

    <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-top:14px; padding-top:12px; border-top:1px solid var(--aq-border); font-size:12px; color:var(--aq-muted);">
      @foreach($chartBars as $bar)
        <span><strong style="color:var(--aq-text);">{{ $bar['full'] }}:</strong> {{ $bar['count'] }}</span>
      @endforeach
    </div>
  </section>

  <!-- Column 3: Region Visibility ON/OFF Control -->
  <section class="aq-bento-card">
    <div class="aq-bento-head">
      <div>
        <h2 class="aq-bento-title">Visibilitas Wilayah</h2>
        <div class="aq-bento-sub">Kontrol akses halaman publik (ON / OFF)</div>
      </div>
    </div>

    <form method="POST" action="{{ route('aquadmin.region-visibility.update') }}">
      @csrf
      <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:14px;">
        @foreach(['kalimantan' => 'Kalimantan', 'sulawesi' => 'Sulawesi', 'dunia' => 'Tanaman Air Dunia', 'gulma' => 'Koleksi Gulma'] as $key => $label)
          <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding:8px 12px; border-radius:12px; background:#F6F8F7; border:1px solid var(--aq-border);">
            <label for="region_{{ $key }}" style="font-size:13px; font-weight:600; color:var(--aq-text); margin:0;">{{ $label }}</label>
            <select id="region_{{ $key }}" name="regions[{{ $key }}]" class="aq-select" style="width:auto; min-height:36px; padding:4px 10px; font-size:12.5px;">
              <option value="1" {{ ($visibility[$key] ?? false) ? 'selected' : '' }}>ON — Publik</option>
              <option value="0" {{ !($visibility[$key] ?? false) ? 'selected' : '' }}>OFF — Terkunci</option>
            </select>
          </div>
        @endforeach
      </div>
      <button type="submit" class="aq-btn aq-btn-primary" style="width:100%;">Simpan Pengaturan Wilayah</button>
    </form>
  </section>
</div>

<!-- Bottom Bento Row -->
<div class="aq-bento-bottom">
  <!-- Recent Publications Table -->
  <section class="aq-bento-card">
    <div class="aq-bento-head">
      <div>
        <h2 class="aq-bento-title">Publikasi Terbaru</h2>
        <div class="aq-bento-sub">Berita riset dan artikel blog terkini</div>
      </div>
      <a href="{{ route('aquadmin.berita.index') }}" class="aq-arrow-btn" title="Lihat Semua Berita" aria-label="Lihat Semua Berita">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
      </a>
    </div>

    <div class="aq-table-wrap">
      <table class="aq-table">
        <thead>
          <tr>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentContent as $item)
            <tr>
              <td><strong>{{ \Illuminate\Support\Str::limit($item['title'], 48) }}</strong></td>
              <td style="white-space:nowrap; color:var(--aq-muted);">{{ $item['date'] ?: '-' }}</td>
              <td>
                <span class="aq-pill {{ $item['type'] === 'Berita' ? 'aq-pill-on' : '' }}" style="{{ $item['type'] === 'Blog' ? 'background:#F4EDE7; color:#9B3E1B;' : '' }}">
                  {{ $item['type'] }}
                </span>
              </td>
              <td>
                <a href="{{ $item['edit_url'] }}" class="aq-btn aq-btn-outline aq-btn-sm">Edit</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="color:var(--aq-muted);">Belum ada berita atau artikel blog.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- Right Stack: Media & Team Summary -->
  <div class="aq-bento-stack">
    <section class="aq-bento-card">
      <div class="aq-bento-head">
        <div>
          <h2 class="aq-bento-title">Multimedia &amp; Publikasi</h2>
          <div class="aq-bento-sub">Total berita, blog &amp; galeri video</div>
        </div>
        <a href="{{ route('aquadmin.galeri.index') }}" class="aq-arrow-btn" title="Kelola Galeri Video" aria-label="Kelola Galeri Video">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
      </div>
      <div class="aq-mini-metric">
        <div class="aq-mini-metric-num">{{ $counts['artikel'] + $counts['blog'] + $counts['galeri'] }} Item</div>
        <span class="aq-emerald-badge">{{ $counts['galeri'] }} Video</span>
      </div>
    </section>

    <section class="aq-bento-card">
      <div class="aq-bento-head">
        <div>
          <h2 class="aq-bento-title">Dewan Pakar &amp; Admin</h2>
          <div class="aq-bento-sub">{{ $counts['member'] }} peneliti &bull; {{ $counts['users'] }} akun admin</div>
        </div>
        <a href="{{ route('aquadmin.cms.members') }}" class="aq-arrow-btn" title="Kelola Member" aria-label="Kelola Member">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
      </div>

      <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
        <div class="aq-avatar-stack">
          @forelse($membersPreview as $m)
            @php
              $words = preg_split('/\s+/', trim((string) $m->nama)) ?: [];
              $initials = strtoupper(substr($words[0] ?? 'H', 0, 1) . substr($words[1] ?? '', 0, 1));
            @endphp
            <span class="aq-avatar-item" title="{{ $m->nama }}">{{ $initials }}</span>
          @empty
            <span class="aq-avatar-item">HI</span>
          @endforelse
          @if($counts['member'] > 4)
            <span class="aq-avatar-item aq-avatar-more">+{{ $counts['member'] - 4 }}</span>
          @endif
        </div>

        <a href="{{ route('aquadmin.accounts.index') }}" class="aq-btn aq-btn-outline aq-btn-sm">Kelola Akun</a>
      </div>
    </section>
  </div>
</div>
@endsection
