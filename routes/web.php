<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPengingatController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ProfilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminTagihanController;
use App\Http\Controllers\AdminVerifikasiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\PetugasMeteranController;
use App\Http\Controllers\PetugasKeluhanController;
use App\Http\Controllers\PetugasPemutusanController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PelangganTagihanController;
use App\Http\Controllers\PelangganHomeController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\LaporanBulananController;
use App\Http\Controllers\PemutusanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Middleware\RoleMiddleware;


// Login Routes
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== ADMIN =====================
Route::middleware(['auth:web', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/tagihan', [AdminTagihanController::class, 'index'])->name('admin.tagihan.index');
    Route::get('/admin/tagihan/{id}', [AdminTagihanController::class, 'show'])->name('admin.tagihan.show');

    Route::get('/admin/manajemen-user', [UserController::class, 'index'])->name('admin.user.index');
    Route::post('/admin/manajemen-user', [UserController::class, 'store'])->name('admin.user.store');
    Route::put('/admin/manajemen-user/{id}', [UserController::class, 'update'])->name('admin.user.update');
    Route::put('/admin/manajemen-user/{id}/reset-password', [UserController::class, 'resetPassword'])->name('admin.user.resetPassword');
    Route::delete('/admin/manajemen-user/{id}', [UserController::class, 'destroy'])->name('admin.user.destroy');

    Route::get('/admin/verifikasi-pembayaran', [AdminVerifikasiController::class, 'index'])->name('admin.verifikasi.index');
    Route::get('/admin/verifikasi-pembayaran/{id}', [AdminVerifikasiController::class, 'show'])->name('admin.verifikasi.show');
    Route::post('/admin/verifikasi-pembayaran/{id}', [AdminVerifikasiController::class, 'verifikasi'])->name('admin.verifikasi.update');

    Route::get('/admin/pelanggan', [PelangganController::class, 'index'])->name('admin.pelanggan.index');
    Route::put('/pelanggan/{id}/status', [PelangganController::class, 'updateStatus'])->name('admin.pelanggan.updateStatus');

    Route::get('/tarif', [TarifController::class, 'index'])->name('admin.tarif.index');
    Route::post('/tarif', [TarifController::class, 'store'])->name('admin.tarif.store');
    Route::put('/tarif/{id}', [TarifController::class, 'update'])->name('admin.tarif.update');
    Route::delete('/tarif/{id}', [TarifController::class, 'destroy'])->name('admin.tarif.destroy');
    Route::post('/admin/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('admin/profil', [\App\Http\Controllers\Admin\ProfilController::class, 'edit'])->name('admin.profil');

    Route::get('/admin/keluhan', [App\Http\Controllers\Admin\KeluhanController::class, 'index'])->name('admin.keluhan');
    Route::get('/admin/keluhan/{id}/edit', [App\Http\Controllers\Admin\KeluhanController::class, 'edit'])->name('admin.keluhan.edit');
    Route::put('/admin/keluhan/{id}', [App\Http\Controllers\Admin\KeluhanController::class, 'update'])->name('admin.keluhan.update');
    Route::delete('/admin/keluhan/{id}', [App\Http\Controllers\Admin\KeluhanController::class, 'destroy'])->name('admin.keluhan.destroy');

    Route::get('/admin/pemutusan', [App\Http\Controllers\Admin\PemutusanController::class, 'index'])->name('admin.pemutusan');
    Route::get('/admin/pemutusan/{id}/edit', [App\Http\Controllers\Admin\PemutusanController::class, 'edit'])->name('admin.pemutusan.edit');
    Route::put('/admin/pemutusan/{id}', [App\Http\Controllers\Admin\PemutusanController::class, 'update'])->name('admin.pemutusan.update');
    Route::delete('/admin/pemutusan/{id}', [App\Http\Controllers\Admin\PemutusanController::class, 'destroy'])->name('admin.pemutusan.destroy');

    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/laporan/export-bulanan', [LaporanController::class, 'exportBulanan'])->name('admin.laporan.export.bulanan');
    Route::get('/admin/laporan/export/tahunan', [LaporanController::class, 'exportTahunan'])->name('admin.laporan.export.tahunan');
    Route::get('/admin/pengingat', [AdminPengingatController::class, 'index'])->name('admin.pengingat');
});

// ===================== PETUGAS =====================
Route::middleware(['auth:petugas', RoleMiddleware::class . ':petugas'])->group(function () {
    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');
    Route::get('/petugas/meteran', [PetugasMeteranController::class, 'index'])->name('petugas.meteran.index');
    Route::post('/petugas/meteran/store', [PetugasMeteranController::class, 'store'])->name('petugas.meteran.store');
    Route::get('/meteran/riwayat/{pelanggan_id}', [PetugasMeteranController::class, 'riwayatMeter'])->name('meteran.riwayat');
    Route::put('/petugas/meteran/{id}', [PetugasMeteranController::class, 'update']);
    Route::post('/update/{id}', [PetugasMeteranController::class, 'update'])->name('meteran.update');

    Route::get('/tagihan', [TagihanController::class, 'index'])->name('petugas.tagihan.index');
    Route::get('/tagihan/{id}', [TagihanController::class, 'show'])->name('petugas.tagihan.show');
    Route::get('/petugas/tagihan/{id}/konfirmasi', [TagihanController::class, 'konfirmasiPembayaran'])->name('petugas.tagihan.konfirmasi');
    Route::get('/petugas/tagihan/{id}/bayar-cash', [TagihanController::class, 'bayarCashForm'])->name('petugas.tagihan.bayar_cash');
    Route::post('/petugas/tagihan/{id}/bayar-cash', [TagihanController::class, 'prosesBayarCash'])->name('petugas.tagihan.proses_bayar_cash');

    Route::get('/petugas/riwayat/{id}/pdf', [PetugasMeteranController::class, 'exportPDF'])->name('petugas.riwayat.pdf');


    Route::get('/petugaskeluhan', [PetugasKeluhanController::class, 'index'])->name('petugas.keluhan.index');
    Route::put('/petugaskeluhan/{id}', [PetugasKeluhanController::class, 'update'])->name('petugas.keluhan.update');

    Route::get('/petugas/lainnya', fn() => view('petugas.petugas_lainnya'))->name('petugas.lainnya');

    Route::get('/petugas/pemutusan', [PetugasPemutusanController::class, 'index'])->name('petugas.pemutusan.index');
    Route::post('/petugas/pemutusan', [PetugasPemutusanController::class, 'store'])->name('petugas.pemutusan.store');
    Route::put('/petugas/pemutusan/{id}', [PetugasPemutusanController::class, 'update'])->name('petugas.pemutusan.update');
    Route::delete('/petugas/pemutusan/{id}', [PetugasPemutusanController::class, 'destroy'])->name('petugas.pemutusan.destroy');
    Route::get('/petugas/laporan', [LaporanBulananController::class, 'index'])->name('petugas.laporan');
    Route::get('/petugas/laporan/export', [LaporanBulananController::class, 'export'])->name('petugas.laporan.export');
    Route::put('/petugas/update-profile', [PetugasController::class, 'updateProfile'])->name('petugas.updateProfile');
    Route::put('/petugas/update-password', [PetugasController::class, 'updatePassword'])->name('petugas.updatePassword');
});

// ===================== PELANGGAN =====================
Route::middleware(['auth:pelanggan', RoleMiddleware::class . ':pelanggan'])->group(function () {
    Route::get('/home', [PelangganHomeController::class, 'index'])->name('pelanggan.home');

    Route::get('/pelanggan/tagihan', [PelangganTagihanController::class, 'index'])->name('pelanggan.tagihan.index');
    Route::get('/pelanggan/tagihan/{id}', [PelangganTagihanController::class, 'show'])->name('pelanggan.tagihan.show');
    Route::post('/pelanggan/tagihan/{id}/bayar', [PelangganTagihanController::class, 'bayar'])->name('pelanggan.tagihan.bayar');
    Route::get('/riwayat', [PelangganTagihanController::class, 'riwayat'])->name('pelanggan.tagihan.riwayat');
    Route::get('/verifikasi', [PelangganTagihanController::class, 'verifikasi'])->name('pelanggan.tagihan.verifikasi');

    Route::get('/keluhan', [KeluhanController::class, 'index'])->name('keluhan.index');
    Route::post('/keluhan', [KeluhanController::class, 'store'])->name('keluhan.store');

    Route::get('/pelanggan/lainnya', fn() => view('pelanggan.lainnya'))->name('pelanggan.lainnya');

    Route::get('/pelanggan/permintaan-pemutusan', [PemutusanController::class, 'index'])->name('pemutusan.index');
    Route::post('/pelanggan/permintaan-pemutusan', [PemutusanController::class, 'store'])->name('pemutusan.store');
    Route::put('/pelanggan/update-profil', [PelangganHomeController::class, 'updateProfil'])->name('pelanggan.updateProfil');
    Route::put('/pelanggan/update-password', [PelangganHomeController::class, 'updatePassword'])->name('pelanggan.updatePassword');
    Route::get('/faq', function () {
        return view('pelanggan.faq');
    })->name('pelanggan.faq');
    Route::get('/pelanggan/pemakaian/detail', [PelangganHomeController::class, 'riwayatPemakaian'])->name('pelanggan.pemakaian.detail');
    Route::get('/pelanggan/unduhriwayat/pdf/{tahun}', [PelangganTagihanController::class, 'exportpembayaranPDF'])->name('pelanggan.unduhriwayat.pdf');
    Route::get('/pelanggan/riwayat/pdf/{id}', [PelangganTagihanController::class, 'downloadSinglePDF'])->name('pelanggan.riwayat.downloadpdf');
});
