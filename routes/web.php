<?php

use App\Http\Controllers\Front\GalleryController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\PostController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\UmkmController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman Publik (Fase 3)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'profile'])->name('profile');
Route::get('/perangkat-desa', [ProfileController::class, 'officials'])->name('officials');
Route::get('/apbdes', [ProfileController::class, 'budgets'])->name('apbdes');
Route::get('/info-bansos', [PostController::class, 'index'])->name('posts.index');
Route::get('/info-bansos/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkms.index');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
