# Redesain Website Herbaquatic Indonesia (Laravel Framework)

Proyek ini merupakan hasil redesain website **Herbaquatic Indonesia** menggunakan framework **Laravel** yang diimplementasikan secara presisi sesuai dengan desain Figma:
- **Figma File:** `Untitled` (`HvE1M2JHW5uJNI0K05DuDM`)
- **Figma Node:** `Herbaquatic Indonesia - Redesain Beranda — Copy` (`7:2`)
- **Lokasi Proyek:** `c:\xampp\htdocs\herb2\laravel-herb`

---

## 🌿 Fitur & Bagian Halaman (Sesuai Figma)

1. **Header / Navbar:**
   - Logo ikon & identitas Herbaquatic Indonesia
   - Menu navigasi: *Beranda, Visi Misi & Tujuan, Database Spesies, Galeri Dokumentasi, Berita & Riset, Kontak*
   - Tombol CTA *"Eksplorasi Spesies"* & tombol pencarian
   - Responsif dengan drawer menu mobile

2. **Section 1 (Hero Section — "Tropical Inland Water"):**
   - Tag badge *"REPOSITORI BIOSISTEMATIKA & LIMNOLOGI"*
   - Headline tipografi serif *Playfair Display*
   - CTA *"Jelajahi Database Spesies"* & *"Unduh Publikasi Riset"*
   - 3 Micro-stats ribbon: *3.11M km²*, *6.40M km²*, *100+ Spesies*
   - Visual Anchor: Foto habitat ripari sungai Kalimantan dengan *Inland Limnology Index floating card*

3. **Section 2 (Visi, Misi & Tujuan Institusional):**
   - Kartu Visi dan Misi (badge hijau *"Jaringan Komunitas & Akademisi Terpadu"*)
   - Kartu Tujuan (badge terracotta *"Pertukaran Informasi Biodiversitas Global"*)

4. **Section 3 (Tentang Herbaquatic & Peta Keanekaragaman):**
   - Narasi pendirian (17 Agustus 2019) oleh Media Fitri Isma Nugraha, Helmy, & Eni Dwi Wardhani
   - Archival Card dengan badge *"HI"*, cakupan wilayah, dan indikator spesies (*Bucephalandra*, *Ottelia*, *Cryptocoryne*)

5. **Section 4 (Katalog Koleksi "TUMBUHAN AKUATIK"):**
   - Tab filter dinamis (*Semua Wilayah, Sulawesi, Kalimantan, Komersial*)
   - Kartu spesimen dengan parameter kualitas air (pH, arus/penyinaran, suhu)
   - Badge status konservasi & habitat

6. **Section 5 (Dewan Pakar & Peneliti — 14 Members):**
   - Quote *"Anggota Herbaquatic Indonesia meliputi semua pecinta tanaman air"*
   - 14 kartu profil peneliti BRIN, dosen universitas (UI, Polines, Politani Pangkep), dan pengembang sistem web

7. **Section 6 (Galeri Dokumentasi Ekspedisi — Bento Grid):**
   - Tata letak Bento Grid 6 item (fitur besar ekspedisi Kalimantan, laboratorium, habitat in-situ, danau purba Sulawesi, plasma nutfah, herbaria digital)
   - Dilengkapi *Image Lightbox Modal* interaktif ketika gambar diklik

8. **Section 7 (Berita Terkini & Kebijakan Riset):**
   - Warta terverifikasi KKP & BRBIH
   - 3 artikel riset dan peluang bisnis tanaman air

9. **Section 8 (Call to Action — Akselerasi Konservasi Perairan Darat):**
   - Latar belakang warna hijau botani mendalam dengan ambient aura
   - Akses Portal Spesies & Hubungi Tim Konsorsium Riset

10. **Footer:**
    - Repositori informasi & tautan ilmiah
    - Kolom Taksonomi & Wilayah
    - Kolom Tautan Singkat
    - Mitra Konsorsium Riset (BRIN Biosistematika, UI, Polines, Politani Pangkep)
    - Kebijakan data & hak cipta

---

## 🚀 Cara Menjalankan Aplikasi

### Opsi 1: Menggunakan Artisan Dev Server (Rekomendasi)
Buka terminal / PowerShell di folder proyek:
```bash
cd c:\xampp\htdocs\herb2\laravel-herb
php artisan serve
```
Buka browser di:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

### Opsi 2: Menggunakan XAMPP Apache
Pastikan service Apache di XAMPP Control Panel dalam keadaan **Start**.
Buka browser di:
👉 **`http://localhost/herb2/laravel-herb/public/`**

---

## 🗄️ Konfigurasi Database MySQL (XAMPP)

Pengaturan `.env` sudah dikonfigurasi untuk database MySQL XAMPP:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=herbaqua_kkp
DB_USERNAME=root
DB_PASSWORD=
```

Ketika service MySQL di XAMPP telah dinyalakan, Anda dapat menjalankan migrasi dan seeder data lengkap dengan perintah:
```bash
cd c:\xampp\htdocs\herb2\laravel-herb
php artisan migrate --seed
```

*(Catatan: Aplikasi telah dilengkapi mekanisme graceful fallback otomatis, sehingga tampilan dan fungsi halaman tetap berjalan sempurna 100% dengan data lengkap meskipun database MySQL belum dinyalakan).*
