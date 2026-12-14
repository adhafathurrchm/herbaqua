<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Member;
use App\Models\Species;
use Illuminate\Database\Seeder;

class HerbaquaticSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Species
        $species = [
            [
                'name' => 'Bucephalandra sp.',
                'family' => 'Araceae',
                'habit' => 'Arus Cepat (Rheofitik)',
                'badge' => 'ENDEMIK KALIMANTAN',
                'status' => 'Status: Konservasi Tinggi',
                'status_type' => 'danger',
                'region' => 'kalimantan',
                'description' => 'Tumbuhan akuatik khas Kalimantan dengan adaptasi kuat menempel pada batuan sungai berarus deras.',
                'image' => 'images/species_bucephalandra.png',
                'params' => [
                    ['label' => 'pH Air', 'value' => '5.8 - 6.8'],
                    ['label' => 'Arus Air', 'value' => 'Sedang'],
                    ['label' => 'Suhu', 'value' => '22 - 27°C'],
                ],
            ],
            [
                'name' => 'Ottelia & Paku Akuatik',
                'family' => 'Hydrocharitaceae',
                'habit' => 'Danau Vulkanik Matano',
                'badge' => 'ENDEMIK SULAWESI',
                'status' => 'Danau Kuno Malili',
                'status_type' => 'success',
                'region' => 'sulawesi',
                'description' => 'Spesimen flora air dari ekosistem danau purba Sulawesi Selatan yang kaya mineral besi dan berkarakter unik.',
                'image' => 'images/species_ottelia.png',
                'params' => [
                    ['label' => 'pH Air', 'value' => '7.5 - 8.5'],
                    ['label' => 'Penyinaran', 'value' => 'Tinggi'],
                    ['label' => 'Suhu', 'value' => '26 - 30°C'],
                ],
            ],
            [
                'name' => 'Tumbuhan Akuatik Komersial',
                'family' => 'Koleksi Komersial',
                'habit' => 'Aquascape & Ekspor',
                'badge' => 'POTENSI KOMERSIAL',
                'status' => 'Budidaya Akuakultur',
                'status_type' => 'primary',
                'region' => 'komersial',
                'description' => 'Spesies tanaman air unggulan untuk komoditas ekonomi bernilai tinggi, industri florikultura dan budidaya terkontrol.',
                'image' => 'images/species_komersial.png',
                'params' => [
                    ['label' => 'pH Air', 'value' => '6.5 - 7.5'],
                    ['label' => 'Adaptasi', 'value' => 'Kuat'],
                    ['label' => 'Pasar', 'value' => 'Global'],
                ],
            ],
        ];

        foreach ($species as $item) {
            Species::updateOrCreate(['name' => $item['name']], $item);
        }

        // Members
        $members = [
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

        foreach ($members as $m) {
            Member::updateOrCreate(['no' => $m['no']], $m);
        }

        // Gallery
        $gallery = [
            [
                'title' => 'Eksplorasi Perairan Gambut Kalimantan',
                'category' => 'EKSPEDISI LAPANGAN',
                'subtitle' => 'Koleksi spesimen Cryptocoryne dan analisis parameter keasaman air gambut.',
                'image' => 'images/gallery_kalimantan.png',
                'is_large' => true,
                'col_span' => 2,
                'row_span' => 1,
            ],
            [
                'title' => 'Identifikasi Morfologi',
                'category' => 'LABORATORIUM',
                'subtitle' => 'Studi struktur bunga dan spatha di bawah mikroskop stereo.',
                'image' => 'images/gallery_lab.png',
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
            [
                'title' => 'Spesies Rheofit Alami',
                'category' => 'HABITAT IN-SITU',
                'subtitle' => 'Dokumentasi Bucephalandra yang bertahan di arus riam sungai.',
                'image' => 'images/gallery_macro.png',
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
            [
                'title' => 'Danau Matano & Towuti',
                'category' => 'DANAU KUNO',
                'subtitle' => 'Survei flora endemik danau ultra-oligotrofik purba Sulawesi Selatan.',
                'image' => 'images/gallery_lake.png',
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
            [
                'title' => 'Plasma Nutfah Tanaman Hias Air',
                'category' => 'KOLEKSI EX-SITU',
                'subtitle' => 'Pengembangan biakan budidaya ramah lingkungan untuk mengurangi eksploitasi alam.',
                'image' => 'images/gallery_aquascape.png',
                'is_large' => true,
                'col_span' => 2,
                'row_span' => 1,
            ],
            [
                'title' => 'Herbaria Digital',
                'category' => 'PRESERVASI',
                'subtitle' => 'Digitalisasi tipe spesimen dan lembar herbarium untuk akses terbuka.',
                'image' => 'images/gallery_herbarium.png',
                'is_large' => false,
                'col_span' => 1,
                'row_span' => 1,
            ],
        ];

        foreach ($gallery as $g) {
            GalleryItem::updateOrCreate(['title' => $g['title']], $g);
        }

        // Articles
        $news = [
            [
                'tag' => 'Jakarta (8/11) • Kebijakan & Inovasi',
                'category' => 'BERITA',
                'title' => '[PRESSCON] KKP Kembangkan Inovasi Tanaman Hias Air…',
                'excerpt' => 'Jakarta (8/11) – Tanaman air atau biasa disebut aquatic plant atau flora aquatic merupakan bagian dari perikanan akuakultur yang memiliki potensi ekspor tinggi serta peran penting menjaga keanekaragaman hayati.',
                'image' => 'images/news_kkp_inovasi.png',
                'link' => '#',
            ],
            [
                'tag' => 'BRSDM KP • Peluang Pasar',
                'category' => 'BERITA',
                'title' => 'KKP: Peluang Bisnis dari Tanaman Hias Air',
                'excerpt' => 'KEPALA Badan Riset dan SDM Kelautan dan Perikanan (BRSDM KP) KKP Sjarief Widjaja mengungkap peluang bisnis baru yang bisa digerakkan melalui budidaya flora akuatik endemik nusantara.',
                'image' => 'images/news_peluang_bisnis.png',
                'link' => '#',
            ],
            [
                'tag' => 'BRBIH Depok • Produk Riset',
                'category' => 'BERITA',
                'title' => 'Luncurkan 5 Produk, BRBIH Siapkan berbagai Solusi di…',
                'excerpt' => 'BALAI RISET BUDIDAYA IKAN HIAS (BRBIH) sebagai satu-satunya lembaga riset ikan dan tanaman hias perairan air tawar meluncurkan ragam produk formulasi dan teknologi propagasi flora akuatik.',
                'image' => 'images/news_brbih_5produk.png',
                'link' => '#',
            ],
        ];

        foreach ($news as $n) {
            Article::updateOrCreate(['title' => $n['title']], $n);
        }
    }
}
