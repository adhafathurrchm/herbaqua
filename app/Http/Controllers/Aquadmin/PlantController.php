<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use App\Services\Aquadmin\HtmlSanitizer;
use App\Services\Aquadmin\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PlantController extends Controller
{
    public function __construct(
        private readonly MediaService $media,
        private readonly HtmlSanitizer $sanitizer,
    ) {
    }

    // =========================================================================
    // KALIMANTAN (tabel `data`)
    // =========================================================================

    public function kalimantanIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $query = DB::table('data')
            ->leftJoin('spesies', 'data.id_spesies', '=', 'spesies.id_spesies')
            ->leftJoin('bentuk', 'data.id_bentuk', '=', 'bentuk.id_bentuk')
            ->select('data.*', 'spesies.nama_spesies', 'bentuk.bentuk_daun')
            ->orderByDesc('data.id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('data.nama_daun', 'LIKE', "%{$search}%")
                    ->orWhere('spesies.nama_spesies', 'LIKE', "%{$search}%");
            });
        }

        $items = $query->paginate(15)->withQueryString();
        $media = $this->media;

        return view('aquadmin.plants.kalimantan', compact('items', 'search', 'media'));
    }

    public function kalimantanCreate()
    {
        return view('aquadmin.plants.kalimantan-form', [
            'item' => null,
            'masters' => $this->getKalimantanMasters(),
            'photoUrl' => null,
        ]);
    }

    public function kalimantanStore(Request $request)
    {
        $data = $this->validateKalimantan($request);

        $photoName = '';
        if ($request->hasFile('foto')) {
            try {
                $photoName = $this->media->storeImage($request->file('foto'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        $dnaMeta = [
            'filename' => '',
            'nama' => trim((string) ($data['nama'] ?? '')),
            'panjang_dna' => trim((string) ($data['panjang_dna'] ?? '')),
            'dna' => trim((string) ($data['dna'] ?? '')),
        ];

        if ($request->hasFile('dna_file')) {
            try {
                $parsed = $this->media->storeDna($request->file('dna_file'));
                $dnaMeta['nama'] = $dnaMeta['nama'] !== '' ? $dnaMeta['nama'] : $parsed['nama'];
                $dnaMeta['panjang_dna'] = $dnaMeta['panjang_dna'] !== '' ? $dnaMeta['panjang_dna'] : $parsed['panjang_dna'];
                $dnaMeta['dna'] = $dnaMeta['dna'] !== '' ? $dnaMeta['dna'] : $parsed['dna'];
            } catch (InvalidArgumentException $e) {
                if ($photoName !== '') {
                    $this->media->deleteFile($photoName, 'foto');
                }
                return back()->withInput()->withErrors(['dna_file' => $e->getMessage()]);
            }
        }

        DB::table('data')->insert([
            'nama_daun' => $data['nama_daun'],
            'id_spesies' => (int) $data['id_spesies'],
            'id_ujungdaun' => (int) $data['id_ujungdaun'],
            'id_tepidaun' => (int) $data['id_tepidaun'],
            'warna_tua' => ltrim((string) ($data['warna_tua'] ?? ''), '#'),
            'warna_muda' => ltrim((string) ($data['warna_muda'] ?? ''), '#'),
            'ukuran_panjang' => (string) ($data['ukuran_panjang'] ?? ''),
            'ukuran_lebar' => (string) ($data['ukuran_lebar'] ?? ''),
            'id_permukaan' => (int) $data['id_permukaan'],
            'id_dudukan' => (int) $data['id_dudukan'],
            'id_pangkal' => (int) $data['id_pangkal'],
            'id_bentuk' => (int) $data['id_bentuk'],
            'id_tulang' => (int) $data['id_tulang'],
            'nama' => $dnaMeta['nama'],
            'panjang_dna' => $dnaMeta['panjang_dna'],
            'dna' => $dnaMeta['dna'],
            'foto' => $photoName,
        ]);

        return redirect()->route('aquadmin.kalimantan.index')->with('status', 'Data tanaman Kalimantan berhasil ditambahkan.');
    }

    public function kalimantanEdit(int $id)
    {
        $item = DB::table('data')->where('id', $id)->first();
        if (!$item) {
            abort(404);
        }

        return view('aquadmin.plants.kalimantan-form', [
            'item' => $item,
            'masters' => $this->getKalimantanMasters(),
            'photoUrl' => $this->media->resolveUrl($item->foto, 'foto'),
        ]);
    }

    public function kalimantanUpdate(Request $request, int $id)
    {
        $item = DB::table('data')->where('id', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $this->validateKalimantan($request);

        $photoName = $item->foto;
        if ($request->hasFile('foto')) {
            try {
                $newPhoto = $this->media->storeImage($request->file('foto'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
            $this->media->deleteFile($item->foto, 'foto');
            $photoName = $newPhoto;
        }

        $namaDna = trim((string) ($data['nama'] ?? $item->nama ?? ''));
        $panjangDna = trim((string) ($data['panjang_dna'] ?? $item->panjang_dna ?? ''));
        $seqDna = trim((string) ($data['dna'] ?? $item->dna ?? ''));

        if ($request->hasFile('dna_file')) {
            try {
                $parsed = $this->media->storeDna($request->file('dna_file'));
                $namaDna = $parsed['nama'] !== '' ? $parsed['nama'] : $namaDna;
                $panjangDna = $parsed['panjang_dna'] !== '' ? $parsed['panjang_dna'] : $panjangDna;
                $seqDna = $parsed['dna'] !== '' ? $parsed['dna'] : $seqDna;
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['dna_file' => $e->getMessage()]);
            }
        }

        DB::table('data')->where('id', $id)->update([
            'nama_daun' => $data['nama_daun'],
            'id_spesies' => (int) $data['id_spesies'],
            'id_ujungdaun' => (int) $data['id_ujungdaun'],
            'id_tepidaun' => (int) $data['id_tepidaun'],
            'warna_tua' => ltrim((string) ($data['warna_tua'] ?? ''), '#'),
            'warna_muda' => ltrim((string) ($data['warna_muda'] ?? ''), '#'),
            'ukuran_panjang' => (string) ($data['ukuran_panjang'] ?? ''),
            'ukuran_lebar' => (string) ($data['ukuran_lebar'] ?? ''),
            'id_permukaan' => (int) $data['id_permukaan'],
            'id_dudukan' => (int) $data['id_dudukan'],
            'id_pangkal' => (int) $data['id_pangkal'],
            'id_bentuk' => (int) $data['id_bentuk'],
            'id_tulang' => (int) $data['id_tulang'],
            'nama' => $namaDna,
            'panjang_dna' => $panjangDna,
            'dna' => $seqDna,
            'foto' => $photoName,
        ]);

        return redirect()->route('aquadmin.kalimantan.index')->with('status', 'Data tanaman Kalimantan berhasil diperbarui.');
    }

    public function kalimantanDestroy(int $id)
    {
        $item = DB::table('data')->where('id', $id)->first();
        if ($item) {
            $this->media->deleteFile($item->foto, 'foto');
            DB::table('data')->where('id', $id)->delete();
        }

        return redirect()->route('aquadmin.kalimantan.index')->with('status', 'Data tanaman Kalimantan berhasil dihapus.');
    }

    // =========================================================================
    // SULAWESI (tabel `data_sulawesi`)
    // =========================================================================

    public function sulawesiIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = DB::table('data_sulawesi')->orderByDesc('id_sulawesi');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('jenis', 'LIKE', "%{$search}%")
                    ->orWhere('suku', 'LIKE', "%{$search}%")
                    ->orWhere('no_kol', 'LIKE', "%{$search}%");
            });
        }

        $items = $query->paginate(15)->withQueryString();
        $media = $this->media;

        return view('aquadmin.plants.sulawesi', compact('items', 'search', 'media'));
    }

    public function sulawesiCreate()
    {
        return view('aquadmin.plants.sulawesi-form', ['item' => null, 'photoUrl' => null]);
    }

    public function sulawesiStore(Request $request)
    {
        $data = $request->validate([
            'no_kol' => ['nullable', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:500'],
            'suku' => ['required', 'string', 'max:500'],
            'foto_sulawesi' => ['nullable', 'file', 'max:5120'],
        ]);

        $photoName = '';
        if ($request->hasFile('foto_sulawesi')) {
            try {
                $photoName = $this->media->storeImage($request->file('foto_sulawesi'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto_sulawesi' => $e->getMessage()]);
            }
        }

        DB::table('data_sulawesi')->insert([
            'no_kol' => (string) ($data['no_kol'] ?? ''),
            'jenis' => $data['jenis'],
            'suku' => $data['suku'],
            'foto_sulawesi' => $photoName,
        ]);

        return redirect()->route('aquadmin.sulawesi.index')->with('status', 'Data tanaman Sulawesi berhasil ditambahkan.');
    }

    public function sulawesiEdit(int $id)
    {
        $item = DB::table('data_sulawesi')->where('id_sulawesi', $id)->first();
        if (!$item) {
            abort(404);
        }

        return view('aquadmin.plants.sulawesi-form', [
            'item' => $item,
            'photoUrl' => $this->media->resolveUrl($item->foto_sulawesi, 'foto'),
        ]);
    }

    public function sulawesiUpdate(Request $request, int $id)
    {
        $item = DB::table('data_sulawesi')->where('id_sulawesi', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $request->validate([
            'no_kol' => ['nullable', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:500'],
            'suku' => ['required', 'string', 'max:500'],
            'foto_sulawesi' => ['nullable', 'file', 'max:5120'],
        ]);

        $photoName = $item->foto_sulawesi;
        if ($request->hasFile('foto_sulawesi')) {
            try {
                $newPhoto = $this->media->storeImage($request->file('foto_sulawesi'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto_sulawesi' => $e->getMessage()]);
            }
            $this->media->deleteFile($item->foto_sulawesi, 'foto');
            $photoName = $newPhoto;
        }

        DB::table('data_sulawesi')->where('id_sulawesi', $id)->update([
            'no_kol' => (string) ($data['no_kol'] ?? ''),
            'jenis' => $data['jenis'],
            'suku' => $data['suku'],
            'foto_sulawesi' => $photoName,
        ]);

        return redirect()->route('aquadmin.sulawesi.index')->with('status', 'Data tanaman Sulawesi berhasil diperbarui.');
    }

    public function sulawesiDestroy(int $id)
    {
        $item = DB::table('data_sulawesi')->where('id_sulawesi', $id)->first();
        if ($item) {
            $this->media->deleteFile($item->foto_sulawesi, 'foto');
            DB::table('data_sulawesi')->where('id_sulawesi', $id)->delete();
        }

        return redirect()->route('aquadmin.sulawesi.index')->with('status', 'Data tanaman Sulawesi berhasil dihapus.');
    }

    // =========================================================================
    // DUNIA (tabel `dunia`)
    // =========================================================================

    public function duniaIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = DB::table('dunia')->orderByDesc('id_dunia');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('commoname', 'LIKE', "%{$search}%")
                    ->orWhere('family', 'LIKE', "%{$search}%")
                    ->orWhere('genus', 'LIKE', "%{$search}%")
                    ->orWhere('species', 'LIKE', "%{$search}%");
            });
        }

        $items = $query->paginate(15)->withQueryString();
        $media = $this->media;

        return view('aquadmin.plants.dunia', compact('items', 'search', 'media'));
    }

    public function duniaCreate()
    {
        return view('aquadmin.plants.dunia-form', ['item' => null, 'photoUrl' => null]);
    }

    public function duniaStore(Request $request)
    {
        $data = $request->validate([
            'commoname' => ['required', 'string', 'max:200'],
            'kingdom' => ['required', 'string', 'max:200'],
            'ordo' => ['required', 'string', 'max:200'],
            'family' => ['required', 'string', 'max:200'],
            'genus' => ['required', 'string', 'max:200'],
            'species' => ['required', 'string', 'max:200'],
            'foto' => ['nullable', 'file', 'max:5120'],
        ]);

        $photoName = '';
        if ($request->hasFile('foto')) {
            try {
                $photoName = $this->media->storeImage($request->file('foto'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        DB::table('dunia')->insert([
            'commoname' => $data['commoname'],
            'kingdom' => $data['kingdom'],
            'ordo' => $data['ordo'],
            'family' => $data['family'],
            'genus' => $data['genus'],
            'species' => $data['species'],
            'foto' => $photoName,
        ]);

        return redirect()->route('aquadmin.dunia.index')->with('status', 'Data tanaman Dunia berhasil ditambahkan.');
    }

    public function duniaEdit(int $id)
    {
        $item = DB::table('dunia')->where('id_dunia', $id)->first();
        if (!$item) {
            abort(404);
        }

        return view('aquadmin.plants.dunia-form', [
            'item' => $item,
            'photoUrl' => $this->media->resolveUrl($item->foto, 'foto'),
        ]);
    }

    public function duniaUpdate(Request $request, int $id)
    {
        $item = DB::table('dunia')->where('id_dunia', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $request->validate([
            'commoname' => ['required', 'string', 'max:200'],
            'kingdom' => ['required', 'string', 'max:200'],
            'ordo' => ['required', 'string', 'max:200'],
            'family' => ['required', 'string', 'max:200'],
            'genus' => ['required', 'string', 'max:200'],
            'species' => ['required', 'string', 'max:200'],
            'foto' => ['nullable', 'file', 'max:5120'],
        ]);

        $photoName = $item->foto;
        if ($request->hasFile('foto')) {
            try {
                $newPhoto = $this->media->storeImage($request->file('foto'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
            $this->media->deleteFile($item->foto, 'foto');
            $photoName = $newPhoto;
        }

        DB::table('dunia')->where('id_dunia', $id)->update([
            'commoname' => $data['commoname'],
            'kingdom' => $data['kingdom'],
            'ordo' => $data['ordo'],
            'family' => $data['family'],
            'genus' => $data['genus'],
            'species' => $data['species'],
            'foto' => $photoName,
        ]);

        return redirect()->route('aquadmin.dunia.index')->with('status', 'Data tanaman Dunia berhasil diperbarui.');
    }

    public function duniaDestroy(int $id)
    {
        $item = DB::table('dunia')->where('id_dunia', $id)->first();
        if ($item) {
            $this->media->deleteFile($item->foto, 'foto');
            DB::table('dunia')->where('id_dunia', $id)->delete();
        }

        return redirect()->route('aquadmin.dunia.index')->with('status', 'Data tanaman Dunia berhasil dihapus.');
    }

    // =========================================================================
    // GULMA (tabel `data_gulma`)
    // =========================================================================

    public function gulmaIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = DB::table('data_gulma')->orderByDesc('id_gulma');

        if ($search !== '') {
            $query->where('nama_gulma', 'LIKE', "%{$search}%");
        }

        $items = $query->paginate(15)->withQueryString();
        $media = $this->media;

        return view('aquadmin.plants.gulma', compact('items', 'search', 'media'));
    }

    public function gulmaCreate()
    {
        return view('aquadmin.plants.gulma-form', [
            'item' => null,
            'attributes' => [],
            'photoUrl' => null,
        ]);
    }

    public function gulmaStore(Request $request)
    {
        $data = $request->validate([
            'nama_gulma' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:20000'],
            'foto' => ['nullable', 'file', 'max:5120'],
            'attr_label' => ['nullable', 'array'],
            'attr_label.*' => ['nullable', 'string', 'max:120'],
            'attr_value' => ['nullable', 'array'],
            'attr_value.*' => ['nullable', 'string', 'max:500'],
        ]);

        $photoName = null;
        if ($request->hasFile('foto')) {
            try {
                $photoName = $this->media->storeImage($request->file('foto'), 'gulma');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        $attributes = $this->buildDynamicAttributes(
            $data['attr_label'] ?? [],
            $data['attr_value'] ?? []
        );

        DB::table('data_gulma')->insert([
            'nama_gulma' => $data['nama_gulma'],
            'foto' => $photoName,
            'deskripsi' => $this->sanitizer->sanitize($data['deskripsi'] ?? ''),
            'atribut_dinamis' => json_encode($attributes, JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('aquadmin.gulma.index')->with('status', 'Data gulma berhasil ditambahkan.');
    }

    public function gulmaEdit(int $id)
    {
        $item = DB::table('data_gulma')->where('id_gulma', $id)->first();
        if (!$item) {
            abort(404);
        }

        $decoded = json_decode((string) ($item->atribut_dinamis ?? '[]'), true);
        $attributes = is_array($decoded) ? $decoded : [];

        return view('aquadmin.plants.gulma-form', [
            'item' => $item,
            'attributes' => $attributes,
            'photoUrl' => $this->media->resolveUrl($item->foto, 'gulma'),
        ]);
    }

    public function gulmaUpdate(Request $request, int $id)
    {
        $item = DB::table('data_gulma')->where('id_gulma', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $request->validate([
            'nama_gulma' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:20000'],
            'foto' => ['nullable', 'file', 'max:5120'],
            'attr_label' => ['nullable', 'array'],
            'attr_label.*' => ['nullable', 'string', 'max:120'],
            'attr_value' => ['nullable', 'array'],
            'attr_value.*' => ['nullable', 'string', 'max:500'],
        ]);

        $photoName = $item->foto;
        if ($request->hasFile('foto')) {
            try {
                $newPhoto = $this->media->storeImage($request->file('foto'), 'gulma');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
            $this->media->deleteFile($item->foto, 'gulma');
            $photoName = $newPhoto;
        }

        $attributes = $this->buildDynamicAttributes(
            $data['attr_label'] ?? [],
            $data['attr_value'] ?? []
        );

        DB::table('data_gulma')->where('id_gulma', $id)->update([
            'nama_gulma' => $data['nama_gulma'],
            'foto' => $photoName,
            'deskripsi' => $this->sanitizer->sanitize($data['deskripsi'] ?? ''),
            'atribut_dinamis' => json_encode($attributes, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);

        return redirect()->route('aquadmin.gulma.index')->with('status', 'Data gulma berhasil diperbarui.');
    }

    public function gulmaDestroy(int $id)
    {
        $item = DB::table('data_gulma')->where('id_gulma', $id)->first();
        if ($item) {
            $this->media->deleteFile($item->foto, 'gulma');
            DB::table('data_gulma')->where('id_gulma', $id)->delete();
        }

        return redirect()->route('aquadmin.gulma.index')->with('status', 'Data gulma berhasil dihapus.');
    }

    // =========================================================================
    // SENYAWA (tabel `data_senyawa`)
    // =========================================================================

    public function senyawaIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = DB::table('data_senyawa')->orderByDesc('id_senyawa');

        if ($search !== '') {
            $query->where('nama_tanaman', 'LIKE', "%{$search}%");
        }

        $items = $query->paginate(15)->withQueryString();
        $media = $this->media;

        return view('aquadmin.plants.senyawa', compact('items', 'search', 'media'));
    }

    public function senyawaCreate()
    {
        return view('aquadmin.plants.senyawa-form', ['item' => null, 'pdfUrl' => null]);
    }

    public function senyawaStore(Request $request)
    {
        $data = $request->validate([
            'nama_tanaman' => ['required', 'string', 'max:500'],
            'senyawa' => ['required', 'file', 'max:15360'],
        ]);

        try {
            $pdfName = $this->media->storePdf($request->file('senyawa'), 'senyawa');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['senyawa' => $e->getMessage()]);
        }

        DB::table('data_senyawa')->insert([
            'nama_tanaman' => $data['nama_tanaman'],
            'senyawa' => $pdfName,
        ]);

        return redirect()->route('aquadmin.senyawa.index')->with('status', 'Data senyawa PDF berhasil ditambahkan.');
    }

    public function senyawaEdit(int $id)
    {
        $item = DB::table('data_senyawa')->where('id_senyawa', $id)->first();
        if (!$item) {
            abort(404);
        }

        return view('aquadmin.plants.senyawa-form', [
            'item' => $item,
            'pdfUrl' => $this->media->resolveUrl($item->senyawa, 'senyawa'),
        ]);
    }

    public function senyawaUpdate(Request $request, int $id)
    {
        $item = DB::table('data_senyawa')->where('id_senyawa', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $request->validate([
            'nama_tanaman' => ['required', 'string', 'max:500'],
            'senyawa' => ['nullable', 'file', 'max:15360'],
        ]);

        $pdfName = $item->senyawa;
        if ($request->hasFile('senyawa')) {
            try {
                $newPdf = $this->media->storePdf($request->file('senyawa'), 'senyawa');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['senyawa' => $e->getMessage()]);
            }
            $this->media->deleteFile($item->senyawa, 'senyawa');
            $pdfName = $newPdf;
        }

        DB::table('data_senyawa')->where('id_senyawa', $id)->update([
            'nama_tanaman' => $data['nama_tanaman'],
            'senyawa' => $pdfName,
        ]);

        return redirect()->route('aquadmin.senyawa.index')->with('status', 'Data senyawa berhasil diperbarui.');
    }

    public function senyawaDestroy(int $id)
    {
        $item = DB::table('data_senyawa')->where('id_senyawa', $id)->first();
        if ($item) {
            $this->media->deleteFile($item->senyawa, 'senyawa');
            DB::table('data_senyawa')->where('id_senyawa', $id)->delete();
        }

        return redirect()->route('aquadmin.senyawa.index')->with('status', 'Data senyawa berhasil dihapus.');
    }

    private function validateKalimantan(Request $request): array
    {
        return $request->validate([
            'nama_daun' => ['required', 'string', 'max:500'],
            'id_spesies' => ['required', 'integer', 'min:0'],
            'id_ujungdaun' => ['required', 'integer', 'min:0'],
            'id_tepidaun' => ['required', 'integer', 'min:0'],
            'id_permukaan' => ['required', 'integer', 'min:0'],
            'id_dudukan' => ['required', 'integer', 'min:0'],
            'id_pangkal' => ['required', 'integer', 'min:0'],
            'id_bentuk' => ['required', 'integer', 'min:0'],
            'id_tulang' => ['required', 'integer', 'min:0'],
            'warna_tua' => ['nullable', 'string', 'max:100'],
            'warna_muda' => ['nullable', 'string', 'max:100'],
            'ukuran_panjang' => ['nullable', 'string', 'max:100'],
            'ukuran_lebar' => ['nullable', 'string', 'max:100'],
            'nama' => ['nullable', 'string', 'max:500'],
            'panjang_dna' => ['nullable', 'string', 'max:100'],
            'dna' => ['nullable', 'string', 'max:65000'],
            'foto' => ['nullable', 'file', 'max:5120'],
            'dna_file' => ['nullable', 'file', 'max:5120'],
        ]);
    }

    private function getKalimantanMasters(): array
    {
        return [
            'spesies' => DB::table('spesies')->orderBy('nama_spesies')->get(),
            'ujungdaun' => DB::table('ujungdaun')->orderBy('bentuk_ujungdaun')->get(),
            'tepidaun' => DB::table('tepidaun')->orderBy('tepi_daun')->get(),
            'permukaan' => DB::table('permukaan')->orderBy('permukaan_daun')->get(),
            'dudukan' => DB::table('dudukan')->orderBy('dudukan_daun')->get(),
            'pangkal' => DB::table('pangkal')->orderBy('pangkal_daun')->get(),
            'bentuk' => DB::table('bentuk')->orderBy('bentuk_daun')->get(),
            'tulang' => DB::table('tulang')->orderBy('tulang_daun')->get(),
        ];
    }

    /**
     * @param array<int, string|null> $labels
     * @param array<int, string|null> $values
     * @return array<int, array{label: string, value: string}>
     */
    private function buildDynamicAttributes(array $labels, array $values): array
    {
        $result = [];
        foreach ($labels as $idx => $label) {
            $cleanLabel = trim((string) $label);
            $cleanValue = trim((string) ($values[$idx] ?? ''));
            if ($cleanLabel !== '') {
                $result[] = [
                    'label' => $cleanLabel,
                    'value' => $cleanValue,
                ];
            }
        }

        return $result;
    }
}
