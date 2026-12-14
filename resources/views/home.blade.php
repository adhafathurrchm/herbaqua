@extends('layouts.app')

@section('title', 'Herbaquatic Indonesia — Pusat Studi & Konservasi Tumbuhan Air Nusantara')

@section('content')

<!-- ==========================================================================
     SECTION 1: HERO "Tropical Inland Water"
     ========================================================================== -->
<section class="hero-section" id="beranda">
  <div class="hero-aura-1"></div>
  <div class="hero-aura-2"></div>

  <div class="container">
    <div class="hero-grid">

      <!-- Narrative Column -->
      <div class="hero-narrative">
        <div class="tag-badge">
          <span class="dot"></span>
          <span>{{ $heroData['badge_text'] }}</span>
        </div>

        <h1 class="hero-title">
          {{ $heroData['hero_title'] }}
        </h1>

        <p class="hero-lead">
          {{ $heroData['hero_lead'] }}
        </p>

        <!-- Interactive Action Triggers -->
        <div class="hero-actions">
          <a href="{{ $heroData['btn1_url'] }}" class="btn-primary">
            <span>{{ $heroData['btn1_text'] }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>

      <!-- Visual Anchor Column with Dynamic Image Slider -->
      <div class="hero-visual-card" id="heroVisualSlider" aria-label="Galeri Hero Dinamis">
        <div class="hero-slider-container">
          @foreach($heroSlides as $idx => $slide)
          <div class="hero-slide {{ $idx === 0 ? 'active' : '' }}" data-slide="{{ $idx }}">
            <img src="{{ asset('images/' . $slide['gambar']) }}" alt="{{ $slide['judul'] }}" class="hero-image" onerror="this.src='{{ asset('images/hero-slide-1.jpg') }}'">
            <div class="hero-image-overlay">
              <h3 class="hero-overlay-title">{{ $slide['judul'] }}</h3>
              <p class="hero-overlay-desc">{{ $slide['deskripsi'] }}</p>
            </div>
          </div>
          @endforeach
        </div>

        <!-- Slider Navigation Controls & Indicators -->
        <div class="hero-slider-nav" aria-label="Navigasi Galeri Foto">
          <button class="hero-slider-arrow hero-slider-prev" id="heroSlidePrev" aria-label="Foto Sebelumnya" type="button">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
          </button>

          <div class="hero-slider-dots" id="heroSliderDots" role="tablist" aria-label="Pilih foto slide">
            @foreach($heroSlides as $idx => $slide)
            <button class="hero-dot {{ $idx === 0 ? 'active' : '' }}" data-slide-index="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}: {{ $slide['judul'] }}" type="button"></button>
            @endforeach
          </div>

          <button class="hero-slider-arrow hero-slider-next" id="heroSlideNext" aria-label="Foto Berikutnya" type="button">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
          </button>

          <span class="hero-slide-counter" id="heroSlideCounter" aria-live="polite">1 / {{ count($heroSlides) }}</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 2: TENTANG HERBAQUATIC & PETA KEANEKARAGAMAN
     ========================================================================== -->
<section class="section-about" id="tentang">
  <!-- Kinetic Scroll-Scrubbed Marquee -->
  <div class="herbaquatic-marquee-wrap" aria-hidden="true">
    <div class="herbaquatic-marquee-track">
      <span>HERBAQUATIC INDONESIA</span>
      <span class="herbaquatic-marquee-dot">•</span>
      <span>FLORA PERAIRAN NUSANTARA</span>
      <span class="herbaquatic-marquee-dot">•</span>
      <span>BIOSISTEMATIKA &amp; KONSERVASI</span>
      <span class="herbaquatic-marquee-dot">•</span>
      <span>HERBAQUATIC INDONESIA</span>
      <span class="herbaquatic-marquee-dot">•</span>
      <span>FLORA PERAIRAN NUSANTARA</span>
    </div>
  </div>

  <div class="container">
    <div class="about-grid">

      <!-- Narrative Column -->
      <div class="about-narrative">
        <div class="tag-badge">
          <span class="dot dot-green"></span>
          <span>{{ $tentangData['badge_text'] ?? 'DIDIRIKAN 17 AGUSTUS 2019' }}</span>
        </div>

        <h2 class="section-title">{{ $tentangData['judul'] ?? 'Tentang Herbaquatic' }}</h2>

        <p class="about-short-summary">
          {{ $tentangData['ringkasan'] ?? 'Herbaquatic Indonesia merupakan pusat riset biosistematika, repositori herbarium digital, dan konservasi plasma nutfah tumbuhan perairan nusantara yang menyatukan peneliti Badan Riset dan Inovasi Nasional (BRIN), akademisi perguruan tinggi, serta penggiat lingkungan perairan.' }}
        </p>

        <div class="about-lead">
          @if(!empty($tentangData['konten']))
            @if(str_contains($tentangData['konten'], '<br') || str_contains($tentangData['konten'], '<p'))
              {!! $tentangData['konten'] !!}
            @else
              {!! nl2br(e($tentangData['konten'])) !!}
            @endif
          @else
            {!! $aboutData['isi_about'] !!}
          @endif
        </div>

        <!-- Feature Cards: Member Herbaquatic & Visi, Misi & Tujuan -->
        <div class="about-feature-cards" role="tablist" aria-label="Pilihan Sub-Bagian Tentang Herbaquatic">
          <!-- Card 1: Member Herbaquatic -->
          <button type="button" class="feature-card-btn" id="btnCardMembers" data-target="peneliti" title="Klik untuk menampilkan Member Herbaquatic Indonesia">
            <span class="feature-card-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg>
            </span>
            <span class="feature-card-title">Member Herbaquatic</span>
            <span class="feature-card-arrow">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="9 18 15 12 9 6"></polyline>
              </svg>
            </span>
          </button>

          <!-- Card 2: Visi, Misi & Tujuan -->
          <button type="button" class="feature-card-btn" id="btnCardVisiMisi" data-target="visi-misi" title="Klik untuk menampilkan Visi, Misi & Tujuan">
            <span class="feature-card-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="12" cy="12" r="10" />
                <line x1="2" y1="12" x2="22" y2="12" />
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
              </svg>
            </span>
            <span class="feature-card-title">Visi, Misi & Tujuan</span>
            <span class="feature-card-arrow">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="9 18 15 12 9 6"></polyline>
              </svg>
            </span>
          </button>
        </div>
      </div>

      <!-- Archival Card Illustration -->
      <div class="archival-card">
        <div class="archival-header">
          <div class="archival-brand">
            <div class="hi-badge">HI</div>
            <div>
              <div class="archival-title">{{ $tentangData['katalog_judul'] ?? 'Katalog Limnologi Nasional' }}</div>
              <div class="archival-subtitle">{{ $tentangData['katalog_subjudul'] ?? 'Dokumentasi Tumbuhan Air Nusantara' }}</div>
            </div>
          </div>
        </div>

        <!-- Archival Map Coverage Container -->
        <div class="archival-map-box">
          <svg class="map-svg-mockup" viewBox="0 0 400 48" fill="none" stroke="currentColor" stroke-width="1.5">
            <path class="archival-wave-path" d="M20 24 Q 70 8, 120 24 T 220 24 T 320 24 T 380 20" stroke-dasharray="4 4" stroke="var(--color-sage)" />
            <circle class="archival-wave-node" cx="60" cy="22" r="5" fill="var(--color-terracotta)" />
            <circle class="archival-wave-node" cx="160" cy="18" r="6" fill="var(--color-primary-dark)" />
            <circle class="archival-wave-node" cx="260" cy="26" r="5" fill="var(--color-sage)" />
            <circle class="archival-wave-node" cx="350" cy="20" r="5" fill="var(--color-forest)" />
          </svg>
        </div>

        <!-- Regional Quick Indicators (only show regions that are ON) -->
        @php
          $activeRegionsCount = collect(['kalimantan', 'sulawesi', 'dunia', 'gulma'])
            ->filter(fn($r) => $regionVisibility[$r] ?? true)
            ->count();
          $regionalCols = $activeRegionsCount === 3 ? 3 : ($activeRegionsCount === 1 ? 1 : 2);
        @endphp
        <div class="regional-indicators" data-cols="{{ $regionalCols }}">
          @if($regionVisibility['kalimantan'] ?? true)
          <div class="regional-box">
            <div class="region-name">{{ $tentangData['region1_nama'] ?? 'KALIMANTAN' }}</div>
            <div class="region-species">{{ $tentangData['region1_spesies'] ?? 'Bucephalandra' }}</div>
          </div>
          @endif
          @if($regionVisibility['sulawesi'] ?? true)
          <div class="regional-box">
            <div class="region-name">{{ $tentangData['region2_nama'] ?? 'SULAWESI' }}</div>
            <div class="region-species">{{ $tentangData['region2_spesies'] ?? 'Ottelia & Eriocaulon' }}</div>
          </div>
          @endif
          @if($regionVisibility['dunia'] ?? true)
          <div class="regional-box">
            <div class="region-name">{{ $tentangData['region3_nama'] ?? 'DUNIA' }}</div>
            <div class="region-species">{{ $tentangData['region3_spesies'] ?? 'Cryptocoryne sp.' }}</div>
          </div>
          @endif
          @if($regionVisibility['gulma'] ?? true)
          <div class="regional-box">
            <div class="region-name">{{ $tentangData['region4_nama'] ?? 'GULMA' }}</div>
            <div class="region-species">{{ $tentangData['region4_spesies'] ?? 'Koleksi Gulma' }}</div>
          </div>
          @endif
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 3: DEWAN PAKAR & PENELITI ("MEMBER HERBAQUATIC INDONESIA")
     ========================================================================== -->
<section class="section-members" id="peneliti">
  <div class="container">


    <div class="members-intro-box">
      <div>
        <div class="tag-badge" style="margin-bottom: 8px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
          </svg>
          <span>DEWAN PENELITI & KONTRIBUTOR AKADEMIK</span>
        </div>
        <h2 class="section-title">Member Herbaquatic Indonesia</h2>
        <p class="section-subtitle">Kolaborasi para saintis dari Badan Riset dan Inovasi Nasional (BRIN), akademisi perguruan tinggi, serta pengembang sistem informasi tanaman air.</p>
      </div>

      <div class="members-quote-card">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-sage)" stroke-width="2">
          <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.75-2-2-2H4c-1.25 0-2 .75-2 2v6c0 7 1 8 3 10z" />
          <path d="M15 21c3 0 7-1 7-8V5c0-1.25-.75-2-2-2h-4c-1.25 0-2 .75-2 2v6c0 7 1 8 3 10z" />
        </svg>
        <span>"Anggota Herbaquatic Indonesia meliputi semua pecinta tanaman air."</span>
      </div>
    </div>

    <!-- 14 Researchers Grid -->
    <div class="members-grid">
      @foreach($members as $m)
      <div class="member-card {{ $m['col_span'] == 2 ? 'span-2' : '' }}">
        <div>
          <div class="member-top-row">
            <span class="member-num-bubble">{{ $m['no'] }}</span>
            @if($m['badge'])
            <span class="member-badge-tag {{ $m['badge_style'] }}">{{ $m['badge'] }}</span>
            @endif
          </div>

          <h4 class="member-name">{{ $m['name'] }}</h4>
          <p class="member-affiliation">{{ $m['affiliation'] }}</p>
        </div>

        <div class="member-footer-specialty">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10" />
            <polygon points="12 6 12 12 14 14" />
          </svg>
          <span>{{ $m['specialty'] }}</span>
        </div>
      </div>
      @endforeach
    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 4: VISI, MISI & TUJUAN HERBAQUATIC INDONESIA
     ========================================================================== -->
<section class="section-institutional" id="visi-misi">
  <div class="container">


    <div class="section-header-center">
      <div class="section-label">{{ $visiMisiData['label_fondasi'] ?? 'FONDASI KELEMBAGAAN' }}</div>
      <h2 class="section-title">{{ $visiMisiData['judul_utama'] ?? 'Visi, Misi & Tujuan Herbaquatic Indonesia' }}</h2>
      <p class="section-subtitle">{{ $visiMisiData['subjudul'] ?? 'Komitmen ilmiah Herbaquatic Indonesia dalam melestarikan plasma nutfah perairan nusantara.' }}</p>
    </div>

    <div class="institutional-grid">
      <!-- Visi & Misi Card -->
      <div class="institutional-card">
        <div>
          <div class="inst-icon-bubble green">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
            </svg>
          </div>
          <h3 class="inst-card-title">{{ $visiMisiData['card1_judul'] ?? 'Visi & Misi' }}</h3>
          <p class="inst-card-text">
            {!! nl2br(e($visiMisiData['card1_isi'] ?? '')) !!}
          </p>
        </div>
        @if(!empty($visiMisiData['card1_badge']))
        <div class="inst-card-badge green">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="20 6 9 17 4 12" />
          </svg>
          <span>{{ $visiMisiData['card1_badge'] }}</span>
        </div>
        @endif
      </div>

      <!-- Tujuan Card -->
      <div class="institutional-card">
        <div>
          <div class="inst-icon-bubble orange">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10" />
              <line x1="2" y1="12" x2="22" y2="12" />
              <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
            </svg>
          </div>
          <h3 class="inst-card-title">{{ $visiMisiData['card2_judul'] ?? 'Tujuan' }}</h3>
          <p class="inst-card-text">
            {!! nl2br(e($visiMisiData['card2_isi'] ?? '')) !!}
          </p>
        </div>
        @if(!empty($visiMisiData['card2_badge']))
        <div class="inst-card-badge orange">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="12" cy="12" r="10" />
            <polyline points="12 6 12 12 16 14" />
          </svg>
          <span>{{ $visiMisiData['card2_badge'] }}</span>
        </div>
        @endif
      </div>
    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 5: KATALOG KOLEKSI "TUMBUHAN AKUATIK"
     ========================================================================== -->
<section class="section-catalog" id="jelajahi">
  <div id="database-spesies" style="position: relative; top: -80px; height: 0; overflow: hidden; visibility: hidden;"></div>
  <div class="container">

    <div class="catalog-header-row">
      <div class="catalog-title-col">
        <div class="section-label">HERBARIUM & TAKSONOMI DIGITAL</div>
        <h2 class="section-title">TUMBUHAN AKUATIK</h2>
        <p class="section-subtitle">Inventarisasi flora perairan tawar Indonesia yang mencakup data botani, tipe substrat, dan potensi pemanfaatan akuakultur.</p>
      </div>

      <!-- Filter Tabs -->
      <div class="filter-tabs" role="tablist">
        <button type="button" class="filter-btn active" data-region="all" onclick="selectRegion('all')" role="tab">Semua Wilayah</button>
        <button type="button" class="filter-btn" data-region="kalimantan" onclick="selectRegion('kalimantan')" role="tab">Kalimantan</button>
        <button type="button" class="filter-btn" data-region="sulawesi" onclick="selectRegion('sulawesi')" role="tab">Sulawesi</button>
        <button type="button" class="filter-btn" data-region="dunia" onclick="selectRegion('dunia')" role="tab">Dunia</button>
        <button type="button" class="filter-btn" data-region="gulma" onclick="selectRegion('gulma')" role="tab">Gulma</button>
      </div>
    </div>

    <!-- Active Filter Notice Banner -->
    <div class="species-filter-notice" id="speciesFilterNotice" style="display: none;">
      <div style="display: flex; align-items: center; gap: 8px;">
        <span class="dot dot-green"></span>
        <span>Menampilkan Wilayah: <strong id="activeRegionLabel">Kalimantan</strong> (1 Koleksi Terpilih)</span>
      </div>
      <button type="button" class="species-filter-reset-btn" onclick="selectRegion('all')">
        <span>Tampilkan Semua Wilayah (4)</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </button>
    </div>

    <!-- Species Cards Grid -->
    <div class="species-grid" id="speciesContainer">
      @foreach($species as $item)
      @php $isLocked = isset($item['is_visible']) && !$item['is_visible']; @endphp
      <div class="species-card {{ $isLocked ? 'is-locked' : '' }}" data-region="{{ $item['region'] }}" id="card-{{ $item['region'] }}" onclick="handleCardClick(event, '{{ $item['region'] }}')">
        <div class="species-img-box" style="cursor: pointer;" title="Klik untuk menampilkan wilayah {{ ucfirst($item['region']) }} saja">
          @if(!empty($item['image']))
          <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="species-img" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
          <div class="species-no-img" style="display: none;">
            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
              <circle cx="8.5" cy="8.5" r="1.5" />
              <polyline points="21 15 16 10 5 21" />
            </svg>
            <span>Foto Belum Tersedia di Database</span>
          </div>
          @else
          <div class="species-no-img">
            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
              <circle cx="8.5" cy="8.5" r="1.5" />
              <polyline points="21 15 16 10 5 21" />
            </svg>
            <span>Foto Belum Tersedia di Database</span>
          </div>
          @endif
          <span class="species-badge-top">{{ $item['badge'] }}</span>
          <span class="species-status-bottom {{ $item['status_type'] }}">{{ $item['status'] }}</span>
        </div>

        <div class="species-body">
          <div class="species-meta-row">
            <span>Famili: {{ $item['family'] }}</span>
            <span>{{ $item['habit'] }}</span>
          </div>

          <h3 class="species-name" style="cursor: pointer;" title="Klik untuk menampilkan wilayah {{ ucfirst($item['region']) }} saja">
            {{ $item['name'] }}
          </h3>
          <p class="species-desc">{{ $item['description'] }}</p>

          <!-- Parameters Grid -->
          <div class="species-params-grid">
            @foreach($item['params'] as $param)
            <div class="param-item">
              <span class="param-label">{{ $param['label'] }}</span>
              <span class="param-value">{{ $param['value'] }}</span>
            </div>
            @endforeach
          </div>

          @if(!empty($item['is_visible']) || !isset($item['is_visible']))
          <a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="species-action-link" title="{{ $item['db_title'] ?? 'Lihat Data Morfologi Lengkap' }}">
            <span>Lihat Data Morfologi Lengkap</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <polyline points="9 18 15 12 9 6" />
            </svg>
          </a>
          @else
          <span class="species-action-link is-disabled" aria-disabled="true" title="Koleksi sedang dalam tahap kurasi">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
              <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
            <span>Belum Tersedia</span>
          </span>
          @endif
        </div>
      </div>
      @endforeach
    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 6: GALERI VIDEO DARI DATABASE
     ========================================================================== -->
<section class="section-gallery" id="galeri">
  <div class="container">

    <div class="gallery-top-row">
      <div>
        <div class="section-label">{{ $galeriSettings['label_bagian'] ?? 'MULTIMEDIA & DOKUMENTASI' }}</div>
        <h2 class="section-title">{{ $galeriSettings['judul_bagian'] ?? 'Galeri Video Riset' }}</h2>
        <p class="section-subtitle">{{ $galeriSettings['subjudul_bagian'] ?? 'Dokumentasi video ekspedisi habitat perairan liar, webinar, dan biosistematika tanaman air Nusantara.' }}</p>
      </div>
      @if(count($videoGallery) > 0)
      <div style="display: flex; align-items: center;">
        <span class="group-counter" style="background: rgba(19, 75, 53, 0.08); color: var(--color-forest); padding: 8px 18px; border-radius: var(--radius-full); font-weight: 600; font-size: 13.5px;">
          <span class="video-count-num" data-target="{{ count($videoGallery) }}">{{ count($videoGallery) }}</span> Video Tersedia
        </span>
      </div>
      @endif
    </div>

    <!-- Video Gallery Grid (Hanya Video dari Database) -->
    <div class="gallery-group" id="galleryVideosGroup">
      <div class="videos-grid">
        @forelse($videoGallery as $v)
        <article class="video-card"
          data-video-src="{{ $v['embed_url'] }}"
          data-video-title="{{ $v['title'] }}"
          data-video-tipe="{{ $v['tipe'] }}"
          data-video-author="{{ $v['author'] ?? 'Herbaquatic Indonesia' }}">
          <div class="video-thumb-container">
            @if(!empty($v['thumb']))
            <img src="{{ $v['thumb'] }}" alt="{{ $v['title'] }}" class="video-thumb-img" loading="lazy" onerror="this.src='https://img.youtube.com/vi/{{ $v['id'] ?? '' }}/hqdefault.jpg'">
            @else
            <video src="{{ $v['embed_url'] }}" class="video-thumb-img" muted preload="metadata"></video>
            @endif

            <!-- Dark gradient overlay -->
            <div class="video-thumb-overlay"></div>

            <!-- Top Badges -->
            <div class="video-card-badges">
              <span class="video-badge-type {{ $v['tipe'] === 'mp4' ? 'badge-mp4' : 'badge-youtube' }}">
                @if($v['tipe'] === 'mp4')
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polygon points="23 7 16 12 23 17 23 7" />
                  <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
                </svg>
                <span>MP4 Lokal</span>
                @else
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                </svg>
                <span>YouTube</span>
                @endif
              </span>
              <span class="video-badge-duration">{{ $v['duration'] }}</span>
            </div>

            <!-- Pulsing Play Button -->
            <button class="video-play-btn" type="button" aria-label="Putar video {{ $v['title'] }}">
              <span class="play-pulse-ring"></span>
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <polygon points="5 3 19 12 5 21 5 3" />
              </svg>
            </button>
          </div>

          <div class="video-card-info">
            <span class="video-meta-category">{{ $v['category'] }}</span>
            <h4 class="video-card-title">{{ $v['title'] }}</h4>
            <div class="video-card-footer">
              <span class="video-author-tag">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                  <circle cx="12" cy="7" r="4" />
                </svg>
                <span>{{ $v['author'] ?? 'Herbaquatic' }}</span>
              </span>
              <span class="video-watch-cta">
                <span>Putar Video</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="9 18 15 12 9 6" />
                </svg>
              </span>
            </div>
          </div>
        </article>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 48px; background: rgba(0,0,0,0.02); border-radius: 12px; border: 1px dashed rgba(0,0,0,0.1);">
          <p style="color: var(--color-text-muted); font-size: 15px; margin: 0;">Belum ada data video pada database galeri.</p>
        </div>
        @endforelse
      </div>
    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 7: BERITA TERKINI & RISET
     ========================================================================== -->
<section class="section-news" id="berita">
  <div class="container">

    <div class="section-header-center">
      <div class="section-label">{{ $beritaSettings['label_bagian'] ?? 'INFORMASI & KEBIJAKAN RISET' }}</div>
      <h2 class="section-title">{{ $beritaSettings['judul_bagian'] ?? 'BERITA TERKINI' }}</h2>
      <p class="section-subtitle">{{ $beritaSettings['subjudul_bagian'] ?? 'Kabar pengembangan riset budidaya, regulasi pemerintah, dan inovasi flora perairan air tawar.' }}</p>
      <div class="news-badge-ribbon">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="20 6 9 17 4 12" />
        </svg>
        <span>Warta Terverifikasi KKP & BRBIH</span>
      </div>
    </div>

    <!-- Articles Grid -->
    <div class="news-grid">
      @foreach($news as $article)
      <article class="news-card" data-news-id="{{ $article['id'] }}">
        <div class="news-img-box">
          <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="news-img" onerror="this.src='{{ asset('images/news_kkp_inovasi.png') }}'" loading="lazy">
          <span class="news-tag-overlay">{{ $article['category'] }}</span>
        </div>

        <div class="news-body">
          <span class="news-source-date">{{ $article['tag'] }}</span>
          <h3 class="news-card-title">{{ $article['title'] }}</h3>
          <p class="news-card-excerpt">{{ $article['excerpt'] }}</p>

          <a href="{{ $article['link'] }}" class="news-card-link open-news-modal-btn" data-news-id="{{ $article['id'] }}">
            <span>Baca Selengkapnya</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="5" y1="12" x2="19" y2="12" />
              <polyline points="12 5 19 12 12 19" />
            </svg>
          </a>
        </div>
      </article>
      @endforeach
    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 7B: BLOG & CERITA LAPANGAN
     ========================================================================== -->
<section class="section-blog" id="blog">
  <div class="container">

    <div class="blog-header-row">
      <div>
        <div class="section-label">{{ $blogSettings['label_bagian'] ?? 'JURNAL LAPANGAN & CERITA' }}</div>
        <h2 class="section-title">{{ $blogSettings['judul_bagian'] ?? 'Blog & Cerita Herbaquatic' }}</h2>
        <p class="section-subtitle">{{ $blogSettings['subjudul_bagian'] ?? 'Kisah ekspedisi habitat, catatan lapangan peneliti, serta pengalaman konservasi tumbuhan air Nusantara.' }}</p>
      </div>
      <a href="{{ route('blog.index') }}" class="btn-secondary" title="Lihat seluruh cerita blog">
        <span>Semua Cerita Blog</span>
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <line x1="5" y1="12" x2="19" y2="12" />
          <polyline points="12 5 19 12 12 19" />
        </svg>
      </a>
    </div>

    <div class="blog-grid">
      @foreach($blogs as $story)
      <article class="blog-card">
        <div class="blog-img-box">
          <img src="{{ $story['image'] }}" alt="{{ $story['title'] }}" class="blog-img" onerror="this.src='{{ asset('images/hero-slide-1.jpg') }}'" loading="lazy">
          <span class="blog-cat-badge">{{ $story['category'] }}</span>
        </div>

        <div class="blog-body">
          <div class="blog-meta-row">
            <span class="blog-meta-author">{{ $story['author'] }}</span>
            <span>•</span>
            <span>{{ $story['date'] }}</span>
          </div>

          <h3 class="blog-card-title">{{ $story['title'] }}</h3>
          <p class="blog-card-excerpt">{{ $story['excerpt'] }}</p>

          <a href="{{ $story['link'] }}" class="blog-card-link">
            <span>Baca Cerita</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="5" y1="12" x2="19" y2="12" />
              <polyline points="12 5 19 12 12 19" />
            </svg>
          </a>
        </div>
      </article>
      @endforeach
    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 8: CALL TO ACTION KOMUNITAS & RISET
     ========================================================================== -->
<section class="section-cta">
  <div class="cta-ambient-shape-1"></div>
  <div class="cta-ambient-shape-2"></div>

  <div class="container">
    <div class="cta-inner-box">
      <div class="cta-pill">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
        </svg>
        <span>AKSELERASI KONSERVASI PERAIRAN DARAT</span>
      </div>

      <h2 class="cta-title">
        Bergabung dalam Forum &amp;<br>Pertukaran Data Biodiversitas Air
      </h2>

      <p class="cta-text">
        Apakah Anda seorang peneliti, pegiat konservasi, mahasiswa, atau hobiis akuatik? Kontribusikan catatan lapangan, spesimen herbaria, atau telusuri koleksi kami untuk memperkaya khazanah flora perairan Indonesia.
      </p>

      <div class="cta-buttons-row">
        <a href="#database-spesies" class="btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <circle cx="12" cy="12" r="10" />
            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
          </svg>
          <span>Akses Portal Spesies Herbaquatic</span>
        </a>
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=herbaquaticindonesia@gmail.com" target="_blank" rel="noopener noreferrer" class="btn-white">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
            <polyline points="22,6 12,13 2,6" />
          </svg>
          <span>Hubungi Tim Herbaquatic Indonesia</span>
        </a>
      </div>

      <div class="cta-footer-note">
        Herbaquatic Indonesia • Kolaborasi Ilmiah Peneliti dan Dosen Nasional • Diluncurkan sejak 17 Agustus 2019
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     LIGHTBOX MODAL PEMBACA BERITA LENGKAP
     ========================================================================== -->
<div id="news-lightbox-modal" class="news-modal-overlay" aria-hidden="true" data-lenis-prevent>
  <div class="news-modal-backdrop"></div>
  <div class="news-modal-wrapper">
    <div class="news-modal-header">
      <div class="news-modal-meta">
        <span class="news-modal-badge" id="modalNewsCategory">BERITA RISET</span>
        <span class="news-modal-date" id="modalNewsDate"></span>
      </div>
      <button id="news-modal-close" class="news-modal-close" type="button" aria-label="Tutup jendela berita">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>
    <div class="news-modal-body">
      <h2 id="modalNewsTitle" class="news-modal-title"></h2>
      <div class="news-modal-image-wrapper">
        <img id="modalNewsImage" src="" alt="" class="news-modal-image" onerror="this.src='{{ asset('images/news_kkp_inovasi.png') }}'">
      </div>
      <div id="modalNewsContent" class="news-modal-text"></div>
    </div>
    <div class="news-modal-footer">
      <a id="modalNewsPermalink" href="#" class="btn-primary" target="_blank" rel="noopener">
        <span>Buka di Halaman Penuh</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
          <polyline points="15 3 21 3 21 9" />
          <line x1="10" y1="14" x2="21" y2="3" />
        </svg>
      </a>
      <button type="button" class="btn-secondary" id="modalNewsCloseBtn">
        <span>Tutup</span>
      </button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
  let currentActiveRegion = 'all';

  function handleCardClick(event, region) {
    // If the click is on the action link, allow standard navigation without filtering
    if (event.target.closest('.species-action-link')) {
      return;
    }

    // Toggle: if the clicked card is already isolated, return to 'all', otherwise isolate the region
    if (currentActiveRegion === region) {
      selectRegion('all');
    } else {
      selectRegion(region);
    }
  }

  function selectRegion(region) {
    currentActiveRegion = region;

    // 1. Update filter tab buttons
    document.querySelectorAll('.filter-tabs .filter-btn').forEach(btn => {
      const btnRegion = btn.getAttribute('data-region');
      if (btnRegion === region) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });

    // 2. Filter species cards
    const container = document.getElementById('speciesContainer');
    const cards = document.querySelectorAll('.species-card');

    cards.forEach(card => {
      const cardRegion = card.getAttribute('data-region');
      if (region === 'all' || cardRegion === region) {
        card.style.display = 'flex';
        if (region !== 'all') {
          card.classList.add('is-selected');
        } else {
          card.classList.remove('is-selected');
        }
      } else {
        card.style.display = 'none';
        card.classList.remove('is-selected');
      }
    });

    // 3. Grid container styling (centered when single card)
    if (container) {
      if (region !== 'all') {
        container.classList.add('filtered-single');
      } else {
        container.classList.remove('filtered-single');
      }
    }

    // 4. Update banner notice
    const notice = document.getElementById('speciesFilterNotice');
    const labelSpan = document.getElementById('activeRegionLabel');
    if (notice) {
      if (region === 'all') {
        notice.style.display = 'none';
      } else {
        notice.style.display = 'flex';
        const regionNames = {
          'kalimantan': 'Endemik Kalimantan',
          'sulawesi': 'Endemik Sulawesi',
          'dunia': 'Koleksi Tanaman Dunia',
          'gulma': 'Koleksi Tanaman Gulma'
        };
        if (labelSpan) {
          labelSpan.textContent = regionNames[region] || (region.charAt(0).toUpperCase() + region.slice(1));
        }
      }
    }

    if (window.refreshMobilePeekGrids) {
      window.refreshMobilePeekGrids();
    }

    if (window.ScrollTrigger) {
      setTimeout(() => window.ScrollTrigger.refresh(), 60);
    }
  }

  // Handle URL query parameters or hash on initial page load
  document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const regionParam = urlParams.get('region');
    if (regionParam && ['kalimantan', 'sulawesi', 'dunia', 'komersial'].includes(regionParam.toLowerCase())) {
      const normalizedRegion = regionParam.toLowerCase() === 'komersial' ? 'dunia' : regionParam.toLowerCase();
      selectRegion(normalizedRegion);
    }

    // ========================================================================
    // LOGIKA MODAL LIGHTBOX BERITA TERKINI DARI DATABASE
    // ========================================================================
    const newsArticles = @json($news);
    const newsModal = document.getElementById('news-lightbox-modal');
    const modalNewsTitle = document.getElementById('modalNewsTitle');
    const modalNewsDate = document.getElementById('modalNewsDate');
    const modalNewsCategory = document.getElementById('modalNewsCategory');
    const modalNewsImage = document.getElementById('modalNewsImage');
    const modalNewsContent = document.getElementById('modalNewsContent');
    const modalNewsPermalink = document.getElementById('modalNewsPermalink');
    const newsCloseBtn = document.getElementById('news-modal-close');
    const newsCloseSecondaryBtn = document.getElementById('modalNewsCloseBtn');
    const newsBackdrop = document.querySelector('.news-modal-backdrop');

    function openNewsModal(newsId) {
      const article = newsArticles.find(n => String(n.id) === String(newsId));
      if (!article || !newsModal) return;

      modalNewsTitle.textContent = article.title;
      modalNewsDate.textContent = article.full_date || article.tag;
      modalNewsCategory.textContent = article.category || 'BERITA RISET';
      modalNewsImage.src = article.image;
      modalNewsImage.alt = article.title;
      modalNewsContent.innerHTML = article.content || ('<p>' + article.excerpt + '</p>');
      modalNewsPermalink.href = article.link;

      newsModal.classList.add('active');
      newsModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (window.herbaquaticLenis) window.herbaquaticLenis.stop();
    }

    function closeNewsModal() {
      if (!newsModal) return;
      newsModal.classList.remove('active');
      newsModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      if (window.herbaquaticLenis) window.herbaquaticLenis.start();
    }

    document.querySelectorAll('.open-news-modal-btn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        // Klik kiri normal tanpa shortcut buka di tab baru
        if (e.button === 0 && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
          e.preventDefault();
          const newsId = this.getAttribute('data-news-id');
          openNewsModal(newsId);
        }
      });
    });

    if (newsCloseBtn) newsCloseBtn.addEventListener('click', closeNewsModal);
    if (newsCloseSecondaryBtn) newsCloseSecondaryBtn.addEventListener('click', closeNewsModal);
    if (newsBackdrop) newsBackdrop.addEventListener('click', closeNewsModal);

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && newsModal && newsModal.classList.contains('active')) {
        closeNewsModal();
      }
    });

    // ========================================================================
    // HERO DYNAMIC CARD SLIDER (hero-slide-1.jpg, laut.jpg, laut2.jpg)
    // ========================================================================
    (function initHeroSlider() {
      const slider = document.getElementById('heroVisualSlider');
      if (!slider) return;

      const slides = slider.querySelectorAll('.hero-slide');
      const dots = slider.querySelectorAll('.hero-dot');
      const counter = document.getElementById('heroSlideCounter');
      const prevBtn = document.getElementById('heroSlidePrev');
      const nextBtn = document.getElementById('heroSlideNext');

      if (!slides.length) return;

      let currentIndex = 0;
      let autoTimer = null;
      const slideDuration = 4500; // 4.5 detik per rotasi

      function showSlide(index) {
        if (index < 0) {
          currentIndex = slides.length - 1;
        } else if (index >= slides.length) {
          currentIndex = 0;
        } else {
          currentIndex = index;
        }

        slides.forEach((slide, idx) => {
          if (idx === currentIndex) {
            slide.classList.add('active');
          } else {
            slide.classList.remove('active');
          }
        });

        dots.forEach((dot, idx) => {
          if (idx === currentIndex) {
            dot.classList.add('active');
            dot.setAttribute('aria-selected', 'true');
          } else {
            dot.classList.remove('active');
            dot.setAttribute('aria-selected', 'false');
          }
        });

        if (counter) {
          counter.textContent = `${currentIndex + 1} / ${slides.length}`;
        }
      }

      function startAutoPlay() {
        stopAutoPlay();
        autoTimer = setInterval(() => {
          showSlide(currentIndex + 1);
        }, slideDuration);
      }

      function stopAutoPlay() {
        if (autoTimer) {
          clearInterval(autoTimer);
          autoTimer = null;
        }
      }

      // Next / Prev listeners
      if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
          e.preventDefault();
          showSlide(currentIndex + 1);
          startAutoPlay();
        });
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
          e.preventDefault();
          showSlide(currentIndex - 1);
          startAutoPlay();
        });
      }

      // Dot buttons listeners
      dots.forEach((dot) => {
        dot.addEventListener('click', function(e) {
          e.preventDefault();
          const targetIndex = parseInt(this.getAttribute('data-slide-index'), 10);
          if (!isNaN(targetIndex)) {
            showSlide(targetIndex);
            startAutoPlay();
          }
        });
      });

      // Pause on hover
      slider.addEventListener('mouseenter', stopAutoPlay);
      slider.addEventListener('mouseleave', startAutoPlay);

      // Keyboard navigation when user interacts with slider
      slider.setAttribute('tabindex', '0');
      slider.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
          e.preventDefault();
          showSlide(currentIndex - 1);
          startAutoPlay();
        } else if (e.key === 'ArrowRight') {
          e.preventDefault();
          showSlide(currentIndex + 1);
          startAutoPlay();
        }
      });

      // Touch swipe support for mobile/tablet
      let touchStartX = 0;
      let touchEndX = 0;
      slider.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
      }, {
        passive: true
      });

      slider.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        if (touchEndX < touchStartX - 40) {
          showSlide(currentIndex + 1);
          startAutoPlay();
        } else if (touchEndX > touchStartX + 40) {
          showSlide(currentIndex - 1);
          startAutoPlay();
        }
      }, {
        passive: true
      });

      // Initialize
      showSlide(0);
      startAutoPlay();
    })();

    // ========================================================================
    // SCROLL-DRIVEN INTERACTION ENGINE (Lenis + GSAP 3 ScrollTrigger)
    // ========================================================================
    (function initScrollInteractions() {
      if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

      gsap.registerPlugin(ScrollTrigger);

      const mm = gsap.matchMedia();

      mm.add('(prefers-reduced-motion: no-preference)', () => {
        // 1. Setup Lenis Smooth Inertial Scroll sinkron dengan GSAP
        let lenis = null;
        let lenisTickerFn = null;
        if (typeof Lenis !== 'undefined') {
          lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
          });
          window.herbaquaticLenis = lenis;
          lenis.on('scroll', ScrollTrigger.update);
          lenisTickerFn = (time) => lenis.raf(time * 1000);
          gsap.ticker.add(lenisTickerFn);
          gsap.ticker.lagSmoothing(0);
        }

        // 2. SECTION 1: Hero Entrance (On Load)
        gsap.from('.hero-narrative .tag-badge, .hero-narrative .hero-title, .hero-narrative .hero-lead, .hero-narrative .hero-actions', {
          y: 36,
          opacity: 0,
          duration: 0.85,
          stagger: 0.1,
          ease: 'power3.out',
          clearProps: 'transform,opacity',
        });

        gsap.from('.hero-visual-card', {
          y: 48,
          scale: 0.96,
          opacity: 0,
          duration: 0.95,
          delay: 0.15,
          ease: 'power3.out',
          clearProps: 'transform,opacity',
        });

        // 3. SECTION 2: Scroll-Scrubbed Kinetic Marquee + Archival Wave Draw
        gsap.fromTo(
          '.herbaquatic-marquee-track',
          { xPercent: 4 },
          {
            xPercent: -24,
            ease: 'none',
            scrollTrigger: {
              trigger: '#tentang',
              start: 'top bottom',
              end: 'bottom top',
              scrub: 1,
            },
          }
        );

        const wavePath = document.querySelector('.archival-wave-path');
        if (wavePath && typeof wavePath.getTotalLength === 'function') {
          const pathLen = wavePath.getTotalLength();
          gsap.set(wavePath, { strokeDasharray: pathLen, strokeDashoffset: pathLen });
          gsap.to(wavePath, {
            strokeDashoffset: 0,
            ease: 'none',
            scrollTrigger: {
              trigger: '.archival-card',
              start: 'top 85%',
              end: 'center 55%',
              scrub: 1,
            },
          });
        }

        gsap.fromTo(
          '.archival-wave-node',
          { scale: 0, opacity: 0 },
          {
            scale: 1,
            opacity: 1,
            duration: 0.55,
            stagger: 0.12,
            transformOrigin: 'center center',
            ease: 'back.out(1.7)',
            scrollTrigger: {
              trigger: '.archival-card',
              start: 'top 85%',
              end: 'bottom 15%',
              toggleActions: 'play reverse play reverse',
            },
          }
        );

        gsap.fromTo(
          '.archival-card',
          { y: 40, opacity: 0 },
          {
            y: 0,
            opacity: 1,
            duration: 0.8,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '.archival-card',
              start: 'top 88%',
              end: 'bottom 12%',
              toggleActions: 'play reverse play reverse',
            },
          }
        );

        gsap.fromTo(
          '.regional-box',
          { y: 20, opacity: 0 },
          {
            y: 0,
            opacity: 1,
            duration: 0.6,
            stagger: 0.09,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '.regional-indicators',
              start: 'top 90%',
              end: 'bottom 10%',
              toggleActions: 'play reverse play reverse',
            },
          }
        );

        // Helper untuk batch bidirectional (aktif saat scroll ke bawah & ke atas)
        function createBidirectionalBatch(selector, yOffset = 34) {
          const items = gsap.utils.toArray(selector);
          if (!items.length) return;
          gsap.set(items, { y: yOffset, opacity: 0 });
          ScrollTrigger.batch(items, {
            start: 'top 90%',
            end: 'bottom 10%',
            onEnter: (batch) => {
              gsap.to(batch, {
                y: 0,
                opacity: 1,
                duration: 0.65,
                stagger: 0.08,
                ease: 'power3.out',
                overwrite: true,
                onComplete: () => gsap.set(batch, { clearProps: 'transform' }),
              });
            },
            onLeave: (batch) => {
              gsap.to(batch, {
                y: -24,
                opacity: 0,
                duration: 0.35,
                stagger: 0.04,
                ease: 'power2.in',
                overwrite: true,
              });
            },
            onEnterBack: (batch) => {
              gsap.to(batch, {
                y: 0,
                opacity: 1,
                duration: 0.65,
                stagger: 0.08,
                ease: 'power3.out',
                overwrite: true,
                onComplete: () => gsap.set(batch, { clearProps: 'transform' }),
              });
            },
            onLeaveBack: (batch) => {
              gsap.to(batch, {
                y: yOffset,
                opacity: 0,
                duration: 0.35,
                stagger: 0.04,
                ease: 'power2.in',
                overwrite: true,
              });
            },
          });
        }

        // 4. SECTION 3 & 4: Member Cards & Visi Misi Cards
        createBidirectionalBatch('.member-card', 30);
        createBidirectionalBatch('.institutional-card', 36);

        // 5. SECTION 5: Katalog Koleksi Tumbuhan Akuatik
        createBidirectionalBatch('.species-card', 38);

        // 6. SECTION 6: Galeri Video Count-Up & Card Stagger
        const videoCountEl = document.querySelector('.video-count-num');
        if (videoCountEl) {
          const target = Number(videoCountEl.dataset.target) || 0;
          const runVideoCount = () => {
            const counter = { val: 0 };
            gsap.to(counter, {
              val: target,
              duration: 1.2,
              ease: 'power2.out',
              onUpdate: () => {
                videoCountEl.textContent = Math.round(counter.val);
              },
            });
          };
          ScrollTrigger.create({
            trigger: videoCountEl,
            start: 'top 92%',
            end: 'bottom 8%',
            onEnter: runVideoCount,
            onEnterBack: runVideoCount,
          });
        }

        createBidirectionalBatch('.video-card', 36);

        // 7. SECTION 7: Berita Terkini Stagger
        createBidirectionalBatch('.news-card', 36);

        // 7B. SECTION 7B: Blog & Cerita Stagger
        gsap.fromTo(
          '.blog-header-row',
          { y: 26, opacity: 0 },
          {
            y: 0,
            opacity: 1,
            duration: 0.7,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '.section-blog',
              start: 'top 88%',
              end: 'bottom 12%',
              toggleActions: 'play reverse play reverse',
            },
          }
        );
        createBidirectionalBatch('.blog-card', 36);

        // 8. SECTION 8: CTA Banner Scale-In & Counter-Parallax Ambient Shapes
        gsap.fromTo(
          '.cta-inner-box',
          { scale: 0.96, y: 28, opacity: 0 },
          {
            scale: 1,
            y: 0,
            opacity: 1,
            duration: 0.8,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '.section-cta',
              start: 'top 86%',
              end: 'bottom 14%',
              toggleActions: 'play reverse play reverse',
            },
          }
        );

        return () => {
          if (lenisTickerFn) {
            gsap.ticker.remove(lenisTickerFn);
          }
          if (lenis) {
            lenis.destroy();
            if (window.herbaquaticLenis === lenis) {
              window.herbaquaticLenis = null;
            }
          }
        };
      });

      // Desktop-only multi-layer parallax (Guardrail: ringan di mobile)
      mm.add('(prefers-reduced-motion: no-preference) and (min-width: 992px)', () => {
          gsap.to('.hero-aura-1', {
            yPercent: -16,
            ease: 'none',
            scrollTrigger: {
              trigger: '.hero-section',
              start: 'top top',
              end: 'bottom top',
              scrub: 1.2,
            },
          });

          gsap.to('.hero-aura-2', {
            yPercent: 18,
            ease: 'none',
            scrollTrigger: {
              trigger: '.hero-section',
              start: 'top top',
              end: 'bottom top',
              scrub: 1.2,
            },
          });

          gsap.to('.hero-visual-card', {
            y: -36,
            ease: 'none',
            scrollTrigger: {
              trigger: '.hero-section',
              start: 'top top',
              end: 'bottom top',
              scrub: 1,
            },
          });

          gsap.fromTo(
            '.cta-ambient-shape-1',
            { y: 35 },
            {
              y: -35,
              ease: 'none',
              scrollTrigger: {
                trigger: '.section-cta',
                start: 'top bottom',
                end: 'bottom top',
                scrub: 1,
              },
            }
          );

          gsap.fromTo(
            '.cta-ambient-shape-2',
            { y: -30 },
            {
              y: 30,
              ease: 'none',
              scrollTrigger: {
                trigger: '.section-cta',
                start: 'top bottom',
                end: 'bottom top',
                scrub: 1,
              },
            }
          );
        });
    })();
  });
</script>
@endpush

@push('styles')
<style>
  /* Feature Cards: Member Herbaquatic & Visi, Misi & Tujuan */
  .about-feature-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
    align-items: center;
  }

  .feature-card-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 18px;
    background-color: var(--color-bg-tint, #EFECE6);
    border: 1.5px solid rgba(8, 43, 30, 0.12);
    border-radius: var(--radius-lg, 12px);
    cursor: pointer;
    font-family: inherit;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 2px 6px rgba(8, 43, 30, 0.04);
    user-select: none;
    text-decoration: none;
  }

  .feature-card-btn:hover {
    background-color: #FFFFFF;
    border-color: var(--color-forest, #2D6A4F);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(8, 43, 30, 0.12);
  }

  .feature-card-btn .feature-card-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background-color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-terracotta, #BD532A);
    flex-shrink: 0;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  }

  .feature-card-btn:hover .feature-card-icon {
    background-color: var(--color-forest, #2D6A4F);
    color: #FFFFFF;
  }

  .feature-card-btn .feature-card-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--color-forest-dark, #163B2B);
    letter-spacing: -0.01em;
    white-space: nowrap;
  }

  .feature-card-btn .feature-card-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-sage, #749F82);
    margin-left: 2px;
    transition: transform 0.2s ease, color 0.2s ease;
  }

  .feature-card-btn:hover .feature-card-arrow {
    color: var(--color-forest, #2D6A4F);
    transform: translateX(3px);
  }

  .feature-card-btn.active {
    background: linear-gradient(135deg, var(--color-primary-dark, #12372A) 0%, var(--color-forest, #2D6A4F) 100%) !important;
    border-color: var(--color-forest, #2D6A4F) !important;
    box-shadow: 0 6px 20px rgba(8, 43, 30, 0.24) !important;
    transform: translateY(-2px);
  }

  .feature-card-btn.active .feature-card-icon {
    background: rgba(255, 255, 255, 0.2) !important;
    color: #FFFFFF !important;
  }

  .feature-card-btn.active .feature-card-title {
    color: #FFFFFF !important;
  }

  .feature-card-btn.active .feature-card-arrow {
    color: #FFFFFF !important;
    transform: translateX(3px);
  }
</style>
@endpush