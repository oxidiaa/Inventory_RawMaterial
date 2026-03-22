<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\IncomingController;
use App\Http\Controllers\OutgoingController;
use App\Http\Controllers\MaterialController;

Route::get('/', [InventoryController::class, 'index'])->name('dashboard');

Route::prefix('materials')->name('materials.')->group(function () {
    Route::get('/', [MaterialController::class, 'index'])->name('index');
    Route::get('/create', [MaterialController::class, 'create'])->name('create');
    Route::post('/store', [MaterialController::class, 'store'])->name('store');
});

Route::prefix('incoming')->name('incoming.')->group(function () {
    Route::get('/', [IncomingController::class, 'index'])->name('index');
    Route::post('/store', [IncomingController::class, 'store'])->name('store');
});

Route::prefix('outgoing')->name('outgoing.')->group(function () {
    Route::get('/', [OutgoingController::class, 'index'])->name('index');
    Route::post('/store', [OutgoingController::class, 'store'])->name('store');
});

Route::get('/inventory', [InventoryController::class, 'control'])->name('inventory.control');
