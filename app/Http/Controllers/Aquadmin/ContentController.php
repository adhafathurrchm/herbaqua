<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use App\Services\Aquadmin\HtmlSanitizer;
use App\Services\Aquadmin\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ContentController extends Controller
{
    public function __construct(
        private readonly MediaService $media,
        private readonly HtmlSanitizer $sanitizer,
    ) {
    }

    // =========================================================================
    // BERITA (`artikel` + `berita_settings`)
    // =========================================================================

    public function beritaIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = DB::table('artikel')->orderByDesc('tanggal')->orderByDesc('id_artikel');
        if ($search !== '') {
            $query->where('judul', 'LIKE', "%{$search}%");
        }

        $items = $query->paginate(12)->withQueryString();
        $settings = DB::table('berita_settings')->where('id', 1)->first();
        $media = $this->media;

        return view('aquadmin.content.berita', compact('items', 'settings', 'search', 'media'));
    }

    public function updateBeritaSettings(Request $request)
    {
        $this->saveSectionSettings($request, 'berita_settings');

        return redirect()->route('aquadmin.berita.index')->with('status', 'Pengaturan bagian Berita berhasil disimpan.');
    }

    public function beritaCreate()
    {
        return view('aquadmin.content.berita-form', ['item' => null, 'photoUrl' => null]);
    }

    public function beritaStore(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:500'],
            'tanggal' => ['required', 'date'],
            'isi' => ['required', 'string', 'max:50000'],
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

        DB::table('artikel')->insert([
            'judul' => strip_tags($data['judul']),
            'tanggal' => $data['tanggal'],
            'isi' => $this->sanitizer->sanitize($data['isi']),
            'foto' => $photoName,
        ]);

        return redirect()->route('aquadmin.berita.index')->with('status', 'Berita baru berhasil dipublikasikan.');
    }

    public function beritaEdit(int $id)
    {
        $item = DB::table('artikel')->where('id_artikel', $id)->first();
        if (!$item) {
            abort(404);
        }

        return view('aquadmin.content.berita-form', [
            'item' => $item,
            'photoUrl' => $this->media->resolveUrl($item->foto, 'foto'),
        ]);
    }

    public function beritaUpdate(Request $request, int $id)
    {
        $item = DB::table('artikel')->where('id_artikel', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:500'],
            'tanggal' => ['required', 'date'],
            'isi' => ['required', 'string', 'max:50000'],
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

        DB::table('artikel')->where('id_artikel', $id)->update([
            'judul' => strip_tags($data['judul']),
            'tanggal' => $data['tanggal'],
            'isi' => $this->sanitizer->sanitize($data['isi']),
            'foto' => $photoName,
        ]);

        return redirect()->route('aquadmin.berita.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function beritaDestroy(int $id)
    {
        $item = DB::table('artikel')->where('id_artikel', $id)->first();
        if ($item) {
            $this->media->deleteFile($item->foto, 'foto');
            DB::table('artikel')->where('id_artikel', $id)->delete();
        }

        return redirect()->route('aquadmin.berita.index')->with('status', 'Berita berhasil dihapus.');
    }

    // =========================================================================
    // BLOG (`blog` + `blog_settings`)
    // =========================================================================

    public function blogIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = DB::table('blog')->orderByDesc('tanggal')->orderByDesc('id_blog');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                    ->orWhere('penulis', 'LIKE', "%{$search}%")
                    ->orWhere('kategori', 'LIKE', "%{$search}%");
            });
        }

        $items = $query->paginate(12)->withQueryString();
        $settings = DB::table('blog_settings')->where('id', 1)->first();
        $media = $this->media;

        return view('aquadmin.content.blog', compact('items', 'settings', 'search', 'media'));
    }

    public function updateBlogSettings(Request $request)
    {
        $this->saveSectionSettings($request, 'blog_settings');

        return redirect()->route('aquadmin.blog.index')->with('status', 'Pengaturan bagian Blog berhasil disimpan.');
    }

    public function blogCreate()
    {
        return view('aquadmin.content.blog-form', ['item' => null, 'photoUrl' => null]);
    }

    public function blogStore(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'penulis' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'isi' => ['required', 'string', 'max:50000'],
            'gambar' => ['nullable', 'file', 'max:5120'],
        ]);

        $photoName = null;
        if ($request->hasFile('gambar')) {
            try {
                $photoName = $this->media->storeImage($request->file('gambar'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
            }
        }

        DB::table('blog')->insert([
            'judul' => strip_tags($data['judul']),
            'kategori' => $data['kategori'],
            'penulis' => $data['penulis'],
            'tanggal' => $data['tanggal'],
            'isi' => $this->sanitizer->sanitize($data['isi']),
            'gambar' => $photoName,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('aquadmin.blog.index')->with('status', 'Artikel blog baru berhasil ditambahkan.');
    }

    public function blogEdit(int $id)
    {
        $item = DB::table('blog')->where('id_blog', $id)->first();
        if (!$item) {
            abort(404);
        }

        return view('aquadmin.content.blog-form', [
            'item' => $item,
            'photoUrl' => $this->media->resolveUrl($item->gambar, 'foto'),
        ]);
    }

    public function blogUpdate(Request $request, int $id)
    {
        $item = DB::table('blog')->where('id_blog', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'penulis' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'isi' => ['required', 'string', 'max:50000'],
            'gambar' => ['nullable', 'file', 'max:5120'],
        ]);

        $photoName = $item->gambar;
        if ($request->hasFile('gambar')) {
            try {
                $newPhoto = $this->media->storeImage($request->file('gambar'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
            }
            $this->media->deleteFile($item->gambar, 'foto');
            $photoName = $newPhoto;
        }

        DB::table('blog')->where('id_blog', $id)->update([
            'judul' => strip_tags($data['judul']),
            'kategori' => $data['kategori'],
            'penulis' => $data['penulis'],
            'tanggal' => $data['tanggal'],
            'isi' => $this->sanitizer->sanitize($data['isi']),
            'gambar' => $photoName,
            'updated_at' => now(),
        ]);

        return redirect()->route('aquadmin.blog.index')->with('status', 'Artikel blog berhasil diperbarui.');
    }

    public function blogDestroy(int $id)
    {
        $item = DB::table('blog')->where('id_blog', $id)->first();
        if ($item) {
            $this->media->deleteFile($item->gambar, 'foto');
            DB::table('blog')->where('id_blog', $id)->delete();
        }

        return redirect()->route('aquadmin.blog.index')->with('status', 'Artikel blog berhasil dihapus.');
    }

    // =========================================================================
    // GALERI (`galeri` + `galeri_settings`)
    // =========================================================================

    public function galeriIndex()
    {
        $items = DB::table('galeri')->orderByDesc('id_galeri')->paginate(12);
        $settings = DB::table('galeri_settings')->where('id', 1)->first();

        return view('aquadmin.content.galeri', compact('items', 'settings'));
    }

    public function updateGaleriSettings(Request $request)
    {
        $this->saveSectionSettings($request, 'galeri_settings');

        return redirect()->route('aquadmin.galeri.index')->with('status', 'Pengaturan bagian Galeri berhasil disimpan.');
    }

    public function galeriCreate()
    {
        return view('aquadmin.content.galeri-form', ['item' => null, 'thumbUrl' => null]);
    }

    public function galeriStore(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'tipe' => ['required', 'in:youtube,mp4'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'max:102400'],
            'thumb_file' => ['nullable', 'file', 'max:5120'],
        ]);

        if ($data['tipe'] === 'youtube') {
            $ytId = $this->extractYoutubeId((string) ($data['video_url'] ?? ''));
            if ($ytId === '') {
                return back()->withInput()->withErrors(['video_url' => 'URL atau ID YouTube tidak valid.']);
            }
            $videoValue = "https://www.youtube.com/embed/{$ytId}";
            $urlValue = $ytId;
        } else {
            if (!$request->hasFile('video_file')) {
                return back()->withInput()->withErrors(['video_file' => 'Silakan unggah file video MP4/WEBM.']);
            }
            try {
                $videoValue = $this->media->storeVideo($request->file('video_file'));
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['video_file' => $e->getMessage()]);
            }
            $urlValue = '';
        }

        $thumbValue = null;
        if ($request->hasFile('thumb_file')) {
            try {
                $thumbFile = $this->media->storeImage($request->file('thumb_file'), 'foto');
                $thumbValue = 'uploads/herbaquatic/foto/' . $thumbFile;
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['thumb_file' => $e->getMessage()]);
            }
        }

        DB::table('galeri')->insert([
            'judul' => $data['judul'],
            'video' => $videoValue,
            'url' => $urlValue,
            'tipe' => $data['tipe'],
            'thumb' => $thumbValue,
        ]);

        return redirect()->route('aquadmin.galeri.index')->with('status', 'Video galeri berhasil ditambahkan.');
    }

    public function galeriEdit(int $id)
    {
        $item = DB::table('galeri')->where('id_galeri', $id)->first();
        if (!$item) {
            abort(404);
        }

        $thumbUrl = null;
        if (!empty($item->thumb)) {
            $thumbUrl = $this->media->resolveUrl($item->thumb, 'foto');
        }

        return view('aquadmin.content.galeri-form', compact('item', 'thumbUrl'));
    }

    public function galeriUpdate(Request $request, int $id)
    {
        $item = DB::table('galeri')->where('id_galeri', $id)->first();
        if (!$item) {
            abort(404);
        }

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'tipe' => ['required', 'in:youtube,mp4'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'max:102400'],
            'thumb_file' => ['nullable', 'file', 'max:5120'],
        ]);

        if ($data['tipe'] === 'youtube') {
            $ytId = $this->extractYoutubeId((string) ($data['video_url'] ?? ''));
            if ($ytId === '') {
                return back()->withInput()->withErrors(['video_url' => 'URL atau ID YouTube tidak valid.']);
            }
            if ($item->tipe === 'mp4' && str_starts_with((string) $item->video, 'uploads/herbaquatic/videos/')) {
                $this->media->deleteFile($item->video, 'videos');
            }
            $videoValue = "https://www.youtube.com/embed/{$ytId}";
            $urlValue = $ytId;
        } else {
            $videoValue = $item->video;
            $urlValue = '';
            if ($request->hasFile('video_file')) {
                try {
                    $newVideo = $this->media->storeVideo($request->file('video_file'));
                } catch (InvalidArgumentException $e) {
                    return back()->withInput()->withErrors(['video_file' => $e->getMessage()]);
                }
                if (str_starts_with((string) $item->video, 'uploads/herbaquatic/videos/')) {
                    $this->media->deleteFile($item->video, 'videos');
                }
                $videoValue = $newVideo;
            } elseif ($item->tipe !== 'mp4') {
                return back()->withInput()->withErrors(['video_file' => 'Silakan unggah file video MP4/WEBM.']);
            }
        }

        $thumbValue = $item->thumb;
        if ($request->hasFile('thumb_file')) {
            try {
                $thumbFile = $this->media->storeImage($request->file('thumb_file'), 'foto');
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['thumb_file' => $e->getMessage()]);
            }
            if (!empty($item->thumb)) {
                $this->media->deleteFile($item->thumb, 'foto');
            }
            $thumbValue = 'uploads/herbaquatic/foto/' . $thumbFile;
        }

        DB::table('galeri')->where('id_galeri', $id)->update([
            'judul' => $data['judul'],
            'video' => $videoValue,
            'url' => $urlValue,
            'tipe' => $data['tipe'],
            'thumb' => $thumbValue,
        ]);

        return redirect()->route('aquadmin.galeri.index')->with('status', 'Video galeri berhasil diperbarui.');
    }

    public function galeriDestroy(int $id)
    {
        $item = DB::table('galeri')->where('id_galeri', $id)->first();
        if ($item) {
            if ($item->tipe === 'mp4' && str_starts_with((string) $item->video, 'uploads/herbaquatic/videos/')) {
                $this->media->deleteFile($item->video, 'videos');
            }
            if (!empty($item->thumb)) {
                $this->media->deleteFile($item->thumb, 'foto');
            }
            DB::table('galeri')->where('id_galeri', $id)->delete();
        }

        return redirect()->route('aquadmin.galeri.index')->with('status', 'Video galeri berhasil dihapus.');
    }

    private function saveSectionSettings(Request $request, string $table): void
    {
        $data = $request->validate([
            'label_bagian' => ['required', 'string', 'max:150'],
            'judul_bagian' => ['required', 'string', 'max:255'],
            'subjudul_bagian' => ['nullable', 'string', 'max:2000'],
        ]);

        $exists = DB::table($table)->where('id', 1)->exists();
        if ($exists) {
            DB::table($table)->where('id', 1)->update($data + ['updated_at' => now()]);
        } else {
            DB::table($table)->insert(['id' => 1] + $data + ['updated_at' => now()]);
        }
    }

    private function extractYoutubeId(string $input): string
    {
        $input = trim($input);
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $input)) {
            return $input;
        }
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $input, $m)) {
            return $m[1];
        }

        return '';
    }
}
