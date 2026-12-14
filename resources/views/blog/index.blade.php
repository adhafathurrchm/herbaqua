@extends('layouts.app')

@section('title', 'Blog & Cerita — Herbaquatic Indonesia')

@push('styles')
<style>
  .blog-index-page {
    background-color: var(--color-bg-light);
    min-height: 80vh;
    padding-bottom: 90px;
  }

  .blog-index-hero {
    background: linear-gradient(180deg, #FFFFFF 0%, rgba(247, 245, 240, 0.75) 100%);
    border-bottom: 1px solid var(--color-border);
    padding: 28px 0 40px;
  }

  @media (min-width: 768px) {
    .blog-index-hero {
      padding: 48px 0 36px;
    }
  }

  .blog-index-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
  }

  .blog-back-pill {
    display: inline-flex;
    align-items: center;
    min-height: 44px;
    gap: 7px;
    font-size: 13px;
    font-weight: 600;
    color: var(--color-forest);
    text-decoration: none;
    background: #FFFFFF;
    padding: 8px 16px;
    border-radius: var(--radius-full);
    border: 1px solid var(--color-border);
    transition: var(--transition-smooth);
  }

  .blog-back-pill:hover {
    color: var(--color-terracotta);
    border-color: var(--color-terracotta);
  }

  .blog-controls-bar {
    background: #FFFFFF;
    border: 1px solid var(--color-border);
    border-radius: var(--radius-xl);
    padding: 16px;
    margin-top: -20px;
    box-shadow: var(--shadow-card);
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 14px;
  }

  @media (min-width: 768px) {
    .blog-controls-bar {
      padding: 18px 22px;
      margin-top: -22px;
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
  }

  .blog-search-form {
    flex: 1;
    min-width: 0;
    width: 100%;
    display: flex;
    align-items: center;
    background: var(--color-bg-alt);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-full);
    padding: 5px 6px 5px 14px;
  }

  @media (min-width: 768px) {
    .blog-search-form {
      min-width: 260px;
      width: auto;
    }
  }

  .blog-search-form input {
    flex: 1;
    min-width: 0;
    border: none;
    background: transparent;
    outline: none;
    font-size: 14px;
    font-family: inherit;
    color: var(--color-text-main);
    padding: 8px 10px;
  }

  .blog-search-form button {
    min-height: 40px;
    padding: 8px 18px;
    border-radius: var(--radius-full);
    border: none;
    background: var(--color-forest);
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    flex-shrink: 0;
  }

  .blog-cat-pills {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .blog-cat-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 8px 14px;
    border-radius: var(--radius-full);
    background: var(--color-bg-alt);
    color: var(--color-text-body);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    transition: var(--transition-smooth);
  }

  @media (min-width: 768px) {
    .blog-cat-pill {
      min-height: 36px;
      padding: 7px 14px;
    }
  }

  .blog-cat-pill.active,
  .blog-cat-pill:hover {
    background: var(--color-primary-dark);
    color: #FFFFFF;
  }
</style>
@endpush

@section('content')
<div class="blog-index-page">
  <section class="blog-index-hero">
    <div class="container">
      <div class="blog-index-top">
        <a href="{{ route('home') }}#blog" class="blog-back-pill">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          <span>Kembali</span>
        </a>
        <div style="font-size: 13px; color: var(--color-text-muted); font-weight: 600;">
          Menampilkan <strong style="color: var(--color-primary-dark);">{{ $blogs->count() }}</strong> dari {{ $totalBlogs }} cerita
        </div>
      </div>

      <div class="tag-badge" style="margin-bottom: 10px;">
        <span class="dot dot-green"></span>
        <span>{{ $blogSettings['label_bagian'] ?? 'JURNAL LAPANGAN & CERITA' }}</span>
      </div>
      <h1 class="section-title" style="margin-bottom: 10px;">{{ $blogSettings['judul_bagian'] ?? 'Blog & Cerita Herbaquatic' }}</h1>
      <p class="section-subtitle">{{ $blogSettings['subjudul_bagian'] ?? 'Catatan ekspedisi, kisah konservasi habitat, dan refleksi peneliti tumbuhan air Nusantara.' }}</p>
    </div>
  </section>

  <div class="container">
    <div class="blog-controls-bar">
      <form method="GET" action="{{ route('blog.index') }}" class="blog-search-form">
        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul cerita atau nama penulis...">
        <button type="submit">Cari</button>
      </form>

      <div class="blog-cat-pills">
        <a href="{{ route('blog.index', ['kategori' => 'Semua']) }}" class="blog-cat-pill {{ $selectedCategory === 'Semua' ? 'active' : '' }}">Semua</a>
        @foreach($categories as $cat)
          <a href="{{ route('blog.index', ['kategori' => $cat]) }}" class="blog-cat-pill {{ $selectedCategory === $cat ? 'active' : '' }}">{{ $cat }}</a>
        @endforeach
      </div>
    </div>

    @if($blogs->isNotEmpty())
    <div class="blog-grid" style="margin-top: 34px;">
      @foreach($blogs as $story)
      <article class="blog-card" style="background: #FFFFFF;">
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
          <h2 class="blog-card-title">{{ $story['title'] }}</h2>
          <p class="blog-card-excerpt">{{ $story['excerpt'] }}</p>
          <a href="{{ $story['link'] }}" class="blog-card-link">
            <span>Baca Cerita</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </article>
      @endforeach
    </div>
    @else
    <div style="background: #FFFFFF; border-radius: var(--radius-xl); padding: 48px 24px; text-align: center; margin-top: 32px; border: 1px dashed var(--color-border);">
      <h3 style="font-family: var(--font-serif); color: var(--color-primary-dark); margin-bottom: 8px;">Cerita belum ditemukan</h3>
      <p style="color: var(--color-text-muted); font-size: 14px;">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
    </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof gsap === 'undefined') return;
    const mm = gsap.matchMedia();
    mm.add('(prefers-reduced-motion: no-preference)', () => {
      gsap.from('.blog-index-hero .tag-badge, .blog-index-hero .section-title, .blog-index-hero .section-subtitle', {
        y: 22,
        opacity: 0,
        duration: 0.65,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform'
      });

      gsap.from('.blog-controls-bar', {
        y: 18,
        opacity: 0,
        duration: 0.6,
        delay: 0.15,
        ease: 'power3.out',
        clearProps: 'transform'
      });

      const cards = gsap.utils.toArray('.blog-card');
      if (cards.length) {
        gsap.from(cards, {
          y: 34,
          opacity: 0,
          duration: 0.65,
          stagger: 0.08,
          delay: 0.2,
          ease: 'power3.out',
          clearProps: 'transform'
        });
      }
    });
  });
</script>
@endpush
