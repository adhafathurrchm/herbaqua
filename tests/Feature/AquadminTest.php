<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AquadminTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $dnaDir = public_path('uploads/herbaquatic/dna');
        if (is_dir($dnaDir)) {
            foreach (glob($dnaDir . '/*') ?: [] as $file) {
                if (is_file($file) && basename($file) !== '.gitkeep') {
                    @unlink($file);
                }
            }
        }
        parent::tearDown();
    }

    private function seedAdmin(string $user = 'admin', string $plainPassword = 'Password123!', bool $legacyMd5 = false): void
    {
        DB::table('login')->insert([
            'user' => $user,
            'password' => $legacyMd5 ? md5($plainPassword) : Hash::make($plainPassword),
        ]);
    }

    private function actingAsAdmin(string $user = 'admin'): self
    {
        if (!DB::table('login')->where('user', $user)->exists()) {
            $this->seedAdmin($user);
        }

        return $this->withSession(['aquadmin_user' => $user]);
    }

    private function fakePng(string $name = 'plant.png'): UploadedFile
    {
        $tmp = tempnam(sys_get_temp_dir(), 'aqimg_');
        $img = imagecreatetruecolor(20, 20);
        imagepng($img, $tmp);
        imagedestroy($img);

        return new UploadedFile($tmp, $name, 'image/png', null, true);
    }

    private function fakePdf(string $name = 'compound.pdf'): UploadedFile
    {
        $tmp = tempnam(sys_get_temp_dir(), 'aqpdf_');
        file_put_contents($tmp, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");

        return new UploadedFile($tmp, $name, 'application/pdf', null, true);
    }

    public function test_unauthenticated_requests_are_redirected_to_login(): void
    {
        $this->get('/aquadmin')->assertRedirect(route('aquadmin.login'));
        $this->get('/aquadmin/tanaman/kalimantan')->assertRedirect(route('aquadmin.login'));
        $this->get('/aquadmin/akun')->assertRedirect(route('aquadmin.login'));
        $this->post('/aquadmin/region-visibility', ['regions' => ['sulawesi' => '1']])->assertRedirect(route('aquadmin.login'));
        $this->post('/aquadmin/cetak-qr/print', ['region' => 'kalimantan', 'ids' => [1]])->assertRedirect(route('aquadmin.login'));
        $this->delete('/aquadmin/berita/1')->assertRedirect(route('aquadmin.login'));
    }

    public function test_security_headers_are_present_on_login_and_dashboard(): void
    {
        $loginRes = $this->get('/aquadmin/login');
        $loginRes->assertOk();
        $loginRes->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $loginRes->assertHeader('X-Content-Type-Options', 'nosniff');
        $loginRes->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $dashRes = $this->actingAsAdmin()->get('/aquadmin');
        $dashRes->assertOk();
        $dashRes->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $dashRes->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_sql_injection_login_payload_is_rejected(): void
    {
        $this->seedAdmin('admin', 'SecretPass123!');

        $response = $this->post('/aquadmin/login', [
            'user' => "' OR '1'='1",
            'password' => "' OR '1'='1",
        ]);

        $response->assertSessionHasErrors('user');
        $this->assertNull(session('aquadmin_user'));
    }

    public function test_legacy_md5_login_upgrades_to_bcrypt(): void
    {
        $this->seedAdmin('legacyadmin', 'OldPass99!', true);

        $before = DB::table('login')->where('user', 'legacyadmin')->value('password');
        $this->assertSame(32, strlen($before));

        $response = $this->post('/aquadmin/login', [
            'user' => 'legacyadmin',
            'password' => 'OldPass99!',
        ]);

        $response->assertRedirect(route('aquadmin.dashboard'));
        $this->assertSame('legacyadmin', session('aquadmin_user'));

        $after = DB::table('login')->where('user', 'legacyadmin')->value('password');
        $this->assertStringStartsWith('$2y$', $after);
        $this->assertTrue(Hash::check('OldPass99!', $after));
    }

    public function test_login_rate_limiting_blocks_after_five_failures(): void
    {
        $this->seedAdmin('ratelimituser', 'ValidPass123!');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/aquadmin/login', [
                'user' => 'ratelimituser',
                'password' => 'WrongPassword!',
            ])->assertSessionHasErrors('user');
        }

        $sixth = $this->post('/aquadmin/login', [
            'user' => 'ratelimituser',
            'password' => 'ValidPass123!',
        ]);

        $sixth->assertStatus(429);
    }

    public function test_php_file_uploads_are_rejected_across_endpoints(): void
    {
        $this->actingAsAdmin();

        $phpShell = UploadedFile::fake()->createWithContent('shell.php', '<?php system($_GET["c"]); ?>');

        // Image upload endpoint (Berita)
        $this->post('/aquadmin/berita', [
            'judul' => 'Test Berita',
            'tanggal' => '2026-12-18',
            'isi' => '<p>Konten</p>',
            'foto' => $phpShell,
        ])->assertSessionHasErrors('foto');

        // PDF upload endpoint (Senyawa)
        $this->post('/aquadmin/senyawa', [
            'nama_tanaman' => 'Bucephalandra',
            'senyawa' => $phpShell,
        ])->assertSessionHasErrors('senyawa');

        // DNA upload endpoint (Kalimantan)
        $this->post('/aquadmin/tanaman/kalimantan', [
            'nama_daun' => 'Daun Test',
            'id_spesies' => 0,
            'id_ujungdaun' => 0,
            'id_tepidaun' => 0,
            'id_permukaan' => 0,
            'id_dudukan' => 0,
            'id_pangkal' => 0,
            'id_bentuk' => 0,
            'id_tulang' => 0,
            'dna_file' => UploadedFile::fake()->createWithContent('evil.txt', '<?php phpinfo(); ?>'),
        ])->assertSessionHasErrors('dna_file');
    }

    public function test_html_sanitizer_strips_scripts_and_event_handlers_in_berita_and_blog(): void
    {
        $this->actingAsAdmin();

        $dirty = '<p>Teks aman</p><script>alert(1)</script><img src="https://example.com/a.jpg" onerror="alert(2)">';

        $this->post('/aquadmin/berita', [
            'judul' => 'Berita <b>Bersih</b>',
            'tanggal' => '2026-12-18',
            'isi' => $dirty,
        ])->assertRedirect(route('aquadmin.berita.index'));

        $berita = DB::table('artikel')->first();
        $this->assertNotNull($berita);
        $this->assertSame('Berita Bersih', $berita->judul);
        $this->assertStringContainsString('<p>Teks aman</p>', $berita->isi);
        $this->assertStringNotContainsString('<script', $berita->isi);
        $this->assertStringNotContainsString('onerror', $berita->isi);

        $this->post('/aquadmin/blog', [
            'judul' => 'Blog Aman',
            'kategori' => 'Ekspedisi',
            'penulis' => 'Peneliti',
            'tanggal' => '2026-12-18',
            'isi' => $dirty,
        ])->assertRedirect(route('aquadmin.blog.index'));

        $blog = DB::table('blog')->orderByDesc('id_blog')->first();
        $this->assertStringContainsString('<p>Teks aman</p>', $blog->isi);
        $this->assertStringNotContainsString('<script', $blog->isi);
        $this->assertStringNotContainsString('onerror', $blog->isi);
    }

    public function test_account_crud_blocks_self_and_last_admin_delete_and_hides_hashes(): void
    {
        $this->actingAsAdmin('admin1');

        // Cannot delete last admin (self)
        $this->delete('/aquadmin/akun/admin1')->assertSessionHasErrors('user');
        $this->assertTrue(DB::table('login')->where('user', 'admin1')->exists());

        // Create second admin
        $this->post('/aquadmin/akun', [
            'user' => 'admin2',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ])->assertRedirect(route('aquadmin.accounts.index'));

        $hash2 = DB::table('login')->where('user', 'admin2')->value('password');
        $this->assertStringStartsWith('$2y$', $hash2);

        // Index never leaks password hash
        $res = $this->get('/aquadmin/akun');
        $res->assertOk();
        $res->assertDontSee($hash2);

        // Update password
        $this->put('/aquadmin/akun/admin2/password', [
            'password' => 'NewStrongPass99!',
            'password_confirmation' => 'NewStrongPass99!',
        ])->assertRedirect(route('aquadmin.accounts.index'));

        $newHash2 = DB::table('login')->where('user', 'admin2')->value('password');
        $this->assertTrue(Hash::check('NewStrongPass99!', $newHash2));

        // Delete admin2 succeeds
        $this->delete('/aquadmin/akun/admin2')->assertRedirect(route('aquadmin.accounts.index'));
        $this->assertFalse(DB::table('login')->where('user', 'admin2')->exists());
    }

    public function test_cms_and_region_visibility_crud(): void
    {
        $this->actingAsAdmin();

        $this->post('/aquadmin/region-visibility', [
            'regions' => [
                'kalimantan' => '1',
                'sulawesi' => '1',
                'dunia' => '0',
                'gulma' => '1',
            ],
        ])->assertRedirect(route('aquadmin.dashboard'));

        $this->assertSame(1, (int) DB::table('region_visibility')->where('region_key', 'sulawesi')->value('is_visible'));
        $this->assertSame(0, (int) DB::table('region_visibility')->where('region_key', 'dunia')->value('is_visible'));

        // Beranda + Slide
        $this->put('/aquadmin/beranda', [
            'badge_text' => 'BADGE BARU',
            'hero_title' => 'Judul Baru',
            'hero_lead' => 'Lead baru',
            'btn1_text' => 'Tombol 1',
            'btn1_url' => '#jelajahi',
            'btn2_text' => 'Tombol 2',
            'btn2_url' => '#galeri',
        ])->assertRedirect(route('aquadmin.cms.beranda'));

        $this->post('/aquadmin/hero-slides', [
            'nomor_urut' => 4,
            'tag' => 'TEST TAG',
            'judul' => 'Slide Test',
            'deskripsi' => 'Desc Test',
            'gambar' => $this->fakePng('slide.png'),
        ])->assertRedirect(route('aquadmin.cms.beranda'));

        $slide = DB::table('hero_slides')->where('judul', 'Slide Test')->first();
        $this->assertNotNull($slide);
        $this->createdFiles[] = public_path('images/' . $slide->gambar);
        $this->assertFileExists(public_path('images/' . $slide->gambar));

        $this->delete('/aquadmin/hero-slides/' . $slide->id_slide)->assertRedirect(route('aquadmin.cms.beranda'));
        $this->assertFileDoesNotExist(public_path('images/' . $slide->gambar));

        // Visi Misi
        $this->put('/aquadmin/visi-misi', [
            'label_fondasi' => 'FONDASI',
            'judul_utama' => 'Visi Misi Updated',
            'subjudul' => 'Sub',
            'card1_judul' => 'Visi',
            'card1_isi' => 'Isi Visi',
            'card1_badge' => 'Badge 1',
            'card2_judul' => 'Tujuan',
            'card2_isi' => 'Isi Tujuan',
            'card2_badge' => 'Badge 2',
        ])->assertRedirect(route('aquadmin.cms.visi-misi'));

        // Tentang & About
        $this->put('/aquadmin/tentang', [
            'badge_text' => '2019',
            'judul' => 'Tentang Updated',
            'ringkasan' => 'Ringkasan',
            'konten' => 'Konten',
            'katalog_judul' => 'Katalog',
            'katalog_subjudul' => 'Sub',
            'region1_nama' => 'KALIMANTAN',
            'region1_spesies' => 'Bucephalandra',
            'region2_nama' => 'SULAWESI',
            'region2_spesies' => 'Ottelia',
            'region3_nama' => 'DUNIA',
            'region3_spesies' => 'Cryptocoryne',
            'region4_nama' => 'GULMA',
            'region4_spesies' => 'Gulma',
        ])->assertRedirect(route('aquadmin.cms.tentang'));

        $this->put('/aquadmin/about', [
            'judul_about' => 'About Legacy',
            'visi' => 'Visi Legacy',
            'misi' => 'Misi Legacy',
            'isi_about' => '<p>Isi</p><script>bad()</script>',
        ])->assertRedirect(route('aquadmin.cms.tentang'));

        // Member
        $this->post('/aquadmin/member', [
            'nomor_urut' => 1,
            'nama' => 'Dr. Botanist',
            'afiliasi' => 'BRIN',
            'keahlian' => 'Limnologi',
            'badge' => 'Peneliti',
            'badge_style' => 'forest',
            'col_span' => 1,
        ])->assertRedirect(route('aquadmin.cms.members'));

        $memberId = DB::table('member')->where('nama', 'Dr. Botanist')->value('id_member');
        $this->delete("/aquadmin/member/{$memberId}")->assertRedirect(route('aquadmin.cms.members'));
    }

    public function test_plants_master_galeri_and_qr_print_workflows(): void
    {
        $this->actingAsAdmin();

        // All 8 master types
        foreach (['spesies', 'ujungdaun', 'tepidaun', 'permukaan', 'dudukan', 'pangkal', 'bentuk', 'tulang'] as $type) {
            $this->post("/aquadmin/master/{$type}", ['value' => "Master {$type}"])
                ->assertRedirect(route('aquadmin.master.index', $type));
        }

        // Kalimantan + image + DNA fasta
        $fasta = UploadedFile::fake()->createWithContent('seq.fasta', ">Bucephalandra_test\nACGTACGTACGT\n");
        $this->post('/aquadmin/tanaman/kalimantan', [
            'nama_daun' => 'Bucephalandra Test',
            'id_spesies' => 1,
            'id_ujungdaun' => 1,
            'id_tepidaun' => 1,
            'id_permukaan' => 1,
            'id_dudukan' => 1,
            'id_pangkal' => 1,
            'id_bentuk' => 1,
            'id_tulang' => 1,
            'ukuran_panjang' => '4.5',
            'ukuran_lebar' => '1.2',
            'foto' => $this->fakePng('buce.png'),
            'dna_file' => $fasta,
        ])->assertRedirect(route('aquadmin.kalimantan.index'));

        $kRow = DB::table('data')->where('nama_daun', 'Bucephalandra Test')->first();
        $this->assertNotNull($kRow);
        $this->assertSame('ACGTACGTACGT', $kRow->dna);
        $this->assertSame('12', $kRow->panjang_dna);
        $this->createdFiles[] = public_path('uploads/herbaquatic/foto/' . $kRow->foto);

        // Sulawesi
        $this->post('/aquadmin/tanaman/sulawesi', [
            'no_kol' => 'SUL-01',
            'jenis' => 'Ottelia mesenterium',
            'suku' => 'Hydrocharitaceae',
        ])->assertRedirect(route('aquadmin.sulawesi.index'));

        // Dunia
        $this->post('/aquadmin/tanaman/dunia', [
            'commoname' => 'Anubias Nana',
            'kingdom' => 'Plantae',
            'ordo' => 'Alismatales',
            'family' => 'Araceae',
            'genus' => 'Anubias',
            'species' => 'barteri',
        ])->assertRedirect(route('aquadmin.dunia.index'));

        // Gulma
        $this->post('/aquadmin/tanaman/gulma', [
            'nama_gulma' => 'Eceng Gondok',
            'deskripsi' => '<p>Gulma air</p>',
            'foto' => $this->fakePng('gulma.png'),
            'attr_label' => ['Famili'],
            'attr_value' => ['Pontederiaceae'],
        ])->assertRedirect(route('aquadmin.gulma.index'));

        $gRow = DB::table('data_gulma')->where('nama_gulma', 'Eceng Gondok')->first();
        $this->createdFiles[] = public_path('uploads/herbaquatic/gulma/' . $gRow->foto);

        // Senyawa PDF
        $this->post('/aquadmin/senyawa', [
            'nama_tanaman' => 'Bucephalandra Test',
            'senyawa' => $this->fakePdf('buce.pdf'),
        ])->assertRedirect(route('aquadmin.senyawa.index'));

        $sRow = DB::table('data_senyawa')->first();
        $this->createdFiles[] = public_path('uploads/herbaquatic/senyawa/' . $sRow->senyawa);

        // Galeri YouTube
        $this->post('/aquadmin/galeri', [
            'judul' => 'Video Ekspedisi',
            'tipe' => 'youtube',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ])->assertRedirect(route('aquadmin.galeri.index'));

        $galeri = DB::table('galeri')->first();
        $this->assertSame('dQw4w9WgXcQ', $galeri->url);

        // QR Print
        $qrRes = $this->post('/aquadmin/cetak-qr/print', [
            'region' => 'kalimantan',
            'ids' => [$kRow->id],
        ]);
        $qrRes->assertOk();
        $qrRes->assertSee('Bucephalandra Test');
        $qrRes->assertSee('data-qr-url=', false);

        // Clean up uploaded files via destroy endpoints
        $this->delete('/aquadmin/tanaman/kalimantan/' . $kRow->id)->assertRedirect();
        $this->delete('/aquadmin/tanaman/gulma/' . $gRow->id_gulma)->assertRedirect();
        $this->delete('/aquadmin/senyawa/' . $sRow->id_senyawa)->assertRedirect();

        // Public pages still render cleanly
        $this->get('/')->assertOk();
        $this->get('/database')->assertOk();
        $this->get('/blog')->assertOk();
    }
}
