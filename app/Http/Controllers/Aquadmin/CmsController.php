<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use App\Services\Aquadmin\HtmlSanitizer;
use App\Services\Aquadmin\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CmsController extends Controller
{
    private const PROTECTED_DEFAULT_HERO_FILES = [
        'hero-slide-1.jpg',
        'laut.jpg',
        'laut2.jpg',
    ];

    public function __construct(
        private readonly MediaService $media,
        private readonly HtmlSanitizer $sanitizer,
    ) {
    }

    public function beranda()
    {
        $beranda = DB::table('beranda')->where('id', 1)->first();
        $slides = DB::table('hero_slides')->orderBy('nomor_urut')->orderBy('id_slide')->get();

        return view('aquadmin.cms.beranda', compact('beranda', 'slides'));
    }

    public function updateBeranda(Request $request)
    {
        $data = $request->validate([
            'badge_text' => ['required', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_lead' => ['nullable', 'string', 'max:2000'],
            'btn1_text' => ['required', 'string', 'max:100'],
            'btn1_url' => ['required', 'string', 'max:255'],
            'btn2_text' => ['required', 'string', 'max:100'],
            'btn2_url' => ['required', 'string', 'max:255'],
        ]);

        $exists = DB::table('beranda')->where('id', 1)->exists();
        if ($exists) {
            DB::table('beranda')->where('id', 1)->update($data + ['updated_at' => now()]);
        } else {
            DB::table('beranda')->insert(['id' => 1] + $data + ['created_at' => now(), 'updated_at' => now()]);
        }

        return redirect()->route('aquadmin.cms.beranda')->with('status', 'Konten Beranda berhasil disimpan.');
    }

    public function storeSlide(Request $request)
    {
        $data = $request->validate([
            'nomor_urut' => ['required', 'integer', 'min:1', 'max:999'],
            'tag' => ['nullable', 'string', 'max:100'],
            'judul' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'gambar' => ['required', 'file', 'max:5120'],
        ]);

        try {
            $filename = $this->media->storeImage($request->file('gambar'), 'hero');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        DB::table('hero_slides')->insert([
            'nomor_urut' => $data['nomor_urut'],
            'gambar' => $filename,
            'tag' => $data['tag'] ?? null,
            'judul' => $data['judul'] ?? null,
            'deskripsi' => $data['deskripsi'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('aquadmin.cms.beranda')->with('status', 'Slide hero baru berhasil ditambahkan.');
    }

    public function updateSlide(Request $request, int $id)
    {
        $slide = DB::table('hero_slides')->where('id_slide', $id)->first();
        if (!$slide) {
            abort(404);
        }

        $data = $request->validate([
            'nomor_urut' => ['required', 'integer', 'min:1', 'max:999'],
            'tag' => ['nullable', 'string', 'max:100'],
            'judul' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'file', 'max:5120'],
        ]);

        $filename = $slide->gambar;
        if ($request->hasFile('gambar')) {
            try {
                $newFile = $this->media->storeImage($request->file('gambar'), 'hero');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
            }
            if (!in_array($slide->gambar, self::PROTECTED_DEFAULT_HERO_FILES, true)) {
                $this->media->deleteFile($slide->gambar, 'hero');
            }
            $filename = $newFile;
        }

        DB::table('hero_slides')->where('id_slide', $id)->update([
            'nomor_urut' => $data['nomor_urut'],
            'gambar' => $filename,
            'tag' => $data['tag'] ?? null,
            'judul' => $data['judul'] ?? null,
            'deskripsi' => $data['deskripsi'] ?? null,
            'updated_at' => now(),
        ]);

        return redirect()->route('aquadmin.cms.beranda')->with('status', 'Slide hero berhasil diperbarui.');
    }

    public function destroySlide(int $id)
    {
        $slide = DB::table('hero_slides')->where('id_slide', $id)->first();
        if ($slide) {
            if (!in_array($slide->gambar, self::PROTECTED_DEFAULT_HERO_FILES, true)) {
                $this->media->deleteFile($slide->gambar, 'hero');
            }
            DB::table('hero_slides')->where('id_slide', $id)->delete();
        }

        return redirect()->route('aquadmin.cms.beranda')->with('status', 'Slide hero berhasil dihapus.');
    }

    public function visiMisi()
    {
        $visiMisi = DB::table('visi_misi')->where('id', 1)->first();

        return view('aquadmin.cms.visi-misi', compact('visiMisi'));
    }

    public function updateVisiMisi(Request $request)
    {
        $data = $request->validate([
            'label_fondasi' => ['required', 'string', 'max:255'],
            'judul_utama' => ['required', 'string', 'max:255'],
            'subjudul' => ['nullable', 'string', 'max:2000'],
            'card1_judul' => ['required', 'string', 'max:255'],
            'card1_isi' => ['nullable', 'string', 'max:4000'],
            'card1_badge' => ['required', 'string', 'max:255'],
            'card2_judul' => ['required', 'string', 'max:255'],
            'card2_isi' => ['nullable', 'string', 'max:4000'],
            'card2_badge' => ['required', 'string', 'max:255'],
        ]);

        $exists = DB::table('visi_misi')->where('id', 1)->exists();
        if ($exists) {
            DB::table('visi_misi')->where('id', 1)->update($data + ['updated_at' => now()]);
        } else {
            DB::table('visi_misi')->insert(['id' => 1] + $data + ['created_at' => now(), 'updated_at' => now()]);
        }

        return redirect()->route('aquadmin.cms.visi-misi')->with('status', 'Visi, Misi & Tujuan berhasil diperbarui.');
    }

    public function tentang()
    {
        $tentang = DB::table('tentang')->where('id', 1)->first() ?? DB::table('tentang')->orderByDesc('id')->first();
        $about = DB::table('about')->orderByDesc('id_about')->first();
        $aboutPhotoUrl = $about && $about->foto_about ? $this->media->resolveUrl($about->foto_about, 'foto') : null;

        return view('aquadmin.cms.tentang', compact('tentang', 'about', 'aboutPhotoUrl'));
    }

    public function updateTentang(Request $request)
    {
        $data = $request->validate([
            'badge_text' => ['required', 'string', 'max:255'],
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:4000'],
            'konten' => ['nullable', 'string', 'max:8000'],
            'katalog_judul' => ['required', 'string', 'max:255'],
            'katalog_subjudul' => ['required', 'string', 'max:255'],
            'region1_nama' => ['required', 'string', 'max:100'],
            'region1_spesies' => ['required', 'string', 'max:255'],
            'region2_nama' => ['required', 'string', 'max:100'],
            'region2_spesies' => ['required', 'string', 'max:255'],
            'region3_nama' => ['required', 'string', 'max:100'],
            'region3_spesies' => ['required', 'string', 'max:255'],
            'region4_nama' => ['required', 'string', 'max:100'],
            'region4_spesies' => ['required', 'string', 'max:255'],
        ]);

        $exists = DB::table('tentang')->where('id', 1)->exists();
        if ($exists) {
            DB::table('tentang')->where('id', 1)->update($data + ['updated_at' => now()]);
        } else {
            DB::table('tentang')->insert(['id' => 1] + $data + ['created_at' => now(), 'updated_at' => now()]);
        }

        return redirect()->route('aquadmin.cms.tentang')->with('status', 'Bagian Tentang Herbaquatic berhasil disimpan.');
    }

    public function updateAbout(Request $request)
    {
        $data = $request->validate([
            'judul_about' => ['required', 'string', 'max:100'],
            'visi' => ['required', 'string', 'max:4000'],
            'misi' => ['required', 'string', 'max:4000'],
            'isi_about' => ['required', 'string', 'max:10000'],
            'foto_about' => ['nullable', 'file', 'max:5120'],
        ]);

        $existing = DB::table('about')->orderByDesc('id_about')->first();
        $photoName = $existing->foto_about ?? '';

        if ($request->hasFile('foto_about')) {
            try {
                $newPhoto = $this->media->storeImage($request->file('foto_about'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto_about' => $e->getMessage()]);
            }
            if ($existing && $existing->foto_about) {
                $this->media->deleteFile($existing->foto_about, 'foto');
            }
            $photoName = $newPhoto;
        }

        $payload = [
            'judul_about' => $data['judul_about'],
            'visi' => $data['visi'],
            'misi' => $data['misi'],
            'isi_about' => $this->sanitizer->sanitize($data['isi_about']),
            'foto_about' => $photoName,
        ];

        if ($existing) {
            DB::table('about')->where('id_about', $existing->id_about)->update($payload);
        } else {
            DB::table('about')->insert($payload);
        }

        return redirect()->route('aquadmin.cms.tentang')->with('status', 'Profil About (legacy) berhasil diperbarui.');
    }

    public function members()
    {
        $members = DB::table('member')->orderBy('nomor_urut')->orderBy('id_member')->get();

        return view('aquadmin.cms.members', compact('members'));
    }

    public function storeMember(Request $request)
    {
        $data = $request->validate([
            'nomor_urut' => ['required', 'integer', 'min:1', 'max:999'],
            'nama' => ['required', 'string', 'max:255'],
            'afiliasi' => ['required', 'string', 'max:255'],
            'keahlian' => ['required', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:100'],
            'badge_style' => ['required', 'in:default,terracotta,forest'],
            'col_span' => ['required', 'integer', 'in:1,2'],
        ]);

        DB::table('member')->insert($data + ['created_at' => now()]);

        return redirect()->route('aquadmin.cms.members')->with('status', 'Member baru berhasil ditambahkan.');
    }

    public function updateMember(Request $request, int $id)
    {
        $exists = DB::table('member')->where('id_member', $id)->exists();
        if (!$exists) {
            abort(404);
        }

        $data = $request->validate([
            'nomor_urut' => ['required', 'integer', 'min:1', 'max:999'],
            'nama' => ['required', 'string', 'max:255'],
            'afiliasi' => ['required', 'string', 'max:255'],
            'keahlian' => ['required', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:100'],
            'badge_style' => ['required', 'in:default,terracotta,forest'],
            'col_span' => ['required', 'integer', 'in:1,2'],
        ]);

        DB::table('member')->where('id_member', $id)->update($data);

        return redirect()->route('aquadmin.cms.members')->with('status', 'Data member berhasil diperbarui.');
    }

    public function destroyMember(int $id)
    {
        DB::table('member')->where('id_member', $id)->delete();

        return redirect()->route('aquadmin.cms.members')->with('status', 'Data member berhasil dihapus.');
    }
}
