<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, PelangganController, AdminController};
use App\Http\Middleware\RoleMiddleware;
Route::get('/', fn() => auth()->check() ? redirect(auth()->user()->role == 'admin' ? '/admin' : '/pelanggan') : redirect('/login'));
Route::middleware('guest')->group(function () {
  Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
  Route::post('/login', [AuthController::class, 'login']);
  Route::get('/register', [AuthController::class, 'registerForm']);
  Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware(['auth', RoleMiddleware::class . ':pelanggan'])
    ->prefix('pelanggan')->group(function () {

    Route::get('/', [PelangganController::class, 'index']);
    Route::post('/pesanan', [PelangganController::class, 'store']);
    Route::get('/pesanan/{pesanan}', [PelangganController::class, 'show']);
    Route::post('/pesanan/{pesanan}/bayar', [PelangganController::class, 'bayar']);

    // Profile pelanggan
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/profile/password', [AuthController::class, 'updatePassword']);
});
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->prefix('admin')->group(function () {
  Route::get('/', [AdminController::class, 'index']);
  Route::post('/layanan', [AdminController::class, 'layananStore']);
  Route::delete('/layanan/{layanan}', [AdminController::class, 'layananDestroy']);
  Route::post('/mesin', [AdminController::class, 'mesinStore']);
  Route::post('/mesin/{mesin}', [AdminController::class, 'mesinStatus']);
  Route::get('/pesanan/{pesanan}', [AdminController::class, 'show']);
  Route::post('/pesanan/{pesanan}/qty', [AdminController::class, 'qty']);
  Route::post('/pesanan/{pesanan}/status', [AdminController::class, 'status']);
  Route::post('/pembayaran/{pembayaran}', [AdminController::class, 'verifikasi']);
});
// Logout route
  Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');