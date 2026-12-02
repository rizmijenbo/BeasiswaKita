<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ScholarshipController as AdminScholarshipController;
use App\Http\Controllers\ScholarshipController;
use Illuminate\Support\Facades\Route;

Route::controller(ScholarshipController::class)->group(function () {
    // 1. Beranda
    Route::get('/', 'home')->name('home');

    // 2. Daftar Beasiswa (?q=&jenjang=&status=)
    Route::get('/beasiswa', 'index')->name('scholarships.index');

    // 3. Detail Beasiswa + form pengingat tenggat
    Route::get('/beasiswa/{scholarship}', 'show')->name('scholarships.show');
    Route::post('/beasiswa/{scholarship}/pengingat', 'storeReminder')
        ->middleware('throttle:10,1')
        ->name('reminders.store');

    // 4. Kalender (?bulan=YYYY-MM)
    Route::get('/kalender', 'calendar')->name('calendar');

    // 5. Panduan Dokumen
    Route::get('/panduan-dokumen', 'guide')->name('guide');
});

// ---------------------------------------------------------------------------
// Area admin: hanya untuk pengguna dengan kolom users.is_admin = true.
// ---------------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('masuk', [AdminAuthController::class, 'create'])->name('login');
        Route::post('masuk', [AdminAuthController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('keluar', [AdminAuthController::class, 'destroy'])->name('logout');

        Route::get('/', [AdminScholarshipController::class, 'index'])->name('scholarships.index');
        Route::get('beasiswa/tambah', [AdminScholarshipController::class, 'create'])->name('scholarships.create');
        Route::post('beasiswa', [AdminScholarshipController::class, 'store'])->name('scholarships.store');
        Route::get('beasiswa/{scholarship}/ubah', [AdminScholarshipController::class, 'edit'])->name('scholarships.edit');
        Route::put('beasiswa/{scholarship}', [AdminScholarshipController::class, 'update'])->name('scholarships.update');
        Route::delete('beasiswa/{scholarship}', [AdminScholarshipController::class, 'destroy'])->name('scholarships.destroy');
    });
});
