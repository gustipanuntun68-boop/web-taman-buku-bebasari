
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;

// Halaman login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Semua halaman yang membutuhkan login admin
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Kelola data buku
    Route::resource('product', ProductController::class);

    // Kelola kategori buku
    Route::resource('category', CategoryController::class);

    // Cetak laporan data buku PDF
    Route::get('/laporan/buku/pdf', [ReportController::class, 'books'])
        ->name('report.books.pdf');

});
