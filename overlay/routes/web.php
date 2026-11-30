
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\RoleMiddleware;

// Halaman utama
Route::get('/', function () {
    return redirect('/d');
});

// Redirect berdasarkan role
Route::get('/d', function () {
    if (!auth()->check()) {
        return redirect('/login');
    }

    return auth()->user()->role === 'admin'
        ? redirect('/admin')
        : redirect('/pelanggan');
});

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

// Dashboard Pelanggan
Route::middleware(['auth', RoleMiddleware::class . ':pelanggan'])
    ->prefix('pelanggan')
    ->group(function () {

        Route::get('/', [PelangganController::class, 'index']);
        Route::post('/pesanan', [PelangganController::class, 'store']);
        Route::get('/pesanan/{pesanan}', [PelangganController::class, 'show']);
        Route::post('/pesanan/{pesanan}/bayar', [PelangganController::class, 'bayar']);

    });

// Dashboard Admin
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/', [AdminController::class, 'index']);

        // Kelola layanan
        Route::post('/layanan', [AdminController::class, 'layananStore']);
        Route::delete('/layanan/{layanan}', [AdminController::class, 'layananDestroy']);

        // Kelola mesin
        Route::post('/mesin', [AdminController::class, 'mesinStore']);
        Route::post('/mesin/{mesin}', [AdminController::class, 'mesinStatus']);

        // Kelola pesanan
        Route::get('/pesanan/{pesanan}', [AdminController::class, 'show']);
        Route::post('/pesanan/{pesanan}/qty', [AdminController::class, 'qty']);
        Route::post('/pesanan/{pesanan}/status', [AdminController::class, 'status']);

        // Verifikasi pembayaran
        Route::post('/pembayaran/{pembayaran}', [AdminController::class, 'verifikasi']);

    });
