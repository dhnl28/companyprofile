<?php

use App\Http\Controllers\ProductServiceController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil-perusahaan', [PageController::class, 'profile'])->name('profile');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

Route::get('/produk-layanan', [ProductServiceController::class, 'index'])
    ->name('product-services.index');

Route::get('/produk-layanan/{slug}', [ProductServiceController::class, 'show'])
    ->name('product-services.show');
