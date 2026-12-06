<?php

use App\Http\Controllers\AbsenController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\API\UsersController;
use App\Http\Controllers\authController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\DinasLuar;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\karyawanController;
use App\Http\Controllers\KasbonController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReimbursementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;









/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('users', [UsersController::class, 'index']);
Route::post('tambah-users', [UsersController::class, 'store']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// authentication
Route::post('/login', [authController::class, 'loginProsesMobile']);
Route::get('/all/announcement', [AnnouncementController::class, 'fetchAllAnnouncement']);

Route::middleware(['auth:sanctum'])->group(function () {
    // dashboard
    Route::get('/dashboard', [dashboardController::class, 'shiftKaryawanToday']);

    // authentication
    Route::post('/login/splash', [authController::class, 'loginWithToken']);

    // karyawan
    Route::post('/update/password', [karyawanController::class, 'editPassMyProfileProsesMobile']);

    // shift
    Route::get('/shift', [AbsenController::class, 'getTodayShift']);

    // presensi
    Route::post('/presensi/masuk/{id}', [AbsenController::class, 'absenMasukMobile']);
    Route::post('/presensi/pulang/{id}', [AbsenController::class, 'absenPulangMobile']);

    // cuti
    Route::get('/cuti', [CutiController::class, 'indexMobile']);
    Route::post('/cuti/tambah', [CutiController::class, 'tambahCutiMobile']);

    // notifications
    Route::get('/notifications', [NotificationController::class, 'notificationsMobile']);

    // announcement
    Route::get('/pengumuman/show/{id}', [AnnouncementController::class, 'announcementMobile']);

    // logout
    Route::post('/logout', [authController::class, 'logoutMobile']);

    // history absen
    Route::post('/absensi', [AbsenController::class, 'myAbsenMobile']);

    // history kunjungan
    Route::get('/kunjungan', [KunjunganController::class, 'fetchKunjunganMobile']);
    Route::post('/kunjungan/store', [KunjunganController::class, 'storeKunjunganMobile']);

    // reimbursement
    Route::get('/reimbursement', [ReimbursementController::class, 'fetchReimbursementMobile']);
    Route::get('/reimbursement/kategori', [ReimbursementController::class, 'fetchKategoriReimbursementMobile']);
    Route::post('/reimbursement/tambah', [ReimbursementController::class, 'storeReimbursementMobile']);

    // kasbon
    Route::get('/kasbon', [KasbonController::class, 'fetchKasbonMobile']);
    Route::post('/kasbon/tambah', [KasbonController::class, 'submitKasbonMobile']);

    // karyawan
    Route::get('/karyawan', [karyawanController::class, 'fetchKaryawanMobile']);

    // locations
    Route::get('/lokasi', [LokasiController::class, 'requestLocationMobile']);
    Route::post('/lokasi/tambah', [LokasiController::class, 'prosesTambahRequestLocationMobile']);

    // pengajuan presensi
    Route::get('/pengajuan', [AbsenController::class, 'pengajuanAbsensiMobile']);
    Route::get('/pengajuan', [AbsenController::class, 'pengajuanAbsensiMobile']);
    Route::post('/pengajuan/{id}', [AbsenController::class, 'updatePengajuanAbsensiMobile']);

    // lembur
    Route::get('/lembur', [LemburController::class, 'myLemburMobile']);
    Route::get('/lembur/schedule', [LemburController::class, 'lemburMobile']);
    Route::post('/lembur/masuk', [LemburController::class, "masukLemburMobile"]);
    Route::post('/lembur/pulang/{id}', [LemburController::class, "pulangLemburMobile"]);

    // dinas luar
    Route::get('/dinas-luar', [DinasLuar::class, 'myDinasLuarMobile']);
    Route::get('/dinas-luar/schedule', [DinasLuar::class, 'scheduleDinasLuar']);
    Route::post('/dinas-luar/presensi/masuk/{id}', [DinasLuar::class, 'absenMasukDinasMobile']);
    Route::post('/dinas-luar/presensi/pulang/{id}', [DinasLuar::class, 'absenPulangDinasMobile']);

    // dokumen
    Route::post('/dokumen-tambah', [DokumenController::class, 'myDokumenTambahProsesMobile']);
    Route::get('/dokumen', [DokumenController::class, 'myDokumenMobile']);
    Route::post('/dokumen/hapus/{id}', [DokumenController::class, 'myDokumenDeleteMobile']);
});
