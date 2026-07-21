<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PendaftaranController;

// ==========================================
// RUTE PENGUNJUNG & PENDAFTARAN
// Menggunakan: PendaftaranController
// ==========================================
Route::get('/', [PendaftaranController::class, 'homepage']);
Route::get('/halaman_ppdb', [PendaftaranController::class, 'index']);
Route::get('/homepage', [PendaftaranController::class, 'homepage']);
Route::get('/cek_kelulusan', [PendaftaranController::class, 'halamanCek']);
Route::post('/cek_kelulusan', [PendaftaranController::class, 'prosesCek']);

// ==========================================
// RUTE AUTENTIKASI (LOGIN & REGISTER)
// Menggunakan: AuthController
// ==========================================
Route::get('/login_ppdb', [AuthController::class, 'login'])->name('login');
Route::post('/login_ppdb', [AuthController::class, 'prosesLogin'])->name('proses-login');
Route::get('/lupa_password', [AuthController::class, 'lupaPassword']);
Route::post('/proses-lupa-password', [AuthController::class, 'prosesLupaPassword']);
Route::get('/register', [AuthController::class, 'register']);
Route::post('/proses-register', [AuthController::class, 'prosesRegister']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// RUTE JALUR UMUM
// Menggunakan: PendaftaranController
// ==========================================
Route::get('/data-orang-tua', [PendaftaranController::class, 'dataOrangTua']);
Route::post('/proses-data-orang-tua', [PendaftaranController::class, 'prosesDataOrangTua']);

// ==========================================
// RUTE JALUR NILAI
// Menggunakan: PendaftaranController
// ==========================================
Route::get('/datasiswa_nilai', [PendaftaranController::class, 'dataSiswaNilai']);
Route::post('/prosesdatasiswa_nilai', [PendaftaranController::class, 'prosesDataSiswaNilai'])->name('prosesdatasiswa_nilai');

Route::get('/dataorangtua_nilai', [PendaftaranController::class, 'dataOrangTuaNilai']);
Route::post('/proses-dataorangtua-nilai', [PendaftaranController::class, 'prosesDataOrangTuaNilai'])->name('prosesdataorangtua_nilai');

Route::get('/sekolahasal_nilai', [PendaftaranController::class, 'sekolahAsalNilai']);
Route::post('/proses-sekolahasal-nilai', [PendaftaranController::class, 'prosesSekolahAsalNilai'])->name('prosessekolahasal_nilai');

Route::get('/jurusan_nilai', [PendaftaranController::class, 'pilihanJurusan']);
Route::post('/proses-pilihan-jurusan', [PendaftaranController::class, 'prosesPilihanJurusan'])->name('proses-jurusan');

Route::get('/finish_nilai', [PendaftaranController::class, 'finishNilai']);
Route::post('/proses-finish-nilai', [PendaftaranController::class, 'prosesFinishNilai'])->name('proses-finish-nilai');

// ==========================================
// RUTE JALUR PRESTASI
// Menggunakan: PendaftaranController
// ==========================================
Route::get('/datasiswa_prestasi', [PendaftaranController::class, 'dataSiswaPrestasi']);
Route::post('/proses-datasiswa-prestasi', [PendaftaranController::class, 'prosesDataSiswaPrestasi'])->name('proses-datasiswa-prestasi');

Route::get('/dataorangtua_prestasi', [PendaftaranController::class, 'dataOrangTuaPrestasi']);
Route::post('/proses-dataorangtua-prestasi', [PendaftaranController::class, 'prosesDataOrangTuaPrestasi'])->name('prosesdataorangtua_prestasi');

Route::get('/sekolahasal_prestasi', [PendaftaranController::class, 'sekolahAsalPrestasi']);
Route::post('/proses-sekolahasal-prestasi', [PendaftaranController::class, 'prosesSekolahAsalPrestasi'])->name('proses-sekolahasal-prestasi');

Route::get('/jurusan_prestasi', [PendaftaranController::class, 'jurusanPrestasi']);
Route::post('/proses-jurusan-prestasi', [PendaftaranController::class, 'prosesJurusanPrestasi'])->name('proses-jurusan-prestasi');

Route::get('/finish_prestasi', [PendaftaranController::class, 'finishPrestasi']);
Route::post('/proses-finish-prestasi', [PendaftaranController::class, 'prosesFinishPrestasi'])->name('proses-finish-prestasi');

// ==========================================
// RUTE HALAMAN ADMIN
// Menggunakan: AdminController
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/pendaftar', [AdminController::class, 'adminPendaftar'])->name('admin.pendaftar'); // RUTE BARU DITAMBAHKAN
    Route::get('/sekolah', [AdminController::class, 'adminSekolah'])->name('admin.sekolah');
    Route::get('/jurusan', [AdminController::class, 'adminJurusan'])->name('admin.jurusan');
    Route::get('/rekap', [AdminController::class, 'adminRekap'])->name('admin.rekap');
    Route::get('/pengaturan', [AdminController::class, 'adminPengaturan'])->name('admin.pengaturan');
    Route::get('/export/print', [AdminController::class, 'adminExportPrint'])->name('admin.export.print');
    Route::get('/export/excel', [AdminController::class, 'adminExportExcel'])->name('admin.export.excel');

    Route::post('/sekolah/{id}/update', [AdminController::class, 'adminUpdateSekolah'])->name('admin.sekolah.update');
    Route::post('/jurusan/{id}/update', [AdminController::class, 'adminUpdateJurusan'])->name('admin.jurusan.update');
    Route::post('/user/{id}/update', [AdminController::class, 'adminUpdateUser'])->name('admin.user.update');
    Route::post('/pendaftar/{id}/status', [AdminController::class, 'adminUpdateStatus'])->name('admin.pendaftar.status');
    Route::delete('/pendaftar/{id}', [AdminController::class, 'adminDeletePendaftar'])->name('admin.pendaftar.delete');
});