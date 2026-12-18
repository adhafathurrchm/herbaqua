<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Member;
use App\Models\Species;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            [
                'value' => '3.11M',
                'label' => 'km² Perairan Pedalaman & Kepulauan',
                'highlight' => false,
            ],
            [
                'value' => '6.40M',
                'label' => 'km² Total Luas Teritorial Perairan',
                'highlight' => false,
            ],
            [
                'value' => '100+',
                'label' => 'Spesies Air Endemik & Dunia',
                'highlight' => true,
            ],
        ];

        // Default Dataset (matching Figma node 7:2)
        $defaultSpecies = [
            [
                'id' => 1,
                'name' => 'Bucephalandra sp.',
                'family' => 'Araceae',
                'habit' => 'Arus Cepat (Rheophytic)',
                'badge' => 'ENDEMIK KALIMANTAN',
                'status' => 'Status: Konservasi Tinggi',
                'status_type' => 'danger',
                'region' => 'kalimantan',
                'description' => 'Tumbuhan akuatik khas Kalimantan dengan adaptasi kuat menempel pada batuan sungai berarus deras.',
                'image' => asset('images/species_bucephalandra.png'),
                'url' => url('/database?region=kalimantan'),
                'db_count' => 195,
                'db_title' => 'Eksplorasi Database Spesies Kalimantan (195 Data)',
                'params' => [
                    ['label' => 'pH Air', 'value' => '5.8 - 6.8'],
                    ['label' => 'Arus Air', 'value' => 'Sedang'],
                    ['label' => 'Suhu', 'value' => '22 - 27°C'],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Ottelia & Paku Akuatik',
                'family' => 'Hydrocharitaceae',
                'habit' => 'Danau Vulkanik Matano',
                'badge' => 'ENDEMIK SULAWESI',
                'status' => 'Danau Kuno Malili',
                'status_type' => 'success',
                'region' => 'sulawesi',
                'description' => 'Spesimen flora air dari ekosistem danau purba Sulawesi Selatan yang kaya mineral besi dan berkarakter unik.',
                'image' => asset('images/species_ottelia.png'),
                'url' => url('/database?region=sulawesi'),
                'db_count' => 150,
                'db_title' => 'Eksplorasi Database Spesies Sulawesi (150 Data)',
                'params' => [
                    ['label' => 'pH Air', 'value' => '7.5 - 8.5'],
                    ['label' => 'Penyinaran', 'value' => 'Tinggi'],
                    ['label' => 'Suhu', 'value' => '26 - 30°C'],
                ],
            ],
            [
                'id' => 3,
                'name' => 'Tumbuhan Akuatik Dunia',
                'family' => 'Koleksi Dunia',
                'habit' => 'Koleksi Internasional',
                'badge' => 'TANAMAN AIR DUNIA',
                'status' => 'Koleksi Global',
                'status_type' => 'primary',
                'region' => 'dunia',
                'description' => 'Inventarisasi dan preservasi ragam spesies flora perairan tawar dari berbagai kawasan belahan dunia.',
                'image' => asset('images/species_komersial.png'),
                'url' => url('/database?region=dunia'),
                'db_count' => 786,
                'db_title' => 'Eksplorasi Database Spesies Dunia (786 Data)',
                'params' => [
                    ['label' => 'pH Air', 'value' => '6.5 - 7.5'],
                    ['label' => 'Adaptasi', 'value' => 'Kuat'],
                    ['label' => 'Pasar', 'value' => 'Global'],
                ],
            ],
        ];

        $defaultMembers = [
            [
                'no' => 1,
                'name' => 'Media Fitri Isma Nugraha',
                'badge' => 'Inisiator',
                'badge_style' => 'initiator',
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Biosistematika & Limnologi',
                'col_span' => 1,
            ],
            [
                'no' => 2,
                'name' => 'Helmy',
                'badge' => 'Inisiator',
                'badge_style' => 'initiator-alt',
                'affiliation' => 'Dosen Teknik Elektro dan Telekomunikasi Politeknik Negeri Semarang',
                'specialty' => 'Instrumentasi Akuatik',
                'col_span' => 1,
            ],
            [
                'no' => 3,
                'name' => 'Eni Dwi Wardhani',
                'badge' => 'Inisiator',
                'badge_style' => 'initiator-alt',
                'affiliation' => 'Dosen Teknik Elektro dan Telekomunikasi Politeknik Negeri Semarang',
                'specialty' => 'Teknologi Informasi',
                'col_span' => 1,
            ],
            [
                'no' => 4,
                'name' => 'Rossa Yunita',
                'badge' => null,
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Riset Biologi Molekuler',
                'col_span' => 1,
            ],
            [
                'no' => 5,
                'name' => 'Wening Enggarini',
                'badge' => null,
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Kultur Jaringan & Taksonomi',
                'col_span' => 1,
            ],
            [
                'no' => 6,
                'name' => 'Reflinur',
                'badge' => null,
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Genetika Populasi',
                'col_span' => 1,
            ],
            [
                'no' => 7,
                'name' => 'Muh Alias Rajamuddin',
                'badge' => null,
                'affiliation' => 'Dosen Budidaya Perikanan dan Perairan Darat dari Politeknik Negeri Pangkep Sulawesi Selatan',
                'specialty' => 'Ekologi Perairan Darat',
                'col_span' => 1,
            ],
            [
                'no' => 8,
                'name' => 'Hessy Novita',
                'badge' => null,
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Kesehatan Biota Akuatik',
                'col_span' => 1,
            ],
            [
                'no' => 9,
                'name' => 'Atriyon Julzarika',
                'badge' => null,
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Geospasial & Pemetaan Habitat',
                'col_span' => 1,
            ],
            [
                'no' => 10,
                'name' => 'Luki Sibehi',
                'badge' => null,
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Konservasi Flora Rawa Gambut',
                'col_span' => 1,
            ],
            [
                'no' => 11,
                'name' => 'Kayat',
                'badge' => null,
                'affiliation' => 'Peneliti — Badan Riset dan Inovasi Nasional (BRIN)',
                'specialty' => 'Ekologi Lahan Basah',
                'col_span' => 1,
            ],
            [
                'no' => 12,
                'name' => 'Berna Elya',
                'badge' => null,
                'affiliation' => 'Dosen Fakultas Farmasi Universitas Indonesia',
                'specialty' => 'Fitokimia & Farmakognosi',
                'col_span' => 1,
            ],
            [
                'no' => 13,
                'name' => 'Anita Nur Widdia S. & Annisa Ayuningtyas',
                'badge' => 'Pengembang Web',
                'badge_style' => 'developer',
                'affiliation' => 'mahasiswa Politeknik Negeri Semarang yang berkontribusi dalam pembuatan Sistem Informasi Tanaman Hias Air berbasis web',
                'specialty' => 'Pengembangan Database Web Tahap I',
                'col_span' => 2,
            ],
            [
                'no' => 14,
                'name' => "Dhiya' Lubna Wati & Rosma Umi Mahtum",
                'badge' => 'Pengembang Web',
                'badge_style' => 'developer',
                'affiliation' => 'mahasiswa Politeknik Negeri Semarang yang berkontribusi dalam pengembangan Sistem Informasi Tanaman Hias Air berbasis web',
                'specialty' => 'Pengembangan Sistem Informasi & Repositori',
                'col_span' => 2,
            ],
        ];

        $defaultGallery = [
            [
                'id' => 1,
                'title' => 'Eksplorasi Perairan Gambut Kalimantan',
                'category' => 'EKSPEDISI LAPANGAN',
                'subtitle' => 'Koleksi spesimen Cryptocoryne dan analisis parameter keasaman air gambut.',
                'image' => asset('images/gallery_kalimantan.png'),
                'is_large' => true,
                'col_span' => 2,
                'row_span' => 1,
            ],
            [
                'id' => 2,
                'title' => 'Identifikasi Morfologi',
                'category' => 'LABORATORIUM',
                'subtitle' => 'Studi struktur bunga dan spatha di bawah mikroskop stereo.',
                'image' => asset('images/gallery_lab.png'),
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
            [
                'id' => 3,
                'title' => 'Spesies Rheofit Alami',
                'category' => 'HABITAT IN-SITU',
                'subtitle' => 'Dokumentasi Bucephalandra yang bertahan di arus riam sungai.',
                'image' => asset('images/gallery_macro.png'),
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
            [
                'id' => 4,
                'title' => 'Danau Matano & Towuti',
                'category' => 'DANAU KUNO',
                'subtitle' => 'Survei flora endemik danau ultra-oligotrofik purba Sulawesi Selatan.',
                'image' => asset('images/gallery_lake.png'),
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
            [
                'id' => 5,
                'title' => 'Plasma Nutfah Tanaman Hias Air',
                'category' => 'KOLEKSI EX-SITU',
                'subtitle' => 'Pengembangan biakan budidaya ramah lingkungan untuk mengurangi eksploitasi alam.',
                'image' => asset('images/gallery_aquascape.png'),
                'is_large' => true,
                'col_span' => 2,
                'row_span' => 1,
            ],
            [
                'id' => 6,
                'title' => 'Herbaria Digital',
                'category' => 'PRESERVASI',
                'subtitle' => 'Digitalisasi tipe spesimen dan lembar herbarium untuk akses terbuka.',
                'image' => asset('images/gallery_herbarium.png'),
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
        ];

        $defaultNews = [
            [
                'id' => 1,
                'tag' => 'Jakarta (8/11) • Kebijakan & Inovasi',
                'category' => 'BERITA',
                'title' => '[PRESSCON] KKP Kembangkan Inovasi Tanaman Hias Air…',
                'excerpt' => 'Jakarta (8/11) – Tanaman air atau biasa disebut aquatic plant atau flora aquatic merupakan bagian dari perikanan akuakultur yang memiliki potensi ekspor tinggi serta peran penting menjaga keanekaragaman hayati.',
                'image' => asset('images/news_kkp_inovasi.png'),
                'link' => '#',
            ],
            [
                'id' => 2,
                'tag' => 'BRSDM KP • Peluang Pasar',
                'category' => 'BERITA',
                'title' => 'KKP: Peluang Bisnis dari Tanaman Hias Air',
                'excerpt' => 'KEPALA Badan Riset dan SDM Kelautan dan Perikanan (BRSDM KP) KKP Sjarief Widjaja mengungkap peluang bisnis baru yang bisa digerakkan melalui budidaya flora akuatik endemik nusantara.',
                'image' => asset('images/news_peluang_bisnis.png'),
                'link' => '#',
            ],
            [
                'id' => 3,
                'tag' => 'BRBIH Depok • Produk Riset',
                'category' => 'BERITA',
                'title' => 'Luncurkan 5 Produk, BRBIH Siapkan berbagai Solusi di…',
                'excerpt' => 'BALAI RISET BUDIDAYA IKAN HIAS (BRBIH) sebagai satu-satunya lembaga riset ikan dan tanaman hias perairan air tawar meluncurkan ragam produk formulasi dan teknologi propagasi flora akuatik.',
                'image' => asset('images/news_brbih_5produk.png'),
                'link' => '#',
            ],
        ];

        $defaultVideos = [
            [
                'id' => 1,
                'title' => 'Eksplorasi Keanekaragaman Bucephalandra di Arus Deras Kalimantan',
                'category' => 'EKSPEDISI PERAIRAN',
                'tipe' => 'youtube',
                'video' => 'https://www.youtube.com/watch?v=S2VwZ_q4z8c',
                'embed_url' => 'https://www.youtube.com/embed/S2VwZ_q4z8c?autoplay=1&rel=0',
                'thumb' => asset('images/gallery_kalimantan.png'),
                'badge' => 'YouTube',
                'duration' => '14:20',
                'author' => 'Tim Ekspedisi Herbaquatic',
            ],
            [
                'id' => 2,
                'title' => 'Observasi Spesies Endemik & Limnologi Danau Purba Matano & Towuti',
                'category' => 'DANAU KUNO SULAWESI',
                'tipe' => 'youtube',
                'video' => 'https://www.youtube.com/watch?v=0hY1jN2A5hM',
                'embed_url' => 'https://www.youtube.com/embed/0hY1jN2A5hM?autoplay=1&rel=0',
                'thumb' => asset('images/gallery_lake.png'),
                'badge' => 'YouTube',
                'duration' => '09:45',
                'author' => 'Peneliti Limnologi BRIN',
            ],
            [
                'id' => 3,
                'title' => 'Teknik Kultur Jaringan & Perbanyakan Ex-situ Tanaman Air',
                'category' => 'LABORATORIUM & BIOTEK',
                'tipe' => 'youtube',
                'video' => 'https://www.youtube.com/watch?v=kY7wV2Yd8wU',
                'embed_url' => 'https://www.youtube.com/embed/kY7wV2Yd8wU?autoplay=1&rel=0',
                'thumb' => asset('images/gallery_lab.png'),
                'badge' => 'YouTube',
                'duration' => '11:15',
                'author' => 'Laboratorium Kultur Biota',
            ],
            [
                'id' => 4,
                'title' => 'Dokumentasi Habitat Rheofitik & Parameter Kualitas Air',
                'category' => 'HABITAT IN-SITU',
                'tipe' => 'mp4',
                'video' => 'videos/1789355800_ssstik.io__homeliving_finds_1789355594650.mp4',
                'embed_url' => asset('videos/1789355800_ssstik.io__homeliving_finds_1789355594650.mp4'),
                'thumb' => asset('videos/thumb_1789355800_WhatsApp Image 2026-09-14 at 10.16.16.jpeg'),
                'badge' => 'MP4 Lokal',
                'duration' => '02:30',
                'author' => 'Koleksi Dokumentasi Herbarium',
            ],
        ];

        $defaultAbout = [
            'visi' => 'Herbaquatic Indonesia menyatukan orang-orang dengan minat yang sama dalam memahami dan mengenal tumbuhan air dan habitat perairan di Indonesia.',
            'misi' => 'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
            'judul_about' => 'Tentang Herbaquatic',
            'isi_about' => 'Indonesia merupakan negara dengan luas perairan pedalaman dan perairan kepulauan Indonesia 3.110.000 km², dengan luas total perairan Indonesia adalah 6.400.000 km². Luasnya perairan Indonesia memiliki banyak biodiversitas air (hewan air dan tumbuhan air). Herbaquatic Indonesia merupakan kumpulan data tumbuhan air Indonesia dan dunia yang berisi informasi spesies tumbuhan air dan data biologinya. Herbaquatic Indonesia digagas dan didirikan dalam kolaborasi scientific antara Peneliti dan Dosen Indonesia pada tanggal 17 Agustus 2019 yang digagas oleh <strong>Media Fitri Isma Nugraha</strong>, <strong>Helmy</strong>, dan <strong>Eni Dwi Wardhani</strong>.<br><br>Herbaquatic Indonesia diharapkan dapat menjadi pionir informasi tanaman air bagi masyarakat, mahasiswa, pegiat lingkungan perairan (konservasionis) dan hobbyist, untuk mengetahui spesies tanaman air yang ada di Indonesia (endemik) dan dunia (komersil), yang berisikan informasi spesies dan data biologinya.',
            'foto_about' => asset('images/hero_river.png'),
        ];

        // Attempt database load if connection & tables are available
        $species = $defaultSpecies;
        $members = $defaultMembers;
        $gallery = [];
        $news = $defaultNews;
        $videoGallery = [];
        $aboutData = $defaultAbout;

        $defaultHero = [
            'badge_text' => 'REPOSITORI TUMBUHAN INDONESIA',
            'hero_title' => 'Tropical Inland Water',
            'hero_lead' => 'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
            'btn1_text' => 'Jelajahi Database Spesies',
            'btn1_url' => '#database-spesies',
            'btn2_text' => 'Unduh Publikasi Riset',
            'btn2_url' => '#galeri',
        ];

        $defaultSlides = [
            [
                'id_slide' => 1,
                'gambar' => 'hero-slide-1.jpg',
                'tag' => 'HABITAT RIPARIAN ALAMI',
                'judul' => 'Air Terjun Mata Buntu',
                'deskripsi' => 'Luwu Timur, Sulawesi Selatan.',
            ],
            [
                'id_slide' => 2,
                'gambar' => 'laut.jpg',
                'tag' => 'EKOSISTEM PESISIR & LAUT',
                'judul' => 'Danau Oemasapoka',
                'deskripsi' => 'Rote Ndao, Nusa Tenggara Timur (NTT)',
            ],
            [
                'id_slide' => 3,
                'gambar' => 'laut2.jpg',
                'tag' => 'BIODIVERSITAS TERUMBU & LAMUN',
                'judul' => 'Danau Oemasapoka',
                'deskripsi' => 'Rote Ndao, Nusa Tenggara Timur (NTT)',
            ],
        ];

        $heroData = $defaultHero;
        $heroSlides = $defaultSlides;

        $defaultVisiMisi = [
            'label_fondasi' => 'FONDASI KELEMBAGAAN',
            'judul_utama' => 'Visi, Misi & Tujuan Herbaquatic Indonesia',
            'subjudul' => 'Komitmen ilmiah Herbaquatic Indonesia dalam melestarikan plasma nutfah perairan nusantara.',
            'card1_judul' => 'Visi & Misi',
            'card1_isi' => 'Herbaquatic Indonesia menyatukan orang-orang dengan minat yang sama dalam memahami dan mengenal tumbuhan air dan habitat perairan di Indonesia.',
            'card1_badge' => 'Jaringan Komunitas & Akademisi Terpadu',
            'card2_judul' => 'Tujuan',
            'card2_isi' => 'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
            'card2_badge' => 'Pertukaran Informasi Biodiversitas Global',
        ];
        $visiMisiData = $defaultVisiMisi;

        $defaultTentang = [
            'badge_text'       => 'DIDIRIKAN 17 AGUSTUS 2019',
            'judul'            => 'Tentang Herbaquatic',
            'ringkasan'        => 'Herbaquatic Indonesia merupakan pusat riset biosistematika, repositori herbarium digital, dan konservasi plasma nutfah tumbuhan perairan nusantara yang menyatukan peneliti Badan Riset dan Inovasi Nasional (BRIN), akademisi perguruan tinggi, serta penggiat lingkungan perairan.',
            'konten'           => 'Herbaquatic Indonesia, yang didirikan pada 17 Agustus 2019 oleh Media Fitri Isma Nugraha, Helmy, dan Eni Dwi Wardhani, adalah basis data tumbuhan air nusantara dan dunia yang memuat informasi spesies serta data biologinya untuk mendukung potensi perairan Indonesia seluas 6.400.000 km², sekaligus berfungsi sebagai pusat informasi bagi masyarakat, mahasiswa, konservasionis, dan penghobi dalam mengenali tanaman air endemik maupun dunia.',
            'katalog_judul'    => 'Katalog Limnologi Nasional',
            'katalog_subjudul' => 'Dokumentasi Tumbuhan Air Nusantara',
            'region1_nama'     => 'KALIMANTAN',
            'region1_spesies'  => 'Bucephalandra',
            'region2_nama'     => 'SULAWESI',
            'region2_spesies'  => 'Ottelia & Eriocaulon',
            'region3_nama'     => 'DUNIA',
            'region3_spesies'  => 'Cryptocoryne sp.',
            'region4_nama'     => 'GULMA',
            'region4_spesies'  => 'Koleksi Gulma',
        ];
        $tentangData = $defaultTentang;
        $regionVisibility = [
            'kalimantan' => true,
            'sulawesi'   => false,
            'dunia'      => true,
            'gulma'      => true,
        ];

        try {
            // 0. KELOLA BERANDA (TEKS & SLIDER FOTO) DARI DATABASE AQUADMIN
            if (Schema::hasTable('beranda')) {
                $dbBeranda = DB::table('beranda')->where('id', 1)->first();
                if ($dbBeranda) {
                    if (!empty($dbBeranda->badge_text)) $heroData['badge_text'] = $dbBeranda->badge_text;
                    if (!empty($dbBeranda->hero_title)) $heroData['hero_title'] = $dbBeranda->hero_title;
                    if (!empty($dbBeranda->hero_lead)) $heroData['hero_lead'] = $dbBeranda->hero_lead;
                    if (!empty($dbBeranda->btn1_text)) $heroData['btn1_text'] = $dbBeranda->btn1_text;
                    if (!empty($dbBeranda->btn1_url)) $heroData['btn1_url'] = $dbBeranda->btn1_url;
                    if (!empty($dbBeranda->btn2_text)) $heroData['btn2_text'] = $dbBeranda->btn2_text;
                    if (!empty($dbBeranda->btn2_url)) $heroData['btn2_url'] = $dbBeranda->btn2_url;
                }
            }

            if (Schema::hasTable('hero_slides')) {
                $dbSlides = DB::table('hero_slides')->orderBy('nomor_urut', 'asc')->get();
                if ($dbSlides->isNotEmpty()) {
                    $heroSlides = $dbSlides->map(function ($s) {
                        return [
                            'id_slide' => $s->id_slide,
                            'gambar' => $s->gambar,
                            'tag' => $s->tag ?? '',
                            'judul' => $s->judul ?? '',
                            'deskripsi' => $s->deskripsi ?? '',
                        ];
                    })->toArray();
                }
            }

            // 0.B VISI, MISI & TUJUAN DARI TABEL 'visi_misi' AQUADMIN
            if (Schema::hasTable('visi_misi')) {
                $dbVisiMisi = DB::table('visi_misi')->where('id', 1)->first();
                if ($dbVisiMisi) {
                    if (!empty($dbVisiMisi->label_fondasi)) $visiMisiData['label_fondasi'] = $dbVisiMisi->label_fondasi;
                    if (!empty($dbVisiMisi->judul_utama)) $visiMisiData['judul_utama'] = $dbVisiMisi->judul_utama;
                    if (!empty($dbVisiMisi->subjudul)) $visiMisiData['subjudul'] = $dbVisiMisi->subjudul;
                    if (!empty($dbVisiMisi->card1_judul)) $visiMisiData['card1_judul'] = $dbVisiMisi->card1_judul;
                    if (!empty($dbVisiMisi->card1_isi)) $visiMisiData['card1_isi'] = $dbVisiMisi->card1_isi;
                    if (!empty($dbVisiMisi->card1_badge)) $visiMisiData['card1_badge'] = $dbVisiMisi->card1_badge;
                    if (!empty($dbVisiMisi->card2_judul)) $visiMisiData['card2_judul'] = $dbVisiMisi->card2_judul;
                    if (!empty($dbVisiMisi->card2_isi)) $visiMisiData['card2_isi'] = $dbVisiMisi->card2_isi;
                    if (!empty($dbVisiMisi->card2_badge)) $visiMisiData['card2_badge'] = $dbVisiMisi->card2_badge;
                }
            }

            // 0.C KELOLA TENTANG HERBAQUATIC DARI DATABASE AQUADMIN
            if (Schema::hasTable('tentang')) {
                $dbTentang = DB::table('tentang')->where('id', 1)->first() ?? DB::table('tentang')->orderByDesc('id')->first();
                if ($dbTentang) {
                    if (!empty($dbTentang->badge_text)) $tentangData['badge_text'] = $dbTentang->badge_text;
                    if (!empty($dbTentang->judul)) $tentangData['judul'] = $dbTentang->judul;
                    if (!empty($dbTentang->ringkasan)) $tentangData['ringkasan'] = $dbTentang->ringkasan;
                    if (!empty($dbTentang->konten)) $tentangData['konten'] = $dbTentang->konten;
                    if (!empty($dbTentang->katalog_judul)) $tentangData['katalog_judul'] = $dbTentang->katalog_judul;
                    if (!empty($dbTentang->katalog_subjudul)) $tentangData['katalog_subjudul'] = $dbTentang->katalog_subjudul;
                    if (!empty($dbTentang->region1_nama)) $tentangData['region1_nama'] = $dbTentang->region1_nama;
                    if (!empty($dbTentang->region1_spesies)) $tentangData['region1_spesies'] = $dbTentang->region1_spesies;
                    if (!empty($dbTentang->region2_nama)) $tentangData['region2_nama'] = $dbTentang->region2_nama;
                    if (!empty($dbTentang->region2_spesies)) $tentangData['region2_spesies'] = $dbTentang->region2_spesies;
                    if (!empty($dbTentang->region3_nama)) $tentangData['region3_nama'] = $dbTentang->region3_nama;
                    if (!empty($dbTentang->region3_spesies)) $tentangData['region3_spesies'] = $dbTentang->region3_spesies;
                    if (!empty($dbTentang->region4_nama)) $tentangData['region4_nama'] = $dbTentang->region4_nama;
                    if (!empty($dbTentang->region4_spesies)) $tentangData['region4_spesies'] = $dbTentang->region4_spesies;
                }
            }

            // 1. TENTANG & VISI MISI DARI TABEL 'about' AQUADMIN
            if (Schema::hasTable('about')) {
                $dbAbout = DB::table('about')->orderByDesc('id_about')->first();
                if ($dbAbout) {
                    if (!empty($dbAbout->visi)) {
                        $cleanVisi = strip_tags($dbAbout->visi);
                        $cleanVisi = html_entity_decode($cleanVisi, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $cleanVisi = str_replace(["\xc2\xa0", '&nbsp;'], ' ', $cleanVisi);
                        $aboutData['visi'] = trim(preg_replace('/\s+/', ' ', $cleanVisi));
                    }
                    if (!empty($dbAbout->misi)) {
                        $cleanMisi = strip_tags($dbAbout->misi);
                        $cleanMisi = html_entity_decode($cleanMisi, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $cleanMisi = str_replace(["\xc2\xa0", '&nbsp;'], ' ', $cleanMisi);
                        $aboutData['misi'] = trim(preg_replace('/\s+/', ' ', $cleanMisi));
                    }
                    if (!empty($dbAbout->judul_about)) {
                        $cleanJudul = strip_tags($dbAbout->judul_about);
                        $cleanJudul = html_entity_decode($cleanJudul, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $cleanJudul = str_replace(["\xc2\xa0", '&nbsp;'], ' ', $cleanJudul);
                        $aboutData['judul_about'] = trim(preg_replace('/\s+/', ' ', $cleanJudul));
                    }
                    if (!empty($dbAbout->isi_about)) {
                        // Jika isi_about memuat dump tim lama, ekstrak hanya paragraf narasi pengantar
                        if (preg_match('/<div class="about-description">(.*?)<\/div>/s', $dbAbout->isi_about, $matches)) {
                            $aboutData['isi_about'] = trim($matches[1]);
                        } else {
                            $cleanIsi = preg_replace('/<div class="team-section-wrapper".*$/s', '', $dbAbout->isi_about);
                            $aboutData['isi_about'] = trim($cleanIsi);
                        }
                    }
                    if (!empty($dbAbout->foto_about)) {
                        $aboutData['foto_about'] = $this->resolvePlantPhoto($dbAbout->foto_about) ?? asset('images/hero_river.png');
                    }
                }
            }

            // 1.B DEWAN PAKAR & MEMBER HERBAQUATIC DARI TABEL 'member'
            if (Schema::hasTable('member')) {
                $dbMembers = DB::table('member')->orderByRaw('CAST(nomor_urut AS UNSIGNED) ASC')->orderBy('id_member', 'asc')->get();
                if ($dbMembers->isNotEmpty()) {
                    $members = $dbMembers->map(function ($m, $idx) {
                        return [
                            'id' => $m->id_member,
                            'no' => $idx + 1,
                            'name' => $m->nama,
                            'badge' => $m->badge ?: null,
                            'badge_style' => $m->badge_style ?: 'default',
                            'affiliation' => $m->afiliasi,
                            'specialty' => $m->keahlian,
                            'col_span' => (int)($m->col_span ?: 1),
                        ];
                    })->toArray();
                }
            }

            // 2. KATALOG SPESIES: DIAMBIL DINAMIS DARI DATABASE "DATA TANAMAN" (data, data_sulawesi, dunia)
            $countKalimantan = 195;
            $countSulawesi = 150;
            $countKomersial = 786;

            if (Schema::hasTable('data')) {
                $countKalimantan = DB::table('data')->count();
            }
            if (Schema::hasTable('data_sulawesi')) {
                $countSulawesi = DB::table('data_sulawesi')->count();
            }
            if (Schema::hasTable('dunia')) {
                $countKomersial = DB::table('dunia')->count();
            }

            // Inisialisasi default 3 kartu jika tabel belum ada
            $cardKalimantan = [
                'id' => 1,
                'name' => 'Bucephalandra sp.',
                'family' => 'Araceae',
                'habit' => 'Sungai Berarus Deras',
                'badge' => 'ENDEMIK KALIMANTAN',
                'status' => 'Data Kalimantan',
                'status_type' => 'danger',
                'region' => 'kalimantan',
                'description' => 'Inventarisasi tumbuhan air endemik Kalimantan pada database Herbaquatic.',
                'image' => null,
                'url' => url('/database?region=kalimantan'),
                'db_table' => 'data',
                'db_count' => $countKalimantan,
                'db_title' => 'Eksplorasi Database Spesies Kalimantan (' . $countKalimantan . ' Data)',
                'params' => [
                    ['label' => 'Total Koleksi', 'value' => $countKalimantan . ' Data'],
                    ['label' => 'Wilayah', 'value' => 'Kalimantan'],
                    ['label' => 'Kategori', 'value' => 'Endemik'],
                ],
            ];

            $cardSulawesi = [
                'id' => 2,
                'name' => 'Flora Air Sulawesi',
                'family' => 'Hydrocharitaceae',
                'habit' => 'Danau & Rawa Sulawesi',
                'badge' => 'ENDEMIK SULAWESI',
                'status' => 'Data Sulawesi',
                'status_type' => 'success',
                'region' => 'sulawesi',
                'description' => 'Inventarisasi flora perairan Sulawesi pada database Herbaquatic.',
                'image' => null,
                'url' => url('/database?region=sulawesi'),
                'db_table' => 'data_sulawesi',
                'db_count' => $countSulawesi,
                'db_title' => 'Eksplorasi Database Spesies Sulawesi (' . $countSulawesi . ' Data)',
                'params' => [
                    ['label' => 'Total Koleksi', 'value' => $countSulawesi . ' Data'],
                    ['label' => 'Wilayah', 'value' => 'Sulawesi'],
                    ['label' => 'Kategori', 'value' => 'Endemik'],
                ],
            ];

            $cardDunia = [
                'id' => 3,
                'name' => 'Tanaman Air Dunia',
                'family' => 'Koleksi Dunia',
                'habit' => 'Koleksi Internasional',
                'badge' => 'TANAMAN AIR DUNIA',
                'status' => 'Koleksi Global',
                'status_type' => 'primary',
                'region' => 'dunia',
                'description' => 'Inventarisasi flora akuatik dunia pada database Herbaquatic.',
                'image' => null,
                'url' => url('/database?region=dunia'),
                'db_table' => 'dunia',
                'db_count' => $countKomersial,
                'db_title' => 'Eksplorasi Database Spesies Dunia (' . $countKomersial . ' Data)',
                'params' => [
                    ['label' => 'Total Koleksi', 'value' => $countKomersial . ' Data'],
                    ['label' => 'Cakupan', 'value' => 'Global'],
                    ['label' => 'Kategori', 'value' => 'Dunia'],
                ],
            ];

            // 1. Ambil spesimen nyata pertama dari tabel `data` (Kalimantan)
            if (Schema::hasTable('data')) {
                $plantK = DB::table('data')
                    ->leftJoin('spesies', 'data.id_spesies', '=', 'spesies.id_spesies')
                    ->leftJoin('bentuk', 'data.id_bentuk', '=', 'bentuk.id_bentuk')
                    ->leftJoin('ujungdaun', 'data.id_ujungdaun', '=', 'ujungdaun.id_ujungdaun')
                    ->leftJoin('tepidaun', 'data.id_tepidaun', '=', 'tepidaun.id_tepidaun')
                    ->select('data.*', 'spesies.nama_spesies', 'bentuk.bentuk_daun', 'ujungdaun.bentuk_ujungdaun', 'tepidaun.tepi_daun')
                    ->orderBy('data.id', 'asc')
                    ->first();

                if ($plantK) {
                    $sciNameK = $plantK->nama_spesies ?: 'Bucephalandra sp.';
                    $nameK = $plantK->nama_daun ?: $sciNameK;
                    $cardKalimantan['name'] = $nameK;
                    $cardKalimantan['family'] = 'Araceae';
                    $cardKalimantan['habit'] = $sciNameK;
                    $cardKalimantan['badge'] = 'ENDEMIK KALIMANTAN';
                    $cardKalimantan['status'] = !empty($plantK->dna) ? 'Sekuens DNA Tersedia' : 'Koleksi Terverifikasi';
                    $cardKalimantan['status_type'] = !empty($plantK->dna) ? 'danger' : 'primary';
                    $cardKalimantan['description'] = 'Spesimen flora air endemik Kalimantan ' . $nameK . ' (' . $sciNameK . ') dengan karakteristik morfologi daun ' . ($plantK->bentuk_daun ?? 'khas') . '.';
                    $cardKalimantan['image'] = $this->resolvePlantPhoto($plantK->foto);
                    $cardKalimantan['db_count'] = $countKalimantan;
                    $cardKalimantan['db_title'] = 'Eksplorasi Database Spesies Kalimantan (' . $countKalimantan . ' Data)';
                    $cardKalimantan['params'] = [
                        ['label' => 'Bentuk Daun', 'value' => $plantK->bentuk_daun ?: 'Khas'],
                        ['label' => 'Ukuran Daun', 'value' => ($plantK->ukuran_panjang ?: '-') . ' × ' . ($plantK->ukuran_lebar ?: '-') . ' cm'],
                        ['label' => 'Panjang DNA', 'value' => !empty($plantK->panjang_dna) ? trim($plantK->panjang_dna) . ' bp' : (empty($plantK->dna) ? '-' : 'Tersedia')],
                    ];
                }
            }

            // 2. Ambil spesimen nyata pertama dari tabel `data_sulawesi` (Sulawesi)
            if (Schema::hasTable('data_sulawesi')) {
                $plantS = DB::table('data_sulawesi')
                    ->orderBy('id_sulawesi', 'asc')
                    ->first();

                if ($plantS) {
                    $nameS = $plantS->jenis ?: 'Flora Air Sulawesi';
                    $sukuS = $plantS->suku ?: 'Hydrocharitaceae';
                    $cardSulawesi['name'] = $nameS;
                    $cardSulawesi['family'] = $sukuS;
                    $cardSulawesi['habit'] = 'Danau & Rawa Sulawesi';
                    $cardSulawesi['badge'] = 'ENDEMIK SULAWESI';
                    $cardSulawesi['status'] = !empty($plantS->no_kol) ? 'No. Koleksi ' . $plantS->no_kol : 'Koleksi Terverifikasi';
                    $cardSulawesi['status_type'] = 'success';
                    $cardSulawesi['description'] = 'Spesimen flora air perairan Sulawesi ' . $nameS . ' dari suku ' . $sukuS . ' dengan adaptasi ekosistem danau dan perairan darat.';
                    $cardSulawesi['image'] = $this->resolvePlantPhoto($plantS->foto_sulawesi);
                    $cardSulawesi['db_count'] = $countSulawesi;
                    $cardSulawesi['db_title'] = 'Eksplorasi Database Spesies Sulawesi (' . $countSulawesi . ' Data)';
                    $cardSulawesi['params'] = [
                        ['label' => 'Suku / Famili', 'value' => $sukuS],
                        ['label' => 'No. Koleksi', 'value' => !empty($plantS->no_kol) ? 'No. ' . $plantS->no_kol : '-'],
                        ['label' => 'Wilayah', 'value' => 'Sulawesi'],
                    ];
                }
            }

            // 3. Ambil spesimen nyata pertama dari tabel `dunia` (Dunia)
            if (Schema::hasTable('dunia')) {
                $plantD = DB::table('dunia')
                    ->orderBy('id_dunia', 'asc')
                    ->first();

                if ($plantD) {
                    $sciNameD = trim(($plantD->genus ?? '') . ' ' . ($plantD->species ?? ''));
                    $nameD = $plantD->commoname ?: ($sciNameD ?: 'Tanaman Air Dunia');
                    $familyD = trim($plantD->family) ?: 'Flora Dunia';
                    $cardDunia['name'] = $nameD;
                    $cardDunia['family'] = $familyD;
                    $cardDunia['habit'] = $sciNameD ?: 'Koleksi Internasional';
                    $cardDunia['badge'] = 'TANAMAN AIR DUNIA';
                    $cardDunia['status'] = 'Koleksi Global';
                    $cardDunia['status_type'] = 'primary';
                    $cardDunia['description'] = 'Spesies tumbuhan air internasional ' . $nameD . ' dari famili ' . $familyD . ' berpotensi florikultura dan aquascape dunia.';
                    $cardDunia['image'] = $this->resolvePlantPhoto($plantD->foto);
                    $cardDunia['db_count'] = $countKomersial;
                    $cardDunia['db_title'] = 'Eksplorasi Database Spesies Dunia (' . $countKomersial . ' Data)';
                    $cardDunia['params'] = [
                        ['label' => 'Kingdom', 'value' => trim($plantD->kingdom) ?: 'Plantae'],
                        ['label' => 'Ordo', 'value' => trim($plantD->ordo) ?: 'Asterales'],
                        ['label' => 'Famili', 'value' => $familyD],
                    ];
                }
            }

            // 4. Ambil spesimen nyata pertama dari tabel `data_gulma` (Gulma)
            $countGulma = Schema::hasTable('data_gulma') ? DB::table('data_gulma')->count() : 0;
            $cardGulma = [
                'id' => 4,
                'name' => 'Ageratum conyzoidez',
                'family' => 'Koleksi Gulma',
                'habit' => 'Inventarisasi Gulma',
                'badge' => 'KOLEKSI GULMA',
                'status' => $countGulma > 0 ? ($countGulma . ' Data Gulma') : 'Koleksi Gulma',
                'status_type' => 'success',
                'region' => 'gulma',
                'description' => 'Dokumentasi koleksi tanaman gulma Herbaquatic Indonesia beserta data inventarisasi dan foto spesimen.',
                'image' => $this->resolveGulmaPhoto('gulma_01.jpeg') ?? asset('images/hero-slide-1.jpg'),
                'url' => url('/database?region=gulma'),
                'db_count' => $countGulma,
                'db_title' => 'Eksplorasi Database Koleksi Gulma (' . $countGulma . ' Data)',
                'params' => [
                    ['label' => 'Kategori', 'value' => 'Gulma'],
                    ['label' => 'Jumlah', 'value' => $countGulma . ' Data'],
                    ['label' => 'Status', 'value' => 'Terdokumentasi'],
                ],
            ];
            if (Schema::hasTable('data_gulma')) {
                $plantG = DB::table('data_gulma')->orderBy('id_gulma', 'asc')->first();
                if ($plantG) {
                    $cardGulma['name'] = $plantG->nama_gulma ?: 'Koleksi Gulma';
                    if (!empty($plantG->foto)) {
                        $resolvedGulmaImg = $this->resolveGulmaPhoto($plantG->foto);
                        if ($resolvedGulmaImg) {
                            $cardGulma['image'] = $resolvedGulmaImg;
                        }
                    }
                    $descPlainG = trim(strip_tags($plantG->deskripsi ?? ''));
                    if ($descPlainG !== '') {
                        $cardGulma['description'] = function_exists('mb_strimwidth')
                            ? mb_strimwidth($descPlainG, 0, 130, '...')
                            : (strlen($descPlainG) > 130 ? substr($descPlainG, 0, 130) . '...' : $descPlainG);
                    }
                }
            }

            $regionVisibility = [
                'kalimantan' => true,
                'sulawesi'   => false,
                'dunia'      => true,
                'gulma'      => true,
            ];
            if (Schema::hasTable('region_visibility')) {
                $visRows = DB::table('region_visibility')->get();
                foreach ($visRows as $vr) {
                    $k = strtolower((string)$vr->region_key);
                    if (array_key_exists($k, $regionVisibility)) {
                        $regionVisibility[$k] = ((int)$vr->is_visible) === 1;
                    }
                }
            }

            $species = [$cardKalimantan, $cardSulawesi, $cardDunia, $cardGulma];
            foreach ($species as &$spCard) {
                $rKey = $spCard['region'] ?? '';
                $isVis = $regionVisibility[$rKey] ?? true;
                $spCard['is_visible'] = $isVis;
                if (!$isVis) {
                    $spCard['status'] = 'Segera Hadir';
                    $spCard['status_type'] = 'locked';
                    $spCard['url'] = null;
                }
            }
            unset($spCard);

            // 3. ANGGOTA PENELITI & DEWAN PAKAR
            if (Schema::hasTable('members')) {
                $dbMembers = Member::orderBy('no')->get();
                if ($dbMembers->isNotEmpty()) {
                    $members = $dbMembers->toArray();
                }
            }

            // 4. GALERI FOTO (DITIADAKAN, HANYA VIDEO DATABASE)
            $gallery = [];

            // 5. GALERI VIDEO INTERAKTIF DARI TABEL 'galeri' AQUADMIN
            if (Schema::hasTable('galeri')) {
                $dbVideos = DB::table('galeri')->orderByDesc('id_galeri')->get();
                if ($dbVideos->isNotEmpty()) {
                    $videoGallery = $dbVideos->map(function ($v) {
                        $rawVideo = trim($v->video ?? ($v->url ?? ''));
                        $tipe = !empty($v->tipe) ? strtolower($v->tipe) : 'youtube';
                        $thumb = !empty($v->thumb) ? trim($v->thumb) : '';
                        $embedUrl = $rawVideo;
                        $thumbUrl = '';

                        if ($tipe === 'mp4') {
                            $cleanPath = ltrim(str_replace(['../', './'], '', $rawVideo), '/');
                            $embedUrl = asset($cleanPath);
                            if (!empty($thumb)) {
                                $cleanThumb = ltrim(str_replace(['../', './'], '', $thumb), '/');
                                $thumbUrl = asset($cleanThumb);
                            }
                        } else {
                            $ytId = '';
                            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $rawVideo, $matches)) {
                                $ytId = $matches[1];
                            } elseif (!empty($v->url) && preg_match('/^[a-zA-Z0-9_-]{11}$/', trim($v->url))) {
                                $ytId = trim($v->url);
                            } elseif (preg_match('/^[a-zA-Z0-9_-]{11}$/', $rawVideo)) {
                                $ytId = $rawVideo;
                            }

                            if (!empty($thumb)) {
                                $cleanThumb = ltrim(str_replace(['../', './'], '', $thumb), '/');
                                $thumbUrl = asset($cleanThumb);
                            } elseif (!empty($ytId)) {
                                $thumbUrl = "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
                            }

                            if (!empty($ytId)) {
                                $embedUrl = "https://www.youtube.com/embed/{$ytId}?autoplay=1&rel=0";
                            }
                        }

                        return [
                            'id' => $v->id_galeri,
                            'title' => $v->judul ?? 'Video Riset Herbaquatic',
                            'category' => $tipe === 'mp4' ? 'DOKUMENTASI MP4' : 'VIDEO YOUTUBE',
                            'tipe' => $tipe,
                            'video' => $rawVideo,
                            'embed_url' => $embedUrl,
                            'thumb' => $thumbUrl,
                            'badge' => $tipe === 'mp4' ? 'MP4 Lokal' : 'YouTube',
                            'duration' => 'Video Riset',
                            'author' => 'Herbaquatic Indonesia',
                        ];
                    })->toArray();
                }
            }

            // 6. BERITA & RISET DARI TABEL 'artikel' AQUADMIN (DATA BERITA)
            if (Schema::hasTable('artikel')) {
                $dbArtikel = DB::table('artikel')
                    ->orderByDesc('tanggal')
                    ->orderByDesc('id_artikel')
                    ->take(6)
                    ->get();

                if ($dbArtikel->isNotEmpty()) {
                    $bulanIndoSingkat = [
                        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                    ];
                    $bulanIndoPanjang = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];

                    $news = $dbArtikel->map(function ($a) use ($bulanIndoSingkat, $bulanIndoPanjang) {
                        $rawDate = 'Warta Riset';
                        $fullDate = 'Warta Terverifikasi';
                        if (!empty($a->tanggal) && $a->tanggal != '0000-00-00') {
                            $time = strtotime($a->tanggal);
                            $bln = (int)date('n', $time);
                            $rawDate = date('d', $time) . ' ' . ($bulanIndoSingkat[$bln] ?? date('M', $time)) . ' ' . date('Y', $time);
                            $fullDate = date('j', $time) . ' ' . ($bulanIndoPanjang[$bln] ?? date('F', $time)) . ' ' . date('Y', $time);
                        }

                        // Clean title: strip HTML tags and decode entities (e.g. &nbsp;, &amp;)
                        $titleClean = html_entity_decode(strip_tags($a->judul ?? 'Berita Herbaquatic'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $titleClean = trim(preg_replace('/\s+/', ' ', str_replace(["\xc2\xa0", '&nbsp;', "\u{00A0}"], ' ', $titleClean)));

                        // Clean excerpt
                        $isiClean = html_entity_decode(strip_tags($a->isi ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $isiClean = trim(preg_replace('/\s+/', ' ', str_replace(["\xc2\xa0", '&nbsp;', "\u{00A0}"], ' ', $isiClean)));
                        if (function_exists('mb_strimwidth')) {
                            $excerpt = mb_strimwidth($isiClean, 0, 160, '...');
                        } else {
                            $excerpt = strlen($isiClean) > 160 ? substr($isiClean, 0, 160) . '...' : $isiClean;
                        }

                        // Image resolution
                        $img = !empty($a->foto)
                            ? ($this->resolvePlantPhoto($a->foto) ?? asset('aquadmin/foto/' . rawurlencode($a->foto)))
                            : asset('images/news_kkp_inovasi.png');

                        // Article link
                        $articleLink = route('news.show', $a->id_artikel);

                        return [
                            'id' => $a->id_artikel,
                            'tag' => $rawDate . ' • Warta Terverifikasi',
                            'full_date' => $fullDate,
                            'category' => 'BERITA RISET',
                            'title' => $titleClean ?: 'Berita Riset Herbaquatic',
                            'excerpt' => $excerpt ?: 'Informasi publikasi riset dan kebijakan biosistematika tanaman air.',
                            'content' => $a->isi ?? '',
                            'image' => $img,
                            'link' => $articleLink,
                        ];
                    })->toArray();
                }
            } elseif (Schema::hasTable('articles')) {
                $dbNews = Article::all();
                if ($dbNews->isNotEmpty()) {
                    $news = $dbNews->map(function ($n) {
                        return [
                            'id' => $n->id,
                            'tag' => $n->tag,
                            'full_date' => $n->tag,
                            'category' => $n->category,
                            'title' => $n->title,
                            'excerpt' => $n->excerpt,
                            'content' => $n->excerpt,
                            'image' => asset($n->image),
                            'link' => $n->link ?? '#',
                        ];
                    })->toArray();
                }
            }
        } catch (Throwable $e) {
            // Fallback gracefully without breaking display
        }

        $blogs = $this->getBlogsList(3);
        $blogSettings = $this->getBlogSettings();
        $beritaSettings = $this->getSectionSettings('berita_settings', [
            'label_bagian' => 'INFORMASI & KEBIJAKAN RISET',
            'judul_bagian' => 'BERITA TERKINI',
            'subjudul_bagian' => 'Kabar pengembangan riset budidaya, regulasi pemerintah, dan inovasi flora perairan air tawar.',
        ]);
        $galeriSettings = $this->getSectionSettings('galeri_settings', [
            'label_bagian' => 'MULTIMEDIA & DOKUMENTASI',
            'judul_bagian' => 'Galeri Video Riset',
            'subjudul_bagian' => 'Dokumentasi video ekspedisi habitat perairan liar, webinar, dan biosistematika tanaman air Nusantara.',
        ]);

        return view('home', compact('stats', 'species', 'members', 'gallery', 'news', 'blogs', 'blogSettings', 'beritaSettings', 'galeriSettings', 'videoGallery', 'aboutData', 'heroData', 'heroSlides', 'visiMisiData', 'tentangData', 'regionVisibility'));
    }

    /**
     * Tampilkan detail artikel berita dari database 'artikel' (Data Berita).
     */
    public function showNews($id)
    {
        $article = null;
        if (Schema::hasTable('artikel')) {
            $article = DB::table('artikel')->where('id_artikel', $id)->first();
        }

        if (!$article) {
            abort(404, 'Berita tidak ditemukan.');
        }

        $bulanIndoPanjang = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $fullDate = 'Warta Terverifikasi';
        if (!empty($article->tanggal) && $article->tanggal != '0000-00-00') {
            $time = strtotime($article->tanggal);
            $bln = (int)date('n', $time);
            $fullDate = date('j', $time) . ' ' . ($bulanIndoPanjang[$bln] ?? date('F', $time)) . ' ' . date('Y', $time);
        }

        $titleClean = html_entity_decode(strip_tags($article->judul ?? 'Berita Herbaquatic'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $titleClean = trim(preg_replace('/\s+/', ' ', str_replace(["\xc2\xa0", '&nbsp;', "\u{00A0}"], ' ', $titleClean)));

        $img = !empty($article->foto)
            ? ($this->resolvePlantPhoto($article->foto) ?? asset('aquadmin/foto/' . rawurlencode($article->foto)))
            : asset('images/news_kkp_inovasi.png');

        // Ambil artikel berita lainnya dari database
        $otherNews = DB::table('artikel')
            ->where('id_artikel', '!=', $id)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_artikel')
            ->take(3)
            ->get()
            ->map(function ($o) use ($bulanIndoPanjang) {
                $rawDate = 'Warta Riset';
                if (!empty($o->tanggal) && $o->tanggal != '0000-00-00') {
                    $time = strtotime($o->tanggal);
                    $bln = (int)date('n', $time);
                    $rawDate = date('j', $time) . ' ' . ($bulanIndoPanjang[$bln] ?? date('F', $time)) . ' ' . date('Y', $time);
                }
                $tClean = html_entity_decode(strip_tags($o->judul ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $tClean = trim(preg_replace('/\s+/', ' ', str_replace(["\xc2\xa0", '&nbsp;', "\u{00A0}"], ' ', $tClean)));
                return [
                    'id' => $o->id_artikel,
                    'title' => $tClean,
                    'date' => $rawDate,
                    'image' => !empty($o->foto)
                        ? ($this->resolvePlantPhoto($o->foto) ?? asset('aquadmin/foto/' . rawurlencode($o->foto)))
                        : asset('images/news_kkp_inovasi.png'),
                    'link' => route('news.show', $o->id_artikel),
                ];
            });

        return view('berita.show', compact('article', 'titleClean', 'fullDate', 'img', 'otherNews'));
    }

    /**
     * Halaman daftar seluruh cerita Blog Herbaquatic.
     */
    public function blogIndex(Request $request)
    {
        $selectedCategory = trim((string) $request->get('kategori', 'Semua'));
        $search = trim((string) $request->get('search', ''));

        $allBlogs = $this->getBlogsList();
        $categories = collect($allBlogs)->pluck('category')->filter()->unique()->values();

        $filtered = collect($allBlogs)->filter(function ($item) use ($selectedCategory, $search) {
            if ($selectedCategory !== '' && $selectedCategory !== 'Semua' && strcasecmp($item['category'], $selectedCategory) !== 0) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($item['title'] . ' ' . $item['author'] . ' ' . $item['excerpt'] . ' ' . $item['category']);
                return str_contains($haystack, $needle);
            }
            return true;
        })->values();

        return view('blog.index', [
            'blogs' => $filtered,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'totalBlogs' => count($allBlogs),
            'blogSettings' => $this->getBlogSettings(),
        ]);
    }

    /**
     * Halaman baca detail cerita Blog.
     */
    public function showBlog($id)
    {
        $allBlogs = collect($this->getBlogsList());
        $story = $allBlogs->firstWhere('id', (int) $id);

        if (!$story) {
            abort(404, 'Cerita blog tidak ditemukan.');
        }

        $otherBlogs = $allBlogs->filter(fn ($b) => $b['id'] !== (int) $id)->take(3)->values();

        return view('blog.show', compact('story', 'otherBlogs'));
    }

    private function getSectionSettings(string $table, array $defaults): array
    {
        try {
            if (Schema::hasTable($table)) {
                $row = DB::table($table)->where('id', 1)->first();
                if ($row) {
                    return [
                        'label_bagian' => $row->label_bagian ?: $defaults['label_bagian'],
                        'judul_bagian' => $row->judul_bagian ?: $defaults['judul_bagian'],
                        'subjudul_bagian' => $row->subjudul_bagian ?: $defaults['subjudul_bagian'],
                    ];
                }
            }
        } catch (Throwable $e) {
            // Fallback gracefully
        }

        return $defaults;
    }

    private function getBlogSettings(): array
    {
        $defaults = [
            'label_bagian' => 'JURNAL LAPANGAN & CERITA',
            'judul_bagian' => 'Blog & Cerita Herbaquatic',
            'subjudul_bagian' => 'Kisah ekspedisi habitat, catatan lapangan peneliti, serta pengalaman konservasi tumbuhan air Nusantara.',
        ];

        try {
            if (Schema::hasTable('blog_settings')) {
                $row = DB::table('blog_settings')->where('id', 1)->first();
                if ($row) {
                    return [
                        'label_bagian' => $row->label_bagian ?: $defaults['label_bagian'],
                        'judul_bagian' => $row->judul_bagian ?: $defaults['judul_bagian'],
                        'subjudul_bagian' => $row->subjudul_bagian ?: $defaults['subjudul_bagian'],
                    ];
                }
            }
        } catch (Throwable $e) {
            // Fallback gracefully
        }

        return $defaults;
    }

    /**
     * Mengambil daftar cerita dari tabel 'blog' (fallback ke dataset contoh jika tabel belum tersedia).
     */
    private function getBlogsList(?int $limit = null): array
    {
        try {
            if (Schema::hasTable('blog')) {
                $query = DB::table('blog')
                    ->orderByDesc('tanggal')
                    ->orderByDesc('id_blog');
                if ($limit !== null) {
                    $query->take($limit);
                }
                $rows = $query->get();
                if ($rows->isNotEmpty()) {
                    return $rows->map(fn ($row) => $this->formatBlogItem($row))->toArray();
                }
            }
        } catch (Throwable $e) {
            // Fallback gracefully
        }

        $defaults = $this->getFallbackBlogs();
        return $limit !== null ? array_slice($defaults, 0, $limit) : $defaults;
    }

    private function formatBlogItem(object $row): array
    {
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $dateText = 'Catatan Riset';
        if (!empty($row->tanggal) && $row->tanggal !== '0000-00-00') {
            $ts = strtotime($row->tanggal);
            if ($ts) {
                $bln = (int) date('n', $ts);
                $dateText = date('j', $ts) . ' ' . ($bulanIndo[$bln] ?? date('F', $ts)) . ' ' . date('Y', $ts);
            }
        }

        $titleClean = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($row->judul ?? 'Cerita Herbaquatic'), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $bodyRaw = $row->isi ?? '';
        $bodyPlain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($bodyRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $excerpt = function_exists('mb_strimwidth')
            ? mb_strimwidth($bodyPlain, 0, 155, '...')
            : (strlen($bodyPlain) > 155 ? substr($bodyPlain, 0, 155) . '...' : $bodyPlain);

        $wordCount = max(1, str_word_count($bodyPlain));
        $readMinutes = max(1, (int) ceil($wordCount / 180));

        $img = asset('images/hero-slide-1.jpg');
        if (!empty($row->gambar)) {
            $resolvedBlogImg = $this->resolvePlantPhoto($row->gambar);
            if ($resolvedBlogImg) {
                $img = $resolvedBlogImg;
            }
        }

        return [
            'id' => (int) ($row->id_blog ?? 0),
            'title' => $titleClean ?: 'Cerita Herbaquatic',
            'category' => $row->kategori ?? 'Catatan Lapangan',
            'author' => $row->penulis ?? 'Tim Herbaquatic Indonesia',
            'date' => $dateText,
            'read_time' => $readMinutes . ' mnt baca',
            'excerpt' => $excerpt,
            'content' => $bodyRaw,
            'image' => $img,
            'link' => route('blog.show', (int) ($row->id_blog ?? 1)),
        ];
    }

    private function getFallbackBlogs(): array
    {
        return [
            $this->formatBlogItem((object) [
                'id_blog' => 1,
                'judul' => 'Catatan Ekspedisi Sungai Arus Deras: Menemukan Populasi Bucephalandra di Pedalaman Kalimantan',
                'kategori' => 'Ekspedisi Habitat',
                'penulis' => 'Media Fitri Isma Nugraha',
                'tanggal' => '2026-10-14',
                'isi' => '<p>Perjalanan menyusuri aliran sungai berbatu di pedalaman Kalimantan selalu menghadirkan tantangan tersendiri. Di sela-sela bebatuan dengan arus air jernih dan sejuk, koloni <em>Bucephalandra</em> tumbuh menempel kuat menggunakan sistem perakaran reofitik yang khas.</p><p>Melalui dokumentasi lapangan yang tersimpan di Herbaquatic Indonesia, setiap spesimen dicatat parameter lingkungannya mulai dari pH air, suhu, intensitas naungan kanopi hutan, hingga karakter morfologi daun agar dapat menjadi rujukan konservasi jangka panjang.</p>',
                'gambar' => null,
            ]),
            $this->formatBlogItem((object) [
                'id_blog' => 2,
                'judul' => 'Danau Purba Matano dan Keunikan Flora Air Endemik Sulawesi Selatan',
                'kategori' => 'Kisah Konservasi',
                'penulis' => 'Tim Peneliti Herbaquatic',
                'tanggal' => '2026-11-02',
                'isi' => '<p>Kompleks Danau Malili—khususnya Danau Matano dan Towuti—merupakan ekosistem danau tektonik purba yang menyimpan kekayaan hayati luar biasa. Kandungan mineral alami perairan serta kejernihan airnya membentuk relung ekologi unik bagi spesies seperti <em>Ottelia</em> dan paku air endemik.</p><p>Upaya inventarisasi lintas lembaga antara BRIN dan perguruan tinggi terus dilakukan untuk memantau kondisi habitat in-situ dan menjaga keberlanjutan plasma nutfah perairan darat Nusantara.</p>',
                'gambar' => null,
            ]),
            $this->formatBlogItem((object) [
                'id_blog' => 3,
                'judul' => 'Mengapa Dokumentasi Morfologi Daun Penting untuk Pelestarian Tumbuhan Air Nusantara',
                'kategori' => 'Catatan Lapangan',
                'penulis' => 'Wening Enggarini',
                'tanggal' => '2026-11-20',
                'isi' => '<p>Variasi bentuk daun, tepi daun, ujung daun, hingga pola pertulangan menjadi kunci identifikasi awal di lapangan sebelum analisis molekuler dilakukan. Tanpa catatan morfologi yang terstandar, dua populasi dari aliran sungai berbeda sering kali sulit dibedakan secara cepat.</p><p>Repositori digital Herbaquatic membantu peneliti, mahasiswa, dan pecinta tanaman air membandingkan karakter morfologi dan data sekuens DNA secara terbuka dalam satu portal terpadu.</p>',
                'gambar' => null,
            ]),
        ];
    }

    /**
     * Resolves the plant photo URL strictly from database / disk.
     * Mengembalikan null jika foto tidak ada di database/disk (tidak menggunakan foto tanaman lain).
     */
    private function resolvePlantPhoto($foto)
    {
        if (empty($foto)) {
            return null;
        }

        $foto = basename(trim((string) $foto));

        if (file_exists(public_path('uploads/herbaquatic/foto/' . $foto))) {
            return asset('uploads/herbaquatic/foto/' . rawurlencode($foto));
        }
        if (file_exists(public_path('aquadmin/foto/' . $foto))) {
            return asset('aquadmin/foto/' . rawurlencode($foto));
        }
        if (file_exists(public_path('adex/assets/images/' . $foto))) {
            return asset('adex/assets/images/' . rawurlencode($foto));
        }
        if (file_exists(public_path('images/' . $foto))) {
            return asset('images/' . rawurlencode($foto));
        }

        return null;
    }

    private function resolveGulmaPhoto($foto)
    {
        if (empty($foto)) {
            return null;
        }

        $foto = basename(trim((string) $foto));

        if (file_exists(public_path('uploads/herbaquatic/gulma/' . $foto))) {
            $path = public_path('uploads/herbaquatic/gulma/' . $foto);
            return asset('uploads/herbaquatic/gulma/' . rawurlencode($foto)) . '?v=' . filemtime($path);
        }
        if (file_exists(public_path('aquadmin/foto/gulma/' . $foto))) {
            $path = public_path('aquadmin/foto/gulma/' . $foto);
            return asset('aquadmin/foto/gulma/' . rawurlencode($foto)) . '?v=' . filemtime($path);
        }

        return $this->resolvePlantPhoto($foto);
    }
}
