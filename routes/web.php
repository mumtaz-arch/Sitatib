<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisPelanggaranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/calendar-events', [DashboardController::class, 'calendarEvents'])->name('dashboard.calendar-events');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin Only Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {
        // Kelas Management
        Route::get('/kelas/data', [KelasController::class, 'data'])->name('kelas.data');
        Route::resource('kelas', KelasController::class)->except(['show'])->parameters(['kelas' => 'kelas']);

        // Jenis Pelanggaran Management
        Route::get('/jenis-pelanggaran/data', [JenisPelanggaranController::class, 'data'])->name('jenis-pelanggaran.data');
        Route::resource('jenis-pelanggaran', JenisPelanggaranController::class)->except(['show'])->parameters(['jenis-pelanggaran' => 'jenisPelanggaran']);
    });

    /*
    |--------------------------------------------------------------------------
    | Admin & Guru Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin,guru'])->group(function () {
        // Siswa Management
        Route::get('/siswa/data', [SiswaController::class, 'data'])->name('siswa.data');
        Route::get('/siswa/export-pdf', [SiswaController::class, 'exportPdf'])->name('siswa.export-pdf');
        Route::resource('siswa', SiswaController::class);

        // Pelanggaran Management
        Route::get('/pelanggaran/data', [PelanggaranController::class, 'data'])->name('pelanggaran.data');
        Route::get('/pelanggaran/export-pdf', [PelanggaranController::class, 'exportPdf'])->name('pelanggaran.export-pdf');
        Route::get('/pelanggaran/trash', [PelanggaranController::class, 'trash'])->name('pelanggaran.trash');
        Route::post('/pelanggaran/{id}/restore', [PelanggaranController::class, 'restore'])->name('pelanggaran.restore');
        Route::delete('/pelanggaran/{id}/force-delete', [PelanggaranController::class, 'forceDelete'])->name('pelanggaran.force-delete');
        Route::get('/pelanggaran/{pelanggaran}/detail', [PelanggaranController::class, 'detail'])->name('pelanggaran.detail');
        Route::resource('pelanggaran', PelanggaranController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
