<?php

use App\Http\Controllers\Api\MedicineApiController;
use App\Http\Controllers\Staff\ExpiryController;
use App\Http\Controllers\Staff\MedicineController;
use App\Http\Controllers\Staff\SubstituteController;
use App\Http\Controllers\Store\CatalogController;
use Illuminate\Support\Facades\Route;

// Sisi pelanggan dan tamu
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/obat/{medicine:slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Kasir dan Owner
Route::middleware(['auth', 'role:kasir,owner'])->group(function () {
    Route::get('/staf/obat', [MedicineController::class, 'index'])->name('medicines.index');
    Route::get('/staf/rekomendasi-pengganti', [SubstituteController::class, 'index'])->name('substitutes.index');
    Route::get('/api/obat', [MedicineApiController::class, 'index'])->name('api.medicines.index');
    Route::get('/api/obat/{medicine}', [MedicineApiController::class, 'show'])->name('api.medicines.show');
    Route::get('/api/kedaluwarsa', [MedicineApiController::class, 'expiry'])->name('api.expiry.index');
});

// Khusus Owner
Route::middleware(['auth', 'role:owner'])->prefix('staf')->group(function () {
    Route::resource('obat', MedicineController::class)
        ->parameters(['obat' => 'medicine'])
        ->names('medicines')
        ->except(['index', 'show']);
    Route::get('/kedaluwarsa', [ExpiryController::class, 'index'])->name('expiry.index');
    Route::post('/kedaluwarsa/batch', [ExpiryController::class, 'storeBatch'])->name('expiry.batch.store');
    Route::patch('/kedaluwarsa/{batch}/karantina', [ExpiryController::class, 'quarantine'])->name('expiry.quarantine');
});