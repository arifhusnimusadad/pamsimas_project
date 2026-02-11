<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\SambutanController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use App\Http\Controllers\Admin\VisiMisiController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\ProgramKeahlianController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\AdminPendaftaranController;
use App\Http\Controllers\Admin\PpdbPengaturanController;
use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KalenderController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Website\ProfilController;
use App\Http\Controllers\Website\FasilitasController as WebFasilitasController;
use App\Http\Controllers\Website\KontakController;
use App\Http\Controllers\Website\PpdbAuthController;
use App\Http\Controllers\Website\PpdbDashboardController;
use App\Http\Controllers\Website\ProgramKeahlianController as WebProgramKeahlianController;
use App\Http\Controllers\Website\PengumumanController as WebPengumumanController;
use Gregwar\Captcha\CaptchaBuilder;
use Illuminate\Support\Facades\Response;

// Route publik website
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita-dan-pengumuman', [WebsiteController::class, 'beritaPengumuman'])->name('website.berita');
Route::get('/berita/{slug}', [WebsiteController::class, 'detailBerita'])->name('website.berita.detail');
Route::get('/program-keahlian', [ProfilController::class, 'showProgramKeahlian'])->name('website.program-keahlian');
Route::get('/profil/{slug}', [ProfilController::class, 'show'])->name('profil.show');
Route::get('/fasilitas', [WebFasilitasController::class, 'index'])->name('website.fasilitas');
Route::get('/galeri', [ProfilController::class, 'galeri'])->name('website.galeri');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::get('/pengumuman', [WebPengumumanController::class, 'index'])->name('website.pengumuman.index');
Route::get('/ppdb', fn() => view('website.ppdb'))->name('ppdb');
Route::get('/profil/{slug}', [ProfilController::class, 'show'])->name('profil.show');

// PPDB Auth
Route::post('/ppdb/register', [PpdbAuthController::class, 'register'])->name('ppdb.register');
Route::post('/ppdb/login', [PpdbAuthController::class, 'login'])->name('ppdb.login');
Route::post('/ppdb/logout', [PpdbAuthController::class, 'logout'])->name('ppdb.logout');

// PPDB Dashboard
Route::middleware('auth:ppdb')
    ->prefix('ppdb')
    ->name('ppdb.')
    ->group(function () {
        Route::get('/dashboard', [PpdbDashboardController::class, 'index'])->name('dashboard');
        Route::get('/formulir', [PpdbDashboardController::class, 'formulir'])->name('formulir');
        Route::post('/formulir', [PpdbDashboardController::class, 'simpanFormulir'])->name('formulir.simpan');
        Route::post('/upload_berkas', [PpdbDashboardController::class, 'uploadBerkas'])->name('uploadBerkas');
        Route::get('/berkas/{id}/lihat', [PpdbDashboardController::class, 'lihatBerkas'])->name('berkas.download');
        Route::get('/kartu-ujian', [PpdbDashboardController::class, 'unduhKartuUjian'])->name('unduhKartuUjian');
        Route::post('/edit-foto', [PpdbDashboardController::class, 'editFoto'])->name('editFotoProfil');
    });

Route::get('/captcha', function () {
    $builder = new CaptchaBuilder();

    // Set background putih
    $builder->setBackgroundColor(255, 255, 255);

    // Garis belakang (tidak terlalu banyak)
    $builder->setMaxBehindLines(0);

    // Titik-titik noise depan
    $builder->setMaxFrontLines(40);

    // Build captcha dengan ukuran pas
    $builder->build(120, 50, null);

    // Simpan nilai captcha ke sesi
    session(['captcha' => $builder->getPhrase()]);

    // Return image
    return response($builder->output())->header('Content-Type', 'image/jpeg');
});

// Admin Login
// Tampilkan form login admin
Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('login.submit');
Route::post('/admin/logout', [LoginController::class, 'adminLogout'])->name('admin.logout');

// Redirect default Laravel login ke admin login
Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');

Route::middleware('auth')->group(function () {
    Route::get('admin/beranda', [BerandaController::class, 'index'])->name('admin.beranda');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    // Testimoni & Slider
    Route::post('/admin/testimoni', [BerandaController::class, 'storeTestimoni'])->name('admin.testimoni.store');
    Route::put('/admin/testimoni/{id}', [BerandaController::class, 'updateTestimoni'])->name('admin.testimoni.update');
    Route::delete('/admin/testimoni/{id}', [BerandaController::class, 'destroyTestimoni'])->name('admin.testimoni.destroy');
    Route::post('/admin/slider', [BerandaController::class, 'storeSlider'])->name('admin.slider.store');
    Route::put('/admin/slider/{id}', [BerandaController::class, 'updateSlider'])->name('admin.slider.update');
    Route::delete('/admin/slider/{id}', [BerandaController::class, 'destroySlider'])->name('admin.slider.destroy');

    // Sambutan & Profil Sekolah
    Route::get('/admin/sambutan', [SambutanController::class, 'index'])->name('admin.sambutan.index');
    Route::post('/admin/sambutan/update', [SambutanController::class, 'update'])->name('admin.sambutan.update');
    Route::get('/admin/profil-sekolah', [ProfilSekolahController::class, 'index'])->name('admin.profilsekolah.index');
    Route::post('/admin/profil-sekolah/update', [ProfilSekolahController::class, 'update'])->name('admin.profilsekolah.update');

    // Visi Misi
    Route::get('/admin/visimisi', [VisiMisiController::class, 'index'])->name('admin.visimisi.index');
    Route::post('/admin/visimisi/visi', [VisiMisiController::class, 'storeVisi'])->name('admin.visimisi.visi.store');
    Route::post('/admin/visimisi/misi', [VisiMisiController::class, 'storeMisi'])->name('admin.visimisi.misi.store');
    Route::delete('/admin/visimisi/visi/{id}', [VisiMisiController::class, 'destroyVisi'])->name('admin.visimisi.visi.destroy');
    Route::delete('/admin/visimisi/misi/{id}', [VisiMisiController::class, 'destroyMisi'])->name('admin.visimisi.misi.destroy');
    Route::put('/admin/visimisi/header', [VisiMisiController::class, 'updateHeader'])->name('admin.visimisi.header.update');

    // Fasilitas
    Route::get('/admin/fasilitas', [FasilitasController::class, 'index'])->name('admin.fasilitas.index');
    Route::post('/admin/fasilitas/store', [FasilitasController::class, 'store'])->name('admin.fasilitas.store');
    Route::post('/admin/fasilitas/item', [FasilitasController::class, 'storeItem'])->name('admin.fasilitas.item.store');
    Route::post('/admin/fasilitas/item/update/{id}', [FasilitasController::class, 'updateItem'])->name('admin.fasilitas.item.update');
    Route::delete('/admin/fasilitas/item/{id}', [FasilitasController::class, 'destroyItem'])->name('admin.fasilitas.item.destroy');
    Route::post('/admin/fasilitas/update', [FasilitasController::class, 'update'])->name('admin.fasilitas.update');

    // Program Keahlian
    Route::get('/admin/program-keahlian', [ProgramKeahlianController::class, 'index'])->name('admin.programkeahlian.index');
    Route::post('/admin/program-keahlian/header', [ProgramKeahlianController::class, 'storeHeader'])->name('admin.programkeahlian.header.update');
    Route::post('/admin/program-keahlian/store', [ProgramKeahlianController::class, 'store'])->name('admin.programkeahlian.store');
    Route::get('/admin/program-keahlian/{id}/edit', [ProgramKeahlianController::class, 'edit'])->name('admin.programkeahlian.edit');
    Route::put('/admin/program-keahlian/{id}', [ProgramKeahlianController::class, 'update'])->name('admin.programkeahlian.update');
    Route::delete('/admin/program-keahlian/{id}', [ProgramKeahlianController::class, 'destroy'])->name('admin.programkeahlian.destroy');

    // Galeri
    Route::get('/admin/galeri', [GaleriController::class, 'index'])->name('admin.galeri.index');
    Route::post('/admin/galeri/header', [GaleriController::class, 'updateHeader'])->name('admin.galeri.header.update');
    Route::post('/admin/galeri/store', [GaleriController::class, 'store'])->name('admin.galeri.store');
    Route::delete('/admin/galeri/{id}', [GaleriController::class, 'destroy'])->name('admin.galeri.destroy');
    Route::post('/admin/galeri/update', [GaleriController::class, 'update'])->name('galeri.update');

    // Kontak
    Route::get('/admin/kontak', [\App\Http\Controllers\Admin\KontakController::class, 'index'])->name('admin.kontak');
    Route::post('/admin/kontak/update', [\App\Http\Controllers\Admin\KontakController::class, 'update'])->name('admin.kontak.update');

    // Pengumuman
    Route::get('/admin/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/admin/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::get('/admin/pengumuman/edit/{tipe}/{id}', [PengumumanController::class, 'edit'])->name('pengumuman.edit');
    Route::put('/admin/pengumuman/konten/update/{tipe}/{id}', [PengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('/admin/pengumuman/konten/delete/{tipe}/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

    // Pendaftaran
    Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])->name('admin.pendaftaran');
    Route::post('/verifikasi/{id}', [AdminPendaftaranController::class, 'verifikasi'])->name('admin.verifikasi');
    Route::get('/pendaftaran/{id}', [AdminPendaftaranController::class, 'show'])->name('admin.pendaftaran.detail');

    // Atur Jadwal
    Route::get('/admin/atur-jadwal', [PpdbPengaturanController::class, 'edit'])->name('admin.jadwal.edit');
    Route::put('/admin/atur-jadwal', [PpdbPengaturanController::class, 'update'])->name('admin.jadwal.update');
});
