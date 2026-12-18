<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Aquadmin — Herbaquatic Indonesia')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/aquadmin.css') }}?v={{ file_exists(public_path('css/aquadmin.css')) ? filemtime(public_path('css/aquadmin.css')) : time() }}">
  @stack('styles')
</head>
<body class="aq-body">
  <div class="aq-backdrop" id="aqBackdrop"></div>

  @php
    $isDashboard = request()->routeIs('aquadmin.dashboard');
    $isTanaman = request()->routeIs('aquadmin.kalimantan.*', 'aquadmin.sulawesi.*', 'aquadmin.dunia.*', 'aquadmin.gulma.*', 'aquadmin.senyawa.*');
    $isCms = request()->routeIs('aquadmin.cms.*');
    $isPublikasi = request()->routeIs('aquadmin.berita.*', 'aquadmin.blog.*', 'aquadmin.galeri.*');
    $isSistem = request()->routeIs('aquadmin.master.*', 'aquadmin.qr.*', 'aquadmin.accounts.*');
    $username = (string) session('aquadmin_user', 'Admin');
    $initial = strtoupper(substr($username, 0, 1));
  @endphp

  <div class="aq-workspace">
    <!-- Floating Pill Top Bar -->
    <header class="aq-topbar no-print">
      <div class="aq-topbar-left">
        <button type="button" class="aq-menu-btn" id="aqMenuBtn" aria-label="Buka menu navigasi">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <a href="{{ route('aquadmin.dashboard') }}" class="aq-brand-inline">
          <div class="aq-brand-badge" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
            </svg>
          </div>
          <div>
            <div class="aq-brand-name">Aquadmin</div>
            <div class="aq-brand-sub">Herbaquatic</div>
          </div>
        </a>
      </div>

      <nav class="aq-top-pills" aria-label="Kategori Utama">
        <a href="{{ route('aquadmin.dashboard') }}" class="aq-top-pill {{ $isDashboard ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('aquadmin.kalimantan.index') }}" class="aq-top-pill {{ $isTanaman ? 'active' : '' }}">Tanaman</a>
        <a href="{{ route('aquadmin.cms.beranda') }}" class="aq-top-pill {{ $isCms ? 'active' : '' }}">CMS</a>
        <a href="{{ route('aquadmin.berita.index') }}" class="aq-top-pill {{ $isPublikasi ? 'active' : '' }}">Publikasi</a>
        <a href="{{ route('aquadmin.master.index', 'spesies') }}" class="aq-top-pill {{ $isSistem ? 'active' : '' }}">Sistem</a>
      </nav>

      <div class="aq-topbar-right">
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="aq-icon-circle" title="Buka Website Publik" aria-label="Buka Website Publik">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        </a>
        <a href="{{ route('aquadmin.qr.index') }}" class="aq-icon-circle" title="Cetak QR Code" aria-label="Cetak QR Code">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3z"/><path d="M17 17h4v4h-4z"/></svg>
        </a>
        <div class="aq-user-pill">
          <span class="aq-user-avatar">{{ $initial }}</span>
          <span>{{ $username }}</span>
        </div>
        <form method="POST" action="{{ route('aquadmin.logout') }}" style="margin:0;">
          @csrf
          <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Logout</button>
        </form>
      </div>
    </header>

    <div class="aq-body-row">
      <!-- Floating White Sidebar -->
      <aside class="aq-sidebar no-print" id="aqSidebar" aria-label="Menu Admin">
        <div class="aq-nav-group">Ringkasan</div>
        <a href="{{ route('aquadmin.dashboard') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.dashboard') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
          <span>Dashboard</span>
        </a>

        <div class="aq-nav-group">Data Tanaman</div>
        <a href="{{ route('aquadmin.kalimantan.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.kalimantan.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
          <span>Kalimantan</span>
        </a>
        <a href="{{ route('aquadmin.sulawesi.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.sulawesi.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>
          <span>Sulawesi</span>
        </a>
        <a href="{{ route('aquadmin.dunia.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.dunia.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <span>Tanaman Dunia</span>
        </a>
        <a href="{{ route('aquadmin.gulma.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.gulma.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/></svg>
          <span>Koleksi Gulma</span>
        </a>
        <a href="{{ route('aquadmin.senyawa.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.senyawa.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6"/><path d="M10 3v6l-5 9a2 2 0 0 0 1.7 3h10.6a2 2 0 0 0 1.7-3l-5-9V3"/></svg>
          <span>Senyawa (PDF)</span>
        </a>

        <div class="aq-nav-group">CMS Beranda</div>
        <a href="{{ route('aquadmin.cms.beranda') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.beranda') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
          <span>Beranda &amp; Slide</span>
        </a>
        <a href="{{ route('aquadmin.cms.visi-misi') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.visi-misi') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>
          <span>Visi, Misi &amp; Tujuan</span>
        </a>
        <a href="{{ route('aquadmin.cms.tentang') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.tentang') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
          <span>Tentang &amp; About</span>
        </a>
        <a href="{{ route('aquadmin.cms.members') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.members') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span>Member &amp; Pakar</span>
        </a>

        <div class="aq-nav-group">Publikasi</div>
        <a href="{{ route('aquadmin.berita.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.berita.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/></svg>
          <span>Berita Riset</span>
        </a>
        <a href="{{ route('aquadmin.blog.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.blog.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
          <span>Blog &amp; Cerita</span>
        </a>
        <a href="{{ route('aquadmin.galeri.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.galeri.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
          <span>Galeri Video</span>
        </a>

        <div class="aq-nav-group">Sistem</div>
        <a href="{{ route('aquadmin.master.index', 'spesies') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.master.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
          <span>Master Morfologi</span>
        </a>
        <a href="{{ route('aquadmin.qr.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.qr.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3z"/><path d="M17 17h4v4h-4z"/></svg>
          <span>Cetak QR Code</span>
        </a>
        <a href="{{ route('aquadmin.accounts.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.accounts.*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <span>User Account</span>
        </a>
      </aside>

      <main class="aq-main">
        @if(!$isDashboard)
          <div class="aq-subpage-header no-print">
            <h1 class="aq-page-title">@yield('page_title', 'Panel Admin')</h1>
          </div>
        @endif

        @if(session('status'))
          <div class="aq-alert aq-alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if($errors->any())
          <div class="aq-alert aq-alert-danger" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul>
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script>
    (function () {
      var btn = document.getElementById('aqMenuBtn');
      var sidebar = document.getElementById('aqSidebar');
      var backdrop = document.getElementById('aqBackdrop');
      if (!btn || !sidebar || !backdrop) return;
      function toggle(open) {
        sidebar.classList.toggle('open', open);
        backdrop.classList.toggle('open', open);
      }
      btn.addEventListener('click', function () { toggle(!sidebar.classList.contains('open')); });
      backdrop.addEventListener('click', function () { toggle(false); });
    })();
  </script>
  @stack('scripts')
</body>
</html>
