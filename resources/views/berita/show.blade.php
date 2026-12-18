@extends('layouts.app')

@section('title', $titleClean . ' — Herbaquatic Indonesia')
@section('hide_header', 'true')

@section('content')
<main class="news-detail-page">
  <!-- Breadcrumb -->
  <div class="news-breadcrumb-bar">
    <div class="container">
      <nav class="news-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}#beranda">Beranda</a>
        <span class="bc-sep">/</span>
        <a href="{{ route('home') }}#berita">Berita Terkini</a>
        <span class="bc-sep">/</span>
        <span class="bc-active">{{ mb_strimwidth($titleClean, 0, 45, '...') }}</span>
      </nav>
    </div>
  </div>

  <article class="news-detail-container">
    <div class="container">
      <div class="news-detail-wrapper">
        
        <!-- Header -->
        <header class="news-detail-header">
          <div class="news-detail-badge-row">
            <span class="news-category-badge">BERITA RISET &amp; KEBIJAKAN</span>
            <span class="news-verify-badge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Warta Terverifikasi</span>
            </span>
          </div>

          <h1 class="news-detail-title">{{ $titleClean }}</h1>

          <div class="news-detail-meta">
            <div class="meta-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="18" y2="10"/></svg>
              <span>{{ $fullDate }}</span>
            </div>
            <span class="meta-dot">•</span>
            <div class="meta-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              <span>Redaksi Herbaquatic (KKP / BRBIH)</span>
            </div>
          </div>
        </header>

        <!-- Featured Media -->
        <div class="news-featured-media">
          <img src="{{ $img }}" alt="{{ $titleClean }}" class="news-featured-img" onerror="this.src='{{ asset('images/news_kkp_inovasi.png') }}'">
        </div>

        <!-- Body Content -->
        <div class="news-detail-body">
          <div class="news-rich-text">
            {!! $article->isi !!}
          </div>
        </div>

        <!-- Footer / Action Navigation -->
        <div class="news-detail-footer">
          <a href="{{ route('home') }}#berita" class="btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Kembali ke Berita Terkini</span>
          </a>
          <a href="{{ route('species.index') }}" class="btn-primary">
            <span>Jelajahi Database Spesies</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>

      </div>
    </div>
  </article>

  <!-- Other News Section -->
  @if($otherNews->isNotEmpty())
  <section class="section-other-news">
    <div class="container">
      <div class="other-news-header">
        <h3>Berita Riset Terkait Lainnya</h3>
        <p>Publikasi dan warta riset perairan tawar nusantara terbaru.</p>
      </div>

      <div class="news-grid">
        @foreach($otherNews as $on)
        <article class="news-card">
          <div class="news-img-box">
            <img src="{{ $on['image'] }}" alt="{{ $on['title'] }}" class="news-img" onerror="this.src='{{ asset('images/news_kkp_inovasi.png') }}'">
            <span class="news-tag-overlay">BERITA RISET</span>
          </div>
          <div class="news-body">
            <span class="news-source-date">{{ $on['date'] }}</span>
            <h4 class="news-card-title">{{ $on['title'] }}</h4>
            <a href="{{ $on['link'] }}" class="news-card-link">
              <span>Baca Selengkapnya</span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
          </div>
        </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif
</main>
@endsection
