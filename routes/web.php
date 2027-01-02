<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Front\AmbulanceController;
use App\Http\Controllers\Front\CitizenDashboardController;
use App\Http\Controllers\Front\ComplaintController;
use App\Http\Controllers\Front\GalleryController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\LetterController;
use App\Http\Controllers\Front\PostController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\UmkmController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Publik (Fase 3 & Permukaan Layanan)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'profile'])->name('profile');
Route::get('/perangkat-desa', [ProfileController::class, 'officials'])->name('officials');
Route::get('/apbdes', [ProfileController::class, 'budgets'])->name('apbdes');
Route::get('/info-bansos', [PostController::class, 'index'])->name('posts.index');
Route::get('/info-bansos/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkms.index');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/layanan-surat', [LetterController::class, 'index'])->name('letters.index');
Route::get('/aduan', [ComplaintController::class, 'index'])->name('complaints.index');
Route::get('/ambulans', [AmbulanceController::class, 'index'])->name('ambulance.index');

// Autentikasi Manual (Fase 2)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Area Warga Login (middleware: auth.manual)
Route::middleware('auth.manual')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/warga/aktivitas', [CitizenDashboardController::class, 'index'])->name('citizen.dashboard');
});

// Panel Admin (middleware: auth.manual & role.admin)
Route::prefix('admin')->middleware(['auth.manual', 'role.admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});
