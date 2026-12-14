<?php

use App\Http\Controllers\Api\TransactionApiController;
use App\Http\Controllers\Staff\CashierController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use App\Http\Controllers\Staff\ReturnController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\OrderController;
use Illuminate\Support\Facades\Route;

// Sisi pelanggan
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
    Route::post('/keranjang/data-diri', [CartController::class, 'buyer'])->name('cart.buyer');
    Route::patch('/keranjang/{medicine}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{medicine}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/pesanan/{order}/beli-lagi', [OrderController::class, 'reorder'])->name('orders.reorder');
});

// Sisi staf (Kasir dan Owner)
Route::middleware(['auth', 'role:kasir,owner'])->group(function () {
    Route::prefix('staf')->group(function () {
        Route::get('/kasir', [CashierController::class, 'index'])->name('cashier.index');
        Route::post('/kasir', [CashierController::class, 'store'])->name('cashier.store');

        Route::get('/pesanan-web', [StaffOrderController::class, 'index'])->name('staff.orders.index');
        Route::patch('/pesanan-web/{order}/lanjut', [StaffOrderController::class, 'advance'])->name('staff.orders.advance');
        Route::patch('/pesanan-web/{order}/batal', [StaffOrderController::class, 'cancel'])->name('staff.orders.cancel');

        Route::resource('retur', ReturnController::class)
            ->parameters(['retur' => 'returnRequest'])->names('returns')->except('show');
        Route::patch('/retur/{returnRequest}/setujui', [ReturnController::class, 'approve'])
            ->middleware('role:owner')->name('returns.approve');
        Route::patch('/retur/{returnRequest}/tolak', [ReturnController::class, 'reject'])
            ->middleware('role:owner')->name('returns.reject');
    });

    Route::get('/api/pesanan', [TransactionApiController::class, 'orders'])->name('api.orders.index');
    Route::get('/api/pesanan/{order}', [TransactionApiController::class, 'order'])->name('api.orders.show');
    Route::get('/api/transaksi', [TransactionApiController::class, 'sales'])->name('api.sales.index');
    Route::get('/api/transaksi/{sale}', [TransactionApiController::class, 'sale'])->name('api.sales.show');
    Route::get('/api/retur', [TransactionApiController::class, 'returns'])->name('api.returns.index');
    Route::get('/api/retur/{returnRequest}', [TransactionApiController::class, 'returnShow'])->name('api.returns.show');
});
