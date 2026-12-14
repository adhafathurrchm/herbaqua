<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <title>@yield('title', 'Herbaquatic Indonesia — Pusat Studi & Konservasi Tumbuhan Air Nusantara')</title>
  <meta name="description" content="Repositori biosistematika, limnologi, dan konservasi plasma nutfah tumbuhan perairan darat Nusantara. Kolaborasi ilmiah peneliti BRIN dan akademisi perguruan tinggi.">
  <meta name="keywords" content="Herbaquatic, Tumbuhan Air, Bucephalandra, Cryptocoryne, Ottelia, Limnologi, Herbarium Digital, Konservasi Perairan">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23082B1E'/><g transform='translate(6 6) scale(0.833)' fill='none' stroke='%23E9EFEA' stroke-width='2.1' stroke-linecap='round' stroke-linejoin='round'><path d='M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z'/><path d='M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12'/></g></svg>">

  <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600;1,700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600;1,700&display=swap" rel="stylesheet">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/herbaquatic.css') }}?v={{ file_exists(public_path('css/herbaquatic.css')) ? filemtime(public_path('css/herbaquatic.css')) : time() }}">

  <script>
    if (window.location.hash && window.location.hash !== '#beranda') {
      document.documentElement.classList.add('has-initial-hash');
      if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
      }
      setTimeout(function() {
        document.documentElement.classList.remove('has-initial-hash');
      }, 900);
    }
  </script>

  @stack('styles')
</head>

<body>

  @if(!View::hasSection('hide_header'))
  <!-- ==========================================================================
       HEADER / NAVBAR
       ========================================================================== -->
  <header class="site-header" id="mainHeader" role="banner">
    <div class="container header-inner">

      <!-- Brand Logo -->
      <a href="{{ route('home') }}#beranda" class="brand-wrapper" id="brandLogo" aria-label="Herbaquatic Indonesia Beranda" title="Herbaquatic Indonesia">
        <div class="brand-icon-box" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
          </svg>
        </div>
        <div class="brand-text">
          <span class="brand-title">Herbaquatic Indonesia</span>
          <span class="brand-subtitle">Pusat Studi & Konservasi Tumbuhan Air Nusantara</span>
        </div>
      </a>

      <!-- Desktop Navigation -->
      <nav class="desktop-nav" id="desktopNav" aria-label="Navigasi Utama">
        <a href="{{ route('home') }}#beranda" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" id="navLinkBeranda">Beranda</a>
        <a href="{{ route('home') }}#tentang" class="nav-link" id="navLinkTentang">Tentang</a>
        <a href="{{ route('home') }}#jelajahi" class="nav-link {{ request()->routeIs('species.index') ? 'active' : '' }}" id="navLinkJelajahi">Jelajahi</a>
        <a href="{{ route('home') }}#galeri" class="nav-link" id="navLinkGaleri">Galeri</a>
        <a href="{{ route('home') }}#berita" class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}" id="navLinkBerita">Berita</a>
        <a href="{{ route('home') }}#blog" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" id="navLinkBlog">Blog</a>
        <a href="{{ route('home') }}#kontak" class="nav-link" id="navLinkKontak">Kontak</a>
      </nav>

      <!-- Action Buttons -->
      <div class="header-actions">
        <a href="{{ route('species.index') }}" class="btn-header-cta" id="headerCtaBtn" title="Jelajahi Database Koleksi Spesies">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
          </svg>
          <span>Eksplorasi Spesies</span>
        </a>

        <!-- Mobile Menu Toggle -->
        <button type="button" class="mobile-menu-toggle" id="menuToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileDrawer">
          <span class="hamburger-lines" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </span>
          <span class="mobile-menu-label">Menu</span>
        </button>
      </div>

    </div>

    <!-- Mobile Drawer Backdrop -->
    <div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop" aria-hidden="true"></div>

    <!-- Mobile Drawer -->
    <nav class="mobile-drawer" id="mobileDrawer" aria-label="Menu Navigasi Mobile" aria-hidden="true">
      <div class="mobile-drawer-links">
        <a href="{{ route('home') }}#beranda" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('home') }}#tentang" class="nav-link">Tentang</a>
        <a href="{{ route('home') }}#jelajahi" class="nav-link {{ request()->routeIs('species.index') ? 'active' : '' }}">Jelajahi</a>
        <a href="{{ route('home') }}#galeri" class="nav-link">Galeri</a>
        <a href="{{ route('home') }}#berita" class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}">Berita</a>
        <a href="{{ route('home') }}#blog" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
        <a href="{{ route('home') }}#kontak" class="nav-link">Kontak</a>
      </div>
      <div class="mobile-drawer-cta-wrap">
        <a href="{{ route('species.index') }}" class="btn-header-cta mobile-drawer-cta" title="Jelajahi Database Koleksi Spesies">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
          </svg>
          <span>Eksplorasi Spesies</span>
        </a>
      </div>
    </nav>
  </header>
  @endif

  <!-- ==========================================================================
       MAIN CONTENT
       ========================================================================== -->
  <main>
    @yield('content')
  </main>

  <!-- ==========================================================================
       FOOTER
       ========================================================================== -->
  <footer class="site-footer" id="kontak">
    <div class="container">
      <div class="footer-top-grid">

        <!-- Brand Column -->
        <div class="footer-brand-col">
          <div class="brand-wrapper">
            <div class="brand-icon-box">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
              </svg>
            </div>
            <span class="brand-title" style="font-size: 19px;">Herbaquatic Indonesia</span>
          </div>
          <p class="footer-brand-desc">
            Repositori data keanekaragaman hayati dan studi biosistematika flora perairan darat Nusantara, berfokus pada pelestarian habitat ripari, danau vulkanik, rawa gambut, serta tumbuhan endemik seperti <em>Bucephalandra</em>.
          </p>
          <div class="footer-social-row">
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=herbaquaticindonesia@gmail.com" target="_blank" rel="noopener noreferrer" class="footer-icon-link" title="Kirim Email ke herbaquaticindonesia@gmail.com" aria-label="Surel Sekretariat">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
              </svg>
            </a>
            <a href="https://youtube.com/@herbaquatic.indonesia?si=KG9p9rOuZ8jM9VLx" target="_blank" rel="noopener noreferrer" class="footer-icon-link" title="YouTube Herbaquatic Indonesia" aria-label="YouTube Herbaquatic Indonesia">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" />
                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="currentColor" />
              </svg>
            </a>
          </div>
        </div>

        <!-- Taxonomy & Regions -->
        <div>
          <h4 class="footer-col-title">Taksonomi & Wilayah</h4>
          <ul class="footer-link-list">
            <li><a href="{{ route('home') }}#jelajahi">Endemik Kalimantan (<em>Bucephalandra</em> & <em>Cryptocoryne</em>)</a></li>
            <li><a href="{{ route('home') }}#jelajahi">Pulau Sulawesi</a></li>
            <!-- <li><a href="#database-spesies">Rawa Gambut & Perairan Hitam Sumatera</a></li> -->
            <li><a href="{{ route('home') }}#jelajahi">Koleksi Tumbuhan Air Dunia</a></li>
            <li><a href="{{ route('home') }}#jelajahi">Koleksi Gulma</a></li>
            <!-- <li><a href="#database-spesies">Herbaria Digital & Tipe Spesimen</a></li> -->
          </ul>
        </div>

        <!-- Research Consortium -->
        <div>
          <h4 class="footer-col-title">Konsorsium Riset</h4>
          <p style="font-size: 12.5px; color: var(--color-text-body); line-height: 1.5; margin-bottom: 12px;">
            Dukungan riset bersama institusi limnologi dan universitas mitra nasional:
          </p>
          <div class="consortium-tags-container">
            <span class="consortium-tag">Badan Riset dan Inovasi Nasional </span>
            <span class="consortium-tag">Universitas Indonesia</span>
            <span class="consortium-tag">Polines</span>
            <span class="consortium-tag">Politani Pangkep</span>
          </div>
        </div>

      </div>

      <!-- Bottom Bar -->
      <div class="footer-bottom-row">
        <div>
          &copy; {{ date('Y') }} Herbaquatic Indonesia. Seluruh hak cipta dilindungi undang-undang.
        </div>
      </div>
    </div>
  </footer>

  <!-- Lightbox Modal for Gallery Photo -->
  <div class="image-modal" id="imageModal" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Dokumentasi">
    <div class="modal-content-box">
      <button class="modal-close-btn" id="modalCloseBtn" aria-label="Tutup pratinjau">&times;</button>
      <img src="" alt="" class="modal-img" id="modalImg">
      <div class="modal-info">
        <h3 class="modal-title" id="modalTitle"></h3>
        <p class="modal-desc" id="modalDesc"></p>
      </div>
    </div>
  </div>

  <!-- Interactive Lightbox Modal for Video Player -->
  <div class="video-modal-overlay" id="videoModalOverlay" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="video-modal-backdrop" id="videoModalBackdrop"></div>
    <div class="video-modal-dialog">
      <div class="video-modal-header">
        <div class="video-modal-meta">
          <span class="video-modal-badge" id="videoModalBadge">Video Riset</span>
          <h3 class="video-modal-title" id="videoModalTitle">Judul Video</h3>
        </div>
        <button class="video-modal-close" id="videoModalCloseBtn" aria-label="Tutup pemutar video">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      </div>
      <div class="video-modal-player-box">
        <!-- YouTube Iframe Player -->
        <iframe id="videoIframePlayer" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="display:none;"></iframe>
        <!-- HTML5 MP4 Player -->
        <video id="videoHtml5Player" controls playsinline style="display:none;"></video>
      </div>
    </div>
  </div>

  <!-- Client-side Interactive Scripts -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {

      // Species Tab Filtering
      const filterBtns = document.querySelectorAll('.filter-btn');
      const speciesCards = document.querySelectorAll('.species-card');
      filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
          filterBtns.forEach(b => b.classList.remove('active'));
          this.classList.add('active');

          const region = this.getAttribute('data-region');
          speciesCards.forEach(card => {
            const cardRegion = card.getAttribute('data-region');
            if (region === 'all' || cardRegion === region) {
              card.style.display = 'flex';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });

      // Gallery Filter Tabs (Semua / Foto / Video)
      const galleryPills = document.querySelectorAll('.gallery-pill-btn');
      const photosGroup = document.getElementById('galleryPhotosGroup');
      const videosGroup = document.getElementById('galleryVideosGroup');

      galleryPills.forEach(pill => {
        pill.addEventListener('click', function() {
          galleryPills.forEach(p => p.classList.remove('active'));
          this.classList.add('active');

          const tab = this.getAttribute('data-gallery-tab');
          if (tab === 'photos') {
            if (photosGroup) photosGroup.style.display = 'block';
            if (videosGroup) videosGroup.style.display = 'none';
          } else if (tab === 'videos') {
            if (photosGroup) photosGroup.style.display = 'none';
            if (videosGroup) videosGroup.style.display = 'block';
          } else {
            // all
            if (photosGroup) photosGroup.style.display = 'block';
            if (videosGroup) videosGroup.style.display = 'block';
          }
        });
      });

      // Photo Modal Lightbox
      const modal = document.getElementById('imageModal');
      const modalImg = document.getElementById('modalImg');
      const modalTitle = document.getElementById('modalTitle');
      const modalDesc = document.getElementById('modalDesc');
      const modalClose = document.getElementById('modalCloseBtn');

      document.querySelectorAll('.bento-item').forEach(item => {
        item.addEventListener('click', function() {
          const imgSrc = this.getAttribute('data-image');
          const title = this.getAttribute('data-title');
          const desc = this.getAttribute('data-desc');

          if (modal && modalImg) {
            modalImg.src = imgSrc;
            modalImg.alt = title;
            modalTitle.textContent = title;
            modalDesc.textContent = desc;
            modal.classList.add('open');
          }
        });
      });

      if (modalClose && modal) {
        modalClose.addEventListener('click', () => modal.classList.remove('open'));
        modal.addEventListener('click', function(e) {
          if (e.target === modal) modal.classList.remove('open');
        });
      }

      // Video Modal Lightbox
      const videoModal = document.getElementById('videoModalOverlay');
      const videoBackdrop = document.getElementById('videoModalBackdrop');
      const videoCloseBtn = document.getElementById('videoModalCloseBtn');
      const videoTitle = document.getElementById('videoModalTitle');
      const videoBadge = document.getElementById('videoModalBadge');
      const videoIframe = document.getElementById('videoIframePlayer');
      const videoHtml5 = document.getElementById('videoHtml5Player');

      function closeVideoPlayer() {
        if (videoModal) videoModal.classList.remove('open');
        if (window.herbaquaticLenis) window.herbaquaticLenis.start();
        if (videoIframe) {
          videoIframe.src = '';
          videoIframe.style.display = 'none';
        }
        if (videoHtml5) {
          videoHtml5.pause();
          videoHtml5.src = '';
          videoHtml5.style.display = 'none';
        }
      }

      document.querySelectorAll('.video-card').forEach(card => {
        card.addEventListener('click', function() {
          const src = this.getAttribute('data-video-src');
          const title = this.getAttribute('data-video-title');
          const tipe = this.getAttribute('data-video-tipe');
          const author = this.getAttribute('data-video-author');

          if (videoTitle) videoTitle.textContent = title;
          if (videoBadge) videoBadge.textContent = tipe === 'mp4' ? 'MP4 Lokal • ' + author : 'YouTube • ' + author;

          if (tipe === 'mp4') {
            if (videoIframe) {
              videoIframe.src = '';
              videoIframe.style.display = 'none';
            }
            if (videoHtml5) {
              videoHtml5.src = src;
              videoHtml5.style.display = 'block';
              videoHtml5.play().catch(() => {});
            }
          } else {
            if (videoHtml5) {
              videoHtml5.pause();
              videoHtml5.src = '';
              videoHtml5.style.display = 'none';
            }
            if (videoIframe) {
              videoIframe.src = src;
              videoIframe.style.display = 'block';
            }
          }

          if (videoModal) videoModal.classList.add('open');
          if (window.herbaquaticLenis) window.herbaquaticLenis.stop();
        });
      });

      if (videoCloseBtn) videoCloseBtn.addEventListener('click', closeVideoPlayer);
      if (videoBackdrop) videoBackdrop.addEventListener('click', closeVideoPlayer);

      // ESC key to close any active modal
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          if (modal && modal.classList.contains('open')) modal.classList.remove('open');
          if (videoModal && videoModal.classList.contains('open')) closeVideoPlayer();
        }
      });

      // Header elevation on scroll
      const siteHeader = document.getElementById('mainHeader') || document.querySelector('.site-header');

      function updateHeaderElevation() {
        if (siteHeader) {
          if (window.pageYOffset > 15) {
            siteHeader.classList.add('scrolled');
          } else {
            siteHeader.classList.remove('scrolled');
          }
        }
      }
      window.addEventListener('scroll', updateHeaderElevation, {
        passive: true
      });
      updateHeaderElevation();

      // Smooth scroll spy and active nav link indicator
      const isHomePage = !!document.getElementById('beranda');
      const sections = isHomePage ? document.querySelectorAll('section[id], footer[id]') : [];
      const navLinks = document.querySelectorAll('.desktop-nav .nav-link, .mobile-drawer .nav-link');
      const drawer = document.getElementById('mobileDrawer');
      const menuToggle = document.getElementById('menuToggle');

      // Mobile Drawer Toggle
      const drawerBackdrop = document.getElementById('mobileDrawerBackdrop');

      function setMobileDrawer(open) {
        if (!drawer || !menuToggle) return;
        drawer.classList.toggle('open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        menuToggle.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        const labelEl = menuToggle.querySelector('.mobile-menu-label');
        if (labelEl) labelEl.textContent = open ? 'Tutup' : 'Menu';
        if (drawerBackdrop) {
          drawerBackdrop.classList.toggle('open', open);
          drawerBackdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
        }
      }

      if (menuToggle && drawer) {
        menuToggle.addEventListener('click', function(e) {
          e.stopPropagation();
          setMobileDrawer(!drawer.classList.contains('open'));
        });

        if (drawerBackdrop) {
          drawerBackdrop.addEventListener('click', function() {
            setMobileDrawer(false);
          });
        }

        document.addEventListener('click', function(e) {
          if (drawer.classList.contains('open') && !drawer.contains(e.target) && !menuToggle.contains(e.target)) {
            setMobileDrawer(false);
          }
        });

        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape' && drawer.classList.contains('open')) {
            setMobileDrawer(false);
            menuToggle.focus();
          }
        });

        window.addEventListener('resize', function() {
          if (window.innerWidth >= 1024 && drawer.classList.contains('open')) {
            setMobileDrawer(false);
          }
        });
      }

      function updateActiveNav() {
        if (!isHomePage) return;

        let current = 'beranda';
        const scrollPosition = window.pageYOffset;
        const windowHeight = window.innerHeight;
        const docHeight = document.documentElement.scrollHeight;

        // Bottom of page detection for Kontak
        if (scrollPosition + windowHeight >= docHeight - 60) {
          current = 'kontak';
        } else if (scrollPosition < 180) {
          current = 'beranda';
        } else {
          sections.forEach(section => {
            const sectionTop = section.offsetTop - 140;
            if (scrollPosition >= sectionTop) {
              current = section.getAttribute('id');
            }
          });
        }

        navLinks.forEach(link => {
          link.classList.remove('active');
          const href = link.getAttribute('href') || '';
          if (current === 'beranda' && href.includes('#beranda')) {
            link.classList.add('active');
          } else if ((current === 'tentang' || current === 'visi-misi') && href.includes('#tentang')) {
            link.classList.add('active');
          } else if ((current === 'jelajahi' || current === 'database-spesies') && (href.includes('#jelajahi') || href.includes('#database-spesies'))) {
            link.classList.add('active');
          } else if (current === 'galeri' && href.includes('#galeri')) {
            link.classList.add('active');
          } else if (current === 'berita' && href.includes('#berita')) {
            link.classList.add('active');
          } else if (current === 'blog' && href.includes('#blog')) {
            link.classList.add('active');
          } else if (current === 'kontak' && href.includes('#kontak')) {
            link.classList.add('active');
          }
        });
      }

      if (isHomePage) {
        window.addEventListener('scroll', updateActiveNav, {
          passive: true
        });
        updateActiveNav();
      }

      // Smooth scroll helper with header offset compensation
      function scrollToTarget(targetHash) {
        if (targetHash === '#beranda') {
          if (window.herbaquaticLenis) {
            window.herbaquaticLenis.scrollTo(0, { duration: 1.1 });
          } else {
            window.scrollTo({
              top: 0,
              behavior: 'smooth'
            });
          }
          history.pushState(null, null, '#beranda');
          if (isHomePage) updateActiveNav();
          return true;
        }
        const targetEl = document.querySelector(targetHash);
        if (targetEl) {
          const headerHeight = siteHeader ? siteHeader.offsetHeight : 80;
          const elementTop = targetEl.getBoundingClientRect().top + window.pageYOffset - headerHeight + 2;
          const scrollTarget = Math.max(0, elementTop);
          if (window.herbaquaticLenis) {
            window.herbaquaticLenis.scrollTo(scrollTarget, { duration: 1.1 });
          } else {
            window.scrollTo({
              top: scrollTarget,
              behavior: 'smooth'
            });
          }
          history.pushState(null, null, targetHash);
          if (isHomePage) setTimeout(updateActiveNav, 350);
          return true;
        }
        return false;
      }

      // Instant direct landing when opening a section link directly (no flash of Beranda)
      if (isHomePage && window.location.hash && window.location.hash !== '#beranda') {
        const initialHash = window.location.hash;
        const initialTarget = document.querySelector(initialHash);
        const jumpDirectlyToTarget = function(playReveal) {
          if (!initialTarget) {
            document.documentElement.classList.remove('has-initial-hash');
            return;
          }
          const headerHeight = siteHeader ? siteHeader.offsetHeight : 80;
          const targetTop = Math.max(0, initialTarget.getBoundingClientRect().top + window.pageYOffset - headerHeight + 2);
          if (window.herbaquaticLenis) {
            window.herbaquaticLenis.scrollTo(targetTop, { immediate: true });
          } else {
            window.scrollTo({ top: targetTop, behavior: 'auto' });
          }
          if (window.ScrollTrigger) {
            window.ScrollTrigger.refresh();
          }
          updateActiveNav();
          document.documentElement.classList.remove('has-initial-hash');
          if (playReveal) {
            initialTarget.classList.remove('section-arrival-reveal');
            void initialTarget.offsetWidth;
            initialTarget.classList.add('section-arrival-reveal');
            setTimeout(function() {
              initialTarget.classList.remove('section-arrival-reveal');
            }, 800);
          }
        };

        if (initialTarget) {
          jumpDirectlyToTarget(true);
          window.addEventListener('load', function() {
            jumpDirectlyToTarget(false);
          });
        } else {
          document.documentElement.classList.remove('has-initial-hash');
        }
      }

      // Smooth scroll click handler for in-page anchors
      navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          const href = this.getAttribute('href') || '';
          if (href.includes('#')) {
            const hash = '#' + href.split('#')[1];
            if (document.querySelector(hash)) {
              e.preventDefault();
              scrollToTarget(hash);
              if (drawer && drawer.classList.contains('open')) {
                setMobileDrawer(false);
              }
            }
          }
        });
      });

      // Brand logo click handler on home page (smooth scroll to top)
      const brandLogo = document.getElementById('brandLogo');
      if (brandLogo && isHomePage) {
        brandLogo.addEventListener('click', function(e) {
          e.preventDefault();
          scrollToTarget('#beranda');
          if (drawer && drawer.classList.contains('open')) {
            drawer.classList.remove('open');
            if (menuToggle) menuToggle.setAttribute('aria-expanded', 'false');
          }
        });
      }

      // ======================================================================
      // TENTANG SUB-SECTION INTERACTIVE 2-BUTTON SYSTEM
      // ======================================================================
      const sectionPeneliti = document.getElementById('peneliti');
      const sectionVisiMisi = document.getElementById('visi-misi');
      const btnCardMembers = document.getElementById('btnCardMembers');
      const btnCardVisiMisi = document.getElementById('btnCardVisiMisi');

      window.applyAboutFilter = function(target, shouldScroll = true) {
        if (!sectionPeneliti || !sectionVisiMisi) return;

        const allCards = document.querySelectorAll('.feature-card-btn, .about-card-btn, .btn-about-tab');
        allCards.forEach(tab => {
          if (target !== 'all' && tab.getAttribute('data-target') === target) {
            tab.classList.add('active');
          } else {
            tab.classList.remove('active');
          }
        });

        if (target === 'peneliti') {
          sectionPeneliti.style.display = 'block';
          sectionPeneliti.classList.add('section-about-filtered');
          sectionVisiMisi.style.display = 'none';
          sectionVisiMisi.classList.remove('section-about-filtered');
          if (shouldScroll) {
            setTimeout(function() {
              scrollToTarget('#peneliti');
            }, 60);
          }
        } else if (target === 'visi-misi') {
          sectionPeneliti.style.display = 'none';
          sectionPeneliti.classList.remove('section-about-filtered');
          sectionVisiMisi.style.display = 'block';
          sectionVisiMisi.classList.add('section-about-filtered');
          if (shouldScroll) {
            setTimeout(function() {
              scrollToTarget('#visi-misi');
            }, 60);
          }
        } else {
          // 'all' / default mode (tidak memilih filter): tampil berurutan
          // 1. Tentang Herbaquatic, 2. Member Herbaquatic Indonesia, 3. Visi, Misi & Tujuan
          sectionPeneliti.style.display = 'block';
          sectionVisiMisi.style.display = 'block';
          sectionPeneliti.classList.remove('section-about-filtered');
          sectionVisiMisi.classList.remove('section-about-filtered');
          if (shouldScroll && target === 'tentang') {
            scrollToTarget('#tentang');
          }
        }

        if (isHomePage) setTimeout(updateActiveNav, 300);
        if (window.refreshMobilePeekGrids) {
          setTimeout(() => window.refreshMobilePeekGrids(), 60);
        }
        if (window.ScrollTrigger) {
          setTimeout(() => window.ScrollTrigger.refresh(), 80);
        }
      };

      if (btnCardMembers) {
        btnCardMembers.addEventListener('click', function(e) {
          e.preventDefault();
          window.applyAboutFilter('peneliti', true);
        });
      }

      if (btnCardVisiMisi) {
        btnCardVisiMisi.addEventListener('click', function(e) {
          e.preventDefault();
          window.applyAboutFilter('visi-misi', true);
        });
      }

      // Filter triggers from links with [data-about-filter] attribute
      document.querySelectorAll('[data-about-filter]').forEach(link => {
        link.addEventListener('click', function(e) {
          const filter = this.getAttribute('data-about-filter');
          if (isHomePage) {
            e.preventDefault();
            window.applyAboutFilter(filter, true);
            if (drawer && drawer.classList.contains('open')) {
              setMobileDrawer(false);
            }
          }
        });
      });

      // ======================================================================
      // MOBILE 3-CARD PEEK-MORE (TAMPIL 3 KOTAK + BLUR SETENGAH + SELENGKAPNYA)
      // ======================================================================
      const PEEK_LIMIT = 3;
      const PEEK_EXTRA_PX = 115;
      const peekConfigs = [
        { selector: '.members-grid', itemSelector: '.member-card', bg: '#FBF9F6' },
        { selector: '.species-grid', itemSelector: '.species-card', bg: '#FAF8F5' },
        { selector: '.videos-grid', itemSelector: '.video-card', bg: '#FBF9F6' },
        { selector: '.news-grid', itemSelector: '.news-card', bg: '#FAF8F5' },
        { selector: '.blog-grid', itemSelector: '.blog-card', bg: '#FFFFFF' }
      ];

      const peekInstances = [];

      function initMobilePeekGrids() {
        peekConfigs.forEach(cfg => {
          document.querySelectorAll(cfg.selector).forEach(grid => {
            if (grid.dataset.peekInit) return;
            grid.dataset.peekInit = 'true';

            const wrap = document.createElement('div');
            wrap.className = 'mobile-peek-wrap';
            const sectionEl = grid.closest('section');
            const computedBg = sectionEl ? window.getComputedStyle(sectionEl).backgroundColor : '';
            const resolvedBg = (computedBg && computedBg !== 'rgba(0, 0, 0, 0)' && computedBg !== 'transparent') ? computedBg : cfg.bg;
            wrap.style.setProperty('--peek-bg', resolvedBg);

            grid.parentNode.insertBefore(wrap, grid);
            wrap.appendChild(grid);

            const fade = document.createElement('div');
            fade.className = 'mobile-peek-fade';
            fade.setAttribute('aria-hidden', 'true');
            wrap.appendChild(fade);

            const actions = document.createElement('div');
            actions.className = 'mobile-peek-actions';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'mobile-peek-btn';
            btn.setAttribute('aria-expanded', 'false');
            btn.innerHTML = '<span class="mobile-peek-label">Selengkapnya</span><span class="mobile-peek-count"></span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';
            actions.appendChild(btn);

            wrap.parentNode.insertBefore(actions, wrap.nextSibling);

            const inst = {
              grid,
              wrap,
              fade,
              actions,
              btn,
              itemSelector: cfg.itemSelector,
              expanded: false
            };

            btn.addEventListener('click', function() {
              inst.expanded = !inst.expanded;
              updatePeekInstance(inst);
              if (!inst.expanded) {
                const top = inst.wrap.getBoundingClientRect().top + window.pageYOffset - (siteHeader ? siteHeader.offsetHeight : 64) - 16;
                if (window.pageYOffset > top + 200) {
                  window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
                }
              }
              if (window.ScrollTrigger) {
                setTimeout(() => window.ScrollTrigger.refresh(), 450);
              }
            });

            fade.addEventListener('click', function() {
              if (!inst.expanded) {
                inst.expanded = true;
                updatePeekInstance(inst);
                if (window.ScrollTrigger) {
                  setTimeout(() => window.ScrollTrigger.refresh(), 450);
                }
              }
            });

            peekInstances.push(inst);
          });
        });

        window.refreshMobilePeekGrids();
      }

      function updatePeekInstance(inst) {
        const isMobile = window.innerWidth < 640;
        const allItems = Array.from(inst.grid.querySelectorAll(inst.itemSelector));
        const visibleItems = allItems.filter(el => window.getComputedStyle(el).display !== 'none');

        if (!isMobile || visibleItems.length <= PEEK_LIMIT) {
          inst.wrap.classList.remove('is-collapsed');
          inst.wrap.style.maxHeight = '';
          inst.actions.classList.remove('is-active', 'is-expanded');
          inst.btn.setAttribute('aria-expanded', 'false');
          return;
        }

        const remaining = visibleItems.length - PEEK_LIMIT;
        const labelEl = inst.btn.querySelector('.mobile-peek-label');
        const countEl = inst.btn.querySelector('.mobile-peek-count');

        inst.actions.classList.add('is-active');

        if (inst.expanded) {
          inst.wrap.classList.remove('is-collapsed');
          inst.wrap.style.maxHeight = 'none';
          inst.actions.classList.add('is-expanded');
          inst.btn.setAttribute('aria-expanded', 'true');
          if (labelEl) labelEl.textContent = 'Tampilkan Lebih Sedikit';
          if (countEl) countEl.style.display = 'none';
        } else {
          // Measure exact bottom of 3rd visible card + half-peek of 4th card
          inst.wrap.style.maxHeight = 'none';
          const wrapRect = inst.wrap.getBoundingClientRect();
          const thirdCard = visibleItems[PEEK_LIMIT - 1];
          const fourthCard = visibleItems[PEEK_LIMIT];

          if (thirdCard && wrapRect.height > 0) {
            const thirdBottom = thirdCard.getBoundingClientRect().bottom - wrapRect.top;
            const fourthHeight = fourthCard ? fourthCard.getBoundingClientRect().height : 200;
            const peekAmount = Math.min(Math.round(fourthHeight * 0.45), PEEK_EXTRA_PX);
            inst.wrap.style.maxHeight = Math.round(thirdBottom + Math.max(85, peekAmount)) + 'px';
          }

          inst.wrap.classList.add('is-collapsed');
          inst.actions.classList.remove('is-expanded');
          inst.btn.setAttribute('aria-expanded', 'false');
          if (labelEl) labelEl.textContent = 'Selengkapnya';
          if (countEl) {
            countEl.textContent = '+' + remaining + ' lainnya';
            countEl.style.display = 'inline-block';
          }
        }
      }

      window.refreshMobilePeekGrids = function() {
        peekInstances.forEach(updatePeekInstance);
      };

      initMobilePeekGrids();
      window.addEventListener('load', () => window.refreshMobilePeekGrids());

      let peekResizeTimer;
      window.addEventListener('resize', function() {
        clearTimeout(peekResizeTimer);
        peekResizeTimer = setTimeout(() => window.refreshMobilePeekGrids(), 150);
      });
    });
  </script>

  <!-- GSAP 3 + ScrollTrigger + Lenis Smooth Scroll -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>

  @stack('scripts')
</body>

</html>