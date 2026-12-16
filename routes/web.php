<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Publik) - dapat diakses tanpa login
Route::get('/', [FilmController::class, 'publicIndex'])->name('home');
Route::get('/katalog', [FilmController::class, 'katalog'])->name('katalog');

// Fallback untuk menyajikan file storage jika symlink public/storage tidak tersedia (mis. di Wasmer)
Route::get('/storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);
    if (! file_exists($fullPath)) {
        $fullPath = public_path('images/' . $path);
    }
    abort_unless(file_exists($fullPath), 404);
    return response()->file($fullPath);
})->where('path', '.*');

// Autentikasi (Login & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Backend (Pengelolaan Data Film) - hanya dapat diakses setelah login
Route::middleware('auth')->group(function () {
    Route::get('/admin/films/export-pdf', [FilmController::class, 'exportPdf'])->name('films.export-pdf');
    Route::resource('/admin/films', FilmController::class)->names('films');
});
