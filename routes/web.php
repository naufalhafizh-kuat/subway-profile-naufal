<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Company Profile)
|--------------------------------------------------------------------------
*/
Route::get('/', [CompanyProfileController::class, 'home'])->name('home');
Route::get('/about', [CompanyProfileController::class, 'about'])->name('about');
Route::get('/menu', [CompanyProfileController::class, 'menu'])->name('menu');
Route::get('/berita', [CompanyProfileController::class, 'articles'])->name('articles');
Route::get('/berita/{slug}', [CompanyProfileController::class, 'articleShow'])->name('articles.show');
Route::get('/galeri', [CompanyProfileController::class, 'gallery'])->name('gallery');
Route::get('/contact', [CompanyProfileController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Authentication manual (Session)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware "admin")
|--------------------------------------------------------------------------
*/
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profil perusahaan (1 data)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Menu / Produk (+ report PDF). Report harus di atas resource.
    Route::get('/menus/report', [MenuController::class, 'report'])->name('menus.report');
    Route::resource('menus', MenuController::class)->except('show');

    Route::resource('articles', ArticleController::class)->except('show');
    Route::resource('galleries', GalleryController::class)->except('show');
});
