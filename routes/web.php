<?php

use App\Http\Controllers\SecureStorageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('secure-storage.index');
})->name('home');

Route::get('/secure-storage', [SecureStorageController::class, 'index'])->name('secure-storage.index');
Route::post('/secure-storage/set', [SecureStorageController::class, 'store'])->name('secure-storage.store');
Route::post('/secure-storage/get', [SecureStorageController::class, 'show'])->name('secure-storage.show');
Route::post('/secure-storage/delete', [SecureStorageController::class, 'destroy'])->name('secure-storage.destroy');
