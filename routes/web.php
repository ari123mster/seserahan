<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\WeddingController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::redirect('/', '/seserahan');

    Route::get('/barang/buat', [ItemController::class, 'create'])->name('items.create');
    Route::post('/barang', [ItemController::class, 'store'])->name('items.store');
    Route::get('/barang/{item}/ubah', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/barang/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::patch('/barang/{item}/ceklis', [ItemController::class, 'toggle'])->name('items.toggle');
    Route::patch('/barang/{item}/harga', [ItemController::class, 'amounts'])->name('items.amounts');
    Route::delete('/barang/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    Route::get('/kategori/buat', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/kategori/{category}/ubah', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/pasangan/ubah', [WeddingController::class, 'edit'])->name('wedding.edit');
    Route::put('/pasangan', [WeddingController::class, 'update'])->name('wedding.update');

    // Last on purpose: {section} only matches the Section enum values and 404s on anything else.
    Route::get('/{section}', [ChecklistController::class, 'show'])->name('checklist');
});
