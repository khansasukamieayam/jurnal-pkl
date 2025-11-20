<?php

use App\Http\Controllers\Admin\AbsensiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\DudiController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruPembimbingController;
use App\Http\Controllers\Admin\PembimbingController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Absensi;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kelas', KelasController::class);
    Route::resource('dudi', DudiController::class);
    Route::resource('pembimbing', PembimbingController::class);
    Route::resource('siswa', SiswaController::class);
    Route::get('/kegiatan', [KegiatanController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/absensi', [AbsensiController::class, 'absensi'])->name('absensi');
});


Route::prefix('pembimbing')->middleware(['auth', 'role:pembimbing'])->name('pembimbing.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa', [PembimbingController::class, 'siswa'])->name('siswa.index');
   Route::get('/siswa/kegiatan/{id}', [PembimbingController::class, 'siswaKegiatan'])
    ->name('siswa.kegiatan');
    Route::put('/siswa/kegiatan/update/{id}', [PembimbingController::class, 'siswaKegiatanUpdate'])->name('siswa.kegiatan.update');
    Route::get('/siswa/absensi/{id}', [PembimbingController::class, 'siswaAbsensi'])->name('siswa.absensi');

     

});


Route::prefix('siswa')->middleware(['auth', 'role:siswa'])->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('absensi', AbsensiController::class);
    Route::get('/absensi/pulang/{id}', [AbsensiController::class, 'absenPulang'])->name('absensi.pulang');
    Route::resource('kegiatan', KegiatanController::class);
    Route::get('/profile',[SiswaController::class, 'profile'])->name('profile.index');
    Route::put('/profile/update', [SiswaController::class, 'updateProfile'])->name('profile.update');
   
});

