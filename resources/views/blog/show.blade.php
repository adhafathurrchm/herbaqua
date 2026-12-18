@extends('layouts.app')

@section('title', $story['title'] . ' — Blog Herbaquatic Indonesia')
@section('hide_header', 'true')

@section('content')
<main class="news-detail-page">
  <div class="news-breadcrumb-bar">
    <div class="container">
      <nav class="news-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}#beranda">Beranda</a>
        <span class="bc-sep">/</span>
        <a href="{{ route('blog.index') }}">Blog &amp; Cerita</a>
        <span class="bc-sep">/</span>
        <span class="bc-active">{{ mb_strimwidth($story['title'], 0, 45, '...') }}</span>
      </nav>
    </div>
  </div>

  <article class="news-detail-container">
    <div class="container">
      <div class="news-detail-wrapper">

        <header class="news-detail-header">
          <div class="news-detail-badge-row">
            <span class="news-category-badge">{{ strtoupper($story['category']) }}</span>
          </div>

          <h1 class="news-detail-title">{{ $story['title'] }}</h1>

          <div class="news-detail-meta">
            <div class="meta-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="18" y2="10"/></svg>
              <span>{{ $story['date'] }}</span>
            </div>
            <span class="meta-dot">•</span>
            <div class="meta-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              <span>{{ $story['author'] }}</span>
            </div>
          </div>
        </header>

        <div class="news-featured-media">
          <img src="{{ $story['image'] }}" alt="{{ $story['title'] }}" class="news-featured-img" onerror="this.src='{{ asset('images/hero-slide-1.jpg') }}'">
        </div>

        <div class="news-detail-body">
          <div class="news-rich-text">
            {!! $story['content'] !!}
          </div>
        </div>

        <div class="news-detail-footer" style="justify-content: flex-start;">
          <a href="{{ route('home') }}#blog" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Kembali</span>
          </a>
        </div>

      </div>
    </div>
  </article>

  @if($otherBlogs->isNotEmpty())
  <section class="section-other-news">
    <div class="container">
      <div class="other-news-header">
        <h3>Cerita Blog Lainnya</h3>
        <p>Kisah ekspedisi dan catatan penelitian terbaru dari kontributor Herbaquatic Indonesia.</p>
      </div>

      <div class="blog-grid">
        @foreach($otherBlogs as $ob)
        <article class="blog-card" style="background: #FFFFFF;">
          <div class="blog-img-box">
            <img src="{{ $ob['image'] }}" alt="{{ $ob['title'] }}" class="blog-img" onerror="this.src='{{ asset('images/hero-slide-1.jpg') }}'">
            <span class="blog-cat-badge">{{ $ob['category'] }}</span>
          </div>
          <div class="blog-body">
            <div class="blog-meta-row">
              <span class="blog-meta-author">{{ $ob['author'] }}</span>
              <span>•</span>
              <span>{{ $ob['date'] }}</span>
            </div>
            <h4 class="blog-card-title">{{ $ob['title'] }}</h4>
            <a href="{{ $ob['link'] }}" class="blog-card-link">
              <span>Baca Cerita</span>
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

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof gsap === 'undefined') return;
    if (typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
    }
    const mm = gsap.matchMedia();
    mm.add('(prefers-reduced-motion: no-preference)', () => {
      gsap.from('.news-detail-header > *', {
        y: 20,
        opacity: 0,
        duration: 0.6,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform'
      });

      gsap.from('.news-featured-media', {
        y: 26,
        opacity: 0,
        duration: 0.7,
        delay: 0.18,
        ease: 'power3.out',
        clearProps: 'transform'
      });

      gsap.from('.news-detail-body', {
        y: 22,
        opacity: 0,
        duration: 0.65,
        delay: 0.28,
        ease: 'power3.out',
        clearProps: 'transform'
      });

      if (typeof ScrollTrigger !== 'undefined') {
        const cards = gsap.utils.toArray('.section-other-news .blog-card');
        if (cards.length) {
          gsap.from(cards, {
            y: 34,
            opacity: 0,
            duration: 0.65,
            stagger: 0.08,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
              trigger: '.section-other-news',
              start: 'top 88%',
              once: true
            }
          });
        }
      }
    });
  });
</script>
@endpush
