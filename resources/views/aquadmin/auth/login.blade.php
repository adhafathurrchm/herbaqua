<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Aquadmin — Herbaquatic Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/aquadmin.css') }}?v={{ file_exists(public_path('css/aquadmin.css')) ? filemtime(public_path('css/aquadmin.css')) : time() }}">
</head>
<body class="aq-body">
  <main class="aq-login-wrap">
    <div class="aq-login-split" role="region" aria-labelledby="loginHeading">
      <section class="aq-login-hero">
        <div>
          <div class="aq-login-brand">
            <div class="aq-login-brand-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
              </svg>
            </div>
            <div>
              <div class="aq-login-brand-title">Herbaquatic Indonesia</div>
              <div class="aq-login-brand-sub">Repositori Biosistematika &amp; Limnologi</div>
            </div>
          </div>

          <div class="aq-login-cms-pill">
            <span class="aq-login-cms-dot" aria-hidden="true"></span>
            <span>PANEL ADMINISTRATOR CMS</span>
          </div>

          <h2 class="aq-login-hero-title">Kelola Data Riset Tumbuhan Air Nusantara</h2>
          <p class="aq-login-hero-desc">
            Masuk ke panel administrator untuk memperbarui data spesimen Kalimantan, Sulawesi, koleksi dunia, senyawa bioaktif, konten beranda, galeri, serta warta riset secara langsung tanpa mengubah kode program.
          </p>
        </div>

        <div class="aq-login-hero-footer">
          PRBBOOT &mdash; Badan Riset dan Inovasi Nasional (BRIN) &amp; Konsorsium Akademisi
        </div>
      </section>

      <section class="aq-login-panel">
        <h1 id="loginHeading" class="aq-login-title">Masuk ke Dashboard</h1>
        <p class="aq-login-subtitle">Silakan masukkan kredensial administrator yang terdaftar.</p>

        @if(session('status'))
          <div class="aq-alert aq-alert-success">{{ session('status') }}</div>
        @endif

        @if(!empty($throttleError))
          <div class="aq-alert aq-alert-danger" role="alert">{{ $throttleError }}</div>
        @elseif($errors->any())
          <div class="aq-alert aq-alert-danger" role="alert">
            @foreach($errors->all() as $err)
              <div>{{ $err }}</div>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('aquadmin.login.submit') }}" autocomplete="on">
          @csrf
          <div class="aq-field">
            <label for="user" class="aq-label">Username</label>
            <div class="aq-input-icon-wrap">
              <span class="aq-input-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v2h20v-2c0-3.33-6.67-5-10-5z"/>
                </svg>
              </span>
              <input id="user" name="user" type="text" class="aq-login-input" value="{{ old('user') }}" placeholder="Masukkan username" required autofocus autocomplete="username">
            </div>
          </div>

          <div class="aq-field">
            <label for="password" class="aq-label">Password</label>
            <div class="aq-input-icon-wrap">
              <span class="aq-input-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-7-2a2 2 0 1 1 4 0v2h-4V7z"/>
                </svg>
              </span>
              <input id="password" name="password" type="password" class="aq-login-input" placeholder="Masukkan password" required autocomplete="current-password">
            </div>
          </div>

          <button type="submit" class="aq-login-submit">
            <span>Masuk ke Panel Admin</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="5" y1="12" x2="19" y2="12"/>
              <polyline points="12 5 19 12 12 19"/>
            </svg>
          </button>
        </form>

        <div class="aq-login-bottom">
          <a href="{{ route('home') }}" class="aq-login-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="19" y1="12" x2="5" y2="12"/>
              <polyline points="12 19 5 12 12 5"/>
            </svg>
            <span>Kembali ke Website</span>
          </a>
          <span class="aq-login-role-pill">Akses Administrator</span>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
