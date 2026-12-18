<?php

use App\Http\Controllers\Aquadmin\AccountController;
use App\Http\Controllers\Aquadmin\AuthController;
use App\Http\Controllers\Aquadmin\CmsController;
use App\Http\Controllers\Aquadmin\ContentController;
use App\Http\Controllers\Aquadmin\DashboardController;
use App\Http\Controllers\Aquadmin\MasterDataController;
use App\Http\Controllers\Aquadmin\PlantController;
use App\Http\Controllers\Aquadmin\QrPrintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SpeciesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/database', [SpeciesController::class, 'index'])->name('species.index');
Route::get('/berita/{id}', [HomeController::class, 'showNews'])->name('news.show');
Route::get('/blog', [HomeController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{id}', [HomeController::class, 'showBlog'])->name('blog.show');

Route::prefix('aquadmin')->name('aquadmin.')->middleware('aquadmin.headers')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/login/index.php', fn () => redirect()->route('aquadmin.dashboard'));

    Route::middleware('aquadmin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/region-visibility', [DashboardController::class, 'updateRegionVisibility'])->name('region-visibility.update');

        // CMS: Beranda & Hero Slides
        Route::get('/beranda', [CmsController::class, 'beranda'])->name('cms.beranda');
        Route::put('/beranda', [CmsController::class, 'updateBeranda'])->name('cms.beranda.update');
        Route::post('/hero-slides', [CmsController::class, 'storeSlide'])->name('cms.slides.store');
        Route::put('/hero-slides/{id}', [CmsController::class, 'updateSlide'])->name('cms.slides.update');
        Route::delete('/hero-slides/{id}', [CmsController::class, 'destroySlide'])->name('cms.slides.destroy');

        // CMS: Visi & Misi
        Route::get('/visi-misi', [CmsController::class, 'visiMisi'])->name('cms.visi-misi');
        Route::put('/visi-misi', [CmsController::class, 'updateVisiMisi'])->name('cms.visi-misi.update');

        // CMS: Tentang & About
        Route::get('/tentang', [CmsController::class, 'tentang'])->name('cms.tentang');
        Route::put('/tentang', [CmsController::class, 'updateTentang'])->name('cms.tentang.update');
        Route::put('/about', [CmsController::class, 'updateAbout'])->name('cms.about.update');

        // CMS: Member / Dewan Pakar
        Route::get('/member', [CmsController::class, 'members'])->name('cms.members');
        Route::post('/member', [CmsController::class, 'storeMember'])->name('cms.members.store');
        Route::put('/member/{id}', [CmsController::class, 'updateMember'])->name('cms.members.update');
        Route::delete('/member/{id}', [CmsController::class, 'destroyMember'])->name('cms.members.destroy');

        // Plants: Kalimantan
        Route::get('/tanaman/kalimantan', [PlantController::class, 'kalimantanIndex'])->name('kalimantan.index');
        Route::get('/tanaman/kalimantan/create', [PlantController::class, 'kalimantanCreate'])->name('kalimantan.create');
        Route::post('/tanaman/kalimantan', [PlantController::class, 'kalimantanStore'])->name('kalimantan.store');
        Route::get('/tanaman/kalimantan/{id}/edit', [PlantController::class, 'kalimantanEdit'])->name('kalimantan.edit');
        Route::put('/tanaman/kalimantan/{id}', [PlantController::class, 'kalimantanUpdate'])->name('kalimantan.update');
        Route::delete('/tanaman/kalimantan/{id}', [PlantController::class, 'kalimantanDestroy'])->name('kalimantan.destroy');

        // Plants: Sulawesi
        Route::get('/tanaman/sulawesi', [PlantController::class, 'sulawesiIndex'])->name('sulawesi.index');
        Route::get('/tanaman/sulawesi/create', [PlantController::class, 'sulawesiCreate'])->name('sulawesi.create');
        Route::post('/tanaman/sulawesi', [PlantController::class, 'sulawesiStore'])->name('sulawesi.store');
        Route::get('/tanaman/sulawesi/{id}/edit', [PlantController::class, 'sulawesiEdit'])->name('sulawesi.edit');
        Route::put('/tanaman/sulawesi/{id}', [PlantController::class, 'sulawesiUpdate'])->name('sulawesi.update');
        Route::delete('/tanaman/sulawesi/{id}', [PlantController::class, 'sulawesiDestroy'])->name('sulawesi.destroy');

        // Plants: Dunia
        Route::get('/tanaman/dunia', [PlantController::class, 'duniaIndex'])->name('dunia.index');
        Route::get('/tanaman/dunia/create', [PlantController::class, 'duniaCreate'])->name('dunia.create');
        Route::post('/tanaman/dunia', [PlantController::class, 'duniaStore'])->name('dunia.store');
        Route::get('/tanaman/dunia/{id}/edit', [PlantController::class, 'duniaEdit'])->name('dunia.edit');
        Route::put('/tanaman/dunia/{id}', [PlantController::class, 'duniaUpdate'])->name('dunia.update');
        Route::delete('/tanaman/dunia/{id}', [PlantController::class, 'duniaDestroy'])->name('dunia.destroy');

        // Plants: Gulma
        Route::get('/tanaman/gulma', [PlantController::class, 'gulmaIndex'])->name('gulma.index');
        Route::get('/tanaman/gulma/create', [PlantController::class, 'gulmaCreate'])->name('gulma.create');
        Route::post('/tanaman/gulma', [PlantController::class, 'gulmaStore'])->name('gulma.store');
        Route::get('/tanaman/gulma/{id}/edit', [PlantController::class, 'gulmaEdit'])->name('gulma.edit');
        Route::put('/tanaman/gulma/{id}', [PlantController::class, 'gulmaUpdate'])->name('gulma.update');
        Route::delete('/tanaman/gulma/{id}', [PlantController::class, 'gulmaDestroy'])->name('gulma.destroy');

        // Plants: Senyawa
        Route::get('/senyawa', [PlantController::class, 'senyawaIndex'])->name('senyawa.index');
        Route::get('/senyawa/create', [PlantController::class, 'senyawaCreate'])->name('senyawa.create');
        Route::post('/senyawa', [PlantController::class, 'senyawaStore'])->name('senyawa.store');
        Route::get('/senyawa/{id}/edit', [PlantController::class, 'senyawaEdit'])->name('senyawa.edit');
        Route::put('/senyawa/{id}', [PlantController::class, 'senyawaUpdate'])->name('senyawa.update');
        Route::delete('/senyawa/{id}', [PlantController::class, 'senyawaDestroy'])->name('senyawa.destroy');

        // Master Data (8 tables)
        Route::get('/master/{type}', [MasterDataController::class, 'index'])->name('master.index');
        Route::post('/master/{type}', [MasterDataController::class, 'store'])->name('master.store');
        Route::put('/master/{type}/{id}', [MasterDataController::class, 'update'])->name('master.update');
        Route::delete('/master/{type}/{id}', [MasterDataController::class, 'destroy'])->name('master.destroy');

        // Content: Berita
        Route::get('/berita', [ContentController::class, 'beritaIndex'])->name('berita.index');
        Route::put('/berita/settings', [ContentController::class, 'updateBeritaSettings'])->name('berita.settings');
        Route::get('/berita/create', [ContentController::class, 'beritaCreate'])->name('berita.create');
        Route::post('/berita', [ContentController::class, 'beritaStore'])->name('berita.store');
        Route::get('/berita/{id}/edit', [ContentController::class, 'beritaEdit'])->name('berita.edit');
        Route::put('/berita/{id}', [ContentController::class, 'beritaUpdate'])->name('berita.update');
        Route::delete('/berita/{id}', [ContentController::class, 'beritaDestroy'])->name('berita.destroy');

        // Content: Blog
        Route::get('/blog', [ContentController::class, 'blogIndex'])->name('blog.index');
        Route::put('/blog/settings', [ContentController::class, 'updateBlogSettings'])->name('blog.settings');
        Route::get('/blog/create', [ContentController::class, 'blogCreate'])->name('blog.create');
        Route::post('/blog', [ContentController::class, 'blogStore'])->name('blog.store');
        Route::get('/blog/{id}/edit', [ContentController::class, 'blogEdit'])->name('blog.edit');
        Route::put('/blog/{id}', [ContentController::class, 'blogUpdate'])->name('blog.update');
        Route::delete('/blog/{id}', [ContentController::class, 'blogDestroy'])->name('blog.destroy');

        // Content: Galeri
        Route::get('/galeri', [ContentController::class, 'galeriIndex'])->name('galeri.index');
        Route::put('/galeri/settings', [ContentController::class, 'updateGaleriSettings'])->name('galeri.settings');
        Route::get('/galeri/create', [ContentController::class, 'galeriCreate'])->name('galeri.create');
        Route::post('/galeri', [ContentController::class, 'galeriStore'])->name('galeri.store');
        Route::get('/galeri/{id}/edit', [ContentController::class, 'galeriEdit'])->name('galeri.edit');
        Route::put('/galeri/{id}', [ContentController::class, 'galeriUpdate'])->name('galeri.update');
        Route::delete('/galeri/{id}', [ContentController::class, 'galeriDestroy'])->name('galeri.destroy');

        // Cetak QR Code
        Route::get('/cetak-qr', [QrPrintController::class, 'index'])->name('qr.index');
        Route::post('/cetak-qr/print', [QrPrintController::class, 'print'])->name('qr.print');

        // Admin Accounts
        Route::get('/akun', [AccountController::class, 'index'])->name('accounts.index');
        Route::post('/akun', [AccountController::class, 'store'])->name('accounts.store');
        Route::put('/akun/{username}/password', [AccountController::class, 'updatePassword'])->name('accounts.password');
        Route::delete('/akun/{username}', [AccountController::class, 'destroy'])->name('accounts.destroy');
    });
});
