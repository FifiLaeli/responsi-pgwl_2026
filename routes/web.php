<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Bagian Publik / Masyarakat Umum
|--------------------------------------------------------------------------
*/

// 1. Halaman Beranda / Landing Page (Diberi nama 'landing' agar layout-app tidak error)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// 2. Halaman Peta Interaktif (WebGIS Sebaran Sekolah)
Route::get('/peta-sebaran', [MapController::class, 'index'])->name('map.index');
Route::get('/api/geojson/schools', [MapController::class, 'getGeoJson'])->name('api.schools');

// 3. Halaman Grafik & Statistik Analisis Spasial Komparatif
Route::get('/statistik', [ChartController::class, 'index'])->name('charts.index');

// 4. Halaman Formulir Pengaduan Sarpras Warga
Route::get('/lapor', [ReportController::class, 'create'])->name('report.create');
Route::post('/lapor/kirim', [ReportController::class, 'store'])->name('report.store');


/*
|--------------------------------------------------------------------------
| Web Routes - Otentikasi User Bawaan Breeze
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Web Routes - Bagian Backoffice / Dashboard Admin Dinas (DIAMANKAN AUTH)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Ringkasan Dashboard Utama Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // CRUD Data Manajemen Sekolah
    Route::get('/schools', [AdminController::class, 'schoolIndex'])->name('schools.index');
    Route::get('/schools/create', [AdminController::class, 'schoolCreate'])->name('schools.create');
    Route::post('/schools/store', [AdminController::class, 'schoolStore'])->name('schools.store');
    Route::get('/schools/{id}/edit', [AdminController::class, 'schoolEdit'])->name('schools.edit');
    Route::put('/schools/{id}/update', [AdminController::class, 'schoolUpdate'])->name('schools.update');
    Route::delete('/schools/{id}/delete', [AdminController::class, 'schoolDestroy'])->name('schools.destroy');

    // Manajemen Validasi Laporan Pengaduan Warga
    Route::get('/reports', [AdminController::class, 'reportIndex'])->name('reports.index');
    Route::patch('/reports/{id}/status', [AdminController::class, 'reportUpdateStatus'])->name('reports.updateStatus');
});

require __DIR__.'/auth.php';
