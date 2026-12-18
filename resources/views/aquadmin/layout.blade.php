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

  <div class="aq-shell">
    <aside class="aq-sidebar no-print" id="aqSidebar" aria-label="Menu Admin">
      <div class="aq-brand">
        <div class="aq-brand-badge" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
          </svg>
        </div>
        <div>
          <div class="aq-brand-name">Aquadmin</div>
          <div class="aq-brand-sub">Herbaquatic Indonesia</div>
        </div>
      </div>

      <nav class="aq-nav">
        <a href="{{ route('aquadmin.dashboard') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="aq-nav-group">Data Tanaman</div>
        <a href="{{ route('aquadmin.kalimantan.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.kalimantan.*') ? 'active' : '' }}">Tanaman Kalimantan</a>
        <a href="{{ route('aquadmin.sulawesi.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.sulawesi.*') ? 'active' : '' }}">Tanaman Sulawesi</a>
        <a href="{{ route('aquadmin.dunia.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.dunia.*') ? 'active' : '' }}">Tanaman Dunia</a>
        <a href="{{ route('aquadmin.gulma.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.gulma.*') ? 'active' : '' }}">Koleksi Gulma</a>
        <a href="{{ route('aquadmin.senyawa.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.senyawa.*') ? 'active' : '' }}">Senyawa Tanaman (PDF)</a>

        <div class="aq-nav-group">CMS &amp; Halaman Publik</div>
        <a href="{{ route('aquadmin.cms.beranda') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.beranda') ? 'active' : '' }}">Kelola Beranda &amp; Slide</a>
        <a href="{{ route('aquadmin.cms.visi-misi') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.visi-misi') ? 'active' : '' }}">Visi, Misi &amp; Tujuan</a>
        <a href="{{ route('aquadmin.cms.tentang') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.tentang') ? 'active' : '' }}">Tentang &amp; About</a>
        <a href="{{ route('aquadmin.cms.members') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.cms.members') ? 'active' : '' }}">Member &amp; Dewan Pakar</a>

        <div class="aq-nav-group">Publikasi &amp; Media</div>
        <a href="{{ route('aquadmin.berita.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.berita.*') ? 'active' : '' }}">Berita Riset</a>
        <a href="{{ route('aquadmin.blog.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.blog.*') ? 'active' : '' }}">Blog &amp; Cerita</a>
        <a href="{{ route('aquadmin.galeri.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.galeri.*') ? 'active' : '' }}">Galeri Video</a>

        <div class="aq-nav-group">Master &amp; Utilitas</div>
        <a href="{{ route('aquadmin.master.index', 'spesies') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.master.*') ? 'active' : '' }}">Data Master Morfologi</a>
        <a href="{{ route('aquadmin.qr.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.qr.*') ? 'active' : '' }}">Cetak QR Code</a>
        <a href="{{ route('aquadmin.accounts.index') }}" class="aq-nav-link {{ request()->routeIs('aquadmin.accounts.*') ? 'active' : '' }}">User Account</a>
      </nav>
    </aside>

    <div class="aq-main">
      <header class="aq-topbar no-print">
        <div class="aq-topbar-left">
          <button type="button" class="aq-menu-btn" id="aqMenuBtn" aria-label="Buka menu navigasi">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          </button>
          <h1 class="aq-page-title">@yield('page_title', 'Panel Admin')</h1>
        </div>

        <div class="aq-topbar-right">
          <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="aq-btn aq-btn-outline aq-btn-sm">Lihat Situs</a>
          <span class="aq-user-pill">{{ session('aquadmin_user') }}</span>
          <form method="POST" action="{{ route('aquadmin.logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="aq-btn aq-btn-danger aq-btn-sm">Logout</button>
          </form>
        </div>
      </header>

      <main class="aq-content">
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
