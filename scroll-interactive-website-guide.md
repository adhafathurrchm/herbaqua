# Panduan & Blueprint Website Interaktif: Scroll-Driven Product Showcase

Dokumen ini adalah panduan teknis dan *motion specification* untuk membangun website interaktif bergaya **Scroll-Driven Product Landing Page (Scrollytelling Showcase)** — seperti referensi landing page produk *smart home* (S-HOME) bergaya Dribbble / Awwwards.

---

## 1. Jenis Website Interaktif

Website pada referensi termasuk kategori:
- **Scroll-Driven Interactive Landing Page** (atau **Product Scrollytelling Showcase**)
- **Ciri Utama:**
  - Setiap perpindahan *scroll* menggerakkan elemen secara proporsional (*scroll-scrubbed animation*), bukan sekadar *fade-in* statis.
  - Menggunakan **Smooth Inertial Scrolling** agar perpindahan antar-section terasa licin dan sinematik.
  - Memadukan **multi-layer parallax**, **giant kinetic marquee**, **3D device mockup**, **number count-up**, dan **horizontal card carousel**.
  - Cocok untuk: peluncuran aplikasi mobile, produk IoT/hardware, SaaS modern, dan *brand portfolio*.

---

## 2. Tech Stack Rekomendasi

| Kebutuhan | Library Rekomendasi | Alasan |
|---|---|---|
| **Smooth Scroll** | **Lenis** (`lenis`) | Scroll inersia super halus, ringan, dan sinkron sempurna dengan GSAP |
| **Scroll & Motion Engine** | **GSAP 3 + ScrollTrigger** (`gsap`) | Standar industri untuk *scrubbing*, *parallax*, *stagger*, dan *timeline* |
| **Styling & Layout** | **Tailwind CSS** atau **Vanilla CSS** | Cepat untuk grid, *spacing*, *backdrop-filter*, dan *soft shadow* |
| **Aksesibilitas Motion** | `gsap.matchMedia()` | Otomatis menonaktifkan efek berat di mobile & menghormati `prefers-reduced-motion` |

Instalasi cepat (jika memakai Vite / React / Next.js):
```bash
npm install gsap lenis
```

Atau via CDN (jika memakai HTML murni):
```html
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>
```

---

## 3. Motion Design Tokens (Standar Rasa Gerak)

Agar animasi terasa mahal dan tidak kaku:
- **Primary Easing (Entrance):** `power3.out` (cepat di awal, mendarat sangat lembut)
- **Scrub Smoothness:** `scrub: 1` atau `scrub: 1.2` (memberi sedikit *lag* elegan saat di-scroll)
- **Entrance Duration:** `0.7s – 1.0s`
- **Stagger Delay:** `0.08s – 0.12s` per kartu/elemen
- **Aturan 60fps (Wajib):** Hanya animasikan properti GPU: `transform` (`x`, `y`, `scale`, `rotate`), `opacity`, dan `clip-path`. **Hindari** menganimasikan `top`, `left`, `width`, `height`, atau `margin`.

---

## 4. Breakdown Animasi Per Section (Blueprint)

### Section 1: Hero Multi-Layer Parallax & Floating Feature Chips
- **Visual:** Headline kiri + CTA, gambar arsitektur/produk kanan (*fade* ke background), mockup HP di tengah bawah, serta 4 *floating chips* di kiri & kanan.
- **Animasi Masuk (On Load):**
  - Headline & subheadline: `y: 40 -> 0`, `opacity: 0 -> 1` (*stagger* `0.1s`).
  - Mockup HP: `y: 80 -> 0`, `scale: 0.95 -> 1`.
  - Floating chips: muncul bergantian dengan efek *pop* halus (`scale: 0.85 -> 1`).
- **Animasi Scroll (Parallax):**
  - Background produk/rumah: bergerak lambat (`yPercent: -8`).
  - Mockup HP: bergerak sedang (`yPercent: -18`) sehingga terasa mengambang di depan layer belakang.
  - Floating chips: kecepatan berbeda-beda (`y: -40` s.d. `-90`) untuk menciptakan kedalaman (*depth*).

### Section 2: Giant Scroll-Scrubbed Marquee + SVG Wave + Video Card
- **Visual:** Teks raksasa (`clamp(4rem, 12vw, 10rem)`) melintang penuh di belakang kartu video *"How it works"*, ditemani garis gelombang SVG berwarna aksen.
- **Animasi Scroll:**
  - Teks marquee bergeser horizontal dari kanan ke kiri (`xPercent: 10 -> -35`) terikat langsung ke posisi scroll (`scrub: 1`).
  - Garis gelombang SVG tergambar seiring scroll menggunakan `strokeDashoffset` dari panjang path penuh ke `0`.
  - Kartu video putih meluncur naik (`y: 60 -> 0`, `opacity: 0 -> 1`) dengan tombol Play yang punya micro-interaction `scale: 1.08` saat hover.

### Section 3: Social Proof Stats (Count-Up) + 3D Tilted Mockup
- **Visual:** Grid statistik 2x2 di sisi kiri, mockup HP miring 3D di sisi kanan.
- **Animasi Scroll:**
  - **Angka kuantitas** (mis. `260+`, `500+`): animasi *count-up* dari `0` ke nilai target saat masuk viewport (`once: true`).
  - **Tahun kalender** (mis. `2007`): cukup *fade-in* + *slide-up* (jangan di-count-up agar tetap natural).
  - **Mockup HP 3D:** masuk dengan rotasi halus (`rotate: -6 -> 0`, `y: 70 -> -20`, `scrub: 1.2`).

### Section 4: Horizontal Product / Device Carousel
- **Visual:** Judul + tombol navigasi kiri/kanan di atas, deretan kartu produk yang sedikit terpotong di tepi kanan (*peek effect*) sebagai petunjuk bisa digeser.
- **Animasi:**
  - Saat masuk viewport, kartu muncul bergantian (*stagger* dari kanan/bawah).
  - Klik tombol panah atau *drag* menggeser track secara mulus (`scroll-snap-type: x mandatory` + `scrollTo` smooth).

### Section 5: Breakout Dark CTA Banner & Footer
- **Visual:** Banner gelap dengan sudut membulat besar (`border-radius: 32px`). Mockup HP menembus keluar batas atas dan bawah kartu (*bleed/overlap*).
- **Animasi:**
  - Banner melakukan sedikit *scale-in* (`scale: 0.96 -> 1`) saat masuk viewport.
  - Mockup HP yang keluar batas bergerak berlawanan arah secara halus (*counter-parallax* `y: 35 -> -35`, `scrub: 1`) untuk menonjolkan efek 3D.

---

## 5. Implementasi Kode Dasar (GSAP + Lenis)

Salin pola inti berikut ke file JavaScript utama Anda (`main.js` / `useEffect` di React):

```javascript
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

// 1. Setup Smooth Scroll (Lenis) sinkron dengan GSAP
const lenis = new Lenis({
  duration: 1.15,
  easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
  smoothWheel: true,
});

lenis.on('scroll', ScrollTrigger.update);
gsap.ticker.add((time) => lenis.raf(time * 1000));
gsap.ticker.lagSmoothing(0);

// 2. Bungkus animasi dengan matchMedia (aman untuk accessibility & mobile)
const mm = gsap.matchMedia();

mm.add('(prefers-reduced-motion: no-preference)', () => {
  // --- SECTION 1: Hero Entrance ---
  gsap.from('.hero-reveal', {
    y: 40,
    opacity: 0,
    duration: 0.9,
    stagger: 0.1,
    ease: 'power3.out',
  });

  // Hero Multi-Layer Parallax
  gsap.to('.hero-phone', {
    yPercent: -18,
    ease: 'none',
    scrollTrigger: {
      trigger: '.hero-section',
      start: 'top top',
      end: 'bottom top',
      scrub: 1,
    },
  });

  gsap.utils.toArray('.floating-chip').forEach((chip) => {
    const speed = Number(chip.dataset.speed) || -50;
    gsap.to(chip, {
      y: speed,
      ease: 'none',
      scrollTrigger: {
        trigger: '.hero-section',
        start: 'top top',
        end: 'bottom top',
        scrub: 1.2,
      },
    });
  });

  // --- SECTION 2: Scroll-Scrubbed Giant Marquee ---
  gsap.fromTo(
    '.marquee-track',
    { xPercent: 8 },
    {
      xPercent: -35,
      ease: 'none',
      scrollTrigger: {
        trigger: '.marquee-section',
        start: 'top bottom',
        end: 'bottom top',
        scrub: 1,
      },
    }
  );

  // SVG Wave Line Draw
  const wavePath = document.querySelector('.wave-path');
  if (wavePath) {
    const length = wavePath.getTotalLength();
    gsap.set(wavePath, { strokeDasharray: length, strokeDashoffset: length });
    gsap.to(wavePath, {
      strokeDashoffset: 0,
      ease: 'none',
      scrollTrigger: {
        trigger: '.marquee-section',
        start: 'top 75%',
        end: 'bottom 40%',
        scrub: 1,
      },
    });
  }

  // --- SECTION 3: Stats Count-Up + 3D Phone Parallax ---
  gsap.utils.toArray('.stat-count').forEach((el) => {
    const target = Number(el.dataset.target) || 0;
    const suffix = el.dataset.suffix || '';
    const counter = { value: 0 };

    gsap.to(counter, {
      value: target,
      duration: 1.6,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: el,
        start: 'top 85%',
        once: true,
      },
      onUpdate: () => {
        el.textContent = `${Math.round(counter.value)}${suffix}`;
      },
    });
  });

  gsap.fromTo(
    '.stats-phone-3d',
    { y: 60, rotate: -5 },
    {
      y: -30,
      rotate: 0,
      ease: 'none',
      scrollTrigger: {
        trigger: '.stats-section',
        start: 'top bottom',
        end: 'bottom top',
        scrub: 1.2,
      },
    }
  );

  // --- SECTION 4: Carousel Card Stagger ---
  gsap.from('.device-card', {
    y: 40,
    opacity: 0,
    duration: 0.7,
    stagger: 0.1,
    ease: 'power3.out',
    scrollTrigger: {
      trigger: '.devices-section',
      start: 'top 80%',
      once: true,
    },
  });

  // --- SECTION 5: Breakout Dark CTA Banner ---
  gsap.fromTo(
    '.cta-phone-breakout',
    { y: 40 },
    {
      y: -40,
      ease: 'none',
      scrollTrigger: {
        trigger: '.cta-banner',
        start: 'top bottom',
        end: 'bottom top',
        scrub: 1,
      },
    }
  );
});
```

---

## 6. Guardrails Kualitas & Aksesibilitas (Agar Lebih Baik dari Referensi)

1. **Kontras Tombol Aksen (WCAG AA ≥ 4.5:1):**
   - Jika memakai hijau cerah (`#22E56B` / `#34D36A`), gunakan **teks gelap (`#0F172A`)**, bukan putih. Jika ingin tetap teks putih, gelapkan hijau ke `#15803D` atau `#16A34A`.
2. **Kontras Tombol Play Video:**
   - Hindari tombol putih di atas gambar produk putih. Beri *dark frosted backdrop* (`rgba(15, 23, 42, 0.75)` + `backdrop-filter: blur(8px)`) agar langsung terbaca.
3. **Logika Angka Statistik:**
   - Gunakan *count-up* hanya untuk metrik kuantitas (`260+`, `500+`). Tahun berdiri (`2007`) cukup *fade-in*, dan selalu sertakan satuan (`5 yrs`) agar jelas tanpa perlu membaca teks kecil.
4. **Responsivitas Mobile:**
   - Pada layar `< 768px`, ubah *floating chips* menjadi grid/baris rapi di bawah HP agar tidak menutupi teks, dan kurangi jarak *parallax* agar tidak menyebabkan *horizontal overflow* (`overflow-x: clip` pada wrapper halaman).
5. **Prefers Reduced Motion:**
   - Semua animasi scroll dibungkus `gsap.matchMedia('(prefers-reduced-motion: no-preference)')` sehingga pengguna sensitif gerak tetap mendapat tampilan statis yang rapi.

---

## 7. Prompt Siap Pakai untuk AI Coding Agent

Anda bisa memberikan instruksi ini bersama file `.md` ini ke AI coding agent:

> "Buatkan landing page produk **[Nama Produk Anda]** bergaya **Scroll-Driven Product Showcase** mengikuti seluruh arsitektur section, motion tokens, kode GSAP + Lenis, dan guardrails aksesibilitas yang ada di `scroll-interactive-website-guide.md`. Gunakan palet warna **[Warna Utama & Aksen Anda]**, pastikan kontras tombol lolos WCAG AA, bebas typo, dan responsif dari mobile hingga desktop."
