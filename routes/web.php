<?php

use App\Http\Controllers\ProductServiceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Models\Article;
use App\Models\Gallery;
use App\Http\Controllers\CompanyProfileController;

// Frontend (yang sudah ada)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil-perusahaan', [PageController::class, 'profile'])->name('profile');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

Route::get('/produk-layanan', [ProductServiceController::class, 'index'])
    ->name('product-services.index');

Route::get('/produk-layanan/{slug}', [ProductServiceController::class, 'show'])
    ->name('product-services.show');

// Halaman publik
Route::get('/artikel', function () {
    $articles = Article::latest()->get();

    return view('pages.articles', compact('articles'));
})->name('articles.index');

Route::get('/galeri', function () {
    $galleries = Gallery::latest()->get();

    return view('pages.gallery', compact('galleries'));
})->name('gallery.index');

Route::get('/storage/{path}', function (string $path) {
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', '.*')->name('storage.public');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin (dilindungi middleware)
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Produk
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');

    // Edit & Delete (tambahkan ini)
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');

    Route::get('/products/pdf', [AdminController::class, 'exportPdf'])->name('admin.products.pdf');

    Route::get('/articles', [AdminController::class, 'articles'])->name('admin.articles');
    Route::get('/articles/create', [AdminController::class, 'createArticle'])->name('admin.articles.create');
    Route::post('/articles', [AdminController::class, 'storeArticle'])->name('admin.articles.store');
    Route::get('/articles/{id}/edit', [AdminController::class, 'editArticle'])->name('admin.articles.edit');
    Route::put('/articles/{id}', [AdminController::class, 'updateArticle'])->name('admin.articles.update');
    Route::delete('/articles/{id}', [AdminController::class, 'deleteArticle'])->name('admin.articles.delete');

    Route::get('/galleries', [AdminController::class, 'galleries'])->name('admin.galleries');
    Route::post('/galleries', [AdminController::class, 'storeGallery'])->name('admin.galleries.store');
    Route::get('/galleries/{id}/edit', [AdminController::class, 'editGallery'])->name('admin.galleries.edit');
    Route::put('/galleries/{id}', [AdminController::class, 'updateGallery'])->name('admin.galleries.update');
    Route::delete('/galleries/{id}', [AdminController::class, 'deleteGallery'])->name('admin.galleries.delete');

    Route::resource('profiles', CompanyProfileController::class)
    ->except('show')
    ->names('admin.profiles');
});