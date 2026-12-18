<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SpeciesController extends Controller
{
    /**
     * Display the public botanical species catalog.
     */
    public function index(Request $request)
    {
        $selectedRegion = strtolower($request->get('region', 'all'));
        if ($selectedRegion === 'komersial') {
            $selectedRegion = 'dunia';
        }
        $search = trim($request->get('search', ''));
        $hasDna = $request->get('has_dna', 0);

        // Status akses publik per wilayah (ON/OFF dari panel admin)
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

        // Jika pengunjung mencoba mengakses langsung wilayah yang sedang OFF, arahkan kembali
        if ($selectedRegion !== 'all' && isset($regionVisibility[$selectedRegion]) && !$regionVisibility[$selectedRegion]) {
            return redirect()->route('species.index', ['region' => 'all']);
        }

        // 1. Hitung total per wilayah dari database (hanya hitung wilayah yang aktif)
        $countKalimantan = $regionVisibility['kalimantan'] && Schema::hasTable('data') ? DB::table('data')->count() : 0;
        $countSulawesi   = $regionVisibility['sulawesi'] && Schema::hasTable('data_sulawesi') ? DB::table('data_sulawesi')->count() : 0;
        $countKomersial  = $regionVisibility['dunia'] && Schema::hasTable('dunia') ? DB::table('dunia')->count() : 0;
        $countGulma      = $regionVisibility['gulma'] && Schema::hasTable('data_gulma') ? DB::table('data_gulma')->count() : 0;
        $countTotal      = $countKalimantan + $countSulawesi + $countKomersial + $countGulma;

        // 2. Kumpulkan data sesuai filter wilayah
        $items = collect();

        $useModal = !file_exists(public_path('leaf.php'));

        // A. KALIMANTAN (tabel 'data')
        if ($regionVisibility['kalimantan'] && in_array($selectedRegion, ['all', 'kalimantan']) && Schema::hasTable('data')) {
            $query = DB::table('data')
                ->leftJoin('spesies', 'data.id_spesies', '=', 'spesies.id_spesies')
                ->leftJoin('ujungdaun', 'data.id_ujungdaun', '=', 'ujungdaun.id_ujungdaun')
                ->leftJoin('tepidaun', 'data.id_tepidaun', '=', 'tepidaun.id_tepidaun')
                ->leftJoin('permukaan', 'data.id_permukaan', '=', 'permukaan.id_permukaan')
                ->leftJoin('dudukan', 'data.id_dudukan', '=', 'dudukan.id_dudukan')
                ->leftJoin('pangkal', 'data.id_pangkal', '=', 'pangkal.id_pangkal')
                ->leftJoin('bentuk', 'data.id_bentuk', '=', 'bentuk.id_bentuk')
                ->leftJoin('tulang', 'data.id_tulang', '=', 'tulang.id_tulang')
                ->select(
                    'data.id',
                    'data.nama_daun',
                    'data.foto',
                    'data.panjang_dna',
                    'data.dna',
                    'data.warna_tua',
                    'data.warna_muda',
                    'data.ukuran_panjang',
                    'data.ukuran_lebar',
                    'spesies.nama_spesies',
                    'ujungdaun.bentuk_ujungdaun',
                    'tepidaun.tepi_daun',
                    'permukaan.permukaan_daun',
                    'dudukan.dudukan_daun',
                    'pangkal.pangkal_daun',
                    'bentuk.bentuk_daun',
                    'tulang.tulang_daun'
                );

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('data.nama_daun', 'LIKE', "%{$search}%")
                      ->orWhere('spesies.nama_spesies', 'LIKE', "%{$search}%");
                });
            }

            if ($hasDna == '1') {
                $query->whereNotNull('data.dna')->where('data.dna', '!=', '');
            }

            $kalimantanRows = $query->get()->map(function ($row) use ($useModal) {
                return [
                    'id' => $row->id,
                    'type' => 'kalimantan',
                    'region' => 'kalimantan',
                    'region_label' => 'Kalimantan',
                    'badge' => 'ENDEMIK KALIMANTAN',
                    'name' => $row->nama_daun ?: 'Spesimen Bucephalandra',
                    'scientific_name' => $row->nama_spesies ?: 'Bucephalandra sp.',
                    'family' => 'Araceae',
                    'habitat' => 'Sungai Berarus Deras (Rheophytic)',
                    'image' => $this->resolvePhotoUrl($row->foto, 'kalimantan'),
                    'has_dna' => !empty($row->dna),
                    'dna_length' => $row->panjang_dna ? trim($row->panjang_dna) . ' bp' : null,
                    'dna_sequence' => $row->dna,
                    'panjang' => $row->ukuran_panjang,
                    'lebar' => $row->ukuran_lebar,
                    'warna_tua' => $row->warna_tua,
                    'warna_muda' => $row->warna_muda,
                    'detail_url' => $this->resolveLeafUrl('leaf', $row->id),
                    'is_modal' => $useModal,
                    'morphology' => [
                        'Bentuk Daun' => $row->bentuk_daun ?: '-',
                        'Ujung Daun' => $row->bentuk_ujungdaun ?: '-',
                        'Tepi Daun' => $row->tepi_daun ?: '-',
                        'Permukaan' => $row->permukaan_daun ?: '-',
                        'Pangkal Daun' => $row->pangkal_daun ?: '-',
                        'Dudukan Daun' => $row->dudukan_daun ?: '-',
                        'Tulang Daun' => $row->tulang_daun ?: '-',
                        'Ukuran Daun' => ($row->ukuran_panjang ? $row->ukuran_panjang . ' cm' : '-') . ' × ' . ($row->ukuran_lebar ? $row->ukuran_lebar . ' cm' : '-'),
                    ],
                ];
            });

            $items = $items->concat($kalimantanRows);
        }

        // B. SULAWESI (tabel 'data_sulawesi')
        if ($regionVisibility['sulawesi'] && in_array($selectedRegion, ['all', 'sulawesi']) && Schema::hasTable('data_sulawesi')) {
            $query = DB::table('data_sulawesi');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('jenis', 'LIKE', "%{$search}%")
                      ->orWhere('suku', 'LIKE', "%{$search}%");
                });
            }

            // Sulawesi tidak punya kolom DNA
            if ($hasDna != '1') {
                $sulawesiRows = $query->get()->map(function ($row) use ($useModal) {
                    return [
                        'id' => $row->id_sulawesi,
                        'type' => 'sulawesi',
                        'region' => 'sulawesi',
                        'region_label' => 'Sulawesi',
                        'badge' => 'ENDEMIK SULAWESI',
                        'name' => $row->jenis ?: 'Flora Air Sulawesi',
                        'scientific_name' => $row->jenis ?: 'Ottelia / Paku Air',
                        'family' => $row->suku ?: 'Hydrocharitaceae',
                        'habitat' => 'Danau Purba Malili & Matano',
                        'image' => $this->resolvePhotoUrl($row->foto_sulawesi, 'sulawesi'),
                        'has_dna' => false,
                        'dna_length' => null,
                        'dna_sequence' => null,
                        'panjang' => null,
                        'lebar' => null,
                        'warna_tua' => null,
                        'warna_muda' => null,
                        'detail_url' => $this->resolveLeafUrl('tnm', $row->id_sulawesi),
                        'is_modal' => $useModal,
                        'morphology' => [
                            'Nomor Koleksi' => !empty($row->no_kol) ? 'No. ' . $row->no_kol : '-',
                            'Suku / Famili' => $row->suku ?: 'Hydrocharitaceae',
                            'Ekosistem' => 'Danau Oligotrofik Sulawesi Selatan',
                            'Karakteristik' => 'Toleran substrat kaya zat besi & nikel purba',
                        ],
                    ];
                });

                $items = $items->concat($sulawesiRows);
            }
        }

        // C. DUNIA (tabel 'dunia')
        if ($regionVisibility['dunia'] && in_array($selectedRegion, ['all', 'dunia']) && Schema::hasTable('dunia')) {
            $query = DB::table('dunia');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('commoname', 'LIKE', "%{$search}%")
                      ->orWhere('genus', 'LIKE', "%{$search}%")
                      ->orWhere('species', 'LIKE', "%{$search}%")
                      ->orWhere('family', 'LIKE', "%{$search}%");
                });
            }

            if ($hasDna != '1') {
                $duniaRows = $query->get()->map(function ($row) use ($useModal) {
                    $sciName = trim(($row->genus ?? '') . ' ' . ($row->species ?? ''));
                    return [
                        'id' => $row->id_dunia,
                        'type' => 'dunia',
                        'region' => 'dunia',
                        'region_label' => 'Tanaman Air Dunia',
                        'badge' => 'TANAMAN AIR DUNIA',
                        'name' => $row->commoname ?: ($sciName ?: 'Tanaman Air Dunia'),
                        'scientific_name' => $sciName ?: 'Aquatic Plant',
                        'family' => $row->family ?: 'Flora Dunia',
                        'habitat' => 'Koleksi Budidaya & Aquascape Global',
                        'image' => $this->resolvePhotoUrl($row->foto, 'dunia'),
                        'has_dna' => false,
                        'dna_length' => null,
                        'dna_sequence' => null,
                        'panjang' => null,
                        'lebar' => null,
                        'warna_tua' => null,
                        'warna_muda' => null,
                        'detail_url' => $this->resolveLeafUrl('plant', $row->id_dunia),
                        'is_modal' => $useModal,
                        'morphology' => [
                            'Kingdom' => $row->kingdom ?: 'Plantae',
                            'Ordo' => $row->ordo ?: 'Alismatales',
                            'Famili' => $row->family ?: '-',
                            'Genus' => $row->genus ?: '-',
                            'Spesies' => $row->species ?: '-',
                            'Potensi Pasar' => 'Industri Florikultura & Aquascape Internasional',
                        ],
                    ];
                });

                $items = $items->concat($duniaRows);
            }
        }

        // D. GULMA (tabel 'data_gulma')
        if ($regionVisibility['gulma'] && in_array($selectedRegion, ['all', 'gulma']) && $hasDna != '1' && Schema::hasTable('data_gulma')) {
            $query = DB::table('data_gulma')->orderBy('id_gulma', 'asc');
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_gulma', 'LIKE', "%{$search}%")
                      ->orWhere('deskripsi', 'LIKE', "%{$search}%")
                      ->orWhere('atribut_dinamis', 'LIKE', "%{$search}%");
                });
            }

            $gulmaRows = $query->get()->map(function ($row) use ($useModal) {
                $attrs = json_decode($row->atribut_dinamis ?? '[]', true);
                $morphology = [];
                if (is_array($attrs)) {
                    foreach ($attrs as $a) {
                        $lbl = trim((string)($a['label'] ?? ''));
                        $val = trim((string)($a['value'] ?? ''));
                        if ($lbl !== '') {
                            $morphology[$lbl] = $val !== '' ? $val : '-';
                        }
                    }
                }
                if (empty($morphology)) {
                    $morphology['Kategori'] = 'Gulma';
                }

                $imgUrl = null;
                if (!empty($row->foto)) {
                    $gulmaFile = basename(trim((string) $row->foto));
                    if (file_exists(public_path('uploads/herbaquatic/gulma/' . $gulmaFile))) {
                        $imgUrl = asset('uploads/herbaquatic/gulma/' . rawurlencode($gulmaFile)) . '?v=' . filemtime(public_path('uploads/herbaquatic/gulma/' . $gulmaFile));
                    } elseif (file_exists(public_path('aquadmin/foto/gulma/' . $gulmaFile))) {
                        $imgUrl = asset('aquadmin/foto/gulma/' . rawurlencode($gulmaFile)) . '?v=' . filemtime(public_path('aquadmin/foto/gulma/' . $gulmaFile));
                    } else {
                        $imgUrl = $this->resolvePhotoUrl($gulmaFile, 'gulma');
                    }
                }

                return [
                    'id' => $row->id_gulma,
                    'type' => 'gulma',
                    'region' => 'gulma',
                    'region_label' => 'Gulma',
                    'badge' => 'KOLEKSI GULMA',
                    'name' => $row->nama_gulma ?: 'Tanaman Gulma',
                    'scientific_name' => $row->nama_gulma ?: 'Gulma',
                    'family' => 'Gulma',
                    'habitat' => 'Koleksi Inventarisasi Gulma',
                    'description' => $row->deskripsi ?: '',
                    'image' => $imgUrl,
                    'has_dna' => false,
                    'dna_length' => null,
                    'dna_sequence' => null,
                    'panjang' => null,
                    'lebar' => null,
                    'warna_tua' => null,
                    'warna_muda' => null,
                    'detail_url' => $this->resolveLeafUrl('gulma', $row->id_gulma),
                    'is_modal' => $useModal,
                    'morphology' => $morphology,
                ];
            });

            $items = $items->concat($gulmaRows);
        }

        // 3. Manual Pagination (16 item per halaman)
        $perPage = 16;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $items->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $currentItems,
            $items->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        return view('database.index', [
            'paginator' => $paginator,
            'selectedRegion' => $selectedRegion,
            'search' => $search,
            'hasDna' => $hasDna,
            'countKalimantan' => $countKalimantan,
            'countSulawesi' => $countSulawesi,
            'countKomersial' => $countKomersial,
            'countGulma' => $countGulma,
            'countTotal' => $countTotal,
            'regionVisibility' => $regionVisibility,
        ]);
    }

    /**
     * Resolves the URL to the leaf.php detail page outside laravel-herb.
     */
    private function resolveLeafUrl($p, $pk)
    {
        $baseUrl = request()->getBaseUrl(); // misal "/herb2/laravel-herb/public"
        if (!empty($baseUrl)) {
            $segments = array_values(array_filter(explode('/', $baseUrl)));
            if (!empty($segments)) {
                return "/{$segments[0]}/leaf.php?p={$p}&pk={$pk}";
            }
        }
        return "/leaf.php?p={$p}&pk={$pk}";
    }

    /**
     * Resolves the proper asset path for plant photos strictly from database.
     * Tidak menggunakan gambar tanaman lain jika tidak terdapat di database/server.
     */
    private function resolvePhotoUrl($foto, $region = null)
    {
        if (empty($foto)) {
            return null;
        }

        $foto = basename(trim((string) $foto));

        // 1. Cek folder uploads/herbaquatic/foto/ (Laravel upload)
        if (file_exists(public_path('uploads/herbaquatic/foto/' . $foto))) {
            return asset('uploads/herbaquatic/foto/' . rawurlencode($foto));
        }

        // 2. Cek folder aquadmin/foto/ (legacy)
        if (file_exists(public_path('aquadmin/foto/' . $foto))) {
            return asset('aquadmin/foto/' . rawurlencode($foto));
        }

        // 3. Cek folder adex/assets/images/
        if (file_exists(public_path('adex/assets/images/' . $foto))) {
            return asset('adex/assets/images/' . rawurlencode($foto));
        }

        // 4. Cek folder images/
        if (file_exists(public_path('images/' . $foto))) {
            return asset('images/' . rawurlencode($foto));
        }

        // Jika file tidak ada pada database/server, kembalikan null (jangan pakai foto tanaman lain)
        return null;
    }
}
